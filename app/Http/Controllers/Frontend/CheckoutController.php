<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Order;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Services\MidtransService;
use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{

    public function checkout(Request $request, MidtransService $midtrans)
    {
        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang kosong');
        }

        $total = 0;
        foreach ($cart->items as $item) {
            $total += $item->product->price * $item->quantity;
        }

        $order = Order::create([
            'user_id'          => $user->id,
            'customer_name'    => $request->name,
            'customer_phone'   => $request->phone,
            'code'             => 'ORDER-' . strtoupper(Str::random(8)),
            'total_price'      => $total,
            'status'           => 'pending',
            'order_type'       => 'online',
            'shipping_address' => $request->address,
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->product->price,
            ]);
        }

        $cart->delete();

        $snap = $midtrans->createTransaction($order);

        return redirect($snap->redirect_url);
    }

    public function midtransCallback(Request $request)
    {
        $notif = $request->all();

        $order = Order::where('code', $notif['order_id'])->first();

        if ($order) {
            $order->update([
                'status'          => $notif['transaction_status'], // contoh: settlement
                'payment_method'  => $notif['payment_type'],       // contoh: bank_transfer
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function success($code)
    {
        $order = Order::where('code', $code)->with('items.product')->firstOrFail();

        // Message
        $message = "Halo Admin, saya sudah melakukan pembayaran dengan detail berikut:\n";
        $message .= "- ID Order : {$order->code}\n";
        $message .= "- Nama : {$order->customer_name}\n";
        $message .= "- Total : Rp " . number_format($order->total_price, 0, ',', '.') . "\n";
        $message .= "- Status : " . ucfirst($order->status) . "\n\n";
        $message .= "Mohon konfirmasi lebih lanjut. Terima kasih.";

        $whatsappUrl = "https://wa.me/" . env('ADMIN_WHATSAPP') . "?text=" . urlencode($message);

        return view('pages.frontend.order-success', [
            'title' => 'Pesanan Berhasil',
            'order' => $order,
            'whatsappUrl' => $whatsappUrl
        ]);
    }
}

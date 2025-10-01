<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Order::with(['items.product', 'user'])->latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('customer', function ($row) {
                    return $row->user->name ?? '-';
                })
                ->addColumn('products', function ($row) {
                    $list = '';
                    foreach ($row->items as $item) {
                        $list .= $item->product->name . ' (x' . $item->quantity . ')<br>';
                    }
                    return $list ?: 'Tidak ada produk';
                })
                ->addColumn('total_price', function ($row) {
                    return 'Rp ' . number_format($row->total_price, 2, ',', '.');
                })
                ->addColumn('order_type', function ($row) {
                    $badgeClass = match ($row->order_type) {
                        'online' => 'badge bg-primary',
                        'ditempat' => 'badge bg-secondary',
                        default => 'badge bg-secondary',
                    };
                    return "<span class='{$badgeClass}'>" . ucfirst($row->order_type) . "</span>";
                })
                ->addColumn('status', function ($row) {
                    $status = $row->status;
                    if ($status == 'pending') {
                        return "<span class='badge bg-warning'>Pending</span>";
                    } elseif ($status == 'completed') {
                        return "<span class='badge bg-success'>Sukses</span>";
                    } elseif ($status == 'cancelled') {
                        return "<span class='badge bg-danger'>Batal</span>";
                    } elseif ($status == 'shipped') {
                        return "<span class='badge bg-info'>Dikirim</span>";
                    } elseif ($status == 'expired') {
                        return "<span class='badge bg-danger'>Kadaluarsa</span>";
                    } else {
                        return "<span class='badge bg-secondary'>Pending</span>";
                    }
                })
                ->addColumn('action', function ($row) {
                    return '
                            <button class="btn btn-sm btn-info btn-detail" data-id="' . $row->id . '">Detail</button>
                            <a href="' . route('order.edit', $row->id) . '" class="btn btn-sm btn-warning">Edit</a>
                            <form action="' . route('order.destroy', $row->id) . '" method="POST" style="display:inline-block">
                                ' . csrf_field() . method_field("DELETE") . '
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin hapus?\')">Hapus</button>
                            </form>
                        ';
                })
                ->rawColumns(['products', 'status', 'action', 'order_type'])
                ->make(true);
        }

        return view('pages.dashboard.order.index', [
            'title' => 'Pesanan',
        ]);
    }

    public function create()
    {
        return view('pages.dashboard.order.create', [
            'title' => 'Tambah Pesanan',
        ]);
    }

    public function store(OrderRequest $request)
    {
        try {
            DB::beginTransaction();

            $productsInput = $request->input('products');
            $totalPrice = 0;
            $orderItems = [];

            foreach ($productsInput as $prod) {
                $product = Product::findOrFail($prod['id']);

                if ($product->stock < $prod['qty']) {
                    return back()->with('error', "Stok {$product->name} tidak cukup!");
                }

                $totalPrice += $product->price * $prod['qty'];

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $prod['qty'],
                    'price' => $product->price,
                ];
            }

            $order = Order::create([
                'user_id' => null,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'code' => 'ORD-' . strtoupper(uniqid()),
                'total_price' => $totalPrice,
                'status' => $request->status,
                'order_type' => 'ditempat',
                'payment_method' => $request->payment_method,
            ]);

            if ($request->hasFile('payment_proof')) {
                $path = $request->file('payment_proof')->store('payment_proofs', 'public');
                $order->update(['payment_proof' => $path]);
            }

            foreach ($orderItems as $item) {
                $order->items()->create($item);

                $product = Product::find($item['product_id']);
                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return redirect()->route('order.index')->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $order = Order::with('items')->findOrFail($id);

        return view('pages.dashboard.order.edit', [
            'title' => 'Edit Pesanan',
            'order' => $order,
        ]);
    }

    public function update(OrderRequest $request, $id)
    {
        try {
            DB::beginTransaction();

            $order = Order::with('items')->findOrFail($id);

            // Hapus item lama + kembalikan stok
            foreach ($order->items as $item) {
                $item->product->increment('stock', $item->quantity);
                $item->delete();
            }

            $productsInput = $request->input('products');
            $totalPrice = 0;
            $orderItems = [];

            // Hitung ulang total & simpan item baru
            foreach ($productsInput as $prod) {
                $product = Product::findOrFail($prod['id']);

                if ($product->stock < $prod['qty']) {
                    return back()->with('error', "Stok {$product->name} tidak cukup!");
                }

                $totalPrice += $product->price * $prod['qty'];

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $prod['qty'],
                    'price' => $product->price,
                ];
            }

            // Update order
            $order->update([
                'payment_method' => $request->payment_method,
                'total_price' => $totalPrice,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'status' => $request->status,
            ]);

            // Upload bukti pembayaran baru
            if ($request->hasFile('payment_proof')) {
                if ($order->payment_proof) {
                    Storage::disk('public')->delete($order->payment_proof);
                }
                $path = $request->file('payment_proof')->store('payment_proofs', 'public');
                $order->update(['payment_proof' => $path]);
            }

            // Simpan item baru & kurangi stok
            foreach ($orderItems as $item) {
                $order->items()->create($item);
                $product = Product::find($item['product_id']);
                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return redirect()->route('order.index')->with('success', 'Pesanan berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function detail(Order $order)
    {
        $items = $order->items()->with('product')->get();

        return response()->json([
            'items' => $items,
            'total_price' => number_format($order->total_price, 2, ',', '.'),
            'customer_name' => $order->user->name ?? ($order->customer_name ?? 'N/A'),
            'customer_phone' => $order->user->phone ?? ($order->customer_phone ?? 'N/A'),
            'customer_address' => $order->shipping_address,
            'code' => $order->code,
            'status' => match ($order->status) {
                'pending' => '<span class="badge bg-warning">Pending</span>',
                'completed' => '<span class="badge bg-success">Sukses</span>',
                'shipped' => '<span class="badge bg-info">Dikirim</span>',
                'cancelled' => '<span class="badge bg-danger">Dibatalkan</span>',
                'expired' => '<span class="badge bg-danger">Kadaluarsa</span>',
                default => '<span class="badge bg-secondary">N/A</span>',
            },
            'order_type' => match ($order->order_type) {
                'online' => '<span class="badge bg-primary">Online</span>',
                'ditempat' => '<span class="badge bg-secondary">Ditempat</span>',
                default => '<span class="badge bg-secondary">N/A</span>',
            },
            'payment_method' => ucfirst($order->payment_method),
            'payment_proof' => $order->payment_proof ? asset('storage/' . $order->payment_proof) : null,
        ]);
    }

    public function scan($code)
    {
        $product = Product::where('sku', $code)
            ->orWhere('barcode_number', $code)
            ->orWhere('name', 'like', "%{$code}%")
            ->first();

        if (!$product) {
            return response()->json([
                'error' => "Produk tidak ditemukan untuk kode: {$code}"
            ]);
        }

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'barcode_number' => $product->barcode_number,
            'price' => $product->price,
        ]);
    }

    public function destroy($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }
        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->increment('stock', $item->quantity);
            }
        }
        $order->items()->delete();
        $order->delete();

        return redirect()->route('order.index')->with('success', 'Pesanan berhasil dihapus!');
    }

    public function massDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        $orders = Order::whereIn('id', $ids)->get();

        foreach ($orders as $order) {
            if ($order->payment_proof) {
                Storage::disk('public')->delete($order->payment_proof);
            }
            $order->delete();
        }

        return response()->json(['success' => 'Pesanan berhasil dihapus!']);
    }
}

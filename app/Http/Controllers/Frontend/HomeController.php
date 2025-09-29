<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::with(['category', 'images'])->inRandomOrder()->limit(6)->get();

        return view('pages.frontend.index', [
            'title' => 'Beranda',
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    public function productDetail($slug)
    {
        $product = Product::with(['category', 'images'])->where('slug', $slug)->firstOrFail();
        $randomProducts = Product::with(['category', 'images'])->inRandomOrder()->limit(6)->get();
        return view('pages.frontend.detail', [
            'title' => 'Detail Produk',
            'product' => $product,
            'randomProducts' => $randomProducts
        ]);
    }

    public function cart()
    {
        $user = Auth::user();
        $cart = $user->cart;
        $totalItem = $cart?->items->count() ?? 0;
        $total = $cart?->items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        }) ?? 0;
        $provinces = Province::all();
        return view('pages.frontend.cart', [
            'user' => $user,
            'title' => 'Keranjang',
            'cart' => $cart,
            'totalItem' => $totalItem,
            'total' => $total,
            'provinces' => $provinces
        ]);
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart) {
            $cart = Cart::create([
                'user_id' => $user->id,
            ]);
        }

        if ($cart->items->where('product_id', $product->id)->first()) {
            CartItem::where('product_id', $product->id)->update(
                [
                    'quantity' => $cart->items->where('product_id', $product->id)->first()->quantity + 1
                ]
            );
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'price' => $product->price
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    public function updateCartMinus($id)
    {
        $cartItem = CartItem::findOrFail($id);
        $cartItem->update([
            'quantity' => $cartItem->quantity - 1
        ]);
        return back();
    }

    public function updateCartPlus($id)
    {
        $cartItem = CartItem::findOrFail($id);
        $cartItem->update([
            'quantity' => $cartItem->quantity + 1
        ]);
        return back();
    }

    public function destroyCart($id)
    {
        $cartItem = CartItem::findOrFail($id);
        $cart = $cartItem->cart;
        if ($cart->items->count() == 1) {
            $cart->delete();
        }
        $cartItem->delete();
        return back()->with('success', 'Produk berhasil dihapus dari keranjang');
    }

    public function order()
    {
        $orders = Order::where('user_id', Auth::user()->id)->get();
        return view('pages.frontend.order', [
            'title' => 'Pesanan',
            'orders' => $orders
        ]);
    }
}

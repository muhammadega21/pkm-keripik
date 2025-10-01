<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $customer = User::where('role', 'user')->count();
        $orders = Order::whereBetween('created_at', [now()->startOfMonth()->format('Y-m-d') . ' 00:00:00', now()->endOfMonth()->format('Y-m-d') . ' 23:59:59'])->count();
        $products = Product::count();

        $data = Order::with(['user', 'product'])
            ->latest()
            ->take(10)
            ->get();
        if ($request->ajax()) {
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('customer', function ($row) {
                    return $row->user->name ?? '-';
                })
                ->addColumn('product', function ($row) {
                    $list = '';
                    foreach ($row->items as $item) {
                        $list .= $item->product->name . ' (x' . $item->quantity . ')<br>';
                    }
                    return $list ?: 'Tidak ada produk';
                })
                ->addColumn('total_price', function ($row) {
                    return 'Rp ' . number_format($row->total_price, 2, ',', '.');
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
                    $btn = '<a href="' . "#" . '" class="btn btn-sm btn-primary">Detail</a>';
                    return $btn;
                })
                ->rawColumns(['status', 'action', 'total_price', 'customer', 'product'])
                ->make(true);
        }

        return view('pages.dashboard.index', [
            'title' => 'Dashboard',
            'customers' => $customer,
            'orders' => $orders,
            'products' => $products,
        ]);
    }
}

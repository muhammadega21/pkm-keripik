<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Order::with('user', 'items')->latest();

            // Filter tanggal
            if ($request->start_date && $request->end_date) {
                $start = Carbon::parse($request->start_date)->startOfDay();
                $end   = Carbon::parse($request->end_date)->endOfDay();

                $query->whereBetween('created_at', [$start, $end]);
            }

            // Filter status
            if ($request->status) {
                $query->where('status', $request->status);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('customer', function ($row) {
                    return $row->customer->name ?? '-';
                })
                ->addColumn('shipping_address', function ($row) {
                    return $row->shipping_address ?? '-';
                })
                ->addColumn('products', function ($row) {
                    return $row->items->map(function ($item) {
                        return $item->product->name . ' (x' . $item->quantity . ')';
                    })->implode('<br>');
                })
                ->addColumn('payment_proof', function ($row) {
                    if ($row->payment_proof) {
                        $url = asset('storage/' . $row->payment_proof);
                        return '<a href="' . $url . '" target="_blank"><img src="' . $url . '" width="60" class="img-thumbnail"></a>';
                    }
                    return '-';
                })
                ->addColumn('total_price', function ($row) {
                    return 'Rp ' . number_format($row->total_price, 2, ',', '.');
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M Y, H:i');
                })
                ->rawColumns(['products', 'payment_proof', 'customer', 'shipping_address', 'total_price', 'created_at'])
                ->make(true);
        }

        return view('pages.dashboard.report.index', [
            'title' => 'Laporan Pesanan'
        ]);
    }
}

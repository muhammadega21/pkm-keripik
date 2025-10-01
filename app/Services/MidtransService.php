<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = config('services.midtrans.is_sanitized');
        Config::$is3ds = config('services.midtrans.is_3ds');
    }

    public function createTransaction($order)
    {
        $params = [
            'transaction_details' => [
                'order_id'      => $order->code,
                'gross_amount'  => $order->total_price,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'phone'      => $order->customer_phone,
                'email'      => $order->user->email ?? null,
                'shipping_address' => [
                    'address' => $order->shipping_address,
                ],
            ],
            'callbacks' => [
                'finish' => route('order.success', $order->code),
                'unfinish' => route('home'),
                'expired' => route('home'),
                'error' => route('home'),
            ]
        ];

        $snap = Snap::createTransaction($params);

        return $snap;
    }
}

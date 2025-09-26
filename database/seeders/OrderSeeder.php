<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'user')->get();
        $paymentMethods = [
            'online' => ['midtrans', 'cod', 'barcode'],
            'ditempat' => ['cash', 'debit', 'credit'],
        ];
        $orderTypes = ['online', 'ditempat'];
        $statuses = ['pending', 'sukses', 'batal'];
        foreach (range(1, 10) as $i) {
            $orderType = collect($orderTypes)->random();
            Order::create([
                'user_id' => $users->random()->id,
                'code' => 'ORD-' . strtoupper(uniqid()),
                'total_price' => rand(50000, 500000),
                'status' => collect($statuses)->random(),
                'order_type' => $orderType,
                'payment_method' => collect($paymentMethods[$orderType])->random(),
                'shipping_address' => 'Jl. Contoh No. ' . rand(1, 100),
            ]);
        }
    }
}

<x-frontend-layout :title="$title">
    @php
        $status = $order->status;
        if ($status == 'pending') {
            $status = 'Pending';
        } elseif ($status == 'completed') {
            $status = 'Sukses';
        } elseif ($status == 'cancelled') {
            $status = 'Dibatalkan';
        } elseif ($status == 'shipped') {
            $status = 'Dikirim';
        } elseif ($status == 'expired') {
            $status = 'Kadaluarsa';
        } else {
            $status = 'Pending';
        }
    @endphp
    <section class="m-4">
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <h1 class="text-2xl font-bold text-green-600 mb-4">🎉 Pembayaran Berhasil!</h1>
            <p class="mb-6">Terima kasih <span class="font-semibold">{{ $order->customer_name }}</span>
                telah berbelanja di toko kami, pesanan Anda akan segera diproses.</p>

            <!-- Detail Order -->
            <div class="bg-gray-50 p-4 rounded-lg text-left mb-6">
                <p><strong>ID Order:</strong> {{ $order->code }}</p>
                <p><strong>Status:</strong> {{ ucfirst($status) }}</p>
                <p><strong>Total Bayar:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                <p><strong>Alamat:</strong> {{ $order->shipping_address }}</p>
                <div class="mt-3">
                    <strong>Produk:</strong>
                    <ul class="list-disc pl-5">
                        @foreach ($order->items as $item)
                            <li>{{ $item->product->name }} x {{ $item->quantity }}
                                (Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }})
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex gap-3 justify-center">
                <a href="{{ route('home') }}" class="bg-blue-500 text-white px-5 py-2 rounded-md hover:bg-blue-600">
                    Kembali ke Beranda
                </a>
                <a href="{{ $whatsappUrl }}" target="_blank"
                    class="bg-green-500 text-white px-5 py-2 rounded-md hover:bg-green-600">
                    Kirim Pesan ke Admin
                </a>
            </div>
        </div>
    </section>
</x-frontend-layout>

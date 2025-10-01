<x-frontend-layout :title="$title">
    <?php ?>
    <section class="m-4">
        @forelse ($orders as $order)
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

                $total = $order->items->sum(function ($item) {
                    return $item->product->price * $item->quantity;
                });
            @endphp
            <div class="bg-white rounded-lg shadow-md p-4 mb-4">
                <!-- Header -->
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm text-gray-500">No. Order:
                        <span class="font-semibold">#{{ $order->code }}</span>
                    </span>
                    <span
                        class="text-sm font-semibold {{ $order->status == 'completed' ? 'text-green-600' : 'text-[var(--primary-color)]' }}  text-end">{{ $status }}</span>
                </div>

                <!-- List Produk -->
                <div class="space-y-3 border-b pb-3">
                    @foreach ($order->items->take(2) as $item)
                        <div class="flex items-center gap-3">
                            @if ($item->product->images->count() > 0)
                                <img src="{{ asset('storage/' . $item->product->images->first()->path) }}"
                                    alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded-md">
                            @else
                                <img src="{{ asset('images/no-image.png') }}" alt="{{ $item->product->name }}"
                                    class="w-16 h-16 object-cover rounded-md">
                            @endif
                            <div class="flex-1">
                                <h2 class="font-medium text-sm">{{ $item->product->name }}</h2>
                                <p class="text-xs text-gray-500">Qty: {{ $item->quantity }}</p>
                            </div>
                            <span class="font-semibold text-[var(--primary-color)] text-sm">Rp
                                {{ number_format($item->product->price, 0, ',', '.') }}</span>
                        </div>
                    @endforeach

                    @if (count($order->items) > 2)
                        <div class="text-xs text-gray-500 ml-1">+{{ count($order->items) - 2 }} produk
                            lain</div>
                    @endif
                </div>

                <!-- Footer -->
                <div class="flex justify-between items-center mt-3">
                    <span class="text-sm text-gray-600">Total: <span class="font-bold">Rp
                            {{ number_format($total, 0, ',', '.') }}</span></span>
                    <div class="flex gap-2">
                        <button class="btn btn-sm bg-gray-200 text-gray-700"
                            onclick="document.getElementById('{{ $order->code }}').showModal()">Detail</button>
                        @if ($order->status == 'shipped')
                            <button class="btn btn-sm bg-[var(--primary-color)] text-white">Lacak</button>
                        @endif
                    </div>
                </div>
            </div>

            <dialog id="{{ $order->code }}" class="modal">

                <div class="modal-box max-w-lg">
                    <h3 class="font-bold text-lg">Detail Pesanan #{{ $order->code }}</h3>
                    <p class="text-sm text-gray-500 mb-4">Status: {{ $status }}</p>

                    <div class="mb-3">
                        <h4 class="font-semibold mb-1">Produk</h4>
                        <ul class="space-y-2">
                            @foreach ($order->items as $item)
                                <li class="flex justify-between text-sm"><span>{{ $item->product->name }}
                                        (x{{ $item->quantity }})
                                    </span><span>Rp
                                        {{ number_format($item->product->price, 0, ',', '.') }}</span></li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mb-3">
                        <h4 class="font-semibold mb-1">Ringkasan</h4>
                        <div class="flex justify-between text-sm">
                            <span>Subtotal</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span>Ongkir</span><span>Rp -</span>
                        </div>
                        <div class="flex justify-between font-bold border-t pt-2">
                            <span>Total</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="modal-action">
                        <form method="dialog">
                            <button class="btn btn-sm">Tutup</button>
                        </form>
                    </div>
                </div>
            </dialog>
        @empty
            <p class="text-center">Belum ada order</p>
        @endforelse
    </section>
</x-frontend-layout>

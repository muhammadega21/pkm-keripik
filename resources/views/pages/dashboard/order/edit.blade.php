<x-dashboard-layout :title="$title">
    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <style>
            .select2-container--default .select2-selection--single {
                height: calc(2.5rem + 2px);
                padding: 0 0.75rem;
                border: 1px solid #ced4da;
                border-radius: 0.375rem 0 0 0.375rem;
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                line-height: 2.5rem;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow {
                display: none !important;
            }
        </style>
    @endpush
    <div class="row mb-3">
        <div class="col-12">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('order.update', $order->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Pilih Produk (Select2) --}}
                        <div class="mb-3">
                            <label for="productSelect">Tambah Produk</label>
                            <div class="input-group">
                                <select id="productSelect" class="form-control"></select>
                                <button type="button" id="addProductSelect" class="btn btn-primary">Tambah</button>
                            </div>
                        </div>

                        {{-- Metode Pembayaran --}}
                        <div class="mb-3">
                            <label for="payment_method">Metode Pembayaran</label>
                            <select name="payment_method" class="form-control" required>
                                <option value="cash" {{ $order->payment_method == 'cash' ? 'selected' : '' }}>Cash
                                </option>
                                <option value="transfer" {{ $order->payment_method == 'transfer' ? 'selected' : '' }}>
                                    Transfer Bank</option>
                                <option value="dana" {{ $order->payment_method == 'dana' ? 'selected' : '' }}>Dana
                                </option>
                            </select>
                        </div>

                        {{-- Upload bukti pembayaran --}}
                        <div class="mb-3">
                            <label for="payment_proof">Upload Bukti Pembayaran (jika ada)</label>
                            <input type="file" name="payment_proof" class="form-control">
                            @if ($order->payment_proof)
                                <p class="mt-2">Bukti saat ini:
                                    <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">Lihat</a>
                                </p>
                            @endif
                        </div>

                        {{-- Tabel Produk --}}
                        <table class="table table-bordered" id="cartTable">
                            <thead>
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>SKU</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr id="row-{{ $item->product->id }}">
                                        <td>{{ $item->product->name }}</td>
                                        <td>{{ $item->product->sku }}</td>
                                        <td>
                                            <input type="number" name="products[{{ $item->product->id }}][qty]"
                                                value="{{ $item->quantity }}" min="1" class="form-control qty"
                                                onchange="updateSubtotal(this.closest('tr'), {{ $item->price }})">
                                        </td>
                                        <td>{{ $item->price }}</td>
                                        <td class="subtotal">{{ $item->quantity * $item->price }}</td>
                                        <td><button type="button" class="btn btn-danger btn-sm"
                                                onclick="this.closest('tr').remove()">Hapus</button></td>
                                        <input type="hidden" name="products[{{ $item->product->id }}][id]"
                                            value="{{ $item->product->id }}">
                                        <input type="hidden" name="products[{{ $item->product->id }}][price]"
                                            value="{{ $item->price }}">
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <button type="submit" class="btn btn-success">Update Pesanan</button>
                        <a href="{{ route('order.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

        <script>
            // ---------- Select2 ----------
            $('#productSelect').select2({
                placeholder: "Cari produk atau kode produk",
                ajax: {
                    url: '/api/products/search',
                    dataType: 'json',
                    delay: 250,
                    data: params => ({
                        q: params.term
                    }),
                    processResults: data => ({
                        results: data.map(item => ({
                            id: item.id,
                            text: `${item.name} | ${item.sku} | ${item.barcode_number}`,
                            product: item
                        }))
                    }),
                    cache: true
                },
                minimumInputLength: 1
            });

            // Tambah produk dari Select2
            document.getElementById('addProductSelect').addEventListener('click', function() {
                let data = $('#productSelect').select2('data')[0];
                if (!data) return alert("Pilih produk dulu!");
                addToCart(data.product);
                $('#productSelect').val(null).trigger('change');
            });

            // ---------- Fungsi tambah ke tabel ----------
            function addToCart(product) {
                let tbody = document.querySelector("#cartTable tbody");
                let existingRow = document.querySelector(`#row-${product.id}`);

                if (existingRow) {
                    let qtyInput = existingRow.querySelector(".qty");
                    qtyInput.value = parseInt(qtyInput.value) + 1;
                    updateSubtotal(existingRow, product.price);
                } else {
                    let row = document.createElement("tr");
                    row.id = `row-${product.id}`;
                    row.innerHTML = `
        <td>${product.name}</td>
        <td>${product.sku}</td>
        <td><input type="number" name="products[${product.id}][qty]" value="1" min="1" class="form-control qty"
                onchange="updateSubtotal(this.closest('tr'), ${product.price})"></td>
        <td>${product.price}</td>
        <td class="subtotal">${product.price}</td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()">Hapus</button></td>
        <input type="hidden" name="products[${product.id}][id]" value="${product.id}">
        <input type="hidden" name="products[${product.id}][price]" value="${product.price}">
        `;
                    tbody.appendChild(row);
                }
            }

            function updateSubtotal(row, price) {
                let qty = row.querySelector(".qty").value;
                row.querySelector(".subtotal").innerText = (qty * price).toFixed(2);
            }
        </script>
    @endpush
</x-dashboard-layout>

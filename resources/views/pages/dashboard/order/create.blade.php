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
    <div class="col mb-3">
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
                    <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Input Produk --}}
                        <div class="mb-3">
                            <label for="scanInput">Cari / Scan Produk</label>
                            <div class="input-group">
                                {{-- Select2 untuk cari produk --}}
                                <select id="productSelect" class="form-control"></select>
                                <button type="button" id="addProductSelect" class="btn btn-primary">Tambah</button>

                                {{-- Scan input manual / scanner fisik --}}
                                <input type="text" id="scanInput" class="form-control"
                                    placeholder="Ketik SKU / Scan barcode">
                                <button type="button" id="addProduct" class="btn btn-success">Tambah</button>

                                {{-- Kamera scanner --}}
                                <button type="button" id="startScan" class="btn btn-secondary">Scan Kamera</button>
                                <button type="button" id="stopScan" class="btn btn-danger" style="display:none;">Stop
                                    Scan</button>
                            </div>
                        </div>

                        {{-- Area kamera --}}
                        <div id="reader" style="width: 300px; display:none;" class="my-3"></div>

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
                            <tbody></tbody>
                        </table>

                        {{-- Pembayaran --}}
                        <div class="mb-3">
                            <label for="payment_method">Metode Pembayaran</label>
                            <select name="payment_method" class="form-control" required>
                                <option value="cash">Cash</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="dana">Dana</option>
                            </select>
                        </div>

                        {{-- Upload bukti pembayaran --}}
                        <div class="mb-3">
                            <label for="payment_proof">Upload Bukti Pembayaran (jika ada)</label>
                            <input type="file" name="payment_proof" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-success">Simpan Pesanan</button>
                        <a href="{{ route('order.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        {{-- Select2 --}}
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

        {{-- Scanner --}}
        <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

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

            $('#productSelect').on('select2:select', function(e) {
                let data = e.params.data.product;
                if (!data) return;
                addToCart(data); // langsung tambah ke tabel
                $(this).val(null).trigger('change'); // reset select2
            });

            // Tambah produk dari Select2
            document.getElementById('addProductSelect').addEventListener('click', function() {
                let data = $('#productSelect').select2('data')[0];
                if (!data) return alert("Pilih produk dulu!");
                addToCart(data.product);
                $('#productSelect').val(null).trigger('change');
            });

            // ---------- Tambah produk manual (input text / scanner fisik) ----------
            document.getElementById('addProduct').addEventListener('click', function() {
                let code = document.getElementById('scanInput').value;
                if (!code) return alert("Masukkan kode produk!");

                fetch(`/api/order/scan/${code}`)
                    .then(res => res.json())
                    .then(product => {
                        if (product.error) {
                            alert(product.error);
                            return;
                        }
                        addToCart(product);
                        document.getElementById('scanInput').value = '';
                    });
            });

            // ---------- Kamera scanner ----------
            let html5QrcodeScanner;
            document.getElementById('startScan').addEventListener('click', function() {
                const reader = document.getElementById('reader');
                reader.style.display = "block";
                document.getElementById('stopScan').style.display = "inline-block";

                html5QrcodeScanner = new Html5Qrcode("reader");
                html5QrcodeScanner.start({
                        facingMode: "environment"
                    }, {
                        fps: 10,
                        qrbox: 250
                    },
                    (decodedText) => {
                        document.getElementById("scanInput").value = decodedText;
                        document.getElementById("addProduct").click(); // otomatis tambahkan produk
                    }
                ).catch(err => console.error("Camera error:", err));
            });

            // Tombol stop scan
            document.getElementById('stopScan').addEventListener('click', function() {
                if (html5QrcodeScanner) {
                    html5QrcodeScanner.stop().then(() => {
                        document.getElementById('reader').style.display = "none";
                        document.getElementById('stopScan').style.display = "none";
                    });
                }
            });

            // ---------- Tambah ke tabel ----------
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
                        <td><input type="number" name="products[${product.id}][qty]" value="1" min="1" class="form-control qty" onchange="updateSubtotal(this.closest('tr'), ${product.price})"></td>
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

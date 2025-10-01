<x-dashboard-layout :title="$title">
    <div class="row mb-3">
        <div class="col-12">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i> Terdapat beberapa kesalahan:
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->getMessages() as $key => $messages)
                            @foreach ($messages as $message)
                                <li>
                                    @php
                                        $productIndex = null;
                                        if (preg_match('/^product\.(\d+)\./', $key, $matches)) {
                                            $productIndex = (int) $matches[1] + 1;
                                        }
                                    @endphp

                                    @if ($productIndex)
                                        <strong>Produk #{{ $productIndex }}:</strong> {{ $message }}
                                    @else
                                        {{ $message }}
                                    @endif
                                </li>
                            @endforeach
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @php
                    $oldProducts = old('product', [[]]);
                @endphp

                <div id="product-wrapper">
                    @foreach ($oldProducts as $i => $prod)
                        <div class="card mb-3 product-item">
                            <div class="card-body">
                                <h5 class="card-title">Produk #{{ $i + 1 }}</h5>

                                <div class="mb-3">
                                    <label>Nama Produk</label>
                                    <input type="text" name="product[{{ $i }}][name]"
                                        value="{{ old("product.$i.name") }}"
                                        class="form-control {{ $errors->has("product.$i.name") ? 'is-invalid' : '' }}"
                                        placeholder="Kripik Balado" required>
                                    @error("product.$i.name")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label>Deskripsi</label>
                                    <textarea name="product[{{ $i }}][description]" id="description-{{ $i }}"
                                        class="form-control {{ $errors->has("product.$i.description") ? 'is-invalid' : '' }}">{{ old("product.$i.description") }}</textarea>
                                    @error("product.$i.description")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label>Harga</label>
                                        <input type="number" name="product[{{ $i }}][price]"
                                            value="{{ old("product.$i.price") }}"
                                            class="form-control {{ $errors->has("product.$i.price") ? 'is-invalid' : '' }}"
                                            placeholder="Rp" required>
                                        @error("product.$i.price")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Stok</label>
                                        <input type="number" name="product[{{ $i }}][stock]"
                                            value="{{ old("product.$i.stock") }}"
                                            class="form-control {{ $errors->has("product.$i.stock") ? 'is-invalid' : '' }}"
                                            placeholder="pcs" required>
                                        @error("product.$i.stock")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Berat (gram)</label>
                                        <input type="number" name="product[{{ $i }}][weight]"
                                            value="{{ old("product.$i.weight") }}"
                                            class="form-control {{ $errors->has("product.$i.weight") ? 'is-invalid' : '' }}"
                                            placeholder="gram">
                                        @error("product.$i.weight")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label>Bahan</label>
                                        <input type="text" name="product[{{ $i }}][ingredients]"
                                            value="{{ old("product.$i.ingredients") }}"
                                            class="form-control {{ $errors->has("product.$i.ingredients") ? 'is-invalid' : '' }}"
                                            placeholder="Singkong, cabai merah, ...">
                                        @error("product.$i.ingredients")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Rasa</label>
                                        <input type="text" name="product[{{ $i }}][taste]"
                                            value="{{ old("product.$i.taste") }}"
                                            class="form-control {{ $errors->has("product.$i.taste") ? 'is-invalid' : '' }}"
                                            placeholder="Pedas Manis Balado">
                                        @error("product.$i.taste")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Asal Produk</label>
                                        <input type="text" name="product[{{ $i }}][origin]"
                                            value="{{ old("product.$i.origin") }}"
                                            class="form-control {{ $errors->has("product.$i.origin") ? 'is-invalid' : '' }}"
                                            placeholder="Padang, Sumatera Barat">
                                        @error("product.$i.origin")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label>Kategori</label>
                                    <select name="product[{{ $i }}][category_id]"
                                        class="form-control {{ $errors->has("product.$i.category_id") ? 'is-invalid' : '' }}"
                                        required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old("product.$i.category_id") == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error("product.$i.category_id")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label>Gambar Produk</label>
                                    <input type="file" name="product[{{ $i }}][images][]"
                                        class="form-control product-images {{ $errors->has("product.$i.images") || $errors->has("product.$i.images.*") ? 'is-invalid' : '' }}"
                                        multiple accept="image/*" required>
                                    @error("product.$i.images")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @error("product.$i.images.*")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="preview-images mt-2 row">
                                        @if (old("product.$i.images"))
                                            @foreach (old("product.$i.images") as $image)
                                                <div class="col-md-3 mb-2">
                                                    <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail"
                                                        style="max-height: 150px;">
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>

                            </div>

                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-end gap-2 mb-3">
                    <button type="button" id="btnAddProduct" class="btn btn-secondary">+ Tambah Produk</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>

        </div>
    </div>

    @push('scripts')
        <script src="{{ url('https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js') }}"></script>
        <script>
            let productIndex = {{ count($oldProducts) }};

            @foreach ($oldProducts as $i => $prod)
                CKEDITOR.replace('description-{{ $i }}', {
                    versionCheck: false,
                });
            @endforeach

            $('#btnAddProduct').on('click', function() {
                let productHtml = `
                <div class="card mb-3 product-item">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title">Produk #${productIndex + 1}</h5>
                            <button type="button" class="btn btn-danger btn-sm btn-remove-product">
                                <i class="bi bi-trash text-light"></i>
                            </button>
                        </div>
                        <div class="mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="product[${productIndex}][name]" class="form-control" placeholder="Kripik Balado" required>
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="product[${productIndex}][description]" id="description-${productIndex}" class="form-control"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>Harga</label>
                                <input type="text" name="product[${productIndex}][price]" class="form-control" placeholder="Rp" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Stok</label>
                                <input type="number" name="product[${productIndex}][stock]" class="form-control" placeholder="pcs" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Berat (gram)</label>
                                <input type="number" name="product[${productIndex}][weight]" class="form-control" placeholder="gram">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>Bahan</label>
                                <input type="text" name="product[${productIndex}][material]" class="form-control" placeholder="Singkong, cabai merah, ...">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Rasa</label>
                                <input type="text" name="product[${productIndex}][flavor]" class="form-control" placeholder="Manis, asam, ...">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Asal Produk</label>
                                <input type="text" name="product[${productIndex}][origin]" class="form-control" placeholder="Padang, Sumatera Barat">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Kategori</label>
                            <select name="product[${productIndex}][category_id]" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Gambar Produk</label>
                            <input type="file" name="product[${productIndex}][images][]" class="form-control product-images" multiple accept="image/*" required>
                            <div class="preview-images mt-2 row"></div>
                        </div>
                    </div>
                </div>
            `;

                $('#product-wrapper').append(productHtml);
                CKEDITOR.replace(`description-${productIndex}`, {
                    versionCheck: false,
                });
                productIndex++;
            });

            // Hapus produk
            $(document).on('click', '.btn-remove-product', function() {
                $(this).closest('.product-item').remove();
            });

            // Preview gambar
            $(document).on('change', '.product-images', function() {
                let previewContainer = $(this).siblings('.preview-images');
                previewContainer.html('');
                let files = this.files;

                if (files) {
                    Array.from(files).forEach(file => {
                        let reader = new FileReader();
                        reader.onload = function(e) {
                            previewContainer.append(`
                            <div class="col-md-3 mb-2">
                                <img src="${e.target.result}" class="img-thumbnail" style="max-height: 150px;">
                            </div>
                        `);
                        };
                        reader.readAsDataURL(file);
                    });
                }
            });
        </script>
    @endpush

</x-dashboard-layout>

<x-dashboard-layout :title="$title">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('/css/dashboard/product.css') }}">
        <style>
            label.required::after {
                content: " *";
                color: red;
            }
        </style>
    @endpush

    <div class="row mb-3">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i> Terdapat beberapa kesalahan:
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="card mb-3 product-item">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="required">Nama Produk</label>
                            <input type="text" name="product[0][name]"
                                value="{{ old('product.0.name', $product->name) }}"
                                class="form-control {{ $errors->has('product.0.name') ? 'is-invalid' : '' }}" required>
                            @error('product.0.name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="required">Deskripsi</label>
                            <textarea name="product[0][description]" id="description"
                                class="form-control {{ $errors->has('product.0.description') ? 'is-invalid' : '' }}" required>{{ old('product.0.description', $product->description) }}</textarea>
                            @error('product.0.description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="required">Harga</label>
                                <input type="number" name="product[0][price]"
                                    value="{{ old('product.0.price', $product->price) }}"
                                    class="form-control {{ $errors->has('product.0.price') ? 'is-invalid' : '' }}"
                                    required>
                                @error('product.0.price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="required">Stok</label>
                                <input type="number" name="product[0][stock]"
                                    value="{{ old('product.0.stock', $product->stock) }}"
                                    class="form-control {{ $errors->has('product.0.stock') ? 'is-invalid' : '' }}"
                                    required>
                                @error('product.0.stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Berat (gram)</label>
                                <input type="number" name="product[0][weight]"
                                    value="{{ old('product.0.weight', $product->weight) }}"
                                    class="form-control {{ $errors->has('product.0.weight') ? 'is-invalid' : '' }}">
                                @error('product.0.weight')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>Bahan</label>
                                <input type="text" name="product[0][ingredients]"
                                    value="{{ old('product.0.ingredients', $product->ingredients) }}"
                                    class="form-control {{ $errors->has('product.0.ingredients') ? 'is-invalid' : '' }}">
                                @error('product.0.ingredients')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Rasa</label>
                                <input type="text" name="product[0][taste]"
                                    value="{{ old('product.0.taste', $product->taste) }}"
                                    class="form-control {{ $errors->has('product.0.taste') ? 'is-invalid' : '' }}">
                                @error('product.0.taste')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Asal Produk</label>
                                <input type="text" name="product[0][origin]"
                                    value="{{ old('product.0.origin', $product->origin) }}"
                                    class="form-control {{ $errors->has('product.0.origin') ? 'is-invalid' : '' }}">
                                @error('product.0.origin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="required">Kategori</label>
                            <select name="product[0][category_id]"
                                class="form-control {{ $errors->has('product.0.category_id') ? 'is-invalid' : '' }}"
                                required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('product.0.category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('product.0.category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Bagian gambar --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        @forelse ($product->images as $image)
                            <div class="col-md-4 mb-3">
                                <div class="productImage-container">
                                    <img src="{{ Storage::url($image->path) }}" alt="Product Image"
                                        class="w-100 product-image">
                                    <form action="{{ route('product.imageDelete', $image->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-product-image-btn"
                                            onclick="return confirm('Kamu yakin ingin menghapus gambar ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-center">Tidak ada gambar</p>
                        @endforelse

                        <div class="col-12 mt-3">
                            <form action="{{ route('product.imagesUpload', $product->id) }}" method="POST"
                                enctype="multipart/form-data" id="uploadForm">
                                @csrf
                                <input type="file" name="photos[]" id="file" class="d-none" multiple
                                    onchange="handleFileSelect()">
                                <button class="btn btn-secondary btn-block w-100" type="button"
                                    onclick="triggerFileInput()">Tambah Gambar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ url('https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js') }}"></script>
        <script>
            CKEDITOR.replace('description', {
                versionCheck: false
            });

            function triggerFileInput() {
                document.getElementById("file").click();
            }

            function handleFileSelect() {
                document.getElementById("uploadForm").submit();
            }
        </script>
    @endpush
</x-dashboard-layout>

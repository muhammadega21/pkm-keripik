<x-dashboard-layout :title="$title">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('/css/dashboard/product.css') }}">
    @endpush
    <div class="row mb-3">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div id="product-wrapper">
                    <div class="card mb-3 product-item">
                        <div class="card-body">
                            <div class="mb-3">
                                <label>Nama Produk</label>
                                <input type="text" name="product[0][name]"
                                    value="{{ old('product.name', $product->name) }}"
                                    class="form-control {{ $errors->has('product.name') ? 'is-invalid' : '' }}">
                                @error('product.name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label>Deskripsi</label>
                                <textarea name="product[0][description]" id="description"
                                    class="form-control {{ $errors->has('product.description') ? 'is-invalid' : '' }}">{{ old('product.description', $product->description) }}</textarea>
                                @error('product.description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label>Harga</label>
                                <input type="number" name="product[0][price]"
                                    value="{{ old('product.price', $product->price) }}"
                                    class="form-control {{ $errors->has('product.price') ? 'is-invalid' : '' }}">
                                @error('product.price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label>Stok</label>
                                <input type="number" name="product[0][stock]"
                                    value="{{ old('product.stock', $product->stock) }}"
                                    class="form-control {{ $errors->has('product.stock') ? 'is-invalid' : '' }}">
                                @error('product.stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label>Kategori</label>
                                <select name="product[0][category_id]"
                                    class="form-control {{ $errors->has('product.category_id') ? 'is-invalid' : '' }}">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('product.category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('product.category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-flex justify-content-end">

                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </div>

                </div>

            </form>
        </div>
    </div>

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
                versionCheck: false,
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

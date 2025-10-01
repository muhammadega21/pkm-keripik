<x-dashboard-layout :title="$title">
    <div class="row">
        <div class="col-12">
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
        </div>
        <div class="col-12">
            <form action="{{ route('category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div id="category-wrapper">
                    <div class="card mb-3 category-item">
                        <div class="card-body">
                            <h5 class="card-title">Edit Kategori</h5>
                            <div class="mb-3">
                                <label>Nama Kategori</label>
                                <input type="text" name="category[0][name]"
                                    value="{{ old('name', $category->name) }}"
                                    class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Gambar Kategori</label>
                        <input type="file" name="category[0][image]" id="image"
                            class="form-control {{ $errors->has('image') ? 'is-invalid' : '' }}" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="preview-image mt-2">
                            @if ($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" class="img-thumbnail"
                                    style="max-height: 150px;">
                            @endif
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('image').addEventListener('change', function(event) {
                const previewContainer = document.querySelector('.preview-image');
                previewContainer.innerHTML = '';

                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.classList.add('img-thumbnail');
                        img.style.maxHeight = '150px';
                        previewContainer.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });
        </script>
    @endpush
</x-dashboard-layout>

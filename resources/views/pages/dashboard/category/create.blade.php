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
                                        $categoryIndex = null;
                                        if (preg_match('/^category\.(\d+)\./', $key, $matches)) {
                                            $categoryIndex = (int) $matches[1] + 1;
                                        }
                                    @endphp

                                    @if ($categoryIndex)
                                        <strong>Kategori #{{ $categoryIndex }}:</strong> {{ $message }}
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
            <form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @php
                    $oldCategories = old('category', [[]]);
                @endphp

                <div id="category-wrapper">
                    @foreach ($oldCategories as $i => $data)
                        <div class="card mb-3 category-item">
                            <div class="card-body">
                                <h5 class="card-title">Kategori #{{ $i + 1 }}</h5>

                                <div class="mb-3">
                                    <label>Nama Kategori</label>
                                    <input type="text" name="category[{{ $i }}][name]"
                                        value="{{ old("category.$i.name") }}"
                                        class="form-control {{ $errors->has("category.$i.name") ? 'is-invalid' : '' }}">
                                    @error("category.$i.name")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label>Gambar Kategori</label>
                                    <input type="file" name="category[{{ $i }}][image]"
                                        class="form-control category-image {{ $errors->has("category.$i.image") ? 'is-invalid' : '' }}"
                                        accept="image/*">
                                    @error("category.$i.image")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <div class="preview-image mt-2">
                                        @if (old("category.$i.image"))
                                            <img src="{{ asset('storage/' . old("category.$i.image")) }}"
                                                class="img-thumbnail" style="max-height: 150px;">
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-end gap-2 mb-3">
                    <button type="button" id="btnAddCategory" class="btn btn-secondary">+ Tambah Kategori</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>

        </div>
    </div>

    @push('scripts')
        <script>
            let categoryIndex = {{ count($oldCategories) }};

            $('#btnAddCategory').on('click', function() {
                let categoryHtml = `
                <div class="card mb-3 category-item">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title">Kategori #${categoryIndex + 1}</h5>
                            <button type="button" class="btn btn-danger btn-sm btn-remove-category">
                                <i class="bi bi-trash text-light"></i>
                            </button>
                        </div>
                        <div class="mb-3">
                            <label>Nama Kategori</label>
                            <input type="text" name="category[${categoryIndex}][name]" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Gambar Kategori</label>
                            <input type="file" name="category[${categoryIndex}][image]" class="form-control category-image" accept="image/*">
                            <div class="preview-image mt-2"></div>
                        </div>
                    </div>
                </div>
            `;

                $('#category-wrapper').append(categoryHtml);
                categoryIndex++;
            });

            // Hapus kategori
            $(document).on('click', '.btn-remove-category', function() {
                $(this).closest('.category-item').remove();
            });

            // Preview gambar
            $(document).on('change', '.category-image', function() {
                let previewContainer = $(this).siblings('.preview-image');
                previewContainer.html('');
                let file = this.files[0];

                if (file) {
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        previewContainer.html(`
                <img src="${e.target.result}" class="img-thumbnail" style="max-height: 150px;">
            `);
                    };
                    reader.readAsDataURL(file);
                }
            });
        </script>
    @endpush

</x-dashboard-layout>

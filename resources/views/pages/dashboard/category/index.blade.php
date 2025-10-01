<x-dashboard-layout :title="$title">
    @push('styles')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    @endpush

    <div class="row">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <div class="d-flex align-items-center gap-1 mb-3">
                <button id="deleteSelected" class="btn btn-danger d-none">Hapus Terpilih</button>
                <a href="{{ route('category.create') }}" class="btn btn-primary">Tambah Kategori</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-hover" id="categoryTable">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAll"></th>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Gambar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#categoryTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('category.index') }}",
                    columns: [{
                            data: 'id',
                            name: 'id',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                return `<input type="checkbox" class="selectItem" value="${data}">`;
                            }
                        },
                        {
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'image',
                            name: 'image',
                            orderable: false,
                            searchable: false,
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ],
                })

                // Select/Deselect All
                $('#selectAll').on('click', function() {
                    $('.selectItem').prop('checked', $(this).prop('checked'));
                    toggleDeleteButton();
                });

                // Individual Checkbox Change
                $(document).on('change', '.selectItem', function() {
                    toggleDeleteButton();
                });

                // Delete Selected
                $('#deleteSelected').on('click', function() {
                    let ids = [];
                    $('.selectItem:checked').each(function() {
                        ids.push($(this).val());
                    });

                    if (ids.length === 0) {
                        alert("Pilih kategori terlebih dahulu!");
                        return;
                    }

                    if (confirm("Yakin ingin menghapus kategori terpilih?")) {
                        $.ajax({
                            url: "{{ route('category.massDestroy') }}",
                            type: "DELETE",
                            data: {
                                ids: ids,
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                alert(response.success || response.error);
                                location.reload();
                            }
                        });
                    }
                });

                // Toggle Delete Button
                function toggleDeleteButton() {
                    if ($('.selectItem:checked').length > 0) {
                        $('#deleteSelected').removeClass('d-none');
                    } else {
                        $('#deleteSelected').addClass('d-none');
                    }
                }
            });
        </script>
    @endpush
</x-dashboard-layout>

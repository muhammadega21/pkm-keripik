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
                <a href="{{ route('order.create') }}" class="btn btn-primary">Tambah Pesanan</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <!-- Modal Detail Pesanan -->
                        <div class="modal fade" id="orderDetailModal" tabindex="-1" aria-labelledby="orderDetailLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail Pesanan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <p><strong>Kode Pesanan:</strong> <span id="detailCode"></span></p>
                                                <p><strong>Customer:</strong> <span id="detailName"></span></p>
                                                <p><strong>No Telp:</strong> <span id="detailPhone"></span></p>
                                                <p><strong>Alamat:</strong> <span id="detailAddress"></span></p>
                                                <p><strong>Status:</strong> <span id="detailStatus"></span></p>
                                                <p><strong>Tipe Pesanan:</strong> <span id="detailOrderType"></span></p>
                                                <p><strong>Total:</strong> Rp <span id="detailTotal"></span></p>
                                                <p><strong>Metode Pembayaran:</strong> <span
                                                        id="detailPaymentMethod"></span></p>
                                            </div>
                                            <div class="col-md-6">
                                                <p>
                                                    <strong>Bukti Pembayaran:</strong><br>
                                                    <a href="#" id="detailPaymentProofLink" target="_blank">
                                                        <img id="detailPaymentProof" src="#"
                                                            alt="Bukti Pembayaran"
                                                            style="max-width: 100%; max-height: 100%; border:1px solid #ccc; padding:2px;">
                                                    </a>
                                                </p>
                                            </div>
                                        </div>

                                        <hr>

                                        <h6>Produk:</h6>
                                        <table class="table table-bordered" id="detailTable">
                                            <thead>
                                                <tr>
                                                    <th>Nama Produk</th>
                                                    <th>SKU</th>
                                                    <th>Qty</th>
                                                    <th>Harga</th>
                                                    <th>Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <table class="table table-hover" id="orderTable">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAll"></th>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Customer</th>
                                    <th>Produk</th>
                                    <th>Total</th>
                                    <th>Tipe Pesanan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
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
                $('#orderTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('order.index') }}",
                    columns: [{
                            data: 'id',
                            orderable: false,
                            searchable: false,
                            render: function(data) {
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
                            data: 'code',
                            name: 'code',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'customer',
                            name: 'customer',
                            orderable: false,
                        },
                        {
                            data: 'products',
                            name: 'products',
                            orderable: false,

                        },
                        {
                            data: 'total_price',
                            name: 'total_price'
                        },
                        {
                            data: 'order_type',
                            name: 'order_type'
                        },
                        {
                            data: 'status',
                            name: 'status',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        },
                    ]
                });

                // Checkbox: Select/Deselect All
                $('#selectAll').on('click', function() {
                    $('.selectItem').prop('checked', $(this).prop('checked'));
                    toggleDeleteButton();
                });

                $(document).on('change', '.selectItem', function() {
                    toggleDeleteButton();
                });

                $('#deleteSelected').on('click', function() {
                    let ids = [];
                    $('.selectItem:checked').each(function() {
                        ids.push($(this).val());
                    });

                    if (ids.length === 0) {
                        alert("Pilih pesanan terlebih dahulu!");
                        return;
                    }

                    if (confirm("Yakin ingin menghapus pesanan terpilih?")) {
                        $.ajax({
                            url: "{{ route('order.massDestroy') }}",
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

                function toggleDeleteButton() {
                    if ($('.selectItem:checked').length > 0) {
                        $('#deleteSelected').removeClass('d-none');
                    } else {
                        $('#deleteSelected').addClass('d-none');
                    }
                }

                $(document).on('click', '.btn-detail', function() {
                    let orderId = $(this).data('id');

                    $.ajax({
                        url: `/dashboard/orders/${orderId}/detail`,
                        type: 'GET',
                        success: function(res) {
                            let tbody = $('#detailTable tbody');
                            tbody.empty();

                            res.items.forEach(item => {
                                tbody.append(`
                    <tr>
                        <td>${item.product.name}</td>
                        <td>${item.product.sku}</td>
                        <td>${item.quantity}</td>
                        <td>${item.price}</td>
                        <td>${(item.quantity * item.price).toFixed(2)}</td>
                    </tr>
                `);
                            });

                            $('#detailTotal').text(res.total_price);
                            $('#detailName').text(res.customer_name);
                            $('#detailPhone').text(res.customer_phone);
                            $('#detailAddress').text(res.customer_address);
                            $('#detailStatus').html(res.status);
                            $('#detailOrderType').html(res.order_type);
                            $('#detailCode').text(res.code);
                            $('#detailPaymentMethod').text(res.payment_method);

                            if (res.payment_proof) {
                                $('#detailPaymentProof').attr('src', res.payment_proof);
                                $('#detailPaymentProofLink').attr('href', res.payment_proof);
                                $('#detailPaymentProof').show();
                            } else {
                                $('#detailPaymentProof').hide();
                                $('#detailPaymentProofLink').attr('href', '#');
                            }

                            $('#orderDetailModal').modal('show');
                        }
                    });
                });


            });
        </script>
    @endpush
</x-dashboard-layout>

<x-dashboard-layout :title="$title">
    @push('styles')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
        <style>
            .dt-button.btn {
                color: #fff !important;
            }

            .dt-button.btn-success {
                background-color: #198754 !important;
                border-color: #198754 !important;
            }

            .dt-button.btn-danger {
                background-color: #dc3545 !important;
                border-color: #dc3545 !important;
            }

            .dt-button.btn-info {
                background-color: #0d6ff0 !important;
                border-color: #0d6ff0 !important;
                color: #fff !important;
            }
        </style>
    @endpush
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <!-- Filter -->
                    <form id="filterForm" class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label for="start_date" class="form-label">Dari Tanggal</label>
                            <input type="date" id="start_date" name="start_date" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date" class="form-label">Sampai Tanggal</label>
                            <input type="date" id="end_date" name="end_date" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="">Semua</option>
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="button" id="filterBtn" class="btn btn-primary me-2">Filter</button>
                            <a href="{{ route('report.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover" id="reportsTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Customer</th>
                                    <th>Produk</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tipe Pesanan</th>
                                    <th>Metode Pembayaran</th>
                                    <th>Alamat Pengiriman</th>
                                    <th>Bukti Pembayaran</th>
                                    <th>Tanggal</th>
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
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
        <script>
            $(function() {
                let table = $('#reportsTable').DataTable({
                    processing: true,
                    serverSide: true,
                    dom: 'Bfrtip', // aktifkan buttons
                    buttons: [{
                            extend: 'excelHtml5',
                            title: 'Laporan Pesanan',
                            text: '<i class="bi bi-file-earmark-excel"></i> Export Excel',
                            className: 'btn btn-success btn-sm me-2',
                            exportOptions: {
                                columns: ':not(:nth-child(10))'
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Laporan Pesanan',
                            orientation: 'landscape',
                            pageSize: 'A4',
                            text: '<i class="bi bi-file-earmark-pdf"></i> Export PDF',
                            className: 'btn btn-danger btn-sm me-2',
                            exportOptions: {
                                columns: ':not(:nth-child(10))'
                            }

                        },
                        {
                            extend: 'print',
                            title: 'Laporan Pesanan',
                            text: '<i class="bi bi-printer"></i> Print',
                            className: 'btn btn-info btn-sm',
                            exportOptions: {
                                columns: ':not(:nth-child(10))'
                            }
                        }
                    ],
                    ajax: {
                        url: "{{ route('report.index') }}",
                        data: function(d) {
                            d.start_date = $('#start_date').val();
                            d.end_date = $('#end_date').val();
                            d.status = $('#status').val();
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'code',
                            name: 'code',
                            orderable: false,
                        },
                        {
                            data: 'customer',
                            name: 'customer'
                        },
                        {
                            data: 'products',
                            name: 'products',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                return '<span class="text-nowrap">' + data + "</span>";
                            }
                        },
                        {
                            data: 'total_price',
                            name: 'total_price'
                        },
                        {
                            data: 'status',
                            name: 'status'
                        },

                        {
                            data: 'order_type',
                            name: 'order_type',
                            orderable: false,
                            searchable: false
                        },
                        {
                            name: 'payment_method',
                            data: 'payment_method',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'shipping_address',
                            name: 'shipping_address',
                            orderable: false,
                            searchable: false,

                        },
                        {
                            data: 'payment_proof',
                            name: 'payment_proof',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'created_at',
                            name: 'created_at',
                            render: function(data, type, row) {
                                return '<span class="text-nowrap">' + data + "</span>";
                            }
                        },
                    ]
                });

                // Apply filter
                $('#filterBtn').on('click', function() {
                    table.ajax.reload();
                });
            });
        </script>
    @endpush
</x-dashboard-layout>

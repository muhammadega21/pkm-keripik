<x-dashboard-layout :title="$title">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/dashboard/card.css') }}">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    @endpush
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-2">
                <div class="card-body">
                    <div class="card-title">Customer</div>
                    <div class="card-subtitle">{{ $customers }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-2">
                <div class="card-body">
                    <div class="card-title">Pesanan Bulan Ini</div>
                    <div class="card-subtitle">{{ $orders }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-2">
                <div class="card-body">
                    <div class="card-title">Produk</div>
                    <div class="card-subtitle">{{ $products }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="row my-3">
        <div class="col-12">
            <h5 class="mb-4">Pesanan Terbaru</h5>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="dashboardTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Customer</th>
                                    <th>Produk</th>
                                    <th>Total Harga</th>
                                    <th>Tipe Pesanan</th>
                                    <th>Metode Pembayaran</th>
                                    <th>Status</th>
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
                $('#dashboardTable').DataTable({
                    processing: true,
                    serverSide: true,
                    lengthChange: false,
                    info: false,
                    paging: false,
                    searching: false,

                    ajax: "{{ route('dashboard') }}",
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'customer',
                            name: 'customer'
                        },
                        {
                            data: 'product',
                            name: 'product',
                            orderable: false,
                        },
                        {
                            data: 'total_price',
                            name: 'total_price',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'order_type',
                            name: 'order_type',
                            render: function(data, type, row) {
                                if (data === 'online') {
                                    return '<span class="badge bg-success">Online</span>';
                                } else if (data === 'offline') {
                                    return '<span class="badge bg-secondary">Offline</span>';
                                } else {
                                    return data;
                                }
                            }
                        },
                        {
                            data: 'payment_method',
                            name: 'payment_method',
                            orderable: false,
                            searchable: false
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
                    ],
                });
            });
        </script>
    @endpush
</x-dashboard-layout>

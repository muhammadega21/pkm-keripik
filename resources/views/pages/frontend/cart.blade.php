<x-frontend-layout :title="$title">
    @push('styles')
        <script src='https://code.jquery.com/jquery-3.7.0.min.js'
            integrity='sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=' crossorigin='anonymous'></script>
    @endpush
    <section class="m-4">
        @if (session()->has('success'))
            <div role="alert" class="alert alert-success alert-soft mb-4">
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if ($cart)
            @foreach ($cart->items as $item)
                <div class="bg-white rounded-lg shadow-md p-4 mb-4 cart-item">
                    <div class="flex items-center gap-3">
                        @if ($item->product->images->count() > 0)
                            <img src="{{ asset('storage/' . $item->product->images->first()->path) }}"
                                alt="{{ $item->product->name }}" class="w-20 h-20 object-cover rounded-md">
                        @else
                            <img src="{{ asset('images/no-image.png') }}" alt="{{ $item->product->name }}"
                                class="w-20 h-20 object-cover rounded-md">
                        @endif

                        <div class="flex-1">
                            <h2 class="font-semibold text-sm sm:text-base">
                                {{ $item->product->name }}
                            </h2>
                            <p class="text-[var(--primary-color)] font-bold">
                                Rp {{ number_format($item->product->price, 0, ',', '.') }}
                            </p>

                            <!-- Quantity Control -->
                            <div class="flex items-center gap-2 mt-2">
                                @if ($item->quantity == 1)
                                    <button type="button" class="btn btn-xs qty-minus">-</button>
                                @else
                                    <form action="{{ route('cart.minus', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-xs qty-minus">-</button>
                                    </form>
                                @endif
                                <span class="px-3 qty">{{ $item->quantity }}</span>
                                <form action="{{ route('cart.plus', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-xs qty-plus">+</button>
                                </form>
                            </div>
                        </div>

                        <!-- Total harga per item -->
                        <div class="text-right font-semibold w-20 item-total">
                            Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                        </div>
                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST"
                            onsubmit="return confirm('Hapus item ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-xs bg-red-500"><img src="/images/trash.svg"
                                    alt="delete" width="18"></button>
                        </form>
                    </div>
                </div>
            @endforeach
            <form action="{{ route('checkout') }}" method="POST">
                @csrf
                <!-- Alamat Pengiriman -->
                <div class="bg-white rounded-lg shadow-md p-4 mb-4">
                    <h2 class="font-semibold mb-4 text-lg">Isi Alamat
                        Pengiriman</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nama Penerima -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama
                                Penerima <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" placeholder="Contoh: Budi Santoso"
                                class="mt-1 block w-full shadow-sm sm:text-sm border border-gray-300 rounded-md p-2 "
                                value="{{ $user->name }}" required>
                        </div>

                        <!-- Nomor Telepon -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Nomor
                                Telepon <span class="text-red-500">*</span></label>
                            <input type="tel" id="phone" name="phone" placeholder="08xxxxxxxxxx"
                                class="mt-1 block w-full shadow-sm sm:text-sm border border-gray-300 rounded-md p-2 "
                                value="{{ $user->phone_number }}" required>
                        </div>

                        <!-- Provinsi -->
                        <div>
                            <label for="province" class="block text-sm font-medium">Provinsi<span
                                    class="text-red-500">*</span></label>
                            <select id="province" name="province_id"
                                class="mt-1 block w-full shadow-sm sm:text-sm border border-gray-300 rounded-md p-2 bg-white "
                                required>
                                <option value="">-- Pilih Provinsi --</option>
                                @foreach ($provinces as $province)
                                    <option value="{{ $province->id }}"
                                        {{ $user->province_id == $province->id ? 'selected' : '' }}>
                                        {{ $province->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Kota -->
                        <div>
                            <label for="regency" class="block text-sm font-medium">Kota/Kabupaten <span
                                    class="text-red-500">*</span></label>
                            <select id="regency" name="regency_id"
                                class="mt-1 block w-full shadow-sm sm:text-sm border border-gray-300 rounded-md p-2 bg-white "
                                required>
                                <option value="">-- Pilih Kota/Kabupaten --</option>
                            </select>
                        </div>

                        <!-- Kecamatan -->
                        <div>
                            <label for="district" class="block text-sm font-medium">Kecamatan <span
                                    class="text-red-500">*</span></label>
                            <select id="district" name="district_id"
                                class="mt-1 block w-full shadow-sm sm:text-sm border border-gray-300 rounded-md p-2 bg-white "
                                required>
                                <option value="">-- Pilih Kecamatan --</option>
                            </select>
                        </div>

                        <!-- Kelurahan -->
                        <div>
                            <label for="village" class="block text-sm font-medium">Kelurahan/Desa <span
                                    class="text-red-500">*</span></label>
                            <select id="village" name="village_id"
                                class="mt-1 block w-full shadow-sm sm:text-sm border border-gray-300 rounded-md p-2 bg-white "
                                required>
                                <option value="">-- Pilih Kelurahan/Desa --</option>
                            </select>
                        </div>

                        <!-- Kode Pos -->
                        <div>
                            <label for="postal-code" class="block text-sm font-medium text-gray-700">Kode
                                Pos <span class="text-red-500">*</span></label>
                            <input type="text" id="postal-code" name="zip_code" placeholder="Contoh: 40123"
                                class="mt-1 block w-full shadow-sm sm:text-sm border border-gray-300 rounded-md p-2 "
                                value="{{ $user->zip_code }}" required>
                        </div>

                        <!-- Alamat Lengkap -->
                        <div class="sm:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700">Alamat
                                Lengkap <span class="text-red-500">*</span></label>
                            <textarea name="address" id="address" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, Kelurahan"
                                class="mt-1 block w-full shadow-sm sm:text-sm border border-gray-300 rounded-md p-2 " required>{{ $user->detail_address }}</textarea>
                        </div>

                        <!-- Catatan Tambahan -->
                        <div class="sm:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-700">Catatan
                                Tambahan</label>
                            <textarea name="notes" id="notes" rows="2" placeholder="Contoh: Rumah cat hijau pagar putih"
                                class="mt-1 block w-full shadow-sm sm:text-sm border border-gray-300 rounded-md p-2 ">{{ $user->notes }}</textarea>
                        </div>
                    </div>
                </div>


                <!-- Ringkasan Belanja -->
                <div class="bg-white rounded-lg shadow-[0_0_10px_0_rgba(0,0,0,0.1)] sticky bottom-0 z-[100] p-4">
                    <div class="flex justify-between items-center mb-3">
                        <span class="font-medium">Total ({{ $totalItem }}
                            produk)</span>
                        <span class="text-[var(--primary-color)] text-lg font-bold" id="cart-total">Rp
                            {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <button
                        class="w-full bg-[var(--primary-color)] text-white py-3 rounded-md font-semibold hover:bg-[#c40200] cursor-pointer">
                        Checkout
                    </button>
                </div>
            </form>
        @else
            <p class="text-center">Tidak ada produk dalam keranjang</p>
        @endif


    </section>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // Fungsi untuk preload data
                function loadRegencies(province_id, selected_id = null) {
                    if (province_id) {
                        $.get('/api/regencies/' + province_id, function(data) {
                            $('#regency').html('<option value="">-- Pilih Kota/Kabupaten --</option>');
                            $.each(data, function(key, regency) {
                                let selected = (selected_id == regency.id) ? 'selected' : '';
                                $('#regency').append('<option value="' + regency.id + '" ' + selected +
                                    '>' +
                                    regency.name + '</option>');
                            });
                        });
                    }
                }

                function loadDistricts(regency_id, selected_id = null) {
                    if (regency_id) {
                        $.get('/api/districts/' + regency_id, function(data) {
                            $('#district').html('<option value="">-- Pilih Kecamatan --</option>');
                            $.each(data, function(key, district) {
                                let selected = (selected_id == district.id) ? 'selected' : '';
                                $('#district').append('<option value="' + district.id + '" ' +
                                    selected + '>' +
                                    district.name + '</option>');
                            });
                        });
                    }
                }

                function loadVillages(district_id, selected_id = null) {
                    if (district_id) {
                        $.get('/api/villages/' + district_id, function(data) {
                            $('#village').html('<option value="">-- Pilih Desa --</option>');
                            $.each(data, function(key, village) {
                                let selected = (selected_id == village.id) ? 'selected' : '';
                                $('#village').append('<option value="' + village.id + '" ' + selected +
                                    '>' +
                                    village.name + '</option>');
                            });
                        });
                    }
                }

                // Event normal (saat user ganti manual)
                $('#province').on('change', function() {
                    let province_id = $(this).val();
                    $('#regency').html('<option value="">Loading...</option>');
                    $('#district').html('<option value="">-- Pilih Kecamatan --</option>');
                    $('#village').html('<option value="">-- Pilih Desa --</option>');
                    loadRegencies(province_id);
                });

                $('#regency').on('change', function() {
                    let regency_id = $(this).val();
                    $('#district').html('<option value="">Loading...</option>');
                    $('#village').html('<option value="">-- Pilih Desa --</option>');
                    loadDistricts(regency_id);
                });

                $('#district').on('change', function() {
                    let district_id = $(this).val();
                    $('#village').html('<option value="">Loading...</option>');
                    loadVillages(district_id);
                });

                // === PRELOAD DATA USER ===
                let province_id = "{{ $user->province_id }}";
                let regency_id = "{{ $user->regency_id }}";
                let district_id = "{{ $user->district_id }}";
                let village_id = "{{ $user->village_id }}";

                if (province_id) {
                    loadRegencies(province_id, regency_id);
                }
                if (regency_id) {
                    loadDistricts(regency_id, district_id);
                }
                if (district_id) {
                    loadVillages(district_id, village_id);
                }
            });
        </script>
    @endpush
</x-frontend-layout>


<x-app-layout>
    <script src="https://cdn.tailwindcss.com"></script>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Online Laundry') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg shadow-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-xl shadow space-y-4">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2">
                Layanan Kami
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($services as $item)
                    <div class="border rounded-lg p-4 bg-blue-50/40 hover:shadow transition">
                        <h4 class="font-bold text-gray-800 text-base">
                            {{ $item->nama_layanan }}
                        </h4>

                        <p class="text-blue-700 font-extrabold text-lg mt-1">
                            Rp {{ number_format($item->harga_dasar, 0, ',', '.') }}

                            <span class="text-xs font-normal text-gray-500">
                                / {{ $item->satuan }}
                            </span>
                        </p>

                        <p class="text-xs text-gray-600 mt-2">
                            {{ $item->deskripsi }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow space-y-4">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2">
                Form Pemesanan Layanan Laundry
            </h3>

            <form action="{{ route('user.order.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Pilih Opsi Layanan
                        </label>

                        <select name="service_id" required
                            class="w-full border-gray-300 rounded-lg p-2.5 border text-sm">

                            <option value="">Pilih Layanan Laundry</option>

                            @foreach($services as $service)
                                <option value="{{ $service->id }}">
                                    {{ $service->nama_layanan }}
                                    (Rp {{ number_format($service->harga_dasar, 0, ',', '.') }}/{{ $service->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Pilih Kecepatan Pengerjaan
                        </label>

                        <select name="jenis_layanan" required
                            class="w-full border-gray-300 rounded-lg p-2.5 border text-sm">

                            <option value="reguler">
                                Reguler (2-3 Hari) | Tanpa Biaya Tambahan
                            </option>

                            <option value="express">
                                express (1 Hari / 24 Jam) | +Rp 5.000 / satuan
                            </option>

                            <option value="superkilat">
                                superkilat (6 Jam) | +Rp 10.000 / satuan
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Berat (kg) / Jumlah (pcs)
                        </label>

                        <input type="number" name="jumlah" min="1" value="1" required
                            class="w-full border-gray-300 rounded-lg p-2.5 border text-sm"
                            placeholder="Masukkan angka (contoh: 3)">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Catatan / Alamat (Opsional)
                    </label>

                    <textarea name="catatan" rows="2"
                        class="w-full border-gray-300 rounded-lg p-2.5 border text-sm"
                        placeholder="Contoh: Tolong jangan pakai pemutih, jemput di Jl. Melati No. 10..."></textarea>
                </div>

                <div>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-lg text-sm shadow">
                        Buat Pesanan Laundry Sekarang
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white p-6 rounded-xl shadow space-y-4">
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2">
                Riwayat Pesanan Saya
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 border-b">
                            <th class="p-3">Tanggal Pesan</th>
                            <th class="p-3">Layanan</th>
                            <th class="p-3">jenis layanan</th>
                            <th class="p-3">Jumlah</th>
                            <th class="p-3">Total Bayar</th>
                            <th class="p-3">Catatan</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse($myTransactions as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="p-3 text-gray-600">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </td>

                                <td class="p-3 font-semibold text-gray-800">
                                    {{ $order->service->nama_layanan ?? '-' }}
                                </td>

                                <td class="p-3 capitalize">
                                    {{ str_replace('_', ' ', $order->jenis_layanan) }}

                                    @if($order->biaya_tambahan_per_satuan > 0)
                                        <span class="text-xs text-gray-500">
                                            (+Rp {{ number_format($order->biaya_tambahan_per_satuan, 0, ',', '.') }}/satuan)
                                        </span>
                                    @endif
                                </td>

                                <td class="p-3">
                                    {{ $order->jumlah }} {{ $order->service->satuan ?? 'kg' }}
                                </td>

                                <td class="p-3 font-bold text-blue-700">
                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                </td>

                                <td class="p-3 text-gray-600">
                                    {{ $order->catatan ?: '-' }}
                                </td>

                                <td class="p-3">
                                    @if($order->status === 'pending')
                                        <span class="bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full text-xs font-semibold">
                                            Menunggu (Pending)
                                        </span>
                                    @elseif($order->status === 'diproses')
                                        <span class="bg-blue-100 text-blue-800 px-2.5 py-1 rounded-full text-xs font-semibold">
                                            Sedang Diproses
                                        </span>
                                    @else
                                        <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full text-xs font-semibold">
                                            Selesai
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-4 text-center text-gray-500">
                                    Kamu belum memiliki riwayat pesanan laundry.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>

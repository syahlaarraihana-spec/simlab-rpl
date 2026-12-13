<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Peminjaman Saya</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-emerald-100 text-emerald-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Barang</th>
                            <th class="px-4 py-3">Jumlah</th>
                            <th class="px-4 py-3">Tgl Pinjam</th>
                            <th class="px-4 py-3">Rencana Kembali</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($peminjamans as $p)
                            @php
                                $badge = match ($p->status_transaksi) {
                                    'Pending' => 'bg-amber-100 text-amber-800',
                                    'Disetujui' => 'bg-sky-100 text-sky-800',
                                    'Dikembalikan' => 'bg-emerald-100 text-emerald-800',
                                    'Ditolak' => 'bg-rose-100 text-rose-800',
                                };
                            @endphp
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $p->kode_transaksi }}</td>
                                <td class="px-4 py-3">{{ $p->barang->nama_barang }}</td>
                                <td class="px-4 py-3">{{ $p->jumlah }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $p->tanggal_kembali_rencana->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                        {{ $p->status_transaksi }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $p->catatan_laboran ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada riwayat peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $peminjamans->links() }}</div>
        </div>
    </div>
</x-app-layout>
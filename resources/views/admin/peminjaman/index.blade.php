<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Persetujuan Peminjaman</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-emerald-100 text-emerald-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-rose-100 text-rose-800 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-rose-100 text-rose-800 px-4 py-3 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Peminjam</th>
                            <th class="px-4 py-3">Barang</th>
                            <th class="px-4 py-3">Jml</th>
                            <th class="px-4 py-3">Tgl Pinjam</th>
                            <th class="px-4 py-3">Rencana Kembali</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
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
                            <tr class="align-top">
                                <td class="px-4 py-3 whitespace-nowrap">{{ $p->kode_transaksi }}</td>
                                <td class="px-4 py-3">{{ $p->user->name }}</td>
                                <td class="px-4 py-3">
                                    {{ $p->barang->nama_barang }}
                                    <div class="text-xs text-gray-500">Stok: {{ $p->barang->stok }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $p->jumlah }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $p->tanggal_kembali_rencana->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                        {{ $p->status_transaksi }}
                                    </span>
                                    @if ($p->catatan_laboran)
                                        <div class="text-xs text-gray-500 mt-1">{{ $p->catatan_laboran }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($p->status_transaksi === 'Pending')
                                        <form action="{{ route('admin.peminjaman.approve', $p->id) }}" method="POST"
                                            class="mb-2">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs w-full">
                                                Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.peminjaman.reject', $p->id) }}" method="POST"
                                            class="space-y-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="catatan_laboran" placeholder="Alasan penolakan"
                                                class="w-full border rounded-lg px-2 py-1 text-xs">
                                            <button type="submit"
                                                class="bg-rose-600 text-white px-3 py-1.5 rounded-lg text-xs w-full">
                                                Tolak
                                            </button>
                                        </form>
                                    @elseif ($p->status_transaksi === 'Disetujui')
                                        <form action="{{ route('admin.peminjaman.return', $p->id) }}" method="POST"
                                            class="space-y-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="catatan_laboran" placeholder="Kondisi alat (opsional)"
                                                class="w-full border rounded-lg px-2 py-1 text-xs">
                                            <button type="submit"
                                                class="bg-slate-800 text-white px-3 py-1.5 rounded-lg text-xs w-full">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada pengajuan peminjaman.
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
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Persetujuan Peminjaman</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-emerald-100 text-emerald-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-rose-100 text-rose-800 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-rose-100 text-rose-800 px-4 py-3 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="GET" action="{{ route('admin.laporan.pdf') }}" class="mb-4 flex flex-wrap items-center gap-2">
                <label class="text-sm text-gray-600">Periode:</label>
                <input type="month" name="bulan" class="border rounded-lg px-3 py-2 text-sm">
                <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">
                    Cetak Laporan PDF
                </button>
                <span class="text-xs text-gray-500">Kosongkan periode untuk mencetak semua data.</span>
            </form>

            <div class="bg-white rounded-xl shadow overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Peminjam</th>
                            <th class="px-4 py-3">Barang</th>
                            <th class="px-4 py-3">Jml</th>
                            <th class="px-4 py-3">Tgl Pinjam</th>
                            <th class="px-4 py-3">Rencana Kembali</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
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
                            <tr class="align-top">
                                <td class="px-4 py-3 whitespace-nowrap">{{ $p->kode_transaksi }}</td>
                                <td class="px-4 py-3">{{ $p->user->name }}</td>
                                <td class="px-4 py-3">
                                    {{ $p->barang->nama_barang }}
                                    <div class="text-xs text-gray-500">Stok: {{ $p->barang->stok }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $p->jumlah }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $p->tanggal_kembali_rencana->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                        {{ $p->status_transaksi }}
                                    </span>
                                    @if ($p->catatan_laboran)
                                        <div class="text-xs text-gray-500 mt-1">{{ $p->catatan_laboran }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($p->status_transaksi === 'Pending')
                                        <form action="{{ route('admin.peminjaman.approve', $p->id) }}" method="POST"
                                            class="mb-2">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs w-full">
                                                Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.peminjaman.reject', $p->id) }}" method="POST"
                                            class="space-y-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="catatan_laboran" placeholder="Alasan penolakan"
                                                class="w-full border rounded-lg px-2 py-1 text-xs">
                                            <button type="submit"
                                                class="bg-rose-600 text-white px-3 py-1.5 rounded-lg text-xs w-full">
                                                Tolak
                                            </button>
                                        </form>
                                    @elseif ($p->status_transaksi === 'Disetujui')
                                        <form action="{{ route('admin.peminjaman.return', $p->id) }}" method="POST"
                                            class="space-y-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="catatan_laboran" placeholder="Kondisi alat (opsional)"
                                                class="w-full border rounded-lg px-2 py-1 text-xs">
                                            <button type="submit"
                                                class="bg-slate-800 text-white px-3 py-1.5 rounded-lg text-xs w-full">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada pengajuan peminjaman.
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
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Katalog Perangkat</h2>
            <a href="{{ route('riwayat.index') }}" class="text-sm text-blue-600 hover:underline">Riwayat Pinjam</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-rose-100 text-rose-800 px-4 py-3 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="GET" action="{{ route('katalog.index') }}" class="mb-6 flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama alat..."
                    class="border rounded-lg px-3 py-2 flex-1 min-w-[200px]">
                <select name="kategori" class="border rounded-lg px-3 py-2">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg">Cari</button>
                <a href="{{ route('katalog.index') }}" class="px-4 py-2 rounded-lg border">Reset</a>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($barangs as $barang)
                    <div class="bg-white rounded-xl shadow overflow-hidden flex flex-col">
                        @if ($barang->foto)
                            <img src="{{ asset('storage/' . $barang->foto) }}" alt="{{ $barang->nama_barang }}"
                                class="h-44 w-full object-cover">
                        @else
                            <div class="h-44 w-full bg-gray-100 text-gray-400 flex items-center justify-center text-sm">
                                Tidak ada foto
                            </div>
                        @endif

                        <div class="p-4 flex-1 flex flex-col">
                            <h3 class="font-semibold text-gray-800">{{ $barang->nama_barang }}</h3>
                            <p class="text-sm text-gray-500">{{ $barang->kategori->nama_kategori }}</p>
                            <p class="text-sm mt-2">
                                Sisa stok:
                                <span
                                    class="font-semibold {{ $barang->stok === 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                                    {{ $barang->stok }}
                                </span>
                            </p>

                            <div class="mt-4">
                                @if ($barang->stok === 0)
                                    <button disabled
                                        class="w-full bg-gray-200 text-gray-500 px-4 py-2 rounded-lg cursor-not-allowed">
                                        Stok Habis
                                    </button>
                                @else
                                    <details>
                                        <summary
                                            class="cursor-pointer bg-slate-800 text-white px-4 py-2 rounded-lg text-center text-sm list-none">
                                            Ajukan Pinjam
                                        </summary>
                                        <form method="POST" action="{{ route('peminjaman.store') }}" class="mt-3 space-y-2">
                                            @csrf
                                            <input type="hidden" name="barang_id" value="{{ $barang->id }}">
                                            <div>
                                                <label class="block text-xs font-medium mb-1">Jumlah (maks
                                                    {{ $barang->stok }})</label>
                                                <input type="number" name="jumlah" min="1" max="{{ $barang->stok }}" value="1"
                                                    class="w-full border rounded-lg px-3 py-1.5 text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium mb-1">Tanggal Pinjam</label>
                                                <input type="date" name="tanggal_pinjam" min="{{ now()->toDateString() }}"
                                                    class="w-full border rounded-lg px-3 py-1.5 text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium mb-1">Rencana Kembali</label>
                                                <input type="date" name="tanggal_kembali_rencana"
                                                    min="{{ now()->toDateString() }}"
                                                    class="w-full border rounded-lg px-3 py-1.5 text-sm">
                                            </div>
                                            <button type="submit"
                                                class="w-full bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm">
                                                Kirim Pengajuan
                                            </button>
                                        </form>
                                    </details>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500 py-10">Perangkat tidak ditemukan.</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $barangs->links() }}</div>
        </div>
    </div>
</x-app-layout>
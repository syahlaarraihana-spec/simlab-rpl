<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ubah Barang
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data"
                class="bg-white rounded-xl shadow p-5">
                @csrf
                @method('PUT')
                @include('barang._form')
                <div class="mt-5 flex gap-2">
                    <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg">Perbarui</button>
                    <a href="{{ route('barang.index') }}" class="px-4 py-2 rounded-lg border">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
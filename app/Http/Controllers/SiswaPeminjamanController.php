<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class SiswaPeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('barang')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('peminjaman.riwayat', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        $request->validate([
            'jumlah'                  => 'required|integer|min:1|max:' . $barang->stok,
            'tanggal_pinjam'          => 'required|date|after_or_equal:today',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        Peminjaman::create([
            'kode_transaksi'          => $this->generateKode(),
            'user_id'                 => auth()->id(),
            'barang_id'               => $barang->id,
            'jumlah'                  => $request->jumlah,
            'tanggal_pinjam'          => $request->tanggal_pinjam,
            'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
            'status_transaksi'        => 'Pending',
        ]);

        return redirect()->route('riwayat.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim, menunggu persetujuan laboran.');
    }

    private function generateKode(): string
    {
        $prefix = 'TRX-' . now()->format('Ymd') . '-';
        $urut = Peminjaman::where('kode_transaksi', 'like', $prefix . '%')->count() + 1;

        return $prefix . str_pad($urut, 3, '0', STR_PAD_LEFT);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'barang'])
            ->latest()
            ->paginate(10);

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status_transaksi !== 'Pending') {
            return back()->with('error', 'Transaksi ini sudah diproses.');
        }

        try {
            DB::transaction(function () use ($peminjaman) {
                // Kunci baris barang supaya dua persetujuan bersamaan tidak bentrok
                $barang = Barang::lockForUpdate()->findOrFail($peminjaman->barang_id);

                // Cek ulang stok sebelum dikurangi
                if ($barang->stok < $peminjaman->jumlah) {
                    throw new \Exception('Stok tidak mencukupi untuk menyetujui pengajuan ini.');
                }

                $barang->stok -= $peminjaman->jumlah;

                if ($barang->stok === 0) {
                    $barang->status = 'Dipinjam';
                }

                $barang->save();

                $peminjaman->update(['status_transaksi' => 'Disetujui']);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman disetujui dan stok berkurang.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_laboran' => 'required|string|max:500',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status_transaksi !== 'Pending') {
            return back()->with('error', 'Transaksi ini sudah diproses.');
        }

        $peminjaman->update([
            'status_transaksi' => 'Ditolak',
            'catatan_laboran' => $request->catatan_laboran,
        ]);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Pengajuan ditolak.');
    }

    public function returnItem(Request $request, $id)
    {
        $request->validate([
            'catatan_laboran' => 'nullable|string|max:500',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status_transaksi !== 'Disetujui') {
            return back()->with('error', 'Hanya transaksi berstatus Disetujui yang bisa dikembalikan.');
        }

        DB::transaction(function () use ($peminjaman, $request) {
            $barang = Barang::lockForUpdate()->findOrFail($peminjaman->barang_id);

            $barang->stok += $peminjaman->jumlah;

            if ($barang->status === 'Dipinjam') {
                $barang->status = 'Tersedia';
            }

            $barang->save();

            $peminjaman->update([
                'status_transaksi' => 'Dikembalikan',
                'tanggal_kembali_aktual' => now()->toDateString(),
                'catatan_laboran' => $request->catatan_laboran,
            ]);
        });

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Barang dikembalikan dan stok bertambah.');
    }
}
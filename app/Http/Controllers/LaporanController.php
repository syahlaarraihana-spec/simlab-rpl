<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function cetakPdf(Request $request)
    {
        $request->validate([
            'bulan' => 'nullable|date_format:Y-m',
        ]);

        $peminjamans = Peminjaman::with(['user', 'barang'])
            ->when($request->bulan, function ($query, $bulan) {
                [$tahun, $bln] = explode('-', $bulan);
                $query->whereYear('tanggal_pinjam', $tahun)
                      ->whereMonth('tanggal_pinjam', $bln);
            })
            ->orderBy('tanggal_pinjam')
            ->get();

        $periode = $request->bulan
            ? \Carbon\Carbon::createFromFormat('Y-m', $request->bulan)->translatedFormat('F Y')
            : 'Semua Periode';

        $pdf = Pdf::loadView('admin.laporan.pdf', [
            'peminjamans' => $peminjamans,
            'periode'     => $periode,
            'dicetakOleh' => auth()->user()->name,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-peminjaman-' . now()->format('Ymd') . '.pdf');
    }
}
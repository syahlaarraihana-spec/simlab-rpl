<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        h1 {
            font-size: 16px;
            margin: 0 0 4px 0;
        }

        .sub {
            font-size: 11px;
            color: #555;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 5px 6px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #e5e7eb;
        }

        .center {
            text-align: center;
        }

        .foot {
            margin-top: 14px;
            font-size: 10px;
            color: #555;
        }
    </style>
</head>

<body>
    <h1>Rekapitulasi Peminjaman Perangkat Laboratorium RPL</h1>
    <div class="sub">
        Periode: {{ $periode }}<br>
        Dicetak oleh: {{ $dicetakOleh }} pada {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Barang</th>
                <th class="center">Jml</th>
                <th>Tgl Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peminjamans as $i => $p)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $p->kode_transaksi }}</td>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->barang->nama_barang }}</td>
                    <td class="center">{{ $p->jumlah }}</td>
                    <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $p->tanggal_kembali_rencana->format('d/m/Y') }}</td>
                    <td>{{ $p->tanggal_kembali_aktual ? $p->tanggal_kembali_aktual->format('d/m/Y') : '-' }}</td>
                    <td>{{ $p->status_transaksi }}</td>
                    <td>{{ $p->catatan_laboran ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="center">Tidak ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="foot">Total transaksi: {{ $peminjamans->count() }}</div>
</body>

</html>
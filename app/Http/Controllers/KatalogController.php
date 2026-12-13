<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $barangs = Barang::with('kategori')
            ->where('status', '!=', 'Maintenance')
            ->when($request->q, fn ($query, $q) => $query->where('nama_barang', 'like', "%{$q}%"))
            ->when($request->kategori, fn ($query, $k) => $query->where('kategori_id', $k))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('katalog.index', compact('barangs', 'kategoris'));
    }
}

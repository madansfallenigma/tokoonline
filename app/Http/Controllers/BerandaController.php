<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Produk;

class BerandaController extends Controller
{
    public function berandaBackend()
    {
        return view('backend.v_beranda.index', [
            'judul'         => 'Dashboard',
            'totalUser'     => User::count(),
            'totalKategori' => Kategori::count(),
            'totalProduk'   => Produk::count(),
            'produkAktif'   => Produk::where('status', 1)->count(),
            'produkTerbaru' => Produk::with('kategori')->orderBy('created_at', 'desc')->take(5)->get(),
        ]);
    }
}
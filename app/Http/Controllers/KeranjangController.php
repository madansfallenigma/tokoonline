<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = Keranjang::with('produk')
            ->where('user_id', Auth::id())
            ->get();
        $total = $keranjang->sum(fn($k) => $k->produk->harga * $k->jumlah);

        return view('frontend.v_keranjang.index', [
            'keranjang' => $keranjang,
            'total'     => $total,
        ]);
    }

    public function tambah(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jumlah'    => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        // Cek stok
        if ($request->jumlah > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok tersedia (' . $produk->stok . ')');
        }

        // Cek udah ada di keranjang belum
        $existing = Keranjang::where('user_id', Auth::id())
            ->where('produk_id', $request->produk_id)
            ->first();

        if ($existing) {
            $newJumlah = $existing->jumlah + $request->jumlah;
            if ($newJumlah > $produk->stok) {
                return back()->with('error', 'Total jumlah melebihi stok tersedia');
            }
            $existing->update(['jumlah' => $newJumlah]);
        } else {
            Keranjang::create([
                'user_id'   => Auth::id(),
                'produk_id' => $request->produk_id,
                'jumlah'    => $request->jumlah,
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $keranjang = Keranjang::findOrFail($id);
        $produk = Produk::findOrFail($keranjang->produk_id);

        if ($request->jumlah > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok tersedia');
        }

        $keranjang->update(['jumlah' => $request->jumlah]);
        return back()->with('success', 'Keranjang diperbarui');
    }

    public function hapus($id)
    {
        Keranjang::findOrFail($id)->delete();
        return back()->with('success', 'Produk dihapus dari keranjang');
    }
}
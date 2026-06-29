<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Keranjang;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('frontend.v_pesanan.index', [
            'pesanan' => $pesanan,
        ]);
    }

    public function show($id)
    {
        $pesanan = Pesanan::with('detailPesanan.produk')
            ->where('user_id', Auth::id())
            ->findOrFail($id);
        return view('frontend.v_pesanan.show', [
            'pesanan' => $pesanan,
        ]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'alamat_pengiriman' => 'required',
            'catatan'           => 'nullable',
        ], [
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi.',
        ]);

        $keranjang = Keranjang::with('produk')
            ->where('user_id', Auth::id())
            ->get();

        if ($keranjang->isEmpty()) {
            return back()->with('error', 'Keranjang masih kosong!');
        }

        // Hitung total
        $total = $keranjang->sum(fn($k) => $k->produk->harga * $k->jumlah);

        // Buat kode pesanan unik
        $kode = 'ORD-' . strtoupper(uniqid());

        // Simpan pesanan
        $pesanan = Pesanan::create([
            'user_id'           => Auth::id(),
            'kode_pesanan'      => $kode,
            'total_harga'       => $total,
            'status'            => 'pending',
            'alamat_pengiriman' => $request->alamat_pengiriman,
            'catatan'           => $request->catatan,
        ]);

        // Simpan detail & kurangi stok
        foreach ($keranjang as $item) {
            DetailPesanan::create([
                'pesanan_id'  => $pesanan->id,
                'produk_id'   => $item->produk_id,
                'nama_produk' => $item->produk->nama_produk,
                'harga'       => $item->produk->harga,
                'jumlah'      => $item->jumlah,
                'subtotal'    => $item->produk->harga * $item->jumlah,
            ]);

            // Kurangi stok
            $item->produk->decrement('stok', $item->jumlah);
        }

        // Kosongkan keranjang
        Keranjang::where('user_id', Auth::id())->delete();

        return redirect()->route('frontend.pesanan.index')
            ->with('success', "Pesanan berhasil dibuat! Kode: $kode");
    }

    public function batalkan($id)
    {
        $pesanan = Pesanan::where('user_id', Auth::id())->findOrFail($id);

        if ($pesanan->status != 'pending') {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah diproses.');
        }

        // Kembalikan stok
        foreach ($pesanan->detailPesanan as $detail) {
            $detail->produk->increment('stok', $detail->jumlah);
        }

        $pesanan->update(['status' => 'dibatalkan']);
        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
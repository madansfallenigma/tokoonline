<?php
namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;

class PesananBackendController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with('user')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('backend.v_pesanan.index', [
            'judul'   => 'Data Pesanan',
            'pesanan' => $pesanan,
        ]);
    }

    public function show($id)
    {
        $pesanan = Pesanan::with('detailPesanan.produk', 'user')->findOrFail($id);
        return view('backend.v_pesanan.show', [
            'judul'   => 'Detail Pesanan',
            'pesanan' => $pesanan,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,dikirim,selesai,dibatalkan',
        ]);
        $pesanan = Pesanan::findOrFail($id);

        // Kembalikan stok kalau dibatalkan
        if ($request->status == 'dibatalkan' && $pesanan->status != 'dibatalkan') {
            foreach ($pesanan->detailPesanan as $detail) {
                $detail->produk->increment('stok', $detail->jumlah);
            }
        }

        $pesanan->update(['status' => $request->status]);
        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
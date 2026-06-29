<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class FrontendController extends Controller
{
    public function home()
    {
        return view('frontend.v_home.index', [
            'produkTerbaru' => Produk::with('kategori')
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->take(6)->get(),
        ]);
    }

    public function produk(Request $request)
    {
        $query = Produk::with('kategori')->where('status', 1);
        if ($request->kategori) {
            $query->where('kategori_id', $request->kategori);
        }
        return view('frontend.v_produk.index', [
            'produk'   => $query->orderBy('nama_produk')->get(),
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function loginForm()
    {
        return view('frontend.v_login.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->status == 0) {
                Auth::logout();
                return back()->with('error', 'Akun belum aktif.');
            }
            $request->session()->regenerate();
            return redirect()->route('frontend.home');
        }
        return back()->with('error', 'Email atau password salah.');
    }

    public function registerForm()
    {
        return view('frontend.v_login.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama'     => 'required|max:255',
            'email'    => 'required|email|unique:user',
            'hp'       => 'required|min:10|max:13',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.unique'         => 'Email sudah terdaftar.',
            'password.confirmed'   => 'Konfirmasi password tidak cocok.',
            'password.min'         => 'Password minimal 6 karakter.',
            'hp.min'               => 'No. HP minimal 10 digit.',
        ]);

        User::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'hp'       => $request->hp,
            'alamat'   => $request->alamat,
            'password' => Hash::make($request->password),
            'role'     => '2',
            'status'   => 1,
        ]);

        return redirect()->route('frontend.login')
            ->with('success', 'Akun berhasil dibuat! Silakan login.');
    }
}
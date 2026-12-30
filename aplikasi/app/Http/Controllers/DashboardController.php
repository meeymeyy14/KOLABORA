<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Arahkan pengguna ke dashboard sesuai role
    public function arahkan()
    {
        if (in_array(Auth::user()->role, ['admin', 'penyedia'])) {
            return redirect()->route('pengelola.dashboard');
        }

        return redirect()->route('penyewa.dashboard');
    }

    // Dashboard penyewa
    public function penyewa()
    {
        $user = Auth::user();

        abort_unless($user->role === 'penyewa', 403);

        $milikUser = DB::table('penyewaan')
            ->where('id_penyewa', $user->id_user);

        $statistik = [
            'total'       => $milikUser->clone()->count(),
            'menunggu'    => $milikUser->clone()->where('status_penyewaan', 'menunggu')->count(),
            'berlangsung' => $milikUser->clone()->whereIn('status_penyewaan', ['disetujui', 'berlangsung'])->count(),
            'selesai'     => $milikUser->clone()->where('status_penyewaan', 'selesai')->count(),
        ];

        $riwayat = DB::table('penyewaan')
            ->join('barang', 'penyewaan.id_barang', '=', 'barang.id_barang')
            ->where('penyewaan.id_penyewa', $user->id_user)
            ->orderByDesc('penyewaan.tanggal_pengajuan')
            ->limit(5)
            ->select('penyewaan.*', 'barang.nama_barang')
            ->get();

        return view('penyewa.dashboard', compact('user', 'statistik', 'riwayat'));
    }

    // Dashboard pengelola (admin dan penyedia)
    public function pengelola()
    {
        $user = Auth::user();

        abort_unless(in_array($user->role, ['admin', 'penyedia']), 403);

        // Penyedia hanya melihat barang miliknya, admin melihat semua
        $barang = DB::table('barang');
        $penyewaan = DB::table('penyewaan')
            ->join('barang', 'penyewaan.id_barang', '=', 'barang.id_barang');

        if ($user->role === 'penyedia') {
            $barang->where('id_user', $user->id_user);
            $penyewaan->where('barang.id_user', $user->id_user);
        }

        $statistik = [
            'barang'          => $barang->clone()->count(),
            'barang_tersedia' => $barang->clone()->where('status', 'tersedia')->count(),
            'menunggu'        => $penyewaan->clone()->where('penyewaan.status_penyewaan', 'menunggu')->count(),
            'berlangsung'     => $penyewaan->clone()->whereIn('penyewaan.status_penyewaan', ['disetujui', 'berlangsung'])->count(),
            'selesai'         => $penyewaan->clone()->where('penyewaan.status_penyewaan', 'selesai')->count(),
            'pengguna'        => $user->role === 'admin' ? DB::table('users')->count() : null,
        ];

        $pengajuan = $penyewaan->clone()
            ->join('users', 'penyewaan.id_penyewa', '=', 'users.id_user')
            ->where('penyewaan.status_penyewaan', 'menunggu')
            ->orderByDesc('penyewaan.tanggal_pengajuan')
            ->limit(5)
            ->select('penyewaan.*', 'barang.nama_barang', 'users.nama as nama_penyewa')
            ->get();

        return view('pengelola.dashboard', compact('user', 'statistik', 'pengajuan'));
    }
}
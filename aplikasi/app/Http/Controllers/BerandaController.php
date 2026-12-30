<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    // Menampilkan halaman beranda
    public function index()
    {
        $kategori = DB::table('kategori')
            ->orderBy('nama_kategori')
            ->get();

        $barang = DB::table('barang')
            ->join('kategori', 'barang.id_kategori', '=', 'kategori.id_kategori')
            ->where('barang.status', 'tersedia')
            ->orderByDesc('barang.id_barang')
            ->limit(6)
            ->select('barang.*', 'kategori.nama_kategori')
            ->get();

        $statistik = [
            'barang'   => DB::table('barang')->where('status', 'tersedia')->count(),
            'kategori' => $kategori->count(),
            'pengguna' => DB::table('users')->count(),
        ];

        return view('beranda', compact('kategori', 'barang', 'statistik'));
    }
}
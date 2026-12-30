@extends('layouts.app')

@section('title', 'Beranda | KOLABORA')

@section('content')

<section class="hero">
    <span class="tagline">RENT • CREATE • GROW</span>

    <h1>Wujudkan Peluang Besar Bersama KOLABORA.</h1>

    <p>
        Temukan berbagai peralatan produktif untuk mendukung
        usaha dan pekerjaanmu.
    </p>

    <div class="hero-actions">
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-gold">Buka Dashboard</a>
        @else
            <a href="{{ route('register') }}" class="btn btn-gold">Daftar Sekarang</a>
            <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
        @endauth
    </div>
</section>

<section class="stats grid grid-3">
    <div class="card stat-card">
        <div class="angka">{{ $statistik['barang'] }}</div>
        <div class="label">Barang tersedia</div>
    </div>

    <div class="card stat-card">
        <div class="angka">{{ $statistik['kategori'] }}</div>
        <div class="label">Kategori peralatan</div>
    </div>

    <div class="card stat-card">
        <div class="angka">{{ $statistik['pengguna'] }}</div>
        <div class="label">Pengguna terdaftar</div>
    </div>
</section>

<h2 class="section-title">Kategori Peralatan</h2>

@if($kategori->isEmpty())
    <div class="card kosong">Belum ada kategori.</div>
@else
    <section class="grid grid-4">
        @foreach($kategori as $k)
            <div class="card">
                <h3>{{ $k->nama_kategori }}</h3>
                <p>{{ $k->deskripsi ?? 'Peralatan untuk menunjang usahamu.' }}</p>
            </div>
        @endforeach
    </section>
@endif

<h2 class="section-title" id="barang">Barang Tersedia</h2>

@if($barang->isEmpty())
    <div class="card kosong">Belum ada barang yang tersedia untuk disewa.</div>
@else
    <section class="grid grid-3">
        @foreach($barang as $b)
            <div class="card barang-card">
                <div class="barang-foto">
                    @if($b->foto)
                        <img src="{{ asset('storage/' . $b->foto) }}" alt="{{ $b->nama_barang }}">
                    @else
                        {{ strtoupper(substr($b->nama_barang, 0, 1)) }}
                    @endif
                </div>

                <div class="barang-info">
                    <div class="barang-kategori">{{ $b->nama_kategori }}</div>
                    <h3>{{ $b->nama_barang }}</h3>
                    <p>{{ $b->lokasi }} • {{ ucfirst($b->kondisi) }}</p>
                    <div class="barang-harga">
                        Rp {{ number_format($b->harga_sewa, 0, ',', '.') }} / hari
                    </div>
                </div>
            </div>
        @endforeach
    </section>
@endif

@endsection
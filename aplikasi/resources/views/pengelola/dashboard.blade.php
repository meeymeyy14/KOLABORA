@extends('layouts.app')

@section('title', 'Dashboard Pengelola | KOLABORA')

@section('content')

<h1 class="page-title">
    Halo, {{ $user->nama }}
    <span class="role-badge">{{ $user->role }}</span>
</h1>

<p class="page-subtitle">
    @if($user->role === 'admin')
        Ringkasan seluruh aktivitas di KOLABORA.
    @else
        Ringkasan barang dan pengajuan sewa untuk peralatan milikmu.
    @endif
</p>

<section class="grid grid-4">
    <div class="card stat-card">
        <div class="angka">{{ $statistik['barang'] }}</div>
        <div class="label">Total barang</div>
    </div>

    <div class="card stat-card">
        <div class="angka">{{ $statistik['barang_tersedia'] }}</div>
        <div class="label">Barang tersedia</div>
    </div>

    <div class="card stat-card">
        <div class="angka">{{ $statistik['menunggu'] }}</div>
        <div class="label">Pengajuan menunggu</div>
    </div>

    <div class="card stat-card">
        <div class="angka">{{ $statistik['berlangsung'] }}</div>
        <div class="label">Sewa berjalan</div>
    </div>
</section>

<section class="grid grid-2" style="margin-top: 18px;">
    <div class="card stat-card">
        <div class="angka">{{ $statistik['selesai'] }}</div>
        <div class="label">Penyewaan selesai</div>
    </div>

    @if($statistik['pengguna'] !== null)
        <div class="card stat-card">
            <div class="angka">{{ $statistik['pengguna'] }}</div>
            <div class="label">Pengguna terdaftar</div>
        </div>
    @endif
</section>

<h2 class="section-title">Pengajuan Sewa Menunggu Persetujuan</h2>

<div class="card">
    @if($pengajuan->isEmpty())
        <div class="kosong">Tidak ada pengajuan yang menunggu persetujuan.</div>
    @else
        <table class="tabel">
            <thead>
                <tr>
                    <th>Penyewa</th>
                    <th>Barang</th>
                    <th>Periode Sewa</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengajuan as $p)
                    <tr>
                        <td>{{ $p->nama_penyewa }}</td>
                        <td>{{ $p->nama_barang }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d/m/Y') }}
                            -
                            {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d/m/Y') }}
                        </td>
                        <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ $p->status_penyewaan }}">
                                {{ ucfirst($p->status_penyewaan) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection
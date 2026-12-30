@extends('layouts.app')

@section('title', 'Dashboard Penyewa | KOLABORA')

@section('content')
<div class="container" style="padding: 32px 0;">
    <div style="margin-bottom: 24px;">
        <h1 style="margin-bottom: 6px;">Dashboard Penyewa</h1>
        <p>Halo, <strong>{{ $user->nama_lengkap ?? $user->name ?? 'Penyewa' }}</strong>. Berikut ringkasan aktivitas penyewaan Anda.</p>
    </div>

    <div class="grid-3" style="margin-bottom: 32px;">
        @foreach($statistik as $label => $nilai)
            <div class="card" style="padding: 20px;">
                <div style="font-size: 28px; font-weight: 700;">{{ $nilai }}</div>
                <div style="color: #666; font-size: 14px;">{{ ucwords(str_replace('_', ' ', $label)) }}</div>
            </div>
        @endforeach
    </div>

    <div class="card" style="padding: 20px;">
        <h2 style="margin-bottom: 16px;">Riwayat Penyewaan Terbaru</h2>

        @if($riwayat->isEmpty())
            <p style="color: #666;">Belum ada riwayat penyewaan.</p>
        @else
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid #ddd; text-align: left;">
                            <th style="padding: 10px;">Nama Barang</th>
                            <th style="padding: 10px;">Tanggal Pengajuan</th>
                            <th style="padding: 10px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayat as $item)
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 10px;">{{ $item->nama_barang }}</td>
                                <td style="padding: 10px;">{{ $item->tanggal_pengajuan }}</td>
                                <td style="padding: 10px;">{{ $item->status ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
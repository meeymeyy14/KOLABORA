@extends('layouts.app')

@section('title', 'Profil | KOLABORA')

@section('content')

<h1 class="page-title">Profil Saya</h1>
<p class="page-subtitle">
    Peran akun:
    <span class="role-badge">{{ $user->role }}</span>
</p>

<section class="grid grid-2">

    <div class="card">
        <h3 style="margin-bottom: 18px;">Data Akun</h3>

        @if(session('success_profil'))
            <div class="alert-success">{{ session('success_profil') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama"
                       value="{{ old('nama', $user->nama) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp"
                       value="{{ old('no_hp', $user->no_hp) }}" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" required>{{ old('alamat', $user->alamat) }}</textarea>
            </div>

            <button type="submit" class="btn btn-green">Simpan Perubahan</button>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-bottom: 18px;">Ganti Password</h3>

        @if(session('success_password'))
            <div class="alert-success">{{ session('success_password') }}</div>
        @endif

        @if($errors->password->any())
            <div class="alert-error">{{ $errors->password->first() }}</div>
        @endif

        <form action="{{ route('profil.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="password_lama">Password Lama</label>
                <input type="password" id="password_lama" name="password_lama" required>
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>
                <input type="password" id="password" name="password" required>
                <div class="bantuan">Minimal 8 karakter.</div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn btn-green">Ganti Password</button>
        </form>
    </div>

</section>

@endsection
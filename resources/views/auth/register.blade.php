@extends('layouts.guest')
@section('judul','Registrasi Pedagang')
@section('kelas','solo')
@section('isi')
<h1>Registrasi Pedagang</h1>
<p class="lead">Lengkapi data sesuai KTP. Akun akan diverifikasi oleh Admin Pasar.</p>
<form method="post" action="{{ route('register') }}" enctype="multipart/form-data">@csrf
<label>Nama (sesuai KTP)</label><input name="nama" value="{{ old('nama') }}" required>
<label>NIK (16 digit)</label><input name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric" required>
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>No. Telp</label><input name="telepon" value="{{ old('telepon') }}" inputmode="tel">
<label>WhatsApp</label><input name="whatsapp" value="{{ old('whatsapp') }}" inputmode="tel">
<label>Alamat</label><textarea name="alamat" required>{{ old('alamat') }}</textarea>
<label>Komoditas dagangan</label><input name="komoditas" value="{{ old('komoditas') }}">
<label>Foto KTP (jpg/png, maks 4 MB)</label><input type="file" name="foto_ktp" accept="image/*" required>
<label>Kata sandi (min. 8)</label><input type="password" name="password" autocomplete="new-password" required>
<label>Ulangi kata sandi</label><input type="password" name="password_confirmation" autocomplete="new-password" required>
<div style="margin-top:1.2rem"><button class="btn block">Daftar</button></div>
</form>
<div class="links"><a href="{{ route('login') }}">Sudah punya akun? <strong>Masuk</strong></a></div>
@endsection

@extends('layouts.guest')
@section('judul','Masuk')
@section('seni','1')
@section('isi')
<h1>Selamat Datang Kembali</h1>
<p class="lead">Ayo lengkapi form untuk mengakses semua fitur di Simpasar. Jika terkendala dengan Kata Sandi, silakan tekan Bantuan.</p>
<form method="post" action="{{ route('login') }}">@csrf
<label for="login">No. Telp/Email</label>
<input id="login" name="login" value="{{ old('login') }}" placeholder="Masukkan No. Telp atau Email" autocomplete="username" required autofocus>
<label for="password">Kata Sandi</label>
<div class="pw">
  <input id="password" type="password" name="password" placeholder="Masukkan Kata Sandimu" autocomplete="current-password" required>
  <button type="button" onclick="var i=document.getElementById('password');i.type=i.type==='password'?'text':'password'" aria-label="Tampilkan/sembunyikan kata sandi"><x-icon name="eye"/></button>
</div>
<label style="display:flex;gap:.5rem;align-items:center;font-weight:400"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
<div style="margin-top:1.2rem"><button class="btn block">Login</button></div>
</form>
<div class="links">
  <a href="{{ route('password.request') }}">Lupa Kata Sandi? <strong>Bantuan</strong></a>
  <a href="{{ route('register') }}">Belum punya akun? <strong>Daftar sebagai pedagang</strong></a>
</div>
@endsection

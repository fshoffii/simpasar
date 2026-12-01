@extends('layouts.app')
@section('judul', 'Profil')
@section('isi')
    <h1>Profil &amp; Kata Sandi</h1>
    @php $bebas = ! $merchant || ! $merchant->terverifikasi(); @endphp
    @if ($merchant)
        <div class="card">
            <h2><x-icon name="shield-check" /> Status verifikasi KTP:
                <span
                    class="badge {{ $merchant->status_verifikasi === 'terverifikasi' ? 'ok2' : ($merchant->status_verifikasi === 'ditolak' ? 'bad' : 'warn') }}">{{ $merchant->status_verifikasi }}</span>
            </h2>
            @if ($merchant->status_verifikasi === 'ditolak')
                <p>Alasan penolakan: <strong>{{ $merchant->catatan_verifikasi }}</strong><br>Perbaiki data / unggah ulang
                    foto KTP di bawah, lalu simpan — data akan dikirim ulang untuk diverifikasi.</p>
            @elseif($merchant->terverifikasi())
                <p class="muted">Nama, NIK, dan foto KTP terkunci setelah terverifikasi. Hubungi Admin Pasar bila ada
                    kesalahan data.</p>
            @endif
            @if ($merchant->npwrd)
                <p>NPWRD: <strong>{{ $merchant->npwrd }}</strong></p>
            @endif
        </div>
    @endif
    <div class="card">
        <h2><x-icon name="user" /> Data akun</h2>
        <form method="post" action="{{ route('profil.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
            <label>Nama</label><input name="nama" value="{{ old('nama', $user->nama) }}"
                {{ $bebas ? 'required' : 'disabled' }}>
            <label>Email</label><input value="{{ $user->email }}" disabled>
            <label>No. Telp</label><input name="telepon" value="{{ old('telepon', $user->telepon) }}" inputmode="tel">
            @if ($merchant)
                <label>NIK (16 digit)</label><input name="nik" value="{{ old('nik', $merchant->nik) }}" maxlength="16"
                    {{ $bebas ? 'required' : 'disabled' }}>
                <label>WhatsApp</label><input name="whatsapp" value="{{ old('whatsapp', $merchant->whatsapp) }}"
                    inputmode="tel">
                <label>Alamat</label>
                <textarea name="alamat" required>{{ old('alamat', $merchant->alamat) }}</textarea>
                <label>Komoditas dagangan</label><input name="komoditas"
                    value="{{ old('komoditas', $merchant->komoditas) }}">
                @if ($bebas)
                    <label>Foto KTP (kosongkan bila tidak diganti) — <a href="{{ route('berkas.ktp', $merchant) }}"
                            target="_blank">lihat KTP saat ini</a></label>
                    <input type="file" name="foto_ktp" accept="image/*">
                @endif
            @endif
            <div style="margin-top:1.2rem"><button class="btn"><x-icon name="check" />
                    {{ $merchant && $merchant->status_verifikasi === 'ditolak' ? 'Simpan & kirim ulang verifikasi' : 'Simpan' }}</button>
            </div>
        </form>
    </div>
    <div class="card">
        <h2><x-icon name="lock" /> Ganti kata sandi</h2>
        <form method="post" action="{{ route('profil.sandi') }}">@csrf @method('PUT')
            <label>Kata sandi saat ini</label><input type="password" name="sandi_lama" autocomplete="current-password"
                required>
            <label>Kata sandi baru (min. 8)</label><input type="password" name="password" autocomplete="new-password"
                required>
            <label>Ulangi kata sandi baru</label><input type="password" name="password_confirmation"
                autocomplete="new-password" required>
            <div style="margin-top:1.2rem"><button class="btn"><x-icon name="lock" /> Ganti kata sandi</button></div>
        </form>
    </div>
@endsection

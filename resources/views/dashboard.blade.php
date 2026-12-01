@extends('layouts.app')
@section('judul', 'Beranda')
@section('isi')
    <h1>
        Beranda</h1>
    @role('super_admin')
        <div class="g">
            <div class="card stat">
                <div class="ico"><x-icon name="landmark" :size="22" /></div>
                <div>
                    <div class="n">{{ $pasar }}</div>Pasar
                </div>
            </div>
            <div class="card stat">
                <div class="ico"><x-icon name="wallet" :size="22" /></div>
                <div>
                    <div class="n">Rp {{ number_format($pemasukan, 0, ',', '.') }}</div>Total pemasukan
                </div>
            </div>
            <div class="card stat">
                <div class="ico"><x-icon name="user-x" :size="22" /></div>
                <div>
                    <div class="n">{{ $hapus_tertunda }}</div>Permohonan hapus akun tertunda
                </div>
            </div>
        </div>
        @elserole('admin')
        <div class="g">
            <div class="card stat">
                <div class="ico"><x-icon name="clipboard-list" :size="22" /></div>
                <div>
                    <div class="n">{{ $pengajuan_tertunda }}</div><a href="{{ route('admin.pengajuan') }}">Pengajuan
                        tertunda</a>
                </div>
            </div>
            <div class="card stat">
                <div class="ico"><x-icon name="users" :size="22" /></div>
                <div>
                    <div class="n">{{ $verifikasi_tertunda }}</div><a href="{{ route('admin.pedagang') }}">KTP menunggu
                        verifikasi</a>
                </div>
            </div>
            <div class="card stat">
                <div class="ico"><x-icon name="store" :size="22" /></div>
                <div>
                    <div class="n">{{ $lapak_kosong }}</div>Lapak kosong
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <h2>Status akun</h2>
            <p>Verifikasi KTP: <span class="badge">{{ $merchant?->status_verifikasi }}</span>
                @if ($merchant?->status_verifikasi === 'ditolak')
                    — {{ $merchant->catatan_verifikasi }} <a href="{{ route('profil.edit') }}">Perbaiki &amp; unggah ulang
                        KTP</a>
                @endif
                @if ($merchant?->npwrd)
                    <br>NPWRD: <strong>{{ $merchant->npwrd }}</strong>
                @endif
            </p>
        </div>
        @if ($izin)
            <div class="card">
                <h2>SIPT aktif</h2>
                <p>{{ $izin->nomor_izin }} — {{ $izin->slot->label() }}, {{ $izin->slot->zone->market->nama }}<br>
                    Berlaku {{ $izin->berlaku_dari->format('d/m/Y') }} s.d. {{ $izin->berlaku_sampai->format('d/m/Y') }}</p>
                <form method="post" action="{{ route('pedagang.perpanjang') }}">@csrf<button class="btn">Ajukan
                        perpanjangan</button></form>
            </div>
        @endif
        @foreach ($skrd_belum as $s)
            <div class="card">
                <h2>SKRD belum dibayar</h2>
                <a href="{{ route('skrd.show', $s) }}">{{ $s->nomor_dokumen }}</a> — Rp
                {{ number_format($s->jumlah_total, 0, ',', '.') }}, jatuh tempo {{ $s->jatuh_tempo->format('d/m/Y') }}
            </div>
        @endforeach
    @endrole
@endsection

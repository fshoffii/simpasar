@extends('layouts.app')
@section('judul', 'Detail SKRD')
@section('isi')

<div class="card" style="max-width: 800px; margin: 0 auto; padding: 2rem;">
  {{-- Header: Detail SKRD & Status Badge --}}
  <div class="row" style="justify-content: space-between; align-items: center; margin-bottom: 1.2rem;">
    <h1 style="margin: 0; font-size: 1.6rem; font-weight: 700;">Detail SKRD</h1>
    <div style="display: flex; gap: 0.6rem; align-items: center;">
      <a class="btn o sm" href="{{ route('skrd.pdf', $skrd) }}" target="_blank">
        <x-icon name="printer" :size="15"/> Cetak PDF
      </a>
      @if($skrd->status === 'belum_dibayar')
        <span style="background: #f97316; color: #ffff; border: 1px solid #f97316; padding: 0.25rem 0.85rem; border-radius: 9999px; font-size: 0.85rem; font-weight: 600;">
          Belum dibayar
        </span>
      @elseif($skrd->status === 'dibayar')
        <span class="badge ok2" style="padding: 0.25rem 0.85rem; border-radius: 9999px; font-size: 0.85rem;">
          Dibayar
        </span>
      @elseif($skrd->status === 'kedaluwarsa')
        <span class="badge bad" style="padding: 0.25rem 0.85rem; border-radius: 9999px; font-size: 0.85rem;">
          Kedaluwarsa
        </span>
      @elseif($skrd->status === 'dibatalkan')
        <span class="badge bad" style="padding: 0.25rem 0.85rem; border-radius: 9999px; font-size: 0.85rem;">
          Dibatalkan
        </span>
      @endif
    </div>
  </div>

  {{-- Nomor SKRD & Tanggal Terbit --}}
  <div style="margin-bottom: 1.5rem;">
    <div style="font-size: 0.9rem; color: var(--m, #a1a1aa);">Nomor SKRD</div>
    <div style="font-size: 1.4rem; font-weight: 700; margin: 0.2rem 0; letter-spacing: 0.5px;">{{ $skrd->nomor_dokumen }}</div>
    <div style="font-size: 0.9rem; color: var(--m, #a1a1aa);">Terbit: {{ $skrd->diterbitkan_pada ? $skrd->diterbitkan_pada->locale('id')->translatedFormat('j F Y') : '-' }}</div>
  </div>

  {{-- Identitas Wajib Retribusi --}}
  <div style="margin-bottom: 1.8rem;">
    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.6rem;">Identitas wajib retribusi</h3>
    <ul style="list-style-type: disc; padding-left: 1.25rem; margin: 0; line-height: 1.85;">
      <li>Nama: {{ $skrd->snapshot_nama_wajib_retribusi }}</li>
      <li>NPWRD: {{ $skrd->snapshot_npwrd }}</li>
      <li>Pasar: {{ $skrd->market->nama ?? $skrd->snapshot_kode_pasar }}</li>
      <li>Objek: {{ ucfirst($skrd->slot->jenis_fasilitas ?? 'Lapak') }} {{ $skrd->snapshot_kode_slot }}</li>
    </ul>
  </div>

  {{-- Rincian Retribusi --}}
  <div style="margin-bottom: 1.8rem;">
    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.6rem;">Rincian retribusi</h3>
    <div class="tbl" style="margin: 0;">
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid var(--l, #27272a);">
            <th style="text-align: left; padding: 0.65rem 0; font-weight: 600;">Keterangan</th>
            <th style="text-align: right; padding: 0.65rem 0; font-weight: 600;">Nilai</th>
          </tr>
        </thead>
        <tbody>
          <tr style="border-bottom: 1px solid var(--l, #27272a);">
            <td style="padding: 0.65rem 0; color: inherit;">Kelas pasar</td>
            <td style="text-align: right; padding: 0.65rem 0;">{{ $skrd->snapshot_kelas_pasar }}</td>
          </tr>
          <tr style="border-bottom: 1px solid var(--l, #27272a);">
            <td style="padding: 0.65rem 0; color: inherit;">Luas</td>
            <td style="text-align: right; padding: 0.65rem 0;">{{ (int)$skrd->luas_m2 == $skrd->luas_m2 ? (int)$skrd->luas_m2 : number_format($skrd->luas_m2, 2, ',', '.') }} m²</td>
          </tr>
          <tr style="border-bottom: 1px solid var(--l, #27272a);">
            <td style="padding: 0.65rem 0; color: inherit;">Periode</td>
            <td style="text-align: right; padding: 0.65rem 0;">Bulanan</td>
          </tr>
          <tr style="border-bottom: 1px solid var(--l, #27272a);">
            <td style="padding: 0.65rem 0; color: inherit;">Tarif per m²</td>
            <td style="text-align: right; padding: 0.65rem 0;">Sesuai ketentuan</td>
          </tr>
          <tr>
            <td style="padding: 0.65rem 0; color: inherit;">Jumlah terutang</td>
            <td style="text-align: right; padding: 0.65rem 0; font-weight: 600;">Rp {{ number_format($skrd->jumlah_total, 0, ',', '.') }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  {{-- Jatuh Tempo --}}
  <div style="margin-bottom: 1.5rem;">
    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.4rem;">Jatuh tempo</h3>
    <div style="color: inherit;">{{ $skrd->jatuh_tempo ? $skrd->jatuh_tempo->locale('id')->translatedFormat('j F Y') : '-' }}</div>
  </div>

  <hr style="border: 0; border-top: 1px solid var(--l, #27272a); margin: 2rem 0;">

  {{-- Pembayaran / Midtrans Gateway (Sandbox) --}}
  <div style="text-align: center; margin: 1rem 0;">
    <div style="color: #22c55e; font-size: 2.2rem; font-weight: 700; letter-spacing: -0.5px;">
      Rp {{ number_format($skrd->jumlah_total, 0, ',', '.') }}
    </div>
    <div style="color: var(--m, #a1a1aa); font-size: 0.95rem; margin-top: 0.25rem; margin-bottom: 1.5rem;">
      Jumlah yang harus dibayar
    </div>

    @if($skrd->status === 'belum_dibayar')
      <div style="display: flex; flex-direction: column; align-items: center; gap: 0.8rem;">
        <div style="display: flex; gap: 0.6rem; justify-content: center; align-items: center; flex-wrap: wrap;">
          <a id="pay-button" href="{{ $redirectUrl ?? '#' }}" target="_blank" class="btn" style="background: #2563eb; border-color: #2563eb; color: #fff; padding: 0.75rem 2.2rem; font-size: 1rem; font-weight: 600; border-radius: 8px; display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);">
            <x-icon name="credit-card" :size="20"/> Bayar Sekarang (Midtrans)
          </a>
          <a href="{{ route('skrd.cek', $skrd) }}" class="btn o" style="padding: 0.75rem 1.2rem; font-size: 0.95rem; border-radius: 8px; display: inline-flex; align-items: center; gap: 0.4rem;">
            <x-icon name="refresh-cw" :size="16"/> Cek Status Pembayaran
          </a>
        </div>
      </div>
    @elseif($skrd->status === 'dibayar')
      <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.2rem; background: rgba(34, 197, 94, 0.15); color: #22c55e; border-radius: 8px; font-weight: 600;">
        <x-icon name="check-circle" :size="18"/> Tagihan SKRD ini sudah lunas dibayar
      </div>
    @elseif($skrd->status === 'dibatalkan')
      <div style="color: #ef4444; font-size: 0.95rem;">
        SKRD ini telah dibatalkan oleh admin. Pembayaran tidak dapat diproses.
      </div>
    @elseif($skrd->status === 'kedaluwarsa')
      <div style="color: #ef4444; font-size: 0.95rem;">
        SKRD ini telah melewati batas waktu jatuh tempo (kedaluwarsa).
      </div>
    @endif
  </div>
</div>

@if($skrd->permit)
  <div class="card" style="max-width: 800px; margin: 1.2rem auto 0 auto;">
    <x-icon name="shield-check"/> SIPT terbit: <strong>{{ $skrd->permit->nomor_izin }}</strong>
    <a class="btn sm o" style="margin-left: .5rem" href="{{ route('sipt.pdf', $skrd->permit) }}" target="_blank">
      <x-icon name="printer" :size="15"/> Cetak SIPT
    </a>
  </div>
@endif

@if($skrd->status === 'belum_dibayar' && !empty($snapToken))
  <script src="{{ config('simpasar.qris.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('simpasar.qris.midtrans.client_key') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      function sinkronkanDanMuatUlang() {
        fetch('{{ route("skrd.cek", $skrd) }}', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          }
        }).finally(function () {
          window.location.reload();
        });
      }

      const payBtn = document.getElementById('pay-button');
      if (payBtn && typeof window.snap !== 'undefined' && '{{ $snapToken }}' !== '' && ! '{{ $snapToken }}'.startsWith('sandbox-demo-')) {
        payBtn.addEventListener('click', function (e) {
          e.preventDefault();
          window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
              sinkronkanDanMuatUlang();
            },
            onPending: function(result) {
              sinkronkanDanMuatUlang();
            },
            onError: function(result) {
              alert('Pembayaran belum selesai atau dibatalkan.');
            },
            onClose: function() {
              sinkronkanDanMuatUlang();
            }
          });
        });
      }
    });
  </script>
@endif

@endsection

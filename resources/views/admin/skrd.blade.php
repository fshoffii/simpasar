@extends('layouts.app')
@section('judul', 'Daftar SKRD')
@section('isi')
    <h1>
        Daftar SKRD</h1>
    <form method="get" class="row" style="margin-bottom:1rem">
        @foreach (['belum_dibayar', 'dibayar', 'kedaluwarsa', 'dibatalkan', 'semua'] as $s)
            <a class="btn sm {{ $status === $s ? '' : 'o' }}"
                href="?status={{ $s }}&cari={{ urlencode($cari) }}">{{ str_replace('_', ' ', $s) }}</a>
        @endforeach
        <input name="cari" value="{{ $cari }}" placeholder="Cari nomor / nama / NPWRD" style="max-width:280px"><input
            type="hidden" name="status" value="{{ $status }}">
        <button class="btn sm o"><x-icon name="search" :size="15" /> Cari</button>
    </form>
    <div class="card tbl">
        <table>
            <tr>
                <th>Nomor</th>
                <th>Wajib retribusi</th>
                <th>Lapak</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Aksi</th>
                <th></th>
            </tr>
            @forelse($list as $s)
                <tr>
                    <td><a href="{{ route('skrd.show', $s) }}">{{ $s->nomor_dokumen }}</a><br><span class="muted">jatuh
                            tempo {{ $s->jatuh_tempo->format('d/m/Y') }}</span></td>
                    <td>{{ $s->snapshot_nama_wajib_retribusi }}<br><span class="muted">{{ $s->snapshot_npwrd }}</span>
                    </td>
                    <td>{{ $s->snapshot_kode_slot }}</td>
                    <td>Rp {{ number_format($s->jumlah_total, 0, ',', '.') }}</td>
                    <td><span
                            class="badge {{ $s->status === 'dibayar' ? 'ok2' : ($s->status === 'belum_dibayar' ? 'warn' : 'bad') }}">{{ str_replace('_', ' ', $s->status) }}</span>
                    </td>
                    <td>
                        <a class="btn sm o" href="{{ route('skrd.pdf', $s) }}" target="_blank"><x-icon name="printer"
                                :size="15" /> PDF</a>
                    </td>
                    <td> @if ($s->status === 'belum_dibayar')
                            <form method="post" action="{{ route('admin.skrd.batal', $s) }}"
                                onsubmit="return confirm('Batalkan SKRD {{ $s->nomor_dokumen }}?')">@csrf
                                <input name="alasan" placeholder="Alasan pembatalan" required>
                                <label style="display:flex;gap:.4rem;align-items:center;font-weight:400"><input
                                        type="checkbox" name="terbit_ulang" value="1" checked> Terbitkan ulang SKRD
                                    (tarif/data terbaru)</label>
                                <button class="btn sm d"><x-icon name="ban" :size="15" /> Batalkan</button>
                            </form>
                        @endif</td>
                </tr>
            @empty<tr>
                    <td colspan="6">Kosong.</td>
                </tr>
            @endforelse
        </table>
    </div>{{ $list->links() }}
@endsection

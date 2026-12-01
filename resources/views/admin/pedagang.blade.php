@extends('layouts.app')
@section('judul','Verifikasi Pedagang')
@section('isi')
<h1>Pedagang</h1>
<p>@foreach(['tertunda','terverifikasi','ditolak','semua'] as $s)<a class="btn {{ $status===$s?'':'o' }}" href="?status={{ $s }}">{{ $s }}</a> @endforeach</p>
<div class="card tbl"><table><tr><th>Nama / NIK</th><th>Kontak</th><th>KTP</th><th>Status</th><th>Aksi</th></tr>
@forelse($list as $m)
<tr><td>{{ $m->nama }}<br>{{ $m->nik }}<br>{{ $m->npwrd }}</td><td>{{ $m->user->email }}<br>{{ $m->whatsapp }}</td>
<td><a href="{{ route('berkas.ktp',$m) }}" target="_blank">lihat KTP</a></td><td><span class="badge">{{ $m->status_verifikasi }}</span></td>
<td>
@if($m->status_verifikasi==='tertunda')
<form method="post" action="{{ route('admin.verifikasi',$m) }}">@csrf<input type="hidden" name="aksi" value="terima"><button class="btn">Terima</button></form>
<form method="post" action="{{ route('admin.verifikasi',$m) }}" style="margin-top:.4rem">@csrf<input type="hidden" name="aksi" value="tolak"><input name="catatan" placeholder="Alasan penolakan" required><button class="btn d">Tolak</button></form>
@endif
<form method="post" action="{{ route('admin.hapus',$m) }}" style="margin-top:.4rem">@csrf<input name="alasan" placeholder="Alasan ajukan hapus akun" required><button class="btn o">Ajukan hapus akun</button></form>
</td></tr>@empty<tr><td colspan="5">Kosong.</td></tr>@endforelse</table></div>{{ $list->links() }}
@endsection

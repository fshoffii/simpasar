@extends('layouts.app')
@section('judul','Tanda Tangan')
@section('isi')
<div class="card" style="max-width:480px"><h1>Tanda tangan Admin</h1>
<p>Dipakai pada SKRD yang Anda terbitkan. Perubahan tidak memengaruhi SKRD lama (snapshot).</p>
<p>Status: {{ auth()->user()->path_tanda_tangan ? 'sudah diunggah ('.auth()->user()->tanda_tangan_diperbarui_pada?->format('d/m/Y').')' : 'BELUM diunggah' }}</p>
<form method="post" action="{{ route('admin.ttd.update') }}" enctype="multipart/form-data">@csrf
<input type="file" name="tanda_tangan" accept="image/png,image/jpeg" required><p><button class="btn">Unggah</button></p></form></div>
@endsection

@extends('layouts.app')
@section('judul', 'Lapor Fasilitas')
@section('isi')
    <h1>
        Laporan kerusakan fasilitas</h1>
    <div class="card">
        <form method="post" action="{{ route('pedagang.laporan.store') }}" enctype="multipart/form-data">@csrf
            <p>Lapak: {{ $izin?->slot?->kode_slot ?? '— (tanpa SIPT aktif)' }}</p>
            <label>Deskripsi</label>
            <textarea name="deskripsi" required></textarea>
            <label>Foto (maks 5)</label><input type="file" name="foto[]" accept="image/*" multiple>
            <p><button class="btn">Kirim</button></p>
        </form>
    </div>
    <div class="card tbl">
        <table>
            <tr>
                <th>Tanggal</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Foto</th>
            </tr>
            @foreach ($laporan as $l)
                <tr>
                    <td>{{ $l->dilaporkan_pada->format('d/m/Y') }}</td>
                    <td>{{ $l->deskripsi }}</td>
                    <td><span class="badge">{{ $l->status }}</span></td>
                    <td>
                        @foreach ($l->photos as $f)
                            <a href="{{ route('berkas.foto', $f) }}" target="_blank">foto {{ $loop->iteration }}</a>
                        @endforeach
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection

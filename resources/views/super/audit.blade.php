@extends('layouts.app')
@section('judul', 'Audit Log')
@section('isi')
    <h1>
        Audit log</h1>
    <div class="card tbl">
        <table>
            <tr>
                <th>Waktu</th>
                <th>Pengguna</th>
                <th>Aksi</th>
                <th>Objek</th>
                <th>IP</th>
            </tr>
            @foreach ($logs as $l)
                <tr>
                    <td>{{ $l->dibuat_pada }}</td>
                    <td>{{ $l->user?->nama ?? '—' }}</td>
                    <td>{{ $l->aksi }}</td>
                    <td>{{ $l->nama_tabel }}#{{ $l->id_rekaman }}</td>
                    <td>{{ $l->alamat_ip }}</td>
                </tr>
            @endforeach
        </table>
    </div>{{ $logs->links() }}
@endsection

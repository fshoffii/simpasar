@extends('layouts.app')
@section('judul', 'Admin Pasar')
@section('isi')
    <h1>
        Admin Pasar</h1>
    <div class="card">
        <form method="post" action="{{ route('super.admin.store') }}">@csrf
            <label>Nama</label><input name="nama" required><label>Email</label><input type="email" name="email"
                required><label>Telepon</label><input name="telepon">
            <label>Kata sandi awal</label><input type="password" name="password" required>
            <label>Pasar</label><select name="id_pasar">
                @foreach ($pasar as $p)
                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                @endforeach
            </select>
            <p><button class="btn">Buat admin</button></p>
        </form>
    </div>
    <div class="card tbl">
        <table>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Pasar</th>
                <th>Status</th>
            </tr>
            @foreach ($admins as $a)
                <tr>
                    <td>{{ $a->nama }}</td>
                    <td>{{ $a->email }}</td>
                    <td>{{ $a->market?->nama }}</td>
                    <td>{{ $a->status }}</td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection

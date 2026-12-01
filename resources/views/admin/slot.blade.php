@extends('layouts.app')
@section('judul', 'Zona & Lapak')
@section('isi')
    <h1>
        Zona & lapak</h1>
    <div class="g">
        <div class="card">
            <h2>Tambah zona</h2>
            <form method="post" action="{{ route('admin.zona.store') }}">@csrf
                <label>Nama zona</label><input name="nama_zona" required><label>Deskripsi</label><input name="deskripsi">
                <p><button class="btn">Simpan</button></p>
            </form>
        </div>
        <div class="card">
            <h2>Tambah lapak</h2>
            <form method="post" action="{{ route('admin.slot.store') }}">@csrf
                <label>Zona</label><select name="id_zona">
                    @foreach ($zones as $z)
                        <option value="{{ $z->id }}">{{ $z->nama_zona }}</option>
                    @endforeach
                </select>
                <label>Kode</label><input name="kode_slot" required><label>Nomor</label><input name="nomor_slot" required>
                <label>Jenis</label><select name="jenis_fasilitas">
                    @foreach (['toko', 'kios', 'los', 'pelataran'] as $j)
                        <option>{{ $j }}</option>
                    @endforeach
                </select>
                <label>Luas (m²)</label><input name="luas_m2" type="number" step="0.01" required>
                <p><button class="btn">Simpan</button></p>
            </form>
        </div>
    </div>
    @foreach ($zones as $z)
        <div class="card tbl">
            <h2>{{ $z->nama_zona }}</h2>
            <table>
                <tr>
                    <th>Kode</th>
                    <th>Jenis</th>
                    <th>Luas</th>
                    <th>Hunian</th>
                    <th>Kondisi</th>
                </tr>
                @foreach ($z->slots as $s)
                    <tr>
                        <td>{{ $s->kode_slot }}</td>
                        <td>{{ $s->jenis_fasilitas }}</td>
                        <td>{{ $s->luas_m2 }}</td>
                        <td><span class="badge">{{ $s->status_hunian }}</span></td>
                        <td>
                            <form method="post" action="{{ route('admin.slot.update', $s) }}"
                                style="display:flex;gap:.4rem">@csrf @method('PATCH')
                                <select name="status_kondisi">
                                    @foreach (['baik', 'rusak', 'pemeliharaan'] as $k)
                                        <option @selected($s->status_kondisi === $k)>{{ $k }}</option>
                                    @endforeach
                                </select>
                                <button class="btn o">Ubah</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endforeach
@endsection

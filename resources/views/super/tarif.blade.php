@extends('layouts.app')
@section('judul', 'Tarif')
@section('isi')
    <h1>
        Tarif retribusi</h1>
    <div class="card">
        <form method="post" action="{{ route('super.tarif.store') }}">@csrf
            <div class="g">
                <div><label>Kelas</label><select name="kelas_pasar">
                        <option>I</option>
                        <option>II</option>
                        <option>III</option>
                    </select></div>
                <div><label>Jenis</label><select name="jenis_fasilitas">
                        @foreach (['toko', 'kios', 'los', 'pelataran'] as $j)
                            <option>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label>Tarif per m²/bulan</label><input type="number" step="0.01" name="tarif_per_m2" required></div>
                <div><label>Berlaku dari</label><input type="date" name="berlaku_dari" required></div>
            </div>
            <label>Dasar hukum (satu per baris)</label>
            <textarea name="dasar_hukum"></textarea>
            <p><button class="btn">Simpan</button></p>
        </form>
    </div>
    <div class="card tbl">
        <table>
            <tr>
                <th>Kelas</th>
                <th>Jenis</th>
                <th>Tarif/m²</th>
                <th>Berlaku</th>
            </tr>
            @foreach ($tarif as $t)
                <tr>
                    <td>{{ $t->kelas_pasar }}</td>
                    <td>{{ $t->jenis_fasilitas }}</td>
                    <td>Rp {{ number_format($t->tarif_per_m2, 0, ',', '.') }}</td>
                    <td>{{ $t->berlaku_dari->format('d/m/Y') }} – {{ $t->berlaku_sampai?->format('d/m/Y') ?? 'sekarang' }}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection

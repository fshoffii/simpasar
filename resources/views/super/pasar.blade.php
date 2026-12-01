@extends('layouts.app')
@section('judul', 'Pasar')
@section('isi')
    <h1>
        Pasar</h1>
    @php $f = fn($m = null) => [['kode_pasar', 'Kode', $m?->kode_pasar], ['nama', 'Nama', $m?->nama], ['alamat', 'Alamat', $m?->alamat], ['luas_m2', 'Luas m²', $m?->luas_m2], ['nama_uptd', 'Nama UPTD', $m?->nama_uptd], ['rekening_pembayaran', 'Rekening pembayaran', $m?->rekening_pembayaran]]; @endphp
    <div class="card">
        <h2>Tambah pasar</h2>
        <form method="post" action="{{ route('super.pasar.store') }}">@csrf
            @foreach ($f() as [$n, $l, $v])
                <label>{{ $l }}</label><input name="{{ $n }}" value="{{ old($n) }}">
            @endforeach
            <label>Kelas</label><select name="kelas">
                <option>I</option>
                <option>II</option>
                <option>III</option>
            </select>
            <input type="hidden" name="status" value="aktif">
            <p><button class="btn">Simpan</button></p>
        </form>
    </div>
    @foreach ($pasar as $m)
        <div class="card">
            <h2>{{ $m->nama }} <span class="badge">Kelas {{ $m->kelas }}</span> <span
                    class="badge">{{ $m->status }}</span> — {{ $m->admins_count }} admin</h2>
            <form method="post" action="{{ route('super.pasar.update', $m) }}">@csrf @method('PUT')
                @foreach ($f($m) as [$n, $l, $v])
                    <label>{{ $l }}</label><input name="{{ $n }}" value="{{ $v }}">
                @endforeach
                <label>Kelas</label><select name="kelas">
                    @foreach (['I', 'II', 'III'] as $k)
                        <option @selected($m->kelas === $k)>{{ $k }}</option>
                    @endforeach
                </select>
                <label>Status</label><select name="status">
                    @foreach (['aktif', 'tidak_aktif'] as $k)
                        <option @selected($m->status === $k)>{{ $k }}</option>
                    @endforeach
                </select>
                <p><button class="btn o">Perbarui</button></p>
            </form>
        </div>
    @endforeach
@endsection

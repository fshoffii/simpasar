<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'SIMPASAR') — SIMPASAR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/simpasar.css') }}">
</head>

<body>
    @php
        $nav = fn(string $rute, string $ikon, string $teks, array $cocok = []) => [
            $rute,
            $ikon,
            $teks,
            $cocok ?: [$rute],
        ];
        $menu = [];
        if (auth()->check()) {
            $menu[] = ['Utama', [$nav('dashboard', 'house', 'Beranda')]];
            if (auth()->user()->hasRole('pedagang')) {
                $menu[] = [
                    'Pedagang',
                    [
                        $nav('pedagang.lapak', 'search', 'Cari Lapak'),
                        $nav('pedagang.pengajuan', 'clipboard-list', 'Pengajuan'),
                        $nav('pedagang.izin', 'shield-check', 'SIPT'),
                        $nav('pedagang.laporan', 'triangle-alert', 'Lapor Fasilitas'),
                    ],
                ];
            }
            if (auth()->user()->hasRole('admin')) {
                $menu[] = [
                    'Admin Pasar',
                    [
                        $nav('admin.pedagang', 'users', 'Verifikasi'),
                        $nav('admin.pengajuan', 'clipboard-list', 'Pengajuan'),
                        $nav('admin.skrd', 'file-text', 'SKRD'),
                        $nav('admin.slot', 'layout-grid', 'Lapak'),
                        $nav('admin.laporan', 'triangle-alert', 'Laporan'),
                        $nav('admin.ttd', 'pen-line', 'Tanda Tangan'),
                    ],
                ];
            }
            if (auth()->user()->hasRole('super_admin')) {
                $menu[] = [
                    'Super Admin',
                    [
                        $nav('super.pasar', 'landmark', 'Pasar'),
                        $nav('super.admin', 'users', 'Admin'),
                        $nav('super.tarif', 'tag', 'Tarif'),
                        $nav('super.ledger', 'wallet', 'Ledger'),
                        $nav('super.hapus', 'user-x', 'Hapus Akun'),
                        $nav('super.audit', 'history', 'Audit'),
                    ],
                ];
            }
        }
    @endphp
    <input type="checkbox" id="navtoggle">
    <header class="top">
        @auth<label for="navtoggle" class="burger" aria-label="Menu"><x-icon name="menu"
                :size="22" /></label>@endauth
        <a href="{{ route('dashboard') }}"><img src="{{ asset('assets/logo.svg') }}" alt="Simpasar"></a>
        <span class="sp"></span>
        @auth
            <a class="who" href="{{ route('profil.edit') }}"><x-icon
                    name="user" /><span>{{ auth()->user()->nama }}</span></a>
            <form class="in" method="post" action="{{ route('logout') }}">@csrf<button class="who"
                    style="border:0;font:inherit;cursor:pointer" title="Keluar"><x-icon
                        name="log-out" /><span>Keluar</span></button></form>
        @endauth
    </header>
    <div class="shell">
        @auth
            <aside class="side">
                @foreach ($menu as [$judulGrup, $item])
                    <div class="grp">{{ $judulGrup }}</div>
                    @foreach ($item as [$rute, $ikon, $teks, $cocok])
                        <a href="{{ route($rute) }}" class="{{ request()->routeIs(...$cocok) ? 'on' : '' }}"><x-icon
                                :name="$ikon" />{{ $teks }}</a>
                    @endforeach
                @endforeach
                <div class="grp">Akun</div>
                <a href="{{ route('profil.edit') }}" class="{{ request()->routeIs('profil.*') ? 'on' : '' }}"><x-icon
                        name="user" />Profil &amp; Sandi</a>
            </aside>
        @endauth
        <main>
            @if (session('ok'))
                <div class="ok">{{ session('ok') }}</div>
            @endif
            @if ($errors->any())
                <div class="err">
                    @foreach ($errors->all() as $e)
                        <div>{{ $e }}</div>
                    @endforeach
                </div>
            @endif
            @yield('isi')
        </main>
    </div>
</body>

</html>

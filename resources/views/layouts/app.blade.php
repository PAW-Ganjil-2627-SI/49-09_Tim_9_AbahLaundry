<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('judul', 'Laundry Abah')</title>
    <title>@yield('title', 'Laundry Abah')</title>

    <!-- Muat font Outfit sesuai token --font di base.css -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('css/base.css') }}?v={{ filemtime(public_path('css/base.css')) }}" />
    <link rel="stylesheet" href="{{ asset('css/bahan.css') }}?v={{ filemtime(public_path('css/bahan.css')) }}" />
    <link rel="stylesheet" href="{{ asset('css/motion.css') }}?v={{ filemtime(public_path('css/motion.css')) }}" />
    @stack('styles')
</head>
<body>
    <header class="navbar">
        <a class="merek" href="{{ route('bahan.index') }}">
            <img src="{{ asset('img/Logo.png') }}" alt="Logo Laundry Abah" width="48" height="48" />
            <span class="teks"><span>Laundry</span> Abah</span>
        </a>

        <button type="button" class="tombol-menu" id="tombol-menu" aria-controls="menu-utama" aria-expanded="false" hidden>Menu</button>

        <nav id="menu-utama" aria-label="Menu utama">
            @if(Route::has('order.index'))
                <a href="{{ route('order.index') }}" class="{{ request()->routeIs('order.*') ? 'aktif' : '' }}">Order</a>
            @endif

            @if(Route::has('order.cek'))
                <a href="{{ route('order.cek') }}" class="{{ request()->routeIs('order.cek') ? 'aktif' : '' }}">Cek pesanan</a>
            @endif

            <a href="{{ Route::has('bantuan') ? route('bantuan') : '#' }}" class="{{ request()->routeIs('bantuan') ? 'aktif' : '' }}">Bantuan</a>

            @auth('admin')
                <div class="menu-admin">
                    @if(Route::has('admin.order.index'))
                        <a href="{{ route('admin.order.index') }}" class="{{ request()->routeIs('admin.order.*') ? 'aktif' : '' }}">Kelola pesanan</a>
                    @endif

                    <a href="{{ route('bahan.index') }}" class="{{ request()->routeIs('bahan.*') ? 'aktif' : '' }}" @if(request()->routeIs('bahan.*')) aria-current="page" @endif>Kelola stock</a>

                    @if(Route::has('admin.komplain.index'))
                        <a href="{{ route('admin.komplain.index') }}" class="{{ request()->routeIs('admin.komplain.*') ? 'aktif' : '' }}">Komplain</a>
                    @endif

                    @if(Route::has('admin.audit') && in_array(auth('admin')->user()->peran ?? auth('admin')->user()->role ?? '', ['admin']))
                        <a href="{{ route('admin.audit') }}" class="{{ request()->routeIs('admin.audit') ? 'aktif' : '' }}">Audit</a>
                    @endif
                </div>
            @endauth

            <div class="menu-akun">
                @auth('admin')
                    @php
                        $userAdmin = auth('admin')->user();
                        $peranLabel = ucfirst($userAdmin->peran ?? $userAdmin->role ?? 'Admin');
                        $namaUser = $userAdmin->nama ?? $userAdmin->name ?? 'User';
                    @endphp
                    <div class="akun-nama">
                        {{ $peranLabel }}: {{ $namaUser }}
                    </div>

                    <form action="{{ route('admin.keluar') }}" method="POST">
                        @csrf
                        <button type="submit" class="tautan-keluar">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('admin.masuk') }}">Masuk Admin</a>
                @endauth
            </div>
        </nav>
      <a class="merek" href="{{ url('/') }}">
        <img src="{{ asset('img/Logo.png') }}" alt="" width="48" height="48" />
        <span class="teks"><span>Laundry</span> Abah</span>
      </a>
      {{-- Tombol ini baru ditampilkan app.js. Tanpa JavaScript menu tetap tampil sebagai daftar di bawah logo. --}}
      <button type="button" class="tombol-menu" id="tombol-menu" aria-controls="menu-utama" aria-expanded="false" hidden>Menu</button>
      <nav id="menu-utama" aria-label="Menu utama">
        <a href="{{ url('/') }}">Order</a>
        <a href="">Cek pesanan</a>
        <a href="">Bantuan</a>

        @if (auth('admin')->check())
          <hr class="pemisah-menu" style="width: 100%; border: 0; border-top: 1px solid rgba(255, 255, 255, 0.16); margin: 0.5rem 0;" />

          <a href="{{ route('pelanggan.index') }}" class="{{ request()->routeIs('pelanggan.*') ? 'aktif' : '' }}">Data pelanggan</a>
          <a href="{{ Route::has('admin.order.index') ? route('admin.order.index') : '#' }}" class="{{ request()->routeIs('admin.order.*') ? 'aktif' : '' }}">Kelola pesanan</a>
          <a href="{{ Route::has('admin.komplain.index') ? route('admin.komplain.index') : '#' }}" class="{{ request()->routeIs('admin.komplain.*') ? 'aktif' : '' }}">Komplain</a>

          @if (auth('admin')->user()->peran === 'admin')
            <a href="{{ Route::has('admin.audit') ? route('admin.audit') : '#' }}" class="{{ request()->routeIs('admin.audit') ? 'aktif' : '' }}">Audit</a>
          @endif

          <div class="menu-akun">
            <span class="info-akun" style="display: block; padding: 0.45rem 0.85rem; font-weight: 600; font-size: 0.92rem; color: #ffffff;">
              {{ ucfirst(auth('admin')->user()->peran) }}: {{ auth('admin')->user()->name }}
            </span>
            <form action="{{ route('admin.keluar') }}" method="POST" style="margin: 0;">
              @csrf
              <button type="submit" class="tombol-keluar" style="background: none; border: 0; color: rgba(255, 255, 255, 0.85); font: inherit; padding: 0.45rem 0.85rem; width: 100%; text-align: left; cursor: pointer;">
        <a href="#">Cek pesanan</a>
        <a href="#">Bantuan</a>

        @auth('admin')
          <hr style="border: none; border-top: 1px solid rgba(255,255,255,0.2); margin: 10px 0;">
          <a href="{{ route('admin.order.index') }}" class="{{ request()->routeIs('admin.order.*') ? 'aktif' : '' }}" @if (request()->routeIs('admin.order.*')) aria-current="page" @endif>Kelola pesanan</a>
          <a href="{{ route('admin.mesin.index') }}" class="{{ request()->routeIs('admin.mesin.*') ? 'aktif' : '' }}" @if (request()->routeIs('admin.mesin.*')) aria-current="page" @endif>Mesin &amp; Peralatan</a>
          <a href="{{ route('admin.audit') }}" class="{{ request()->routeIs('admin.audit') ? 'aktif' : '' }}" @if (request()->routeIs('admin.audit')) aria-current="page" @endif>Audit</a>

          <div class="menu-akun">
            <span style="display: block; padding: 6px 12px; font-weight: 600; font-size: 14px;">
              Admin: {{ Auth::guard('admin')->user()->name ?? Auth::guard('admin')->user()->nama ?? 'Admin' }}
            </span>
            <form action="{{ route('admin.keluar') }}" method="POST">
              @csrf
              <button type="submit" style="background: none; border: none; color: inherit; font: inherit; cursor: pointer; padding: 6px 12px; text-align: left; width: 100%;">
                Keluar
              </button>
            </form>
          </div>
        @else
          <div class="menu-akun">
            <a href="{{ route('masuk') }}" class="{{ request()->routeIs('masuk') ? 'aktif' : '' }}">Masuk</a>
            <a href="{{ route('daftar') }}" class="tombol-nav {{ request()->routeIs('daftar') ? 'aktif' : '' }}">Daftar</a>
          </div>
        @endif
            <a href="{{ route('masuk') }}" class="{{ request()->routeIs('masuk') ? 'aktif' : '' }}" @if (request()->routeIs('masuk')) aria-current="page" @endif>Masuk</a>
            <a href="{{ route('daftar') }}" class="tombol-nav {{ request()->routeIs('daftar') ? 'aktif' : '' }}" @if (request()->routeIs('daftar')) aria-current="page" @endif>Daftar</a>
          </div>
        @endauth
      </nav>
    </header>

    <div class="halaman">
      @yield('isi')
      @yield('content')
        <main>
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
    @stack('scripts')
  </body>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Beranda') — DompetSehat PKK</title>
  <meta name="description" content="Aplikasi web edukatif dan gamifikasi literasi keuangan keluarga untuk rumah tangga dan ibu-ibu PKK." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/dompetsehat.css', 'resources/js/dompetsehat.js'])
</head>
<body class="{{ config('dompetsehat.show_proto_toolbar', true) ? '' : 'no-toolbar' }}" data-flash-toast="{{ session('toast') }}">

  @include('partials.proto-bar')

  <div class="app-stage">
    <div class="app-shell">
      <div class="mobile-statusbar" aria-hidden="true">
        <span>09:41</span>
        <div class="mobile-notch"></div>
        <span>5G 🔋</span>
      </div>

      <aside class="desktop-sidebar" aria-label="Navigasi utama desktop">
        <div class="sidebar-logo">
          <div class="logo-mark" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
          </div>
          <div>
            <div class="logo-title">DompetSehat PKK</div>
            <div class="logo-sub">Keluarga Tenang, Bebas Pinjol</div>
          </div>
        </div>

        <nav class="sidebar-nav">
          @if ($shell['is_guest'])
            <a href="{{ route('login') }}" class="sidebar-item">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
              <span>01. Masuk (Login)</span>
            </a>
            <a href="{{ route('register') }}" class="sidebar-item">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
              <span>02. Daftar PKK</span>
            </a>
            <div class="sidebar-divider"></div>
          @endif

          <a href="{{ route('home') }}" class="sidebar-item {{ request()->routeIs('home') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
            <span>03. Beranda</span>
          </a>
          <a href="{{ route('health.index') }}" class="sidebar-item {{ request()->routeIs('health.*') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
            <span>04. Cek Uang</span>
          </a>
          <a href="{{ route('simulation.index') }}" class="sidebar-item {{ request()->routeIs('simulation.*') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span>05. Simulasi Pinjol</span>
          </a>
          <a href="{{ route('savings.index') }}" class="sidebar-item {{ request()->routeIs('savings.*') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
            <span>06. Nabung PKK</span>
          </a>

          <div class="sidebar-divider"></div>

          <a href="{{ route('design-system') }}" class="sidebar-item {{ request()->routeIs('design-system') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
            <span>00. Design System</span>
          </a>

          @if ($shell['is_admin'])
            <a href="{{ route('admin.dashboard') }}" class="sidebar-item {{ request()->routeIs('admin.*') ? 'active' : '' }}">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
              <span>Panel Pengurus</span>
            </a>
          @endif
        </nav>

        <div class="sidebar-pkk-card">
          <strong>🌸 {{ $shell['group_name'] }}</strong>
          @if ($shell['is_guest'])
            <span>Sedang dalam Mode Tamu. Daftar gratis agar progres tersimpan permanen!</span>
          @else
            <span>{{ $shell['group_active_members'] }} Ibu aktif menabung. Tetap semangat, {{ $shell['display_name'] }}!</span>
            <form action="{{ route('logout') }}" method="POST" class="sidebar-auth-actions">
              @csrf
              <button type="submit" class="btn btn-outline btn-block">Keluar Akun</button>
            </form>
          @endif
        </div>
      </aside>

      <main class="app-main" id="app-main">
        @if ($shell['is_guest'] && !request()->routeIs('design-system'))
          <div class="guest-banner">
            <span>🌿 Anda menggunakan <strong>Mode Tamu</strong> — data tersimpan sementara di sesi ini.</span>
            <a href="{{ route('register') }}" class="btn btn-secondary">Daftar Gratis</a>
          </div>
        @endif

        @if ($errors->any())
          <div class="form-alert" role="alert">
            {{ $errors->first() }}
          </div>
        @endif

        @yield('content')
      </main>

      <nav class="bottom-nav" aria-label="Navigasi bawah aplikasi">
        <a href="{{ route('home') }}" class="bnav-item {{ request()->routeIs('home') ? 'active' : '' }}">
          <div class="bnav-icon-wrap">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
          </div>
          <span>Beranda</span>
        </a>

        <a href="{{ route('health.index') }}" class="bnav-item {{ request()->routeIs('health.*') ? 'active' : '' }}">
          <div class="bnav-icon-wrap">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
          </div>
          <span>Cek Uang</span>
        </a>

        <a href="{{ route('simulation.index') }}" class="bnav-item {{ request()->routeIs('simulation.*') ? 'active' : '' }}">
          <div class="bnav-icon-wrap">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          </div>
          <span>Simulasi</span>
        </a>

        <a href="{{ route('savings.index') }}" class="bnav-item {{ request()->routeIs('savings.*') ? 'active' : '' }}">
          <div class="bnav-icon-wrap">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
          </div>
          <span>Nabung</span>
        </a>
      </nav>
    </div>
  </div>

  {{-- Global Info Modals (Help & Notif) --}}
  <x-modal id="modal-help" title="❓ Panduan Singkat DompetSehat PKK">
    <p style="font-size:14px; color:var(--text-secondary); margin-bottom:12px;">Aplikasi ini dibuat khusus agar mudah dipakai di HP:</p>
    <div class="stack-sm" style="margin-bottom:16px;">
      <div class="card" style="padding:12px 14px; background:var(--bg-main);">
        <strong>1. Cek Keuangan:</strong> Geser pemasukan, kebutuhan, dan cicilan untuk tahu status Hijau / Kuning / Merah.
      </div>
      <div class="card" style="padding:12px 14px; background:var(--bg-main);">
        <strong>2. Simulasi Pinjol:</strong> Bandingkan uang yang benar-benar diterima vs total bunga sebelum mengambil pinjaman.
      </div>
      <div class="card" style="padding:12px 14px; background:var(--bg-main);">
        <strong>3. Nabung PKK:</strong> Centang misi mingguan &amp; bagikan semangat ke grup WA tanpa buka nominal pribadi.
      </div>
    </div>
    <button type="button" class="btn btn-primary btn-block" data-close-modal>Mengerti, Terima Kasih</button>
  </x-modal>

  <x-modal id="modal-notif" :title="'🔔 Kabar '.$shell['group_name']">
    <div class="stack-sm" style="margin-bottom:16px;">
      @forelse ($shell['announcements'] as $item)
        <div class="card" style="padding:12px 14px; {{ $item->tone === 'primary' ? 'background:var(--primary-soft); border-color:var(--primary-border);' : ($item->tone === 'warning' ? 'background:var(--warning-soft); border-color:var(--warning-border);' : 'background:var(--bg-main);') }}">
          <strong style="font-size:14px; {{ $item->tone === 'primary' ? 'color:var(--primary);' : '' }}">{{ $item->emoji }} {{ $item->title }}</strong>
          <p style="font-size:13.5px; color:var(--text-secondary); margin-top:2px;">{{ $item->body }}</p>
        </div>
      @empty
        <div class="card" style="padding:12px 14px; background:var(--bg-main);">
          <p style="font-size:13.5px; color:var(--text-secondary);">Belum ada pengumuman terbaru dari pengurus PKK.</p>
        </div>
      @endforelse
    </div>
    <button type="button" class="btn btn-primary btn-block" data-close-modal>Tutup</button>
  </x-modal>

  @stack('modals')

  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  @php
    $dsContext = [
        'displayName' => $shell['display_name'],
        'groupName' => $shell['group_name'],
        'isGuest' => $shell['is_guest'],
        'shareWaUrl' => route('savings.share-wa'),
    ];
  @endphp
  <script>
    window.__DS_CONFIG__ = {{ \Illuminate\Support\Js::from(config('dompetsehat')) }};
    window.__DS_CONTEXT__ = {{ \Illuminate\Support\Js::from($dsContext) }};
  </script>
  @stack('scripts')
</body>
</html>

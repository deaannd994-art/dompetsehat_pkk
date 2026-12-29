<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Beranda') — DompetSehat PKK</title>
  <meta name="description" content="Aplikasi web edukatif literasi keuangan keluarga dan simulasi bebas pinjaman online ilegal untuk kelompok PKK dan rumah tangga." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/dompetsehat.css', 'resources/js/dompetsehat.js'])
</head>
<body class="app-body" data-flash-toast="{{ session('toast') }}">

  <div class="web-shell">
    {{-- Desktop Left Sidebar (>= 1024px) --}}
    <aside class="web-sidebar" aria-label="Navigasi utama">
      <a href="{{ route('home') }}" class="brand-lockup">
        <span class="brand-mark" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L4 5.5v5.5c0 5 3.4 9.5 8 11 4.6-1.5 8-6 8-11V5.5L12 2z"/><rect x="8.5" y="9" width="7" height="5.5" rx="1.2"/><circle cx="13.5" cy="11.75" r="0.8" fill="currentColor"/></svg>
        </span>
        <span class="brand-text">
          <strong>DompetSehat PKK</strong>
          <span>Keuangan Keluarga Sehat</span>
        </span>
      </a>

      <nav class="web-nav" aria-label="Menu aplikasi">
        <a href="{{ route('home') }}" class="web-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
          <span>Beranda</span>
        </a>
        <a href="{{ route('health.index') }}" class="web-nav-link {{ request()->routeIs('health.*') ? 'active' : '' }}">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
          <span>Cek Keuangan</span>
        </a>
        <a href="{{ route('simulation.index') }}" class="web-nav-link {{ request()->routeIs('simulation.*') ? 'active' : '' }}">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <span>Simulasi Pinjol</span>
        </a>
        <a href="{{ route('savings.index') }}" class="web-nav-link {{ request()->routeIs('savings.*') ? 'active' : '' }}">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
          <span>Nabung PKK</span>
        </a>

        @if ($shell['is_admin'])
          <div class="web-nav-divider"></div>
          <a href="{{ route('admin.dashboard') }}" class="web-nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
            <span>Panel Pengurus</span>
          </a>
        @endif
      </nav>

      <div class="sidebar-account">
        <div class="account-profile">
          <div class="avatar-circle avatar-sm" aria-hidden="true">{{ $shell['initials'] }}</div>
          <div class="account-meta">
            <strong>{{ $shell['is_guest'] ? 'Mode Tamu' : $shell['display_name'] }}</strong>
            <span>{{ $shell['is_guest'] ? 'Belum masuk akun' : $shell['group_name'] }}</span>
          </div>
        </div>
        @if ($shell['is_guest'])
          <div class="account-actions">
            <a href="{{ route('login') }}" class="btn btn-outline btn-sm btn-block">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-primary btn-sm btn-block">Daftar Akun</a>
          </div>
        @else
          <form action="{{ route('logout') }}" method="POST" class="account-actions">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm btn-block">Keluar</button>
          </form>
        @endif
      </div>
    </aside>

    {{-- Main Column --}}
    <div class="web-main-col">
      {{-- Sticky Clean Web Topbar --}}
      <header class="web-topbar">
        <div class="topbar-left">
          <a href="{{ route('home') }}" class="mobile-brand-mark" aria-label="DompetSehat PKK">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L4 5.5v5.5c0 5 3.4 9.5 8 11 4.6-1.5 8-6 8-11V5.5L12 2z"/><rect x="8.5" y="9" width="7" height="5.5" rx="1.2"/><circle cx="13.5" cy="11.75" r="0.8" fill="currentColor"/></svg>
          </a>
          <div class="topbar-heading">
            <span class="topbar-title">@yield('page_title', 'Beranda')</span>
            <span class="topbar-sub">@yield('page_subtitle', 'Assalamu\'alaikum, '.$shell['greeting_name'])</span>
          </div>
        </div>

        <div class="topbar-right">
          <span class="pkk-chip topbar-group-chip">
            <span aria-hidden="true">🌸</span>
            <span>{{ $shell['group_name'] }}</span>
          </span>
          <button type="button" class="icon-btn" data-open-modal="modal-help" aria-label="Panduan singkat" title="Panduan singkat">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          </button>
          <button type="button" class="icon-btn" data-open-modal="modal-notif" aria-label="Notifikasi" title="Notifikasi">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            @if ($shell['announcements']->isNotEmpty())
              <span class="notif-dot" aria-hidden="true"></span>
            @endif
          </button>
          @if ($shell['is_guest'])
            <a href="{{ route('login') }}" class="topbar-avatar-link" aria-label="Masuk akun" title="Masuk / Daftar">
              <div class="avatar-circle avatar-sm">{{ $shell['initials'] }}</div>
            </a>
          @else
            <div class="avatar-circle avatar-sm topbar-avatar-desktop" title="{{ $shell['display_name'] }}" aria-hidden="true">{{ $shell['initials'] }}</div>
          @endif
        </div>
      </header>

      <main class="web-content" id="app-main">
        @if ($shell['is_guest'])
          <div class="guest-strip" id="guest-banner" role="note">
            <div class="guest-strip-text">
              <span aria-hidden="true">🌿</span>
              <span>Mode Tamu aktif — progres hanya tersimpan di sesi ini. <strong>Daftar gratis</strong> agar data tersimpan permanen di kelompok PKK.</span>
            </div>
            <div class="guest-strip-actions">
              <a href="{{ route('register') }}" class="btn btn-secondary btn-xs">Daftar Gratis</a>
              <button type="button" class="guest-strip-close" id="btn-dismiss-guest-banner" aria-label="Tutup pemberitahuan">✕</button>
            </div>
          </div>
        @endif

        @if ($errors->any())
          <div class="form-alert" role="alert">
            {{ $errors->first() }}
          </div>
        @endif

        @yield('content')
      </main>

      <footer class="web-footer">
        <div>
          <strong>DompetSehat PKK</strong> — Literasi Keuangan Keluarga &amp; Pencegahan Pinjaman Online Ilegal
        </div>
        <div class="web-footer-links">
          <span>Cek legalitas resmi:</span>
          <a href="tel:{{ $shell['ojk']['phone'] }}">OJK {{ $shell['ojk']['phone'] }}</a>
          <span aria-hidden="true">•</span>
          <a href="https://wa.me/{{ $shell['ojk']['whatsapp_raw'] }}" target="_blank" rel="noopener noreferrer">WA {{ $shell['ojk']['whatsapp'] }}</a>
        </div>
      </footer>
    </div>
  </div>

  {{-- Mobile Bottom Navigation (< 1024px) --}}
  <nav class="bottom-nav" aria-label="Navigasi bawah">
    <a href="{{ route('home') }}" class="bnav-item {{ request()->routeIs('home') ? 'active' : '' }}">
      <span class="bnav-icon-wrap">
        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
      </span>
      <span>Beranda</span>
    </a>
    <a href="{{ route('health.index') }}" class="bnav-item {{ request()->routeIs('health.*') ? 'active' : '' }}">
      <span class="bnav-icon-wrap">
        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
      </span>
      <span>Cek</span>
    </a>
    <a href="{{ route('simulation.index') }}" class="bnav-item {{ request()->routeIs('simulation.*') ? 'active' : '' }}">
      <span class="bnav-icon-wrap">
        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      </span>
      <span>Simulasi</span>
    </a>
    <a href="{{ route('savings.index') }}" class="bnav-item {{ request()->routeIs('savings.*') ? 'active' : '' }}">
      <span class="bnav-icon-wrap">
        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
      </span>
      <span>Nabung</span>
    </a>
  </nav>

  {{-- Global Info Modals --}}
  <x-modal id="modal-help" title="Panduan Singkat DompetSehat PKK">
    <p style="font-size:14px; color:var(--text-secondary); margin-bottom:12px;">Aplikasi ini dirancang mudah digunakan di HP maupun laptop:</p>
    <div class="stack-sm" style="margin-bottom:16px;">
      <div class="card" style="padding:12px 14px; background:var(--bg-main);">
        <strong>1. Cek Keuangan:</strong> Geser pemasukan, kebutuhan, dan cicilan untuk mengetahui status Hijau / Kuning / Merah.
      </div>
      <div class="card" style="padding:12px 14px; background:var(--bg-main);">
        <strong>2. Simulasi Pinjol:</strong> Bandingkan uang bersih yang diterima dengan total bunga sebelum mengambil pinjaman.
      </div>
      <div class="card" style="padding:12px 14px; background:var(--bg-main);">
        <strong>3. Nabung PKK:</strong> Centang misi mingguan &amp; bagikan semangat ke grup WA tanpa menampilkan nominal pribadi.
      </div>
    </div>
    <button type="button" class="btn btn-primary btn-block" data-close-modal>Mengerti, Terima Kasih</button>
  </x-modal>

  <x-modal id="modal-notif" :title="'Kabar '.$shell['group_name']">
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

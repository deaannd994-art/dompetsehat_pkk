<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Masuk') — DompetSehat PKK</title>
  <meta name="description" content="Masuk atau daftar ke DompetSehat PKK untuk mengatur anggaran rumah tangga dan simulasi bebas pinjaman online ilegal." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/dompetsehat.css', 'resources/js/dompetsehat.js'])
</head>
<body class="auth-body" data-flash-toast="{{ session('toast') }}">

  <div class="auth-split">
    {{-- Left Showcase Panel (Desktop >= 1024px) --}}
    <section class="auth-brand-panel" aria-label="Tentang DompetSehat PKK">
      <div class="auth-panel-inner">
        <a href="{{ route('home') }}" class="brand-lockup brand-lockup-light">
          <span class="brand-mark brand-mark-light" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L4 5.5v5.5c0 5 3.4 9.5 8 11 4.6-1.5 8-6 8-11V5.5L12 2z"/><rect x="8.5" y="9" width="7" height="5.5" rx="1.2"/><circle cx="13.5" cy="11.75" r="0.8" fill="currentColor"/></svg>
          </span>
          <span class="brand-text">
            <strong>DompetSehat PKK</strong>
            <span>Kelompok PKK &amp; Keluarga</span>
          </span>
        </a>

        <div class="auth-panel-copy">
          <h2>Kelola Uang Keluarga Lebih Tenang &amp; Bebas Pinjol</h2>
          <p>Alat bantu interaktif untuk ibu-ibu dan rumah tangga memantau kesehatan anggaran, membuka fakta bunga pinjaman, serta menabung bersama kelompok PKK.</p>
        </div>

        <div class="auth-panel-illus" aria-hidden="true">
          <svg width="280" height="136" viewBox="0 0 220 106" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="110" cy="54" r="46" fill="rgba(255,255,255,0.12)"/>
            <rect x="64" y="34" width="74" height="48" rx="12" fill="#FFFFFF"/>
            <rect x="116" y="49" width="26" height="18" rx="6" fill="#D5EFE3"/>
            <circle cx="127" cy="58" r="3.5" fill="#E89B2D"/>
            <circle cx="152" cy="34" r="18" fill="#FEF5E6" stroke="#E89B2D" stroke-width="2.5"/>
            <path d="M146 34l4 4 8-8" stroke="#1B7F5C" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="56" cy="28" r="12" fill="#E89B2D"/>
            <text x="56" y="32" text-anchor="middle" fill="#FFFFFF" font-size="11" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">Rp</text>
            <circle cx="164" cy="76" r="7" fill="rgba(255,255,255,0.35)"/>
            <circle cx="48" cy="70" r="5" fill="#F7D7A2"/>
          </svg>
        </div>

        <ul class="auth-benefits">
          <li><span>✓</span> Cek rasio cicilan aman (maksimal 30% pemasukan)</li>
          <li><span>✓</span> Simulasi perbandingan bunga pinjol vs koperasi</li>
          <li><span>✓</span> Nabung bersama tanpa pamer nominal pribadi</li>
        </ul>
      </div>
    </section>

    {{-- Right Form Panel --}}
    <main class="auth-form-panel">
      @yield('content')
    </main>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>
</html>

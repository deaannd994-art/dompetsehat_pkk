<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kanvas 7 Frame — DompetSehat PKK</title>
  <meta name="description" content="Tampilan berdampingan 7 Frame (Design System 800x600 + 6 Layar Mobile 390x844 px) DompetSehat PKK." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/dompetsehat.css'])
</head>
<body class="showcase-page {{ config('dompetsehat.show_proto_toolbar', true) ? '' : 'no-toolbar' }}">

  @include('partials.proto-bar')

  <section class="canvas-showcase" aria-label="Kanvas 7 Frame UI/UX DompetSehat PKK">
    <div class="canvas-intro">
      <div>
        <h1 style="font-size:18px; font-weight:800; color:var(--text-main);">Kanvas UI/UX Lengkap — Frame 0 Design System (800×600) + 6 Layar Mobile (390×844 px, Gap 48px)</h1>
        <p style="font-size:14px; color:var(--text-secondary);">Pratinjau <em>read-only</em> berdampingan. Geser ke kanan untuk melihat ketujuh frame, atau klik judul frame mana pun untuk membuka layar interaktif aslinya.</p>
      </div>
      <a href="{{ route('home') }}" class="btn btn-primary btn-sm">▶ Kembali ke Mode Interaktif</a>
    </div>

    <div class="canvas-board">
      {{-- Frame 0: Design System Mini (800×600) --}}
      <div class="artboard-wrap">
        <div class="artboard-header">
          <a href="{{ route('design-system') }}" class="artboard-header-link">
            <span class="artboard-title">00 • DompetSehat PKK — Design System</span>
            <span class="artboard-size">800 × 600 px</span>
          </a>
        </div>
        <div class="artboard-frame artboard-ds">
          <div class="artboard-scroll" inert>
            <div style="padding:18px;">
              <div class="page-title-block" style="margin-bottom:12px;">
                <span class="page-kicker">🎨 Frame 0 • UI Kit</span>
                <h2 class="page-title" style="font-size:18px;">Design System Mini</h2>
              </div>
              <div class="ds-grid" style="gap:10px;">
                <div class="card" style="padding:12px;">
                  <strong style="font-size:13px; display:block; margin-bottom:8px;">Palet 8 Token</strong>
                  <div class="swatch-grid" style="grid-template-columns:1fr 1fr; gap:6px;">
                    <div class="swatch-item"><div class="swatch-color" style="background:#F8FAF9; width:24px; height:24px;"></div><div><div class="swatch-name" style="font-size:10px;">Bg</div><div class="swatch-hex" style="font-size:10px;">#F8FAF9</div></div></div>
                    <div class="swatch-item"><div class="swatch-color" style="background:#FFFFFF; width:24px; height:24px;"></div><div><div class="swatch-name" style="font-size:10px;">Card</div><div class="swatch-hex" style="font-size:10px;">#FFFFFF</div></div></div>
                    <div class="swatch-item"><div class="swatch-color" style="background:#1B7F5C; width:24px; height:24px;"></div><div><div class="swatch-name" style="font-size:10px;">Primer</div><div class="swatch-hex" style="font-size:10px;">#1B7F5C</div></div></div>
                    <div class="swatch-item"><div class="swatch-color" style="background:#E89B2D; width:24px; height:24px;"></div><div><div class="swatch-name" style="font-size:10px;">Aksen</div><div class="swatch-hex" style="font-size:10px;">#E89B2D</div></div></div>
                    <div class="swatch-item"><div class="swatch-color" style="background:#D97706; width:24px; height:24px;"></div><div><div class="swatch-name" style="font-size:10px;">Waspada</div><div class="swatch-hex" style="font-size:10px;">#D97706</div></div></div>
                    <div class="swatch-item"><div class="swatch-color" style="background:#C93B3B; width:24px; height:24px;"></div><div><div class="swatch-name" style="font-size:10px;">Bahaya</div><div class="swatch-hex" style="font-size:10px;">#C93B3B</div></div></div>
                    <div class="swatch-item"><div class="swatch-color" style="background:#1E2926; width:24px; height:24px;"></div><div><div class="swatch-name" style="font-size:10px;">Teks 1</div><div class="swatch-hex" style="font-size:10px;">#1E2926</div></div></div>
                    <div class="swatch-item"><div class="swatch-color" style="background:#5B6B66; width:24px; height:24px;"></div><div><div class="swatch-name" style="font-size:10px;">Teks 2</div><div class="swatch-hex" style="font-size:10px;">#5B6B66</div></div></div>
                  </div>
                </div>
                <div class="card" style="padding:12px;">
                  <strong style="font-size:13px; display:block; margin-bottom:8px;">Tipografi (Plus Jakarta Sans)</strong>
                  <div style="font-size:20px; font-weight:800;">Rp4.500.000</div>
                  <div style="font-size:15px; font-weight:700; margin-top:4px;">Judul Halaman Utama</div>
                  <div style="font-size:13px; font-weight:600; margin-top:4px;">Label Input &amp; Tombol</div>
                  <div style="font-size:12px; color:var(--text-secondary); margin-top:4px;">Body minimal 14–15px ramah mata.</div>
                </div>
                <div class="card stack-sm" style="padding:12px;">
                  <strong style="font-size:13px;">Tombol (48px • r12)</strong>
                  <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px;">
                    <span class="btn btn-primary btn-xs">Simpan</span>
                    <span class="btn btn-secondary btn-xs">Semangat</span>
                    <span class="btn btn-danger btn-xs">OJK 157</span>
                    <span class="btn btn-outline btn-xs">Sekunder</span>
                  </div>
                </div>
                <div class="card stack-sm" style="padding:12px;">
                  <strong style="font-size:13px;">Lencana &amp; Status</strong>
                  <div style="display:flex; flex-wrap:wrap; gap:6px;">
                    <span class="pill pill-sehat">● Sehat</span>
                    <span class="pill pill-waspada">● Waspada</span>
                    <span class="pill pill-bahaya">● Bahaya</span>
                    <span class="pill pill-amber">🔥 Streak</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Frame 1: Masuk / Login --}}
      <div class="artboard-wrap">
        <div class="artboard-header">
          <a href="{{ route('login') }}" class="artboard-header-link">
            <span class="artboard-title">01 • Masuk / Login Sederhana</span>
            <span class="artboard-size">390 × 844 px</span>
          </a>
        </div>
        <div class="artboard-frame artboard-auth">
          <div class="mobile-statusbar" style="display:flex;" aria-hidden="true"><span>09:41</span><div class="mobile-notch"></div><span>5G 🔋</span></div>
          <div class="artboard-scroll" inert>
            <div style="padding:22px 16px;">
              <div class="auth-brand-head">
                <div class="auth-logo-row">
                  <div class="auth-logo-badge">🌿</div>
                  <div class="page-title" style="font-size:20px;">DompetSehat PKK</div>
                </div>
                <p style="font-size:13px; color:var(--text-secondary);">Atur uang keluarga lebih tenang, bebas jebakan pinjol.</p>
              </div>
              <div class="card card-elevated stack-md">
                <div class="auth-tabs">
                  <span class="auth-tab active">Masuk</span>
                  <span class="auth-tab">Daftar Baru</span>
                </div>
                <div class="field-group">
                  <span class="field-label">Nomor WhatsApp</span>
                  <div class="text-input" style="background:var(--bg-main); color:var(--text-muted);">0812-xxxx-xxxx</div>
                </div>
                <div class="field-group">
                  <span class="field-label">PIN 4 Angka</span>
                  <div class="text-input" style="color:var(--text-muted);">••••</div>
                </div>
                <span class="btn btn-primary btn-block">Masuk Sekarang</span>
              </div>
              <div class="auth-divider">atau</div>
              <span class="btn btn-outline btn-block" style="font-size:13px;">Coba Langsung Tanpa Daftar (Mode Tamu)</span>
              <div class="privacy-note" style="margin-top:14px;">🔒 Data keuangan dilindungi aman.</div>
            </div>
          </div>
        </div>
      </div>

      {{-- Frame 2: Daftar PKK --}}
      <div class="artboard-wrap">
        <div class="artboard-header">
          <a href="{{ route('register') }}" class="artboard-header-link">
            <span class="artboard-title">02 • Daftar &amp; Gabung Kelompok PKK</span>
            <span class="artboard-size">390 × 844 px</span>
          </a>
        </div>
        <div class="artboard-frame artboard-auth">
          <div class="mobile-statusbar" style="display:flex;" aria-hidden="true"><span>09:41</span><div class="mobile-notch"></div><span>5G 🔋</span></div>
          <div class="artboard-scroll" inert>
            <div style="padding:22px 16px;" class="stack-md">
              <div class="auth-header-back" style="margin-bottom:0;">
                <span class="icon-btn">←</span>
                <div>
                  <div class="page-title" style="font-size:19px;">Daftar Akun Baru</div>
                  <p style="font-size:12.5px; color:var(--text-secondary);">Gabung kelompok PKK untuk nabung bareng</p>
                </div>
              </div>
              <div class="card card-elevated stack-sm">
                <div class="field-group"><span class="field-label">Nama Panggilan</span><div class="text-input" style="background:var(--bg-main); color:var(--text-muted);">Contoh: Bu Aminah</div></div>
                <div class="field-group"><span class="field-label">Nomor WhatsApp</span><div class="text-input" style="background:var(--bg-main); color:var(--text-muted);">0812-xxxx-xxxx</div></div>
                <div class="field-group"><span class="field-label">Pilih Kelompok PKK / RT</span><div class="select-input">{{ $groups->first()->name ?? 'Kelompok PKK' }}</div></div>
                <div class="field-group"><span class="field-label">Buat PIN 4 Angka</span><div class="text-input" style="color:var(--text-muted);">••••</div></div>
              </div>
              <div class="agree-row" style="font-size:12.5px;">☑️ Saya setuju data dipakai untuk edukasi &amp; tantangan nabung bersama.</div>
              <span class="btn btn-primary btn-block">Mulai Atur Keuangan</span>
            </div>
          </div>
        </div>
      </div>

      {{-- Frame 3: Beranda --}}
      <div class="artboard-wrap">
        <div class="artboard-header">
          <a href="{{ route('home') }}" class="artboard-header-link">
            <span class="artboard-title">03 • Beranda / Home Dashboard</span>
            <span class="artboard-size">390 × 844 px</span>
          </a>
        </div>
        <div class="artboard-frame">
          <div class="mobile-statusbar" style="display:flex;" aria-hidden="true"><span>09:41</span><div class="mobile-notch"></div><span>5G 🔋</span></div>
          <div class="artboard-scroll" inert>
            <div style="padding:16px;" class="stack-md">
              <div class="home-header" style="margin-bottom:0;">
                <div class="greeting-wrap">
                  <div class="avatar-circle">{{ $initials }}</div>
                  <div>
                    <div class="greeting-title" style="font-size:16px;">Assalamu'alaikum, {{ $displayName }} 👋</div>
                    <div class="pkk-chip"><span>🌸</span><span>{{ $groupName }}</span></div>
                  </div>
                </div>
              </div>
              <div class="card {{ $health['tint_class'] }} hero-score-card">
                <div class="hero-top"><span class="hero-label">Kesehatan Bulan Ini</span><span class="pill {{ $health['pill_class'] }}">● {{ $health['label'] }}</span></div>
                <div class="gauge-container">
                  <svg class="gauge-svg" viewBox="0 0 220 125" aria-hidden="true">
                    <path d="M 22 110 A 88 88 0 0 1 198 110" fill="none" stroke="#E2ECE7" stroke-width="18" stroke-linecap="round" />
                    <path d="M 22 110 A 88 88 0 0 1 198 110" fill="none" stroke="{{ $health['color'] }}" stroke-width="18" stroke-linecap="round" stroke-dasharray="{{ $health['gauge_arc_length'] }}" stroke-dashoffset="{{ $health['gauge_dashoffset'] }}" />
                  </svg>
                  <div class="gauge-center">
                    <div class="gauge-score" style="color:{{ $health['color'] }};">{{ $health['score'] }}</div>
                    <div class="gauge-status-text" style="color:{{ $health['color'] }};">{{ $health['sub_label'] }}</div>
                  </div>
                </div>
                <div class="hero-advice-box"><p>{{ $health['advice'] }}</p></div>
              </div>
              <div class="shortcut-grid">
                <div class="shortcut-card"><div class="shortcut-icon green">🩺</div><span class="shortcut-label">Cek Uang</span></div>
                <div class="shortcut-card"><div class="shortcut-icon red">⚠️</div><span class="shortcut-label">Simulasi</span></div>
                <div class="shortcut-card"><div class="shortcut-icon amber">🏆</div><span class="shortcut-label">Nabung</span></div>
              </div>
              <div class="card stack-sm">
                <div class="weekly-card-top">
                  <div>
                    <div style="font-size:12px; color:var(--text-secondary);">Minggu {{ $savings['active_display_week'] }}</div>
                    <strong>{{ $savings['formatted']['saved_current_week'] }} / {{ $savings['formatted']['weekly_target'] }}</strong>
                  </div>
                  <span class="pill pill-amber">🔥 {{ $savings['streak_count'] }} Mgg</span>
                </div>
                <div class="progress-track"><div class="progress-fill" style="width:{{ $savings['weekly_pct'] }}%;"></div></div>
                <span class="btn btn-primary btn-block btn-xs">Catat Setoran</span>
              </div>
            </div>
          </div>
          <div class="bottom-nav">
            <div class="bnav-item active"><div class="bnav-icon-wrap">🏠</div><span>Beranda</span></div>
            <div class="bnav-item"><div class="bnav-icon-wrap">🩺</div><span>Cek Uang</span></div>
            <div class="bnav-item"><div class="bnav-icon-wrap">🛡️</div><span>Simulasi</span></div>
            <div class="bnav-item"><div class="bnav-icon-wrap">🏆</div><span>Nabung</span></div>
          </div>
        </div>
      </div>

      {{-- Frame 4: Cek Kesehatan Keuangan --}}
      <div class="artboard-wrap">
        <div class="artboard-header">
          <a href="{{ route('health.index') }}" class="artboard-header-link">
            <span class="artboard-title">04 • Cek Kesehatan Keuangan</span>
            <span class="artboard-size">390 × 844 px</span>
          </a>
        </div>
        <div class="artboard-frame">
          <div class="mobile-statusbar" style="display:flex;" aria-hidden="true"><span>09:41</span><div class="mobile-notch"></div><span>5G 🔋</span></div>
          <div class="artboard-scroll" inert>
            <div style="padding:16px;" class="stack-md">
              <div class="page-title-block" style="margin-bottom:0;">
                <span class="page-kicker">🩺 Cek Instan</span>
                <div class="page-title" style="font-size:18px;">Cek Kesehatan Keuangan</div>
              </div>
              <div class="card stack-sm">
                <div style="display:flex; justify-content:space-between; font-size:13px;"><span>Pemasukan</span><strong>{{ $health['formatted']['income'] }}</strong></div>
                <div style="display:flex; justify-content:space-between; font-size:13px;"><span>Kebutuhan Pokok</span><strong>{{ $health['formatted']['needs'] }}</strong></div>
                <div style="display:flex; justify-content:space-between; font-size:13px;"><span>Total Cicilan</span><strong style="color:var(--danger);">{{ $health['formatted']['debt'] }}</strong></div>
              </div>
              <div class="card stack-sm">
                <div style="display:flex; justify-content:space-between; align-items:center;"><strong>Porsi Uang</strong><span class="pill {{ $health['pill_class'] }}">● {{ $health['label'] }}</span></div>
                <div class="safe-ruler-box">
                  <div style="font-size:13px; font-weight:700;">Batas Aman 30% • Saat ini {{ $health['debt_pct'] }}%</div>
                  <div class="ruler-bar" style="margin-top:8px;"><div class="ruler-fill" style="width:{{ min(100, $health['debt_pct']) }}%; background:{{ $health['color'] }};"></div></div>
                </div>
              </div>
              <div class="card {{ $health['tint_class'] }}">
                <strong style="color:{{ $health['alert_title_color'] }};">{{ $health['alert_title'] }}</strong>
                <p style="font-size:12.5px; color:var(--text-secondary); margin-top:4px;">{{ $health['alert_desc'] }}</p>
              </div>
            </div>
          </div>
          <div class="bottom-nav">
            <div class="bnav-item"><div class="bnav-icon-wrap">🏠</div><span>Beranda</span></div>
            <div class="bnav-item active"><div class="bnav-icon-wrap">🩺</div><span>Cek Uang</span></div>
            <div class="bnav-item"><div class="bnav-icon-wrap">🛡️</div><span>Simulasi</span></div>
            <div class="bnav-item"><div class="bnav-icon-wrap">🏆</div><span>Nabung</span></div>
          </div>
        </div>
      </div>

      {{-- Frame 5: Simulasi Pinjol --}}
      <div class="artboard-wrap">
        <div class="artboard-header">
          <a href="{{ route('simulation.index') }}" class="artboard-header-link">
            <span class="artboard-title">05 • Simulasi Jebakan Pinjol</span>
            <span class="artboard-size">390 × 844 px</span>
          </a>
        </div>
        <div class="artboard-frame">
          <div class="mobile-statusbar" style="display:flex;" aria-hidden="true"><span>09:41</span><div class="mobile-notch"></div><span>5G 🔋</span></div>
          <div class="artboard-scroll" inert>
            <div style="padding:16px;" class="stack-md">
              <div class="page-title-block" style="margin-bottom:0;">
                <span class="page-kicker" style="background:var(--danger-soft); color:var(--danger);">⚡ Fitur Utama</span>
                <div class="page-title" style="font-size:18px;">Simulasi Jebakan Pinjol</div>
              </div>
              <div class="card stack-sm">
                <div style="display:flex; justify-content:space-between; font-size:13px;"><span>Pinjaman ({{ $simulation['months'] }} Bln)</span><strong>{{ $simulation['formatted']['amount'] }}</strong></div>
                <div style="display:flex; justify-content:space-between; font-size:13px;"><span>Uang Bersih</span><strong style="color:var(--primary);">{{ $simulation['formatted']['net_received'] }}</strong></div>
                <div style="display:flex; justify-content:space-between; font-size:13px;"><span>Total Bayar</span><strong style="color:var(--danger);">{{ $simulation['formatted']['total_repay'] }}</strong></div>
              </div>
              <div class="evaporated-box danger">
                <div>
                  <div style="font-size:12px;">Uang Menguap</div>
                  <div class="evaporated-amount" style="color:var(--danger); font-size:20px;">{{ $simulation['formatted']['evaporated'] }}</div>
                </div>
                <span class="pill pill-bahaya">+{{ $simulation['evaporated_pct'] }}%</span>
              </div>
              <div class="impact-box">
                <div class="impact-header"><span>🍚</span><span>SETARA DENGAN:</span></div>
                <p style="font-size:13px;"><strong>~{{ $simulation['rice_kg'] }} kg beras</strong> atau uang saku anak <strong>{{ $simulation['school_text'] }}</strong>!</p>
              </div>
              <div class="danger-edu-card" style="padding:12px;">
                <strong style="color:var(--danger); font-size:13px;">🚨 Ciri Pinjol Ilegal</strong>
                <p style="font-size:12px; margin-top:4px;">Bunga harian mencekik, akses kontak HP, tawarkan via WA pribadi.</p>
              </div>
            </div>
          </div>
          <div class="bottom-nav">
            <div class="bnav-item"><div class="bnav-icon-wrap">🏠</div><span>Beranda</span></div>
            <div class="bnav-item"><div class="bnav-icon-wrap">🩺</div><span>Cek Uang</span></div>
            <div class="bnav-item active"><div class="bnav-icon-wrap">🛡️</div><span>Simulasi</span></div>
            <div class="bnav-item"><div class="bnav-icon-wrap">🏆</div><span>Nabung</span></div>
          </div>
        </div>
      </div>

      {{-- Frame 6: Tantangan Nabung PKK --}}
      <div class="artboard-wrap">
        <div class="artboard-header">
          <a href="{{ route('savings.index') }}" class="artboard-header-link">
            <span class="artboard-title">06 • Tantangan Nabung PKK</span>
            <span class="artboard-size">390 × 844 px</span>
          </a>
        </div>
        <div class="artboard-frame">
          <div class="mobile-statusbar" style="display:flex;" aria-hidden="true"><span>09:41</span><div class="mobile-notch"></div><span>5G 🔋</span></div>
          <div class="artboard-scroll" inert>
            <div style="padding:16px;" class="stack-md">
              <div class="community-hero" style="padding:14px;">
                <div style="font-size:12px; font-weight:700;">🌸 {{ $savings['community']['name'] }}</div>
                <div style="font-size:22px; font-weight:800; margin:4px 0;">{{ $savings['formatted']['community_total'] }}</div>
                <div style="font-size:12px; margin-bottom:8px;">{{ $savings['community']['pct'] }}% tercapai • {{ $savings['community']['active_members'] }} Ibu Aktif</div>
                <div class="progress-track"><div class="progress-fill" style="width:{{ $savings['community']['pct'] }}%;"></div></div>
              </div>
              <div class="card">
                <strong style="font-size:13.5px; display:block; margin-bottom:8px;">Kalender 12 Minggu</strong>
                <div class="week-grid">
                  @foreach ($savings['weeks_calendar'] as $w)
                    <div class="week-tile {{ $w['tile_class'] }}" style="padding:6px 2px;">
                      <span class="week-num" style="font-size:10px;">M{{ $w['week_number'] }}</span>
                      <span class="week-icon" style="font-size:13px;">{{ $w['is_completed'] ? '✓' : ($w['is_current'] ? '★' : $w['week_number']) }}</span>
                    </div>
                  @endforeach
                </div>
              </div>
              <span class="btn btn-whatsapp btn-block btn-xs">Bagikan ke WhatsApp PKK</span>
            </div>
          </div>
          <div class="bottom-nav">
            <div class="bnav-item"><div class="bnav-icon-wrap">🏠</div><span>Beranda</span></div>
            <div class="bnav-item"><div class="bnav-icon-wrap">🩺</div><span>Cek Uang</span></div>
            <div class="bnav-item"><div class="bnav-icon-wrap">🛡️</div><span>Simulasi</span></div>
            <div class="bnav-item active"><div class="bnav-icon-wrap">🏆</div><span>Nabung</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>
</body>
</html>

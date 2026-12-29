@extends('layouts.app')

@section('title', 'Design System Mini')

@section('content')
<div class="page-title-block">
  <span class="page-kicker">🎨 Frame 0 • UI Kit &amp; Pedoman Visual</span>
  <h1 class="page-title">Design System Mini — DompetSehat PKK</h1>
  <p class="page-desc">Warm &amp; Approachable Fintech untuk layar HP kecil: kontras tinggi, tombol ramah jari minimal 48px, dan bahasa hangat.</p>
</div>

<div class="ds-grid">
  <article class="card card-elevated">
    <div class="section-header">
      <h2 class="section-title">1. Palet Warna (High Contrast)</h2>
      <span class="pill pill-neutral">8 Token</span>
    </div>
    <div class="swatch-grid">
      <div class="swatch-item">
        <div class="swatch-color" style="background:#F8FAF9;"></div>
        <div><div class="swatch-name">Background Utama</div><div class="swatch-hex">#F8FAF9</div></div>
      </div>
      <div class="swatch-item">
        <div class="swatch-color" style="background:#FFFFFF;"></div>
        <div><div class="swatch-name">Card / Surface</div><div class="swatch-hex">#FFFFFF</div></div>
      </div>
      <div class="swatch-item">
        <div class="swatch-color" style="background:#1B7F5C;"></div>
        <div><div class="swatch-name">Primer (Aman/Simpan)</div><div class="swatch-hex">#1B7F5C</div></div>
      </div>
      <div class="swatch-item">
        <div class="swatch-color" style="background:#E89B2D;"></div>
        <div><div class="swatch-name">Sekunder (Gamifikasi)</div><div class="swatch-hex">#E89B2D</div></div>
      </div>
      <div class="swatch-item">
        <div class="swatch-color" style="background:#D97706;"></div>
        <div><div class="swatch-name">Peringatan (Waspada)</div><div class="swatch-hex">#D97706</div></div>
      </div>
      <div class="swatch-item">
        <div class="swatch-color" style="background:#C93B3B;"></div>
        <div><div class="swatch-name">Bahaya (Pinjol/Defisit)</div><div class="swatch-hex">#C93B3B</div></div>
      </div>
      <div class="swatch-item">
        <div class="swatch-color" style="background:#1E2926;"></div>
        <div><div class="swatch-name">Teks Utama</div><div class="swatch-hex">#1E2926</div></div>
      </div>
      <div class="swatch-item">
        <div class="swatch-color" style="background:#5B6B66;"></div>
        <div><div class="swatch-name">Teks Sekunder</div><div class="swatch-hex">#5B6B66</div></div>
      </div>
    </div>
  </article>

  <article class="card card-elevated">
    <div class="section-header">
      <h2 class="section-title">2. Tipografi (Plus Jakarta Sans)</h2>
      <span class="pill pill-sehat">Min Body 15px</span>
    </div>
    <div class="type-row">
      <span style="font-size:26px; font-weight:800; letter-spacing:-0.02em;">Rp4.500.000</span>
      <span class="type-meta">Angka Besar • Bold 26–32px</span>
    </div>
    <div class="type-row">
      <span style="font-size:20px; font-weight:800;">Judul Halaman Utama</span>
      <span class="type-meta">Heading 1 • Bold 20–22px</span>
    </div>
    <div class="type-row">
      <span style="font-size:17px; font-weight:700;">Judul Kartu &amp; Bagian</span>
      <span class="type-meta">Heading 2 • Bold 17px</span>
    </div>
    <div class="type-row">
      <span style="font-size:14.5px; font-weight:600;">Label Input &amp; Tombol</span>
      <span class="type-meta">Label • Medium 14–15px</span>
    </div>
    <div class="type-row">
      <span style="font-size:15px; font-weight:400; color:var(--text-secondary);">Teks isi ramah &amp; mudah dibaca ibu-ibu di layar HP.</span>
      <span class="type-meta">Body • Regular 15px</span>
    </div>
  </article>

  <article class="card card-elevated stack-sm">
    <div class="section-header" style="margin-bottom:4px;">
      <h2 class="section-title">3. Tombol (Min. Tinggi 48px)</h2>
      <span class="pill pill-neutral">Radius 12px</span>
    </div>
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
      <button type="button" class="btn btn-primary">Simpan / Aman</button>
      <button type="button" class="btn btn-secondary">Aksen Semangat</button>
      <button type="button" class="btn btn-danger">Peringatan OJK</button>
      <button type="button" class="btn btn-outline">Tombol Sekunder</button>
    </div>
    <button type="button" class="btn btn-whatsapp btn-block">📲 Bagikan ke WhatsApp PKK</button>
  </article>

  <article class="card card-elevated stack-md">
    <div class="section-header" style="margin-bottom:0;">
      <h2 class="section-title">4. Input, Slider, Lencana &amp; Bottom Nav</h2>
      <span class="pill pill-neutral">Radius Card 16px</span>
    </div>

    <div class="field-group">
      <label class="field-label" for="ds-input-demo">Input Field (Tinggi 48px • Radius 12px)</label>
      <input type="text" id="ds-input-demo" class="text-input" placeholder="0812-xxxx-xxxx" style="background:var(--bg-main);" />
    </div>

    <div class="slider-group">
      <div class="slider-header">
        <span class="slider-label">Slider Interaktif (Thumb 28px)</span>
        <span class="slider-value" id="ds-slider-val">Rp2.500.000</span>
      </div>
      <input type="range" id="ds-demo-slider" class="range-input" min="500000" max="5000000" step="250000" value="2500000" />
    </div>

    <div style="display:flex; flex-wrap:wrap; gap:8px;">
      <span class="pill pill-sehat">● Sehat (Hijau)</span>
      <span class="pill pill-waspada">● Waspada (Kuning)</span>
      <span class="pill pill-bahaya">● Bahaya (Merah)</span>
      <span class="pill pill-amber">🔥 4 Minggu Streak</span>
      <span class="pill pill-amber">👑 Ratu Celengan</span>
    </div>

    <div>
      <div style="font-size:12.5px; font-weight:700; color:var(--text-secondary); margin-bottom:6px;">Komponen Navigasi Bawah (4 Menu Utama):</div>
      <div class="ds-nav-preview" aria-label="Contoh komponen navigasi bawah">
        <div class="bnav-item active"><div class="bnav-icon-wrap">🏠</div><span>Beranda</span></div>
        <div class="bnav-item"><div class="bnav-icon-wrap">🩺</div><span>Cek Uang</span></div>
        <div class="bnav-item"><div class="bnav-icon-wrap">🛡️</div><span>Simulasi</span></div>
        <div class="bnav-item"><div class="bnav-icon-wrap">🏆</div><span>Nabung</span></div>
      </div>
    </div>
  </article>
</div>
@endsection

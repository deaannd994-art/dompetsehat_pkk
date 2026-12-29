@extends('layouts.app')

@section('title', 'Simulasi Jebakan Pinjol')
@section('page_title', 'Simulasi Pinjol')
@section('page_subtitle', 'Bandingkan bunga koperasi, legal & ilegal')

@section('content')
<div class="page-title-block">
  <span class="page-kicker" style="background:var(--danger-soft); color:var(--danger);">⚡ Fitur Utama • Buka Mata Sebelum Pinjam</span>
  <h1 class="page-title">Simulasi Cicilan vs. Jebakan Pinjol</h1>
  <p class="page-desc">Lihat langsung berapa uang yang diterima di tangan dibanding total uang yang harus dikembalikan.</p>
</div>

<div class="desktop-grid-2">
  <form id="sim-form" action="{{ route('simulation.store') }}" method="POST" class="card card-elevated stack-md">
    @csrf
    <input type="hidden" id="sim-type-hidden" name="loan_type" value="{{ $simulation['type'] }}" />

    <div class="slider-group">
      <div class="slider-header">
        <div>
          <label class="slider-label" for="sim-amount">Jumlah Pinjaman yang Diajukan</label>
          <span class="slider-sub">Geser sesuai nominal rencana pinjam</span>
        </div>
        <span class="slider-value" id="sim-amount-val">{{ $simulation['formatted']['amount'] }}</span>
      </div>
      <input type="range" id="sim-amount" name="amount" class="range-input" min="1000000" max="10000000" step="500000" value="{{ $simulation['amount'] }}" />
      <div class="slider-scale"><span>Rp1 jt</span><span>Rp5 jt</span><span>Rp10 jt</span></div>
    </div>

    <div class="slider-group">
      <div class="slider-header">
        <div>
          <label class="slider-label" for="sim-months">Lama Pinjam</label>
          <span class="slider-sub">Berapa bulan rencana melunasi</span>
        </div>
        <span class="slider-value" id="sim-months-val">{{ $simulation['months'] }} Bulan</span>
      </div>
      <input type="range" id="sim-months" name="months" class="range-input slider-amber" min="1" max="12" step="1" value="{{ $simulation['months'] }}" />
      <div class="slider-scale"><span>1 bln</span><span>6 bln</span><span>12 bln</span></div>
    </div>

    <div>
      <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:8px;">
        <span class="slider-label">Pilih Jenis Pinjaman untuk Dibandingkan:</span>
        <span id="sim-save-status" style="font-size:12px; font-weight:600; color:var(--primary);"></span>
      </div>
      <div class="loan-type-grid" role="radiogroup" aria-label="Jenis pinjaman">
        <button type="button" class="loan-type-card type-koperasi {{ $simulation['type'] === 'koperasi' ? 'active' : '' }}" data-loantype="koperasi" aria-checked="{{ $simulation['type'] === 'koperasi' ? 'true' : 'false' }}">
          <span class="loan-type-badge" style="background:var(--primary-soft); color:var(--primary);">Aman</span>
          <span class="loan-type-title">{{ $loanRates['koperasi']['label'] }}</span>
          <span class="loan-type-rate">{{ $loanRates['koperasi']['rate_label'] }}</span>
        </button>

        <button type="button" class="loan-type-card type-legal {{ $simulation['type'] === 'legal' ? 'active' : '' }}" data-loantype="legal" aria-checked="{{ $simulation['type'] === 'legal' ? 'true' : 'false' }}">
          <span class="loan-type-badge" style="background:var(--warning-soft); color:#B45309;">Hati-hati</span>
          <span class="loan-type-title">{{ $loanRates['legal']['label'] }}</span>
          <span class="loan-type-rate">{{ $loanRates['legal']['rate_label'] }}</span>
        </button>

        <button type="button" class="loan-type-card type-ilegal {{ $simulation['type'] === 'ilegal' ? 'active' : '' }}" data-loantype="ilegal" aria-checked="{{ $simulation['type'] === 'ilegal' ? 'true' : 'false' }}">
          <span class="loan-type-badge" style="background:var(--danger-soft); color:var(--danger);">Bahaya!</span>
          <span class="loan-type-title">{{ $loanRates['ilegal']['label'] }}</span>
          <span class="loan-type-rate">{{ $loanRates['ilegal']['rate_label'] }}</span>
        </button>
      </div>
    </div>

    <div style="background:var(--bg-main); border:1px solid var(--border-subtle); border-radius:12px; padding:12px 14px;" class="stack-sm">
      <div style="display:flex; justify-content:space-between; font-size:14px;">
        <span style="color:var(--text-secondary);">Potongan Admin di Awal</span>
        <strong id="sim-admin-cut" style="color:var(--warning);">{{ $simulation['formatted']['admin_cut'] }}</strong>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:14px;">
        <span style="color:var(--text-secondary);">Uang Bersih Masuk Rekening</span>
        <strong id="sim-net-received" style="color:var(--primary);">{{ $simulation['formatted']['net_received'] }}</strong>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:14px; border-top:1px dashed var(--border-strong); padding-top:8px;">
        <span style="color:var(--text-secondary);">Perkiraan Cicilan per Bulan</span>
        <strong id="sim-monthly-pay" style="color:var(--text-main);">{{ $simulation['formatted']['monthly_pay'] }}</strong>
      </div>
    </div>

    <noscript>
      <button type="submit" class="btn btn-primary btn-block">Hitung Simulasi</button>
    </noscript>
  </form>

  <div class="stack-md">
    <article class="card card-elevated stack-md">
      <div class="section-header" style="margin-bottom:0;">
        <h2 class="section-title">Uang Diterima vs. Harus Dibayar</h2>
        <span class="pill {{ $simulation['badge_class'] }}" id="sim-mode-badge">{{ $simulation['badge_text'] }}</span>
      </div>

      <div class="compare-stage">
        <div class="compare-col">
          <div class="compare-amount" id="bar-received-txt" style="color:var(--primary);">{{ $simulation['formatted']['net_received'] }}</div>
          <div class="compare-bar-track">
            <div class="compare-bar-stack" id="bar-received" style="height: {{ $simulation['bar_left_height_pct'] }}%;">
              <div class="bar-seg bar-seg-received" style="height:100%;">Diterima</div>
            </div>
          </div>
          <div class="compare-caption">Uang Bersih<br/>di Tangan Ibu</div>
        </div>

        <div class="compare-col">
          <div class="compare-amount" id="bar-total-txt" style="color:{{ $simulation['box_tone'] === 'danger' ? 'var(--danger)' : ($simulation['box_tone'] === 'warn' ? '#B45309' : 'var(--primary)') }};">{{ $simulation['formatted']['total_repay'] }}</div>
          <div class="compare-bar-track">
            <div class="compare-bar-stack" id="bar-total" style="height: 100%;">
              <div class="bar-seg bar-seg-interest" id="seg-interest" style="height:{{ $simulation['bar_segments']['interest_pct'] }}%;">{{ $simulation['bar_segments']['interest_pct'] >= 12 ? 'Bunga' : '' }}</div>
              <div class="bar-seg bar-seg-admin" id="seg-admin" style="height:{{ $simulation['bar_segments']['admin_pct'] }}%;">{{ $simulation['bar_segments']['admin_pct'] >= 10 ? 'Admin' : '' }}</div>
              <div class="bar-seg bar-seg-principal" id="seg-principal" style="height:{{ $simulation['bar_segments']['principal_pct'] }}%;">{{ $simulation['bar_segments']['principal_pct'] >= 14 ? 'Pokok' : '' }}</div>
            </div>
          </div>
          <div class="compare-caption">Total Uang yang<br/>Harus Dikembalikan</div>
        </div>
      </div>

      <div style="display:flex; flex-wrap:wrap; gap:12px; justify-content:center; font-size:12px; font-weight:600; color:var(--text-secondary);">
        <span style="display:inline-flex; align-items:center; gap:5px;"><span class="legend-dot" style="background:#3D8B6F;"></span>Uang Pokok</span>
        <span style="display:inline-flex; align-items:center; gap:5px;"><span class="legend-dot" style="background:#E89B2D;"></span>Potongan Admin</span>
        <span style="display:inline-flex; align-items:center; gap:5px;"><span class="legend-dot" style="background:#C93B3B;"></span>Bunga &amp; Biaya</span>
      </div>

      <div class="evaporated-box {{ $simulation['box_tone'] }}" id="sim-evaporated-box">
        <div>
          <div style="font-size:13px; font-weight:700; color:var(--text-secondary);">Total Uang yang Menguap untuk Bunga &amp; Potongan</div>
          <div class="evaporated-amount" id="sim-evaporated-val" style="color:{{ $simulation['box_tone'] === 'danger' ? 'var(--danger)' : ($simulation['box_tone'] === 'warn' ? '#B45309' : 'var(--primary)') }};">{{ $simulation['formatted']['evaporated'] }}</div>
        </div>
        <div id="sim-evaporated-pct" class="pill {{ $simulation['badge_class'] }}" style="font-size:14px;">+{{ $simulation['evaporated_pct'] }}%</div>
      </div>

      <div class="impact-box">
        <div class="impact-header">
          <span>🍚</span>
          <span>KALAU DIBELIKAN KEBUTUHAN RUMAH TANGGA:</span>
        </div>
        <p class="impact-headline" id="sim-impact-sentence">
          Bunga &amp; potongan <strong>{{ $simulation['formatted']['evaporated'] }}</strong> ini setara dengan <strong>~{{ $simulation['rice_kg'] }} kg beras</strong> atau uang saku anak sekolah selama <strong>{{ $simulation['school_text'] }}</strong>!
        </p>
        <div class="impact-pills">
          <div class="impact-mini">
            <span class="impact-emoji" aria-hidden="true">🍚</span>
            <div>
              <strong id="impact-rice">~{{ $simulation['rice_kg'] }} kg</strong>
              <span>Beras keluarga</span>
            </div>
          </div>
          <div class="impact-mini">
            <span class="impact-emoji" aria-hidden="true">🎒</span>
            <div>
              <strong id="impact-school">{{ $simulation['school_text'] }}</strong>
              <span>Uang saku anak</span>
            </div>
          </div>
        </div>
      </div>
    </article>

    <article class="danger-edu-card" id="illegal-warning-card" style="{{ $simulation['type'] === 'ilegal' ? 'display:block;' : 'display:none;' }}">
      <div class="danger-edu-title">
        <span style="font-size:22px;">🚨</span>
        <span>Waspada! Ciri-Ciri Pinjol Ilegal yang Harus Dihindari</span>
      </div>
      <ul class="danger-checklist">
        <li><span class="danger-bullet">1</span><span>Menawarkan pinjaman lewat <strong>SMS atau WhatsApp pribadi</strong> tanpa kita minta.</span></li>
        <li><span class="danger-bullet">2</span><span><strong>Potongan di awal sangat besar</strong> (pinjam Rp3 jt, masuk cuma Rp2,4 jt) dan bunga harian mencekik.</span></li>
        <li><span class="danger-bullet">3</span><span>Meminta akses <strong>Kontak HP, Galeri Foto, dan Lokasi</strong> untuk meneror keluarga saat telat bayar.</span></li>
        <li><span class="danger-bullet">4</span><span><strong>Tidak terdaftar di OJK</strong> dan alamat kantornya tidak jelas.</span></li>
      </ul>
      <button type="button" class="btn btn-danger btn-block" data-open-modal="modal-ojk">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
        <span>Cek Legalitas di OJK / {{ $shell['ojk']['phone'] }}</span>
      </button>
    </article>

    <article class="{{ $simulation['safe_notice']['card_class'] ?? 'card card-tint-primary' }}" id="safe-loan-card" style="{{ $simulation['type'] === 'ilegal' ? 'display:none;' : 'display:block;' }}">
      <div style="display:flex; align-items:flex-start; gap:12px;">
        <span style="font-size:24px;" id="safe-loan-emoji">{{ $simulation['safe_notice']['emoji'] ?? '🤝' }}</span>
        <div>
          <h3 id="safe-loan-title" style="font-size:15px; font-weight:800; color:{{ $simulation['safe_notice']['title_color'] ?? 'var(--primary)' }}; margin-bottom:4px;">{{ $simulation['safe_notice']['title'] ?? 'Pilihan Lebih Ringan & Transparan' }}</h3>
          <p id="safe-loan-desc" style="font-size:14px; color:var(--text-secondary);">{{ $simulation['safe_notice']['desc'] ?? '' }}</p>
        </div>
      </div>
    </article>
  </div>
</div>
@endsection

@push('modals')
<x-modal id="modal-ojk" :title="'🛡️ Cek Legalitas Pinjol di OJK '.$shell['ojk']['phone']">
  <p style="font-size:14px; color:var(--text-secondary); margin-bottom:12px;">Sebelum klik "Setuju" di aplikasi pinjaman mana pun, cek dulu apakah resmi diawasi OJK (Otoritas Jasa Keuangan):</p>

  <div class="card card-tint-primary stack-sm" style="margin-bottom:14px;">
    <div style="display:flex; justify-content:space-between; font-size:14px;">
      <span>📞 Telepon Resmi OJK</span>
      <strong style="color:var(--primary);">{{ $shell['ojk']['phone'] }}</strong>
    </div>
    <div style="display:flex; justify-content:space-between; font-size:14px;">
      <span>💬 WhatsApp Cek Legalitas</span>
      <strong style="color:var(--primary);">{{ $shell['ojk']['whatsapp'] }}</strong>
    </div>
    <div style="display:flex; justify-content:space-between; font-size:14px;">
      <span>✉️ Email Pengaduan</span>
      <strong style="color:var(--primary);">{{ $shell['ojk']['email'] }}</strong>
    </div>
  </div>

  <label for="ojk-check-input" style="display:block; font-size:13.5px; font-weight:700; margin-bottom:6px;">Simulasi Referensi Edukasi: Ketik Nama Aplikasi / Tawaran</label>
  <div style="display:flex; gap:8px; margin-bottom:10px;">
    <input type="text" id="ojk-check-input" class="text-input" placeholder="Misal: Koperasi PKK atau Dana Kilat WA" />
    <button type="button" class="btn btn-primary" id="btn-run-ojk-check" data-endpoint="{{ route('ojk.check') }}" style="flex-shrink:0;">Cek</button>
  </div>
  <div id="ojk-check-result" class="ojk-result-box">
    Disclaimer: Data ini hanya contoh edukasi. Untuk kepastian resmi, kirim nama aplikasi pinjaman ke WA resmi OJK <strong>{{ $shell['ojk']['whatsapp'] }}</strong>.
  </div>
  <button type="button" class="btn btn-outline btn-block" data-close-modal>Tutup Panduan</button>
</x-modal>
@endpush

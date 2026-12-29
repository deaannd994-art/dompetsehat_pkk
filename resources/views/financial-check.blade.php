@extends('layouts.app')

@section('title', 'Cek Kesehatan Keuangan')
@section('page_title', 'Cek Keuangan')
@section('page_subtitle', 'Pantau batas aman cicilan keluarga')

@section('content')
<div class="page-title-block">
  <span class="page-kicker">🩺 Cek Instan 1 Menit</span>
  <h1 class="page-title">Cek Kesehatan Keuangan Keluarga</h1>
  <p class="page-desc">Geser pengatur di bawah sesuai kondisi bulan ini. Hasil langsung muncul tanpa ribet hitung manual.</p>
</div>

<div class="desktop-grid-2">
  <form id="health-form" action="{{ route('health.store') }}" method="POST" class="card card-elevated stack-md">
    @csrf
    <div>
      <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:8px;">
        <span style="font-size:13px; font-weight:700; color:var(--text-secondary);">Coba contoh kondisi cepat:</span>
        <span id="health-save-status" style="font-size:12px; font-weight:600; color:var(--primary);"></span>
      </div>
      <div class="preset-row">
        <button type="button" class="preset-chip {{ $health['income'] === 4500000 && $health['needs'] === 2700000 && $health['debt'] === 900000 ? 'active' : '' }}" data-health-preset="sehat">✅ Aman (20%)</button>
        <button type="button" class="preset-chip {{ $health['income'] === 4000000 && $health['needs'] === 2300000 && $health['debt'] === 1400000 ? 'active' : '' }}" data-health-preset="waspada">⚠️ Waspada (35%)</button>
        <button type="button" class="preset-chip {{ $health['income'] === 4000000 && $health['needs'] === 2400000 && $health['debt'] === 2000000 ? 'active' : '' }}" data-health-preset="bahaya">🚨 Berat (50%)</button>
      </div>
    </div>

    <div class="slider-group">
      <div class="slider-header">
        <div>
          <label class="slider-label" for="input-income">1. Pemasukan Bulanan Keluarga</label>
          <span class="slider-sub">Gaji suami/istri, hasil warung, atau usaha lain</span>
        </div>
        <span class="slider-value" id="val-income">{{ $health['formatted']['income'] }}</span>
      </div>
      <input type="range" id="input-income" name="income" class="range-input" min="1500000" max="15000000" step="250000" value="{{ $health['income'] }}" />
      <div class="slider-scale"><span>Rp1,5 jt</span><span>Rp8 jt</span><span>Rp15 jt</span></div>
    </div>

    <div class="slider-group">
      <div class="slider-header">
        <div>
          <label class="slider-label" for="input-needs">2. Pengeluaran Wajib Rutin</label>
          <span class="slider-sub">Belanja makan, listrik, air, sekolah anak, arisan</span>
        </div>
        <span class="slider-value" id="val-needs" style="color:var(--text-main);">{{ $health['formatted']['needs'] }}</span>
      </div>
      <input type="range" id="input-needs" name="needs" class="range-input slider-amber" min="500000" max="12000000" step="100000" value="{{ $health['needs'] }}" />
      <div class="slider-scale"><span>Rp500 rb</span><span>Rp6 jt</span><span>Rp12 jt</span></div>
    </div>

    <div class="slider-group">
      <div class="slider-header">
        <div>
          <label class="slider-label" for="input-debt">3. Total Cicilan Aktif Bulan Ini</label>
          <span class="slider-sub">Cicilan motor, koperasi, paylater, atau pinjaman lain</span>
        </div>
        <span class="slider-value danger" id="val-debt">{{ $health['formatted']['debt'] }}</span>
      </div>
      <input type="range" id="input-debt" name="debt" class="range-input slider-danger" min="0" max="8000000" step="100000" value="{{ $health['debt'] }}" />
      <div class="slider-scale"><span>Rp0 (Lunas)</span><span>Rp4 jt</span><span>Rp8 jt</span></div>
    </div>

    <noscript>
      <button type="submit" class="btn btn-primary btn-block">Hitung &amp; Simpan</button>
    </noscript>
  </form>

  <div class="stack-md">
    <article class="card card-elevated stack-md">
      <div class="section-header" style="margin-bottom:0;">
        <h2 class="section-title">Hasil Porsi Uang Bulan Ini</h2>
        <span class="pill {{ $health['pill_class'] }}" id="health-result-pill">● {{ $health['label'] }}</span>
      </div>

      <div class="donut-layout">
        <div class="donut-wrap">
          <svg viewBox="0 0 160 160" width="158" height="158" aria-label="Diagram lingkaran porsi keuangan">
            <circle cx="80" cy="80" r="60" fill="none" stroke="#E8F0EC" stroke-width="20" />
            <circle id="donut-needs" cx="80" cy="80" r="60" fill="none" stroke="#E89B2D" stroke-width="20" stroke-dasharray="{{ $health['donut']['needs_len'] }} {{ $health['donut']['circumference'] }}" stroke-dashoffset="0" transform="rotate(-90 80 80)" style="transition: all 0.35s ease;" />
            <circle id="donut-debt" cx="80" cy="80" r="60" fill="none" stroke="#C93B3B" stroke-width="20" stroke-dasharray="{{ $health['donut']['debt_len'] }} {{ $health['donut']['circumference'] }}" stroke-dashoffset="{{ $health['donut']['debt_offset'] }}" transform="rotate(-90 80 80)" style="transition: all 0.35s ease;" />
            <circle id="donut-remain" cx="80" cy="80" r="60" fill="none" stroke="#1B7F5C" stroke-width="20" stroke-dasharray="{{ $health['donut']['remain_len'] }} {{ $health['donut']['circumference'] }}" stroke-dashoffset="{{ $health['donut']['remain_offset'] }}" transform="rotate(-90 80 80)" style="transition: all 0.35s ease;" />
          </svg>
          <div class="donut-center">
            <span class="donut-center-label" id="donut-center-label">{{ $health['remain'] < 0 ? 'Defisit' : 'Sisa Uang' }}</span>
            <span class="donut-center-val" id="donut-center-val" style="color:{{ $health['remain'] < 0 ? 'var(--danger)' : 'var(--primary)' }};">{{ $health['formatted']['remain_short'] }}</span>
          </div>
        </div>

        <div class="legend-list">
          <div class="legend-item">
            <div class="legend-left"><span class="legend-dot" style="background:#E89B2D;"></span>Kebutuhan Pokok</div>
            <div class="legend-right">
              <span class="legend-amount" id="leg-needs-amt">{{ $health['formatted']['needs'] }}</span>
              <span class="legend-pct" id="leg-needs-pct">{{ $health['needs_pct'] }}%</span>
            </div>
          </div>
          <div class="legend-item">
            <div class="legend-left"><span class="legend-dot" style="background:#C93B3B;"></span>Cicilan Aktif</div>
            <div class="legend-right">
              <span class="legend-amount" id="leg-debt-amt">{{ $health['formatted']['debt'] }}</span>
              <span class="legend-pct" id="leg-debt-pct">{{ $health['debt_pct'] }}%</span>
            </div>
          </div>
          <div class="legend-item">
            <div class="legend-left">
              <span class="legend-dot" id="leg-remain-dot" style="background:{{ $health['remain'] < 0 ? '#C93B3B' : '#1B7F5C' }};"></span>
              <span id="leg-remain-title">{{ $health['remain'] < 0 ? 'Kekurangan (Defisit)' : 'Sisa / Bisa Ditabung' }}</span>
            </div>
            <div class="legend-right">
              <span class="legend-amount" id="leg-remain-amt" style="color:{{ $health['remain'] < 0 ? 'var(--danger)' : 'var(--primary)' }};">{{ $health['formatted']['remain'] }}</span>
              <span class="legend-pct" id="leg-remain-pct">{{ $health['remain'] < 0 ? 'Minus' : $health['remain_pct'].'%' }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="safe-ruler-box">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
          <strong style="font-size:14px;">Batas Aman Cicilan (Maks. {{ $health['safe_ratio'] }}%)</strong>
          <strong id="debt-ratio-badge" style="font-size:15px; color:{{ $health['debt_pct'] > $health['danger_ratio'] ? 'var(--danger)' : ($health['debt_pct'] > $health['safe_ratio'] ? 'var(--warning)' : 'var(--primary)') }};">{{ $health['debt_pct'] }}% dari pemasukan</strong>
        </div>
        <div class="ruler-bar-wrap" style="margin-top:26px;">
          <span class="ruler-marker-tag">Batas Aman {{ $health['safe_ratio'] }}%</span>
          <div class="ruler-bar">
            <div class="ruler-fill" id="debt-ruler-fill" style="width:{{ min(100, $health['debt_pct']) }}%; background:{{ $health['debt_pct'] > $health['danger_ratio'] ? '#C93B3B' : ($health['debt_pct'] > $health['safe_ratio'] ? '#D97706' : '#1B7F5C') }};"></div>
          </div>
          <div class="ruler-marker-30" aria-hidden="true"></div>
        </div>
        <div style="display:flex; justify-content:space-between; font-size:12px; color:var(--text-muted);">
          <span>0% (Tanpa Utang)</span>
          <span>50%</span>
          <span>100%</span>
        </div>
      </div>
    </article>

    <article class="card {{ $health['tint_class'] }}" id="health-alert-card">
      <div style="display:flex; align-items:flex-start; gap:12px;">
        <div id="health-alert-emoji" style="font-size:26px; line-height:1;">{{ $health['emoji'] }}</div>
        <div style="flex:1;">
          <h3 id="health-alert-title" style="font-size:15.5px; font-weight:800; color:{{ $health['alert_title_color'] }}; margin-bottom:4px;">{{ $health['alert_title'] }}</h3>
          <p id="health-alert-desc" style="font-size:14px; color:var(--text-secondary);">{{ $health['alert_desc'] }}</p>
          <button type="button" class="{{ $health['reduce_btn_class'] }}" id="btn-reduce-burden" data-open-modal="modal-reduce" style="margin-top:14px; {{ $health['show_reduce_btn'] ? 'display:inline-flex;' : 'display:none;' }}">
            <span>Lihat Cara Kurangi Beban</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </button>
        </div>
      </div>
    </article>
  </div>
</div>
@endsection

@push('modals')
<x-modal id="modal-reduce" title="🌿 4 Langkah Ringankan Beban Cicilan">
  <p style="font-size:14px; color:var(--text-secondary); margin-bottom:14px;">Tenang ya, Bu. Kita atur pelan-pelan tanpa harus gali lubang tutup lubang:</p>
  <div class="stack-sm" style="margin-bottom:16px;">
    <div class="card" style="padding:12px 14px; background:var(--bg-main);">
      <strong style="font-size:14.5px; color:var(--primary);">1. Stop Tambah Pinjaman Baru</strong>
      <p style="font-size:13.5px; color:var(--text-secondary); margin-top:2px;">Jangan tutup cicilan lama dengan pinjol baru, karena bunga harian justru bikin utang membengkak dua kali lipat.</p>
    </div>
    <div class="card" style="padding:12px 14px; background:var(--bg-main);">
      <strong style="font-size:14.5px; color:var(--primary);">2. Urutkan dari Bunga Paling Tinggi</strong>
      <p style="font-size:13.5px; color:var(--text-secondary); margin-top:2px;">Catat semua cicilan di kertas, dahulukan pelunasan yang bunganya paling besar atau dendanya harian.</p>
    </div>
    <div class="card" style="padding:12px 14px; background:var(--bg-main);">
      <strong style="font-size:14.5px; color:var(--primary);">3. Minta Keringanan Resmi (Restrukturisasi)</strong>
      <p style="font-size:13.5px; color:var(--text-secondary); margin-top:2px;">Untuk koperasi, bank, atau pinjol legal OJK, Ibu berhak mengajukan perpanjangan waktu agar cicilan bulanan lebih ringan.</p>
    </div>
    <div class="card" style="padding:12px 14px; background:var(--bg-main);">
      <strong style="font-size:14.5px; color:var(--primary);">4. Diskusi Terbuka dengan Keluarga &amp; PKK</strong>
      <p style="font-size:13.5px; color:var(--text-secondary); margin-top:2px;">Bicarakan baik-baik dengan pasangan untuk rem belanja non-pokok 1–2 bulan, dan manfaatkan pelatihan usaha kecil PKK.</p>
    </div>
  </div>
  <button type="button" class="btn btn-primary btn-block" data-close-modal>Siap, Saya Paham!</button>
</x-modal>
@endpush

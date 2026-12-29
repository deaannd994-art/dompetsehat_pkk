@extends('layouts.app')

@section('title', 'Beranda')
@section('page_title', 'Beranda')
@section('page_subtitle', "Assalamu'alaikum, ".$shell['greeting_name'].' 👋')

@section('content')
<div class="home-dashboard">
  <div class="home-hero-grid">
    {{-- Hero Card: Skor Kesehatan Keuangan --}}
    <article class="card card-elevated {{ $health['tint_class'] }} hero-score-card" id="home-hero-card">
      <div class="hero-top">
        <span class="hero-label">Kesehatan Keuangan Bulan Ini</span>
        <span class="pill {{ $health['pill_class'] }}" id="home-status-pill">● {{ $health['label'] }}</span>
      </div>

      {{-- Clean Semi-Donut Gauge (Zero Overlap) --}}
      <div class="gauge-wrap">
        <div class="gauge-arc-box">
          <svg class="gauge-svg" viewBox="0 0 220 124" aria-hidden="true">
            <path d="M 22 108 A 88 88 0 0 1 198 108" fill="none" stroke="#DCE8E2" stroke-width="18" stroke-linecap="round" />
            <path d="M 22 108 A 88 88 0 0 1 198 108" fill="none" stroke="{{ $health['color'] }}" stroke-width="18" stroke-linecap="round" stroke-dasharray="{{ $health['gauge_arc_length'] }}" stroke-dashoffset="{{ $health['gauge_dashoffset'] }}" id="home-gauge-arc" style="transition: stroke-dashoffset 0.5s ease, stroke 0.3s ease;" />
          </svg>
          <div class="gauge-score" id="home-score-num" style="color: {{ $health['color'] }};">
            {{ $health['score'] }}<span>/100</span>
          </div>
        </div>
        <div class="gauge-status-text" id="home-status-label" style="color: {{ $health['color'] }};">{{ $health['sub_label'] }}</div>
      </div>

      <div class="hero-advice-box" id="home-advice-box">
        <div class="hero-advice-icon" id="home-advice-icon" style="background: {{ $health['status'] === 'bahaya' ? 'var(--danger-soft)' : ($health['status'] === 'waspada' ? 'var(--warning-soft)' : 'var(--primary-soft)') }};">{{ $health['emoji'] }}</div>
        <p id="home-advice-text">{{ $health['advice'] }}</p>
      </div>

      <div class="hero-quick-stats">
        <div class="mini-stat">
          <div class="mini-stat-label">Pemasukan</div>
          <div class="mini-stat-val" id="home-stat-income">{{ $health['formatted']['income_short'] }}</div>
        </div>
        <div class="mini-stat">
          <div class="mini-stat-label">Cicilan</div>
          <div class="mini-stat-val" id="home-stat-debt" style="{{ $health['debt_pct'] > $health['safe_ratio'] ? 'color:var(--danger);' : '' }}">{{ $health['debt_pct'] }}%</div>
        </div>
        <div class="mini-stat">
          <div class="mini-stat-label">Sisa Uang</div>
          <div class="mini-stat-val" id="home-stat-remain" style="color: {{ $health['remain'] < 0 ? 'var(--danger)' : 'var(--primary)' }};">{{ $health['formatted']['remain_short'] }}</div>
        </div>
      </div>
    </article>

    {{-- Right Column: Shortcuts + Weekly Savings --}}
    <div class="home-side-stack">
      <section aria-label="Pintasan cepat">
        <div class="section-header" style="margin-bottom: 10px;">
          <h2 class="section-title">Mau Mulai dari Mana, Bu?</h2>
        </div>
        <div class="shortcut-grid">
          <a href="{{ route('health.index') }}" class="shortcut-card">
            <div class="shortcut-icon green">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
            </div>
            <span class="shortcut-label">Cek Keuangan Rumah Tangga</span>
          </a>

          <a href="{{ route('simulation.index') }}" class="shortcut-card">
            <div class="shortcut-icon red">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <span class="shortcut-label">Simulasi Jebakan Pinjol</span>
          </a>

          <a href="{{ route('savings.index') }}" class="shortcut-card">
            <div class="shortcut-icon amber">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 5c-1.5 0-2.8 1.4-3 2-3.5-1.5-11-.3-11 5 0 1.8 0 3 2 4.5V20h4v-2h3v2h4v-4c1-.5 1.7-1 2-2h2v-4h-2c0-1-.5-1.5-1-2V5z"/><path d="M2 9v1c0 1.1.9 2 2 2h1"/></svg>
            </div>
            <span class="shortcut-label">Tantangan Nabung PKK</span>
          </a>
        </div>
      </section>

      <article class="card card-elevated weekly-progress-card">
        <div class="weekly-card-top">
          <div>
            <div style="font-size: 13px; font-weight: 700; color: var(--text-secondary); margin-bottom: 4px;">Tabungan Minggu {{ $savings['active_display_week'] }}</div>
            <div>
              <span class="weekly-amount" id="home-saved-amount">{{ $savings['formatted']['saved_current_week'] }}</span>
              <span class="weekly-target" id="home-weekly-target"> / {{ $savings['formatted']['weekly_target'] }}</span>
            </div>
          </div>
          <span class="pill pill-amber" id="home-streak-pill">🔥 {{ $savings['streak_count'] }} Minggu Berturut-turut</span>
        </div>

        <div class="progress-track" style="margin-bottom: 8px;">
          <div class="progress-fill" id="home-weekly-bar" style="width: {{ $savings['weekly_pct'] }}%;"></div>
        </div>
        <div class="weekly-meta-row">
          <span id="home-weekly-pct">{{ $savings['weekly_pct'] >= 100 ? '🎉 Target minggu ini tercapai!' : $savings['weekly_pct'].'% tercapai minggu ini' }}</span>
          <span id="home-weekly-rem">{{ $savings['weekly_remaining'] === 0 ? 'Hebat, '.$savings['user_name'].'!' : 'Kurang '.$savings['formatted']['weekly_remaining'].' lagi' }}</span>
        </div>

        <button type="button" class="btn btn-primary btn-block" data-open-modal="modal-deposit">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
          <span>Catat Setoran</span>
        </button>
      </article>
    </div>
  </div>

  @if ($tips->isNotEmpty())
    <section class="tips-carousel-wrap" aria-label="Tips cepat harian anti-pinjol">
      <div class="section-header">
        <h2 class="section-title">Tips Cepat Harian Anti-Pinjol</h2>
        <a href="{{ route('simulation.index') }}" class="pill pill-sehat" style="font-size:12.5px;">Buka Simulasi Pinjol →</a>
      </div>
      <div class="tip-card" id="tip-card">
        <div class="tip-tag" id="tip-tag">{{ $tips[0]->tag }}</div>
        <h3 class="tip-title" id="tip-title">{{ $tips[0]->title }}</h3>
        <p class="tip-body" id="tip-body">{{ $tips[0]->body }}</p>
        <div class="carousel-controls">
          <div class="carousel-dots" id="tip-dots" role="tablist" aria-label="Pilih tips"></div>
          <div class="carousel-btns">
            <button type="button" class="carousel-nav-btn" id="tip-prev" aria-label="Tips sebelumnya">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <button type="button" class="carousel-nav-btn" id="tip-next" aria-label="Tips berikutnya">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
          </div>
        </div>
      </div>
    </section>
  @endif
</div>
@endsection

@push('modals')
  <x-deposit-modal :savings="$savings" />
@endpush

@push('scripts')
  <script>
    window.__DS_TIPS__ = @json($tips);
    window.__DS_SAVINGS__ = @json($savings);
  </script>
@endpush

@extends('layouts.app')

@section('title', 'Tantangan Nabung PKK')
@section('page_title', 'Nabung PKK')
@section('page_subtitle', 'Dana darurat bersama & gamifikasi kelompok')

@section('content')
<div class="page-title-block">
  <span class="page-kicker" style="background:var(--secondary-soft); color:#A66509;">🏆 Gamifikasi PKK &amp; Arisan</span>
  <h1 class="page-title">Tantangan Menabung Mingguan</h1>
  <p class="page-desc">Nabung bareng ibu-ibu {{ $savings['community']['name'] }} lebih semangat! Nominal pribadi tetap rahasia, yang tampil hanya kekompakan kelompok.</p>
</div>

<div class="desktop-grid-2">
  <div class="stack-md">
    <article class="community-hero">
      <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:10px;">
        <span style="font-size:13px; font-weight:700; background:rgba(255,255,255,0.18); padding:4px 10px; border-radius:99px;">🌸 {{ $savings['community']['name'] }}</span>
        <span style="font-size:13px; font-weight:700;" id="community-members-txt">👥 {{ $savings['community']['active_members'] }} Ibu Aktif</span>
      </div>
      <div style="font-size:14px; opacity:0.9;">Target Dana Darurat Bersama</div>
      <div style="font-size:26px; font-weight:800; letter-spacing:-0.02em; margin:2px 0 4px;" id="community-total-txt">{{ $savings['formatted']['community_total'] }}</div>
      <div style="font-size:13px; opacity:0.88; margin-bottom:12px;">dari target bersama {{ $savings['formatted']['community_target'] }} (<strong id="community-pct-txt">{{ $savings['community']['pct'] }}%</strong> tercapai)</div>
      <div class="progress-track">
        <div class="progress-fill" id="community-progress-bar" style="width:{{ $savings['community']['pct'] }}%;"></div>
      </div>
    </article>

    <article class="card card-elevated stack-sm">
      <div class="section-header" style="margin-bottom:4px;">
        <h2 class="section-title">Papan Semangat Kelompok</h2>
        <span class="pill pill-sehat" style="font-size:11.5px;">🔒 Privasi Terjaga</span>
      </div>
      <p style="font-size:13px; color:var(--text-secondary); margin-bottom:6px;">Menampilkan kekompakan &amp; capaian kelompok, bukan pamer nominal pribadi.</p>

      <div id="leaderboard-list" class="stack-sm">
        @foreach ($savings['leaderboard'] as $row)
          <div class="community-row {{ $row['is_mine'] ? 'is-mine' : '' }}">
            <div style="display:flex; align-items:center; gap:10px;">
              <div class="rank-circle rank-{{ min(4, $row['rank']) }}">{{ $row['medal'] }}</div>
              <div>
                <strong style="font-size:14.5px; display:block;">{{ $row['name'] }}{{ $row['is_mine'] ? ' (Grup Ibu)' : '' }}</strong>
                <span style="font-size:12.5px; color:var(--text-secondary);">{{ $row['active_members'] }} Ibu kompak • {{ $row['pct'] }}% target</span>
              </div>
            </div>
            <span class="pill {{ $row['badge_class'] }}">{{ $row['badge_label'] }}</span>
          </div>
        @endforeach
      </div>
    </article>
  </div>

  <div class="stack-md">
    <article class="card card-elevated">
      <div class="section-header">
        <div>
          <h2 class="section-title">Kalender Misi 12 Minggu</h2>
          <p style="font-size:13px; color:var(--text-secondary);">Ketuk kotak minggu untuk mencentang setoran tabungan.</p>
        </div>
        <span class="pill pill-amber" id="stars-counter">⭐ {{ $savings['stars'] }} Bintang</span>
      </div>

      <div class="week-grid" id="week-grid" data-toggle-base-url="{{ route('savings.week.toggle', ['week' => '__WEEK__']) }}" role="group" aria-label="Kalender Misi Mingguan 1 sampai 12">
        @foreach ($savings['weeks_calendar'] as $w)
          <button type="button" class="week-tile {{ $w['tile_class'] }}" data-week="{{ $w['week_number'] }}" aria-pressed="{{ $w['is_completed'] ? 'true' : 'false' }}">
            <span class="week-num">Mgg {{ $w['week_number'] }}</span>
            <span class="week-icon">{{ $w['is_completed'] ? '✓' : ($w['is_current'] ? '★' : $w['week_number']) }}</span>
            <span class="week-coin">{{ $w['is_completed'] ? '+50 ⭐' : ($w['is_current'] ? 'Minggu ini' : 'Target') }}</span>
          </button>
        @endforeach
      </div>

      <button type="button" class="btn btn-primary btn-block" data-open-modal="modal-deposit" style="margin-top:14px;">
        <span>Catat Setoran Mingguan</span>
      </button>
    </article>

    <article class="card card-elevated">
      <div class="section-header">
        <h2 class="section-title">Koleksi Lencana {{ $savings['user_name'] }}</h2>
        <span class="pill pill-sehat" id="badge-count-pill">{{ $savings['unlocked_count'] }} / {{ $savings['total_badges'] }} Terbuka</span>
      </div>
      <div class="badges-grid" id="badges-grid">
        @foreach ($savings['badges'] as $b)
          <div class="badge-card {{ $b['unlocked'] ? 'unlocked' : 'locked' }}">
            <div class="badge-medal" aria-hidden="true">{{ $b['emoji'] }}</div>
            <div class="badge-name">{{ $b['name'] }}</div>
            <div class="badge-desc">{{ $b['desc'] }}</div>
            <span class="pill {{ $b['unlocked'] ? 'pill-sehat' : 'pill-neutral' }}" style="font-size:11px; margin-top:2px;">
              {{ $b['unlocked'] ? '✓ Terbuka' : '🔒 Terkunci' }}
            </span>
          </div>
        @endforeach
      </div>
    </article>

    <article class="card card-tint-secondary">
      <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
        <span style="font-size:28px;">📲</span>
        <div>
          <strong style="font-size:15.5px; display:block;">Ajak Ibu-Ibu Grup WA Ikut Nabung!</strong>
          <span style="font-size:13.5px; color:var(--text-secondary);">Bagikan kartu progres semangat tanpa menampilkan jumlah uang pribadi.</span>
        </div>
      </div>
      <button type="button" class="btn btn-whatsapp btn-block" data-open-modal="modal-wa">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
        <span>Bagikan ke WhatsApp PKK</span>
      </button>
    </article>
  </div>
</div>
@endsection

@push('modals')
  <x-deposit-modal :savings="$savings" />

  <x-modal id="modal-wa" title="📲 Kartu Semangat untuk Grup WA PKK">
    <div class="wa-poster-card" id="wa-poster-preview">
      <div style="font-size:12px; font-weight:700; background:rgba(255,255,255,0.18); display:inline-block; padding:4px 10px; border-radius:99px; margin-bottom:10px;">🌿 DompetSehat PKK • {{ $savings['community']['name'] }}</div>
      <h3 style="font-size:19px; font-weight:800; line-height:1.3; margin-bottom:8px;">Alhamdulillah! {{ $savings['user_name'] }} sudah konsisten menabung <span id="wa-weeks-count">{{ $savings['streak_count'] }} Minggu</span> berturut-turut! 🔥</h3>
      <p style="font-size:13.5px; opacity:0.92; margin-bottom:12px;">Target Dana Darurat {{ $savings['community']['name'] }} sudah mencapai <strong id="wa-community-pct">{{ $savings['community']['pct'] }}%</strong>. Yuk Ibu-ibu, nabung sesuai kemampuan masing-masing biar keluarga tenang &amp; bebas pinjol!</p>
      <div style="display:flex; justify-content:space-between; align-items:center; font-size:12px; border-top:1px solid rgba(255,255,255,0.2); padding-top:10px;">
        <span>🔒 Nominal pribadi dirahasiakan</span>
        <strong>#KeluargaBebasPinjol</strong>
      </div>
    </div>

    <div class="stack-sm">
      <button type="button" class="btn btn-whatsapp btn-block" id="btn-share-wa-link">Kirim Pesan ke WhatsApp</button>
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
        <button type="button" class="btn btn-outline" id="btn-copy-wa-text">📋 Salin Teks</button>
        <button type="button" class="btn btn-secondary" id="btn-download-poster">🖼️ Unduh Poster</button>
      </div>
    </div>
  </x-modal>
@endpush

@push('scripts')
  <script>
    window.__DS_SAVINGS__ = @json($savings);
  </script>
@endpush

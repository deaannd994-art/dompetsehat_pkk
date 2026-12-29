@extends('layouts.app')

@section('title', 'Panel Pengurus PKK')
@section('page_title', 'Panel Pengurus')
@section('page_subtitle', 'Ringkasan agregat anonim kelompok PKK')

@section('content')
<div class="page-title-block">
  <span class="page-kicker">🛡️ Khusus Pengurus PKK • Data Agregat Anonim</span>
  <h1 class="page-title">Ringkasan Kelompok PKK</h1>
  <p class="page-desc">Menampilkan perkembangan agregat tiap kelompok tanpa membuka nominal keuangan pribadi warga.</p>
</div>

@include('admin.nav')

<div class="admin-kpi-grid">
  <div class="admin-kpi-card">
    <div class="admin-kpi-label">Anggota Terdaftar</div>
    <div class="admin-kpi-val">{{ $stats['total_members'] }}</div>
  </div>
  <div class="admin-kpi-card">
    <div class="admin-kpi-label">Kelompok PKK</div>
    <div class="admin-kpi-val">{{ $stats['total_groups'] }}</div>
  </div>
  <div class="admin-kpi-card">
    <div class="admin-kpi-label">Total Cek Keuangan</div>
    <div class="admin-kpi-val">{{ $stats['total_health_checks'] }}</div>
  </div>
  <div class="admin-kpi-card">
    <div class="admin-kpi-label">Total Simulasi Pinjol</div>
    <div class="admin-kpi-val">{{ $stats['total_simulations'] }}</div>
  </div>
</div>

<div class="desktop-grid-2" style="margin-bottom:16px;">
  <article class="card card-elevated stack-sm">
    <h2 class="section-title">Distribusi Status Keuangan (Anonim)</h2>
    <div style="display:flex; justify-content:space-between; font-size:14px;">
      <span>● Sehat (Hijau)</span><strong style="color:var(--primary);">{{ $stats['health_sehat'] }} cek</strong>
    </div>
    <div style="display:flex; justify-content:space-between; font-size:14px;">
      <span>● Waspada (Kuning)</span><strong style="color:var(--warning);">{{ $stats['health_waspada'] }} cek</strong>
    </div>
    <div style="display:flex; justify-content:space-between; font-size:14px;">
      <span>● Bahaya (Merah)</span><strong style="color:var(--danger);">{{ $stats['health_bahaya'] }} cek</strong>
    </div>
  </article>

  <article class="card card-elevated stack-sm">
    <h2 class="section-title">Simulasi Pinjaman yang Dicoba</h2>
    <div style="display:flex; justify-content:space-between; font-size:14px;">
      <span>Koperasi / Cicilan Aman</span><strong style="color:var(--primary);">{{ $stats['sim_koperasi'] }} kali</strong>
    </div>
    <div style="display:flex; justify-content:space-between; font-size:14px;">
      <span>Pinjol Legal (OJK)</span><strong style="color:var(--warning);">{{ $stats['sim_legal'] }} kali</strong>
    </div>
    <div style="display:flex; justify-content:space-between; font-size:14px;">
      <span>Pinjol Ilegal / Harian</span><strong style="color:var(--danger);">{{ $stats['sim_ilegal'] }} kali</strong>
    </div>
  </article>
</div>

<article class="card card-elevated">
  <div class="section-header">
    <h2 class="section-title">Capaian Dana Darurat per Kelompok</h2>
    <span class="pill pill-sehat">🔒 Privasi Terjaga</span>
  </div>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Kelompok PKK</th>
          <th>Terdaftar</th>
          <th>Ibu Aktif</th>
          <th>Terkumpul</th>
          <th>Target</th>
          <th>Capaian</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($groups as $g)
          <tr>
            <td><strong>{{ $g['name'] }}</strong></td>
            <td>{{ $g['member_count'] }}</td>
            <td>{{ $g['active_members'] }}</td>
            <td>{{ format_rp($g['total_collected']) }}</td>
            <td>{{ format_rp($g['target_amount']) }}</td>
            <td><span class="pill pill-sehat">{{ $g['pct'] }}%</span></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</article>
@endsection

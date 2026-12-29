@extends('layouts.app')

@section('title', 'Kelola Kelompok PKK')
@section('page_title', 'Kelompok PKK')
@section('page_subtitle', 'Atur target dana darurat & saldo awal')

@section('content')
<div class="page-title-block">
  <span class="page-kicker">🛡️ Pengurus PKK</span>
  <h1 class="page-title">Kelola Kelompok PKK</h1>
</div>

@include('admin.nav')

<article class="card card-elevated" style="margin-bottom:16px;">
  <h2 class="section-title" style="margin-bottom:12px;">Tambah Kelompok Baru</h2>
  <form action="{{ route('admin.groups.store') }}" method="POST" class="stack-sm">
    @csrf
    <div class="admin-form-grid">
      <div class="field-group">
        <label class="field-label" for="grp-name">Nama Kelompok</label>
        <input id="grp-name" name="name" type="text" class="text-input" required placeholder="Contoh: PKK Dahlia RT 06" />
      </div>
      <div class="field-group">
        <label class="field-label" for="grp-target">Target (Rp)</label>
        <input id="grp-target" name="target_amount" type="number" class="text-input" min="100000" value="10000000" required />
      </div>
      <div class="field-group">
        <label class="field-label" for="grp-seed">Saldo Awal Seed (Rp)</label>
        <input id="grp-seed" name="seed_amount" type="number" class="text-input" min="0" value="0" />
      </div>
      <div class="field-group">
        <label class="field-label" for="grp-members">Ibu Aktif Awal</label>
        <input id="grp-members" name="seed_active_members" type="number" class="text-input" min="0" value="0" />
      </div>
    </div>
    <input type="hidden" name="is_active" value="1" />
    <button type="submit" class="btn btn-primary">+ Tambah Kelompok</button>
  </form>
</article>

<article class="card card-elevated">
  <h2 class="section-title" style="margin-bottom:12px;">Daftar Kelompok</h2>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Nama &amp; Edit</th>
          <th>Target / Seed</th>
          <th>Total Real</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($groups as $g)
          <tr>
            <td colspan="5" style="padding:10px 8px;">
              <form action="{{ route('admin.groups.update', $g) }}" method="POST" class="admin-form-grid" style="align-items:end;">
                @csrf
                @method('PUT')
                <div class="field-group">
                  <label class="field-label">Nama</label>
                  <input name="name" class="text-input" value="{{ $g->name }}" required />
                </div>
                <div class="field-group">
                  <label class="field-label">Target (Rp)</label>
                  <input name="target_amount" type="number" class="text-input" value="{{ $g->target_amount }}" required />
                </div>
                <div class="field-group">
                  <label class="field-label">Seed (Rp) / Ibu Aktif</label>
                  <div style="display:flex; gap:6px;">
                    <input name="seed_amount" type="number" class="text-input" value="{{ $g->seed_amount }}" />
                    <input name="seed_active_members" type="number" class="text-input" style="max-width:78px;" value="{{ $g->seed_active_members }}" />
                  </div>
                </div>
                <div class="admin-inline-actions">
                  <label style="font-size:12.5px; display:flex; align-items:center; gap:4px;">
                    <input type="checkbox" name="is_active" value="1" {{ $g->is_active ? 'checked' : '' }} /> Aktif
                  </label>
                  <button type="submit" class="btn btn-primary btn-xs">Simpan</button>
                  <span class="pill pill-sehat">{{ format_rp($g->totalCollected()) }} ({{ $g->progressPercent() }}%)</span>
                </div>
              </form>
              @if ($g->users_count === 0)
                <form action="{{ route('admin.groups.destroy', $g) }}" method="POST" style="margin-top:6px;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-outline btn-xs" style="color:var(--danger); border-color:var(--danger-border);">Hapus</button>
                </form>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</article>
@endsection

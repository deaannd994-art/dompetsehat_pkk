@extends('layouts.app')

@section('title', 'Kelola Pengumuman PKK')
@section('page_title', 'Pengumuman')
@section('page_subtitle', 'Informasi pertemuan & capaian kelompok')

@section('content')
<div class="page-title-block">
  <span class="page-kicker">🛡️ Pengurus PKK</span>
  <h1 class="page-title">Kelola Pengumuman PKK</h1>
</div>

@include('admin.nav')

<article class="card card-elevated" style="margin-bottom:16px;">
  <h2 class="section-title" style="margin-bottom:12px;">Tambah Pengumuman</h2>
  <form action="{{ route('admin.announcements.store') }}" method="POST" class="stack-sm">
    @csrf
    <div class="admin-form-grid">
      <div class="field-group">
        <label class="field-label">Kelompok (Kosong = Semua)</label>
        <select name="pkk_group_id" class="select-input">
          <option value="">Semua Kelompok PKK</option>
          @foreach ($groups as $g)
            <option value="{{ $g->id }}">{{ $g->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field-group">
        <label class="field-label">Emoji</label>
        <input name="emoji" class="text-input" value="🌸" maxlength="16" />
      </div>
      <div class="field-group">
        <label class="field-label">Warna</label>
        <select name="tone" class="select-input">
          <option value="primary">Hijau (Primer)</option>
          <option value="neutral">Netral</option>
          <option value="warning">Kuning (Pengingat)</option>
        </select>
      </div>
      <div class="field-group">
        <label class="field-label">Tanggal Acara</label>
        <input name="event_date" type="date" class="text-input" />
      </div>
    </div>
    <div class="field-group"><label class="field-label">Judul</label><input name="title" class="text-input" required /></div>
    <div class="field-group"><label class="field-label">Isi Pengumuman</label><textarea name="body" class="text-input" required></textarea></div>
    <input type="hidden" name="is_active" value="1" />
    <button type="submit" class="btn btn-primary">+ Tambah Pengumuman</button>
  </form>
</article>

<div class="stack-sm">
  @foreach ($announcements as $item)
    <article class="card card-elevated">
      <form action="{{ route('admin.announcements.update', $item) }}" method="POST" class="stack-sm">
        @csrf
        @method('PUT')
        <div class="admin-form-grid">
          <div class="field-group">
            <label class="field-label">Kelompok</label>
            <select name="pkk_group_id" class="select-input">
              <option value="">Semua Kelompok</option>
              @foreach ($groups as $g)
                <option value="{{ $g->id }}" {{ $item->pkk_group_id === $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="field-group"><label class="field-label">Emoji</label><input name="emoji" class="text-input" value="{{ $item->emoji }}" /></div>
          <div class="field-group">
            <label class="field-label">Warna</label>
            <select name="tone" class="select-input">
              <option value="primary" {{ $item->tone === 'primary' ? 'selected' : '' }}>Hijau</option>
              <option value="neutral" {{ $item->tone === 'neutral' ? 'selected' : '' }}>Netral</option>
              <option value="warning" {{ $item->tone === 'warning' ? 'selected' : '' }}>Kuning</option>
            </select>
          </div>
          <div class="field-group"><label class="field-label">Tanggal</label><input name="event_date" type="date" class="text-input" value="{{ $item->event_date?->toDateString() }}" /></div>
        </div>
        <div class="field-group"><label class="field-label">Judul</label><input name="title" class="text-input" value="{{ $item->title }}" required /></div>
        <div class="field-group"><label class="field-label">Isi</label><textarea name="body" class="text-input" required>{{ $item->body }}</textarea></div>
        <div class="admin-inline-actions">
          <label style="font-size:13px; display:flex; align-items:center; gap:5px;">
            <input type="checkbox" name="is_active" value="1" {{ $item->is_active ? 'checked' : '' }} /> Aktif
          </label>
          <button type="submit" class="btn btn-primary btn-xs">Simpan</button>
        </div>
      </form>
      <form action="{{ route('admin.announcements.destroy', $item) }}" method="POST" style="margin-top:8px;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline btn-xs" style="color:var(--danger); border-color:var(--danger-border);">Hapus</button>
      </form>
    </article>
  @endforeach
</div>
@endsection

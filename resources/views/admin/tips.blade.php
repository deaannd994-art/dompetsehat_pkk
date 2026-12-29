@extends('layouts.app')

@section('title', 'Kelola Tips Harian')
@section('page_title', 'Tips Harian')
@section('page_subtitle', 'Kelola edukasi anti-pinjol di Beranda')

@section('content')
<div class="page-title-block">
  <span class="page-kicker">🛡️ Pengurus PKK</span>
  <h1 class="page-title">Kelola Tips Harian Anti-Pinjol</h1>
</div>

@include('admin.nav')

<article class="card card-elevated" style="margin-bottom:16px;">
  <h2 class="section-title" style="margin-bottom:12px;">Tambah Tips Baru</h2>
  <form action="{{ route('admin.tips.store') }}" method="POST" class="stack-sm">
    @csrf
    <div class="admin-form-grid">
      <div class="field-group">
        <label class="field-label" for="tip-tag">Label / Tag</label>
        <input id="tip-tag" name="tag" class="text-input" required placeholder="🛡️ Tips • Anti Jebakan" />
      </div>
      <div class="field-group">
        <label class="field-label" for="tip-order">Urutan</label>
        <input id="tip-order" name="sort_order" type="number" class="text-input" value="{{ $tips->count() + 1 }}" min="1" />
      </div>
    </div>
    <div class="field-group">
      <label class="field-label" for="tip-title">Judul Tips</label>
      <input id="tip-title" name="title" class="text-input" required />
    </div>
    <div class="field-group">
      <label class="field-label" for="tip-body">Isi Tips</label>
      <textarea id="tip-body" name="body" class="text-input" required></textarea>
    </div>
    <input type="hidden" name="is_active" value="1" />
    <button type="submit" class="btn btn-primary">+ Tambah Tips</button>
  </form>
</article>

<div class="stack-sm">
  @foreach ($tips as $tip)
    <article class="card card-elevated">
      <form action="{{ route('admin.tips.update', $tip) }}" method="POST" class="stack-sm">
        @csrf
        @method('PUT')
        <div class="admin-form-grid">
          <div class="field-group"><label class="field-label">Tag</label><input name="tag" class="text-input" value="{{ $tip->tag }}" required /></div>
          <div class="field-group"><label class="field-label">Urutan</label><input name="sort_order" type="number" class="text-input" value="{{ $tip->sort_order }}" min="1" /></div>
        </div>
        <div class="field-group"><label class="field-label">Judul</label><input name="title" class="text-input" value="{{ $tip->title }}" required /></div>
        <div class="field-group"><label class="field-label">Isi</label><textarea name="body" class="text-input" required>{{ $tip->body }}</textarea></div>
        <div class="admin-inline-actions">
          <label style="font-size:13px; display:flex; align-items:center; gap:5px;">
            <input type="checkbox" name="is_active" value="1" {{ $tip->is_active ? 'checked' : '' }} /> Aktif
          </label>
          <button type="submit" class="btn btn-primary btn-xs">Simpan</button>
        </div>
      </form>
      <form action="{{ route('admin.tips.destroy', $tip) }}" method="POST" style="margin-top:8px;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline btn-xs" style="color:var(--danger); border-color:var(--danger-border);">Hapus Tips</button>
      </form>
    </article>
  @endforeach
</div>
@endsection

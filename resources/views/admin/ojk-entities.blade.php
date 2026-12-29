@extends('layouts.app')

@section('title', 'Kelola Referensi OJK')
@section('page_title', 'Referensi OJK')
@section('page_subtitle', 'Data edukasi simulasi cek legalitas')

@section('content')
<div class="page-title-block">
  <span class="page-kicker">🛡️ Pengurus PKK</span>
  <h1 class="page-title">Kelola Referensi OJK (Edukasi)</h1>
  <p class="page-desc">Daftar contoh lembaga untuk simulasi cek legalitas. Verifikasi akhir tetap mengacu ke OJK resmi 157.</p>
</div>

@include('admin.nav')

<article class="card card-elevated" style="margin-bottom:16px;">
  <h2 class="section-title" style="margin-bottom:12px;">Tambah Referensi Baru</h2>
  <form action="{{ route('admin.ojk.store') }}" method="POST" class="stack-sm">
    @csrf
    <div class="admin-form-grid">
      <div class="field-group"><label class="field-label">Nama Lembaga / Aplikasi</label><input name="name" class="text-input" required /></div>
      <div class="field-group">
        <label class="field-label">Kategori</label>
        <select name="category" class="select-input">
          <option value="cooperative">Koperasi</option>
          <option value="bank">Bank / Pegadaian</option>
          <option value="legal_fintech">Fintech Legal</option>
          <option value="unverified_warning">Peringatan Tidak Resmi</option>
        </select>
      </div>
      <div class="field-group">
        <label class="field-label">Status</label>
        <select name="status" class="select-input">
          <option value="resmi">Resmi</option>
          <option value="waspada">Waspada</option>
          <option value="tidak_terdaftar">Tidak Terdaftar</option>
        </select>
      </div>
    </div>
    <div class="field-group"><label class="field-label">Keterangan</label><textarea name="description" class="text-input" required></textarea></div>
    <button type="submit" class="btn btn-primary">+ Tambah Referensi</button>
  </form>
</article>

<div class="stack-sm">
  @foreach ($entities as $entity)
    <article class="card card-elevated">
      <form action="{{ route('admin.ojk.update', $entity) }}" method="POST" class="stack-sm">
        @csrf
        @method('PUT')
        <div class="admin-form-grid">
          <div class="field-group"><label class="field-label">Nama</label><input name="name" class="text-input" value="{{ $entity->name }}" required /></div>
          <div class="field-group">
            <label class="field-label">Kategori</label>
            <select name="category" class="select-input">
              <option value="cooperative" {{ $entity->category === 'cooperative' ? 'selected' : '' }}>Koperasi</option>
              <option value="bank" {{ $entity->category === 'bank' ? 'selected' : '' }}>Bank / Pegadaian</option>
              <option value="legal_fintech" {{ $entity->category === 'legal_fintech' ? 'selected' : '' }}>Fintech Legal</option>
              <option value="unverified_warning" {{ $entity->category === 'unverified_warning' ? 'selected' : '' }}>Peringatan Tidak Resmi</option>
            </select>
          </div>
          <div class="field-group">
            <label class="field-label">Status</label>
            <select name="status" class="select-input">
              <option value="resmi" {{ $entity->status === 'resmi' ? 'selected' : '' }}>Resmi</option>
              <option value="waspada" {{ $entity->status === 'waspada' ? 'selected' : '' }}>Waspada</option>
              <option value="tidak_terdaftar" {{ $entity->status === 'tidak_terdaftar' ? 'selected' : '' }}>Tidak Terdaftar</option>
            </select>
          </div>
        </div>
        <div class="field-group"><label class="field-label">Keterangan</label><textarea name="description" class="text-input" required>{{ $entity->description }}</textarea></div>
        <div class="admin-inline-actions">
          <button type="submit" class="btn btn-primary btn-xs">Simpan</button>
          <span class="pill {{ $entity->status === 'resmi' ? 'pill-sehat' : ($entity->status === 'waspada' ? 'pill-waspada' : 'pill-bahaya') }}">{{ $entity->status }}</span>
        </div>
      </form>
      <form action="{{ route('admin.ojk.destroy', $entity) }}" method="POST" style="margin-top:8px;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline btn-xs" style="color:var(--danger); border-color:var(--danger-border);">Hapus</button>
      </form>
    </article>
  @endforeach
</div>
@endsection

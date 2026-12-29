@extends('layouts.auth')

@section('title', 'Daftar Akun Baru')

@section('content')
<div class="auth-container">
  <div class="auth-header-back">
    <a href="{{ route('login') }}" class="icon-btn" aria-label="Kembali ke halaman Masuk">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
    </a>
    <div>
      <h1 class="page-title" style="font-size:21px;">Daftar Akun Baru</h1>
      <p style="font-size:13px; color:var(--text-secondary);">Gabung kelompok PKK untuk nabung bareng</p>
    </div>
  </div>

  @if ($errors->any())
    <div class="form-alert" role="alert">{{ $errors->first() }}</div>
  @endif

  <form action="{{ route('register.store') }}" method="POST" class="stack-md" novalidate>
    @csrf
    <div class="card card-elevated stack-md">
      <div class="field-group">
        <label class="field-label" for="reg-name">Nama Panggilan</label>
        <input
          type="text"
          id="reg-name"
          name="name"
          class="text-input"
          value="{{ old('name') }}"
          placeholder="Contoh: Bu Aminah"
          autocomplete="given-name"
          required
          style="background:var(--bg-main);"
        />
        @error('name')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      <div class="field-group">
        <label class="field-label" for="reg-wa">Nomor WhatsApp</label>
        <input
          type="tel"
          id="reg-wa"
          name="phone"
          class="text-input"
          value="{{ old('phone') }}"
          placeholder="0812-3456-7890"
          autocomplete="tel"
          required
          style="background:var(--bg-main);"
        />
        @error('phone')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      <div class="field-group">
        <label class="field-label" for="reg-group">Pilih Kelompok PKK / RT</label>
        <select id="reg-group" name="pkk_group_id" class="select-input" required>
          <option value="" disabled {{ old('pkk_group_id') ? '' : 'selected' }}>-- Pilih Kelompok PKK --</option>
          @foreach ($groups as $group)
            <option value="{{ $group->id }}" {{ (string) old('pkk_group_id') === (string) $group->id ? 'selected' : '' }}>
              {{ $group->name }}
            </option>
          @endforeach
        </select>
        @error('pkk_group_id')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      <div class="field-group">
        <label class="field-label" for="reg-pin">Buat PIN 4 Angka</label>
        <div class="field-input-wrap">
          <input
            type="password"
            id="reg-pin"
            name="pin"
            class="text-input"
            maxlength="4"
            inputmode="numeric"
            pattern="[0-9]*"
            placeholder="••••"
            autocomplete="new-password"
            required
          />
          <button type="button" class="field-eye-btn" data-toggle-pin="reg-pin" aria-label="Tampilkan PIN">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
        <span class="field-helper">Cukup 4 angka yang mudah diingat, tanpa kata sandi rumit.</span>
        @error('pin')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>
    </div>

    <label class="agree-row">
      <input type="checkbox" id="reg-agree" name="agree" value="1" {{ old('agree') ? 'checked' : '' }} required />
      <span>Saya setuju data dipakai untuk edukasi &amp; tantangan nabung bersama.</span>
    </label>
    @error('agree')
      <span class="field-error">{{ $message }}</span>
    @enderror

    <button type="submit" class="btn btn-primary btn-block">Mulai Atur Keuangan</button>

    <div class="auth-bottom-link">
      Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </div>
  </form>
</div>
@endsection

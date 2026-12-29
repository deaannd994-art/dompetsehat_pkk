@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="auth-container">
  <div class="auth-brand-head">
    <div class="auth-logo-row">
      <div class="auth-logo-badge" aria-hidden="true">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L4 5.5v5.5c0 5 3.4 9.5 8 11 4.6-1.5 8-6 8-11V5.5L12 2z"/><rect x="8.5" y="9" width="7" height="5.5" rx="1.2"/><circle cx="13.5" cy="11.75" r="0.8" fill="currentColor"/></svg>
      </div>
      <h1 class="page-title" style="font-size:22px;">DompetSehat PKK</h1>
    </div>
    <p style="font-size:14px; color:var(--text-secondary); max-width:310px;">Atur uang keluarga lebih tenang, bebas jebakan pinjol.</p>
  </div>

  <div class="auth-illus-box" aria-hidden="true">
    <svg width="220" height="106" viewBox="0 0 220 106" fill="none" xmlns="http://www.w3.org/2000/svg">
      <circle cx="110" cy="54" r="44" fill="#D5EFE3"/>
      <rect x="64" y="34" width="74" height="48" rx="12" fill="#1B7F5C"/>
      <rect x="116" y="49" width="26" height="18" rx="6" fill="#146347"/>
      <circle cx="127" cy="58" r="3.5" fill="#E89B2D"/>
      <circle cx="152" cy="34" r="18" fill="#FEF5E6" stroke="#E89B2D" stroke-width="2.5"/>
      <path d="M146 34l4 4 8-8" stroke="#1B7F5C" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
      <circle cx="56" cy="28" r="12" fill="#E89B2D"/>
      <text x="56" y="32" text-anchor="middle" fill="#FFFFFF" font-size="11" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">Rp</text>
      <circle cx="164" cy="76" r="7" fill="#BEE3D4"/>
      <circle cx="48" cy="70" r="5" fill="#F7D7A2"/>
    </svg>
  </div>

  <div class="card card-elevated stack-md">
    <div class="auth-tabs" role="tablist">
      <a href="{{ route('login') }}" class="auth-tab active" role="tab" aria-selected="true">Masuk</a>
      <a href="{{ route('register') }}" class="auth-tab" role="tab" aria-selected="false">Daftar Baru</a>
    </div>

    @if (session('info'))
      <div class="form-alert info" role="status">{{ session('info') }}</div>
    @endif

    @if ($errors->any())
      <div class="form-alert" role="alert">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.store') }}" method="POST" class="stack-md" novalidate>
      @csrf
      <div class="field-group">
        <label class="field-label" for="login-wa">Nomor WhatsApp</label>
        <input
          type="tel"
          id="login-wa"
          name="phone"
          class="text-input"
          value="{{ old('phone') }}"
          placeholder="0812-xxxx-xxxx"
          autocomplete="tel"
          required
          style="background:var(--bg-main);"
        />
        @error('phone')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      <div class="field-group">
        <label class="field-label" for="login-pin">PIN 4 Angka</label>
        <div class="field-input-wrap">
          <input
            type="password"
            id="login-pin"
            name="pin"
            class="text-input"
            maxlength="4"
            inputmode="numeric"
            pattern="[0-9]*"
            placeholder="••••"
            autocomplete="current-password"
            required
          />
          <button type="button" class="field-eye-btn" data-toggle-pin="login-pin" aria-label="Tampilkan PIN">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
        @error('pin')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary btn-block">Masuk Sekarang</button>
    </form>
  </div>

  <div class="auth-divider">atau</div>

  <form action="{{ route('guest.enter') }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-outline btn-block" style="font-size:14px;">Coba Langsung Tanpa Daftar (Mode Tamu)</button>
  </form>

  <div class="privacy-note">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#1B7F5C" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
    <span>Data keuangan dilindungi dan tidak dipamerkan ke warga lain.</span>
  </div>
</div>
@endsection

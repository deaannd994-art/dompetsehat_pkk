<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>419 — Sesi Berakhir | DompetSehat PKK</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/dompetsehat.css'])
</head>
<body>
  <div class="error-page-wrap">
    <div class="card card-elevated error-card stack-md">
      <div><span class="error-code-pill is-soft">419 • Sesi Kedaluwarsa</span></div>
      <div style="font-size:48px; line-height:1;">⏳</div>
      <h1 class="page-title" style="font-size:21px;">Sesi Halaman Sudah Berakhir</h1>
      <p style="font-size:14px; color:var(--text-secondary);">Halaman terlalu lama tidak digunakan sehingga token keamanan diperbarui. Silakan muat ulang atau masuk kembali ya, Bu.</p>
      <div class="stack-sm">
        <a href="{{ url()->previous() }}" class="btn btn-primary btn-block">Muat Ulang Halaman</a>
        <a href="{{ route('login') }}" class="btn btn-outline btn-block">Ke Halaman Masuk</a>
      </div>
    </div>
  </div>
</body>
</html>

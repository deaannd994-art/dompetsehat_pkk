<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>403 — Akses Terbatas | DompetSehat PKK</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/dompetsehat.css'])
</head>
<body>
  <div class="error-page-wrap">
    <div class="card card-elevated error-card stack-md">
      <div><span class="error-code-pill">403 • Akses Khusus Pengurus</span></div>
      <div style="font-size:48px; line-height:1;">🔒</div>
      <h1 class="page-title" style="font-size:21px;">Halaman Ini Khusus Pengurus PKK</h1>
      <p style="font-size:14px; color:var(--text-secondary);">Maaf ya, Bu. Akun Ibu tidak memiliki izin untuk membuka panel pengelolaan ini.</p>
      <a href="{{ route('home') }}" class="btn btn-primary btn-block">Kembali ke Beranda</a>
    </div>
  </div>
</body>
</html>

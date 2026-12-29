<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Masuk') — DompetSehat PKK</title>
  <meta name="description" content="Aplikasi web edukatif dan gamifikasi literasi keuangan keluarga untuk rumah tangga dan ibu-ibu PKK." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/dompetsehat.css', 'resources/js/dompetsehat.js'])
</head>
<body class="auth-page hide-bottom-nav {{ config('dompetsehat.show_proto_toolbar', true) ? '' : 'no-toolbar' }}" data-flash-toast="{{ session('toast') }}">

  @include('partials.proto-bar')

  <div class="app-stage">
    <div class="app-shell">
      <div class="mobile-statusbar" aria-hidden="true">
        <span>09:41</span>
        <div class="mobile-notch"></div>
        <span>5G 🔋</span>
      </div>

      <main class="app-main">
        @yield('content')
      </main>
    </div>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>
</html>

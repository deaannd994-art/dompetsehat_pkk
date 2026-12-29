@if (config('dompetsehat.show_proto_toolbar', true))
  <header class="proto-bar" role="banner">
    <div class="proto-brand">
      <div class="proto-brand-dot" aria-hidden="true">🌿</div>
      <div>
        <div>DompetSehat PKK</div>
        <span class="proto-brand-sub">Smart Budgeting &amp; Simulasi Bebas Pinjol</span>
      </div>
    </div>

    <div class="proto-modes" role="group" aria-label="Mode tampilan">
      @if (request()->routeIs('showcase'))
        <a href="{{ route('home') }}" class="proto-mode-btn" title="Kembali ke aplikasi interaktif">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
          <span>Mode Interaktif</span>
        </a>
        <a href="{{ route('showcase') }}" class="proto-mode-btn active" title="Kanvas 7 Frame">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="18" rx="1.5"/><rect x="14" y="3" width="7" height="18" rx="1.5"/></svg>
          <span>Kanvas 7 Frame</span>
        </a>
      @else
        <button type="button" class="proto-mode-btn active" data-viewmode="responsive" title="Mode responsif penuh (Desktop &amp; Mobile)">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
          <span>Responsif</span>
        </button>
        <button type="button" class="proto-mode-btn" data-viewmode="mobile" title="Preview layar HP 390×844 px">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
          <span>HP 390×844</span>
        </button>
        <a href="{{ route('showcase') }}" class="proto-mode-btn" data-viewmode="canvas" title="Tampilkan 7 Frame UI/UX (Design System + 6 Layar) berdampingan">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="18" rx="1.5"/><rect x="14" y="3" width="7" height="18" rx="1.5"/></svg>
          <span>Kanvas 7 Frame</span>
        </a>
      @endif
    </div>

    <div class="proto-badge">
      <span>●</span> 7 Frame (DS + 6 Layar)
    </div>
  </header>
@endif

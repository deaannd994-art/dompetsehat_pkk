@props([
    'id',
    'title',
])

<div class="modal-backdrop" id="{{ $id }}" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
  <div class="modal-sheet">
    <div class="modal-head">
      <h2 class="modal-title" id="{{ $id }}-title">{{ $title }}</h2>
      <button type="button" class="modal-close" data-close-modal aria-label="Tutup">✕</button>
    </div>
    {{ $slot }}
  </div>
</div>

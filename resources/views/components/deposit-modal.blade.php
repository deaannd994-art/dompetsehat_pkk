@props(['savings'])

<x-modal id="modal-deposit" title="💰 Catat Setoran Mingguan">
  <p style="font-size:14px; color:var(--text-secondary);">Berapa yang berhasil {{ $savings['user_name'] }} sisihkan hari ini? Sedikit demi sedikit lama-lama jadi bukit!</p>

  <form id="deposit-form" action="{{ route('savings.deposit') }}" method="POST" novalidate>
    @csrf
    <div class="amount-chip-grid">
      <button type="button" class="amount-chip" data-deposit="10000">Rp10.000</button>
      <button type="button" class="amount-chip" data-deposit="25000">Rp25.000</button>
      <button type="button" class="amount-chip active" data-deposit="50000">Rp50.000</button>
    </div>

    <div class="week-select-row">
      <label for="deposit-week-select" style="display:block; font-size:13.5px; font-weight:700; margin-bottom:6px;">Untuk Minggu ke:</label>
      <select id="deposit-week-select" name="week_number" class="select-input">
        @for ($w = 1; $w <= config('dompetsehat.savings.total_weeks', 12); $w++)
          <option value="{{ $w }}" {{ $savings['active_display_week'] === $w ? 'selected' : '' }}>
            Minggu {{ $w }} {{ in_array($w, $savings['completed_weeks'], true) ? '(Sudah Selesai)' : ($w === $savings['active_display_week'] ? '(Minggu Aktif)' : '') }}
          </option>
        @endfor
      </select>
    </div>

    <label for="custom-deposit-input" style="display:block; font-size:13.5px; font-weight:700; margin-bottom:6px;">Atau ketik nominal lain (Rp):</label>
    <input type="number" id="custom-deposit-input" name="amount" class="text-input" value="50000" min="{{ config('dompetsehat.savings.min_deposit', 1000) }}" max="{{ config('dompetsehat.savings.max_deposit', 50000000) }}" step="5000" inputmode="numeric" required />

    <div id="deposit-error-box" class="form-alert" style="display:none; margin-top:10px; margin-bottom:0;" role="alert"></div>

    <button type="submit" class="btn btn-primary btn-block" id="btn-confirm-deposit" style="margin-top:16px;">Simpan Setoran &amp; Tambah Bintang ⭐</button>
  </form>
</x-modal>

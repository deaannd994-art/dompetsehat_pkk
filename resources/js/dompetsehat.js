/* ==========================================================================
   DompetSehat PKK — Laravel Frontend Interaction Layer
   Safe DOM updates (no innerHTML with dynamic data), 0ms instant preview
   synced with server formulas, debounced AJAX persistence, & Canvas poster.
   ========================================================================== */

(() => {
  'use strict';

  const cfg = window.__DS_CONFIG__ || {};
  const ctx = window.__DS_CONTEXT__ || {};
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  const fmtNum = new Intl.NumberFormat('id-ID');

  function formatRp(n) {
    const rounded = Math.round(Number(n) || 0);
    if (rounded < 0) return `-Rp${fmtNum.format(Math.abs(rounded))}`;
    return `Rp${fmtNum.format(rounded)}`;
  }

  function formatRpShort(n) {
    const rounded = Math.round(Number(n) || 0);
    const abs = Math.abs(rounded);
    const prefix = rounded < 0 ? '-Rp' : 'Rp';
    if (abs >= 1000000) {
      const decimals = abs % 1000000 === 0 ? 0 : 1;
      const val = (abs / 1000000).toFixed(decimals).replace('.', ',');
      return `${prefix}${val} jt`;
    }
    if (abs >= 1000) {
      return `${prefix}${Math.round(abs / 1000)} rb`;
    }
    return `${prefix}${abs}`;
  }

  function formatDecimalId(val, decimals = 1) {
    const factor = 10 ** decimals;
    const rounded = Math.round(val * factor) / factor;
    if (Number.isInteger(rounded)) return String(rounded);
    return rounded.toFixed(decimals).replace(/\.?0+$/, '').replace('.', ',');
  }

  function slugify(str) {
    return String(str || 'dompetsehat-pkk')
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '') || 'dompetsehat-pkk';
  }

  function setText(id, value) {
    const el = document.getElementById(id);
    if (el) el.textContent = value;
  }

  function clearChildren(el) {
    while (el && el.firstChild) {
      el.removeChild(el.firstChild);
    }
  }

  function makeEl(tag, className, text) {
    const el = document.createElement(tag);
    if (className) el.className = className;
    if (text !== undefined && text !== null) el.textContent = String(text);
    return el;
  }

  // --------------------------------------------------------------------------
  // Toast Helper
  // --------------------------------------------------------------------------
  let toastTimer = null;
  function showToast(msg) {
    const el = document.getElementById('toast');
    if (!el || !msg) return;
    el.textContent = String(msg);
    el.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.classList.remove('show'), 3200);
  }

  // --------------------------------------------------------------------------
  // Safe Fetch Wrapper (handles CSRF, JSON, 419, 422, 429)
  // --------------------------------------------------------------------------
  async function apiRequest(url, options = {}) {
    const headers = Object.assign(
      {
        Accept: 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      options.headers || {}
    );

    if (options.body && typeof options.body === 'object' && !(options.body instanceof FormData)) {
      headers['Content-Type'] = 'application/json';
      options.body = JSON.stringify(options.body);
    }

    const res = await fetch(url, Object.assign({ credentials: 'same-origin' }, options, { headers }));
    let data = {};
    try {
      data = await res.json();
    } catch {
      data = {};
    }

    if (res.status === 419) {
      showToast('⏳ Sesi berakhir. Silakan muat ulang halaman ya, Bu.');
    }

    return { ok: res.ok, status: res.status, data };
  }

  // --------------------------------------------------------------------------
  // Toolbar View Mode Persistence (Responsif | HP 390×844)
  // --------------------------------------------------------------------------
  function applyViewMode(mode, persist = true) {
    if (document.body.classList.contains('showcase-page')) return;

    const normalized = mode === 'mobile' ? 'mobile' : 'responsive';
    document.body.classList.toggle('mode-mobile-frame', normalized === 'mobile');

    document.querySelectorAll('[data-viewmode]').forEach((btn) => {
      if (btn.dataset.viewmode === 'canvas') return;
      btn.classList.toggle('active', btn.dataset.viewmode === normalized);
    });

    if (persist) {
      try {
        localStorage.setItem('ds_viewmode', normalized);
      } catch {
        // Ignore storage errors in private mode
      }
    }
  }

  function initViewMode() {
    if (document.body.classList.contains('showcase-page')) return;

    let saved = 'responsive';
    try {
      saved = localStorage.getItem('ds_viewmode') || 'responsive';
    } catch {
      saved = 'responsive';
    }
    applyViewMode(saved, false);

    document.querySelectorAll('[data-viewmode]').forEach((btn) => {
      if (btn.dataset.viewmode === 'canvas') return;
      btn.addEventListener('click', () => applyViewMode(btn.dataset.viewmode, true));
    });
  }

  // --------------------------------------------------------------------------
  // Modals (Accessible: X, backdrop click, Escape, restore focus)
  // --------------------------------------------------------------------------
  let lastFocusedEl = null;

  function openModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    lastFocusedEl = document.activeElement;
    el.classList.add('open');
    const focusTarget = el.querySelector('button, input, select, [tabindex]:not([tabindex="-1"])');
    if (focusTarget) focusTarget.focus();
  }

  function closeAllModals() {
    const anyOpen = document.querySelectorAll('.modal-backdrop.open').length > 0;
    document.querySelectorAll('.modal-backdrop.open').forEach((m) => m.classList.remove('open'));
    if (anyOpen && lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
      lastFocusedEl.focus();
      lastFocusedEl = null;
    }
  }

  function initModals() {
    document.querySelectorAll('[data-open-modal]').forEach((btn) => {
      btn.addEventListener('click', () => openModal(btn.dataset.openModal));
    });

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
      btn.addEventListener('click', closeAllModals);
    });

    document.querySelectorAll('.modal-backdrop').forEach((bg) => {
      bg.addEventListener('click', (e) => {
        if (e.target === bg) closeAllModals();
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeAllModals();
    });
  }

  // --------------------------------------------------------------------------
  // Auth PIN Toggle
  // --------------------------------------------------------------------------
  function initPinToggles() {
    document.querySelectorAll('[data-toggle-pin]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const inp = document.getElementById(btn.dataset.togglePin);
        if (!inp) return;
        const showing = inp.type === 'text';
        inp.type = showing ? 'password' : 'text';
        btn.setAttribute('aria-label', showing ? 'Tampilkan PIN' : 'Sembunyikan PIN');
      });
    });
  }

  // --------------------------------------------------------------------------
  // Home: Daily Anti-Pinjol Tips Carousel (data from DB)
  // --------------------------------------------------------------------------
  function initTipsCarousel() {
    const card = document.getElementById('tip-card');
    const tips = Array.isArray(window.__DS_TIPS__) ? window.__DS_TIPS__ : [];
    if (!card || tips.length === 0) return;

    let tipIndex = 0;

    function renderTip() {
      const tip = tips[tipIndex];
      setText('tip-tag', tip.tag);
      setText('tip-title', tip.title);
      setText('tip-body', tip.body);

      const dotsWrap = document.getElementById('tip-dots');
      if (!dotsWrap) return;
      clearChildren(dotsWrap);

      tips.forEach((_, idx) => {
        const dot = makeEl('button', `carousel-dot${idx === tipIndex ? ' active' : ''}`);
        dot.type = 'button';
        dot.setAttribute('aria-label', `Tips ${idx + 1}`);
        dot.setAttribute('aria-selected', String(idx === tipIndex));
        dot.addEventListener('click', () => {
          tipIndex = idx;
          renderTip();
        });
        dotsWrap.appendChild(dot);
      });
    }

    document.getElementById('tip-prev')?.addEventListener('click', () => {
      tipIndex = (tipIndex - 1 + tips.length) % tips.length;
      renderTip();
    });
    document.getElementById('tip-next')?.addEventListener('click', () => {
      tipIndex = (tipIndex + 1) % tips.length;
      renderTip();
    });

    renderTip();
  }

  // --------------------------------------------------------------------------
  // Cek Kesehatan Keuangan (0ms instant calc + debounced server save)
  // --------------------------------------------------------------------------
  function computeHealthClient(income, needs, debt) {
    const safeRatio = Number(cfg.debt_safe_ratio ?? 30);
    const dangerRatio = Number(cfg.debt_danger_ratio ?? 40);
    const minSavingRatio = Number(cfg.min_saving_ratio ?? 10);
    const remain = income - needs - debt;
    const needsPct = income > 0 ? Math.round((needs / income) * 100) : 0;
    const debtPct = income > 0 ? Math.round((debt / income) * 100) : 0;
    const remainPct = remain >= 0 ? Math.max(0, 100 - needsPct - debtPct) : 0;
    const suggestedSaving = remain > 0 ? Math.min(100000, Math.max(50000, Math.round(remain * 0.1))) : 0;

    let status = 'sehat';
    let label = 'Sehat';
    let subLabel = 'Keuangan Aman & Terjaga';
    let score = Math.min(96, Math.max(76, Math.round(92 - debtPct * 0.5)));
    let color = '#1B7F5C';
    let pillClass = 'pill-sehat';
    let tintClass = 'card-tint-primary';
    let emoji = '🌿';
    let alertTitle = 'Bagus, Bu! Cicilan Masih di Batas Aman';
    let alertTitleColor = 'var(--primary)';
    let advice = `Alhamdulillah, porsi cicilan masih ${debtPct}% (aman di bawah ${safeRatio}%). Sisihkan ${formatRp(suggestedSaving)} untuk dana darurat PKK ya, Bu!`;
    let alertDesc = `Total cicilan keluarga masih di bawah ${safeRatio}% pemasukan. Sisa uang ${formatRp(remain)} bisa dibagi untuk tabungan darurat PKK dan kebutuhan mendadak.`;
    let showReduceBtn = false;
    let reduceBtnClass = 'btn btn-secondary btn-block';

    if (remain < 0 || debtPct > dangerRatio) {
      status = 'bahaya';
      label = 'Bahaya';
      subLabel = remain < 0 ? 'Pengeluaran Melebihi Pemasukan' : 'Beban Cicilan Sangat Berat';
      score = remain < 0 ? 28 : Math.max(30, 62 - debtPct);
      color = '#C93B3B';
      pillClass = 'pill-bahaya';
      tintClass = 'card-tint-danger';
      emoji = '🚨';
      alertTitle = remain < 0
        ? 'Perhatian Bu! Keuangan Defisit Bulan Ini'
        : `Peringatan! Cicilan (${debtPct}%) Melebihi Batas Aman ${safeRatio}%`;
      alertTitleColor = 'var(--danger)';
      advice = remain < 0
        ? `Keuangan bulan ini kurang ${formatRp(Math.abs(remain))}. Hindari tutup lubang pakai pinjol dan cek langkah ringankan beban sekarang ya, Bu.`
        : `Cicilan sudah ${debtPct}% dari pemasukan (jauh di atas batas aman ${safeRatio}%). Yuk atur ulang cicilan agar dapur keluarga tetap aman.`;
      alertDesc = advice;
      showReduceBtn = true;
      reduceBtnClass = 'btn btn-danger btn-block';
    } else if (debtPct > safeRatio || (income > 0 && remain < income * (minSavingRatio / 100))) {
      status = 'waspada';
      label = 'Waspada';
      subLabel = debtPct > safeRatio ? `Cicilan Lewati Batas Aman ${safeRatio}%` : 'Sisa Tabungan Mulai Tipis';
      score = debtPct > safeRatio ? 58 : 64;
      color = '#D97706';
      pillClass = 'pill-waspada';
      tintClass = 'card-tint-warning';
      emoji = '⚠️';
      alertTitle = debtPct > safeRatio
        ? `Waspada! Cicilan (${debtPct}%) Melewati Batas Aman ${safeRatio}%`
        : 'Waspada, Sisa Dana Darurat Mulai Tipis';
      alertTitleColor = '#B45309';
      advice = debtPct > safeRatio
        ? `Porsi cicilan ${debtPct}% sudah lewat batas aman ${safeRatio}%. Tahan dulu ambil cicilan baru dan lihat tips kurangi beban ya, Bu.`
        : `Sisa uang bulan ini tinggal ${formatRp(remain)}. Coba kurangi belanja non-pokok sedikit agar ada pegangan dana darurat.`;
      alertDesc = advice;
      showReduceBtn = debtPct > safeRatio;
      reduceBtnClass = 'btn btn-secondary btn-block';
    }

    const C = 376.99;
    const totalBase = remain < 0 ? Math.max(1, needs + debt) : Math.max(1, income);
    const needsLen = (needs / totalBase) * C;
    const debtLen = (debt / totalBase) * C;
    const remainLen = remain > 0 ? (remain / totalBase) * C : 0;

    return {
      income, needs, debt, remain, needsPct, debtPct, remainPct,
      status, label, subLabel, score, color, pillClass, tintClass,
      emoji, alertTitle, alertTitleColor, advice, alertDesc,
      showReduceBtn, reduceBtnClass,
      donut: { C, needsLen, debtLen, remainLen, debtOffset: -needsLen, remainOffset: -(needsLen + debtLen) },
    };
  }

  function applyHealthToDom(h) {
    setText('val-income', formatRp(h.income));
    setText('val-needs', formatRp(h.needs));
    setText('val-debt', formatRp(h.debt));

    const dNeeds = document.getElementById('donut-needs');
    const dDebt = document.getElementById('donut-debt');
    const dRemain = document.getElementById('donut-remain');
    if (dNeeds && dDebt && dRemain) {
      dNeeds.setAttribute('stroke-dasharray', `${h.donut.needsLen} ${h.donut.C}`);
      dNeeds.setAttribute('stroke-dashoffset', '0');
      dDebt.setAttribute('stroke-dasharray', `${h.donut.debtLen} ${h.donut.C}`);
      dDebt.setAttribute('stroke-dashoffset', `${h.donut.debtOffset}`);
      dRemain.setAttribute('stroke-dasharray', `${h.donut.remainLen} ${h.donut.C}`);
      dRemain.setAttribute('stroke-dashoffset', `${h.donut.remainOffset}`);
    }

    const centerLbl = document.getElementById('donut-center-label');
    const centerVal = document.getElementById('donut-center-val');
    if (centerLbl && centerVal) {
      centerLbl.textContent = h.remain < 0 ? 'Defisit' : 'Sisa Uang';
      centerVal.textContent = formatRpShort(h.remain);
      centerVal.style.color = h.remain < 0 ? 'var(--danger)' : 'var(--primary)';
    }

    setText('leg-needs-amt', formatRp(h.needs));
    setText('leg-needs-pct', `${h.needsPct}%`);
    setText('leg-debt-amt', formatRp(h.debt));
    setText('leg-debt-pct', `${h.debtPct}%`);

    const legRemTitle = document.getElementById('leg-remain-title');
    const legRemAmt = document.getElementById('leg-remain-amt');
    const legRemPct = document.getElementById('leg-remain-pct');
    const legRemDot = document.getElementById('leg-remain-dot');
    if (legRemTitle && legRemAmt && legRemPct && legRemDot) {
      if (h.remain < 0) {
        legRemTitle.textContent = 'Kekurangan (Defisit)';
        legRemAmt.textContent = formatRp(h.remain);
        legRemAmt.style.color = 'var(--danger)';
        legRemPct.textContent = 'Minus';
        legRemDot.style.background = '#C93B3B';
      } else {
        legRemTitle.textContent = 'Sisa / Bisa Ditabung';
        legRemAmt.textContent = formatRp(h.remain);
        legRemAmt.style.color = 'var(--primary)';
        legRemPct.textContent = `${h.remainPct}%`;
        legRemDot.style.background = '#1B7F5C';
      }
    }

    const resPill = document.getElementById('health-result-pill');
    if (resPill) {
      resPill.className = `pill ${h.pillClass}`;
      resPill.textContent = `● ${h.label}`;
    }

    const ratioBadge = document.getElementById('debt-ratio-badge');
    if (ratioBadge) {
      ratioBadge.textContent = `${h.debtPct}% dari pemasukan`;
      ratioBadge.style.color = h.debtPct > 40 ? 'var(--danger)' : h.debtPct > 30 ? 'var(--warning)' : 'var(--primary)';
    }

    const rulerFill = document.getElementById('debt-ruler-fill');
    if (rulerFill) {
      rulerFill.style.width = `${Math.min(100, h.debtPct)}%`;
      rulerFill.style.background = h.debtPct > 40 ? '#C93B3B' : h.debtPct > 30 ? '#D97706' : '#1B7F5C';
    }

    const alertCard = document.getElementById('health-alert-card');
    if (alertCard) {
      alertCard.classList.remove('card-tint-primary', 'card-tint-warning', 'card-tint-danger');
      alertCard.classList.add(h.tintClass);
    }

    setText('health-alert-emoji', h.emoji);
    const alertTitle = document.getElementById('health-alert-title');
    if (alertTitle) {
      alertTitle.textContent = h.alertTitle;
      alertTitle.style.color = h.alertTitleColor;
    }
    setText('health-alert-desc', h.alertDesc);

    const reduceBtn = document.getElementById('btn-reduce-burden');
    if (reduceBtn) {
      reduceBtn.style.display = h.showReduceBtn ? 'inline-flex' : 'none';
      reduceBtn.className = h.reduceBtnClass;
    }
  }

  function initFinancialHealth() {
    const inpIncome = document.getElementById('input-income');
    const inpNeeds = document.getElementById('input-needs');
    const inpDebt = document.getElementById('input-debt');
    const form = document.getElementById('health-form');
    if (!inpIncome || !inpNeeds || !inpDebt || !form) return;

    let saveTimer = null;
    function saveToServer() {
      clearTimeout(saveTimer);
      saveTimer = setTimeout(async () => {
        setText('health-save-status', 'Menyimpan...');
        const { ok, data } = await apiRequest(form.action, {
          method: 'POST',
          body: {
            income: Number(inpIncome.value),
            needs: Number(inpNeeds.value),
            debt: Number(inpDebt.value),
          },
        });
        if (ok && data.health) {
          setText('health-save-status', data.saved_to === 'database' ? '✓ Tersimpan' : '✓ Tersimpan di sesi tamu');
        } else {
          setText('health-save-status', 'Gagal menyimpan');
        }
      }, 250);
    }

    function updateNow() {
      const h = computeHealthClient(Number(inpIncome.value), Number(inpNeeds.value), Number(inpDebt.value));
      applyHealthToDom(h);
      saveToServer();
    }

    function clearPresets() {
      document.querySelectorAll('[data-health-preset]').forEach((c) => c.classList.remove('active'));
    }

    [inpIncome, inpNeeds, inpDebt].forEach((inp) => {
      inp.addEventListener('input', () => {
        clearPresets();
        updateNow();
      });
    });

    const presets = {
      sehat: { income: 4500000, needs: 2700000, debt: 900000 },
      waspada: { income: 4000000, needs: 2300000, debt: 1400000 },
      bahaya: { income: 4000000, needs: 2400000, debt: 2000000 },
    };

    document.querySelectorAll('[data-health-preset]').forEach((chip) => {
      chip.addEventListener('click', () => {
        const p = presets[chip.dataset.healthPreset];
        if (!p) return;
        inpIncome.value = String(p.income);
        inpNeeds.value = String(p.needs);
        inpDebt.value = String(p.debt);
        clearPresets();
        chip.classList.add('active');
        updateNow();
      });
    });
  }

  // --------------------------------------------------------------------------
  // Simulasi Jebakan Pinjol (0ms exact normalized bar + debounced server save)
  // --------------------------------------------------------------------------
  function normalizeSegmentsClient(principal, admin, interest, total) {
    if (total <= 0) return { principalPct: 100, adminPct: 0, interestPct: 0 };

    const raw = [
      { key: 'principalPct', val: (principal / total) * 100, amt: principal },
      { key: 'adminPct', val: (admin / total) * 100, amt: admin },
      { key: 'interestPct', val: (interest / total) * 100, amt: interest },
    ];

    const out = {};
    let sum = 0;
    raw.forEach((item) => {
      const f = Math.floor(item.val);
      out[item.key] = f;
      item.rem = item.val - f;
      sum += f;
    });

    let leftover = 100 - sum;
    [...raw].sort((a, b) => b.rem - a.rem).forEach((item) => {
      if (leftover > 0) {
        out[item.key] += 1;
        leftover -= 1;
      }
    });

    raw.forEach((item) => {
      if (item.amt > 0 && out[item.key] === 0) {
        const largest = Object.keys(out).reduce((a, b) => (out[a] >= out[b] ? a : b));
        if (out[largest] > 1) {
          out[item.key] = 1;
          out[largest] -= 1;
        }
      }
    });

    return out;
  }

  function computeSimulationClient(amount, months, type) {
    const rates = cfg.loan_rates || {};
    const impact = cfg.impact || {};
    const r = rates[type] || rates.ilegal;

    let adminCut = Math.round((Number(r.admin_flat || 0)) + amount * Number(r.admin_rate || 0));
    adminCut = Math.min(adminCut, amount);

    const rawInterest = Math.round(amount * Number(r.monthly_rate || 0) * months);
    const interest = r.cap_total_cost
      ? Math.min(rawInterest, Math.max(0, amount - adminCut))
      : rawInterest;

    const netReceived = Math.max(0, amount - adminCut);
    const totalRepay = amount + interest;
    const evaporated = adminCut + interest;
    const evaporatedPct = netReceived > 0 ? Math.round((evaporated / netReceived) * 100) : 0;
    const monthlyPay = Math.round(totalRepay / months);

    const ricePrice = Math.max(1, Number(impact.rice_price_per_kg || 15000));
    const schoolPerMonth = Math.max(1, Number(impact.school_allowance_per_month || 450000));
    const schoolPerDay = Math.max(1, Number(impact.school_allowance_per_day || 15000));

    const riceKg = Math.max(1, Math.round(evaporated / ricePrice));
    const schoolMonths = evaporated / schoolPerMonth;
    const schoolText = schoolMonths < 0.7
      ? `${Math.max(2, Math.round(evaporated / schoolPerDay))} hari`
      : `${formatDecimalId(schoolMonths, 1)} bulan`;

    const leftHeightPct = totalRepay > 0 ? Math.max(18, Math.min(96, Math.round((netReceived / totalRepay) * 100))) : 100;
    const segments = normalizeSegmentsClient(netReceived, adminCut, interest, totalRepay);

    return {
      amount, months, type, adminCut, interest, netReceived, totalRepay,
      evaporated, evaporatedPct, monthlyPay, riceKg, schoolText,
      badgeText: r.badge_text, badgeClass: r.badge_class, boxTone: r.box_tone,
      leftHeightPct, segments,
    };
  }

  function applySimulationToDom(s) {
    setText('sim-amount-val', formatRp(s.amount));
    setText('sim-months-val', `${s.months} Bulan`);

    document.querySelectorAll('.loan-type-card').forEach((card) => {
      const isActive = card.dataset.loantype === s.type;
      card.classList.toggle('active', isActive);
      card.setAttribute('aria-checked', String(isActive));
    });

    setText('sim-admin-cut', `- ${formatRp(s.adminCut)}`);
    setText('sim-net-received', formatRp(s.netReceived));
    setText('sim-monthly-pay', `${formatRp(s.monthlyPay)} / bln`);

    const badge = document.getElementById('sim-mode-badge');
    if (badge) {
      badge.className = `pill ${s.badgeClass}`;
      badge.textContent = s.badgeText;
    }

    setText('bar-received-txt', formatRp(s.netReceived));
    const barTotalTxt = document.getElementById('bar-total-txt');
    if (barTotalTxt) {
      barTotalTxt.textContent = formatRp(s.totalRepay);
      barTotalTxt.style.color = s.boxTone === 'danger' ? 'var(--danger)' : s.boxTone === 'warn' ? '#B45309' : 'var(--primary)';
    }

    const barRec = document.getElementById('bar-received');
    const barTot = document.getElementById('bar-total');
    if (barRec) barRec.style.height = `${s.leftHeightPct}%`;
    if (barTot) barTot.style.height = '100%';

    const segPrincipal = document.getElementById('seg-principal');
    const segAdmin = document.getElementById('seg-admin');
    const segInterest = document.getElementById('seg-interest');
    if (segPrincipal && segAdmin && segInterest) {
      segPrincipal.style.height = `${s.segments.principalPct}%`;
      segPrincipal.textContent = s.segments.principalPct >= 14 ? 'Pokok' : '';
      segAdmin.style.height = `${s.segments.adminPct}%`;
      segAdmin.textContent = s.segments.adminPct >= 10 ? 'Admin' : '';
      segInterest.style.height = `${s.segments.interestPct}%`;
      segInterest.textContent = s.segments.interestPct >= 12 ? 'Bunga' : '';
    }

    const evBox = document.getElementById('sim-evaporated-box');
    if (evBox) evBox.className = `evaporated-box ${s.boxTone}`;

    const evVal = document.getElementById('sim-evaporated-val');
    if (evVal) {
      evVal.textContent = formatRp(s.evaporated);
      evVal.style.color = s.boxTone === 'danger' ? 'var(--danger)' : s.boxTone === 'warn' ? '#B45309' : 'var(--primary)';
    }

    const evPct = document.getElementById('sim-evaporated-pct');
    if (evPct) {
      evPct.className = `pill ${s.badgeClass}`;
      evPct.textContent = `+${s.evaporatedPct}%`;
    }

    const sentence = document.getElementById('sim-impact-sentence');
    if (sentence) {
      clearChildren(sentence);
      sentence.appendChild(document.createTextNode('Bunga & potongan '));
      sentence.appendChild(makeEl('strong', '', formatRp(s.evaporated)));
      sentence.appendChild(document.createTextNode(' ini setara dengan '));
      sentence.appendChild(makeEl('strong', '', `~${s.riceKg} kg beras`));
      sentence.appendChild(document.createTextNode(' atau uang saku anak sekolah selama '));
      sentence.appendChild(makeEl('strong', '', s.schoolText));
      sentence.appendChild(document.createTextNode('!'));
    }

    setText('impact-rice', `~${s.riceKg} kg`);
    setText('impact-school', s.schoolText);

    const illegalCard = document.getElementById('illegal-warning-card');
    const safeCard = document.getElementById('safe-loan-card');
    if (illegalCard && safeCard) {
      if (s.type === 'ilegal') {
        illegalCard.style.display = 'block';
        safeCard.style.display = 'none';
      } else {
        illegalCard.style.display = 'none';
        safeCard.style.display = 'block';
        if (s.type === 'koperasi') {
          safeCard.className = 'card card-tint-primary';
          setText('safe-loan-emoji', '🤝');
          const title = document.getElementById('safe-loan-title');
          if (title) {
            title.style.color = 'var(--primary)';
            title.textContent = 'Pilihan Paling Ringan & Transparan';
          }
          setText('safe-loan-desc', `Di Koperasi PKK/Cicilan Aman, uang yang menguap hanya ${formatRp(s.evaporated)}. Jauh lebih tenang dibanding pinjol berbunga harian!`);
        } else {
          safeCard.className = 'card card-tint-warning';
          setText('safe-loan-emoji', '📋');
          const title = document.getElementById('safe-loan-title');
          if (title) {
            title.style.color = '#B45309';
            title.textContent = 'Pinjol Legal Tetap Perlu Hati-Hati, Bu';
          }
          setText('safe-loan-desc', `Meskipun terdaftar OJK dan tidak meneror kontak, bunga pinjol legal tetap cukup tinggi (${formatRp(s.evaporated)}). Gunakan hanya jika benar-benar darurat dan pastikan sanggup bayar tepat waktu.`);
        }
      }
    }
  }

  function initLoanSimulation() {
    const inpAmount = document.getElementById('sim-amount');
    const inpMonths = document.getElementById('sim-months');
    const inpType = document.getElementById('sim-type-hidden');
    const form = document.getElementById('sim-form');
    if (!inpAmount || !inpMonths || !inpType || !form) return;

    let saveTimer = null;
    function saveToServer() {
      clearTimeout(saveTimer);
      saveTimer = setTimeout(async () => {
        setText('sim-save-status', 'Menyimpan...');
        const { ok, data } = await apiRequest(form.action, {
          method: 'POST',
          body: {
            amount: Number(inpAmount.value),
            months: Number(inpMonths.value),
            loan_type: inpType.value,
          },
        });
        if (ok && data.simulation) {
          setText('sim-save-status', data.saved_to === 'database' ? '✓ Tersimpan' : '✓ Tersimpan di sesi tamu');
        } else {
          setText('sim-save-status', 'Gagal menyimpan');
        }
      }, 250);
    }

    function updateNow() {
      const s = computeSimulationClient(Number(inpAmount.value), Number(inpMonths.value), inpType.value);
      applySimulationToDom(s);
      saveToServer();
    }

    inpAmount.addEventListener('input', updateNow);
    inpMonths.addEventListener('input', updateNow);
    document.querySelectorAll('.loan-type-card').forEach((card) => {
      card.addEventListener('click', () => {
        inpType.value = card.dataset.loantype;
        updateNow();
      });
    });
  }

  // --------------------------------------------------------------------------
  // OJK Legalitas Checker Modal (Safe Parameterized DB Lookup)
  // --------------------------------------------------------------------------
  function initOjkChecker() {
    const btn = document.getElementById('btn-run-ojk-check');
    const input = document.getElementById('ojk-check-input');
    const box = document.getElementById('ojk-check-result');
    if (!btn || !input || !box) return;

    const endpoint = btn.dataset.endpoint;

    async function runCheck() {
      const q = input.value.trim();
      box.className = 'ojk-result-box';
      clearChildren(box);
      box.appendChild(document.createTextNode('Mengecek referensi...'));

      const { ok, data } = await apiRequest(`${endpoint}?q=${encodeURIComponent(q)}`, { method: 'GET' });
      clearChildren(box);

      if (!ok) {
        box.className = 'ojk-result-box is-warn';
        box.appendChild(document.createTextNode(data.message || 'Gagal mengecek. Silakan coba beberapa saat lagi.'));
        return;
      }

      if (data.status === 'resmi') {
        box.className = 'ojk-result-box is-safe';
      } else if (data.status === 'tidak_terdaftar') {
        box.className = 'ojk-result-box is-danger';
      } else {
        box.className = 'ojk-result-box is-warn';
      }

      const strong = makeEl('strong', '', data.title || 'Hasil Pengecekan');
      box.appendChild(strong);
      box.appendChild(document.createElement('br'));
      box.appendChild(document.createTextNode(data.message || ''));

      if (data.disclaimer) {
        const small = makeEl('div', '', data.disclaimer);
        small.style.fontSize = '12px';
        small.style.marginTop = '6px';
        small.style.opacity = '0.9';
        box.appendChild(small);
      }
    }

    btn.addEventListener('click', runCheck);
    input.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        runCheck();
      }
    });
  }

  // --------------------------------------------------------------------------
  // Savings Sync Helper (Home + Nabung PKK + WA Modal + Poster)
  // --------------------------------------------------------------------------
  function syncSavingsToDom(s, popWeek = null) {
    if (!s) return;
    window.__DS_SAVINGS__ = s;

    // Home weekly progress card
    setText('home-saved-amount', s.formatted?.saved_current_week || formatRp(s.saved_current_week));
    setText('home-weekly-target', `/ ${s.formatted?.weekly_target || formatRp(s.weekly_target)}`);
    const bar = document.getElementById('home-weekly-bar');
    if (bar) bar.style.width = `${s.weekly_pct}%`;
    setText('home-weekly-pct', s.weekly_pct >= 100 ? '🎉 Target minggu ini tercapai!' : `${s.weekly_pct}% tercapai minggu ini`);
    setText('home-weekly-rem', s.weekly_remaining === 0 ? `Hebat, ${s.user_name}!` : `Kurang ${s.formatted?.weekly_remaining || formatRp(s.weekly_remaining)} lagi`);
    setText('home-streak-pill', `🔥 ${s.streak_count} Minggu Berturut-turut`);

    // Community Hero Card
    setText('community-total-txt', s.formatted?.community_total || formatRp(s.community.total));
    setText('community-pct-txt', `${s.community.pct}%`);
    setText('community-members-txt', `👥 ${s.community.active_members} Ibu Aktif`);
    const commBar = document.getElementById('community-progress-bar');
    if (commBar) commBar.style.width = `${s.community.pct}%`;

    // Stars
    setText('stars-counter', `⭐ ${s.stars} Bintang`);

    // WA Modal preview
    setText('wa-weeks-count', `${s.streak_count} Minggu`);
    setText('wa-community-pct', `${s.community.pct}%`);

    // Leaderboard (strictly privacy-safe — no personal amounts)
    const lbWrap = document.getElementById('leaderboard-list');
    if (lbWrap && Array.isArray(s.leaderboard)) {
      clearChildren(lbWrap);
      s.leaderboard.forEach((row) => {
        const div = makeEl('div', `community-row${row.is_mine ? ' is-mine' : ''}`);
        const left = makeEl('div', '');
        left.style.display = 'flex';
        left.style.alignItems = 'center';
        left.style.gap = '10px';

        const rankCircle = makeEl('div', `rank-circle rank-${Math.min(4, row.rank)}`, row.medal);
        const textWrap = makeEl('div', '');
        const titleEl = makeEl('strong', '', `${row.name}${row.is_mine ? ' (Grup Ibu)' : ''}`);
        titleEl.style.fontSize = '14.5px';
        titleEl.style.display = 'block';
        const subEl = makeEl('span', '', `${row.active_members} Ibu kompak • ${row.pct}% target`);
        subEl.style.fontSize = '12.5px';
        subEl.style.color = 'var(--text-secondary)';
        textWrap.appendChild(titleEl);
        textWrap.appendChild(subEl);

        left.appendChild(rankCircle);
        left.appendChild(textWrap);

        const badge = makeEl('span', `pill ${row.badge_class}`, row.badge_label);
        div.appendChild(left);
        div.appendChild(badge);
        lbWrap.appendChild(div);
      });
    }

    // 12-week calendar
    const grid = document.getElementById('week-grid');
    if (grid && Array.isArray(s.weeks_calendar)) {
      clearChildren(grid);
      const toggleBase = grid.dataset.toggleBaseUrl;
      s.weeks_calendar.forEach((w) => {
        const btn = makeEl('button', `week-tile ${w.tile_class}${popWeek === w.week_number ? ' pop' : ''}`);
        btn.type = 'button';
        btn.dataset.week = String(w.week_number);
        btn.setAttribute('aria-pressed', String(w.is_completed));
        btn.appendChild(makeEl('span', 'week-num', `Mgg ${w.week_number}`));
        btn.appendChild(makeEl('span', 'week-icon', w.is_completed ? '✓' : w.is_current ? '★' : String(w.week_number)));
        btn.appendChild(makeEl('span', 'week-coin', w.is_completed ? '+50 ⭐' : w.is_current ? 'Minggu ini' : 'Target'));
        btn.addEventListener('click', () => handleToggleWeek(toggleBase, w.week_number));
        grid.appendChild(btn);
      });
    }

    // Badges
    const badgesGrid = document.getElementById('badges-grid');
    if (badgesGrid && Array.isArray(s.badges)) {
      clearChildren(badgesGrid);
      setText('badge-count-pill', `${s.unlocked_count} / ${s.total_badges} Terbuka`);
      s.badges.forEach((b) => {
        const card = makeEl('div', `badge-card ${b.unlocked ? 'unlocked' : 'locked'}`);
        const medal = makeEl('div', 'badge-medal', b.emoji);
        medal.setAttribute('aria-hidden', 'true');
        card.appendChild(medal);
        card.appendChild(makeEl('div', 'badge-name', b.name));
        card.appendChild(makeEl('div', 'badge-desc', b.desc));
        const pill = makeEl('span', `pill ${b.unlocked ? 'pill-sehat' : 'pill-neutral'}`, b.unlocked ? '✓ Terbuka' : '🔒 Terkunci');
        pill.style.fontSize = '11px';
        pill.style.marginTop = '2px';
        card.appendChild(pill);
        badgesGrid.appendChild(card);
      });
    }

    // Sync deposit modal selected week default to active week
    const weekSelect = document.getElementById('deposit-week-select');
    if (weekSelect && s.active_display_week) {
      weekSelect.value = String(s.active_display_week);
    }
  }

  async function handleToggleWeek(baseUrl, weekNumber) {
    if (!baseUrl) return;
    const url = baseUrl.replace('__WEEK__', String(weekNumber));
    const { ok, data } = await apiRequest(url, { method: 'PATCH' });
    if (ok && data.savings) {
      syncSavingsToDom(data.savings, weekNumber);
      showToast(data.message);
    } else {
      showToast(data.message || 'Gagal memperbarui status minggu.');
    }
  }

  function initSavingsActions() {
    // Bind initial SSR week tiles
    const grid = document.getElementById('week-grid');
    if (grid) {
      const toggleBase = grid.dataset.toggleBaseUrl;
      grid.querySelectorAll('[data-week]').forEach((btn) => {
        btn.addEventListener('click', () => handleToggleWeek(toggleBase, Number(btn.dataset.week)));
      });
    }

    // Deposit modal chips & submit
    const form = document.getElementById('deposit-form');
    const amountInput = document.getElementById('custom-deposit-input');
    const weekSelect = document.getElementById('deposit-week-select');
    const errBox = document.getElementById('deposit-error-box');

    document.querySelectorAll('[data-deposit]').forEach((chip) => {
      chip.addEventListener('click', () => {
        document.querySelectorAll('[data-deposit]').forEach((c) => c.classList.remove('active'));
        chip.classList.add('active');
        if (amountInput) amountInput.value = chip.dataset.deposit;
        if (errBox) errBox.style.display = 'none';
      });
    });

    if (form && amountInput) {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (errBox) errBox.style.display = 'none';

        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        const payload = {
          amount: amountInput.value === '' ? null : Number(amountInput.value),
          week_number: weekSelect ? Number(weekSelect.value) : null,
        };

        const { ok, data } = await apiRequest(form.action, {
          method: 'POST',
          body: payload,
        });

        if (submitBtn) submitBtn.disabled = false;

        if (!ok) {
          const msg = data?.errors?.amount?.[0]
            || data?.errors?.week_number?.[0]
            || data?.message
            || 'Nominal setoran belum valid. Minimal Rp1.000.';
          if (errBox) {
            errBox.textContent = msg;
            errBox.style.display = 'block';
          } else {
            showToast(msg);
          }
          return;
        }

        if (data.savings) {
          syncSavingsToDom(data.savings, data.week_number);
        }
        closeAllModals();
        showToast(data.message);
      });
    }

    // Design System demo slider
    const dsSlider = document.getElementById('ds-demo-slider');
    if (dsSlider) {
      dsSlider.addEventListener('input', (e) => {
        setText('ds-slider-val', formatRp(Number(e.target.value)));
      });
    }
  }

  // --------------------------------------------------------------------------
  // WhatsApp Share & Dynamic 1080x1080 Poster PNG Generator
  // --------------------------------------------------------------------------
  function roundRect(c, x, y, w, h, r) {
    c.beginPath();
    c.moveTo(x + r, y);
    c.arcTo(x + w, y, x + w, y + h, r);
    c.arcTo(x + w, y + h, x, y + h, r);
    c.arcTo(x, y + h, x, y, r);
    c.arcTo(x, y, x + w, y, r);
    c.closePath();
  }

  function wrapCanvasText(c, text, maxWidth) {
    const words = String(text).split(/\s+/);
    const lines = [];
    let current = '';
    words.forEach((word) => {
      const test = current ? `${current} ${word}` : word;
      if (c.measureText(test).width > maxWidth && current) {
        lines.push(current);
        current = word;
      } else {
        current = test;
      }
    });
    if (current) lines.push(current);
    return lines;
  }

  async function notifyShareWa(baseToast) {
    const url = ctx.shareWaUrl;
    if (!url) {
      showToast(baseToast);
      return;
    }

    const { ok, data } = await apiRequest(url, { method: 'POST' });
    if (ok && data.savings) {
      syncSavingsToDom(data.savings);
      showToast(data.newly_unlocked ? `${baseToast} ${data.message}` : baseToast);
    } else {
      showToast(baseToast);
    }
  }

  async function downloadWhatsAppPoster() {
    const s = window.__DS_SAVINGS__ || {};
    const userName = s.user_name || ctx.displayName || 'Ibu';
    const groupName = s.community?.name || ctx.groupName || 'PKK Desa Panongan';
    const streak = Number(s.streak_count ?? 0);
    const commPct = `${s.community?.pct ?? 0}%`;
    const groupTag = s.group_tag || slugify(groupName).replace(/-/g, '');

    if (document.fonts && document.fonts.ready) {
      try {
        await document.fonts.ready;
      } catch {
        // Fallback silently to system sans-serif
      }
    }

    const canvas = document.createElement('canvas');
    canvas.width = 1080;
    canvas.height = 1080;
    const c = canvas.getContext('2d');

    const grad = c.createLinearGradient(0, 0, 1080, 1080);
    grad.addColorStop(0, '#1B7F5C');
    grad.addColorStop(1, '#10543C');
    c.fillStyle = grad;
    c.fillRect(0, 0, 1080, 1080);

    c.fillStyle = 'rgba(232, 155, 45, 0.22)';
    c.beginPath();
    c.arc(930, 140, 220, 0, Math.PI * 2);
    c.fill();

    c.fillStyle = 'rgba(255, 255, 255, 0.08)';
    c.beginPath();
    c.arc(140, 960, 260, 0, Math.PI * 2);
    c.fill();

    c.fillStyle = '#FFFFFF';
    roundRect(c, 84, 150, 912, 780, 44);
    c.fill();

    const pillLabel = `🌿 DompetSehat PKK • ${groupName}`;
    c.font = '700 26px "Plus Jakarta Sans", sans-serif';
    const pillW = Math.min(800, c.measureText(pillLabel).width + 68);
    c.fillStyle = '#E5F4EE';
    roundRect(c, 140, 208, pillW, 62, 31);
    c.fill();
    c.fillStyle = '#1B7F5C';
    c.fillText(pillLabel, 174, 248);

    c.fillStyle = '#1E2926';
    c.font = '800 50px "Plus Jakarta Sans", sans-serif';
    const headlineLines = wrapCanvasText(c, `Alhamdulillah! ${userName}`, 800);
    let y = 356;
    headlineLines.slice(0, 2).forEach((line) => {
      c.fillText(line, 140, y);
      y += 66;
    });
    c.fillText(`Sudah Konsisten ${streak} Minggu`, 140, y);
    y += 66;
    c.fillStyle = '#1B7F5C';
    c.fillText('Menabung Bersama PKK 🔥', 140, y);

    c.fillStyle = '#5B6B66';
    c.font = '500 31px "Plus Jakarta Sans", sans-serif';
    const bodyText = `Target Dana Darurat ${groupName} kini sudah mencapai ${commPct}! Yuk ibu-ibu ikut nabung sesuai kemampuan masing-masing.`;
    const bodyLines = wrapCanvasText(c, bodyText, 790);
    let bodyY = Math.max(590, y + 72);
    bodyLines.slice(0, 3).forEach((line) => {
      c.fillText(line, 140, bodyY);
      bodyY += 46;
    });

    c.fillStyle = '#FEF5E6';
    roundRect(c, 140, 748, 800, 118, 26);
    c.fill();
    c.fillStyle = '#A66509';
    c.font = '700 29px "Plus Jakarta Sans", sans-serif';
    c.fillText('🔒 Privasi Terjaga — Nominal pribadi dirahasiakan', 176, 799);
    c.font = '600 25px "Plus Jakarta Sans", sans-serif';
    c.fillText(`#KeluargaTenang #BebasPinjol #${groupTag}`, 176, 840);

    const link = document.createElement('a');
    link.download = `poster-nabung-${slugify(groupName)}.png`;
    link.href = canvas.toDataURL('image/png');
    link.click();

    await notifyShareWa('🖼️ Poster WhatsApp berhasil diunduh!');
  }

  function initWhatsAppActions() {
    document.getElementById('btn-share-wa-link')?.addEventListener('click', async () => {
      const s = window.__DS_SAVINGS__ || {};
      const text = s.wa_text || 'Yuk semangat menabung bebas pinjol bersama DompetSehat PKK!';
      window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank', 'noopener,noreferrer');
      await notifyShareWa('📲 Membuka WhatsApp...');
    });

    document.getElementById('btn-copy-wa-text')?.addEventListener('click', async () => {
      const s = window.__DS_SAVINGS__ || {};
      const text = s.wa_text || 'Yuk semangat menabung bebas pinjol bersama DompetSehat PKK!';
      try {
        if (navigator.clipboard && navigator.clipboard.writeText) {
          await navigator.clipboard.writeText(text);
          await notifyShareWa('📋 Teks ajakan berhasil disalin!');
          return;
        }
      } catch {
        // Fallback notice below
      }
      await notifyShareWa('📋 Teks siap dibagikan ke grup WA!');
    });

    document.getElementById('btn-download-poster')?.addEventListener('click', downloadWhatsAppPoster);
  }

  // --------------------------------------------------------------------------
  // Boot
  // --------------------------------------------------------------------------
  document.addEventListener('DOMContentLoaded', () => {
    initViewMode();
    initModals();
    initPinToggles();
    initTipsCarousel();
    initFinancialHealth();
    initLoanSimulation();
    initOjkChecker();
    initSavingsActions();
    initWhatsAppActions();

    const flash = document.body.dataset.flashToast;
    if (flash) {
      showToast(flash);
    }
  });
})();

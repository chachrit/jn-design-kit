/*!
 * portal-ui.js — JS กลางของ Webportal Design Kit
 * เวอร์ชัน 1.3 (9 ธ.ค. 2569) · ห้ามแก้ในระบบลูก (แก้ที่ต้นฉบับแล้วแจกใหม่)
 * โหลดท้าย <body>:  <script src="assets/js/portal-ui.js"></script>
 *
 * มีให้: toggleSubmenu(btn), openMobileSidebar(), closeMobileSidebar(),
 *        openModal(id), closeModal(id), confirmDialog({...}), showToast(msg, icon, cls),
 *        portalReducedMotion(), countUp(el, to, {...})  (v1.3 ข้อ 2.6)
 */
(function () {
  'use strict';

  /* ───────── Sidebar ───────── */
  // ใช้กับปุ่ม group: <button onclick="toggleSubmenu(this)"> … <span class="submenu-icon">expand_more</span></button><div class="… hidden">เมนูย่อย</div>
  window.toggleSubmenu = function (btn) {
    var sub = btn.nextElementSibling;
    if (!sub) return;
    var open = sub.classList.contains('hidden');
    sub.classList.toggle('hidden', !open);
    sub.classList.toggle('flex', open);
    var icon = btn.querySelector('.submenu-icon');
    if (icon) icon.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  };

  function overlay() {
    var o = document.getElementById('sidebar-overlay');
    if (!o) {
      o = document.createElement('div');
      o.id = 'sidebar-overlay';
      o.addEventListener('click', function () { window.closeMobileSidebar(); });
      document.body.insertBefore(o, document.body.firstChild);
    }
    return o;
  }

  window.openMobileSidebar = function () {
    var s = document.getElementById('sidebar-drawer');
    if (!s) return;
    var o = overlay();
    s.classList.remove('hidden');
    s.classList.add('flex');
    requestAnimationFrame(function () {
      s.classList.add('open');
      o.classList.add('open');
      document.body.classList.add('sidebar-open');
    });
  };

  window.closeMobileSidebar = function () {
    var s = document.getElementById('sidebar-drawer');
    if (!s) return;
    s.classList.remove('open');
    overlay().classList.remove('open');
    document.body.classList.remove('sidebar-open');
    setTimeout(function () {
      if (window.innerWidth < 1024) { s.classList.add('hidden'); s.classList.remove('flex'); }
    }, 260);
  };

  window.addEventListener('resize', function () {
    var s = document.getElementById('sidebar-drawer');
    if (!s) return;
    if (window.innerWidth >= 1024) {
      s.classList.remove('hidden', 'open');
      s.classList.add('flex');
      document.body.classList.remove('sidebar-open');
      overlay().classList.remove('open');
    } else if (!s.classList.contains('open')) {
      s.classList.add('hidden');
      s.classList.remove('flex');
    }
  });

  /* ───────── Modal ───────── */
  // id ต้องลงท้ายด้วย Modal · ใส่ data-keep ถ้าไม่ต้องการให้คลิกพื้นหลังแล้วปิด
  window.openModal = function (id) {
    var m = document.getElementById(id);
    if (!m) return;
    m.classList.remove('hidden');
    m.classList.add('flex');
    var f = m.querySelector('input:not([type=hidden]),select,textarea,button');
    if (f) setTimeout(function () { f.focus(); }, 50);
  };
  window.closeModal = function (id) {
    var m = document.getElementById(id);
    if (!m) return;
    m.classList.add('hidden');
    m.classList.remove('flex');
  };
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    document.querySelectorAll('[id$="Modal"].flex').forEach(function (m) {
      if (m.id !== 'confirmModal') window.closeModal(m.id);
    });
  });
  document.addEventListener('click', function (e) {
    var m = e.target;
    if (m.id && m.id.slice(-5) === 'Modal' && m.id !== 'confirmModal' &&
        m.classList.contains('flex') && !m.hasAttribute('data-keep')) {
      window.closeModal(m.id);
    }
  });

  /* ───────── Motion (ข้อ 2.6) ───────── */
  // portal.css ปิด animation ของ CSS ให้แล้ว ส่วนนี้คุม animation ที่ทำด้วย JS
  var rmq = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
  window.portalReducedMotion = function () { return !!(rmq && rmq.matches); };
  // Chart.js ที่โหลดก่อนไฟล์นี้ (ใน <head>): ปิด animation ให้ผู้ที่ตั้งค่าลดการเคลื่อนไหว
  if (window.Chart && window.Chart.defaults && window.portalReducedMotion()) {
    window.Chart.defaults.animation = false;
  }
  // ตัวเลขนับขึ้นในการ์ด KPI: ครั้งเดียว ไม่เกิน 600ms ผู้ที่ตั้งค่าลดการเคลื่อนไหวเห็นค่าสุดท้ายทันที
  // ใช้: countUp(el, 845200)  หรือ  countUp(el, 12.5, { format: function (v) { return v.toFixed(1) + ' ลบ.'; } })
  window.countUp = function (el, to, opt) {
    if (!el) return;
    opt = opt || {};
    var fmt = opt.format || function (v) { return Math.round(v).toLocaleString('th-TH'); };
    var from = Number(opt.from) || 0;
    var dur = Math.min(Number(opt.duration) || 600, 600);
    if (window.portalReducedMotion() || !window.requestAnimationFrame) { el.textContent = fmt(to); return; }
    var t0 = null;
    function step(t) {
      if (t0 === null) t0 = t;
      var p = Math.min((t - t0) / dur, 1);
      el.textContent = fmt(from + (to - from) * (1 - Math.pow(1 - p, 3)));
      if (p < 1) window.requestAnimationFrame(step);
    }
    window.requestAnimationFrame(step);
  };

  /* ───────── Confirm (แทน confirm()) ───────── */
  // ไม่ต้องวาง markup เอง ถ้าไม่มี #confirmModal ในหน้า ไฟล์นี้สร้างให้
  var CONFIRM_HTML =
    '<div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-xl border border-black/[0.06] dark:border-white/5 w-full max-w-sm p-6 text-center" role="alertdialog" aria-modal="true" aria-labelledby="confirmTitle">' +
      '<span id="confirmIcon" class="size-12 mx-auto mb-3 rounded-full flex items-center justify-center bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400"><span class="material-symbols-outlined">delete</span></span>' +
      '<h3 id="confirmTitle" class="text-lg font-bold text-primary dark:text-white">ยืนยัน</h3>' +
      '<p id="confirmText" class="text-sm text-primary/70 dark:text-white/70 mt-1"></p>' +
      '<div class="mt-6 grid grid-cols-2 gap-2">' +
        '<button type="button" id="confirmNo" class="h-10 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-sm font-semibold text-primary dark:text-white hover:bg-neutral-50 dark:hover:bg-neutral-800">ยกเลิก</button>' +
        '<button type="button" id="confirmYes" class="h-10 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700">ยืนยัน</button>' +
      '</div>' +
    '</div>';

  function confirmEl() {
    var m = document.getElementById('confirmModal');
    if (!m) {
      m = document.createElement('div');
      m.id = 'confirmModal';
      m.className = 'fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/50';
      m.innerHTML = CONFIRM_HTML;
      document.body.appendChild(m);
    }
    return m;
  }

  // ใช้: if (await confirmDialog({ title: 'ลบคำขอ #1091?', text: 'ลบแล้วกู้คืนไม่ได้', okText: 'ลบ' })) { ... }
  //      danger:false = ปุ่มยืนยันสี primary + ไอคอน warning สีเหลือง
  window.confirmDialog = function (opt) {
    opt = opt || {};
    var en = /^en/i.test(document.documentElement.lang || '');   // ข้อความเริ่มต้นตาม <html lang>
    var danger = opt.danger !== false;
    var m = confirmEl();
    var ic = document.getElementById('confirmIcon');
    var yes = document.getElementById('confirmYes');
    var no = document.getElementById('confirmNo');
    document.getElementById('confirmTitle').textContent = opt.title || (en ? 'Confirm' : 'ยืนยัน');
    document.getElementById('confirmText').textContent = opt.text || '';
    yes.textContent = opt.okText || (en ? 'Confirm' : 'ยืนยัน');
    no.textContent = opt.cancelText || (en ? 'Cancel' : 'ยกเลิก');
    ic.className = 'size-12 mx-auto mb-3 rounded-full flex items-center justify-center ' + (danger
      ? 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400'
      : 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300');
    ic.innerHTML = '<span class="material-symbols-outlined">' + (opt.icon || (danger ? 'delete' : 'warning')) + '</span>';
    yes.className = 'h-10 rounded-lg text-white text-sm font-semibold ' + (danger
      ? 'bg-red-600 hover:bg-red-700'
      : 'bg-primary hover:bg-primary/90 dark:bg-white dark:text-primary');
    m.classList.remove('hidden');
    m.classList.add('flex');
    setTimeout(function () { no.focus(); }, 50);
    return new Promise(function (resolve) {
      function done(v) {
        m.classList.add('hidden');
        m.classList.remove('flex');
        document.removeEventListener('keydown', onKey);
        resolve(v);
      }
      function onKey(e) { if (e.key === 'Escape') done(false); }
      yes.onclick = function () { done(true); };
      no.onclick = function () { done(false); };
      m.onclick = function (e) { if (e.target === m) done(false); };
      document.addEventListener('keydown', onKey);
    });
  };

  /* ───────── Toast (แทน alert()) ───────── */
  // สำเร็จ: showToast('บันทึกแล้ว') · ผิดพลาด: showToast('…', 'error', 'bg-red-600')
  // เตือน: showToast('…', 'warning', 'bg-amber-600') · ข้อมูล: showToast('…', 'info', 'bg-primary')
  var toastTimer;
  window.showToast = function (msg, icon, cls) {
    icon = icon || 'check_circle';
    cls = cls || 'bg-emerald-600';
    clearTimeout(toastTimer);
    var t = document.getElementById('appToast');
    if (!t) {
      t = document.createElement('div');
      t.id = 'appToast';
      t.className = 'fixed bottom-6 right-6 z-50';
      t.setAttribute('role', 'status');
      t.setAttribute('aria-live', 'polite');
      document.body.appendChild(t);
    }
    var esc = function (s) {
      return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
      });
    };
    t.innerHTML = '<div class="flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg text-sm font-semibold text-white ' + cls +
      ' min-w-[220px]"><span class="material-symbols-outlined text-base">' + esc(icon) + '</span><span>' + esc(msg) + '</span></div>';
    t.classList.remove('hidden');
    toastTimer = setTimeout(function () { t.classList.add('hidden'); }, 4000);
  };
})();

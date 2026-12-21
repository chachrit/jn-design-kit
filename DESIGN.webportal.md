# Webportal Design System — ภาคผนวกเฉพาะ repo webportal (DESIGN.webportal.md)

> **เวอร์ชัน 1.6 · 21 ธ.ค. 2569** · ใช้คู่กับ `DESIGN.md` (กฎกลาง) **เลขข้อตรงกับ `DESIGN.md`**
> ไฟล์นี้ใช้เฉพาะหน้าใน **repo webportal** (`pages/`, `includes/`) — **ระบบลูก / ระบบแยก repo ไม่ต้องอ่าน** ใช้ `DESIGN.md` + `php/layout/` หรือ `starter.html`
> แยกออกมาจาก `DESIGN.md` ใน v1.3 ตาม `KIT-FEEDBACK-2569-12-09.md` ข้อ 56 เนื้อหาเหมือนเดิม

---

## 3. Layout (ส่วนเฉพาะ webportal)

### 3.0 โครงไฟล์ PHP ของหน้า (หน้าใน repo webportal)

หน้าใหม่ต้องใช้โครงนี้เท่านั้น ห้ามเขียน `<html>`, sidebar หรือ header เอง (อ้างอิง `pages/mytasks.php`, `pages/it/access.php`)

```php
<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: ../index.php');   // ปรับ ../ ตามความลึกของโฟลเดอร์
    exit;
}
$employee_id  = $_SESSION['employee_id'] ?? 'N/A';
$full_name    = $_SESSION['full_name'] ?? 'Employee';
$current_page = 'my_module';            // ใช้ไฮไลต์เมนู (sidebar ยังหาเมนูที่ตรงจาก URL ให้เองอัตโนมัติด้วย)

require_once __DIR__ . '/../../config.php';
// requirePermission('MY_MODULE', 'view');   // ถ้ามีสิทธิ์เฉพาะ
$page_title = t('my_module.title');     // แสดงใน <title> และ header

$h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');

include __DIR__ . '/../includes/head.php';     // <html><head>…</head><body><div class="flex h-screen overflow-hidden">
include __DIR__ . '/../includes/sidebar.php';  // <aside id="sidebar-drawer">
?>
<main class="flex-1 flex flex-col overflow-y-auto bg-[#f6f6f7] dark:bg-background-dark">
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="p-4 lg:p-8 max-w-7xl mx-auto w-full flex flex-col gap-6">
        <!-- เนื้อหา: page heading (4.1) → stat (4.4) → การ์ด (4.3/4.6) -->
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>   <!-- ปิด </div></body></html> -->
```

- **ข้อความทุกตัวผ่าน `t('key')`** (รองรับ TH/EN) และ escape ด้วย `$h()` / `htmlspecialchars`
- ลิงก์ภายในใช้ `<?= APP_BASE ?>/pages/...` ห้าม hardcode `/webportal`
- วันที่: ภาษาไทยแสดงปี พ.ศ. (`+543`) รูปแบบ `d/m/Y` หรือ `j เดือนย่อ ปี`
- หน้าที่อ่านง่ายกว่า (ไม่ใช่ตารางกว้าง) ใช้ `max-w-5xl` ได้ เช่น `mytasks.php`
- เมนูใหม่: เพิ่มใน `includes/sidebar.php` ตาม pattern ข้อ 3.1 และลงทะเบียนชื่อใน `sidebarMenuRegistry()` / `menuLabel()`

### 3.1 Sidebar (`includes/sidebar.php`)

```html
<aside id="sidebar-drawer" class="hidden lg:flex lg:static w-72 border-r border-black/5 dark:border-white/10 flex-col h-full lg:h-screen overflow-y-auto">
  <!-- สีพื้น #fafafa มาจาก portal.css (markup จริงใน sidebar.php มี lg:translate-x-none / bg-card-* ค้างอยู่ ไม่มีผล ไม่ต้อง copy) -->
  <div class="p-6 flex flex-col gap-8 h-full">
    <!-- Brand -->
    <div class="flex items-center gap-3">
      <div class="bg-primary rounded-lg size-10 flex items-center justify-center text-white">
        <span class="material-symbols-outlined">corporate_fare</span>
      </div>
      <div class="flex flex-col">
        <p class="text-primary dark:text-white text-sm font-bold leading-tight">CorpPortal</p>
        <p class="text-primary/70 dark:text-white/70 text-xs font-normal">Internal Hub</p>
      </div>
    </div>

    <nav class="flex flex-col gap-1 grow">
      <!-- เมนูหลัก: active = bg-primary text-white (CSS ข้อ 3.2 เปลี่ยนเป็นเทาอ่อนให้) -->
      <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-primary dark:text-white/80 hover:bg-primary/5 dark:hover:bg-white/5 transition-colors" href="<?= APP_BASE ?>/pages/forms/myforms.php">
        <span class="material-symbols-outlined">description</span>
        <span class="text-sm font-medium">แบบฟอร์ม</span>
      </a>

      <!-- Group + submenu (ตั้งชื่อ class เป็น xxx-menu / xxx-submenu / xxx-submenu-icon) -->
      <div class="xxx-menu">
        <button class="flex items-center gap-3 px-3 py-2.5 rounded-lg w-full text-primary dark:text-white/80 hover:bg-primary/5 dark:hover:bg-white/5 transition-colors" onclick="toggleXxxSubmenu(event)">
          <span class="material-symbols-outlined">groups</span>
          <span class="text-sm font-medium flex-1 text-left">ฝ่ายบุคคล</span>
          <span class="material-symbols-outlined text-sm xxx-submenu-icon transition-transform">expand_more</span>
        </button>
        <div class="xxx-submenu ml-8 mt-1 flex-col gap-1 hidden">
          <a class="flex items-center gap-2 px-3 py-2 rounded-lg text-primary dark:text-white/70 hover:bg-primary/5 dark:hover:bg-white/5 transition-colors text-xs" href="...">
            <span class="material-symbols-outlined text-sm">badge</span>
            <span class="font-medium">พนักงาน</span>
          </a>
          <!-- เมนูย่อยระดับ 2: เพิ่ม pl-8 -->
          <!-- เมนูย่อย active: JS ใส่ bg-primary/10 text-primary dark:text-white font-semibold ให้เอง -->
        </div>
      </div>

      <!-- ลิงก์ระบบภายนอก: target="_blank" + ไอคอน open_in_new ท้ายเมนู -->

      <div class="my-4 border-t border-black/5 dark:border-white/10"></div>
      <!-- ตั้งค่า (group) แล้วออกจากระบบ -->
      <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" href="<?= APP_BASE ?>/pages/logout.php">
        <span class="material-symbols-outlined">logout</span>
        <span class="text-sm font-medium">ออกจากระบบ</span>
      </a>
    </nav>

    <!-- ปุ่มปิด drawer (มือถือ) -->
    <button onclick="closeMobileSidebar()" class="lg:hidden absolute top-4 right-4 size-8 rounded-lg flex items-center justify-center text-primary/70 dark:text-white/70 hover:bg-primary/10 dark:hover:bg-white/10 transition-colors">
      <span class="material-symbols-outlined text-lg">close</span>
    </button>

    <!-- ผู้ใช้ (ล่างสุด) -->
    <div class="flex items-center gap-3 pt-4 border-t border-black/5 dark:border-white/10">
      <img src="…/img/avatar-default.svg" alt="" class="size-9 rounded-full object-cover border border-black/10 dark:border-white/10">
      <div class="flex flex-col min-w-0">
        <p class="text-primary dark:text-white text-xs font-bold">ชื่อ นามสกุล</p>
        <p class="text-primary/70 dark:text-white/70 text-xs">รหัสพนักงาน: 110001</p>
      </div>
    </div>
  </div>
</aside>
```
- เมนูย่อยตอนเปิด: เอา `hidden` ออกแล้วใส่ `flex` และหมุนลูกศร 180° ส่วนเมนูหลักของกลุ่มที่เปิดอยู่จะได้ `bg-primary text-white` (CSS ข้อ 3.2 ทำให้เป็นเทาอ่อน)
- เมนูที่ active: sidebar.php มี script หาเมนูจาก URL ให้เอง ระบบแยก repo ให้ใส่ class เองตอน render (เมนูหลัก `bg-primary text-white`, เมนูย่อย `bg-primary/10 text-primary dark:text-white font-semibold` และเปิดกลุ่มด้วย `flex` แทน `hidden`)
- `<img>` avatar: ถ้าไม่มีรูปให้ใช้วงกลม `size-9 rounded-full bg-neutral-100 dark:bg-white/10` + ไอคอน `person`

JS ของ sidebar ใน webportal (มีใน sidebar.php แล้ว) ระบบลูก **ไม่ต้อง copy** ใช้ `portal-ui.js` แทน:
```html
<!-- ใน head (อยู่ใน head.php แล้ว): วางต่อจาก <body> -->
<div id="sidebar-overlay" onclick="closeMobileSidebar()"></div>

<script>
// toggle เมนูย่อย: 1 ฟังก์ชันต่อ 1 กลุ่ม ตาม pattern เดิมของระบบ (เช่น toggleAccSubmenu)
function toggleXxxSubmenu(event) {
    event.preventDefault();
    const submenu = document.querySelector('.xxx-submenu');
    const icon = document.querySelector('.xxx-submenu-icon');
    const open = submenu.classList.contains('hidden');
    submenu.classList.toggle('hidden', !open);
    submenu.classList.toggle('flex', open);
    if (icon) icon.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
}

function openMobileSidebar() {
    var sidebar = document.getElementById('sidebar-drawer');
    var overlay = document.getElementById('sidebar-overlay');
    if (!sidebar) return;
    sidebar.classList.remove('hidden');
    sidebar.classList.add('flex');
    requestAnimationFrame(function () {
        sidebar.classList.add('open');
        if (overlay) overlay.classList.add('open');
        document.body.classList.add('sidebar-open');
    });
}
function closeMobileSidebar() {
    var sidebar = document.getElementById('sidebar-drawer');
    var overlay = document.getElementById('sidebar-overlay');
    if (!sidebar) return;
    sidebar.classList.remove('open');
    if (overlay) overlay.classList.remove('open');
    document.body.classList.remove('sidebar-open');
    setTimeout(function () {
        if (window.innerWidth < 1024) { sidebar.classList.add('hidden'); sidebar.classList.remove('flex'); }
    }, 260);
}
window.addEventListener('resize', function () {
    var sidebar = document.getElementById('sidebar-drawer');
    if (!sidebar) return;
    if (window.innerWidth >= 1024) {
        sidebar.classList.remove('hidden', 'open'); sidebar.classList.add('flex');
        document.body.classList.remove('sidebar-open');
        var overlay = document.getElementById('sidebar-overlay');
        if (overlay) overlay.classList.remove('open');
    } else if (!sidebar.classList.contains('open')) {
        sidebar.classList.add('hidden'); sidebar.classList.remove('flex');
    }
});
</script>
```
(ข้อ 9 แนะนำให้รวม toggle ทุกกลุ่มเป็นฟังก์ชันเดียวในอนาคต แต่จนกว่าจะแก้ sidebar.php ให้ใช้ pattern ด้านบน)
- เมนูเฉพาะทาง dev ใช้ `text-amber-600` + ป้าย `DEV` (`text-xs font-bold px-1.5 py-0.5 rounded bg-amber-400/80 text-amber-900`)

### 3.1b Header (`includes/header.php`) — ส่วนเฉพาะ webportal

ซ้าย: ปุ่ม ☰ (`lg:hidden`) + `<h1>` ชื่อหน้าจาก `$page_title`
ขวา (`gap-2 lg:gap-4`):
- ช่องค้นหา `w-48 lg:w-64` (`hidden md:block`)
- สวิตช์ หน้าจริง/Dev: กล่อง `bg-neutral-100 rounded-lg p-0.5` ปุ่มที่เลือก "หน้าจริง" `bg-emerald-600` และ "Dev" `bg-amber-500`
- กระดิ่ง: แผง `w-[calc(100vw-2rem)] max-w-sm rounded-xl shadow-xl` โหลดจาก `api/notifications.php` ทุก 2 นาที
- ปุ่มสลับ TH/EN

`includes/header.php` ของ webportal query DB เพื่อดึงรูปโปรไฟล์ และมีสวิตช์ หน้าจริง/Dev ระบบลูกห้าม copy ไฟล์นี้ (ใช้ `php/layout/header.php`)

---

## 4. Script สำหรับหน้าที่ยังไม่โหลด `portal-ui.js`

> หน้าที่โหลด `portal-ui.js` แล้ว **ไม่ต้องใช้ส่วนนี้** (มี `openModal()` / `closeModal()` / `confirmDialog()` / `showToast()` ในตัว) ใช้ระหว่างที่ `footer.php` ยังไม่โหลด `portal-ui.js` (ข้อ 9 ลำดับการแก้ ขั้น 3) เมื่อโหลดแล้วให้ลบ script เหล่านี้ออกจากหน้า

### 4.9 Modal: open / close / Esc / คลิกพื้นหลัง
```html
<script>
function openModal(id){const m=document.getElementById(id);m.classList.remove('hidden');m.classList.add('flex');}
function closeModal(id){const m=document.getElementById(id);m.classList.add('hidden');m.classList.remove('flex');}
// Esc ปิด modal ที่เปิดอยู่ / คลิกพื้นหลังดำปิด (ใส่ data-keep บน modal ฟอร์มยาวที่ไม่อยากให้ปิดเพราะคลิกพลาด)
document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('[id$="Modal"].flex').forEach(m=>closeModal(m.id));});
document.addEventListener('click',e=>{const m=e.target;if(m.id&&m.id.endsWith('Modal')&&m.classList.contains('flex')&&!m.hasAttribute('data-keep'))closeModal(m.id);});
</script>
```

### 4.9 Confirm (markup + script)
**Confirm (ใช้แทน `confirm()`)** วางไว้ครั้งเดียวต่อหน้า แล้วเรียก `if (await confirmDialog({...})) { ... }`
```html
<div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/50">
  <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-xl border border-black/[0.06] dark:border-white/5 w-full max-w-sm p-6 text-center">
    <span id="confirmIcon" class="size-12 mx-auto mb-3 rounded-full flex items-center justify-center bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400">
      <span class="material-symbols-outlined">delete</span>
    </span>
    <h3 id="confirmTitle" class="text-lg font-bold text-primary dark:text-white">ยืนยันการลบ</h3>
    <p id="confirmText" class="text-sm text-primary/70 dark:text-white/70 mt-1">ลบแล้วกู้คืนไม่ได้</p>
    <div class="mt-6 grid grid-cols-2 gap-2">
      <button id="confirmNo" class="h-10 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-sm font-semibold text-primary dark:text-white hover:bg-neutral-50 dark:hover:bg-neutral-800">ยกเลิก</button>
      <button id="confirmYes" class="h-10 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700">ลบ</button>
    </div>
  </div>
</div>
<script>
function confirmDialog({ title = 'ยืนยัน', text = '', okText = 'ยืนยัน', danger = true, icon } = {}) {
    const m = document.getElementById('confirmModal');
    const ic = document.getElementById('confirmIcon');
    const yes = document.getElementById('confirmYes'), no = document.getElementById('confirmNo');
    document.getElementById('confirmTitle').textContent = title;
    document.getElementById('confirmText').textContent = text;
    yes.textContent = okText;
    ic.className = 'size-12 mx-auto mb-3 rounded-full flex items-center justify-center ' + (danger
        ? 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400'
        : 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300');
    ic.innerHTML = '<span class="material-symbols-outlined">' + (icon || (danger ? 'delete' : 'warning')) + '</span>';
    yes.className = 'h-10 rounded-lg text-white text-sm font-semibold ' + (danger
        ? 'bg-red-600 hover:bg-red-700' : 'bg-primary hover:bg-primary/90 dark:bg-white dark:text-primary');
    m.classList.remove('hidden'); m.classList.add('flex');
    return new Promise(resolve => {
        const done = v => { m.classList.add('hidden'); m.classList.remove('flex'); document.removeEventListener('keydown', onKey); resolve(v); };
        const onKey = e => { if (e.key === 'Escape') done(false); };
        yes.onclick = () => done(true);
        no.onclick = () => done(false);
        m.onclick = e => { if (e.target === m) done(false); };
        document.addEventListener('keydown', onKey);
    });
}
// ใช้: if (await confirmDialog({ title: 'ลบคำขอ #1091?', text: 'ลบแล้วกู้คืนไม่ได้', okText: 'ลบ' })) { ... }
</script>
```

### 4.10 Toast
```html
<!-- Toast: ตาม pages/it/work_requests.php (มุมขวาล่าง, สีทึบ, ไอคอน, หายเองใน 4 วินาที) -->
<script>
let _tt;
function showToast(msg, icon = 'check_circle', cls = 'bg-emerald-600') {
    clearTimeout(_tt);
    let t = document.getElementById('appToast');
    if (!t) { t = document.createElement('div'); t.id = 'appToast'; t.className = 'fixed bottom-6 right-6 z-50'; document.body.appendChild(t); }
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    t.innerHTML = `<div class="flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg text-sm font-semibold text-white ${cls} min-w-[220px]"><span class="material-symbols-outlined text-base">${icon}</span><span>${esc(msg)}</span></div>`;
    t.classList.remove('hidden');
    _tt = setTimeout(() => t.classList.add('hidden'), 4000);
}
// สำเร็จ: showToast('บันทึกแล้ว')
// ผิดพลาด: showToast('บันทึกไม่สำเร็จ', 'error', 'bg-red-600')
// โหมดทดลอง/เตือน: showToast('...', 'warning', 'bg-amber-600')
// ข้อมูลทั่วไป: showToast('...', 'info', 'bg-primary')
</script>
```

---

## 9. ผลตรวจความไม่สม่ำเสมอในระบบปัจจุบัน (56 หน้า)

| ประเด็น | ที่พบ | แนวทาง |
|---|---|---|
| สีเทาเข้มหลักมี 2 ค่า | `primary` #3c3c39 กับ `#3f3f46` (ปุ่ม home, ไอคอน sidebar, icon tile ใน mytasks) | ✅ **ตัดสินแล้ว: ใช้ `primary` #3c3c39 ค่าเดียว** เปลี่ยน `#3f3f46` / `text-[#3f3f46]` เป็น `primary` / `text-primary` |
| sidebar active ถูก override | ใช้ `bg-primary text-white` แต่ `!important` เปลี่ยนเป็น `#f1f1f3` | เปลี่ยนไปใช้ class ตรงๆ แล้วลบ `!important` |
| H1 ของหน้า | มี **≥ 10 แบบ** (`text-2xl font-bold`, `text-3xl font-black`, `text-2xl md:text-3xl font-black tracking-tight` ฯลฯ) | ใช้แบบเดียวตามข้อ 2.2 |
| Input | มี **≥ 12 แบบ**: พื้น white / neutral-50 / `#f7f5f0` (ครีม), radius lg/xl, `py-2`/`py-2.5`, ring /20 /30 | ใช้ข้อ 4.5 |
| Label | มี **≥ 10 แบบ** | 2 แบบตามข้อ 2.2 |
| Card | มี **≥ 8 แบบ**: radius xl/2xl, border `neutral-200` / `black/[0.06]`, dark `neutral-900` / `card-dark` / `#1c1c1f` | ใช้ข้อ 4.3 |
| Modal | มี 6 รูปแบบ wrapper, radius xl/2xl, dark `neutral-900` / `#2a2a28` | ใช้ข้อ 4.9 |
| Badge สถานะ | ขนาด `text-[10px]`/`text-xs`, `px-2`/`px-2.5`, บางแบบมี border, สี 50 ปน 100, `font-bold` ปน `semibold` | ใช้ข้อ 4.7 |
| Table | `th` padding `px-2`–`px-6`, บางหน้าใช้ `uppercase tracking-wider`, `thead` มีพื้น/ไม่มีพื้น, ใช้ `gray-*` (1 หน้า) | ใช้ข้อ 4.6 |
| Tabs | มีทั้ง pill และแบบขีดเส้นใต้ (`it/access.php`) | ใช้ pill ข้อ 4.8 |
| ปุ่ม Export | `facility/dashboard.php` ใช้ปุ่มเขียว (Excel) และแดง (PDF) แบบทึบ | ใช้ Secondary |
| Native dialog | `confirm()` 146 ครั้งใน **20 หน้า**, `alert()` 44 ครั้งใน **15 หน้า** | ใช้ Confirm modal และ Toast กลาง |
| Toast | 20 หน้าเขียน toast ของตัวเอง | ใช้ `showToast()` กลาง |
| `<style>` เฉพาะหน้า | 18 block (prefix `.mr-`, `.pq-`, `.ih-`, `.acc-`, `.oc-`, `.wf-` …) `purchasing/queue.php` สร้างระบบการ์ดของตัวเอง (`.pq-card` พื้นหัว `#f7f7f4`) | ย้ายไป utility หรือไฟล์กลาง |
| Chart.js | ใช้ 2 เวอร์ชัน (4.4.0 และ 4.4.1) | ใช้ 4.4.1 |
| Hex นอก palette | `#f7f5f0`, `#f0ede6`, `#2a2a28`, `#f7f7f4` (โทนครีม/อุ่น ไม่เข้ากับเทาเย็น), `#1d4ed8`, `#6366f1`, `#7c3aed` | แทนด้วย neutral หรือสีสถานะ |
| ฟอนต์ | `core_values_tracking.php` ใช้ `* { font-family }` ซ้ำ | ลบออก (head กลางมีแล้ว) |
| **`template.php` ล้าสมัย** | ใช้ `cdn.tailwindcss.com`, `background-light` = **`#edeae1` (ครีม)**, sidebar `w-64`, header แบบ sticky blur, H1 `text-3xl font-black`, ไม่มี drawer มือถือ, ไม่ include ไฟล์กลาง จึงน่าจะเป็น **ต้นเหตุของโทนครีม** (`#f7f5f0`, `#f0ede6`) และ `font-black` ที่เจอในหลายหน้า | ลบหรือเขียนใหม่ตามข้อ 3.0 |
| `font-black` แต่ไม่ได้โหลด weight | Prompt โหลด 300–700 แต่มีหน้าใช้ `font-black` (900) | เปลี่ยนเป็น `font-bold` |
| การ์ดมี 2 ทิศทาง | หน้าใหม่ (`home`, `mytasks`, `it/dashboard`, `it/teams_chat_sync`) ใช้ `rounded-2xl` + เงาบาง (`.home-card` / `.mt-card` CSS ชุดเดียวกันแต่ copy ซ้ำ) หน้าเก่าใช้ `rounded-xl` | ✅ **ตัดสินแล้ว: `portal-card rounded-2xl`** ย้าย CSS ไป head.php แล้วลบ `.home-card` / `.mt-card` ในแต่ละหน้า หน้าเก่าทยอยเปลี่ยนตอนแก้หน้านั้น |
| sidebar JS ซ้ำ | มี `toggleXxxSubmenu()` แยกทุก group (≥ 9 ฟังก์ชันที่ทำงานเหมือนกัน) | รวมเป็น `toggleSubmenu(event)` ตัวเดียว |
| sidebar active ซ้อน 2 ชั้น | PHP ใส่ `bg-primary text-white` ตาม `$current_page` แล้ว JS มาไฮไลต์ซ้ำจาก URL (มีโค้ดแก้กรณีที่ PHP ใส่ผิด) | ใช้ JS อย่างเดียว หรือแก้ `$current_page` ให้ถูก |
| สีเมนูย่อย active ไม่ตรงกัน | PHP: `text-primary font-bold` / JS: `bg-primary/10 font-semibold` | ใช้ของ JS |
| `header.php` query DB | include ทุกหน้าเปิด connection ใหม่เพื่อดึงรูปโปรไฟล์ | ใช้ `$employee_data` / session |
| หน้า IT รุ่นเก่า | `it/permissions.php`, `permissions_v2.php`, `employee_roles.php` ใช้ `alert()`/`confirm()` จำนวนมาก, th แบบ `uppercase` และ tabs ขีดเส้นใต้ (`it/access.php` ใช้แทนแล้ว) | ถ้าไม่ใช้แล้วให้ปิด/ลบ |
| Toast | `it/access.php` (ไม่มีไอคอน 4.5 วินาที) กับ `it/work_requests.php` (มีไอคอน 4 วินาที) เขียนคนละแบบ | ใช้ข้อ 4.10 |

### แนะนำลำดับการแก้ฝั่ง webportal
1. ตกลงเรื่องสีเทาเข้มให้เหลือค่าเดียว แล้วเพิ่ม token ที่ขาดเข้า `tailwind.config.js` (`surface` #f6f6f7, `sidebar` #fafafa)
2. ลบ/เขียนใหม่ `pages/template.php` ตามข้อ 3.0 (เร่งด่วนที่สุด เพราะ dev ใหม่จะ copy ไฟล์นี้)
3. ✅ v1.1: `assets/css/portal.css` + `assets/js/portal-ui.js` ทำแล้ว (patch `head.php` โหลด `portal.css` แล้ว) ขั้นต่อไป: โหลด `portal-ui.js` ใน footer.php แล้วลบ toast / confirm ที่แต่ละหน้าเขียนเอง
4. ทำ PHP partial ของ component ที่ใช้บ่อย (page heading, stat card, badge, modal)
5. ไล่แก้ทีละหน้า โดยใช้ checklist ข้อ 8

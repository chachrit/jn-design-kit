<?php
/**
 * ต้นแบบหน้าใหม่ของ Webportal — ทำตาม DESIGN.webportal.md ข้อ 3.0 + กฎกลาง DESIGN.md
 *
 * วิธีใช้:
 *  1. copy ไฟล์นี้ไปไว้ในโฟลเดอร์ของ module เช่น pages/hr/my_page.php
 *  2. ถ้าไฟล์อยู่ลึกกว่า pages/ หนึ่งชั้น ให้แก้ path: '../config.php' → '../../config.php',
 *     'includes/...' → '../includes/...', Location '../index.php' → '../../index.php'
 *  3. เปลี่ยน $current_page, $page_title และข้อความทั้งหมดเป็น t('key') (ข้อ 0.9)
 *  4. ลบส่วนตัวอย่างที่ไม่ใช้ออก
 *  5. ถ้าใช้ class Tailwind ใหม่ที่ไม่เคยมีในระบบ ต้องรัน npm run build ใน tools/tailwind (ข้อ 1.1)
 *
 * ห้าม: เขียน <html>/<head>/sidebar/header เอง, ใช้ cdn.tailwindcss.com, font-black,
 *       alert()/confirm(), hex สีใน class, เพิ่ม <style> ในหน้า
 */
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: ../index.php');
    exit;
}

$employee_id  = $_SESSION['employee_id'] ?? 'N/A';
$full_name    = $_SESSION['full_name'] ?? 'Employee';
$current_page = 'template';                 // TODO: ชื่อเมนูของหน้านี้

require_once '../config.php';
// requirePermission('MY_MODULE', 'view');  // TODO: ถ้าหน้านี้ต้องมีสิทธิ์เฉพาะ
$page_title = 'หน้าตัวอย่าง';                // TODO: เปลี่ยนเป็น t('my_module.title')

$h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');

// ── ข้อมูลตัวอย่าง (แทนด้วย query จริง) ──
$stats = [
    ['icon' => 'inbox',            'label' => 'ทั้งหมด',          'value' => 128, 'tone' => 'bg-neutral-100 text-neutral-600 dark:bg-white/10 dark:text-neutral-300'],
    ['icon' => 'schedule',         'label' => 'รอดำเนินการ',      'value' => 12,  'tone' => 'bg-neutral-100 text-neutral-600 dark:bg-white/10 dark:text-neutral-300'],
    ['icon' => 'task_alt',         'label' => 'เสร็จสิ้น',         'value' => 110, 'tone' => 'bg-neutral-100 text-neutral-600 dark:bg-white/10 dark:text-neutral-300'],
    ['icon' => 'warning',          'label' => 'เลยกำหนด',         'value' => 6,   'tone' => 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400'],
];
$rows = [
    ['id' => 1, 'title' => 'รายการตัวอย่าง 1', 'sub' => 'ฝ่ายบริหาร', 'date' => '02/12/2569', 'status' => 'pending'],
    ['id' => 2, 'title' => 'รายการตัวอย่าง 2', 'sub' => 'ฝ่ายบัญชี',  'date' => '01/12/2569', 'status' => 'done'],
];
// เขียนชื่อ class เต็มทุกตัว ห้ามต่อ string (ข้อ 1.1)
$statusBadge = [
    'pending' => ['รอดำเนินการ', 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300'],
    'done'    => ['เสร็จสิ้น',    'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300'],
];

include 'includes/head.php';
include 'includes/sidebar.php';
?>
<main class="flex-1 flex flex-col overflow-y-auto bg-[#f6f6f7] dark:bg-background-dark">
<?php include 'includes/header.php'; ?>

<div class="p-4 lg:p-8 max-w-7xl mx-auto w-full flex flex-col gap-6">

    <!-- 4.1 Page heading + actions -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h2 class="text-primary dark:text-white text-2xl font-bold flex items-center gap-2">
                <span class="material-symbols-outlined">description</span><?= $h($page_title) ?>
            </h2>
            <p class="text-primary/50 dark:text-white/50 text-sm mt-1">คำอธิบายสั้นๆ ของหน้านี้</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" class="h-10 px-4 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-sm font-semibold text-primary dark:text-white flex items-center gap-2 hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
                <span class="material-symbols-outlined text-lg">download</span>ส่งออก
            </button>
            <button type="button" onclick="openModal('formModal')" class="h-10 px-4 rounded-lg bg-primary text-white text-sm font-semibold flex items-center gap-2 hover:bg-primary/90 transition-colors dark:bg-white dark:text-primary">
                <span class="material-symbols-outlined text-lg">add</span>เพิ่มใหม่
            </button>
        </div>
    </div>

    <!-- 4.4 Stat cards -->
    <div class="stat-grid grid grid-cols-2 lg:grid-cols-4 gap-3">
        <?php foreach ($stats as $s): ?>
        <div class="portal-card rounded-2xl p-4 flex items-center gap-3">
            <span class="size-10 rounded-lg <?= $s['tone'] ?> flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined"><?= $h($s['icon']) ?></span>
            </span>
            <div class="min-w-0">
                <p class="text-xl font-bold text-primary dark:text-white leading-tight"><?= number_format($s['value']) ?></p>
                <p class="text-xs text-primary/50 dark:text-white/50 truncate"><?= $h($s['label']) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- 4.6 Filter + Table -->
    <div class="portal-card rounded-2xl overflow-hidden">
        <form method="GET" class="p-4 border-b border-neutral-100 dark:border-neutral-800 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            <div class="relative sm:col-span-2 lg:col-span-8">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400 text-lg">search</span>
                <input type="search" name="q" placeholder="ค้นหา..." class="w-full h-10 bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-700 rounded-lg pl-10 pr-3 text-sm text-primary dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/15 focus:border-neutral-400">
            </div>
            <select name="status" class="lg:col-span-2 w-full h-10 bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-700 rounded-lg pl-3 pr-10 text-sm text-primary dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/15 focus:border-neutral-400">
                <option value="">ทุกสถานะ</option>
                <option value="pending">รอดำเนินการ</option>
                <option value="done">เสร็จสิ้น</option>
            </select>
            <button class="lg:col-span-2 h-10 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary/90 dark:bg-white dark:text-primary">ค้นหา</button>
        </form>

        <?php if (!$rows): ?>
        <!-- Empty state -->
        <div class="px-5 py-12 text-center text-sm text-primary/40 dark:text-white/40">
            <span class="material-symbols-outlined text-3xl block mb-1">inbox</span>ยังไม่มีข้อมูล
        </div>
        <?php else: ?>
        <div class="responsive-table-wrap relative">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold text-primary/50 dark:text-white/40 border-b border-neutral-100 dark:border-neutral-800">
                        <th class="px-5 py-3">รายการ</th>
                        <th class="px-5 py-3 hidden md:table-cell">วันที่</th>
                        <th class="px-5 py-3">สถานะ</th>
                        <th class="px-5 py-3 w-px"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): [$label, $cls] = $statusBadge[$r['status']]; ?>
                    <tr class="border-t border-neutral-100 dark:border-neutral-800 hover:bg-neutral-50 dark:hover:bg-neutral-800/50 transition-colors">
                        <td class="px-5 py-3">
                            <p class="font-medium text-primary dark:text-white"><?= $h($r['title']) ?></p>
                            <p class="text-xs text-primary/50 dark:text-white/50"><?= $h($r['sub']) ?></p>
                        </td>
                        <td class="px-5 py-3 hidden md:table-cell"><?= $h($r['date']) ?></td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold whitespace-nowrap <?= $cls ?>"><?= $h($label) ?></span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex gap-1 justify-end">
                                <button type="button" title="แก้ไข" class="size-8 rounded-lg flex items-center justify-center text-primary/40 dark:text-white/30 hover:bg-primary/10 dark:hover:bg-white/10 hover:text-primary dark:hover:text-white transition-all">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <button type="button" title="ลบ" onclick="deleteRow(<?= (int)$r['id'] ?>, <?= $h(json_encode($r['title'], JSON_UNESCAPED_UNICODE)) ?>)" class="size-8 rounded-lg flex items-center justify-center text-red-400/60 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-600 dark:hover:text-red-400 transition-all">
                                    <span class="material-symbols-outlined text-lg">delete</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- 4.9 Modal ฟอร์ม -->
<div id="formModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/50">
    <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-xl border border-black/[0.06] dark:border-white/5 w-full max-w-2xl max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-neutral-100 dark:border-neutral-800 flex items-center justify-between">
            <h3 class="text-lg font-bold text-primary dark:text-white">เพิ่มรายการ</h3>
            <button type="button" onclick="closeModal('formModal')" class="size-8 rounded-lg flex items-center justify-center text-neutral-500 hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form id="itemForm" class="p-6 overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-primary dark:text-white mb-1.5">ชื่อรายการ <span class="text-red-500">*</span></label>
                <input type="text" name="title" required class="w-full h-10 bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-700 rounded-lg px-3 text-sm text-primary dark:text-white placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-primary/15 focus:border-neutral-400">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-primary dark:text-white mb-1.5">รายละเอียด</label>
                <textarea name="detail" rows="3" class="w-full py-2 bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-700 rounded-lg px-3 text-sm text-primary dark:text-white placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-primary/15 focus:border-neutral-400"></textarea>
            </div>
        </form>
        <div class="px-6 py-4 border-t border-neutral-100 dark:border-neutral-800 flex justify-end gap-2">
            <button type="button" onclick="closeModal('formModal')" class="h-10 px-4 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-sm font-semibold text-primary dark:text-white hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">ยกเลิก</button>
            <button type="submit" form="itemForm" class="h-10 px-4 rounded-lg bg-primary text-white text-sm font-semibold flex items-center gap-2 hover:bg-primary/90 transition-colors dark:bg-white dark:text-primary">
                <span class="material-symbols-outlined text-lg">save</span>บันทึก
            </button>
        </div>
    </div>
</div>

<!-- 4.9 Confirm (แทน confirm()) -->
<div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/50">
    <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-xl border border-black/[0.06] dark:border-white/5 w-full max-w-sm p-6 text-center">
        <span id="confirmIcon" class="size-12 mx-auto mb-3 rounded-full flex items-center justify-center bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400">
            <span class="material-symbols-outlined">delete</span>
        </span>
        <h3 id="confirmTitle" class="text-lg font-bold text-primary dark:text-white">ยืนยัน</h3>
        <p id="confirmText" class="text-sm text-primary/60 dark:text-white/60 mt-1"></p>
        <div class="mt-6 grid grid-cols-2 gap-2">
            <button type="button" id="confirmNo" class="h-10 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-sm font-semibold text-primary dark:text-white hover:bg-neutral-50 dark:hover:bg-neutral-800">ยกเลิก</button>
            <button type="button" id="confirmYes" class="h-10 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700">ยืนยัน</button>
        </div>
    </div>
</div>

<script>
// ── Modal (4.9) ──
function openModal(id) { const m = document.getElementById(id); m.classList.remove('hidden'); m.classList.add('flex'); }
function closeModal(id) { const m = document.getElementById(id); m.classList.add('hidden'); m.classList.remove('flex'); }
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal('formModal'); });

// ── Confirm (4.9) ──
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

// ── Toast (4.10) ──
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

// ── ตัวอย่างการใช้งาน (แทนด้วยการเรียก API จริงที่ตอบ { success, message }) ──
document.getElementById('itemForm').addEventListener('submit', async e => {
    e.preventDefault();
    // const j = await (await fetch('api/save.php', { method: 'POST', body: new FormData(e.target) })).json();
    const j = { success: true, message: 'บันทึกแล้ว' };
    showToast(j.message, j.success ? 'check_circle' : 'error', j.success ? 'bg-emerald-600' : 'bg-red-600');
    if (j.success) { closeModal('formModal'); e.target.reset(); }
});

async function deleteRow(id, title) {
    if (!await confirmDialog({ title: 'ลบ "' + title + '"?', text: 'ลบแล้วกู้คืนไม่ได้', okText: 'ลบ' })) return;
    // const j = await (await fetch('api/delete.php', { method: 'POST', body: new URLSearchParams({ id }) })).json();
    showToast('ลบแล้ว');
}
</script>
</main>
<?php include 'includes/footer.php'; ?>

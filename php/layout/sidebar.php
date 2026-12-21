<?php
/**
 * Webportal Design Kit v1.6 — layout/sidebar.php (sidebar แบบสั้นของระบบลูก, DESIGN.md 3.0c)  🔒 ห้ามแก้ markup/class
 * ตัวแปรที่ใช้:
 *   $app_name, $app_icon      ชื่อ + ไอคอน Material Symbols ของระบบ
 *   $app_menu                 รายการเมนูใส่ 'count'=>2 ได้ = ตัวเลขท้ายเมนู (chip, v1.4) ตอนพับเป็นจุด
 *                             แบบ 1 group (ชื่อ = $app_name): [['label'=>'ภาพรวม','icon'=>'dashboard','href'=>'index.php'], ...]
 *                             แบบหลาย group (v1.3): [['label'=>'รายงาน','icon'=>'bar_chart','items'=>[ ...เมนูแบบเดียวกัน... ]], ...]
 *                             group ที่มีหน้าปัจจุบันจะเปิดไว้ (ไม่มีเลย = เปิด group แรก) ใส่ 'open'=>true เพื่อบังคับเปิด
 *   $current_menu             href ของเมนูที่ active (ไม่ใส่ = เทียบกับชื่อไฟล์ปัจจุบันให้เอง, URL ที่ลงท้าย / = index.php)
 *   $portal_url               ลิงก์กลับ Webportal
 *   $user_name, $user_code    ผู้ใช้ (ไม่ใส่ = ซ่อนกล่องผู้ใช้)
 *   $logout_url               ไม่ใส่ = ไม่แสดงเมนูออกจากระบบ
 *   $sidebar_collapsible      (v1.4 🎛) true = มีปุ่มพับเป็นแถบไอคอน (ตั้งค่าเดียวกับที่ใช้ใน head.php)
 *   $confirm_leave            (v1.4 🎛) true หรือข้อความ = กด "กลับ Webportal" แล้วถามยืนยันก่อน (ค่าเริ่มต้นไม่ถาม
 *                             ใช้กับระบบที่มีฟอร์มยาว) คลิกกลาง / Ctrl / Shift ไม่ถาม
 *   ข้อความ (กลับ Webportal / ออกจากระบบ …) มาจาก $kit_text ใน head.php
 */
$app_icon   = $app_icon ?? 'apps';
$app_menu   = $app_menu ?? [];
$portal_url = $portal_url ?? 'https://journalcorp.co.th/webportal/pages/home.php';
// ชื่อไฟล์ของ URL: ไม่มี path หรือ path ลงท้าย / (เช่น /all_report/) = index.php
$kit_page = function ($url) {
    $path = parse_url((string)$url, PHP_URL_PATH);
    if ($path === null || $path === false) {
        $path = (string)$url;
    }
    return ($path === '' || substr($path, -1) === '/') ? 'index.php' : basename($path);
};
$kit_current   = $kit_page($current_menu ?? ($_SERVER['REQUEST_URI'] ?? ''));
$kit_is_active = function ($href) use ($kit_page, $kit_current) { return $kit_page($href) === $kit_current; };

// แปลง $app_menu เป็นรายการ group (แบบเดิม = 1 group ชื่อระบบ)
$kit_groups = (isset($app_menu[0]['items']) && is_array($app_menu[0]['items']))
    ? array_values($app_menu)
    : [['label' => $app_name, 'icon' => $app_icon, 'items' => $app_menu]];
$kit_any_open = false;
foreach ($kit_groups as $kit_i => $kit_g) {
    $kit_open = !empty($kit_g['open']);
    foreach ($kit_g['items'] ?? [] as $kit_m) {
        if ($kit_is_active($kit_m['href'])) { $kit_open = true; break; }
    }
    $kit_groups[$kit_i]['_open'] = $kit_open;
    $kit_any_open = $kit_any_open || $kit_open;
}
if (!$kit_any_open && $kit_groups) {
    $kit_groups[0]['_open'] = true;
}
?>
<aside id="sidebar-drawer" class="hidden lg:flex lg:static w-72 border-r border-black/5 dark:border-white/10 flex-col h-full lg:h-screen overflow-y-auto">
  <div class="portal-nav-inner p-6 flex flex-col gap-8 h-full">
    <div class="portal-nav-brand flex items-center gap-3">
      <div class="portal-nav-logo bg-primary rounded-lg size-10 flex items-center justify-center text-white shrink-0">
        <span class="material-symbols-outlined">corporate_fare</span>
      </div>
      <div class="portal-nav-text flex flex-col">
        <p class="text-primary dark:text-white text-sm font-bold leading-tight">CorpPortal</p>
        <p class="text-primary/70 dark:text-white/70 text-xs font-normal">Internal Hub</p>
      </div>
<?php if (!empty($sidebar_collapsible)): ?>
      <button type="button" onclick="toggleSidebarCollapse()" class="portal-nav-toggle ml-auto hidden lg:flex size-9 rounded-lg items-center justify-center text-primary/70 dark:text-white/70 hover:bg-primary/10 dark:hover:bg-white/10 transition-colors" aria-expanded="true" aria-controls="sidebar-drawer" aria-label="<?= $kit_h($kit_text['collapse_menu']) ?>" data-label-collapse="<?= $kit_h($kit_text['collapse_menu']) ?>" data-label-expand="<?= $kit_h($kit_text['expand_menu']) ?>">
        <span class="material-symbols-outlined text-lg">left_panel_close</span>
      </button>
<?php endif; ?>
    </div>

    <nav class="flex flex-col gap-1 grow" aria-label="<?= $kit_h($kit_text['nav']) ?>">
      <a class="portal-nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-primary dark:text-white/80 hover:bg-primary/5 dark:hover:bg-white/5 transition-colors" href="<?= $kit_h($portal_url) ?>" data-nav-tip="<?= $kit_h($kit_text['back']) ?>"<?php if (!empty($confirm_leave)): ?> data-confirm-leave="<?= $kit_h(is_string($confirm_leave) ? $confirm_leave : $kit_text['leave_text']) ?>" data-confirm-title="<?= $kit_h($kit_text['leave_title']) ?>" data-confirm-ok="<?= $kit_h($kit_text['leave_ok']) ?>"<?php endif; ?>>
        <span class="material-symbols-outlined">arrow_back</span>
        <span class="portal-nav-text text-sm font-medium"><?= $kit_h($kit_text['back']) ?></span>
      </a>
      <div class="my-2 border-t border-black/5 dark:border-white/10"></div>

<?php foreach ($kit_groups as $kit_g): $kit_open = $kit_g['_open']; ?>
      <div class="portal-nav-group">
        <button type="button" class="portal-nav-group-btn flex items-center gap-3 px-3 py-2.5 rounded-lg w-full transition-colors <?= $kit_open ? 'bg-primary text-white' : 'text-primary dark:text-white/80 hover:bg-primary/5 dark:hover:bg-white/5' ?>" onclick="toggleSubmenu(this)" aria-expanded="<?= $kit_open ? 'true' : 'false' ?>">
          <span class="material-symbols-outlined"><?= $kit_h($kit_g['icon'] ?? 'folder') ?></span>
          <span class="text-sm font-medium flex-1 text-left"><?= $kit_h($kit_g['label'] ?? '') ?></span>
          <span class="material-symbols-outlined text-sm submenu-icon transition-transform"<?= $kit_open ? ' style="transform:rotate(180deg)"' : '' ?>>expand_more</span>
        </button>
        <div class="portal-nav-sub ml-8 mt-1 flex-col gap-1 <?= $kit_open ? 'flex' : 'hidden' ?>">
<?php foreach ($kit_g['items'] ?? [] as $kit_m): $kit_on = $kit_is_active($kit_m['href']); $kit_cnt = $kit_m['count'] ?? null; $kit_has_cnt = ($kit_cnt !== null && $kit_cnt !== '' && $kit_cnt !== 0 && $kit_cnt !== '0'); ?>
          <a class="portal-nav-item flex items-center gap-2 px-3 py-2 rounded-lg transition-colors text-xs <?= $kit_on ? 'bg-primary/10 text-primary dark:text-white font-semibold' : 'text-primary dark:text-white/70 hover:bg-primary/5 dark:hover:bg-white/5' ?>" href="<?= $kit_h($kit_m['href']) ?>" data-nav-tip="<?= $kit_h($kit_m['label'] . ($kit_has_cnt ? ' (' . $kit_cnt . ')' : '')) ?>"<?= $kit_on ? ' aria-current="page"' : '' ?>>
            <span class="material-symbols-outlined text-sm"><?= $kit_h($kit_m['icon'] ?? 'chevron_right') ?></span>
            <span class="portal-nav-text <?= $kit_on ? '' : 'font-medium' ?>"><?= $kit_h($kit_m['label']) ?></span>
<?php if ($kit_has_cnt): ?>
            <span class="portal-nav-count ml-auto px-2 py-0.5 rounded-full bg-neutral-100 dark:bg-white/10 text-primary/70 dark:text-white/70 text-xs font-semibold tabular-nums"><?= $kit_h($kit_cnt) ?></span>
<?php endif; ?>
          </a>
<?php endforeach; ?>
        </div>
      </div>
<?php endforeach; ?>

<?php if (!empty($logout_url)): ?>
      <div class="my-4 border-t border-black/5 dark:border-white/10"></div>
      <a class="portal-nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" href="<?= $kit_h($logout_url) ?>" data-nav-tip="<?= $kit_h($kit_text['logout']) ?>">
        <span class="material-symbols-outlined">logout</span>
        <span class="portal-nav-text text-sm font-medium"><?= $kit_h($kit_text['logout']) ?></span>
      </a>
<?php endif; ?>
    </nav>

    <button type="button" onclick="closeMobileSidebar()" class="lg:hidden absolute top-4 right-4 size-8 rounded-lg flex items-center justify-center text-primary/70 dark:text-white/70 hover:bg-primary/10 dark:hover:bg-white/10 transition-colors" aria-label="<?= $kit_h($kit_text['close_menu']) ?>">
      <span class="material-symbols-outlined text-lg">close</span>
    </button>

<?php if (!empty($user_name)): ?>
    <div class="portal-nav-user flex items-center gap-3 pt-4 border-t border-black/5 dark:border-white/10" data-nav-tip="<?= $kit_h($user_name) ?>">
      <span class="size-9 rounded-full bg-neutral-100 dark:bg-white/10 flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-primary/70 dark:text-white/70">person</span>
      </span>
      <div class="portal-nav-text flex flex-col min-w-0">
        <p class="text-primary dark:text-white text-xs font-bold truncate"><?= $kit_h($user_name) ?></p>
<?php if (!empty($user_code)): ?>
        <p class="text-primary/70 dark:text-white/70 text-xs"><?= $kit_h($kit_text['user_code']) ?> <?= $kit_h($user_code) ?></p>
<?php endif; ?>
      </div>
    </div>
<?php endif; ?>
  </div>
</aside>

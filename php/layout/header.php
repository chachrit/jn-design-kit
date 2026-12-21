<?php
/**
 * Webportal Design Kit v1.5 — layout/header.php  🔒 ห้ามแก้ markup/class
 * เปิด <main> + header แล้วเปิด content wrapper ต่อให้
 *   $content_wide  true = max-w-screen-2xl (dashboard หลายกราฟ) ค่าเริ่มต้น max-w-7xl
 *   $chart_scope   true = ใส่ class chart-scope (หน้าที่มีกราฟ)
 *   $header_sticky false = header เลื่อนไปกับหน้า (ค่าเริ่มต้น true = ติดด้านบน sticky top-0 z-30, v1.4)
 *                  ลำดับ z-index ของ layout: header 30 · overlay drawer 40 · drawer / modal / confirm / toast 50 · tooltip 60
 *   $header_right  HTML เมนูด้านขวาของ header (🎛 เช่น ค้นหา, กระดิ่ง, TH/EN) ต้อง escape ข้อมูลเองก่อนใส่
 *                  ปุ่ม action ของหน้า (เพิ่ม / ส่งออก) ให้วางที่ page heading ข้อ 4.1 ไม่ใช่ที่นี่
 */
$kit_wrap = 'p-4 lg:p-8 ' . (!empty($content_wide) ? 'max-w-screen-2xl' : 'max-w-7xl') . ' mx-auto w-full flex flex-col gap-6';
if (!empty($chart_scope)) {
    $kit_wrap = 'chart-scope ' . $kit_wrap;
}
$kit_sticky = (($header_sticky ?? true) !== false) ? 'sticky top-0 z-30 ' : '';
?>
<main class="flex-1 flex flex-col overflow-y-auto bg-[#f6f6f7] dark:bg-background-dark">
<header class="<?= $kit_sticky ?>flex items-center justify-between px-4 lg:px-8 py-3 lg:py-4 bg-[#fafafa] dark:bg-neutral-900 border-b border-neutral-200 dark:border-neutral-800">
  <div class="flex items-center gap-3">
    <button type="button" onclick="openMobileSidebar()" class="lg:hidden p-2 rounded-lg text-primary dark:text-white hover:bg-primary/10 dark:hover:bg-white/10 transition-colors -ml-1" aria-label="<?= $kit_h($kit_text['open_menu']) ?>">
      <span class="material-symbols-outlined text-xl">menu</span>
    </button>
    <h1 class="text-lg lg:text-2xl font-bold text-neutral-900 dark:text-white truncate max-w-[160px] sm:max-w-none"><?= $kit_h($page_title) ?></h1>
  </div>
  <div class="flex items-center gap-2 lg:gap-4">
    <?= $header_right ?? '' ?>
  </div>
</header>
<div class="<?= $kit_wrap ?>">

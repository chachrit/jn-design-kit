<?php
/**
 * Webportal Design Kit v1.6 — layout/head.php (ระบบลูก)  🔒 ห้ามแก้ markup/class
 * ตัวแปรที่ใช้:
 *   $page_title  ชื่อหน้า (แสดงใน <title> และ header)
 *   $app_name    ชื่อระบบ
 *   $asset_base  path (URL) จากหน้านี้ไปโฟลเดอร์ที่มี assets/ (ไม่ลงท้าย /) เช่น '.' (หน้าอยู่ระดับเดียวกับ assets/),
 *                '..' (หน้าอยู่ในโฟลเดอร์ย่อย) หรือ absolute '/all_report' — ห้ามใช้ '' ถ้าระบบไม่ได้อยู่ที่ root ของโดเมน
 *   $asset_dir   (ไม่บังคับ) path บนดิสก์ของโฟลเดอร์ที่มี assets/ ใช้ทำ cache-busting ?v=<filemtime>
 *                ไม่ใส่ = คำนวณจาก $asset_base ให้เอง (ถ้าหาไฟล์ไม่เจอจะใช้เลขเวอร์ชัน kit แทน)
 *   $use_chart   true = โหลด Chart.js 4.4.1
 *   $preload_icon_font  (v1.6 🎛) false = ไม่ preload ฟอนต์ไอคอน ใช้เมื่อระบบ override ด้วยไฟล์ subset ของตัวเอง (ดู README)
 *                ค่าเริ่มต้น true เมื่อ $self_host_fonts เปิด
 *   $chart_src   (v1.5 🎛) 'local' = ใช้ไฟล์ของ kit (assets/js/thirdparty/chart.umd.min.js, 4.4.1) หรือใส่ path / URL เอง
 *                (ต้องเป็น Chart.js 4.4.1) ค่าเริ่มต้น = CDN jsdelivr ใช้เมื่อ $use_chart เป็น true เท่านั้น
 *   $self_host_fonts  (v1.5 🎛) true = โหลดฟอนต์ Prompt + Material Symbols จาก assets/fonts/ (assets/css/fonts.css)
 *                แทน Google Fonts สำหรับ server / เครื่องที่ออกเน็ตไม่ได้ (ค่าเริ่มต้นปิด ระบบเดิมไม่กระทบ)
 *   $extra_css   true = โหลด assets/css/app.css (CSS เฉพาะระบบ ไฟล์เดียว)
 *   $extra_head  HTML เพิ่มใน <head> เช่น <link>/<meta> ช่วง migrate (ต้อง escape ข้อมูลเองก่อนใส่)
 *   $html_lang   ภาษาของหน้า 'th' (ค่าเริ่มต้น) หรือ 'en' — เปลี่ยนข้อความของ layout ให้อัตโนมัติ
 *   $sidebar_collapsible  (v1.4 🎛) true = sidebar พับเป็นแถบไอคอนบน desktop ได้ (ต้องตั้งก่อน include head.php และ sidebar.php)
 *                         ค่าเริ่มต้นปิด ระบบเดิมไม่กระทบ จำสถานะใน localStorage ('portalNavCollapsed')
 *   $kit_text    (ไม่บังคับ) ทับข้อความของ layout บางคำ เช่น ['back' => 'Back to Webportal']
 *                key: back, logout, open_menu, close_menu, nav, user_code, collapse_menu, expand_menu, leave_title, leave_text, leave_ok
 *
 * ตัวแปรภายใน layout ขึ้นต้นด้วย $kit_ ทั้งหมด หน้าไม่ควรตั้งชื่อตัวแปรขึ้นต้นด้วย $kit_
 */
$kit_version = '1.6';
$page_title  = $page_title ?? 'หน้าหลัก';
$app_name    = $app_name ?? 'ชื่อระบบ';
$asset_base  = rtrim($asset_base ?? '.', '/');
$html_lang   = (isset($html_lang) && $html_lang === 'en') ? 'en' : 'th';
$kit_h       = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); };

$kit_text = array_merge($html_lang === 'en' ? [
    'back'       => 'Back to Webportal',
    'logout'     => 'Sign out',
    'open_menu'  => 'Open menu',
    'close_menu' => 'Close menu',
    'nav'        => 'Main menu',
    'user_code'  => 'ID',
    'collapse_menu' => 'Collapse menu',
    'expand_menu'   => 'Expand menu',
    'leave_title'   => 'Leave this page?',
    'leave_text'    => 'Unsaved changes on this page will be lost.',
    'leave_ok'      => 'Leave',
] : [
    'back'       => 'กลับ Webportal',
    'logout'     => 'ออกจากระบบ',
    'open_menu'  => 'เปิดเมนู',
    'close_menu' => 'ปิดเมนู',
    'nav'        => 'เมนูหลัก',
    'user_code'  => 'รหัส',
    'collapse_menu' => 'พับเมนู',
    'expand_menu'   => 'กางเมนู',
    'leave_title'   => 'ออกจากหน้านี้?',
    'leave_text'    => 'ข้อมูลที่ยังไม่ได้บันทึกในหน้านี้จะหายไป',
    'leave_ok'      => 'ออกจากหน้านี้',
], (isset($kit_text) && is_array($kit_text)) ? $kit_text : []);

// cache-busting: ต่อ ?v=<เวลาแก้ไฟล์> ให้ browser โหลดไฟล์ใหม่ทุกครั้งที่ build / อัปเดต kit
if (!isset($asset_dir)) {
    if (preg_match('#^[a-z][a-z0-9+.-]*://#i', $asset_base)) {
        $asset_dir = null;                                                     // URL ภายนอก หาไฟล์ไม่ได้
    } elseif ($asset_base === '' || $asset_base[0] === '/') {
        $asset_dir = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\') . $asset_base;  // absolute จาก root ของโดเมน
    } else {
        $asset_dir = dirname($_SERVER['SCRIPT_FILENAME'] ?? '') . '/' . $asset_base; // relative จากหน้าที่เปิด
    }
}
$kit_asset = function ($rel) use ($asset_base, $asset_dir, $kit_version, $kit_h) {
    $mtime = $asset_dir ? @filemtime(rtrim($asset_dir, '/\\') . '/' . $rel) : false;
    return $kit_h($asset_base . '/' . $rel . '?v=' . ($mtime ?: $kit_version));
};
?>
<!DOCTYPE html>
<html class="light" lang="<?= $html_lang ?>">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title><?= $kit_h($page_title) ?> - <?= $kit_h($app_name) ?></title>
<?php if (!empty($self_host_fonts)): ?>
<?php if (($preload_icon_font ?? true) !== false): ?>
<link rel="preload" href="<?= $kit_h($asset_base . '/assets/fonts/material-symbols-outlined.woff2') ?>" as="font" type="font/woff2" crossorigin/>
<?php endif; ?>
<link href="<?= $kit_asset('assets/css/fonts.css') ?>" rel="stylesheet"/>
<?php else: ?>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<?php endif; ?>
<link href="<?= $kit_asset('assets/css/tailwind.css') ?>" rel="stylesheet"/>
<link href="<?= $kit_asset('assets/css/portal.css') ?>" rel="stylesheet"/>
<?php if (!empty($extra_css)): ?>
<link href="<?= $kit_asset('assets/css/app.css') ?>" rel="stylesheet"/>
<?php endif; ?>
<?php if (!empty($use_chart)): ?>
<?php
    $kit_chart = $chart_src ?? 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
    $kit_chart = ($kit_chart === 'local') ? $kit_asset('assets/js/thirdparty/chart.umd.min.js') : $kit_h($kit_chart);
?>
<script src="<?= $kit_chart ?>"></script>
<?php endif; ?>
<?php if (!empty($sidebar_collapsible)): ?>
<script>try{if(localStorage.getItem('portalNavCollapsed')==='1')document.documentElement.classList.add('portal-nav-collapsed')}catch(e){}</script>
<?php endif; ?>
<?= $extra_head ?? '' ?>
</head>
<body class="bg-background-light dark:bg-background-dark text-primary min-h-screen">
<div id="sidebar-overlay" onclick="closeMobileSidebar()"></div>
<div class="flex h-screen overflow-hidden">

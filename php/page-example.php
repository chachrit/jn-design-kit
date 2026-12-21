<?php
/**
 * ตัวอย่างหน้าของระบบลูก (PHP) — copy ไฟล์นี้เป็นหน้าใหม่
 * วาง php/layout/ ไว้ในโปรเจกต์ แล้วแก้ path ใน require ให้ตรง
 */
$h          = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
$app_name   = 'ชื่อระบบ';
$app_icon   = 'query_stats';
$app_menu   = [
    ['label' => 'ภาพรวม', 'icon' => 'dashboard', 'href' => 'page-example.php'],
    ['label' => 'รายการ', 'icon' => 'list',      'href' => 'list.php'],
];
$page_title = 'ภาพรวม';
$asset_base = '..';          // path ไปโฟลเดอร์ที่มี assets/
$user_name  = '';           // ยังไม่มี login: ว่าง = ซ่อนกล่องผู้ใช้
$user_code  = '';
$logout_url = null;          // ใส่ถ้าระบบมีหน้า logout ของตัวเอง
// ตัวเลือกเพิ่มเติม (v1.2)
// $html_lang  = 'en';          // หน้าอังกฤษ: ข้อความของ layout เปลี่ยนเป็นอังกฤษให้เอง
// $extra_head = '<link href="..." rel="stylesheet"/>';   // <link>/<meta> เพิ่ม เช่น Font Awesome ช่วง migrate
// หลาย group (v1.3): $app_menu = [
//     ['label' => 'รายงาน', 'icon' => 'bar_chart', 'items' => [['label' => 'ภาพรวม', 'icon' => 'dashboard', 'href' => 'index.php'], ...]],
//     ['label' => 'ตั้งค่า', 'icon' => 'settings',  'items' => [['label' => 'ผู้ใช้', 'icon' => 'group', 'href' => 'users.php']]],
// ];
// v1.4: $sidebar_collapsible = true;   // sidebar พับเป็นแถบไอคอนบน desktop (ตั้งก่อน include head.php)
//       $header_sticky = false;        // header ไม่ติดด้านบน (ค่าเริ่มต้นติด)
//       $confirm_leave = true;         // ถามก่อนกด "กลับ Webportal" (หน้าฟอร์มยาว) หรือใส่ข้อความเอง
//       รายการเมนูใส่ 'count' => 2 ได้ (ตัวเลขท้ายเมนู)
// $asset_dir  = __DIR__ . '/..';   // path บนดิสก์ของโฟลเดอร์ที่มี assets/ (ปกติไม่ต้องใส่ คำนวณจาก $asset_base ให้)
// ตัวแปรของ layout ขึ้นต้นด้วย $kit_ — หน้าอย่าตั้งชื่อตัวแปรขึ้นต้นด้วย $kit_

require __DIR__ . '/layout/head.php';
require __DIR__ . '/layout/sidebar.php';
require __DIR__ . '/layout/header.php';
?>
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
      <h2 class="text-primary dark:text-white text-2xl font-bold flex items-center gap-2"><span class="material-symbols-outlined">dashboard</span><?= $h($page_title) ?></h2>
      <p class="text-primary/70 dark:text-white/70 text-sm mt-1">คำอธิบายสั้นๆ ของหน้านี้</p>
    </div>
  </div>

  <div class="portal-card rounded-2xl p-5">
    <p class="text-sm">เนื้อหาตาม DESIGN.md ข้อ 4</p>
  </div>
<?php require __DIR__ . '/layout/footer.php'; ?>
<script>
// JS ของหน้า: ใช้ showToast() / confirmDialog() / openModal() จาก portal-ui.js
</script>
</body>
</html>

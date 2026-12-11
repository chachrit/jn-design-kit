# กฎสำหรับ AI (ใช้ร่วมกันทุกเครื่องมือ) — Design Kit v1.3

ก่อนสร้างหรือแก้ไขหน้าเว็บ / UI ใดๆ ในโปรเจกต์นี้:

1. **อ่าน `DESIGN.md` ทั้งไฟล์ก่อนเสมอ** ทำตามข้อ 0 หลัก "ล็อกหน้าตา ปล่อยวิธีทำ" ดูป้ายระดับที่หัวข้อแต่ละข้อ: 🔒 Locked ห้ามแก้, 🧩 Extendable ประกอบจาก token เดิม, 🎛 Configurable เลือกเองได้ (`DESIGN.webportal.md` อ่านเฉพาะเมื่อทำงานใน repo webportal ระบบลูกไม่ต้องอ่าน)
2. หน้าใหม่เริ่มจาก `starter.html` (HTML) หรือ `php/layout/` + `php/page-example.php` (PHP) หรือ `webportal/template.php` + `DESIGN.webportal.md` ข้อ 3.0 (หน้าใน repo webportal) ห้ามเขียน layout / sidebar / header / `<head>` เอง หน้าแดชบอร์ดดูตัวอย่างที่ `examples/dashboard.html`
3. ทุกหน้าโหลด `assets/css/tailwind.css` → `assets/css/portal.css` → (ถ้ามี) `assets/css/app.css` และ `assets/js/portal-ui.js` ท้าย body ห้าม copy เนื้อหา portal.css / portal-ui.js ไปวางในหน้า
4. ใช้ component ตาม `DESIGN.md` ข้อ 2–5 Tailwind utility ทั่วไป (layout, spacing, flex/grid, ขนาด) ใช้ได้ถ้าไม่สร้างสี / radius / เงาใหม่ ถ้าต้องการ component ที่ไม่มี ให้ประกอบจาก token ที่มีและบอกผู้ใช้ บันทึกใน `DESIGN.<ชื่อระบบ>.md` เฉพาะ component ที่ใช้ซ้ำหลายจุด หรือ pattern ใหม่ที่ kit ไม่มี
5. CSS เพิ่มได้เฉพาะใน `assets/css/app.css` (prefix `app-`) ห้าม `<style>` ในหน้า ห้าม `cdn.tailwindcss.com` ห้าม UI/CSS framework หรือ library ที่มี style ของตัวเอง (Bootstrap, SweetAlert, jQuery UI) JS utility ที่ไม่มี style (เช่น SortableJS, SheetJS) ใช้ได้ บันทึกใน `DESIGN.<ชื่อระบบ>.md` (ข้อ 1.2)
6. ถ้าใช้ Tailwind class ที่ไม่มีใน `DESIGN.md` ต้องเตือนผู้ใช้ให้ build CSS ใหม่ (`tailwind/` → `npm run build`)
7. ข้อความรองใช้ `text-primary/70` ขึ้นไป ตัวอักษรเล็กสุด `text-xs` สถานะต้องมีไอคอน/ข้อความประกอบ ไม่ใช้สีอย่างเดียว
8. ห้าม `alert()` / `confirm()` ให้ใช้ `showToast()` / `await confirmDialog()` จาก portal-ui.js
9. ทำเสร็จแล้วรัน `python tools/check-classes.py <ไฟล์>` และตรวจกับ checklist ข้อ 8 ของ `DESIGN.md` ก่อนส่งงาน

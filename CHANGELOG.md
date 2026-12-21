# CHANGELOG — Webportal Design Kit

## 1.6.1 — 21 ธ.ค. 2569
เปลี่ยนโลโก้ใน brand ของ sidebar จากไอคอน `corporate_fare` เป็นโลโก้ Journal

- เพิ่ม `assets/img/journal-emblem.png` (256×256) ใช้ใน `php/layout/sidebar.php`, `starter.html`, `examples/dashboard.html` (`<img class="portal-nav-logo …">` แทนกล่องสีดำ + ไอคอน)
- `portal.css`: `html.dark .portal-nav-logo { filter: invert(1) }` ให้โลโก้เส้นเทาเข้มอ่านได้ใน dark mode ลบกฎขนาดไอคอนของโลโก้ตอนพับที่ไม่ใช้แล้ว
- `DESIGN.md` ข้อ 3.0c / `DESIGN.webportal.md` ปรับข้อความ brand ให้ตรง
- เลขเวอร์ชันในหัวไฟล์ยังเป็น 1.6 (แก้เฉพาะรูปและ CSS ไม่มีตัวแปรหรือ markup ที่ระบบลูกต้องแก้) ระบบลูกอัปเดตโดยเขียนทับ `assets/img/`, `portal.css`, `php/layout/sidebar.php`

## 1.6 — 21 ธ.ค. 2569
ตาม feedback **"รอบที่ 6 (IQC Portal) ตอบ v1.5"** ในไฟล์ `KIT-FEEDBACK-2569-12-21-r6.md` (#76–79) · IQC ถอนข้อ #70 (ไม่แจกไฟล์ subset ไอคอน)

- #76 README ไม่ขัดกันเอง: ระบบที่ทำ subset ไอคอนเอง ให้วางไฟล์ไว้ในโฟลเดอร์ของระบบแล้ว override `@font-face` ใน `assets/css/app.css` ไม่แก้ `fonts.css` / `assets/fonts/` ของ kit (ถูกเขียนทับตอนอัปเดต) ลบวิธีทำ subset ที่ยังไม่ได้ทดสอบออก
- #77 `head.php` ใส่ `<link rel="preload" … crossorigin>` ของไฟล์ไอคอนเมื่อเปิด `$self_host_fonts` (ปิดด้วย `$preload_icon_font = false`) · `starter.html` มีตัวอย่าง · ทดสอบใน Chrome: ไฟล์ถูกดึงครั้งเดียว
- #78 `portal.css` padding ล่างของ sidebar ตอนพับเป็น 24px เท่าตอนกาง ก้นกล่องผู้ใช้ไม่ขยับ (ตัวกล่องเตี้ยลง 4 px เพราะรูปผู้ใช้ตอนพับเล็กลง 36 → 32px)
- #79 `assets/js/thirdparty/chart.LICENSE.md` บันทึกที่มา SHA-256 และวิธีตรวจ (ตรวจแล้วตรงกับ `dist/chart.umd.js` ของ `chart.js@4.4.1`) · **เพิ่ม `.gitattributes` `-text` ให้ `assets/js/thirdparty/*` และ `assets/fonts/*`** ไม่ให้ git แปลง line ending เมื่อ clone บน Windows (ไม่อย่างนั้น checksum จะเปลี่ยน)
- ข้อ #70 ใน CHANGELOG 1.5 ที่เขียนว่า "ยังไม่ทำ" = ถอนข้อแล้ว

**ผลกระทบกับระบบที่ใช้อยู่**
- ระบบที่เปิด `$self_host_fonts` จะมี preload เพิ่มอัตโนมัติ ถ้าระบบ override ไอคอนด้วย subset ของตัวเอง ให้ตั้ง `$preload_icon_font = false`
- ไม่มีผลกับระบบที่ใช้ CDN

## 1.5 — 21 ธ.ค. 2569
ตาม feedback **"รอบที่ 5 (IQC Portal) ตอบ v1.4"** ในไฟล์ `KIT-FEEDBACK-2569-12-21-r5.md` (#71–75) และข้อ #69–70 ที่ค้างจากรอบ 4

**self-host (🎛 เลือกเปิดได้ ค่าเริ่มต้นปิด ระบบเดิมไม่ต้องแก้)**
- #69 `assets/fonts/` (Prompt thai + latin 300–700 woff2 10 ไฟล์ ~155 KB, Material Symbols Outlined ชุดเต็ม ~3.9 MB, ไฟล์ license OFL-1.1 / Apache-2.0) + `assets/css/fonts.css` · PHP `$self_host_fonts = true` · README หัวข้อ "ใช้งานบน server ที่ออกเน็ตไม่ได้" (MIME `.woff2` ของ IIS ต้อง `remove` ก่อน `mimeMap` และ Apache) · DESIGN.md 1.2
- #71 `assets/js/thirdparty/chart.umd.min.js` (Chart.js **4.4.1** + license MIT) · PHP `$chart_src = 'local'` หรือ path / URL เอง · ยังล็อก 4.4.1 ระบบที่ self-host เองต้องใช้ 4.4.1 ตรงตัว (IQC ใช้ 4.4.7 ที่ kit ไม่ได้ทดสอบ ถ้าต้องการให้ยกเป็น 4.4.x ให้เสนอผ่าน feedback) · `tailwind.config.js` ไม่สแกน `assets/js/thirdparty/`
- ใช้ไฟล์จาก npm `@fontsource/prompt` 5.3.1, `material-symbols` 0.51.0, `chart.js` 4.4.1 (ตรวจสัญญาอนุญาตจากไฟล์ LICENSE ในแพ็กเกจแล้ว ทีมควรตรวจยืนยันก่อนแจกจริง)

**ยังไม่ทำ**
- #70 ไฟล์ subset ของ Material Symbols: README อธิบายวิธีทำเอง 2 แบบ (Google Fonts `icon_names`, `pyftsubset`) แต่**ยังไม่ได้ทดสอบ**และไม่ได้แจกไฟล์ subset (เครื่องที่ทำ kit ไม่มี fonttools)

**แก้ตามข้อเสนอ**
- #72 ตอนพับ padding บนของ sidebar เท่าตอนกาง (24px) โลโก้ไม่ขยับ
- #73 ไอคอนในโลโก้ตอนพับ 20px เท่าไอคอนเมนู
- #74 DESIGN.md 3.0c ใส่ตัวอย่างทับข้อความ `$confirm_leave` ด้วย `$kit_text`
- #75 ไฟล์ feedback รอบ 4 มีตารางสถานะต่อข้อ

**ผลกระทบกับระบบที่ใช้อยู่**
- เขียนทับตามปกติ หน้าตาเปลี่ยนเฉพาะโลโก้ตอนพับ (ถ้าระบบเปิด `$sidebar_collapsible`) ระบบที่ไม่ตั้ง `$self_host_fonts` / `$chart_src` ใช้ CDN เหมือนเดิม
- repo ใหญ่ขึ้น ~4.3 MB (ฟอนต์ + Chart.js)
- ถ้าระบบเคย self-host เอง (เช่น `fonts.css` ใน `app.css`) เปลี่ยนมาใช้ของ kit แล้วลบของตัวเองได้

## 1.4 — 21 ธ.ค. 2569
ตาม feedback **"Feedback ต่อ Webportal Design Kit — รอบที่ 4 (IQC Portal)"** ในไฟล์ `KIT-FEEDBACK-2569-12-21.md` ข้อ #60–68 (**#69–70 ฟอนต์ self-host / subset ของ Material Symbols ยังไม่ทำ** แยกเป็นรอบถัดไป เพราะต้องเพิ่มไฟล์ฟอนต์ + README)

**ฟีเจอร์ layout (🎛 เลือกเปิดได้ ระบบเดิมไม่ต้องแก้)**
- #60 + #61 sidebar พับเป็นแถบไอคอน 52px บน desktop · ปุ่มพับอยู่ใน sidebar (ขวาของโลโก้, ตอนพับวางทับโลโก้) · `portal.css` กฎใต้ `html.portal-nav-collapsed` · `portal-ui.js` `toggleSidebarCollapse()` + localStorage `portalNavCollapsed` + ป้ายชื่อเมนู · PHP `$sidebar_collapsible = true` (ค่าเริ่มต้นปิด) · `starter.html` เปิดไว้ให้ · DESIGN.md 3.1
- #62 `.portal-tip.tip-right` · `display` / `cursor` ของ `.portal-tip` ใช้ `:where()` (specificity 0) ให้ utility ทับได้ ใช้กับ `<a>` / `<button>` ได้ · DESIGN.md 4.18
- #64 `data-confirm-leave` ใน `portal-ui.js` ถามก่อนออกจากหน้า (คลิกกลาง / Ctrl / Shift ไม่ถาม) · PHP `$confirm_leave` ที่ลิงก์กลับ Webportal **ค่าเริ่มต้นไม่ถาม** (ต่างจากข้อเสนอเดิมที่ให้ถามทุกหน้า) · DESIGN.md 3.0c
- #65 count chip ท้ายเมนู: `$app_menu` รับ `'count'` · DESIGN.md 3.1

**ค่าเริ่มต้นที่เปลี่ยน (ผู้ใช้เห็น)**
- #63 header ติดด้านบน `sticky top-0 z-30` ทุกระบบที่อัป layout ปิดได้ด้วย `$header_sticky = false` (PHP) หรือเอา class ออก (HTML) · ลำดับ z-index ของ layout บันทึกใน DESIGN.md 3.1b

**บั๊ก / เอกสาร**
- #66 `tools/check-classes.py` แปลง `,` เป็น `\2c ` ก่อนค้น arbitrary value เช่น `grid-cols-[auto_minmax(0,1fr)]` ไม่ถูกรายงานว่า "ไม่พบ" อีก
- #67 DESIGN.md 0.2 กฎ 15 เพิ่มวิธีทำปุ่มที่ซ่อนด้วย `hidden` (ตัด `flex` ออกจากปุ่มข้อความล้วน / ห่อด้วย `<span>`) ไม่ใช้ `leading-10` ตามข้อเสนอ เพราะ class นี้ไม่มีใน `tailwind.css`
- #68 `tailwind/tailwind.config.js` ใช้ `content: { relative: true, files: [...] }` path คิดจากตำแหน่งไฟล์ config เสมอ (Tailwind 3.4.19 รองรับ)

**ผลกระทบกับระบบที่ใช้อยู่**
- เขียนทับ `portal.css` / `portal-ui.js` / `php/layout/*` ตามปกติ: หน้าตาเปลี่ยนเฉพาะ header ที่ติดด้านบน (ข้างบน) sidebar ยังกาง 288px เหมือนเดิมจนกว่าจะตั้ง `$sidebar_collapsible`
- ระบบที่ copy sidebar / header ไปแก้เอง (ไม่ใช้ `php/layout/`) ไม่ได้ฟีเจอร์ใหม่ ต้องรวม class ตัวจับ `portal-nav-*` เองตาม `starter.html`
- `$kit_text` มี key ใหม่ `collapse_menu`, `expand_menu`, `leave_title`, `leave_text`, `leave_ok`
- ไม่ได้ build `tailwind.css` ใหม่ (class ใหม่ทุกตัวมีอยู่แล้ว กฎของ sidebar พับเขียนใน `portal.css`)

## 1.3 — 9 ธ.ค. 2569
ตาม feedback **"Feedback ต่อ Webportal Design Kit — รอบที่ 3"** ในไฟล์ `KIT-FEEDBACK-2569-12-09.md` ข้อ #41, #43–59 (#42 ผู้เสนอถอนแล้ว · ส่วนที่ 0 ของไฟล์ = ข้อค้างรอบ 2 #31–40 ซึ่งแก้แล้วใน 1.2)
ทีม Webportal ตอบคำถาม 3 ข้อท้ายไฟล์: **รับ** หลัก "ล็อกหน้าตา ปล่อยวิธีทำ" · **ได้** sidebar หลาย group · **แยก** DESIGN.md

**ส่วนที่ 1 — ไฟล์ 🔒 ไม่มีช่องตั้งค่า**
- #41 sidebar ระบบลูกมีหลาย group ได้ — `php/layout/sidebar.php` รับ `$app_menu` แบบมี `items` (แบบเดิมใช้ได้เหมือนเดิม) group ที่มีหน้าปัจจุบันเปิดอยู่ ไม่มีเลยเปิด group แรก `'open' => true` บังคับเปิด · DESIGN.md 3.0c

**ส่วนที่ 2 — กฎที่แน่นเกินไป** (หลัก "ล็อกผลลัพธ์ที่ตาเห็น ปล่อยวิธีทำ" ใน DESIGN.md 0.1)
- #43 Date range — 🔒 หน้าตา / 🎛 จำนวน + ชื่อ preset (≤ 5) และช่องวันที่ 1 หรือ 2 ช่อง · DESIGN.md 4.17
- #44 Motion — หัวข้อใหม่ DESIGN.md 2.6 (มีหน้าที่, ≤ 600ms, ครั้งเดียว, เคารพ reduced motion ทั้ง CSS และ JS) · `portal-ui.js` เพิ่ม `portalReducedMotion()`, `countUp()` และปิด animation ของ Chart.js ให้เอง
- #45 Skeleton — บนพื้น content ใช้ `bg-neutral-200` (ข้อเสนอ `bg-neutral-200/70` ไม่มีใน `tailwind.css`), ความกว้างเลือกได้ · DESIGN.md 4.19
- #46 inline `style` สำหรับค่าที่มาจากข้อมูลทำได้ (สีต้องมาจาก token) · DESIGN.md 0.2 กฎ 5
- #47 JS utility ที่ไม่มี style (SortableJS, SheetJS ฯลฯ) ใช้ได้ ห้ามเฉพาะ library ที่มี style / ธีมของตัวเอง · DESIGN.md 0.2 กฎ 1, 1.2, 4.21 · AI-RULES ข้อ 5
- #48 กราฟหมวดเยอะ / มีลำดับ ใช้ไล่เฉดสีเดียวจาก `--s1` + ฟังก์ชัน `ramp()` · DESIGN.md 4.13
- #49 บันทึก `DESIGN.<ระบบ>.md` เฉพาะ component ที่ใช้ซ้ำหรือ pattern ใหม่ Tailwind utility ทั่วไปใช้ได้เลย · DESIGN.md 0.1 · AI-RULES ข้อ 4

**ส่วนที่ 3 — component ที่ขาด**
- #50 🐛 zone heading ซ่อนด้วย `hidden` ไม่หาย — ย้าย `flex` ไปที่ `<span>` ข้างใน (DESIGN.md 4.20, `examples/dashboard.html`) + กฎใหม่ DESIGN.md 0.2 กฎ 15 + `portal.css` บังคับ `[hidden]` ให้ซ่อนเสมอ
- #51 `.chart-scope` เพิ่มสีสถานะของกราฟ `--ok` `--warn` `--bad` `--info` (light + dark) · DESIGN.md 4.13
- #52 Progress bar เกิน 100% + แบบหลายท่อน · DESIGN.md 4.15
- #53 การ์ดที่คลิกได้ (ใหม่) · DESIGN.md 4.22
- #54 ตัวกรองแบบ modal + ชิปตัวกรองที่เลือก (ใหม่) · DESIGN.md 4.23
- #55 ส่วนพับ/กาง `<details>` (ใหม่) + `portal.css` ซ่อนลูกศรเดิมของ Safari · DESIGN.md 4.24

**ส่วนที่ 4 — โครงเอกสาร**
- #56 แยก `DESIGN.md` (กฎกลาง 1,016 บรรทัด จากเดิม 1,127) + `DESIGN.webportal.md` ใหม่ (ข้อ 3.0, markup + JS ของ sidebar 3.1, ส่วนเฉพาะ portal ของ header 3.1b, script 4.9 / 4.10 สำหรับหน้าที่ยังไม่โหลด `portal-ui.js`, ผลตรวจข้อ 9) เลขข้อตรงกัน DESIGN.md เหลือข้อความ "➡️ ย้ายไป" ไว้ที่ข้อเดิม
- #57 ป้าย 🔒 / 🧩 / 🎛 ที่หัวข้อทุกข้อใน 2–4 หัวข้อที่ผสมมีบรรทัด "🔒 ล็อก: … · 🎛 เลือกได้: …"
- #58 DESIGN.md 10.1 ง. ขั้นสุดท้าย "เปิด preflight กลับแล้วไล่ลบ `!`" (กับดัก ก.–ค. มีตั้งแต่ 1.2) เปลี่ยนชื่อ 10.1 เป็น "กับดักที่เจอบ่อยระหว่างย้าย"
- #59 README "อัปเดตเป็นเวอร์ชันใหม่" แยกรายชื่อไฟล์ที่เขียนทับได้ / รวมเอง / ห้ามทับ · ไฟล์ feedback ของระบบลูกเก็บที่ `docs/kit-feedback/` · DESIGN.md 11, 12

**อื่นๆ**
- DESIGN.md 5 (Page patterns) และ 8 (Checklist) เพิ่มรายการตาม component / กฎใหม่
- `tailwind/tailwind.config.js` เพิ่ม `../DESIGN.webportal.md` ใน `content` ไม่อย่างนั้นถ้า build ใหม่ class ที่มีแค่ในไฟล์นั้นจะหาย
- ไม่ได้ build `tailwind.css` ใหม่ (class ใหม่ทุกตัวในเอกสารมีอยู่แล้ว)

**ผลกระทบกับระบบที่ใช้อยู่**
- `portal.css` `[hidden]` ใช้ `!important` หน้าไหนที่ตั้งใจแสดง element ที่มี attribute `hidden` ด้วย class (ไม่ควรมี) จะถูกซ่อน
- `$app_menu` แบบเดิมไม่ต้องแก้ · AI ของระบบลูกอ่าน DESIGN.md สั้นลง ส่วนหน้าใน repo webportal ต้องอ่าน `DESIGN.webportal.md` เพิ่ม (AI-RULES ข้อ 1 บอกแล้ว)

**ไฟล์ที่แก้ (ไฟล์ใหม่ 1 + แก้ 18)**

| ไฟล์ | แก้อะไร |
|---|---|
| `DESIGN.webportal.md` | **ใหม่** ส่วนที่ย้ายออกจาก DESIGN.md (#56) |
| `DESIGN.md` | เวอร์ชัน, 0.1 (#49 + หลักการ), 0.2 กฎ 1 / 5 / 14 / 15 ใหม่ (#46 #47 #50), 1.2 (#47), 2.6 ใหม่ (#44), 3.0 / 3.1 / 3.1b / 9 ย้ายออก (#56), 3.0c (#41), 3.2, 4.9 / 4.10 ย้าย script ออก, 4.13 (#48 #51), 4.15 (#52), 4.17 (#43), 4.19 (#45), 4.20 (#50), 4.21 (#47), 4.22–4.24 ใหม่ (#53–55), 5, 8, 10.1 ง. (#58), 11, 12 (#59), ป้ายระดับทุกหัวข้อ (#57) |
| `php/layout/sidebar.php` | หลาย group (#41) |
| `php/layout/head.php` | `$kit_version = '1.3'` + เลขเวอร์ชัน |
| `php/layout/header.php`, `php/layout/footer.php` | เลขเวอร์ชัน |
| `php/page-example.php` | comment ตัวอย่าง `$app_menu` แบบหลาย group |
| `assets/js/portal-ui.js` | `portalReducedMotion()`, `countUp()`, ปิด animation Chart.js (#44) + เลขเวอร์ชัน |
| `assets/css/portal.css` | `--ok` `--warn` `--bad` `--info` (#51), `[hidden]` (#50), `details > summary.list-none` (#55) + เลขเวอร์ชัน |
| `examples/dashboard.html` | zone heading (#50) + เลขเวอร์ชัน |
| `AI-RULES.md`, `.github/copilot-instructions.md` | ข้อ 1 (#56 + หลักการ), 2, 4 (#49), 5 (#47) + เลขเวอร์ชัน (สองไฟล์เนื้อหาเหมือนกัน) |
| `README.md` | ตารางไฟล์, "อัปเดตเป็นเวอร์ชันใหม่" (#59), build CSS, ตรวจแล้ว + เลขเวอร์ชัน |
| `tailwind/tailwind.config.js` | `content` เพิ่ม `../DESIGN.webportal.md` |
| `starter.html` | เลขเวอร์ชันใน comment หัวไฟล์ |
| `webportal/template.php` | comment อ้าง `DESIGN.webportal.md` ข้อ 3.0 |
| `KIT-FEEDBACK-2569-12-09.md` | กล่องสถานะ + คำตอบ 3 ข้อ, ส่วนที่ 0 สถานะเป็น ✅ v1.2, คอลัมน์ "สถานะ" ส่วนที่ 1–4 |
| `KIT-FEEDBACK.md` | บรรทัดชี้ไปไฟล์รอบที่ 3 |
| `CHANGELOG.md` | หัวข้อ 1.3 นี้ |

ไม่ได้แก้: `CLAUDE.md`, `AGENTS.md`, `.cursor/rules/` (ชี้ไป AI-RULES / DESIGN อยู่แล้ว), `assets/css/tailwind.css`

**ทดสอบแล้ว**
- `php -l` ผ่านทุกไฟล์ใน `php/`, `node --check assets/js/portal-ui.js` ผ่าน
- render `sidebar.php` จริง 5 กรณี: แบบ 1 group (`/app/`, `/app/list.php`) ทำงานเหมือนเดิม · หลาย group: `/app/sales.php` เปิด group รายงาน, `/app/users.php` เปิด group ตั้งค่า, หน้าที่ไม่อยู่ในเมนูเปิด group แรก · ตัวแปร `$h`, `$m` ของหน้าไม่ถูกทับ
- `tools/check-classes.py` กับ `DESIGN.md`, `DESIGN.webportal.md`, `examples/dashboard.html`, `php/layout/sidebar.php`, `php/page-example.php` ไม่พบ Tailwind class ที่ขาด (ที่ขึ้น "ไม่พบ" เป็นคำที่ไม่ใช่ class เช่น `th-TH`, `data-keep` เหมือนก่อนแก้)
- code block ใน `DESIGN.md` / `DESIGN.webportal.md` เปิด–ปิดครบ, ตาราง feedback จำนวนคอลัมน์ครบทุกแถว
- ยังไม่ได้ทดสอบใน browser: `countUp()`, ส่วนพับ/กาง `<details>` บน Safari

## 1.2 — 9 ธ.ค. 2569
ตาม feedback **รอบที่ 2 — Feedback ต่อ kit v1.1 (3 ธ.ค. 2569, หลังใช้งานจริงใน all_report)** ใน `KIT-FEEDBACK.md` ข้อ #31–40

**แก้บั๊ก `php/layout/`**
- #31 เมนูไม่ active เมื่อเปิดด้วย URL โฟลเดอร์ — `sidebar.php` ถือว่า path ที่ลงท้าย `/` (เช่น `/all_report/`) และ href ที่ไม่มี path เป็น `index.php`
- #32 `$h ??` ชนกับตัวแปรของหน้า — layout ใช้ `$kit_h` ของตัวเอง และเปลี่ยนตัวแปรภายในทั้งหมดเป็น prefix `$kit_` (`$kit_wrap`, `$kit_m`, `$kit_on`, `$kit_is_active` …) หน้าใช้ `$h`, `$m`, `$wrap` ได้ตามปกติ

**เพิ่มตัวแปรใน `php/layout/`** (markup / class ไม่เปลี่ยน)
- #33 รองรับภาษาอังกฤษ — `$html_lang` (`'th'` / `'en'`) เปลี่ยน `<html lang>` และข้อความของ layout (กลับ Webportal, ออกจากระบบ, เปิด/ปิดเมนู, เมนูหลัก, รหัส) ให้เอง ทับบางคำได้ด้วย `$kit_text`
- #33 `portal-ui.js` — `confirmDialog()` ใช้ข้อความเริ่มต้นตาม `<html lang>` (Confirm / Cancel เมื่อเป็น `en`)
- #34 `$extra_head` — ใส่ `<link>` / `<meta>` เพิ่มใน `<head>` (เช่น Font Awesome ช่วง migrate)
- #35 cache-busting — `tailwind.css`, `portal.css`, `app.css`, `portal-ui.js` ต่อท้าย `?v=<filemtime>` ให้เอง (คำนวณ path จาก `$asset_base` หรือกำหนด `$asset_dir` เอง หาไฟล์ไม่เจอใช้เลขเวอร์ชัน kit)

**DESIGN.md**
- #36 ข้อ 10.1 ก. ผลข้างเคียงของ `preflight: false` (เส้น `border` หาย, ปุ่มพื้นเทา) + snippet reset ด้วย `:where()` สำหรับ `app.css`
- #37 ข้อ 10.1 ข. ตัวที่ scroll เปลี่ยนจาก `window` เป็น `<main>` (`window.scroll`, `html { overflow-x: hidden }` เลิกทำงาน)
- #38 ข้อ 10.1 ค. เลิก `important: true` แล้ว utility แพ้ CSS เดิม + วิธีแก้
- #39 ข้อ 3.1b เมนูขวาของ header เป็น 🎛 ตรงกับข้อ 0.1 / `$header_right` (ปุ่ม action ของหน้ายังอยู่ที่ page heading)
- #40 ข้อ 4.17 Date range "กำหนดเอง" ใช้ช่องวันที่ช่องเดียวได้เมื่อระบบเลือกวันเดียว
- ข้อ 3.0b อธิบายตัวแปรใหม่, cache-busting, กฎ prefix `$kit_`, การหาเมนู active

**อื่นๆ**
- เลขเวอร์ชัน 1.2 ที่หัว `DESIGN.md`, `portal.css`, `portal-ui.js`, `php/layout/*.php`, `AI-RULES.md`, `.github/copilot-instructions.md`, `README.md`, `starter.html`, `examples/dashboard.html`
- `php/page-example.php` แสดงตัวแปรเสริมใหม่
- `KIT-FEEDBACK.md` ใส่สถานะของแต่ละข้อ

**ไฟล์ที่แก้ (15 ไฟล์ ไม่มีไฟล์ใหม่ / ลบ)**

| ไฟล์ | แก้อะไร |
|---|---|
| `php/layout/head.php` | เขียนใหม่: `$kit_h`, `$html_lang`, `$kit_text`, `$extra_head`, `$asset_dir`, `?v=` cache-busting (#32–35) |
| `php/layout/sidebar.php` | หาเมนู active ใหม่ (URL ลงท้าย `/` = `index.php`) (#31), ตัวแปรภายใน `$kit_` (#32), ข้อความจาก `$kit_text` (#33) |
| `php/layout/header.php` | ตัวแปรภายใน `$kit_` (#32), aria-label จาก `$kit_text` (#33), comment `$header_right` (#39) |
| `php/layout/footer.php` | ใช้ `$kit_h` (#32), โหลด `portal-ui.js` แบบมี `?v=` (#35) |
| `php/page-example.php` | comment ตัวอย่างตัวแปรเสริมใหม่ |
| `assets/js/portal-ui.js` | `confirmDialog()` ข้อความเริ่มต้นตาม `<html lang>` (#33) + เลขเวอร์ชัน |
| `assets/css/portal.css` | เลขเวอร์ชันที่หัวไฟล์เท่านั้น (เนื้อ CSS ไม่เปลี่ยน) |
| `DESIGN.md` | เลขเวอร์ชัน, ข้อ 3.0b, 3.1b (#39), 4.17 (#40), ข้อ 10.1 ใหม่ (#36–38) |
| `CHANGELOG.md` | หัวข้อ 1.2 นี้ |
| `KIT-FEEDBACK.md` | กล่องสถานะ + คอลัมน์ "สถานะ" ในตารางรอบที่ 2 |
| `README.md` | เลขเวอร์ชัน + ผลทดสอบ layout ในหัวข้อ "ตรวจแล้ว" |
| `AI-RULES.md`, `.github/copilot-instructions.md` | เลขเวอร์ชันในหัวไฟล์ |
| `starter.html`, `examples/dashboard.html` | เลขเวอร์ชันใน comment หัวไฟล์ |

ไม่ได้แก้: `AGENTS.md`, `CLAUDE.md`, `.cursor/rules/` (ไม่มีเลขเวอร์ชัน), `assets/css/tailwind.css` (ไม่มี class ใหม่ ไม่ต้อง build)

**ทดสอบแล้ว**
- `php -l` ผ่านทุกไฟล์ใน `php/`
- render layout จริง: `/all_report/` และ `/all_report/index.php` → เมนูภาพรวม active, `/all_report/list.php?x=1` → เมนูรายการ active
- หน้าที่ใช้ `$h` เป็นตัวนับ loop ไม่ fatal, ตัวแปร `$m` ของหน้าไม่ถูกทับ
- `$html_lang = 'en'` → `lang="en"` + ข้อความ layout ภาษาอังกฤษ, ไฟล์ CSS/JS ได้ `?v=<filemtime>`
- `tools/check-classes.py` กับ `php/layout/*.php`, `php/page-example.php` ไม่พบ class ที่ขาด
- `node --check assets/js/portal-ui.js` ผ่าน

**ยังไม่ได้ทำ**
- #19 Shared session / Login ระหว่าง portal กับระบบลูก (รอทีม Webportal กำหนดแนวทาง)

## 1.1 — 3 ธ.ค. 2569
ตาม feedback จากระบบ all_report (`KIT-FEEDBACK.md`)

**โครงกฎ**
- แบ่งกฎ 3 ระดับ: 🔒 Locked / 🧩 Extendable / 🎛 Configurable (DESIGN.md ข้อ 0.1)
- เลิก "ห้าม `<style>`" → CSS เพิ่มได้ 1 ไฟล์ต่อระบบ `assets/css/app.css` (prefix `app-`)
- Dark mode ไม่บังคับจนกว่า portal มีปุ่มสลับ
- ใช้สีตาม portal (ยังไม่ใช้สี Brand Guide)

**ไฟล์ใหม่**
- `assets/css/portal.css` — CSS กลาง (เดิมต้อง copy จากข้อ 3.2 ไปวางเอง)
- `assets/js/portal-ui.js` — sidebar, modal, `confirmDialog()`, `showToast()` (สร้าง markup confirm ให้เอง)
- `php/layout/{head,sidebar,header,footer}.php` + `php/page-example.php` — layout สำหรับระบบลูกที่เป็น PHP
- `examples/dashboard.html` — ตัวอย่าง component แดชบอร์ดครบชุด

**อ่านง่ายขึ้น (accessibility)**
- ข้อความรอง `/50` `/60` → `/70` (contrast ≈ 4.6:1) portal.css ยกค่าให้หน้าเก่าอัตโนมัติ
- ตัวอักษรเล็กสุด `text-xs` เลิก `text-[9px]` `[10px]` `[11px]` (ยกเว้นตัวเลขแจ้งเตือน)
- focus ring อัตโนมัติบนปุ่ม/ลิงก์, สถานะต้องมีไอคอน/ข้อความประกอบ, เคารพ `prefers-reduced-motion`
- `min-width` ของตารางใช้เฉพาะใน `.responsive-table-wrap`

**Component ใหม่ (ข้อ 4.14–4.21)**
- stat + trend, progress bar, hero card (≤ 1 ใบ/หน้า), date range, tooltip, skeleton, zone heading, รายการจัดลำดับ
- กราฟ: line, combo, sparkline, มือถือ, สีประจำหมวด, palette ย้ายเข้า portal.css

**หัวข้อใหม่**
- 2.5 ตัวเลขและวันที่ (ย่อ `ลบ.`, พ.ศ. ทุกระบบ)
- 3.0c sidebar แบบสั้นของระบบลูก + ปุ่ม "กลับ Webportal" (โลโก้ CorpPortal เป็นของจริง)
- 10 คู่มือย้ายระบบเดิม (CDN → build, preflight, Font Awesome → Material Symbols)
- 11 ไฟล์ใน kit, 12 เวอร์ชันและการเสนอแก้

**แก้หลังทดสอบ (AI สร้าง sales.php จาก kit)**
- `$asset_base` ค่าเริ่มต้น `'.'` + อธิบายให้ชัด, ตัวอย่าง PHP ซ่อนกล่องผู้ใช้เมื่อไม่มีชื่อ
- เมนูทุกอันของระบบลูก (รวมตั้งค่า) อยู่ใน group เดียว, class ครบของ notice info/success/error
- เพิ่ม `tools/check-classes.py`, loading state จำเป็นเฉพาะตารางที่โหลดด้วย JS

**ยังไม่ได้ทำ**
- Login (ยังไม่กำหนด)

## 1.0 — 2 ธ.ค. 2569
- รุ่นแรก: DESIGN.md, starter.html, tailwind.css, webportal/template.php, ไฟล์ตั้งค่า AI

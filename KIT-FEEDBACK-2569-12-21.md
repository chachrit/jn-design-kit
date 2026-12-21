# Feedback ต่อ Webportal Design Kit — รอบที่ 4 (IQC Portal)

| | |
|---|---|
| **จากโปรเจกต์** | **IQC Portal** (`inspection`) — ระบบตรวจรับวัตถุดิบ (PHP 8.2 ไม่มี framework, XAMPP / IIS, repo แยกจาก webportal เข้าผ่านลิงก์จาก portal) |
| **วันที่** | 21 ธ.ค. 2569 |
| **kit ที่ใช้** | v1.3 (9 ธ.ค. 2569) |
| **สถานะการใช้ kit** | ย้ายครบทุกหน้า (dashboard, ฟอร์มใบตรวจ, หน้ารายละเอียด, ส่งรายงาน, รายงานประจำเดือน, ตั้งค่า 4 หน้า, error) — `portal.css` / `portal-ui.js` / `DESIGN.md` / `AI-RULES.md` ตรงกับ kit ทุกไบต์, CSS ของระบบอยู่ใน `assets/css/app.css` ไฟล์เดียว |
| **รอบก่อนหน้า** | รอบ 1–3 (ข้อ 1–59) อยู่ใน `KIT-FEEDBACK.md` และ `KIT-FEEDBACK-2569-12-09.md` ของ kit |
| **บันทึกของระบบ** | `DESIGN.iqc.md` (ส่วนที่ต่อเติมจาก kit) |

> **ไม่มีข้อไหนขอเปลี่ยนหน้าตาเดิมของ portal** — sidebar ตอนกาง, header, การ์ด, ปุ่ม, สี ใช้ตาม kit ทุกอย่าง
> ข้อเสนอรอบนี้ส่วนใหญ่เป็น **ฟีเจอร์ที่ IQC เพิ่มเองแล้วใช้ได้ดี** (ประกอบจาก token ของ kit) อยากให้ kit มีเป็นแบบมาตรฐาน ระบบถัดไปจะได้ไม่ต้องทำเองคนละแบบ

| กลุ่ม | ข้อ |
|---|---|
| **ฟีเจอร์ใหม่ของ layout** (ขอให้ kit รับไปเป็นมาตรฐาน) | 60–65 |
| **บั๊ก / จุดที่เอกสารไม่ชัด** (ผู้ใช้มองไม่เห็น) | 66–70 |

**สถานะ (อัปเดต 21 ธ.ค. 2569)**

| ข้อ | สถานะ | หมายเหตุ |
|---|---|---|
| #60–61 | ✅ v1.4 | `$sidebar_collapsible` ค่าเริ่มต้นปิด |
| #62 | ✅ v1.4 | |
| #63 | ✅ v1.4 | เปิดเป็นค่าเริ่มต้น ปิดด้วย `$header_sticky = false` |
| #64 | ✅ v1.4 | ปรับ: ค่าเริ่มต้น**ไม่ถาม** เปิดด้วย `$confirm_leave` / `data-confirm-leave` |
| #65 | ✅ v1.4 | |
| #66 | ✅ v1.4 | |
| #67 | ✅ v1.4 | ปรับ: ไม่ใช้ `leading-10` (ไม่มีใน `tailwind.css`) ตัด `flex` / ห่อ `<span>` แทน |
| #68 | ✅ v1.4 | |
| #69–70 | ⏳ v1.5 | ฟอนต์ self-host + subset ไอคอน (รอบ 5 เสนอให้ใช้ของ IQC เป็นต้นแบบ) |

---

## ส่วนที่ 1 — ฟีเจอร์ใหม่ของ layout

### #60 พับ sidebar บน desktop เป็น "แถบไอคอน" (icon rail) ⭐ ข้อหลัก

**ปัญหา:** kit มี sidebar แค่ 2 สถานะ คือ กาง 288px (desktop) กับ drawer (< 1024px) หน้าที่มีตารางกว้างหรือฟอร์มยาว (dashboard รายการ defect 7 คอลัมน์, ฟอร์มใบตรวจ) ผู้ใช้อยากได้พื้นที่เพิ่ม รุ่นแรกของ IQC ทำปุ่มพับแบบซ่อน sidebar ทั้งแถบ (`display:none`) แต่ผู้ใช้ต้องกางกลับทุกครั้งที่จะเปลี่ยนหน้า

**ที่ IQC ทำ (ใช้งานจริงแล้ว ผู้ใช้ชอบ):** ตอนพับ sidebar เหลือแถบไอคอนกว้าง **52px** ยังกดเมนูได้ทุกตัว (แนวเดียวกับ Gemini / Google apps)

| ส่วน | ตอนกาง (เหมือน kit เดิม 100%) | ตอนพับ |
|---|---|---|
| ความกว้าง | 288px | 52px (padding ซ้ายขวา 8px) |
| brand | โลโก้ + CorpPortal / Internal Hub + ปุ่มพับ (ข้อ #61) | โลโก้อย่างเดียว ชี้/Tab แล้วกลายเป็นปุ่มกาง |
| กลับ Webportal | ไอคอน + ข้อความ | ไอคอน |
| group เมนู | ปุ่ม group + เมนูย่อยยุบ/กาง | **ซ่อนหัว group** เมนูย่อยทุก group แสดงเป็นไอคอนเรียงกัน คั่น group ด้วยเส้น `border-t` |
| รายการเมนู | ไอคอน `text-sm` + ข้อความ | ไอคอน 20px ในปุ่ม 36×36 `rounded-lg` active คง `bg-primary/10` |
| ตัวเลขบนเมนู (count chip) | chip ตัวเลข | จุด 8px มุมขวาบนของไอคอน (ตัวเลขยังอยู่ในป้ายชื่อและ screen reader) |
| ชื่อเมนู | ข้อความ | ซ่อนแบบ **sr-only** (ไม่ใช่ `display:none`) screen reader ยังอ่านชื่อได้ + ป้ายชื่อด้านขวาเมื่อชี้ / Tab (ข้อ #62) |
| กล่องผู้ใช้ | รูป + ชื่อ + รหัส | รูป 32px อย่างเดียว ชี้แล้วมีป้ายชื่อ |
| จำสถานะ | – | `localStorage` + script สั้นใน `<head>` ใส่ class ก่อน paint (ไม่กระพริบตอนโหลด) |
| มือถือ (< 1024px) | drawer เดิมของ kit | ไม่กระทบ (กฎทั้งหมดอยู่ใน `@media (min-width:1024px)`) |

**วิธีทำ (ไม่แตะ markup ตอนกาง):** ติด class ตัวจับ (`app-nav-brand`, `app-nav-logo`, `app-nav-text`, `app-nav-group`, `app-nav-group-btn`, `app-nav-sub`, `app-nav-count`, `app-nav-user`) + attribute `data-nav-tip="ชื่อเมนู"` ใน sidebar แล้วเขียนกฎทั้งหมดใต้ `html.app-nav-collapsed` ใน `app.css` (~40 บรรทัด) ตอนกาง class เหล่านี้ไม่มีผลใดๆ

**ข้อเสนอ:**
1. `portal.css` เพิ่มกฎชุดนี้ (เปลี่ยน prefix เป็น `portal-nav-*` / `html.portal-nav-collapsed`)
2. `portal-ui.js` เพิ่ม `toggleSidebarCollapse()` + จำใน localStorage (key กลาง เช่น `portalNavCollapsed`) + sync `aria-expanded` และไอคอน `left_panel_close` ↔ `left_panel_open`
3. `php/layout/sidebar.php` / `starter.html` ใส่ class ตัวจับ + `data-nav-tip` ให้ครบ ตัวแปร `$sidebar_collapsible = true` เปิดใช้ (ค่าเริ่มต้นปิด ระบบเดิมไม่กระทบ)
4. `php/layout/head.php` ใส่ script pre-paint ตอนเปิดใช้
5. DESIGN.md ข้อ 3.1 / 3.0c เพิ่มหัวข้อ "พับเป็นแถบไอคอน (🎛)"

**หลักฐาน:** IQC `assets/css/app.css` (บล็อก "พับ sidebar บน desktop"), `partials/header.php`, `assets/js/shell.js` · commits `f85e282`, `a361b71`, `0258590`

### #61 ปุ่มพับ/กางอยู่ใน sidebar ไม่ใช่ใน header

**ปัญหา:** ถ้ามีปุ่มพับ ตำแหน่งที่คนคิดถึงคือ header (ข้างปุ่ม ☰) แต่พอพับแล้วปุ่มอยู่ห่างจากสิ่งที่มันควบคุม และ header ซ้ายแน่นขึ้น

**ที่ IQC ทำ:** ตอนกาง ปุ่ม `left_panel_close` (`size-9 rounded-lg` แบบ icon button) อยู่ **ขวาของโลโก้** ในแถว brand ตอนพับ ปุ่มวางทับตำแหน่งโลโก้ (`opacity:0`) ชี้เมาส์หรือ Tab แล้วโลโก้จางหายและปุ่ม `left_panel_open` ขึ้นแทน พร้อมป้าย "กางเมนู" header กลับมาเหลือ ☰ (มือถือ) + ชื่อหน้า + เมนูขวา ตามข้อ 3.1b เดิม

**ข้อเสนอ:** ใช้รูปแบบนี้เป็นมาตรฐานของข้อ #60 (ปุ่มอยู่ใน `sidebar.php`) — ใช้ `:has(:focus-visible)` ให้คีย์บอร์ดเห็นปุ่มด้วย

### #62 Tooltip ด้านขวา (`tip-right`)

**ปัญหา:** `.portal-tip` (ข้อ 4.18) มีแค่ด้านบน / ด้านล่าง (`tip-below`) ป้ายชื่อในแถบไอคอนต้องออกด้านขวา และต้องใช้กับ `<a>` / `<button>` ที่ไม่ใช่ `cursor: help`

**ที่ IQC ทำ:** `::after { content: attr(data-nav-tip) }` หน้าตาเดียวกับ `.portal-tip` ทุกค่า (สี `#3c3c39`, `text-xs`, padding, radius, เงา, z-index 60) แต่ `left: calc(100% + 12px); top: 50%` แสดงตอน `:hover` และ `:focus-visible`

**ข้อเสนอ:** เพิ่ม modifier `.portal-tip.tip-right` ใน `portal.css` และแยกกฎหน้าตาของ tooltip ให้ใช้กับ element อื่นได้ (เช่น `[data-tip]` ที่ไม่บังคับ `display:inline-flex` / `cursor:help`)

### #63 Header ติดด้านบน (sticky)

**ปัญหา:** header ของ kit อยู่ใน `<main class="overflow-y-auto">` และไม่ sticky พอเลื่อนหน้ายาว กระดิ่ง / ปุ่มเมนูเลื่อนหายไปด้วย IQC รุ่นเดิมก่อนย้ายมา kit เป็น sticky ผู้ใช้ชินแล้ว

**ที่ IQC ทำ:** เติม `sticky top-0 z-30` ที่ `<header>` (เป็นลูกตรงของ `<main>` ที่ scroll จึงใช้ได้) z-30 ต่ำกว่า overlay ของ drawer (40) และ modal / confirm (50) ส่วน popover อยู่ top layer อยู่แล้ว

**ข้อเสนอ:** ใส่ `sticky top-0 z-30` ใน header ของ kit เป็นค่าเริ่มต้น หรือเป็นตัวเลือก 🎛 (`$header_sticky`) และบันทึกลำดับ z-index ของ layout ไว้ในข้อ 3

### #64 ถามยืนยันก่อน "กลับ Webportal"

**ปัญหา:** ลิงก์กลับ Webportal อยู่บนสุดของ sidebar กดพลาดง่าย ถ้ากำลังกรอกฟอร์มยาว (ใบตรวจ) ข้อมูลหายทั้งหมด

**ที่ IQC ทำ:** ลิงก์มี `data-portal-leave` คลิกซ้ายธรรมดาจะถาม `confirmDialog({ title: 'กลับไปหน้า Portal?', text: 'ข้อมูลที่ยังไม่ได้บันทึกในหน้านี้จะหายไป', okText: 'กลับ Portal', danger: false, icon: 'logout' })` ก่อน ส่วนคลิกกลาง / Ctrl / Meta / Shift / Alt + คลิก เปิดแท็บใหม่ตามปกติไม่ถาม

**ข้อเสนอ:** `portal-ui.js` รองรับ `data-portal-leave` (หรือ `data-confirm-leave="ข้อความ"`) ให้ทุกระบบ ใส่ไว้ในลิงก์กลับ Webportal ของ `sidebar.php` เป็นค่าเริ่มต้น

### #65 Count chip ในเมนู sidebar

**ปัญหา:** ระบบที่มีตัวเลขบนเมนู (เช่น "รอพิจารณา 2") ถ้าใช้ `bg-primary text-white` กฎใน `portal.css` (`#sidebar-drawer .bg-primary.text-white`) จะทับเป็นเทาอ่อน ตัวเลขอ่านไม่ออก kit ไม่มีแบบ chip สำหรับเมนู

**ที่ IQC ทำ:** `ml-auto px-2 py-0.5 rounded-full bg-neutral-100 text-primary/70 text-xs font-semibold tabular-nums` (หน้าตาเดียวกับ count chip ข้อ 4.7) ตอนพับเป็นจุด (ข้อ #60)

**ข้อเสนอ:** เพิ่มใน DESIGN.md ข้อ 3.1 + `sidebar.php` รับ `count` ในแต่ละรายการของ `$app_menu`

---

## ส่วนที่ 2 — บั๊ก / จุดที่เอกสารไม่ชัด

| # | ตรงไหน | ปัญหาที่เจอ | ข้อเสนอ |
|---|---|---|---|
| 66 | `tools/check-classes.py` | arbitrary value ที่มี comma รายงานว่า "ไม่พบ" ทั้งที่มีใน `tailwind.css` เช่น `max-w-[min(96vw,1200px)]`, `grid-cols-[minmax(0,9.5rem)_…]` เพราะ Tailwind escape comma เป็น `\2c ` ในไฟล์ build | ใน `esc()` แปลง `,` เป็น `\2c ` ก่อนค้น (หรือ unescape ฝั่ง CSS ก่อนเทียบ) |
| 67 | DESIGN.md ข้อ 0.2 กฎ 15 + snippet ปุ่มข้อ 4.2 | ปุ่มทุกแบบในข้อ 4.2 มี `flex` / `inline-flex` ถ้า JS ซ่อนปุ่มด้วย `btn.hidden = true` จะผิดกฎ 15 ทันที (IQC เจอที่ปุ่ม "ดู" ของ select เดือน) ตอนนี้ `portal.css` กันไว้ให้จึงไม่พังจริง แต่ reviewer / AI จับเป็นข้อผิดทุกครั้ง | กฎ 15 เพิ่มตัวอย่างปุ่มที่ซ่อนด้วย `hidden`: ตัด `flex items-center gap-2` แล้วใช้ `leading-10` (ปุ่มข้อความล้วน) หรือห่อด้วย `<span>` |
| 68 | `tailwind/tailwind.config.js` | `content` เป็น path `../…` ซึ่ง Tailwind v3 คิดจาก **cwd** ระบบที่ build จาก root ของโปรเจกต์ (`npm run build` ที่ root ชี้ `-c tailwind/tailwind.config.js`) ได้ CSS ที่ไม่มี class ของหน้าเลย โดยไม่มี error | ใช้ `content: { relative: true, files: [...] }` ให้ path คิดจากตำแหน่งไฟล์ config เสมอ |
| 69 | DESIGN.md ข้อ 1.2 (`<head>`) | ใช้ Google Fonts CDN ทั้ง Prompt และ Material Symbols server ภายในหลายเครื่องออกเน็ตไม่ได้ IQC ต้อง self-host เอง (`assets/fonts/*.woff2` + `fonts.css`) และ IIS ไม่รู้จัก `.woff2` จนต้องเพิ่ม `<remove fileExtension=".woff2"/>` + `<mimeMap … mimeType="font/woff2"/>` ใน `web.config` (ถ้าไม่ `remove` ก่อน IIS ที่มี mapping อยู่แล้วจะตอบ 500) | kit แจก `assets/fonts/` + `assets/css/fonts.css` เป็นทางเลือก 🎛 และเขียนวิธีตั้ง MIME ของ IIS / Apache ใน README |
| 70 | Material Symbols (self-host) | ไฟล์ variable font ทั้งชุด ~3.9 MB พร้อม `font-display: block` ครั้งแรกที่เปิด (ยังไม่ cache) ไอคอนว่างได้ ~3 วินาที | แจกไฟล์ subset เฉพาะไอคอนในข้อ 6 + ที่ layout ใช้ หรือแนะนำ `&icon_names=` ตอนดาวน์โหลด |

---

## คำถามถึงทีม Webportal

ข้อ #60–61 (แถบไอคอน) ถ้ารับเข้า kit จะใช้ใน **webportal เอง** ด้วยไหม (sidebar ของ portal มีหลาย group และเมนูย่อยเยอะ ตอนพับอาจต้องเป็น flyout แทนการแสดงไอคอนเรียงทั้งหมด) — IQC มี 2 group / 7 เมนูจึงเรียงได้หมด

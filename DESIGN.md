# Webportal Design System (DESIGN.md)

> **เวอร์ชัน 1.6 · 21 ธ.ค. 2569** (ดูการเปลี่ยนแปลงใน `CHANGELOG.md` · ต้นฉบับและวิธีเสนอแก้ ข้อ 12)

> ไฟล์กลางสำหรับ dev และ AI (Claude / Copilot / Cursor) ใช้อ่านก่อนสร้างหรือแก้หน้าเว็บที่จะอยู่ใน/เชื่อมกับ **Webportal (CorpPortal – Internal Hub)**
> เป้าหมาย: ทุกระบบที่ dev แยกกัน ต้องหน้าตาเหมือนเป็นเว็บเดียวกัน
> ที่มา: วิเคราะห์จากหน้าจริง **56 หน้า** ทุกเมนูใน sidebar + source `pages/includes/{head,header,sidebar,footer}.php`, `home.php`, `mytasks.php`, `pages/it/*`, `tools/tailwind/tailwind.config.js` (2 ธ.ค. 2569)
> ⚠️ `pages/template.php` **รุ่นเก่า** (มี `cdn.tailwindcss.com`, พื้นครีม, `font-black`) ห้ามใช้เป็นต้นแบบ รุ่นใหม่ (2 ธ.ค. 2569, ทำตาม `DESIGN.webportal.md` ข้อ 3.0) ใช้ได้ ระบบแยก repo ให้เริ่มจาก `starter.html` ใน Design Kit
> ค่า "มาตรฐาน" ในไฟล์นี้ = pattern ที่ใช้บ่อยที่สุด/สะอาดที่สุดในระบบปัจจุบัน ส่วนที่ต่างไปจากนี้ดู `DESIGN.webportal.md` ข้อ 9
> 📎 **ไฟล์นี้ = กฎกลางที่ทุกระบบใช้** ส่วนที่ใช้เฉพาะ repo webportal (โครง PHP ข้อ 3.0, markup + JS ของ `includes/sidebar.php` / `header.php`, script สำหรับหน้าที่ยังไม่โหลด `portal-ui.js`, ผลตรวจ 56 หน้าข้อ 9) อยู่ใน **`DESIGN.webportal.md`** (เลขข้อตรงกัน) ระบบลูกไม่ต้องอ่าน

---

## 0. กฎหลัก

### 0.1 ระดับของกฎ

ความรู้สึกว่า "เป็นเว็บเดียวกัน" มาจากของไม่กี่อย่าง จึงล็อกเฉพาะส่วนนั้นให้แน่น ส่วนอื่นปล่อยให้ระบบปรับได้

**หลัก (v1.3): ล็อกผลลัพธ์ที่ตาเห็น ปล่อยวิธีทำ** ถ้าวิธีทำต่างกันแต่หน้าตาออกมาเหมือน portal (สี ฟอนต์ ไอคอน radius ขนาด การ์ด ปุ่ม layout) ถือว่าทำตามกฎ ทุกหัวข้อในข้อ 2–4 ติดป้ายระดับไว้ที่หัวข้อ หัวข้อที่ผสมกันมีบรรทัด "🔒 ล็อก: … · 🎛 เลือกได้: …"

| ระดับ | ครอบคลุม | กฎ |
|---|---|---|
| 🔒 **Locked** | layout (sidebar / header / content wrapper), ฟอนต์ Prompt, Material Symbols, สี `primary` + `neutral-*` + สีสถานะ, `portal-card rounded-2xl`, ปุ่ม/input `h-10`, radius scale, toast / confirm / modal, `portal.css` + `portal-ui.js` | copy ตามเอกสารเท่านั้น ห้ามแก้ |
| 🧩 **Extendable** | component เฉพาะระบบที่ไม่มีในเอกสาร | ประกอบจาก token ของระดับ Locked เท่านั้น (ไม่มีสี / radius / เงาใหม่) บันทึกใน `DESIGN.<ชื่อระบบ>.md` **เฉพาะ component ที่ใช้ซ้ำหลายจุด หรือ pattern ใหม่ที่ kit ไม่มี** ส่วน Tailwind utility ทั่วไป (layout, spacing, flex/grid, ขนาด) ใช้ได้เลยไม่ต้องบันทึก |
| 🎛 **Configurable** | ความกว้าง content (`max-w-7xl` / `max-w-screen-2xl`), dark mode, สีประจำหมวด / ไล่เฉดในกราฟ (ข้อ 4.13), เมนูด้านขวาของ header, header ติดด้านบนหรือไม่ (ข้อ 3.1b), sidebar พับเป็นแถบไอคอนได้หรือไม่ (ข้อ 3.1), ถามยืนยันก่อนกลับ Webportal (ข้อ 3.0c), จำนวน group เมนูของระบบลูก (ข้อ 3.0c), preset ของ date range (ข้อ 4.17), animation ตามหลักข้อ 2.6, JS utility ที่ไม่มี style (ข้อ 1.2) | ระบบเลือกเองได้ (ที่ต้องบันทึกระบุไว้ในข้อนั้น) |

### 0.2 กฎที่ AI ต้องทำตามทุกข้อ

1. ใช้ **Tailwind CSS v3** (config ข้อ 1) + **`portal.css`** + **`portal-ui.js`** ห้ามใช้ UI/CSS framework และ library ที่มี style ของตัวเอง (Bootstrap, SweetAlert, jQuery UI ฯลฯ) ส่วน JS utility ที่ไม่มี style ใช้ได้ตามข้อ 1.2
2. **CSS เพิ่มได้ 1 ไฟล์ต่อระบบ** คือ `assets/css/app.css` ใช้ class prefix `app-` ห้าม override class ของ portal (`portal-*`, `#sidebar-drawer`, utility ของ Tailwind) และห้ามเขียน `<style>` กระจายในแต่ละหน้า (หน้าใน repo webportal: ห้าม `<style>` ใหม่ ใช้ utility class)
3. ฟอนต์ **Prompt** ทั้งระบบ ไอคอน **Material Symbols Outlined** เท่านั้น ห้ามใช้ Font Awesome หรือ emoji แทนไอคอน
4. โทน **เทา/ดำมินิมอล**: ปุ่มหลักใช้ `bg-primary` ส่วนสีอื่นใช้ได้เฉพาะ **สถานะ** (ข้อ 2.3) และกราฟ (ข้อ 4.13) ห้ามทำปุ่มสีเขียว/แดงสดสำหรับ action ทั่วไป เช่น Export สีของ Brand Guide (พื้นครีม ฯลฯ) **ยังไม่ใช้** จนกว่า portal จะเปลี่ยน
5. ห้าม hardcode hex ใน class เช่น `bg-[#f7f5f0]` ให้ใช้ token หรือ palette `neutral-*` (ห้าม `gray-*`, `slate-*`, `zinc-*`) **ยกเว้น** markup ของ layout ข้อ 3 (`bg-[#fafafa]`, `bg-[#f6f6f7]`) ให้ copy ตามเดิม **ค่าที่มาจากข้อมูล** (ความกว้าง/สูงของแถบ, opacity, ความเข้มของช่อง heatmap) ใส่เป็น inline `style` ได้ แต่ตัวสีต้องมาจาก token เช่น `style="width:78%"`, `style="background: rgb(60 60 57 / .35)"` (`primary` + alpha), `style="background: var(--s1)"` (ใน `.chart-scope`)
6. ทุกหน้าต้องใช้ **layout กลาง** (ข้อ 3) ห้ามออกแบบ navbar หรือ sidebar เอง ระบบลูกใช้ sidebar แบบสั้นข้อ 3.0c
7. **ข้อความต้องอ่านง่าย:** ข้อความรองทุกชนิด (subtitle, label, หัวตาราง, meta) ใช้ `text-primary/70 dark:text-white/70` ขึ้นไป ค่าที่จางกว่านี้ใช้ได้กับไอคอนตกแต่ง เส้นคั่น และ placeholder เท่านั้น ตัวอักษรเล็กสุด `text-xs` (12px) ยกเว้นตัวเลขแจ้งเตือนบนกระดิ่ง
8. **สถานะต้องไม่สื่อด้วยสีอย่างเดียว:** badge / trend / จุดสถานะ ต้องมีข้อความหรือไอคอนประกอบเสมอ (เช่น `trending_up` + ตัวเลข, `check_circle` + "อนุมัติ")
9. **Dark mode (🎛):** ยังไม่บังคับ เพราะ portal ยังไม่มีปุ่มสลับ snippet ในเอกสารมี `dark:` อยู่แล้ว copy มาได้ไม่ต้องลบ ส่วน component ใหม่ไม่ต้องเติม `dark:` จนกว่าจะประกาศให้ใช้
10. ต้อง **responsive**: sidebar เป็น drawer เมื่อจอ < `lg` (1024px) ตารางกว้างต้องอยู่ใน `responsive-table-wrap` หรือซ่อนคอลัมน์รองบนจอเล็ก
11. **ห้ามใช้ `alert()` / `confirm()` ของ browser** ให้ใช้ `showToast()` และ `confirmDialog()` จาก `portal-ui.js`
12. ข้อความภาษาไทยเป็นหลัก หน้าใน webportal ใช้ `t('key')` (รองรับ TH/EN) ระบบแยก repo ที่ไม่มี `t()` เขียนภาษาไทยตรงๆ ได้
13. ห้ามใช้ `font-extrabold` / `font-black` เพราะ Prompt โหลดไว้แค่ถึง 700
14. หน้าใหม่ใน webportal ใช้โครง PHP ข้อ 3.0 ของ `DESIGN.webportal.md` (หรือ `template.php` รุ่นใหม่ 2 ธ.ค. 2569) ระบบแยก repo เริ่มจาก `starter.html` หรือ `php/layout/` ใน Design Kit ห้าม copy `template.php` รุ่นเก่า
15. **element ที่ซ่อน/แสดงด้วย attribute `hidden` ห้ามมี class ที่ตั้ง `display`** (`flex`, `grid`, `block`, `inline-flex` …) บนตัวมันเอง เพราะ class ชนะ `[hidden]` ของ browser แล้วจะไม่หาย ให้ย้าย class ไปไว้ที่ลูกข้างใน (`portal.css` v1.3 กันไว้ให้อีกชั้น แต่ markup ต้องถูกตั้งแต่แรก) ถ้าสลับด้วย class ให้ใช้คู่ `hidden` ↔ `flex` แบบ modal ข้อ 4.9
    - **ปุ่มที่ JS ซ่อนด้วย `hidden`** (v1.4): ปุ่มข้อความล้วน ตัด `flex items-center gap-2` ออก (`<button>` จัดข้อความกึ่งกลางแนวตั้งเองใน `h-10`) ปุ่มที่มีไอคอน ห่อเนื้อหาด้วย `<span class="flex items-center gap-2">…</span>` แล้ว class อื่นของปุ่มคงเดิม

---

## 1. Setup

### 1.1 tailwind.config.js (ต้องตรงกับ webportal)

```js
module.exports = {
  content: ['./**/*.php', '!./vendor/**'],
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'primary': '#3c3c39',
        'background-light': '#f4f4f5',
        'background-dark': '#191919',
        'card-light': '#ffffff',
        'card-dark': '#262626',
      },
      fontFamily: {
        'display': ['Prompt', 'sans-serif'],
        'sans': ['Prompt', 'sans-serif'],
      },
      borderRadius: { 'DEFAULT': '0.25rem', 'lg': '0.5rem', 'xl': '0.75rem', 'full': '9999px' },
    },
  },
  plugins: [require('@tailwindcss/forms'), require('@tailwindcss/container-queries')],
};
```

**สำคัญเรื่อง build:** Tailwind สร้างเฉพาะ class ที่เจอในไฟล์ `*.php` เท่านั้น
- class ที่อยู่ในไฟล์ `.js` / `.html` แยก จะ **ไม่ถูกสร้าง** ให้เขียน JS ไว้ใน `<script>` ของไฟล์ `.php` หรือเพิ่ม path ใน `content` แล้ว build ใหม่
- ห้ามต่อชื่อ class แบบ `'bg-' + color + '-100'` ต้องเขียนชื่อเต็มทุกตัว เช่น map `{done:'bg-emerald-100 text-emerald-700', ...}`
- class ที่ **ไม่มี** ใน `tailwind.css` ตอนนี้ (ตรวจ 2 ธ.ค. 2569): `pr-8`, `left-6`, `cursor-wait` ถ้าจะใช้ต้อง build ใหม่ ไม่อย่างนั้นให้ใช้ `pr-10`, `right-6`, `cursor-not-allowed` แทน
- class ที่ไม่มีใน `tailwind.css` แต่ `portal.css` เติมให้: `max-w-screen-2xl`, `portal-card`, `portal-tip`, `chart-scope`

### 1.2 `<head>`

หน้าใน repo webportal ไม่ต้องเขียน `<head>` เอง ให้ `include 'includes/head.php'` (`DESIGN.webportal.md` ข้อ 3.0) ส่วนระบบที่แยก repo ให้ใช้ค่าตามนี้ (ตรงกับ `pages/includes/head.php`)

```html
<!DOCTYPE html>
<html class="light" lang="th">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>ชื่อหน้า - Employee Portal</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="assets/css/tailwind.css" rel="stylesheet"/>
<link href="assets/css/portal.css" rel="stylesheet"/>   <!-- ต้องอยู่หลัง tailwind.css -->
<!-- <link href="assets/css/app.css" rel="stylesheet"/>  CSS เฉพาะระบบ (ถ้ามี) -->
<!-- ถ้ามีกราฟ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
```

- โหลด Prompt **แค่ 300–700** ดังนั้น **ห้ามใช้ `font-extrabold` / `font-black`** เพราะ browser จะทำตัวหนาปลอม (faux bold) ขึ้นมาเอง
- Tailwind เป็นไฟล์ **build แล้ว** (`npm run build` ใน `tools/tailwind`) ถ้าใช้ class ใหม่ที่ไม่เคยมีในระบบ ต้อง build ใหม่ ไม่อย่างนั้นสไตล์จะไม่ขึ้น
- ห้ามใช้ `cdn.tailwindcss.com` (มีใน template.php รุ่นเก่า)

ท้าย `<body>` โหลด `<script src="assets/js/portal-ui.js"></script>` (sidebar, modal, `confirmDialog()`, `showToast()`)

**ใช้งานบน server / เครื่องที่ออกอินเทอร์เน็ตไม่ได้ (🎛 v1.5)** ค่าเริ่มต้นโหลดฟอนต์จาก Google Fonts และ Chart.js จาก jsdelivr ถ้าเครือข่ายออกเน็ตไม่ได้ ไอคอนจะกลายเป็นข้อความ (`dashboard`, `arrow_back` …) ฟอนต์ตกไปเป็น sans-serif และกราฟไม่ขึ้น ให้ใช้ไฟล์ที่แจกมากับ kit แทน:
- ฟอนต์: PHP ตั้ง `$self_host_fonts = true` · HTML เปลี่ยน `<link>` Google Fonts สองบรรทัดเป็น `<link href="assets/css/fonts.css" rel="stylesheet"/>` (วางก่อน `tailwind.css`) ไฟล์อยู่ใน `assets/fonts/` (Prompt 300–700 thai + latin ~155 KB, Material Symbols ชุดเต็ม ~3.9 MB) พร้อมไฟล์ license (OFL-1.1 / Apache-2.0)
- Chart.js: PHP ตั้ง `$chart_src = 'local'` · HTML ใช้ `<script src="assets/js/thirdparty/chart.umd.min.js">` (4.4.1) ระบบที่ self-host เอง **ต้องเป็น 4.4.1** ตรงตัว (ชื่อโฟลเดอร์ `thirdparty` ไม่ใช้ `vendor` / `lib` เพราะ IIS request filtering ของบางระบบซ่อน path นั้น)
- MIME `.woff2` ของ server: ดู README หัวข้อ "ใช้งานบน server ที่ออกเน็ตไม่ได้"
- ไอคอนชุดเต็มใหญ่ (~3.9 MB) ครั้งแรกที่เปิด (ยังไม่ cache) ไอคอนอาจว่างชั่วครู่เพราะ `font-display: block` PHP ใส่ `<link rel="preload">` ของไฟล์ไอคอนให้เอง (v1.6, ปิดด้วย `$preload_icon_font = false`) HTML ดูตัวอย่างใน `starter.html`

**Library**
- 🔒 กราฟใช้ **Chart.js 4.4.1** เท่านั้น (self-host ได้ตามด้านบน), QR ใช้ **qrcodejs 1.0.0**
- 🎛 **JS utility ที่ไม่มี style ของตัวเอง** ใช้ได้ เช่น SortableJS (ลากเรียง), SheetJS (ส่งออก Excel) บันทึกชื่อ + เวอร์ชันใน `DESIGN.<ชื่อระบบ>.md` สิ่งที่ library สร้างบนหน้าจอต้องใช้ class ของ kit
- ❌ ห้าม UI/CSS framework และ library ที่มี style / ธีมของตัวเอง: Bootstrap, SweetAlert, jQuery UI, datepicker หรือ DataTables ที่ใช้ธีมของมันเอง และห้าม jQuery

---

## 2. Design Tokens

### 2.1 สี 🔒

| ใช้กับ | Light | Dark |
|---|---|---|
| ตัวอักษรหลัก / ปุ่มหลัก | `text-primary` / `bg-primary` (#3c3c39) | `text-white` / `bg-white text-primary` |
| ตัวอักษรรอง (ทุกข้อความที่ต้องอ่าน) | `text-primary/70` | `text-white/70` |
| ไอคอนตกแต่ง / placeholder | `text-primary/40` – `/50`, `text-neutral-400` | `text-white/30` – `/40` |
| `<body>` | `bg-background-light` (#f4f4f5) | `bg-background-dark` (#191919) |
| พื้น content | `#f6f6f7` | `bg-background-dark` |
| sidebar / header | `#fafafa` | `#18181b` / `neutral-900` |
| การ์ด | `.portal-card` (ขาว + ขอบ `rgba(24,24,27,.07)`) | `#1c1c1f` |
| modal / dropdown | `bg-white` | `bg-neutral-900` |
| พื้น input แบบ filled | `bg-neutral-50` | `bg-neutral-800` |
| เส้นขอบการ์ด | `border-neutral-200` (หรือ `/80`) | `border-neutral-800` |
| เส้นแบ่งแถวในการ์ด | `border-neutral-100` | `border-neutral-800` |
| เส้นขอบ input | `border-neutral-200` | `border-neutral-700` |
| icon box ในการ์ด | `bg-neutral-100 text-neutral-600` | `bg-white/10 text-neutral-300` |
| hover แถว / เมนู | `hover:bg-neutral-50` / `hover:bg-primary/5` | `hover:bg-neutral-800/50` / `hover:bg-white/5` |
| Dev mode | `bg-amber-500 text-white` | – |

`text-primary/50` และ `/60` ในหน้าเก่า: `portal.css` ยกเป็น 70% ให้อัตโนมัติ (contrast ≈ 4.6:1) แต่โค้ดใหม่ให้เขียน `/70` ตรงๆ

**Dark mode (🎛 ยังไม่บังคับ):** sidebar `#18181b` (portal.css บังคับให้), header / modal / dropdown `neutral-900`, การ์ด `.portal-card` `#1c1c1f`, body `background-dark` ส่วน token `card-dark` (#262626) เป็นของเก่า **ห้ามใช้ในโค้ดใหม่**

### 2.2 Typography 🔒

| ระดับ | Class |
|---|---|
| ชื่อหน้าใน header (มีอยู่แล้วใน layout) | `text-lg lg:text-2xl font-bold text-neutral-900 dark:text-white truncate` |
| **Page heading (ใน content)** | `text-primary dark:text-white text-2xl font-bold flex items-center gap-2` + ไอคอนหน้า (ใช้ `<h2>` เพราะ header มี `<h1>` แล้ว) |
| Page subtitle | `text-primary/70 dark:text-white/70 text-sm mt-1` |
| Zone heading (หัวข้อกลุ่มการ์ด ข้อ 4.20) | `text-sm font-semibold text-primary/70 dark:text-white/70 flex items-center gap-2` |
| Card / section title (H2/H3) | `font-bold text-primary dark:text-white flex items-center gap-2` |
| Modal title | `text-lg font-bold text-primary dark:text-white` |
| ตัวเลขใน stat card | `text-xl font-bold text-primary dark:text-white leading-tight tabular-nums` (แบบมี trend ข้อ 4.14 ใช้ `text-2xl`) |
| ตัวเลขใน hero card (ข้อ 4.16) | `text-3xl lg:text-4xl font-bold tabular-nums leading-tight` |
| Label | `block text-sm font-semibold text-primary dark:text-white mb-1.5` |
| Label แบบ compact (filter) | `block text-xs font-semibold text-primary/70 dark:text-white/70 mb-1` |
| Table header | `text-xs font-semibold text-primary/70 dark:text-white/70` |
| Body / cell | `text-sm` |
| Meta / hint | `text-xs text-primary/70 dark:text-white/70` |
| Badge | `text-xs font-semibold` |

ห้ามใช้ `font-extrabold` / `font-black` (hero ใช้ `font-bold` + ขนาดใหญ่แทน) ห้ามใช้ `text-[9px]` / `text-[10px]` / `text-[11px]` กับข้อความ (เล็กสุด `text-xs`)

### 2.3 สีสถานะ 🔒

| ความหมาย | สี | Badge class |
|---|---|---|
| สำเร็จ / อนุมัติ / ปฏิบัติงาน | emerald | `bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300` |
| รอดำเนินการ / รออนุมัติ / เตือน / ทดลองงาน | amber | `bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300` |
| กำลังดำเนินการ / ข้อมูล / ลางาน | sky | `bg-sky-100 text-sky-700 dark:bg-sky-900/30 dark:text-sky-300` |
| ปฏิเสธ / เลยกำหนด / ผิดพลาด | red | `bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300` |
| ยกเลิก / ร่าง / ไม่ใช้งาน / ลาออก | neutral | `bg-neutral-100 text-neutral-600 dark:bg-white/10 dark:text-neutral-300` |

จุดสถานะ: `w-2 h-2 rounded-full bg-emerald-500` / `bg-neutral-400` ต้องมีข้อความต่อท้ายเสมอ

Badge ใส่ไอคอนนำหน้าได้ (`<span class="material-symbols-outlined text-sm">check_circle</span>`) แนะนำสำหรับสถานะที่สีใกล้กัน (emerald / red) ส่วน trend ขึ้น/ลง **ต้อง** มีไอคอน `trending_up` / `trending_down` / `trending_flat` เสมอ

### 2.4 Spacing / Radius / Shadow / Size 🔒

🔒 ล็อก: ทุกค่าในตาราง · 🎛 เลือกได้: ความกว้าง content

| สิ่งของ | ค่า |
|---|---|
| Content wrapper | `p-4 lg:p-8 max-w-7xl mx-auto w-full flex flex-col gap-6` (🎛 dashboard หลายกราฟใช้ `max-w-screen-2xl`, หน้าอ่าน/ฟอร์มใช้ `max-w-5xl`) |
| ช่องห่างใน grid | `gap-3` (stat, filter), `gap-6` (block ใหญ่) |
| Card padding | `p-4` (stat/compact), `p-5` (ทั่วไป), `p-6` (modal) |
| ความสูงปุ่ม / input | `h-10` (40px) ทั้งคู่ เพื่อให้วางเรียงกันพอดี |
| Radius ปุ่ม / input / เมนู / icon box | `rounded-lg` |
| Radius **การ์ด / section / modal** (กล่องชั้นนอก) | `rounded-2xl` ✅ มาตรฐาน |
| Radius dropdown / toast / alert / tab group / icon tile | `rounded-xl` |
| Radius badge | `rounded-full` |
| Shadow การ์ด | เงาบางใน `.portal-card` เท่านั้น (ห้ามใส่ `shadow-md` ขึ้นไป) |
| Shadow dropdown / modal | `shadow-lg` / `shadow-xl` |
| ไอคอน | 24px (เมนู), `text-lg` (ในปุ่ม), `text-base` (ในปุ่มเล็ก) |

### 2.5 ตัวเลขและวันที่ 🔒

| ที่ใช้ | รูปแบบ | ตัวอย่าง |
|---|---|---|
| ตัวเลขใน stat / hero card | ≥ 1 ล้าน ย่อเป็น `ลบ.` ทศนิยม 1 ตำแหน่ง, ต่ำกว่านั้นแสดงเต็มมี comma ไม่ใส่ ฿ | `12.5 ลบ.`, `845,200` |
| ตารางและ tooltip | ตัวเต็ม ทศนิยม 2 ตำแหน่ง `text-right tabular-nums` หน่วยไว้ที่หัวคอลัมน์ | หัว `ยอดขาย (บาท)` → `1,284,500.00` |
| แกนกราฟ | ย่อ `ลบ.` / `พัน` | `0.5 ลบ.` |
| เปอร์เซ็นต์ | ทศนิยม 1 ตำแหน่ง ติดเครื่องหมาย % | `8.2%` |
| วันที่ในข้อความ / ตาราง | ปี **พ.ศ.** ทุกระบบ (รวมระบบแยก repo) `d/m/Y` หรือ `j เดือนย่อ ปี` | `02/12/2569`, `2 ธ.ค. 2569` |
| label แกนกราฟ / ช่วงเวลาเปรียบเทียบ | เดือนย่อ + ปี พ.ศ. 2 หลัก | `ต.ค. 68`, `เทียบ พ.ย. 69` |
| ช่องกรอกวันที่ | `<input type="date">` (browser แสดงตาม locale เครื่อง) | – |

JS: `v.toLocaleString('th-TH')` สำหรับตัวเต็ม, `new Date().toLocaleDateString('th-TH', {day:'numeric', month:'short', year:'numeric'})` ให้ปี พ.ศ. อัตโนมัติ

### 2.6 Motion (animation) 🎛

หลัก: animation ต้อง **มีหน้าที่** (บอกว่ากำลังโหลด, ดึงสายตาไปที่ค่าที่เปลี่ยน, บอกว่าอะไรเปิด/ปิด) ไม่ใช่ตกแต่ง

- 🔒 ล็อก: สั้น **≤ 600ms**, เล่น **ครั้งเดียว** ไม่วนซ้ำ (ยกเว้น `animate-spin` / `animate-pulse` ระหว่างโหลด), ไม่ทำให้ layout กระโดด, **เคารพ `prefers-reduced-motion` ทั้ง CSS และ JS**
- 🎛 เลือกได้: จะใช้หรือไม่ใช้, ชนิด (fade, transition ของกราฟ, ตัวเลขนับขึ้นในการ์ด KPI)
- ❌ ห้าม: parallax, เด้ง / สั่น, animation ตอน scroll, ตัวเลขวิ่งใหม่ทุกครั้งที่ข้อมูล refresh อัตโนมัติ

| ชนิด | วิธีทำ |
|---|---|
| CSS (`transition-*`, `animate-*`) | `portal.css` ปิดให้อัตโนมัติเมื่อผู้ใช้ตั้งค่าลดการเคลื่อนไหว |
| Chart.js | `portal-ui.js` ตั้ง `Chart.defaults.animation = false` ให้เองถ้าโหลด Chart.js ใน `<head>` (ถ้าโหลดทีหลังให้เช็ก `portalReducedMotion()` เอง) |
| ตัวเลขนับขึ้น | `countUp(el, 845200)` หรือ `countUp(el, 12.5, { format: v => v.toFixed(1) + ' ลบ.' })` จาก `portal-ui.js` (≤ 600ms, ลดการเคลื่อนไหว = แสดงค่าสุดท้ายทันที) |
| JS อื่นๆ | เช็ก `portalReducedMotion()` ก่อนเล่น |

---

## 3. Layout

```
┌──────────────┬──────────────────────────────────────────────┐
│ SIDEBAR      │ HEADER (bg #fafafa, border-b)                │
│ w-72 (288px) │ [☰] ชื่อหน้า   [🔍][หน้าจริง|Dev][🔔][TH|EN]   │
│ bg #fafafa   ├──────────────────────────────────────────────┤
│              │ CONTENT  max-w-7xl  p-4 lg:p-8  gap-6         │
│ Logo box     │  Page heading ─────────────── [ปุ่มรอง][ปุ่มหลัก]│
│ Nav          │  [stat][stat][stat][stat]                     │
│  ▸ group ▾   │  ┌ card: filter bar ───────────────────────┐  │
│    • sub     │  │ table                                   │  │
│ ───────      │  │ pagination                              │  │
│ ตั้งค่า / ออก │  └─────────────────────────────────────────┘  │
│ 👤 ชื่อ/รหัส  │                                               │
└──────────────┴──────────────────────────────────────────────┘
```

### 3.0 โครงไฟล์ PHP ของหน้า (หน้าใน repo webportal)

➡️ ย้ายไป `DESIGN.webportal.md` ข้อ 3.0 (v1.3) ระบบลูกใช้ข้อ 3.0b / 3.0c

### 3.0b ระบบที่แยก repo / แยก server 🔒

**ไฟล์ที่ต้องมี (จาก Design Kit):** `assets/css/tailwind.css`, `assets/css/portal.css`, `assets/js/portal-ui.js` ทุก class ในเอกสารนี้มีอยู่ในสองไฟล์ CSS แล้ว ถ้าต้องใช้ class นอกเหนือจากนี้ ให้ build เองด้วย `tailwind/` ใน kit (config ข้อ 1.1, แก้ `content` ให้ครอบไฟล์ของระบบ)

**Layout:**
- ระบบ PHP ใช้ `php/layout/{head,sidebar,header,footer}.php` ตั้งค่าผ่านตัวแปร (ดู `php/page-example.php`) `$asset_base` คือ path จากหน้าไปโฟลเดอร์ที่มี `assets/` เช่น `'.'`, `'..'` หรือ `'/all_report'`
  - ตัวแปรเสริม (v1.2): `$html_lang` (`'th'` / `'en'` ข้อความของ layout เปลี่ยนตามให้เอง หรือทับบางคำด้วย `$kit_text`), `$extra_head` (HTML `<link>`/`<meta>` เพิ่มใน `<head>`), `$header_right` (เมนูขวาของ header ข้อ 3.1b), `$asset_dir` (path บนดิสก์ ปกติไม่ต้องใส่)
  - ตัวแปรเสริม (v1.5): `$self_host_fonts` (true = ฟอนต์จาก `assets/fonts/` แทน Google Fonts ข้อ 1.2), `$chart_src` (`'local'` = Chart.js ของ kit หรือ path / URL เอง ข้อ 1.2)
  - ตัวแปรเสริม (v1.4): `$sidebar_collapsible` (true = sidebar พับเป็นแถบไอคอนได้ ข้อ 3.1), `$header_sticky` (false = header ไม่ติดด้านบน ข้อ 3.1b), `$confirm_leave` (true หรือข้อความ = ถามก่อนกด "กลับ Webportal" ข้อ 3.0c)
  - layout ต่อ `?v=<เวลาแก้ไฟล์>` ท้าย `tailwind.css` / `portal.css` / `app.css` / `portal-ui.js` ให้เอง (cache-busting) build หรืออัปเดต kit แล้ว browser โหลดไฟล์ใหม่ทันที
  - ตัวแปรภายใน layout ขึ้นต้นด้วย `$kit_` ทั้งหมด หน้า**ห้าม**ตั้งชื่อตัวแปรขึ้นต้นด้วย `$kit_` (ตัวแปรอื่น เช่น `$h`, `$m` ใช้ได้ตามปกติ)
  - เมนู active: เทียบชื่อไฟล์จาก URL ให้เอง URL ที่ลงท้าย `/` (เช่น `/all_report/`) ถือเป็น `index.php` ถ้าระบบใช้ router ให้ส่ง `$current_menu` เอง
- ระบบ HTML / อื่นๆ copy จาก `starter.html`
- ห้าม copy `includes/*.php` ของ webportal ไปแก้เอง (พึ่ง DB / สิทธิ์ และเมนูจะเพี้ยนเมื่อ portal เปลี่ยน)

**อัปเดต kit:** เปลี่ยนไฟล์ `portal.css` / `portal-ui.js` / `DESIGN.md` ทั้งไฟล์ตามเวอร์ชันใหม่ ไม่ต้องแก้หน้าของระบบ

### 3.0c Sidebar แบบสั้นของระบบลูก (เข้าผ่านลิงก์จาก portal) 🔒

🔒 ล็อก: ลำดับ brand → กลับ Webportal → เมนูของระบบ → ออกจากระบบ → ผู้ใช้, หน้าตาของรายการเมนู · 🎛 เลือกได้: จำนวน group เมนูของระบบ

ระบบลูก **ไม่ copy เมนูทั้งหมดของ portal** ใช้โครงนี้แทน (มีใน `starter.html` และ `php/layout/sidebar.php` แล้ว):

1. **Brand** โลโก้ Journal (`assets/img/journal-emblem.png` รูปเดียวกันทุกระบบ ไม่ใช้ไอคอน Material Symbols) + "CorpPortal / Internal Hub" เป็นชื่อ/โลโก้ **จริง** ของ Webportal ทุกระบบใช้เหมือนกัน ห้ามเปลี่ยนเป็นชื่อระบบตัวเอง
2. **กลับ Webportal** ลิงก์ `arrow_back` ไป `https://journalcorp.co.th/webportal/pages/home.php` อยู่บนสุดเสมอ ตามด้วยเส้นคั่น `my-2`
3. **group เมนูของระบบ** ค่าเริ่มต้น 1 group ชื่อ + ไอคอนของระบบ ทุกเมนู (รวม "ตั้งค่า") อยู่ใน group นี้ 🎛 ระบบที่มีหน้าเยอะ (ประมาณ 8 หน้าขึ้นไป) แบ่งเป็น **หลาย group** ได้ เช่น รายงาน / ข้อมูลหลัก / ตั้งค่า (`php/layout/sidebar.php` ส่ง `$app_menu` แบบมี `items` ดูหัวไฟล์) group ที่มีหน้าปัจจุบันเปิดอยู่ (`bg-primary text-white` + ลูกศรหมุน 180°) group อื่นปิด (หน้าตาแบบเมนูหลักข้อ 3.1) ถ้าไม่มี group ไหนมีหน้าปัจจุบันให้เปิด group แรก เมนูย่อย active ใช้ `bg-primary/10 text-primary dark:text-white font-semibold` + `aria-current="page"`
4. **ออกจากระบบ** (ถ้าระบบมี logout ของตัวเอง)
5. **กล่องผู้ใช้** ล่างสุด ถ้าไม่รู้ชื่อผู้ใช้ให้ซ่อนทั้งกล่อง

**ถามก่อนกลับ Webportal (🎛 v1.4):** ระบบที่มีฟอร์มยาว ติด `data-confirm-leave` (หรือ `data-confirm-leave="ข้อความ"`) ที่ลิงก์ (PHP: `$confirm_leave = true`) `portal-ui.js` จะถามด้วย `confirmDialog()` ก่อนไป คลิกกลาง / Ctrl / Meta / Shift / Alt + คลิก เปิดแท็บใหม่โดยไม่ถาม ค่าเริ่มต้น**ไม่ถาม** (ไม่อย่างนั้นทุกหน้าของทุกระบบจะถามทุกครั้ง) ปรับข้อความด้วย `$kit_text` ได้ เช่น `$kit_text = ['leave_title' => 'กลับไปหน้า Portal?', 'leave_text' => '…', 'leave_ok' => 'กลับ Portal'];` (ตั้งก่อน include `head.php`) ใช้กับลิงก์อื่นได้ด้วย (`data-confirm-title`, `data-confirm-ok` ปรับหัวข้อ / ปุ่ม)

ปุ่ม group ใช้ `onclick="toggleSubmenu(this)"` จาก `portal-ui.js` (ไม่ต้องเขียน toggle ต่อ group)

**Login:** ⏳ ยังไม่มีแนวทาง (ยังไม่กำหนด) ไม่ต้องทำ login และไม่ต้องแสดงกล่องผู้ใช้

### 3.1 Sidebar 🔒

ระบบลูกใช้ `php/layout/sidebar.php` (PHP) หรือ sidebar ใน `starter.html` (HTML) ห้ามเขียนเอง markup เต็มและ JS ของ `includes/sidebar.php` ใน webportal อยู่ที่ `DESIGN.webportal.md` ข้อ 3.1

```html
<aside id="sidebar-drawer" class="hidden lg:flex lg:static w-72 border-r border-black/5 dark:border-white/10 flex-col h-full lg:h-screen overflow-y-auto">
  <!-- สีพื้น #fafafa มาจาก portal.css · ข้างในใช้ <div class="p-6 flex flex-col gap-8 h-full"> -->
</aside>
```
- เมนูหลัก: `flex items-center gap-3 px-3 py-2.5 rounded-lg text-primary dark:text-white/80 hover:bg-primary/5 dark:hover:bg-white/5 transition-colors` + ไอคอน 24px + ชื่อ `text-sm font-medium`
- เมนูย่อย: กล่อง `ml-8 mt-1 flex-col gap-1` แต่ละเมนู `flex items-center gap-2 px-3 py-2 rounded-lg text-xs` + ไอคอน `text-sm`
- active: เมนูหลัก / group ที่เปิด `bg-primary text-white` (portal.css เปลี่ยนเป็นเทาอ่อนให้), เมนูย่อย `bg-primary/10 text-primary dark:text-white font-semibold` + `aria-current="page"`
- group: ปุ่ม `onclick="toggleSubmenu(this)"` (portal-ui.js) เมนูย่อยตอนเปิดใช้ `flex` แทน `hidden` + ลูกศร `expand_more` หมุน 180°
- ลิงก์ระบบภายนอก: `target="_blank"` + ไอคอน `open_in_new` ท้ายเมนู
- เมนูเฉพาะ dev: `text-amber-600` + ป้าย `DEV` (`text-xs font-bold px-1.5 py-0.5 rounded bg-amber-400/80 text-amber-900`)
- avatar: ไม่มีรูปใช้วงกลม `size-9 rounded-full bg-neutral-100 dark:bg-white/10` + ไอคอน `person`
- **count chip ท้ายเมนู (v1.4):** `ml-auto px-2 py-0.5 rounded-full bg-neutral-100 dark:bg-white/10 text-primary/70 dark:text-white/70 text-xs font-semibold tabular-nums` (หน้าตาเดียวกับ count chip ข้อ 4.7) **ห้ามใช้ `bg-primary text-white`** เพราะ `portal.css` ทับ `#sidebar-drawer .bg-primary.text-white` เป็นเทาอ่อน PHP: ใส่ `'count' => 2` ในรายการของ `$app_menu` (0 / ว่าง = ไม่แสดง)

**พับเป็นแถบไอคอน (🎛 v1.4, desktop เท่านั้น)** ตอนกางหน้าตาเหมือนเดิม 100% ระบบเลือกเปิดเองได้ (PHP: `$sidebar_collapsible = true` ตั้งก่อน include `head.php` / `sidebar.php` · HTML: ใช้ปุ่ม + script ใน `starter.html`) ค่าเริ่มต้นของ PHP ปิด

| ส่วน | ตอนพับ (52px) |
|---|---|
| brand | โลโก้อย่างเดียว ชี้ / Tab แล้วโลโก้จางและปุ่ม `left_panel_open` ขึ้นแทน (ตอนกาง ปุ่ม `left_panel_close` อยู่ขวาของโลโก้ ไม่ใช่ใน header) |
| กลับ Webportal / ออกจากระบบ | ไอคอน 20px ในปุ่ม 36×36 |
| group | ซ่อนหัว group เมนูย่อยทุก group เรียงเป็นไอคอน คั่น group ด้วยเส้น |
| count chip | จุด 8px มุมขวาบนของไอคอน (ตัวเลขอยู่ในป้ายชื่อ) |
| ชื่อเมนู | ซ่อนแบบ sr-only (screen reader ยังอ่านได้) + ป้ายชื่อด้านขวาตอนชี้ / Tab |
| กล่องผู้ใช้ | รูป 32px อย่างเดียว |

- markup ใช้ class ตัวจับ `portal-nav-*` + `data-nav-tip="ชื่อเมนู"` (มีใน `sidebar.php` / `starter.html` แล้ว) กฎอยู่ใต้ `html.portal-nav-collapsed` ใน `portal.css` ภายใน `@media (min-width:1024px)` มือถือใช้ drawer เดิม
- `toggleSidebarCollapse()` ใน `portal-ui.js` สลับ class จำค่าใน `localStorage` (`portalNavCollapsed`) และ sync `aria-expanded` / ไอคอน / ป้ายชื่อของปุ่ม script สั้นใน `<head>` ใส่ class ก่อน paint ไม่ให้กระพริบ
- ป้ายชื่อตอนพับเป็น element `position:fixed` ที่ `portal-ui.js` สร้าง (ไม่โดน scroll ของ sidebar ตัด) หน้าตาเดียวกับ tooltip ข้อ 4.18
- ระบบที่มีเมนูย่อยเยอะมาก ตอนพับจะเรียงไอคอนยาว (webportal เองอาจเหมาะกับ flyout มากกว่า ยังไม่กำหนด)

### 3.1b Header 🔒

🔒 ล็อก: แถบ header ซ้าย ☰ + ชื่อหน้า · 🎛 เลือกได้: เมนูด้านขวา, header ติดด้านบนหรือไม่ (v1.4)

**Header ติดด้านบน (v1.4):** ค่าเริ่มต้นเพิ่ม `sticky top-0 z-30` ที่ `<header>` (เป็นลูกตรงของ `<main class="overflow-y-auto">` จึงใช้ได้) PHP ปิดได้ด้วย `$header_sticky = false` ลำดับ z-index ของ layout: header **30** · overlay ของ drawer **40** · drawer / modal / confirm / toast **50** · tooltip **60** (popover อยู่ top layer อยู่แล้ว) ห้ามตั้ง z-index ของ component ในหน้าให้สูงกว่า 30 โดยไม่จำเป็น

`<header class="flex items-center justify-between px-4 lg:px-8 py-3 lg:py-4 bg-[#fafafa] dark:bg-neutral-900 border-b border-neutral-200 dark:border-neutral-800">`

ระบบลูกใช้ `php/layout/header.php` (PHP) หรือ header ใน `starter.html` (HTML) markup หลัก (ด้านขวาเป็นตัวอย่างของที่ใส่ได้):
```html
<header class="flex items-center justify-between px-4 lg:px-8 py-3 lg:py-4 bg-[#fafafa] dark:bg-neutral-900 border-b border-neutral-200 dark:border-neutral-800">
  <div class="flex items-center gap-3">
    <button onclick="openMobileSidebar()" class="lg:hidden p-2 rounded-lg text-primary dark:text-white hover:bg-primary/10 dark:hover:bg-white/10 transition-colors -ml-1" aria-label="เปิดเมนู">
      <span class="material-symbols-outlined text-xl">menu</span>
    </button>
    <h1 class="text-lg lg:text-2xl font-bold text-neutral-900 dark:text-white truncate max-w-[160px] sm:max-w-none">ชื่อหน้า</h1>
  </div>
  <div class="flex items-center gap-2 lg:gap-4">
    <div class="relative hidden md:block">
      <input type="text" placeholder="ค้นหา..." class="w-48 lg:w-64 pl-10 pr-4 py-2 text-sm bg-white dark:bg-neutral-800 border border-neutral-300 dark:border-neutral-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20">
      <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400 text-sm">search</span>
    </div>
    <button class="relative p-2 rounded-lg hover:bg-white/50 dark:hover:bg-neutral-800 transition-colors">
      <span class="material-symbols-outlined">notifications</span>
      <!-- badge ข้อ 4.7 Notification count -->
    </button>
    <div class="flex items-center rounded-lg border border-neutral-300 dark:border-neutral-700 overflow-hidden text-xs font-bold">
      <a href="?lang=th" class="px-2.5 py-1.5 bg-primary text-white">TH</a>
      <a href="?lang=en" class="px-2.5 py-1.5 text-neutral-600 dark:text-neutral-300 hover:bg-white/60 dark:hover:bg-neutral-800">EN</a>
    </div>
  </div>
</header>
```

ซ้าย: ปุ่ม ☰ (`lg:hidden`) + `<h1>` ชื่อหน้า · ขวา `gap-2 lg:gap-4` (รายละเอียดของ webportal เช่น สวิตช์ หน้าจริง/Dev และแผงกระดิ่ง: `DESIGN.webportal.md` ข้อ 3.1b)

**เมนูด้านขวาของ header (🎛 ข้อ 0.1):** ใส่ได้เฉพาะของที่ใช้ร่วมกันทุกหน้าของระบบ เช่น ช่องค้นหา, กระดิ่ง, สลับ TH/EN, เมนูผู้ใช้ (ระบบ PHP ส่งผ่าน `$header_right`) ใช้ class ตาม markup ด้านบน ส่วน **ปุ่ม action ของแต่ละหน้า** (เพิ่ม / ส่งออก / บันทึก) ห้ามวางใน header ให้วางที่ page heading (ข้อ 4.1)

### 3.2 CSS กลาง (`assets/css/portal.css`) 🔒

CSS กลางทั้งหมดอยู่ในไฟล์ `portal.css` (🔒 ห้ามแก้ ห้าม copy เนื้อหาไปวางใน `<style>`) โหลดหลัง `tailwind.css` ทุกหน้า มี:

| ส่วน | ใช้อย่างไร |
|---|---|
| ฟอนต์ Prompt / Material Symbols | อัตโนมัติ |
| Sidebar drawer + overlay + สีเทามินิมอล | ใช้ `id="sidebar-drawer"` / `id="sidebar-overlay"` ตาม markup ข้อ 3.1 |
| `.portal-card` | การ์ด ใช้คู่ `rounded-2xl` |
| `.responsive-table-wrap` | ครอบตารางกว้าง ต้องคู่ `relative` (ไม่อย่างนั้น `sr-only` ดันหน้าให้กว้างเกินจอมือถือ) ตารางข้างในได้ `min-width` 600px (480px บนมือถือ) ส่วนตารางเล็กที่ไม่อยู่ใน wrapper ไม่โดน |
| `.stat-grid` | grid ของ stat card ยุบเหลือ 2 / 1 คอลัมน์บนจอเล็ก |
| ข้อความรอง | ยก `text-primary/50` `/60` (และ dark `white/40–60`) เป็น 70% |
| Focus ring | ปุ่ม / ลิงก์ / `[tabindex]` ได้กรอบตอนใช้คีย์บอร์ดอัตโนมัติ ห้ามใส่ `outline-none` บนปุ่ม/ลิงก์ |
| `.max-w-screen-2xl` | ความกว้าง content แบบกว้าง |
| `.portal-tip` | tooltip ข้อ 4.18 |
| `.chart-scope` | สีกราฟ + สีสถานะของกราฟ (`--ok` `--warn` `--bad` `--info`) ข้อ 4.13 |
| `prefers-reduced-motion` | ปิด animation ของ CSS ให้ผู้ที่ตั้งค่าลดการเคลื่อนไหว (ของ JS ดูข้อ 2.6) |
| `[hidden]` | attribute `hidden` ชนะ class ที่ตั้ง `display` เสมอ (ข้อ 0.2 กฎ 15) |
| `details > summary.list-none` | ซ่อนลูกศรเดิมของ Safari ในส่วนพับ/กาง ข้อ 4.24 |

หน้าใน repo webportal: `includes/head.php` โหลด `portal.css` ให้แล้ว (หลังวาง patch v1.1)

## 4. Components

### 4.1 Page heading + actions 🔒
```html
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
  <div>
    <h2 class="text-primary dark:text-white text-2xl font-bold flex items-center gap-2"><span class="material-symbols-outlined">badge</span>พนักงาน</h2>
    <p class="text-primary/70 dark:text-white/70 text-sm mt-1">ค้นหาและจัดการข้อมูลพนักงานทั้งหมด</p>
  </div>
  <div class="flex flex-wrap gap-2">
    <!-- ปุ่มรอง แล้วปุ่มหลักอยู่ขวาสุด -->
  </div>
</div>
```

### 4.2 ปุ่ม 🔒
```html
<!-- Primary -->
<button class="h-10 px-4 rounded-lg bg-primary text-white text-sm font-semibold flex items-center gap-2 hover:bg-primary/90 transition-colors dark:bg-white dark:text-primary">
  <span class="material-symbols-outlined text-lg">person_add</span>เพิ่มพนักงาน
</button>
<!-- Secondary (Export / นำเข้า / ย้อนกลับ) -->
<button class="h-10 px-4 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-sm font-semibold text-primary dark:text-white flex items-center gap-2 hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
  <span class="material-symbols-outlined text-lg">download</span>ส่งออก
</button>
<!-- Danger (ใช้เฉพาะ ลบ / ยกเลิกถาวร) -->
<button class="h-10 px-4 rounded-lg bg-red-600 text-white text-sm font-semibold flex items-center gap-2 hover:bg-red-700 transition-colors">
  <span class="material-symbols-outlined text-lg">delete</span>ลบ
</button>
<!-- Icon button (ในแถวตาราง) -->
<button class="size-8 rounded-lg flex items-center justify-center text-primary/40 dark:text-white/30 hover:bg-primary/10 dark:hover:bg-white/10 hover:text-primary dark:hover:text-white transition-all" title="แก้ไข">
  <span class="material-symbols-outlined text-lg">edit</span>
</button>
<!-- Icon button danger -->
<button class="size-8 rounded-lg flex items-center justify-center text-red-400/60 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-600 dark:hover:text-red-400 transition-all" title="ลบ">
  <span class="material-symbols-outlined text-lg">delete</span>
</button>
<!-- Loading state -->
<button disabled class="h-10 px-4 rounded-lg bg-primary text-white text-sm font-semibold flex items-center gap-2 opacity-70 cursor-not-allowed">
  <span class="material-symbols-outlined text-lg animate-spin">progress_activity</span>กำลังบันทึก...
</button>
```
Export Excel/CSV/PDF ใช้ **ปุ่ม Secondary** + ไอคอน (`table_view`, `csv`, `picture_as_pdf`) ไม่ใช้ปุ่มเขียวหรือแดง ถ้ามีหลายแบบให้รวมเป็น dropdown ข้อ 4.11 ไฟล์ Excel/PDF ควรสร้างฝั่ง server ถ้ายังไม่มี backend ให้ส่งออกเป็น CSV (เพิ่ม BOM `\uFEFF` ให้ Excel อ่านภาษาไทยถูก)

### 4.3 Card 🔒
```html
<div class="portal-card rounded-2xl overflow-hidden">
  <div class="px-5 py-4 border-b border-neutral-100 dark:border-neutral-800 flex items-center justify-between">
    <h3 class="font-bold text-primary dark:text-white flex items-center gap-2">
      <span class="material-symbols-outlined">schedule</span>งานเลยกำหนด
    </h3>
    <a href="#" class="text-xs text-primary/70 hover:text-primary dark:text-white/70 dark:hover:text-white">ดูทั้งหมด →</a>
  </div>
  <div class="p-5"> ... </div>
</div>
```

### 4.4 Stat card 🔒
```html
<div class="stat-grid grid grid-cols-2 lg:grid-cols-4 gap-3">
  <div class="portal-card rounded-2xl p-4 flex items-center gap-3">
    <span class="size-10 rounded-lg bg-neutral-100 dark:bg-white/10 text-neutral-600 dark:text-neutral-300 flex items-center justify-center shrink-0">
      <span class="material-symbols-outlined">group</span>
    </span>
    <div class="min-w-0">
      <p class="text-xl font-bold text-primary dark:text-white leading-tight">333</p>
      <p class="text-xs text-primary/70 dark:text-white/70 truncate">พนักงานทั้งหมด</p>
    </div>
  </div>
</div>
```
จำนวนคอลัมน์ตามจำนวนการ์ด: 3 ใบใช้ `grid-cols-2 lg:grid-cols-3`, 4 ใบใช้ `grid-cols-2 lg:grid-cols-4` (ไม่ปล่อยช่องว่าง) ตัวเลขที่มีหน่วย/โควตาต่อท้ายได้ เช่น `7 <span class="text-xs font-normal text-primary/70 dark:text-white/70">/ 10 วัน</span>`

ถ้าตัวเลขสื่อสถานะ (เช่น เลยกำหนด) ให้เปลี่ยนเฉพาะ icon box หรือตัวเลขเป็นสีสถานะ เช่น `bg-red-50 text-red-600` ไม่เปลี่ยนพื้นการ์ด

### 4.5 Form controls 🔒
```html
<!-- Input -->
<label class="block text-sm font-semibold text-primary dark:text-white mb-1.5">ชื่อ <span class="text-red-500">*</span></label>
<input type="text" class="w-full h-10 bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-700 rounded-lg px-3 text-sm text-primary dark:text-white placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-primary/15 focus:border-neutral-400">
<p class="text-xs text-primary/70 dark:text-white/70 mt-1">คำอธิบายเพิ่มเติม</p>
<p class="text-xs text-red-600 mt-1">กรุณากรอกชื่อ</p>  <!-- error: input เพิ่ม border-red-400 -->

<!-- Search input -->
<div class="relative">
  <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400 text-lg">search</span>
  <input type="search" placeholder="ค้นหาชื่อ รหัส หรือฝ่าย..." class="w-full h-10 bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-700 rounded-lg pl-10 pr-3 text-sm text-primary dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/15 focus:border-neutral-400">
</div>

<!-- Select: class เดียวกับ input แต่ใช้ pl-3 pr-10 (เว้นที่ให้ลูกศรของ @tailwindcss/forms) -->
<!-- Textarea: class เดียวกับ input แต่ใช้ py-2 แทน h-10 -->
<!-- ฟอร์มใน modal: วาง grid ของฟิลด์ใน <div class="p-6 ..."> ของ modal (ข้อ 4.9) ไม่ต้องห่อด้วยการ์ดอีกชั้น -->
<!-- Readonly / disabled: เพิ่ม bg-neutral-50 dark:bg-neutral-800 text-primary/70 cursor-not-allowed -->
<!-- Checkbox / radio: ใช้ @tailwindcss/forms -> class="rounded border-neutral-300 text-primary focus:ring-primary/20" วางใน <label class="inline-flex items-center gap-2 text-sm"> -->
<!-- วันที่: ใช้ <input type="date"> (browser แสดงตาม locale เครื่อง) แต่ข้อความวันที่ในตาราง/การ์ดแสดงแบบไทย พ.ศ. ตามข้อ 2.5 -->
<!-- แนบไฟล์: ซ่อน input แล้วใช้ label หน้าตาแบบปุ่ม Secondary + ชื่อไฟล์ด้านข้าง -->
<label class="inline-flex items-center gap-2 h-10 px-4 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-sm font-semibold text-primary dark:text-white hover:bg-neutral-50 dark:hover:bg-neutral-800 cursor-pointer">
  <span class="material-symbols-outlined text-lg">upload</span>เลือกไฟล์<input type="file" class="hidden">
</label>
```

Layout ของฟอร์ม:
```html
<form class="portal-card rounded-2xl overflow-hidden">
  <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4"> ...fields... </div>
  <div class="px-5 py-4 border-t border-neutral-100 dark:border-neutral-800 flex justify-end gap-2">
    <!-- Secondary: ยกเลิก | Primary: บันทึก -->
  </div>
</form>
```
ถ้าฟอร์มยาว ให้แบ่ง section เป็นการ์ดหลายใบ แต่ละใบมีหัวข้อพร้อมไอคอน (เหมือนหน้า utilities/form)

### 4.6 Filter bar + Table + Pagination (หน้า list) 🔒
```html
<div class="portal-card rounded-2xl overflow-hidden">
  <!-- Filter -->
  <form method="GET" class="p-4 border-b border-neutral-100 dark:border-neutral-800 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
    <div class="relative sm:col-span-2 lg:col-span-4"><!-- search input --></div>
    <select class="lg:col-span-2 ..."></select>
    <select class="lg:col-span-2 ..."></select>
    <select class="lg:col-span-2 ..."></select>
    <button class="lg:col-span-2 h-10 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary/90 dark:bg-white dark:text-primary">ค้นหา</button>
  </form>

  <!-- Table -->
  <div class="responsive-table-wrap relative">
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left text-xs font-semibold text-primary/70 dark:text-white/70 border-b border-neutral-100 dark:border-neutral-800">
          <th class="px-5 py-3">พนักงาน</th>
          <th class="px-5 py-3 hidden md:table-cell">ฝ่าย</th>
          <th class="px-5 py-3 text-right">จำนวนเงิน</th>
          <th class="px-5 py-3">สถานะ</th>
          <th class="px-5 py-3 w-px"><span class="sr-only">Actions</span></th>
        </tr>
      </thead>
      <tbody>
        <tr class="border-t border-neutral-100 dark:border-neutral-800 hover:bg-neutral-50 dark:hover:bg-neutral-800/50 transition-colors">
          <td class="px-5 py-3">
            <div class="flex items-center gap-3">
              <img class="size-9 rounded-full object-cover bg-neutral-100" src="..." alt="">
              <div class="min-w-0">
                <p class="font-medium text-primary dark:text-white truncate">นายตัวอย่าง ใจดี</p>
                <p class="text-xs text-primary/70 dark:text-white/70">110001 · Mr. Example</p>
              </div>
            </div>
          </td>
          <td class="px-5 py-3 hidden md:table-cell">บริหาร</td>
          <td class="px-5 py-3 text-right tabular-nums">1,250.00</td>
          <td class="px-5 py-3"><!-- badge 4.7 --></td>
          <td class="px-5 py-3"><div class="flex gap-1 justify-end"><!-- icon buttons --></div></td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="px-5 py-3 border-t border-neutral-100 dark:border-neutral-800 flex flex-wrap items-center justify-between gap-3 text-sm">
    <p class="text-primary/70 dark:text-white/70 text-xs">แสดง 1–20 จาก 333 รายการ</p>
    <div class="flex items-center gap-1">
      <button class="size-8 rounded-lg flex items-center justify-center hover:bg-neutral-100 dark:hover:bg-neutral-800 disabled:opacity-40"><span class="material-symbols-outlined text-lg">chevron_left</span></button>
      <button class="size-8 rounded-lg bg-primary text-white dark:bg-white dark:text-primary text-xs font-semibold">1</button>
      <button class="size-8 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800 text-xs">2</button>
      <button class="size-8 rounded-lg flex items-center justify-center hover:bg-neutral-100 dark:hover:bg-neutral-800"><span class="material-symbols-outlined text-lg">chevron_right</span></button>
    </div>
  </div>
</div>
```
ตัวเลขชิดขวาและใช้ `tabular-nums` ส่วนคอลัมน์รองให้ซ่อนบนจอเล็กด้วย `hidden md:table-cell`

### 4.7 Badge / Chip 🔒
```html
<!-- Status badge (สีจากข้อ 2.3) -->
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold whitespace-nowrap bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300"><span class="material-symbols-outlined text-sm">schedule</span>รออนุมัติ</span>
<!-- Status dot + text -->
<span class="inline-flex items-center gap-1.5 text-sm"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>ปฏิบัติงาน</span>
<!-- Count chip (ข้อมูลสรุป) -->
<span class="px-2.5 py-1 rounded-lg bg-neutral-100 dark:bg-white/10 text-primary/70 dark:text-white/70 text-xs font-semibold">กำลังดำเนินการ 0 งาน</span>
<!-- Notification count (ข้อยกเว้นเดียวที่ใช้ text-[10px] ได้) -->
<span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center">2</span>
```

### 4.8 Tabs 🔒

**ก. Segmented** สลับมุมมอง/หมวดของหน้า (2–5 ตัว) วางไว้เหนือการ์ด
```html
<div class="inline-flex gap-1 p-1 rounded-xl bg-neutral-100 dark:bg-white/5">
  <button class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-semibold transition-colors bg-white dark:bg-neutral-900 text-primary dark:text-white shadow-sm">ทั้งหมด</button>
  <button class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-semibold transition-colors text-neutral-500 dark:text-white/70 hover:text-primary dark:hover:text-white">รออนุมัติ</button>
</div>
```

**ข. Pill filter + ตัวเลข** กรองตามสถานะ (หลายตัว เลื่อนแนวนอนได้) ตาม `it/work_requests.php` ใช้ `<a>` ถ้าเปลี่ยน URL / `<button type="button">` ถ้ากรองด้วย JS (class เดียวกัน) วางเหนือการ์ดตาราง หรือในแถบบนของการ์ดก็ได้
```html
<div class="flex gap-2 overflow-x-auto pb-1">
  <a class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-full border text-sm whitespace-nowrap shrink-0 transition-colors bg-primary border-primary text-white font-semibold dark:bg-white dark:border-white dark:text-primary">ต้องดำเนินการ <span class="opacity-70">82</span></a>
  <a class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-full border text-sm whitespace-nowrap shrink-0 transition-colors bg-white dark:bg-neutral-900 border-neutral-200 dark:border-neutral-700 text-neutral-700 dark:text-neutral-300 hover:bg-neutral-50 dark:hover:bg-neutral-800">เสร็จสิ้น <span class="text-neutral-400">916</span></a>
</div>
```

### 4.9 Modal / Confirm 🔒

> ระบบที่โหลด `portal-ui.js` มี `openModal()` / `closeModal()` / Esc / คลิกพื้นหลัง และ `confirmDialog()` แล้ว **ไม่ต้องวาง `<script>` และ markup ของ confirm** วางเฉพาะ markup ของ modal ตัวเอง (หน้าใน webportal ที่ยังไม่โหลด `portal-ui.js` ใช้ script ใน `DESIGN.webportal.md` ข้อ 4.9)

```html
<div id="exampleModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/50">
  <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-xl border border-black/[0.06] dark:border-white/5 w-full max-w-md max-h-[90vh] flex flex-col">
    <div class="px-6 py-4 border-b border-neutral-100 dark:border-neutral-800 flex items-center justify-between">
      <h3 class="text-lg font-bold text-primary dark:text-white">หัวข้อ</h3>
      <button class="size-8 rounded-lg flex items-center justify-center text-neutral-500 hover:bg-neutral-100 dark:hover:bg-neutral-800" onclick="closeModal('exampleModal')">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <div class="p-6 overflow-y-auto flex flex-col gap-4"> ... </div>
    <div class="px-6 py-4 border-t border-neutral-100 dark:border-neutral-800 flex justify-end gap-2">
      <!-- Secondary: ยกเลิก | Primary/Danger: ยืนยัน -->
    </div>
  </div>
</div>
```
ขนาด: `max-w-md` (ยืนยัน/ฟอร์มสั้น), `max-w-2xl` (ฟอร์ม), `max-w-4xl` (รายละเอียด)

Modal ทุกตัว: ปิดได้ด้วยปุ่ม ✕, ปุ่มยกเลิก, กด `Esc` และคลิกพื้นหลังดำ (modal ฟอร์มใส่ `data-keep` เพื่อไม่ให้คลิกพื้นหลังแล้วปิด) id ของ modal ต้องลงท้ายด้วย `Modal` ฟอร์มใน modal: ใส่ `<form id="xxxForm" class="p-6 overflow-y-auto ...">` แทน `<div class="p-6 ...">` แล้วปุ่มบันทึกใน footer ใช้ `type="submit" form="xxxForm"`

**Confirm (ใช้แทน `confirm()`)** เรียก `if (await confirmDialog({ title, text, okText, cancelText, danger, icon })) { ... }` จาก `portal-ui.js` (สร้าง markup ให้เอง: ไอคอนวงกลม `size-12` แดง/เหลือง, หัวข้อ, ข้อความ, ปุ่ม 2 ปุ่ม `grid-cols-2`) `danger: false` = ปุ่มยืนยันสี primary + ไอคอน warning
```js
// ใช้: if (await confirmDialog({ title: 'ลบคำขอ #1091?', text: 'ลบแล้วกู้คืนไม่ได้', okText: 'ลบ' })) { ... }
```

### 4.10 Toast / Notice 🔒

> `showToast()` มีใน `portal-ui.js` แล้ว

```html
<!-- Toast: showToast(msg, icon, cls) — มุมขวาล่าง สีทึบ มีไอคอน หายเองใน 4 วินาที
     สำเร็จ: showToast('บันทึกแล้ว')
     ผิดพลาด: showToast('บันทึกไม่สำเร็จ', 'error', 'bg-red-600')
     โหมดทดลอง/เตือน: showToast('...', 'warning', 'bg-amber-600')
     ข้อมูลทั่วไป: showToast('...', 'info', 'bg-primary') -->

<!-- Pattern เรียก API: ตอบกลับเป็น { success, message } แล้วแสดง toast เสมอ -->
<!-- const j = await (await fetch(url, {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(data)})).json();
     showToast(j.message || (j.success ? 'สำเร็จ' : 'ไม่สำเร็จ'), j.success ? 'check_circle' : 'error', j.success ? 'bg-emerald-600' : 'bg-red-600'); -->

<!-- Notice box ในหน้า (คำแนะนำ / เตือน) -->
<div class="flex items-start gap-2 rounded-xl border border-amber-200 dark:border-amber-800 bg-amber-50 dark:bg-amber-900/20 text-amber-800 dark:text-amber-300 px-4 py-3 text-sm">
  <span class="material-symbols-outlined text-lg">info</span>
  <p>เลือกประเภทการเบิกด้านบนก่อน แล้วจึงเพิ่มสินค้า</p>
</div>
```
Notice เปลี่ยนเฉพาะ 4 class สีตามข้อ 2.3 (ไอคอน `info` / `check_circle` / `error`):
- info: `border-sky-200 dark:border-sky-800 bg-sky-50 dark:bg-sky-900/20 text-sky-700 dark:text-sky-300`
- success: `border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-300`
- error: `border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-300`

### 4.11 Dropdown menu 🔒
```html
<div class="relative">
  <button class="h-10 px-4 rounded-lg border ...">ส่งออก <span class="material-symbols-outlined text-base">expand_more</span></button>
  <div class="hidden absolute right-0 mt-2 w-64 bg-white dark:bg-neutral-900 rounded-xl shadow-lg border border-neutral-200 dark:border-neutral-700 z-50 overflow-hidden py-1">
    <a href="#" class="flex items-center gap-2 px-4 py-2.5 text-sm text-primary dark:text-white hover:bg-neutral-50 dark:hover:bg-neutral-800">
      <span class="material-symbols-outlined text-lg text-primary/70">table_view</span>Excel
    </a>
  </div>
</div>
```

### 4.12 Empty state / Loading 🔒
```html
<div class="flex flex-col items-center justify-center py-12 text-center">
  <span class="material-symbols-outlined text-5xl text-neutral-300 dark:text-neutral-600 mb-2">inbox</span>
  <p class="text-sm font-medium text-primary/70 dark:text-white/70">ยังไม่มีข้อมูล</p>
  <p class="text-xs text-primary/70 dark:text-white/70 mt-1">ลองเปลี่ยนตัวกรอง หรือเพิ่มรายการใหม่</p>
</div>

<div class="flex items-center justify-center py-12 text-primary/70">
  <span class="material-symbols-outlined animate-spin">progress_activity</span>
  <span class="ml-2 text-sm">กำลังโหลด...</span>
</div>
```
ในตาราง ให้ใส่ empty state ใน `<td colspan="N" class="px-5 py-12 text-center">` ถ้ารู้รูปร่างของเนื้อหาล่วงหน้า (การ์ด / แถว) ใช้ Skeleton ข้อ 4.19 แทน spinner

### 4.13 กราฟ (Chart.js 4.4.1) 🔒

🔒 ล็อก: palette 5 สี, สีสถานะ, ค่าของกราฟแต่ละชนิด · 🎛 เลือกได้: สีประจำหมวด, ไล่เฉดสำหรับหมวดเยอะ

ใช้ palette จาก `pages/it/dashboard.php` อยู่ใน `portal.css` แล้ว ใส่ class `chart-scope` บน content wrapper (หรือการ์ด) แล้วให้ JS อ่านค่า ไม่ต้องเขียน `<style>` เพิ่ม

| ตัวแปร | ใช้กับ |
|---|---|
| `--s1` น้ำเงิน, `--s2` ส้ม, `--s3` เขียวน้ำทะเล, `--s4` เหลืองทอง, `--s5` เทา | ชุดข้อมูลตามลำดับ (`--s5` = "อื่นๆ" หรือช่วงเวลาเปรียบเทียบ) |
| `--ink` / `--ink-strong` / `--grid` / `--surface` | ตัวอักษรแกน / ตัวเลขเด่น / เส้น grid / สีพื้นสำหรับเว้นช่อง |
| `--ok` / `--warn` / `--bad` / `--info` | สีสถานะของกราฟ = emerald / amber / red / sky (ข้อ 2.3) ใช้แทนการ hardcode hex ใน JS |

```js
const css = v => getComputedStyle(document.querySelector('.chart-scope')).getPropertyValue(v).trim();
const font = { family: 'Prompt', size: 12 };
const small = window.innerWidth < 640;
// แกนค่า: grid { color: css('--grid') }, border { display:false }, ticks { color: css('--ink'), font, maxTicksLimit: small ? 4 : 5 }
// แกนหมวด/เวลา: grid { display:false }, ticks { maxTicksLimit: small ? 6 : 12, maxRotation: 0 }
// legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font } }
```

**ชนิดกราฟ**
- **แท่ง:** `borderRadius: 4`, `borderSkipped: 'start'`, `maxBarThickness: 36` (แนวนอน `barThickness: 18`) stacked หลายชุดใส่ `borderColor: css('--surface')` + `borderWidth: 2`
- **เส้น:** `borderWidth: 2`, `pointRadius: 0`, `pointHoverRadius: 4`, `tension: .3`, `interaction: { mode: 'index', intersect: false }` เส้นเปรียบเทียบช่วงก่อน (ปีก่อน / เดือนก่อน) ใช้ `--s5` + `borderDash: [4, 4]`
- **Combo แท่ง + เส้น:** แท่งเป็นค่าหลักแกนซ้าย เส้น (เช่น % เติบโต) ใช้แกนขวา `y2` (`position: 'right'`, `grid.display: false`) และ `order: 0` ให้เส้นอยู่บน
- **โดนัท:** `cutout: '65%'`, legend ขวา (จอเล็กล่าง), tooltip แสดงค่า + % เกิน 5 หมวดรวมเป็น "อื่นๆ" (`--s5`) หรือใช้ไล่เฉด (ด้านล่าง) ถ้าผู้ใช้ต้องเห็นทุกหมวด
- **Sparkline** (เส้นเล็กในการ์ด): ชนิด line สูง `h-10`, ปิดแกน / legend / tooltip, `--s1`

**สี**
- 1 ชุด `--s1`, 2 ชุด `--s1` + `--s2`, 3–5 หมวด `--s1`…`--s5` ตามลำดับ
- กราฟที่สื่อสถานะ (สำเร็จ / รอ / ผิดพลาด / ข้อมูล) ใช้ `css('--ok')` / `css('--warn')` / `css('--bad')` / `css('--info')` (= emerald / amber / red / sky ข้อ 2.3) ห้าม hardcode hex ใน JS
- **สีประจำหมวด (🎛):** ข้อมูลที่มีหมวดตายตัว (เช่น Online / Offline / ฝากขาย) กำหนดให้แต่ละหมวดใช้ `--sN` ตัวเดิมทุกกราฟในระบบ แล้วบันทึกใน `DESIGN.<ชื่อระบบ>.md` ใช้เฉพาะ 5 สีนี้ ห้ามใช้สีกราฟกับปุ่ม / ขอบ / พื้นการ์ด
- **ไล่เฉดสีเดียว (🎛):** หมวดเกิน 5 ที่ผู้ใช้ต้องเห็นครบ (เช่น สาขา 8 แห่ง, platform 6 ตัว) หรือข้อมูลที่มีลำดับ (อันดับ) ใช้ `--s1` ทึบ → จาง แทนการรวมเป็น "อื่นๆ" เรียงจากค่ามากไปน้อย และต้องมีชื่อ + ค่าของทุกหมวด (legend หรือ label บนแท่ง) เพราะเฉดที่ใกล้กันแยกด้วยตาไม่ได้
```js
// ไล่เฉด n หมวดจากสีเดียว (alpha 1 → 0.3)
const ramp = (n, hex = css('--s1')) => {
  const [r, g, b] = [1, 3, 5].map(i => parseInt(hex.slice(i, i + 2), 16));
  return Array.from({ length: n }, (_, i) => `rgba(${r}, ${g}, ${b}, ${(n === 1 ? 1 : 1 - 0.7 * i / (n - 1)).toFixed(2)})`);
};
```

**รูปแบบ** ตัวเลขแกนย่อ `ลบ.` / `พัน`, tooltip แสดงตัวเต็ม `toLocaleString('th-TH')` + หน่วย, label เดือนแบบ `ต.ค. 68` (ข้อ 2.5)

**การวาง** ในการ์ดข้อ 4.3 และให้ `<canvas>` อยู่ใน div ที่สูงคงที่ `h-72` (มือถือ `h-64` ก็ได้) + `maintainAspectRatio: false` ใส่ `role="img"` + `aria-label` อธิบายกราฟ ถ้าวาดใหม่ต้อง `destroy()` กราฟเดิมก่อน (`charts[id]?.destroy()`) กราฟ 2 ใบเรียงกันใช้ `grid grid-cols-1 lg:grid-cols-2 gap-6`

ตัวอย่างครบทุกชนิด: `examples/dashboard.html` ใน Design Kit

### 4.14 Stat card + trend 🔒
```html
<div class="portal-card rounded-2xl p-4">
  <p class="text-sm text-primary/70 dark:text-white/70 truncate">Online</p>
  <p class="mt-1 text-2xl font-bold text-primary dark:text-white tabular-nums leading-tight">5.1 ลบ.</p>
  <div class="mt-2 flex flex-wrap items-center gap-2">
    <!-- ขึ้น -->
    <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400"><span class="material-symbols-outlined text-sm">trending_up</span>12.4%</span>
    <!-- ลง: bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-400 + trending_down -->
    <!-- คงที่: bg-neutral-100 text-neutral-600 dark:bg-white/10 dark:text-neutral-300 + trending_flat -->
    <span class="text-xs text-primary/70 dark:text-white/70">เทียบ พ.ย. 69</span>
  </div>
</div>
```
วางใน `stat-grid` เหมือนข้อ 4.4 ตัวชี้วัดที่ "ลดลง = ดี" (เช่น รับคืน, ต้นทุน) ให้สลับสี (ลดลงใช้ emerald) แต่ไอคอนยังตามทิศทางจริง

### 4.15 Progress bar 🔒
```html
<div class="flex items-center gap-3">
  <div class="flex-1 h-2 rounded-full bg-neutral-100 dark:bg-white/10 overflow-hidden" role="progressbar" aria-valuenow="78" aria-valuemin="0" aria-valuemax="100" aria-label="ความคืบหน้าเทียบเป้า">
    <div class="h-full rounded-full bg-primary dark:bg-white" style="width:78%"></div>
  </div>
  <span class="text-xs font-semibold text-primary dark:text-white tabular-nums">78%</span>
</div>
```
ถึงเป้าแล้วเปลี่ยนแถบเป็น `bg-emerald-500` ต้องมีตัวเลข % ข้างแถบเสมอ ความกว้างใช้ `style="width:…%"` (ค่าเปลี่ยนตามข้อมูล)

**เกิน 100%:** แถบเต็มที่ 100% (`style="width:100%"` + `bg-emerald-500`) ไม่ยืดเกินราง แต่ตัวเลขแสดงค่าจริง เช่น `130%` และ `aria-valuenow="130"` (คง `aria-valuemax="100"`)

**หลายท่อน (แยกตามหมวด):** เช่น ยอดรวมเทียบเป้าแยกตามช่องทาง สีใช้สีประจำหมวดข้อ 4.13 (ต้องอยู่ใน `.chart-scope`) ทุกท่อนต้องมี legend พร้อมตัวเลข ผลรวมเกิน 100% ให้ย่อทุกท่อนตามสัดส่วนให้เต็มราง แล้วแสดงค่าจริงที่ตัวเลข
```html
<div class="flex flex-col gap-2">
  <div class="flex h-2 rounded-full bg-neutral-100 dark:bg-white/10 overflow-hidden" role="img" aria-label="ยอดขาย 78% ของเป้า: Online 41%, Offline 27%, ฝากขาย 10%">
    <div class="h-full" style="width:41%; background:var(--s1)"></div>
    <div class="h-full" style="width:27%; background:var(--s2)"></div>
    <div class="h-full" style="width:10%; background:var(--s3)"></div>
  </div>
  <div class="flex flex-wrap gap-3 text-xs text-primary/70 dark:text-white/70">
    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full" style="background:var(--s1)"></span>Online 41%</span>
    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full" style="background:var(--s2)"></span>Offline 27%</span>
    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full" style="background:var(--s3)"></span>ฝากขาย 10%</span>
    <span class="ml-auto font-semibold text-primary dark:text-white tabular-nums">รวม 78%</span>
  </div>
</div>
```

### 4.16 Hero card (ไม่เกิน 1 ใบต่อหน้า) 🔒
ใช้โชว์ตัวเลขที่สำคัญที่สุดของหน้า วางบนสุดถัดจาก page heading การ์ดอื่นยังเป็น `portal-card` สีขาว
```html
<div class="rounded-2xl bg-primary text-white p-6 dark:bg-white/10">
  <div class="flex items-center gap-2 text-sm text-white/70"><span class="material-symbols-outlined text-lg">payments</span>ยอดขายรวม ธ.ค. 69</div>
  <div class="mt-1 flex flex-wrap items-baseline gap-3">
    <p class="text-3xl lg:text-4xl font-bold tabular-nums leading-tight">12.5 ลบ.</p>
    <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full text-xs font-semibold bg-white/10 text-white"><span class="material-symbols-outlined text-sm">trending_up</span>8.2%</span>
    <span class="text-xs text-white/70">เทียบ พ.ย. 69</span>
  </div>
  <div class="mt-4 flex items-center gap-3">
    <div class="flex-1 h-2 rounded-full bg-white/20 overflow-hidden" role="progressbar" aria-valuenow="78" aria-valuemin="0" aria-valuemax="100"><div class="h-full rounded-full bg-white" style="width:78%"></div></div>
    <span class="text-xs font-semibold tabular-nums">78% ของเป้า</span>
  </div>
</div>
```
บนพื้นเข้ม trend pill ใช้ `bg-white/10 text-white` (ไม่ใช้เขียว/แดง ไอคอนบอกทิศทางแทน) ห้ามใส่รูปภาพหรือ gradient

### 4.17 Date range 🎛

- 🔒 ล็อก (หน้าตา): segmented ข้อ 4.8 ก. (ปุ่ม `px-3 py-1.5`) + `<input type="date">` class เดียวกับ input ข้อ 4.5 (`h-10` ไม่ต้องมี `w-full`) วางชิดขวาของ page heading คู่กับปุ่มส่งออก จอเล็กเรียงลงมา (`flex flex-col sm:flex-row gap-2`) ช่องวันที่แสดงเมื่อเลือกตัวเลือกที่ต้องกรอกวันเท่านั้น
- 🎛 เลือกได้: **จำนวนและชื่อ preset** ไม่เกิน 5 ตัว ค่าเริ่มต้น **วันนี้ / เดือนนี้ / ปีนี้ / กำหนดเอง** (อื่นๆ เช่น 7 วันล่าสุด, สัปดาห์นี้, ไตรมาสนี้)
- 🎛 เลือกได้: **จำนวนช่องวันที่** ช่วงวันที่ = 2 ช่องคั่นด้วยคำว่า "ถึง" · วันเดียว (เช่น เจาะดูวันในอดีต) = 1 ช่อง ตั้งชื่อตัวเลือกให้ตรงความหมาย เช่น "เลือกวัน" และใส่ `aria-label` บอกว่าเป็นวันที่ข้อมูล
- บันทึก preset และแบบช่องวันที่ที่ระบบเลือกใน `DESIGN.<ชื่อระบบ>.md`

### 4.18 Tooltip 🔒
```html
<span class="portal-tip" data-tip="รวม Online + Offline + ฝากขาย หักรับคืนแล้ว" tabindex="0" aria-label="คำอธิบาย">
  <span class="material-symbols-outlined text-base text-primary/50">info</span>
</span>
```
CSS อยู่ใน `portal.css` แสดงทั้งตอน hover และ focus (คีย์บอร์ด) ด้านบนเป็นค่าเริ่มต้น เพิ่ม class `tip-below` ให้แสดงด้านล่าง ใช้กับคำอธิบายสั้น (ไม่เกิน 2 บรรทัด) ห้ามซ่อนข้อมูลสำคัญไว้ใน tooltip อย่างเดียว
- **ทิศทาง (v1.4):** ค่าเริ่มต้นด้านบน · `tip-below` ด้านล่าง · `tip-right` ด้านขวา
- ใช้กับ `<a>` / `<button>` ได้ (ใส่ `cursor-pointer` เอง): `display` / `cursor` ของ `.portal-tip` มี specificity 0 จึงถูก utility บน element เดียวกันทับได้

### 4.19 Skeleton loading 🔒

🔒 ล็อก: `animate-pulse`, radius และขนาดเท่าเนื้อหาจริง · 🎛 เลือกได้: ความกว้าง
```html
<div class="flex items-center gap-3" aria-busy="true">
  <div class="animate-pulse rounded-lg bg-neutral-100 dark:bg-white/10 size-10"></div>
  <div class="flex-1 flex flex-col gap-2">
    <div class="animate-pulse rounded-lg bg-neutral-100 dark:bg-white/10 h-4 w-32"></div>
    <div class="animate-pulse rounded-lg bg-neutral-100 dark:bg-white/10 h-3 w-24"></div>
  </div>
</div>
```
- ขนาดและ radius เท่าเนื้อหาจริง: ข้อความ / ไอคอน `rounded-lg`, stat card → กล่อง `h-24 rounded-2xl`, กราฟ → `h-72 rounded-2xl`
- สี: **ในการ์ด** (พื้นขาว) `bg-neutral-100 dark:bg-white/10` · **วางบนพื้น content** (`#f6f6f7`) โดยตรง เช่น skeleton แทนการ์ดทั้งใบ ใช้ `bg-neutral-200 dark:bg-white/10` (`neutral-100` แทบมองไม่เห็นบนพื้นนี้)
- 🎛 ความกว้างตามเนื้อหาจริง เช่น `w-16` / `w-24` / `w-32` / `w-48` / `w-full` (ขนาดที่ไม่มีใน `tailwind.css` ใช้ `style="width:…"` ได้ตามข้อ 0.2 กฎ 5)
- animation อื่นดูหลักข้อ 2.6

### 4.20 Zone heading 🔒
หัวข้อกลุ่มของการ์ดหลายใบ (อยู่ระหว่าง page heading กับ card title)
```html
<section>
  <h3 class="mb-3 text-sm font-semibold text-primary/70 dark:text-white/70"><span class="flex items-center gap-2"><span class="material-symbols-outlined text-lg">storefront</span>แยกตามช่องทาง</span></h3>
  <!-- stat-grid หรือ grid ของการ์ด -->
</section>
```
`<section>` และ `<h3>` ไม่มี class ที่ตั้ง `display` (`flex` อยู่ที่ `<span>` ข้างใน) จึงซ่อนทั้งโซนหรือเฉพาะหัวข้อด้วย attribute `hidden` ได้ (ข้อ 0.2 กฎ 15)

### 4.21 รายการจัดลำดับ / ตั้งค่าการแสดงผล 🔒
ใช้ใน modal หรือการ์ด "ตั้งค่าแดชบอร์ด": แถวละ 1 รายการ `flex items-center gap-3 px-4 py-3 border-t border-neutral-100 dark:border-neutral-800` มี checkbox (ข้อ 4.5) แสดง/ซ่อน + ชื่อ + ปุ่มไอคอน `arrow_upward` / `arrow_downward` (icon button ข้อ 4.2) สำหรับเลื่อนลำดับ ลากวางทำด้วย HTML5 drag หรือ JS utility ที่ไม่มี style เช่น SortableJS (ข้อ 1.2) ก็ได้ ใส่ไอคอน `drag_indicator` นำหน้า และยังต้องมีปุ่มขึ้น/ลงไว้สำหรับคีย์บอร์ดเสมอ

### 4.22 การ์ดที่คลิกได้ 🔒
stat card (ข้อ 4.4 / 4.14) ที่คลิกแล้วเปิด modal รายละเอียด หรือเลื่อนไป section
```html
<div class="portal-card rounded-2xl p-4 flex items-center gap-3 cursor-pointer transition-colors hover:bg-neutral-50 dark:hover:bg-neutral-800/50"
     role="button" tabindex="0" aria-haspopup="dialog" aria-label="ยอดขาย Online ดูรายละเอียด"
     onclick="openModal('onlineModal')" onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); this.click(); }">
  <!-- เนื้อหาการ์ดข้อ 4.4 / 4.14 -->
  <span class="material-symbols-outlined ml-auto text-primary/40 dark:text-white/30">chevron_right</span>
</div>
```
- ต้องมีสัญญาณว่าคลิกได้: ไอคอน `chevron_right` (เปิดรายละเอียด) หรือ `open_in_full` (เปิด modal ขนาดใหญ่) ชิดขวา + hover
- ถ้าในการ์ด **ไม่มี** element ที่ focus ได้ซ้อนอยู่ ใช้ `<button type="button">` (เปิด modal) หรือ `<a href="#section-id">` (เลื่อนไป section) แทน `div` ได้เลย ถ้ามี (เช่น tooltip ข้อ 4.18) ใช้ `role="button" tabindex="0"` + กด Enter / Space ได้ตามตัวอย่าง
- focus ring มาจาก `portal.css` อัตโนมัติ (`[tabindex]`) ห้ามใส่ `outline-none`

### 4.23 ตัวกรองแบบ modal 🔒
ใช้เมื่อหน้ามีตัวกรอง **5 ตัวขึ้นไป** (น้อยกว่านี้ใช้ filter bar ข้อ 4.6) ปุ่ม "ตัวกรอง" ใน page heading → modal ข้อ 4.9 (`max-w-2xl`, ใส่ `data-keep`) + แถวชิปแสดงตัวกรองที่เลือกอยู่ เหนือเนื้อหา
```html
<!-- ปุ่ม (Secondary ข้อ 4.2) + ตัวเลข = จำนวนตัวกรองที่ไม่ใช่ค่าเริ่มต้น (0 = ไม่แสดงตัวเลข) -->
<button type="button" onclick="openModal('filterModal')" class="h-10 px-4 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-sm font-semibold text-primary dark:text-white flex items-center gap-2 hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
  <span class="material-symbols-outlined text-lg">filter_list</span>ตัวกรอง
  <span class="h-5 px-1.5 rounded-full bg-primary text-white dark:bg-white dark:text-primary text-xs font-semibold inline-flex items-center tabular-nums" aria-label="เลือกอยู่ 3 ตัว">3</span>
</button>

<!-- ชิปตัวกรองที่เลือก (หน้าตาแบบ pill ข้อ 4.8 ข.) คลิกเพื่อเอาออก -->
<div class="flex flex-wrap gap-2">
  <button type="button" class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-full border text-sm whitespace-nowrap transition-colors bg-white dark:bg-neutral-900 border-neutral-200 dark:border-neutral-700 text-neutral-700 dark:text-neutral-300 hover:bg-neutral-50 dark:hover:bg-neutral-800" aria-label="เอาตัวกรอง ช่องทาง: Online ออก">
    ช่องทาง: Online<span class="material-symbols-outlined text-base">close</span>
  </button>
  <button type="button" class="h-9 px-2 text-sm font-semibold text-primary/70 hover:text-primary dark:text-white/70 dark:hover:text-white">ล้างทั้งหมด</button>
</div>
```
- ใน modal: ฟิลด์วางใน `<form id="filterForm" class="p-6 overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-4">` footer มีปุ่ม Secondary "ล้างค่า" และ Primary "ใช้ตัวกรอง" (`type="submit" form="filterForm"`)
- ไม่มีตัวกรองที่เลือก = ซ่อนแถวชิปทั้งแถว (ห่อด้วย element ที่ไม่มี class `flex` ถ้าซ่อนด้วย `hidden` ข้อ 0.2 กฎ 15)
- เก็บค่าตัวกรองใน URL query ได้ เพื่อให้ refresh / แชร์ลิงก์แล้วได้ผลเดิม

### 4.24 ส่วนพับ/กาง ("ดูทั้งหมด") 🔒
ตาราง / รายการยาวใต้กราฟ ใช้ `<details>` ของ HTML (ไม่ต้องใช้ JS, คีย์บอร์ดใช้ได้เอง)
```html
<details class="group portal-card rounded-2xl overflow-hidden">
  <summary class="list-none cursor-pointer select-none px-5 py-4 flex items-center justify-between gap-3 hover:bg-neutral-50 dark:hover:bg-neutral-800/50 transition-colors">
    <span class="font-bold text-primary dark:text-white flex items-center gap-2"><span class="material-symbols-outlined">table_view</span>รายการทั้งหมด <span class="text-xs font-normal text-primary/70 dark:text-white/70">128 รายการ</span></span>
    <span class="material-symbols-outlined text-primary/70 dark:text-white/70 transition-transform group-open:rotate-180">expand_more</span>
  </summary>
  <div class="border-t border-neutral-100 dark:border-neutral-800">
    <!-- ตาราง ข้อ 4.6 (ครอบ responsive-table-wrap) หรือรายการ -->
  </div>
</details>
```
- หัวต้องบอกจำนวนรายการ ห้ามพับข้อมูลที่สำคัญที่สุดของหน้า (ค่าเริ่มต้นปิด ใส่ `open` ถ้าอยากให้เปิดไว้)
- การ์ดที่มีรายการสั้น + ส่วนที่เหลือ: แสดง 5 แถวแรกปกติ แล้วใส่ `<details>` (ไม่ต้องมี `portal-card`) ท้ายการ์ด หัวข้อ "ดูทั้งหมด (N)"

---

## 5. Page patterns

| ประเภท | ลำดับ block (ใน content wrapper `gap-6`) | ตัวอย่างในระบบ |
|---|---|---|
| **List / จัดการข้อมูล** | Page heading + actions, stat cards (ถ้ามี), การ์ด filter + table + pagination | `hr/employees.php` |
| **Dashboard / รายงาน** | Page heading + date range (4.17) + Export, hero card (4.16, ถ้ามี), zone heading (4.20) + stat + trend (4.14 / คลิกได้ 4.22), กราฟ `grid lg:grid-cols-2 gap-6`, ตารางรายการสำคัญ / ส่วนพับ "ดูทั้งหมด" (4.24) ตัวกรองเยอะใช้ modal (4.23) (content `max-w-screen-2xl` ได้) | `facility/dashboard.php`, `examples/dashboard.html` |
| **Form / บันทึกข้อมูล** | Page heading + ลิงก์ไปหน้า list/report (secondary), การ์ดตัวเลือกหลัก, การ์ด section ละใบ (หัวข้อ + ไอคอน), ปุ่มบันทึกชิดขวา (sticky ล่างถ้าฟอร์มยาว) | `utilities/form.php` |
| **Request / Shop** | heading, tabs เลือกประเภท, notice, `grid xl:grid-cols-3` (รายการ 2 คอลัมน์ + panel สรุปคำขอ sticky 1 คอลัมน์) | `welfare/request.php` |
| **Detail** | heading + status badge + actions, `grid lg:grid-cols-3 gap-6` (เนื้อหา 2 คอลัมน์ + timeline/ผู้อนุมัติ 1 คอลัมน์) | – |
| **Settings** | heading, tabs, การ์ด section + ปุ่มบันทึกต่อ section | `settings/index.php` |

---

## 6. ไอคอนที่ใช้ประจำ (Material Symbols)

| ความหมาย | ไอคอน | ความหมาย | ไอคอน |
|---|---|---|---|
| เพิ่ม | `add` / `add_circle` | ค้นหา | `search` |
| แก้ไข | `edit` | ลบ | `delete` |
| ดู | `visibility` | ดาวน์โหลด/ส่งออก | `download` |
| นำเข้า | `upload` | กรอง | `filter_list` |
| อนุมัติ | `check_circle` | ปฏิเสธ | `cancel` |
| รอ | `schedule` | ปฏิทิน | `calendar_month` |
| ปิด | `close` | เมนูเพิ่มเติม | `more_vert` |
| ลิงก์ภายนอก | `open_in_new` | ย้อนกลับ / กลับ Webportal | `arrow_back` |
| เพิ่มขึ้น / ลดลง / คงที่ | `trending_up` / `trending_down` / `trending_flat` | คำอธิบาย | `info` |
| กราฟแท่ง / เส้น / วงกลม | `bar_chart` / `show_chart` / `pie_chart` | ยอดเงิน | `payments` |

---

## 7. Do / Don't

| ✅ Do | ❌ Don't |
|---|---|
| ปุ่มหลัก `bg-primary` ปุ่มรองเป็นแบบมีขอบ | ปุ่ม Export สีเขียว/แดงสด |
| palette `neutral-*` อย่างเดียว | ผสม `gray-*`, `slate-*`, `zinc-*` |
| การ์ด `portal-card rounded-2xl` | การ์ด `shadow-lg` หรือมีพื้นสี |
| ปุ่มกับ input สูง `h-10` เท่ากัน | `py-2` บ้าง `py-2.5` บ้าง |
| H1 ของหน้าใช้ class เดียวตามข้อ 2.2 | `font-black`, `text-3xl` ปนกัน |
| Confirm modal + Toast กลาง | `alert()`, `confirm()` และ toast ที่เขียนเองทุกหน้า |
| ข้อความรอง `text-primary/70` ขึ้นไป | ข้อความ `/50` หรือ `text-[10px]` |
| สถานะมีไอคอน/ข้อความประกอบ | สื่อด้วยสีอย่างเดียว |
| CSS เฉพาะระบบไว้ใน `app.css` ไฟล์เดียว | `<style>` ฝังในแต่ละหน้า หรือ copy `portal.css` ไปวางในหน้า |

---

## 8. Checklist ก่อนส่งงาน (ให้ AI ตรวจเองทุกครั้ง)

- [ ] ใช้ layout ข้อ 3 และ include ส่วนกลางครบ
- [ ] ไม่มี hex hardcode นอกจากที่ข้อ 2.1 อนุญาต
- [ ] ไม่มี `gray-`, `slate-`, `zinc-`
- [ ] ปุ่ม/input สูง `h-10`, radius ตามข้อ 2.4
- [ ] badge สถานะใช้สีตามข้อ 2.3
- [ ] ไม่มี `alert(` / `confirm(`
- [ ] ข้อความรองใช้ `/70` ขึ้นไป ไม่มี `text-[9px]`/`[10px]`/`[11px]` (ยกเว้นตัวเลขแจ้งเตือน)
- [ ] สถานะ / trend มีไอคอนหรือข้อความประกอบ
- [ ] โหลด `portal.css` (หลัง tailwind.css) และ `portal-ui.js` ไม่มี CSS/JS กลางซ้ำในหน้า
- [ ] เปิดที่ความกว้าง 375px แล้วไม่ล้นจอ
- [ ] ตารางมี empty state และ (ถ้าโหลดด้วย JS) loading state / skeleton ตารางที่ render จาก server มีแค่ empty state พอ
- [ ] ไม่มี `font-black` / `font-extrabold`
- [ ] การ์ดใช้ `portal-card rounded-2xl` (ไม่ใช่ `rounded-xl` หรือ `.home-card` / `.mt-card`)
- [ ] สีเทาเข้มใช้ `primary` เท่านั้น ไม่มี `#3f3f46`
- [ ] (หน้าใน webportal) ข้อความผ่าน `t()` และ output ผ่าน `htmlspecialchars`
- [ ] รัน `python tools/check-classes.py <ไฟล์>` (ใน kit) แล้วไม่มี Tailwind class ที่ไม่พบ
- [ ] ใช้ class ใหม่หรือไม่ ถ้าใช้ ต้องรัน `npm run build` (webportal: `tools/tailwind`, ระบบลูก: `tailwind/` ใน kit)
- [ ] component ที่ไม่มีในเอกสารบันทึกไว้ใน `DESIGN.<ชื่อระบบ>.md`
- [ ] ไม่ใช้ `cdn.tailwindcss.com`
- [ ] element ที่ซ่อนด้วย attribute `hidden` ไม่มี class `flex` / `grid` / `block` บนตัวเอง (ข้อ 0.2 กฎ 15)
- [ ] animation ตามข้อ 2.6 (≤ 600ms, ครั้งเดียว, เคารพ reduced motion ทั้ง CSS และ JS)
- [ ] library ใหม่เป็น JS utility ที่ไม่มี style และบันทึกใน `DESIGN.<ชื่อระบบ>.md` แล้ว (ข้อ 1.2)

---

## 9. ผลตรวจความไม่สม่ำเสมอในระบบปัจจุบัน (56 หน้า)

➡️ ย้ายไป `DESIGN.webportal.md` ข้อ 9 (v1.3) เป็นงานแก้ฝั่ง repo webportal ระบบลูกไม่ต้องอ่าน

---

## 10. คู่มือย้ายระบบเดิมมาใช้ kit

ทำทีละขั้น แต่ละขั้นใช้งานได้ทันที ไม่ต้องรอทำครบ

1. **กรอบหน้าก่อน (ได้ความเหมือนมากที่สุดเร็วที่สุด):** เพิ่มฟอนต์ Prompt + Material Symbols + `portal.css` + `portal-ui.js` แล้วเปลี่ยน sidebar / header เป็นข้อ 3.0c (PHP ใช้ `php/layout/`)
2. **เลิก `cdn.tailwindcss.com`:** ตั้ง build ด้วย `tailwind/` ใน kit แก้ `content` ให้ครอบไฟล์ของระบบ ถ้าระบบเดิมตั้ง `important: true` หรือ `preflight: false` คงไว้ชั่วคราวได้ (`corePlugins: { preflight: false }`) ห้ามแก้ `theme` เมื่อหน้าเก่าแปลงครบแล้วให้เอาออก (ดูข้อควรระวัง 10.1)
3. **CSS เดิม:** ย้ายรวมเข้า `assets/css/app.css` ไฟล์เดียว ระหว่างเปลี่ยนผ่าน class เดิมคงชื่อไว้ได้ (ไม่ต้องเปลี่ยนเป็น `app-` ทันที) แต่ห้ามเพิ่ม CSS ใหม่ที่ไม่ใช่ `app-` และทยอยลบเมื่อแปลงหน้านั้นเป็น utility แล้ว
4. **Font Awesome → Material Symbols:** `<i class="fa-solid fa-xxx">` → `<span class="material-symbols-outlined">yyy</span>` ตามตารางด้านล่าง แล้วเอา Font Awesome ออก
5. **`alert()` / `confirm()`** → `showToast()` / `await confirmDialog()`
6. **component ทีละหน้า** ตาม checklist ข้อ 8 (การ์ด → ปุ่ม/input → ตาราง → badge)

### 10.1 กับดักที่เจอบ่อยระหว่างย้าย

**ก. ปิด preflight (`preflight: false`) แล้วกรอบ kit เพี้ยน** preflight เป็นตัวตั้ง `border-style: solid` และล้างสไตล์ปุ่มของ browser เมื่อปิด:
- utility `border` / `border-t` / `border-b` **ไม่แสดงเส้น** (มีแต่ความกว้าง ไม่มี style)
- `<button>` ใน sidebar / header ได้พื้นเทา + ขอบของ browser, `<p>` / `<h1>` มี margin เกิน

ให้วาง reset นี้ใน `assets/css/app.css` (ใช้ `:where()` จึงมี specificity 0 ไม่ชนะ utility และ CSS เดิมของหน้า) **ลบออกเมื่อเปิด preflight แล้ว**
```css
/* ช่วงเปลี่ยนผ่าน preflight:false — reset เฉพาะกรอบของ kit */
:where(#sidebar-drawer, main > header) *,
:where(#sidebar-drawer, main > header) *::before,
:where(#sidebar-drawer, main > header) *::after {
  box-sizing: border-box; border-width: 0; border-style: solid; border-color: #e5e5e5;
}
:where(#sidebar-drawer, main > header) :where(button) {
  background-color: transparent; background-image: none; padding: 0; margin: 0;
  font: inherit; color: inherit; cursor: pointer;
}
:where(#sidebar-drawer, main > header) :where(a) { color: inherit; text-decoration: inherit; }
:where(#sidebar-drawer, main > header) :where(p, h1, h2, h3) { margin: 0; font-size: inherit; font-weight: inherit; }
```
component ใหม่ใน content ที่ใช้ `border` ระหว่างนี้ให้เติม `border-solid` เอง

**ข. ตัวที่ scroll เปลี่ยนจาก `window` เป็น `<main>`** layout ของ kit ใช้ `h-screen overflow-hidden` + `<main class="overflow-y-auto">` โค้ดเดิมจะ**เลิกทำงานแบบไม่มี error**:
- `window.scrollTo()` / `window.addEventListener('scroll')` / `window.scrollY` → ใช้ `document.querySelector('main')` แทน
- `html, body { overflow-x: hidden }` ไม่กัน scroll แนวนอนแล้ว ของที่ล้น (tooltip / dropdown ที่ซ่อนไว้) ทำให้ `<main>` มี scrollbar แนวนอน ให้หาตัวที่ล้นแล้วแก้ที่ตัวนั้น หรือใส่ `overflow-x-hidden` ที่ wrapper ของมัน
- `position: sticky` ยึดกับ `<main>` (ยังใช้ได้), `position: fixed` ยึดกับหน้าจอเหมือนเดิม

**ค. เลิก `important: true` แล้ว utility แพ้ CSS เดิม** CDN + `important: true` ทำให้ utility ทุกตัวเป็น `!important` พอเลิกใช้ utility จะแพ้ CSS ของหน้าที่ specificity เท่ากันแต่โหลดทีหลัง (เช่น `max-[900px]:grid-cols-1` แพ้ `.kpi-grid { grid-template-columns: … }`) วิธีแก้ตามลำดับ:
1. ลบกฎเดิมใน CSS ที่ utility มาแทนแล้ว (ดีที่สุด)
2. ถ้ายังลบไม่ได้ ใช้ important modifier ของ Tailwind เฉพาะจุด เช่น `max-[900px]:!grid-cols-1`
3. ตรวจหน้าที่เลิก `important` ที่จอ 375px / 1024px / 1440px เพราะส่วนที่แพ้มักเป็น responsive

**ง. ขั้นสุดท้าย: เปิด preflight กลับแล้วเก็บกวาด** (ทำเมื่อทุกหน้าแปลงเป็น utility แล้ว)
1. ลบ `corePlugins: { preflight: false }` ออกจาก `tailwind/tailwind.config.js` แล้ว `npm run build`
2. ลบ reset ช่วงเปลี่ยนผ่าน (ข้อ ก.) ออกจาก `app.css` และลบ `border-solid` ที่เติมไว้
3. ไล่ลบ important modifier `!` ที่เติมไว้ตามข้อ ค. เช่น ค้นด้วย `grep -rnE '[ ":]![a-z]' --include=*.php --include=*.html .` ตัวไหนยังจำเป็นแปลว่ายังมี CSS เดิมที่ต้องลบ
4. ลบ class เดิมที่ไม่ใช้แล้วใน `app.css` ให้เหลือเฉพาะ `app-*`
5. ตรวจทุกหน้าที่ 375px / 1024px / 1440px และ checklist ข้อ 8

| Font Awesome | Material Symbols | Font Awesome | Material Symbols |
|---|---|---|---|
| `fa-house` / `fa-home` | `home` | `fa-user` / `fa-users` | `person` / `group` |
| `fa-magnifying-glass` / `fa-search` | `search` | `fa-filter` | `filter_list` |
| `fa-plus` | `add` | `fa-pen` / `fa-edit` | `edit` |
| `fa-trash` | `delete` | `fa-eye` | `visibility` |
| `fa-download` / `fa-upload` | `download` / `upload` | `fa-print` | `print` |
| `fa-file-excel` | `table_view` | `fa-file-pdf` | `picture_as_pdf` |
| `fa-calendar` | `calendar_month` | `fa-clock` | `schedule` |
| `fa-chart-bar` / `fa-chart-line` / `fa-chart-pie` | `bar_chart` / `show_chart` / `pie_chart` | `fa-arrow-trend-up` / `fa-arrow-trend-down` | `trending_up` / `trending_down` |
| `fa-caret-up` / `fa-caret-down` | `arrow_drop_up` / `arrow_drop_down` | `fa-arrow-up` / `fa-arrow-down` | `arrow_upward` / `arrow_downward` |
| `fa-rotate` / `fa-sync` | `refresh` | `fa-check` / `fa-xmark` | `check` / `close` |
| `fa-circle-info` | `info` | `fa-triangle-exclamation` | `warning` |
| `fa-gear` | `settings` | `fa-right-from-bracket` | `logout` |
| `fa-bars` | `menu` | `fa-ellipsis-vertical` | `more_vert` |
| `fa-cart-shopping` | `shopping_cart` | `fa-store` | `storefront` |
| `fa-truck` | `local_shipping` | `fa-box` | `inventory_2` |
| `fa-money-bill` / `fa-coins` | `payments` | `fa-building` | `corporate_fare` |

---

## 11. ไฟล์ใน Design Kit

| ไฟล์ | ระดับ |
|---|---|
| `DESIGN.md`, `AI-RULES.md`, `CLAUDE.md`, `AGENTS.md`, `.github/`, `.cursor/` | 🔒 |
| `DESIGN.webportal.md` | 🔒 ภาคผนวกเฉพาะ repo webportal (ระบบลูกไม่ต้องอ่าน) |
| `CHANGELOG.md`, `KIT-FEEDBACK*.md` | ประวัติของ kit (โดนเขียนทับเมื่ออัปเดต) |
| `assets/css/tailwind.css`, `assets/css/portal.css`, `assets/js/portal-ui.js` | 🔒 |
| `starter.html`, `examples/dashboard.html` | แก้เนื้อหา / ชื่อ / เมนูได้ |
| `php/layout/*.php` | 🔒 markup, ตั้งค่าผ่านตัวแปร |
| `tools/check-classes.py` | ตรวจว่า class ในหน้ามีใน CSS |
| `assets/css/app.css`, `DESIGN.<ชื่อระบบ>.md` | ของระบบเอง |

---

## 12. เวอร์ชันและการเสนอแก้

- เวอร์ชันอยู่หัวไฟล์นี้ และหัว `portal.css` / `portal-ui.js` ต้องตรงกัน ประวัติอยู่ใน `CHANGELOG.md`
- ต้นฉบับ kit ดูแลโดยทีม Webportal ระบบลูก **ห้ามแก้ไฟล์ 🔒 เอง**
- **ไฟล์ของระบบลูกต้องเก็บแยกจากไฟล์ของ kit** เพราะอัปเดต kit = เขียนทับไฟล์ของ kit (รายชื่อไฟล์ที่ทับ / ห้ามทับ อยู่ใน `README.md` หัวข้อ "อัปเดตเป็นเวอร์ชันใหม่") ไฟล์ feedback เก็บที่ `docs/kit-feedback/KIT-FEEDBACK-<ปปปป-ดด-วว>.md` ห้ามตั้งชื่อ `KIT-FEEDBACK*.md` ไว้ที่ root ของโปรเจกต์
- เสนอแก้ / ขอ component ใหม่: เขียนแบบ `KIT-FEEDBACK.md` (ปัญหา → ข้อเสนอ → หลักฐาน) ส่งทีม Webportal component ที่ระบบลูกทำแล้วใช้ได้ดี (บันทึกใน `DESIGN.<ชื่อระบบ>.md`) ส่งกลับเข้า kit ได้ ทีม Webportal จะรวมในเวอร์ชันถัดไป

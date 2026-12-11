# Feedback ต่อ Webportal Design Kit (รุ่น 2 ธ.ค. 2569)

> จาก: ระบบ **all_report** (dashboard ยอดขาย Online / Offline / Consignment) — ระบบแยก repo, อยู่ server เดียวกับ webportal, เข้าผ่านลิงก์ `href` จาก portal (ไม่ใช่ iframe)
> วันที่: 3 ธ.ค. 2569
> เป้าหมาย: ทำให้ all_report หน้าตาเหมือน webportal มากที่สุด — เอกสารนี้รวบรวมสิ่งที่ขาด/ไม่ชัด/ขัดกัน ที่เจอตอนอ่าน kit เพื่อนำไปแก้ kit แล้วส่งกลับมาใหม่

สรุปสั้น: kit ปัจจุบันสกัดมาจากหน้า **CRUD / ฟอร์ม / คำขอ** ของ portal จึงยังขาด component สำหรับหน้า **dashboard / รายงาน**, มีบางกฎที่อ่านยากตามมาตรฐาน accessibility, และกฎหลายข้อเขียนไว้สำหรับ "หน้าใหม่ใน portal" ซึ่งใช้กับ "ระบบแยก repo ที่มีของเดิมอยู่แล้ว" ได้ยาก

---

## ส่วนที่ 1 — ปัญหาที่เจอ

### 1A. ไม่มี component สำหรับหน้า dashboard / รายงาน

| # | ขาด | ผลกระทบ |
|---|---|---|
| 1 | Stat card + **trend/growth pill** (▲/▼ % YoY / MoM + บรรทัด "เทียบกับ…") | ข้อ 4.4 มีแค่ icon + ตัวเลข + label ทุกระบบรายงานจะทำเองคนละแบบ |
| 2 | **Progress bar** (actual vs target / pacing) | ไม่มี pattern |
| 3 | **Hero card** (ข้อ 2.2 พูดถึง "hero banner" แต่ไม่มี markup) | ไม่ชัดว่าอนุญาตพื้นเข้มหรือไม่ |
| 4 | **Date range picker แบบ preset** (วันนี้ / MTD / YTD / กำหนดเอง) | filter ข้อ 4.6 ออกแบบมาสำหรับตาราง list |
| 5 | **Line chart, combo (bar+line), sparkline** | ข้อ 4.13 มีแค่ bar กับ donut |
| 6 | **Tooltip / popover** (ชี้แล้วแสดงคำอธิบาย) | ไม่มี |
| 7 | **Skeleton loading** และหลักการ motion/animation | มีแค่ spinner |
| 8 | **Sortable list / settings panel** (ลากเรียง, ติ๊กซ่อน section) | ไม่มี |
| 9 | **Zone / section heading** (หัวข้อกลุ่มหลายการ์ด อยู่ระหว่าง page heading กับ card title) | typography scale ข้อ 2.2 ไม่มีระดับนี้ |
| 10 | **กราฟบนมือถือ** | ข้อ 3.2 ครอบแค่ตารางและ stat card |

### 1B. กฎที่ขัดกับ accessibility

| # | ปัญหา | รายละเอียด |
|---|---|---|
| 11 | **ข้อความรองจางเกิน** | `text-primary/50` บนพื้นขาว ≈ `#9e9e9c` contrast **≈ 2.6:1**, `/60` ≈ **3.5:1** — ต่ำกว่า WCAG AA 4.5:1 สำหรับข้อความปกติ ถูกใช้กับ subtitle, label filter, table header, meta |
| 12 | **ตัวอักษรเล็กเกิน** | `text-[10px]` (badge, รหัสพนักงาน), `text-[9px]` (ป้าย DEV), `text-[11px]` (count chip) |
| 13 | **ไม่มี focus ring มาตรฐาน** ของปุ่ม/ลิงก์ | ใช้คีย์บอร์ดแล้วมองไม่เห็นตำแหน่ง (มีแค่ input ที่มี `focus:ring`) |
| 14 | **สถานะสื่อด้วยสีอย่างเดียว** | ไม่มีกฎบังคับไอคอน/ข้อความประกอบ — ผู้ที่ตาบอดสีแยก ▲ เขียว / ▼ แดง ไม่ออก |

### 1C. กฎที่ใช้กับระบบแยก repo / ระบบเดิมได้ยาก

| # | ปัญหา | รายละเอียด |
|---|---|---|
| 15 | "ห้ามเขียน `<style>` ในหน้า" | เขียนไว้สำหรับหน้าใหม่ ระบบเดิมมี CSS custom หลายพันบรรทัด ย้ายรวดเดียวไม่ได้ ไม่มีแนวทางช่วงเปลี่ยนผ่าน |
| 16 | **ไม่มีคู่มือ migrate** | ไม่พูดถึง: เลิก `cdn.tailwindcss.com` (ระบบเดิมตั้ง `important: true` + `preflight: false`), ผลของ preflight ต่อ CSS เดิม, ย้าย Font Awesome → Material Symbols |
| 17 | `starter.html` เป็น HTML ล้วน | ระบบแยก repo ส่วนใหญ่เป็น PHP ต้องแยก head/sidebar/header/footer เองทุกระบบ → ทุกคนแยกไม่เหมือนกัน |
| 18 | **ไม่มีสเปก sidebar สำหรับระบบลูก** ที่เข้าผ่านลิงก์จาก portal | ข้อ 3.0b บอกแค่ "เมนูลิงก์กลับ portal" — ไม่บอกว่าใช้ sidebar แบบสั้นได้ไหม, ปุ่ม "กลับ portal" หน้าตาอย่างไร (ถ้าก๊อปเมนู portal ทั้งหมด เมนูจะเพี้ยนทุกครั้งที่ portal เพิ่ม/ลบเมนู) |
| 19 | **ไม่มีแนวทาง shared session** (server เดียวกัน) | ข้อ 3.0 มี key session (`logged_in`, `employee_id`, `full_name`) แต่ไม่บอกว่าระบบแยก repo อ่านได้หรือไม่ ต้องตรวจอย่างไร ถ้าอ่านไม่ได้ให้ทำอย่างไร |
| 20 | `max-w-7xl` ตายตัว | dashboard หลายกราฟต้องการพื้นที่กว้างกว่า 1280px |
| 21 | บังคับ `dark:` คู่ทุกสี แต่ portal ยังไม่มีปุ่มสลับ | งานเพิ่มเท่าตัวที่ตรวจไม่ได้ (README เองก็บอกว่ายังไม่ได้ทดสอบ dark mode) |

### 1D. เนื้อหาไม่ชัด / ไม่ตรงกัน

| # | ปัญหา |
|---|---|
| 22 | **การย่อตัวเลข** — แกนกราฟใช้ "ลบ. / พัน" แต่ไม่ระบุตัวเลขใน stat card (K/M? ฿? ลบ.?) |
| 23 | **ปี พ.ศ.** — ระบุในข้อ 3.0 (หน้าใน portal) ระบบแยก repo ต้องใช้ด้วยไหม? ใช้กับ label แกนกราฟด้วยไหม? |
| 24 | **ขัดกับ Brand Guide ของ Journal** — kit ใช้เทาเย็น ส่วน brand book ใช้พื้นครีม (`#eeebe1` ขาวผ่อง 9043C) + สีรอง 8 ตระกูล ไม่มีคำอธิบายว่าทำไม และระบบไหนใช้สีแบรนด์ได้บ้าง |
| 25 | **Palette กราฟ 5 สี** — ไม่มีกฎสำหรับข้อมูลที่มี "สีประจำหมวด" อยู่แล้ว (เช่น ช่องทางขาย Online/Offline/Consignment ต้องสีเดิมทุกกราฟ) |
| 26 | `table{min-width:600px}` (จอ < 1024px) โดน**ทุกตาราง** รวมตารางเล็ก 2 คอลัมน์ในการ์ด → scroll แนวนอนโดยไม่จำเป็น |
| 27 | markup sidebar ยังมี `bg-card-dark` (ที่ข้อ 2.1 บอกห้ามใช้) และ `lg:translate-x-none` (ไม่มีใน Tailwind) — คนก๊อปไปจะสับสน |
| 28 | **โลโก้** `corporate_fare` + "CorpPortal / Internal Hub" เป็นของจริงหรือตัวอย่าง? ระบบลูกต้องใช้ชื่อ/โลโก้เดียวกันไหม? ไม่มีไฟล์โลโก้ใน `assets/` |
| 29 | **ไม่มีเลข version / CHANGELOG** — ระบบลูกไม่รู้ว่า kit ที่ถืออยู่เก่าหรือไม่ |
| 30 | **ไม่มีช่องทางเสนอแก้** — README บอก "แก้ที่ต้นฉบับแล้วแจกใหม่" แต่ไม่บอกว่าต้นฉบับอยู่ไหน ใครอนุมัติ |

---

## ส่วนที่ 2 — ข้อเสนอแก้ DESIGN.md

### 2.1 แก้ด่วน (กระทบความอ่านง่ายของทุกระบบ)

1. **ข้อความรอง (ข้อ 2.1 / 2.2):** ข้อความที่ต้องอ่าน (subtitle, label, table header, meta) ใช้ `text-primary/70` ขึ้นไป (≈ 4.6:1) — เก็บ `/50` ไว้กับไอคอน, เส้นคั่น, placeholder เท่านั้น หน้าตาแทบไม่เปลี่ยน
   - ⚠️ ควรแก้ที่ต้นฉบับ portal ด้วย ไม่ใช่ให้ระบบลูกแก้เอง ไม่อย่างนั้นความเข้มข้อความรองจะต่างกันระหว่าง portal กับระบบลูก
2. **ขนาดตัวอักษรต่ำสุด** = `text-xs` (12px) เลิก `text-[10px]` / `[9px]` / `[11px]` กับข้อความ (ยกเว้นตัวเลข notification count)
3. **กฎสถานะ:** ต้องมีไอคอนหรือข้อความประกอบเสมอ (▲/▼, `check_circle`/`cancel`) ห้ามใช้สีอย่างเดียว
4. **Focus ring มาตรฐาน:** `focus-visible:ring-2 focus-visible:ring-primary/30` บนปุ่มและลิงก์ทุกชนิด
5. **`table{min-width:600px}`** → จำกัดเฉพาะ `.responsive-table-wrap table`
6. **ทำความสะอาด markup sidebar:** ลบ `lg:translate-x-none`, เปลี่ยน `bg-card-light dark:bg-card-dark` เป็นค่าที่ใช้จริง

### 2.2 เพิ่ม component สำหรับ dashboard (ข้อ 4.14–4.20)

ทั้งหมดประกอบจาก token เดิม ไม่มีสีใหม่

| ข้อ | Component | ข้อเสนอเบื้องต้น |
|---|---|---|
| 4.14 | Stat card + trend | ตาม 4.4 + pill `inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full text-xs font-semibold` สี emerald/red ตามข้อ 2.3 + ไอคอน `trending_up` / `trending_down` + บรรทัดเทียบ `text-xs text-primary/70` (เช่น "เทียบ ต.ค. 68") |
| 4.15 | Progress bar | ราง `h-2 rounded-full bg-neutral-100 dark:bg-white/10` แถบ `bg-primary dark:bg-white` (ถึงเป้า → `bg-emerald-500`) + ตัวเลข % ข้างแถบเสมอ |
| 4.16 | Hero card | ระบุให้ชัด: อนุญาต `bg-primary text-white` ได้ไม่เกิน 1 ใบต่อหน้า — หรือห้ามเลย |
| 4.17 | Date range | Segmented ข้อ 4.8 ก. (วันนี้ / MTD / YTD / กำหนดเอง) + `input type=date` 2 ช่องเมื่อเลือก "กำหนดเอง" |
| 4.18 | Tooltip | `bg-primary text-white text-xs rounded-lg px-3 py-2 shadow-lg max-w-xs` เปิดได้ทั้ง hover และ focus |
| 4.19 | Skeleton | `animate-pulse rounded-lg bg-neutral-100 dark:bg-white/10` ขนาดเท่าเนื้อหาจริง |
| 4.20 | Zone heading | `text-sm font-semibold text-primary/70 dark:text-white/70` อยู่เหนือกลุ่มการ์ด |

**ข้อ 4.13 กราฟ — เพิ่ม:**
- Line chart: `borderWidth: 2`, `pointRadius: 0` (แสดงจุดตอน hover), เส้นเปรียบเทียบช่วงก่อนเป็นเส้นประใช้ `--s5`
- Combo bar+line: แกนขวาสำหรับเส้น, เส้นอยู่ชั้นบน
- กฎ "หมวดที่มีสีประจำ" — ระบบลูกประกาศสีประจำหมวดได้ (ระบุใน `DESIGN.<ระบบ>.md`) แต่ต้องใช้สีเดียวกันทุกกราฟ และไม่ใช้สีนั้นกับ UI chrome (ปุ่ม/ขอบ/พื้นการ์ด)
- มือถือ: legend ไปล่าง, `maxTicksLimit` ลดลง, ความสูงการ์ดกราฟ `h-64`

### 2.3 เพิ่มหัวข้อใหม่

- **ข้อ 3.0c "ระบบลูกที่เข้าผ่านลิงก์จาก portal"**
  - Sidebar แบบสั้น + markup: Brand → ปุ่ม "กลับ Webportal" (`arrow_back`) → group เมนูของระบบ (เปิด + active) → ผู้ใช้
  - Shared session (server เดียวกัน): key ที่ใช้, เงื่อนไข (cookie path, `session.save_path` ต้องตรงกัน), fallback เมื่ออ่านไม่ได้ (ซ่อน user box / redirect ไป portal login)
  - ไฟล์โลโก้จริงใน `assets/img/`
- **ข้อ 10 "คู่มือ migrate ระบบเดิม"**
  - ลำดับ: Tailwind CDN → `tailwind.css` build, ปิด preflight ชั่วคราว (`corePlugins.preflight: false`) แล้วเปิดทีละหน้า
  - ตาราง map ไอคอน Font Awesome → Material Symbols ที่ใช้บ่อย
  - อนุญาต CSS เปลี่ยนผ่านได้ระหว่าง migrate โดยต้องรวมไว้ไฟล์เดียว

### 2.4 เรื่องเล็ก

- Version + วันที่ที่หัวไฟล์ + `CHANGELOG.md`
- ระบุการย่อตัวเลขให้ชัด: stat card แบบเดียว (เช่น `฿1.2M` หรือ `1.2 ลบ.`), ตารางแสดงตัวเต็ม `tabular-nums` เสมอ
- ระบุ พ.ศ. ใช้กับข้อความวันที่ ส่วน label แกนกราฟย่อได้ (เช่น `ต.ค. 68`)
- ช่องทางเสนอแก้ kit + ผู้อนุมัติ

---

## ส่วนที่ 3 — ทำให้ kit ยืดหยุ่นขึ้น โดย UI ยังเหมือน portal

**แนวคิด:** แบ่งกฎเป็น 3 ระดับ ตอนนี้ทุกข้อในข้อ 0 หนักเท่ากัน ระบบลูกจึงขยับไม่ได้ ทั้งที่หลายข้อไม่กระทบความเหมือนเลย ความรู้สึก "เว็บเดียวกัน" มาจากของไม่กี่อย่าง (กรอบหน้า, ฟอนต์, ไอคอน, สีหลัก, radius, การ์ด/ปุ่ม) — ล็อกตรงนั้นให้แน่น ส่วนอื่นปล่อยได้

| ระดับ | ครอบคลุม | กฎ |
|---|---|---|
| 🔒 **Locked** | sidebar/header markup, Prompt, Material Symbols, `primary` + `neutral-*`, `portal-card rounded-2xl`, ปุ่ม/input `h-10`, radius scale, สีสถานะ, toast / confirm / modal | ก๊อปตามเดิมเท่านั้น |
| 🧩 **Extendable** | component เฉพาะระบบ (KPI card, tooltip, sortable list ฯลฯ) | ประกอบจาก token ระดับ Locked เท่านั้น — ไม่มีสี/radius/shadow ใหม่ — และบันทึกไว้ใน `DESIGN.<ระบบ>.md` ของระบบนั้น |
| 🎛 **Configurable** | ความกว้าง content (`max-w-7xl` / `max-w-screen-2xl`), ปุ่มยุบ sidebar บน desktop, สีประจำหมวดในกราฟ, เปิด/ปิด dark mode จนกว่า portal มีปุ่มสลับ, animation (ต้องเคารพ `prefers-reduced-motion`) | ระบบเลือกเอง + บันทึกเหตุผล |

**ข้อเสนอประกอบ:**

1. **เปลี่ยน "ห้าม `<style>`" เป็น "CSS เพิ่มได้ไฟล์เดียวต่อระบบ"** — เช่น `assets/css/app.css`, class prefix `app-`, ห้าม override class ของ portal ปัญหาจริงที่ข้อ 9 เจอคือ `<style>` กระจาย 18 หน้า ไม่ใช่การมี CSS เพิ่ม
2. **แจก CSS/JS กลางเป็นไฟล์จริง** (`portal.css` + `portal-ui.js` ตามที่ข้อ 9 แนะนำไว้แล้ว) พร้อม version — ระบบลูกอัปเดตด้วยการเปลี่ยนไฟล์ ไม่ต้องก๊อปโค้ดจากเอกสาร
3. **PHP partials สำหรับระบบลูก** — `head.php`, `sidebar-lite.php`, `header.php`, `footer.php` ที่ตั้งค่าผ่านตัวแปร (`$app_name`, `$app_menu`, `$portal_url`, `$page_title`) แทน `starter.html` อย่างเดียว
4. **ช่องทาง upstream** — component ที่ระบบลูกทำแล้วใช้ได้ดี ส่งกลับเข้า kit ได้ จะได้ไม่ต้องออกแบบซ้ำในระบบถัดไป

---

## ภาคผนวก — หลักฐานจาก `kit-test-dash` (ทดลองให้ AI สร้าง dashboard จาก kit, 2 ธ.ค. 2569)

ตรวจ `kit-test-dash/dashboard.html` (562 บรรทัด) แล้วพบว่ายืนยันปัญหาข้างบน:

| สิ่งที่พบ | ยืนยันข้อ |
|---|---|
| Stat card มีแค่ตัวเลข ไม่มี trend/growth ▲▼ เลย — AI ไม่สร้างสิ่งที่ kit ไม่มี dashboard จึงออกมาแบบพื้นฐาน | 1 |
| ไม่มี progress bar, line chart, skeleton — กราฟมีแค่ `bar` กับ `doughnut` | 2, 5, 7 |
| ใช้ `text-primary/50` 10 ครั้ง, `/60` 11 ครั้ง กับข้อความทั่วไป | 11 |
| ใช้ `text-[10px]` และ `text-[11px]` | 12 |
| CSS ข้อ 3.2 ถูกก๊อปทั้งก้อนลง `<style>` ในหน้า — ทุกระบบลูกจะมีสำเนาของตัวเอง แก้ที่ต้นฉบับแล้วไม่ตามไป | 15, ส่วนที่ 3 ข้อ 2 |
| `DESIGN.md` ใน kit-test-dash (70,079 bytes) ไม่ตรงกับ kit ที่ส่งให้ all_report (72,950 bytes) ทั้งที่เป็น "รุ่น 2 ธ.ค." เหมือนกัน — ไม่มีทางรู้ว่าอันไหนใหม่กว่า | 29 |

---

## สิ่งที่ all_report ต้องการคำตอบจากทีม portal (สรุป)

1. แก้ข้อความรอง `/50` → `/70` ที่ต้นฉบับได้ไหม (ข้อ 11)
2. อนุญาต hero card พื้นเข้มไหม (ข้อ 3 / 4.16)
3. ยอมรับโครง 3 ระดับ + ไฟล์ `DESIGN.<ระบบ>.md` สำหรับ component เสริมไหม (ส่วนที่ 3)
4. Dark mode บังคับตอนนี้ หรือรอ portal มีปุ่มสลับก่อน (ข้อ 21)
5. โลโก้/ชื่อที่ระบบลูกควรใช้ (ข้อ 28)
6. Shared session ใช้ได้จริงไหม และ key ที่แน่นอน (ข้อ 19)

---

# รอบที่ 2 — Feedback ต่อ kit v1.1 (3 ธ.ค. 2569, หลังใช้งานจริงใน all_report)

> **สถานะ (9 ธ.ค. 2569):** ✅ แก้ครบทุกข้อ #31–40 ใน **kit v1.2** — รายละเอียดใน `CHANGELOG.md` หัวข้อ "1.2 — 9 ธ.ค. 2569"
> **รอบถัดไป:** "Feedback ต่อ Webportal Design Kit — รอบที่ 3" (#41–59) อยู่ในไฟล์ `KIT-FEEDBACK-2569-12-09.md` แก้ใน v1.3
> รอบแรก (#1–30) แก้ใน v1.1 แล้ว ยกเว้น ⏳ #19 Shared session / Login (รอทีม Webportal กำหนด)

kit v1.1 แก้ครบเกือบทุกข้อจากรอบแรก ด้านล่างคือสิ่งที่เจอตอนนำ `php/layout/` ไปใช้จริงกับระบบเดิม

| # | ปัญหา | หลักฐาน / ผลกระทบ | ข้อเสนอ | สถานะ |
|---|---|---|---|---|
| 31 | 🐛 **เมนูไม่ active เมื่อเปิดด้วย URL โฟลเดอร์** | `sidebar.php:15` — `basename(parse_url('/all_report/', PHP_URL_PATH))` = `"all_report"` (ไม่ว่าง) จึงไม่ fallback เป็น `index.php` ทดสอบด้วย `php -r` แล้ว all_report แก้ชั่วคราวโดยส่ง `$current_menu` เอง | ถ้า path ลงท้าย `/` ให้ถือเป็น `index.php` | ✅ v1.2 `sidebar.php` |
| 32 | 🐛 **`$h ??` ชนกับตัวแปรของหน้า** | `head.php` ใช้ `$h = $h ?? fn(...)` ถ้าหน้าเคยใช้ `$h` เป็นตัวนับ loop (`for ($h = 0; $h < 24; …)` พบใน 2 หน้า) จะได้ fatal error "not callable" และ `footer.php` เรียก `$h($asset_base)` ทำให้พังได้แม้หน้าจะใช้ `$h` หลัง header ไปแล้ว | ใช้ชื่อเฉพาะ เช่น `$kit_h` ภายใน layout หรือ `function_exists` + ฟังก์ชันชื่อเฉพาะ | ✅ v1.2 prefix `$kit_` |
| 33 | **layout รองรับแค่ภาษาไทย** | `head.php` ตั้ง `lang="th"` ตายตัว; "กลับ Webportal", "ออกจากระบบ", "ปิดเมนู", "เปิดเมนู", aria-label "เมนูหลัก" เขียนไว้ในไฟล์ 🔒 ระบบที่สลับ `?lang=en` ได้จึงแสดงไทยปนอังกฤษ | ตัวแปร `$html_lang` + `$kit_text = ['back' => …, 'logout' => …]` | ✅ v1.2 `$html_lang` / `$kit_text` |
| 34 | **ไม่มีช่องใส่ `<link>`/`<meta>` เพิ่มใน `<head>`** | `head.php` มีแค่ `$extra_css` (app.css) ระบบที่ยังต้องใช้ Font Awesome ระหว่าง migrate (ข้อ 10 ขั้น 4) ต้องวาง `<link>` ไว้ใน `<body>` แทน | ตัวแปร `$extra_head` (HTML) | ✅ v1.2 `$extra_head` |
| 35 | **ไม่มี cache-busting** | `head.php` / `footer.php` โหลด `tailwind.css`, `portal.css`, `app.css`, `portal-ui.js` โดยไม่มี `?v=` — พอ build CSS ใหม่หรืออัปเดต kit browser อาจยังใช้ไฟล์เก่า (all_report เคยเจอปัญหานี้กับ JS มาก่อน จึงใช้ `?v=<filemtime>`) | ต่อท้าย `?v=<?= filemtime(...) ?>` — ระหว่างรอ all_report ใช้ `assets/.htaccess` ส่ง `Cache-Control: no-cache` แทน (เจอจริง 3 ธ.ค. 69: `app.css` ตัวเก่าค้างใน browser หลังเพิ่มกฎใหม่) | ✅ v1.2 `?v=<filemtime>` |
| 36 | **ข้อ 10 ขั้น 2 (ปิด preflight) ไม่บอกผลข้างเคียง** | เมื่อ `preflight: false` utility `border` จะไม่แสดงเส้น (preflight เป็นตัวตั้ง `border-style: solid`) และ `<button>` ใน sidebar/header ได้พื้นเทาของ browser — all_report ต้องเขียน reset เฉพาะกรอบ kit ด้วย `:where()` ใน app.css | ใส่ snippet reset นี้ไว้ในข้อ 10 หรือใน `portal.css` (scoped กับ `#sidebar-drawer`, `main > header`) | ✅ v1.2 DESIGN.md 10.1 ก. |
| 37 | **ข้อ 10 ไม่เตือนเรื่องตัว scroll เปลี่ยน** | layout ของ kit ใช้ `h-screen overflow-hidden` + `<main class="overflow-y-auto">` — ตัวที่ scroll กลายเป็น `<main>` ไม่ใช่ `window` โค้ดเดิมที่พึ่ง `html { overflow-x: hidden }` หรือ `window.scroll` จะเลิกทำงานแบบเงียบๆ (all_report: เกิด scrollbar แนวนอนจาก tooltip ที่ซ่อนอยู่) | เพิ่มเป็นข้อควรระวังในข้อ 10 | ✅ v1.2 DESIGN.md 10.1 ข. |
| 38 | **ข้อ 10 ไม่เตือนเรื่อง `important: true`** | ระบบที่เคยใช้ CDN กับ `important: true` แล้วเลิกใช้ ตาม §10 — utility ในหน้าจะแพ้ CSS ของหน้าที่โหลดทีหลัง (เช่น `max-[900px]:grid-cols-1` แพ้ `.kpi-grid{grid-template-columns:…}`) ต้องเติม `!` ทีละจุด | เพิ่มเป็นข้อควรระวัง | ✅ v1.2 DESIGN.md 10.1 ค. |
| 39 | กฎ header ขัดกันเอง | ข้อ 0.1 ให้ "เมนูด้านขวาของ header" เป็น 🎛 และ `header.php` มี `$header_right` แต่ข้อ 3.1b บรรทัด 450 ยังเขียนว่า "ห้ามเพิ่มปุ่มลงใน header" | แก้ข้อ 3.1b ให้ตรงกับ 0.1 | ✅ v1.2 DESIGN.md 3.1b |
| 40 | Date range "กำหนดเอง" | ข้อ 4.17 กำหนด 2 ช่อง (จาก–ถึง) ระบบที่ "กำหนดเอง" = เลือกวันเดียว (เจาะดูวันในอดีต) ไม่ชัดว่าใช้ได้ไหม | ระบุว่าใช้ 1 ช่องได้ถ้าระบบเลือกวันเดียว | ✅ v1.2 DESIGN.md 4.17 |

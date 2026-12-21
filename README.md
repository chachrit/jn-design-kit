# Webportal Design Kit v1.5 (21 ธ.ค. 2569)

ชุดเริ่มต้นสำหรับทำระบบใหม่ หรือปรับระบบเดิม ให้หน้าตาเหมือน Webportal · ดูการเปลี่ยนแปลงใน `CHANGELOG.md`

## วิธีใช้
1. copy ทุกอย่างในโฟลเดอร์นี้ไปไว้ที่ root ของโปรเจกต์ (รวมไฟล์ซ่อน `.github/`, `.cursor/`)
2. เปิด `starter.html` และ `examples/dashboard.html` ใน browser ดูหน้าตาตั้งต้น
3. สั่ง AI ตามปกติ เช่น *"สร้างหน้ารายการคำขอลา"* หรือ *"ปรับหน้า report.php ให้ใช้ design kit"*
   AI จะอ่าน `DESIGN.md` เองผ่านไฟล์ตั้งค่า (Claude Code → `CLAUDE.md`, Copilot → `.github/copilot-instructions.md`, Cursor → `.cursor/rules/`, Codex/อื่นๆ → `AGENTS.md`)
   ถ้าใช้ ChatGPT / Claude บนเว็บ ให้แนบ `DESIGN.md` + `starter.html` ไปกับคำสั่ง
4. ระบบเดิมที่จะย้ายมาใช้ kit: ทำตาม `DESIGN.md` ข้อ 10 ทีละขั้น

## ไฟล์
| ไฟล์ | ใช้ทำอะไร | แก้ได้ไหม |
|---|---|---|
| `DESIGN.md` | กฎดีไซน์กลาง ทุกระบบใช้ | 🔒 (เสนอแก้ตามข้อ 12) |
| `DESIGN.webportal.md` | ภาคผนวกเฉพาะ repo webportal (โครง PHP, sidebar/header ของ portal, ผลตรวจ 56 หน้า) ระบบลูกไม่ต้องอ่าน | 🔒 |
| `AI-RULES.md`, `CLAUDE.md`, `AGENTS.md`, `.github/`, `.cursor/` | ชี้ AI แต่ละตัวไปอ่าน DESIGN.md | 🔒 |
| `assets/css/tailwind.css` | Tailwind ที่ build แล้วจาก webportal | 🔒 (build ใหม่ได้ด้วย `tailwind/`) |
| `assets/css/portal.css` | CSS กลาง: layout, การ์ด, ข้อความรอง, focus ring, tooltip, สีกราฟ | 🔒 |
| `assets/fonts/`, `assets/css/fonts.css` | ฟอนต์ Prompt + Material Symbols สำหรับ server ที่ออกเน็ตไม่ได้ (ทางเลือก 🎛 `$self_host_fonts`) พร้อมไฟล์ license | 🔒 |
| `assets/js/thirdparty/` | Chart.js 4.4.1 (`$chart_src = 'local'`) | 🔒 |
| `assets/js/portal-ui.js` | JS กลาง: sidebar, modal, `confirmDialog()`, `showToast()` | 🔒 |
| `assets/css/app.css` | (สร้างเอง) CSS เฉพาะระบบ ไฟล์เดียว prefix `app-` | ✅ |
| `starter.html` | หน้าตั้งต้น HTML (sidebar แบบสั้น + ตัวอย่างหน้า list) | แก้เนื้อหา ชื่อ เมนู |
| `examples/dashboard.html` | ตัวอย่างแดชบอร์ด: hero, stat + trend, progress, date range, tooltip, skeleton, กราฟเส้น/combo | ใช้ดู / copy |
| `CHANGELOG.md`, `KIT-FEEDBACK*.md` | ประวัติการเปลี่ยนแปลง และ feedback ที่ kit รับมาแก้แล้ว | – (โดนทับเมื่ออัปเดต) |
| `php/layout/*.php`, `php/page-example.php` | layout สำหรับระบบ PHP ตั้งค่าผ่านตัวแปร (`$app_name`, `$app_menu`, `$page_title` …) | 🔒 markup |
| `webportal/template.php` | ต้นแบบหน้า **ใน repo webportal** เท่านั้น | – |
| `tailwind/` | build CSS เองเมื่อใช้ class ที่ไม่มีใน `tailwind.css` | แก้เฉพาะ `content` |
| `tools/check-classes.py` | `python tools/check-classes.py sales.php` ตรวจว่า class ในหน้ามีใน CSS | – |

## อัปเดตเป็นเวอร์ชันใหม่
หน้าของระบบไม่ต้องแก้ (ถ้าไม่ได้ copy CSS/JS กลางไปวางในหน้า) ทำตามนี้:

**เขียนทับได้เลย (ไฟล์ของ kit):** `DESIGN.md`, `DESIGN.webportal.md`, `AI-RULES.md`, `AGENTS.md`, `.github/copilot-instructions.md`, `.cursor/rules/webportal-design.mdc`, `README.md`, `CHANGELOG.md`, `KIT-FEEDBACK*.md`, `assets/css/portal.css`, `assets/css/fonts.css`, `assets/fonts/`, `assets/js/portal-ui.js`, `assets/js/thirdparty/`, `php/layout/*.php`, `tools/check-classes.py`, `examples/`, `webportal/`

**รวมเอง (ระบบอาจแก้ไว้):**
- `CLAUDE.md`: ถ้าเพิ่มเนื้อหาของระบบไว้ ให้คงบรรทัด `@AI-RULES.md` / `@DESIGN.md` แล้วเก็บเนื้อหาเดิม
- `tailwind/tailwind.config.js`: คง `content` ของระบบไว้ รับเฉพาะส่วนอื่น
- `assets/css/tailwind.css`: ถ้าระบบ build เอง ห้ามทับ ให้ `npm run build` ใหม่แทน

**ห้ามเขียนทับ (ของระบบ):** `assets/css/app.css`, `DESIGN.<ชื่อระบบ>.md`, หน้าของระบบที่สร้างจาก `starter.html` / `php/page-example.php`, โฟลเดอร์ `docs/`

**ไฟล์ feedback ของระบบลูก** เก็บที่ `docs/kit-feedback/KIT-FEEDBACK-<ปปปป-ดด-วว>.md` ห้ามวางที่ root ของโปรเจกต์ เพราะ `KIT-FEEDBACK*.md` ที่ root เป็นของ kit และจะโดนทับตอนอัปเดต

## Build CSS เอง (ถ้าจำเป็น)
```
cd tailwind
npm install
npm run build      # เขียนทับ ../assets/css/tailwind.css
```
`content` อ่าน `DESIGN.md` และ `DESIGN.webportal.md` ด้วยเสมอ ทุก class ในเอกสารจึงยังอยู่ครบหลัง build

## ใช้งานบน server ที่ออกเน็ตไม่ได้
ค่าเริ่มต้นของ kit โหลดฟอนต์จาก Google Fonts และ Chart.js จาก jsdelivr ถ้าเครือข่ายที่ใช้งานออกเน็ตไม่ได้ ให้ใช้ไฟล์ในเครื่อง:

1. **ฟอนต์:** PHP ตั้ง `$self_host_fonts = true` ก่อน include `head.php` · HTML ใช้ `<link href="assets/css/fonts.css" rel="stylesheet"/>` แทน `<link>` Google Fonts สองบรรทัด
2. **Chart.js:** PHP ตั้ง `$chart_src = 'local'` · HTML ใช้ `<script src="assets/js/thirdparty/chart.umd.min.js"></script>`
3. **ตั้ง MIME ของ `.woff2` ที่ server** (ไม่ตั้ง บาง server ตอบ 404 หรือส่ง MIME ผิด ฟอนต์ไม่ขึ้น)

**IIS** (`web.config`) ต้อง `remove` ก่อน `mimeMap` เสมอ ถ้า mapping ซ้ำ (IIS รุ่นใหม่มีอยู่แล้ว) จะตอบ 500:
```xml
<system.webServer>
  <staticContent>
    <remove fileExtension=".woff2" />
    <mimeMap fileExtension=".woff2" mimeType="font/woff2" />
  </staticContent>
</system.webServer>
```
**Apache** (`.htaccess` หรือ config): `AddType font/woff2 .woff2`

**ลดขนาดไอคอน (ไม่บังคับ):** ไฟล์ Material Symbols ชุดเต็มคือ ~3.9 MB ครั้งแรกที่เปิด (ยังไม่ cache) ไอคอนอาจว่างชั่วครู่ ลดได้ 2 แบบ (**ยังไม่ได้ทดสอบ** ใน kit นี้):
- **ดาวน์โหลดจาก Google Fonts เฉพาะไอคอนที่ใช้:** เปิด `https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_back,dashboard,menu` (ชื่อไอคอนเรียงตามตัวอักษร) แล้วดาวน์โหลดไฟล์ woff2 ที่ CSS ชี้ไป
- **`pyftsubset` (fonttools):** `pyftsubset material-symbols-outlined.woff2 --text="arrow_back dashboard menu" --layout-features='*' --flavor=woff2 --output-file=material-symbols-outlined.subset.woff2`

ข้อควรระวัง: ไอคอนที่ไม่อยู่ในไฟล์ subset จะแสดงเป็นข้อความ ต้องรวมไอคอนของ layout ด้วย (`corporate_fare`, `arrow_back`, `expand_more`, `menu`, `logout`, `person`, `close`, `left_panel_close`, `left_panel_open`) และไอคอนในข้อ 6 ของ `DESIGN.md` เปลี่ยนชื่อไฟล์ใน `fonts.css` ให้ชี้ไฟล์ subset ของระบบเอง (ไฟล์ `fonts.css` ที่แก้เองแล้ว ห้ามเขียนทับตอนอัปเดต kit)

## ผลทดสอบ v1.3
- ทุก class ใน `DESIGN.md`, `starter.html`, `examples/dashboard.html`, `portal-ui.js` มีใน `tailwind.css` + `portal.css`
- `starter.html` และ `examples/dashboard.html` เปิดบน Chrome ได้ จอ 375px ไม่ล้นจอ
- `php/` ผ่าน `php -l` และรันบน XAMPP ได้ ทดสอบ layout กับ URL โฟลเดอร์ (`/all_report/`), หน้าที่ใช้ `$h` เป็นตัวนับ loop, `$html_lang = 'en'`, `?v=` cache-busting และ sidebar หลาย group
- ยังไม่ได้ทดสอบ: dark mode (portal ยังไม่มีปุ่มสลับ)

# Webportal Design Kit v1.3 (9 ธ.ค. 2569)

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

**เขียนทับได้เลย (ไฟล์ของ kit):** `DESIGN.md`, `DESIGN.webportal.md`, `AI-RULES.md`, `AGENTS.md`, `.github/copilot-instructions.md`, `.cursor/rules/webportal-design.mdc`, `README.md`, `CHANGELOG.md`, `KIT-FEEDBACK*.md`, `assets/css/portal.css`, `assets/js/portal-ui.js`, `php/layout/*.php`, `tools/check-classes.py`, `examples/`, `webportal/`

**รวมเอง (ระบบอาจแก้ไว้):**
- `CLAUDE.md` — ถ้าเพิ่มเนื้อหาของระบบไว้ ให้คงบรรทัด `@AI-RULES.md` / `@DESIGN.md` แล้วเก็บเนื้อหาเดิม
- `tailwind/tailwind.config.js` — คง `content` ของระบบไว้ รับเฉพาะส่วนอื่น
- `assets/css/tailwind.css` — ถ้าระบบ build เอง ห้ามทับ ให้ `npm run build` ใหม่แทน

**ห้ามเขียนทับ (ของระบบ):** `assets/css/app.css`, `DESIGN.<ชื่อระบบ>.md`, หน้าของระบบที่สร้างจาก `starter.html` / `php/page-example.php`, โฟลเดอร์ `docs/`

**ไฟล์ feedback ของระบบลูก** เก็บที่ `docs/kit-feedback/KIT-FEEDBACK-<ปปปป-ดด-วว>.md` ห้ามวางที่ root ของโปรเจกต์ เพราะ `KIT-FEEDBACK*.md` ที่ root เป็นของ kit และจะโดนทับตอนอัปเดต

## Build CSS เอง (ถ้าจำเป็น)
```
cd tailwind
npm install
npm run build      # เขียนทับ ../assets/css/tailwind.css
```
`content` อ่าน `DESIGN.md` และ `DESIGN.webportal.md` ด้วยเสมอ ทุก class ในเอกสารจึงยังอยู่ครบหลัง build

## ตรวจแล้ว (v1.3)
- ทุก class ใน `DESIGN.md`, `starter.html`, `examples/dashboard.html`, `portal-ui.js` มีใน `tailwind.css` + `portal.css`
- `starter.html` และ `examples/dashboard.html` เปิดบน Chrome ได้ จอ 375px ไม่ล้นจอ
- `php/` ผ่าน `php -l` และรันบน XAMPP ได้ ทดสอบ layout กับ URL โฟลเดอร์ (`/all_report/`), หน้าที่ใช้ `$h` เป็นตัวนับ loop, `$html_lang = 'en'`, `?v=` cache-busting และ sidebar หลาย group
- ยังไม่ได้ทดสอบ: dark mode (portal ยังไม่มีปุ่มสลับ)

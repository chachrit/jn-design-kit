# Feedback ต่อ Webportal Design Kit — รอบที่ 5 (IQC Portal) ตอบ v1.4

| | |
|---|---|
| **จากโปรเจกต์** | **IQC Portal** (`inspection`) |
| **วันที่** | 21 ธ.ค. 2569 |
| **kit ที่อ่าน** | v1.4 (21 ธ.ค. 2569, commit c6868df) เทียบกับ `KIT-FEEDBACK-2569-12-21.md` (รอบ 4, ข้อ #60–70) |
| **ยังไม่ได้ทำ** | ยังไม่ได้อัป IQC เป็น v1.4 อ่านจาก source และรัน `check-classes.py` v1.4 กับ `sidebar.php` / `header.php` / `starter.html` เท่านั้น (ไม่พบ Tailwind class ที่ขาด) |

## 1. ขอบคุณ / ยืนยันว่า v1.4 ตรงกับที่ขอ

ข้อ #60–68 ตรวจแล้วตรงกับที่เสนอ ไม่มีข้อไหนต้องแก้กลับ ข้อ #64 (ค่าเริ่มต้นไม่ถาม) และ #67 (ไม่ใช้ `leading-10`) เห็นด้วยกับเหตุผลที่ kit ปรับ

## 2. #69–70 ที่ยังค้าง — เสนอวิธีทำให้เบาลง

CHANGELOG บอกว่ารอรอบหน้าเพราะต้องเพิ่มไฟล์ฟอนต์ + README ไม่เห็นอุปสรรคด้านเทคนิค IQC มีของที่ใช้งานจริงแล้ว ยินดีส่งให้เป็นต้นแบบ (ไม่ต้องเริ่มจากศูนย์):

| ของที่ IQC มีอยู่ | ขนาด / รายละเอียด |
|---|---|
| `assets/fonts/prompt-{thai,latin}-{300,400,500,600,700}-normal.woff2` | รวม 10 ไฟล์ ~155 KB จาก npm `@fontsource/prompt` |
| `assets/fonts/material-symbols-outlined.woff2` | **4,032,676 ไบต์ (~3.9 MB)** จาก npm `material-symbols` |
| `assets/css/fonts.css` | `@font-face` Prompt แบ่ง thai / latin ด้วย `unicode-range` (ตาม Google Fonts) + Material Symbols + class `.material-symbols-outlined` |
| `scripts/copy-fonts.mjs` | คัดลอกจาก `node_modules` เข้า `assets/fonts/` (`npm run fonts`) |
| `web.config` (IIS) | `<remove fileExtension=".woff2"/>` ตามด้วย `<mimeMap fileExtension=".woff2" mimeType="font/woff2"/>` |

**ข้อเสนอ #69 (ละเอียดขึ้น)**
1. kit แจก `assets/css/fonts.css` + `assets/fonts/` Prompt (155 KB พอ ใส่ใน zip ได้) เป็นทางเลือก 🎛 `head.php` เพิ่มตัวแปร `$self_host_fonts = true` เพื่อโหลด `fonts.css` แทนลิงก์ Google Fonts สองบรรทัด ค่าเริ่มต้นปิด ระบบเดิมไม่กระทบ
2. README เพิ่มหัวข้อ "ใช้งานบน server ที่ออกเน็ตไม่ได้" ใส่ snippet MIME ของ IIS (ต้อง `remove` ก่อน `mimeMap` ไม่อย่างนั้นถ้า mapping ซ้ำ IIS ตอบ 500) และ Apache (`AddType font/woff2 .woff2`)
3. ฟอนต์สองตัวนี้ใช้สัญญาอนุญาตเปิด (Prompt = OFL, Material Symbols = Apache 2.0) แจกซ้ำได้ แต่ควรใส่ไฟล์สัญญาอนุญาตไว้ในโฟลเดอร์ `assets/fonts/` ด้วย (ผมยังไม่ได้ตรวจข้อความสัญญาอนุญาตของสองแพ็กเกจ ให้ทีมตรวจยืนยันก่อนแจก)

**ข้อเสนอ #70**
- Material Symbols ทั้งชุด 3.9 MB ใหญ่เกินจำเป็น ทางเลือกให้ kit:
  - (ก) แจกไฟล์ subset เฉพาะไอคอนในข้อ 6 ของ DESIGN.md + ที่ layout ใช้ (`corporate_fare`, `arrow_back`, `expand_more`, `menu`, `logout`, `person`, `left_panel_close`, `left_panel_open`, `close`, `info` ฯลฯ) ซึ่งน่าจะเหลือหลักสิบ KB
  - (ข) ถ้าไม่อยากแจก subset ให้เขียนวิธีสร้างเองใน README (ดาวน์โหลดจาก Google Fonts ด้วย `&icon_names=…` หรือ `pyftsubset` เก็บ ligature)
- ระบบที่ใช้ไอคอนนอกรายการต้องเพิ่มเองได้ จึงควรมีสคริปต์ตัวอย่าง `npm run fonts:subset` ที่อ่านรายชื่อไอคอนจากไฟล์ของระบบ
- ถ้าเลือก (ก) ต้องเปลี่ยน `font-display: block` เป็นค่าที่ไอคอนไม่ว่างนาน หรืออย่างน้อยไฟล์เล็กพอที่ block ไม่เป็นปัญหา

## 3. ข้อใหม่ที่เจอระหว่างอ่าน v1.4

| # | ตรงไหน | ปัญหา | ข้อเสนอ |
|---|---|---|---|
| 71 | `head.php` กับ `$use_chart` | โหลด Chart.js จาก `cdn.jsdelivr.net` ปัญหาเดียวกับ #69 (server ภายในออกเน็ตไม่ได้) IQC self-host Chart.js 4.4.7 ไว้ที่ `assets/js/thirdparty/` (ชื่อ `thirdparty` เพราะ IIS request filtering ของเราซ่อนพาธที่มี segment `vendor` / `lib`) ขณะที่ DESIGN.md ล็อก 4.4.1 | ให้ `head.php` รับ path ของ Chart.js เอง (เช่น `$chart_src`) และบอกในข้อ 1.2 ว่า self-host ได้ / ล็อกเวอร์ชันแบบ patch ขึ้นไปได้หรือไม่ |
| 72 | `portal.css` ตอนพับ: `.portal-nav-inner` padding บน | ตอนกางใช้ `p-6` (24px) ตอนพับ `1rem .5rem` (16px) โลโก้เลื่อนขึ้น 8px เมื่อกดพับ | ใช้ `1.5rem .5rem` ให้โลโก้อยู่ที่เดิม |
| 73 | `portal.css` ตอนพับ: `.portal-nav-logo` | กล่องโลโก้เป็น 36px แต่ไอคอนข้างในยัง 24px ดูใหญ่เมื่อเทียบกับไอคอนเมนู 20px | `.portal-nav-logo .material-symbols-outlined { font-size: 20px }` |
| 74 | `$confirm_leave` | ข้อความ title / ปุ่มเริ่มต้น ("ออกจากหน้านี้?") ต่างจากที่ IQC ใช้ ("กลับไปหน้า Portal?" / "กลับ Portal") ใส่ `$kit_text` ทับได้อยู่แล้วแต่ README / DESIGN.md ไม่ได้บอกว่าทับได้ | ใส่ตัวอย่างทับ `leave_title` / `leave_ok` ในข้อ 3.0c |
| 75 | ไฟล์ `KIT-FEEDBACK-2569-12-21.md` ใน kit | ไม่มีคอลัมน์ "สถานะ" ต่างจากรอบ 2 และ 3 ทำให้ต้องอ่าน CHANGELOG เทียบเอง | ใส่สถานะต่อข้อ (✅ v1.4 / ⏳ รอบหน้า / ✖ ไม่รับ) |

**สถานะ (อัปเดต 21 ธ.ค. 2569)**

| ข้อ | สถานะ | หมายเหตุ |
|---|---|---|
| #69 | ✅ v1.5 | `assets/fonts/` + `fonts.css` + `$self_host_fonts` (ค่าเริ่มต้นปิด) + README MIME IIS / Apache |
| #70 | ⏳ บางส่วน | README บอกวิธี subset เอง 2 แบบ (ยังไม่ได้ทดสอบ) ยังไม่แจกไฟล์ subset |
| #71 | ✅ v1.5 | แจก Chart.js 4.4.1 ที่ `assets/js/thirdparty/` + `$chart_src` ยังล็อก 4.4.1 (ไม่รับ 4.4.7 ในรอบนี้) |
| #72 | ✅ v1.5 | |
| #73 | ✅ v1.5 | |
| #74 | ✅ v1.5 | |
| #75 | ✅ v1.5 | |

## 4. คำถามที่ยังค้างจากรอบ 4

- ข้อ #60–61 ถ้า kit ใช้ใน **webportal เอง** ด้วย จะเป็นแบบแถบไอคอนเรียงทั้งหมดหรือ flyout (DESIGN.md เขียนว่า "ยังไม่กำหนด") IQC ไม่ต้องการคำตอบเพื่อใช้งาน แค่อยากรู้ว่าแบบที่ IQC ใช้จะเปลี่ยนเมื่อไร
- ลำดับรอบหน้า: ถ้าทำ #69–71 ก่อน IQC จะรอแล้ว migrate เป็น v1.5 ครั้งเดียว ถ้าไม่ทำเร็ว IQC จะ migrate เป็น v1.4 ก่อน แล้วเก็บ `fonts.css` / Chart.js ไว้ใน `app.css` ของระบบเองต่อไป

## 5. สิ่งที่ IQC จะทำฝั่งตัวเอง

- ฟอนต์ self-host, Chart.js self-host และ `web.config` ของ IQC บันทึกไว้ใน `DESIGN.iqc.md` อยู่แล้ว (ส่วน Setup) ถ้า kit รับไป จะลบของเราและใช้ของ kit

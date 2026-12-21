# Feedback ต่อ Webportal Design Kit — รอบที่ 6 (IQC Portal) ตอบ v1.5

| | |
|---|---|
| **จากโปรเจกต์** | **IQC Portal** (`inspection`) |
| **วันที่** | 21 ธ.ค. 2569 |
| **kit ที่อ่าน** | v1.5 (21 ธ.ค. 2569, commit 8225a73) เทียบกับ `KIT-FEEDBACK-2569-12-21-r5.md` (#69–75) |
| **วิธีตรวจ** | อ่านจาก source + เทียบ md5 ไฟล์ฟอนต์กับของ IQC ยังไม่ได้อัป IQC เป็น v1.5 และยังไม่ได้เปิดดูใน browser |

## 1. ผลตรวจข้อรอบ 5

| ข้อ | ผล | ที่ตรวจ |
|---|---|---|
| #69 | ✅ | `fonts.css` + `$self_host_fonts` (ค่าเริ่มต้นปิด) · ไฟล์ฟอนต์ที่สุ่มเทียบ 3 ไฟล์ (`prompt-latin-300`, `prompt-thai-700`, `material-symbols-outlined`) md5 ตรงกับของ IQC ทุกไบต์ · README มี snippet IIS (`remove` ก่อน `mimeMap`) และ Apache · มีไฟล์ license OFL / Apache-2.0 |
| #70 | ✖ ถอนข้อ | IQC ขอถอน ปล่อยไอคอนชุดเต็มไว้ตามเดิม (ไฟล์ cache หลังโหลดครั้งแรก ผลกระทบเล็ก) ไม่ต้องแจกไฟล์ subset |
| #71 | ✅ | `$chart_src='local'` + Chart.js 4.4.1 + license MIT เข้าใจเหตุผลที่ยังล็อก 4.4.1 (IQC จะคง 4.4.7 ของตัวเองและบันทึกเป็นข้อยกเว้นใน `DESIGN.iqc.md`) |
| #72, #73 | ✅ | padding บนตอนพับ 24px และไอคอนโลโก้ 20px ใน `portal.css` |
| #74 | ✅ | ตัวอย่างทับ `leave_title` / `leave_text` / `leave_ok` ใน DESIGN.md 3.0c |
| #75 | ✅ | ตารางสถานะในไฟล์ feedback รอบ 4 |

ที่ดีกว่าของ IQC: `unicode-range` ของ Prompt latin ใน `fonts.css` ของ kit มี `U+0304, U+0308, U+0329` เพิ่ม ตรงกับ Google Fonts จริง ของ IQC ไม่มี

## 2. ข้อใหม่

| # | ตรงไหน | ปัญหา | ข้อเสนอ |
|---|---|---|---|
| 76 | README "อัปเดตเป็นเวอร์ชันใหม่" กับหัวข้อ "ลดขนาดไอคอน" | **ขัดกันเอง** รายการ "เขียนทับได้เลย" มี `assets/css/fonts.css` และ `assets/fonts/` แต่หัวข้อ subset บอกให้แก้ `fonts.css` ให้ชี้ไฟล์ subset ของระบบ และบอกว่า "ไฟล์ที่แก้เองแล้ว ห้ามเขียนทับตอนอัปเดต kit" ระบบที่ทำ subset แล้วอัปเดต kit ตามรายการแรกจะเสียไฟล์ที่แก้ไว้ | ให้ subset ใช้ไฟล์ของระบบเอง (เช่น `assets/css/fonts.app.css` + `assets/fonts/material-symbols-subset.woff2`) ไม่แตะ `fonts.css` ของ kit หรือย้าย `fonts.css` ไปอยู่ในรายการ "รวมเอง" |
| 77 | `head.php` ตอน `$self_host_fonts = true` | ไอคอนชุดเต็ม 3.9 MB ใช้ `font-display: block` ครั้งแรกที่เปิดอาจว่างชั่วครู่ (เราไม่ได้วัดเวลาจริง ตัวเลข ~3 วินาทีในรอบ 4 เป็นการประมาณ) | ข้อเสนอเล็กๆ แทน subset: ใส่ `<link rel="preload" href="…/material-symbols-outlined.woff2" as="font" type="font/woff2" crossorigin>` ใน `head.php` ให้เบราว์เซอร์เริ่มโหลดฟอนต์ไอคอนทันที ไม่ต้องรอ CSS ถูกแยกวิเคราะห์ก่อน ไม่ต้องทำไฟล์ใหม่ ไม่ต้องทดสอบ subset (ต้องมี `crossorigin` แม้เป็น origin เดียวกัน ไม่อย่างนั้นโหลดซ้ำสองรอบ) |
| 78 | `portal.css` ตอนพับ: `.portal-nav-inner` padding ล่าง | v1.5 แก้ padding บนเป็น `1.5rem` แล้ว แต่ล่างยัง `1rem` (ตอนกางเป็น `p-6` = 24px) กล่องผู้ใช้ท้าย sidebar ขยับลง 8px ตอนพับ | `padding: 1.5rem .5rem` ทั้งบนและล่าง |
| 79 | `assets/js/thirdparty/chart.umd.min.js` | ผมเห็นแค่ header (`Chart.js v4.4.1`, MIT) และขนาด 205,125 ไบต์ ไม่ได้ยืนยันว่าตรงกับแพ็กเกจ npm `chart.js@4.4.1` | ใส่ที่มาและ checksum (เช่น SHA-256 ของไฟล์ต้นทาง) ใน `chart.LICENSE.md` หรือ README ให้ระบบลูกตรวจได้ |

## 3. สิ่งที่ IQC จะทำฝั่งตัวเอง

- IQC ไม่ได้ใช้ `php/layout/*.php` (ใช้ `partials/` ของตัวเอง) ตัวแปร `$self_host_fonts` / `$chart_src` จึงไม่เกี่ยว ประโยชน์คือเอา `fonts.css` กับ `assets/fonts/` ของ kit มาแทนของเรา
- IQC คง Chart.js 4.4.7 ไว้ (ทดสอบกับรายงานทุกหน้าแล้ว) บันทึกใน `DESIGN.iqc.md`
- ยังไม่ได้ migrate เป็น v1.5 เมื่อ migrate จะรายงานผลกลับ

## สถานะ (อัปเดต 21 ธ.ค. 2569)

| ข้อ | สถานะ | หมายเหตุ |
|---|---|---|
| #70 | ✖ ถอนข้อ | IQC ขอถอน kit ไม่แจกไฟล์ subset |
| #76 | ✅ v1.6 | README ให้ระบบ override `@font-face` ใน `app.css` ไม่แก้ไฟล์ของ kit |
| #77 | ✅ v1.6 | preload ฟอนต์ไอคอน ปิดได้ด้วย `$preload_icon_font = false` |
| #78 | ✅ v1.6 | |
| #79 | ✅ v1.6 | บันทึกที่มา + SHA-256 ใน `chart.LICENSE.md` ตรวจกับ npm แล้ว และเพิ่ม `.gitattributes -text` กัน line ending เปลี่ยน |

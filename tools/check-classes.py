"""
ตรวจว่า class ทุกตัวในหน้าเว็บมีอยู่ใน tailwind.css + portal.css (+ app.css ถ้ามี)
ใช้:  python tools/check-classes.py หน้า1.php หน้า2.html ...
      (PHP ที่มีตัวแปรใน class ให้ตรวจจากผลลัพธ์จริง: curl http://.../page.php > out.html แล้วตรวจ out.html)
ผลที่แสดงว่า "ไม่พบ" อาจเป็นชื่อที่ใช้กับ JS (เช่น range-btn) ไม่ใช่ปัญหา ให้ดูเฉพาะที่เป็น class ของ Tailwind
ถ้าเป็น class ของ Tailwind จริง → เปลี่ยนเป็น class ที่มีใน DESIGN.md หรือ build ใหม่ (tailwind/ → npm run build)
"""
import os
import re
import sys

try:
    sys.stdout.reconfigure(encoding='utf-8')
except Exception:
    pass

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
CSS_FILES = ['assets/css/tailwind.css', 'assets/css/portal.css', 'assets/css/app.css']
css = ''.join(open(os.path.join(ROOT, f), encoding='utf-8').read()
              for f in CSS_FILES if os.path.exists(os.path.join(ROOT, f)))
B = chr(92)
SPECIAL = ':/[]#.()%,!&>+~=*\'"'


def esc(c):
    # Tailwind escape comma ใน arbitrary value เป็น \2c (แล้วตามด้วยช่องว่าง) ไม่ใช่ \,
    return ''.join(B + '2c ' if ch == ',' else B + ch if ch in SPECIAL else ch for ch in c)


IGNORE = {'material-symbols-outlined', 'open', 'light', 'dark', 'sidebar-open', 'submenu-icon', 'group'}
if len(sys.argv) < 2:
    print(__doc__)
    sys.exit(1)

bad = 0
for path in sys.argv[1:]:
    src = open(path, encoding='utf-8').read()
    src = re.sub(r'<\?(php|=).*?\?>', ' ', src, flags=re.S)   # ตัด PHP ออก
    found = set()
    for m in re.findall(r'class\s*=\s*"([^"]+)"', src):
        found.update(m.split())
    for m in re.findall(r"'([^'\n]{3,300})'", src):
        if re.fullmatch(r"[\w:/\-\[\]#.()%, !]+", m) and '-' in m:
            found.update(m.split())
    missing = sorted(c for c in found
                     if c not in IGNORE and '${' not in c and not c.startswith(('#', '--', '.'))
                     and re.search(r'\.' + re.escape(esc(c)) + r'(?![\w-])', css) is None)
    print(f'{path}: {len(found)} class, ไม่พบ {len(missing)}' + (': ' + ' '.join(missing) if missing else ''))
    bad += len(missing)
sys.exit(1 if bad else 0)

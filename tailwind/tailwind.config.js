// สำเนาจาก webportal/tools/tailwind/tailwind.config.js — ห้ามแก้ theme (สี ฟอนต์ radius)
// แก้ได้เฉพาะ content ให้ครอบไฟล์ของระบบคุณ แล้วรัน: npm install && npm run build
/** @type {import('tailwindcss').Config} */
module.exports = {
  // relative: true = path ใน files คิดจากตำแหน่งไฟล์ config นี้เสมอ (ไม่ใช่ cwd) build จาก root หรือจาก tailwind/ ได้ผลเหมือนกัน
  content: {
    relative: true,
    files: [
      '../DESIGN.md',                 // ให้ทุก class ใน DESIGN.md ถูกสร้างเสมอ
      '../DESIGN.webportal.md',       // และใน DESIGN.webportal.md
      '../**/*.{html,php,js,vue,jsx,tsx}',  // แก้ให้ตรงกับไฟล์ของระบบคุณ
      '!../**/node_modules/**',
      '!../assets/js/thirdparty/**',  // Chart.js ที่แจกมากับ kit ไม่ต้องสแกน
    ],
  },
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
        'sans': ['Prompt', 'sans-serif'], // ฟอนต์หลักทั้งระบบ (ไทย/อังกฤษ)
      },
      borderRadius: { 'DEFAULT': '0.25rem', 'lg': '0.5rem', 'xl': '0.75rem', 'full': '9999px' },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/container-queries'),
  ],
};

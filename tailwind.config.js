/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./node_modules/preline/dist/*.js", // 🩵 ini penting untuk Preline
  ],
  theme: {
    extend: {},
  },
  plugins: [
    require('preline/plugin'), // 🩷 aktifkan plugin Preline
  ],
}

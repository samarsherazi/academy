/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./public/**/*.js"
  ],
  darkMode: 'class',
  theme: {
    extend: {
      animation: {
        'blink': 'blink 1s infinite',
      },
      keyframes: {
        blink: {
          '0%, 100%': { opacity: 1 },
          '50%': { opacity: 0 },
        },
      },
      colors: {
        'maldev-red': '#fb3232',
         gradient5: '#151d2e',
         custom1: '#111827',
         custom2: '#131a2a',
         custom3: '#151d2d',
         custom4: '#171f31',
         custom5: '#192234',
      },
      backgroundColor:{
        'custom-blue': '#1e293b',
        'code-editor': '#111b27',
        'custom-gray': '#151d2e',
      },
      fontFamily: {
        'code': ['Consolas', 'Courier', '"Apple SD 산돌고딕 Neo"', '-apple-system', '"Lucida Grande"', '"Apple SD Gothic Neo"', '"맑은 고딕"', '"Malgun Gothic"', '"Segoe UI"', '돋움', 'dotum', 'sans-serif']
      }
    },
  },
  plugins: [],
}

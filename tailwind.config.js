/* filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\tailwind.config.js */
/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      fontFamily: {
        'poppins': ['Poppins', 'system-ui', 'sans-serif'],
        'sans': ['Poppins', 'system-ui', 'sans-serif'], // Set as default sans
      },
      fontWeight: {
        'extraBlack' : '900'
      }
    },
  },
  plugins: [],
}

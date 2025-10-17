/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./**/*.php",
    "./template-parts/**/*.php",
    "./src/**/*.{js,css}"
  ],
  theme: {
    extend: {
      fontFamily: {
        'sans': ['IBM Plex Sans', 'sans-serif'],
        'cabin': ['Cabin', 'sans-serif'],
      },
      colors: {
        'vt-dark': '#0f172a',
        'vt-blue': '#0066ff',
        'vt-card': '#1a1a2e',
        'vt-accent': '#60a5fa',
      }
    },
  },
  plugins: [],
}

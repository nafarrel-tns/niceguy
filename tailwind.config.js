/** Rebuild: npx tailwindcss@3.4.17 -i resources/css/app.css -o public/css/app.css --minify */
module.exports = {
  content: ['./resources/views/**/*.blade.php', './public/js/*.js', './app/**/*.php'],
  theme: {
    extend: {
      colors: {
        forest: '#0F3D3E', deep: '#0A2A2C', lagoon: '#1E7A73', sage: '#B7D4C9', mist: '#E3EEE8',
        paper: '#F7F1E6', cream: '#FFFBF4', sand: '#EFE4CE', copper: '#D2683F', clay: '#E9956E', butter: '#F4CF8F',
        ink: '#12292B', muted: '#5F7573', line: '#E4DCCB',
        verified: '#2E8B67', pending: '#C98E22', rejected: '#C4514B', info: '#4F7F95',
      },
      fontFamily: {
        display: ['"Instrument Serif"', 'Georgia', 'serif'],
        sans: ['"Manrope Variable"', 'Manrope', 'system-ui', 'sans-serif'],
        num: ['"Inter Variable"', 'Inter', 'system-ui', 'sans-serif'],
      },
      boxShadow: { soft: '0 24px 48px -28px rgba(15,61,62,.35)', lift: '0 30px 60px -26px rgba(15,61,62,.45)' },
    },
  },
};

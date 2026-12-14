/** Tailwind scans PHP templates so only used utility styles enter the build. */
module.exports = {
  content: ['./resources/views/**/*.php'],
  theme: {
    extend: {
      colors: {
        brand: {
          50: '#eff6ff',
          100: '#dbeafe',
          500: '#3b82f6',
          600: '#2563eb',
          700: '#1d4ed8'
        },
        ink: '#0f172a',
        canvas: '#f8fafc'
      },
      boxShadow: {
        soft: '0 12px 32px rgba(15, 23, 42, 0.06)'
      }
    }
  },
  plugins: []
};

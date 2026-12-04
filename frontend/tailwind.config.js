/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{ts,tsx}'],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: '#0052CC',
          50: '#E3F2FD',
          100: '#BBDEFB',
          500: '#0052CC',
          600: '#0047B0',
          700: '#003C94',
        },
        secondary: {
          DEFAULT: '#FF9800',
          50: '#FFF3E0',
          100: '#FFE0B2',
          500: '#FF9800',
          600: '#F57C00',
          700: '#EF6C00',
        },
        tertiary: {
          DEFAULT: '#4CAF50',
          50: '#E8F5E9',
          100: '#C8E6C9',
          500: '#4CAF50',
          600: '#43A047',
          700: '#388E3C',
        },
        surface: {
          DEFAULT: '#f9f9ff',
          low: '#f0f3ff',
          container: '#e7eeff',
          high: '#dee8ff',
        },
        ink: {
          DEFAULT: '#111c2d',
          muted: '#434655',
        },
      },
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
      },
      boxShadow: {
        subtle: '0 1px 2px rgba(17, 28, 45, 0.05)',
        card: '0 8px 30px rgba(0, 82, 204, 0.07)',
        elevated: '0 18px 40px rgba(17, 28, 45, 0.10)',
      },
    },
  },
  plugins: [],
};

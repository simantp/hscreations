/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./app/Livewire/**/*.php",
  ],
  safelist: [
    'bg-[#76ba3b]',
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          50: '#fff1f2',
          100: '#ffe4e6',
          200: '#fecdd3',
          300: '#fda4af',
          400: '#fb7185',
          500: '#e11d48',
          600: '#c8102e', // Primary "HS" Commercial Red
          700: '#a60c23',
          800: '#8b0d20',
          900: '#74101e',
          950: '#43030b',
          DEFAULT: '#c8102e',
          accent: '#f37021', // Secondary "Creations" Vibrant Orange
          'accent-hover': '#dc5809',
        },
        orange: {
          50: '#fff7ed',
          100: '#ffedd5',
          200: '#fed7aa',
          300: '#fdba74',
          400: '#fb923c',
          500: '#f37021', // Primary "Creations" Orange
          600: '#dc5809',
          700: '#b43f05',
          800: '#903308',
          900: '#762b08',
          DEFAULT: '#f37021',
        },
        hs: {
          red: '#c8102e',
          orange: '#f37021',
          yellow: '#ffd100',
          cyan: '#00a3e0',
          navy: '#1d428a',
          lime: '#84bd00',
          charcoal: '#111827',
        }
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
      }
    },
  },
  plugins: [],
}

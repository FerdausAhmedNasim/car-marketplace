import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
// tailwind.config.js
export default {
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#fef2f2',
          600: '#dc2626',  // Toyota red
          700: '#b91c1c',
          900: '#7f1d1d',
        },
        dark: '#111827',
      },
      fontFamily: {
        sans: ['Hind Siliguri', 'Inter', 'sans-serif'], // Bangla font
      },
    },
  },
}

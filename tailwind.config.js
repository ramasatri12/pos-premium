/** @type {import('tailwindcss').Config} */
const defaultTheme = require('tailwindcss/defaultTheme')

export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
            primary: {
                50: '#f0fdfa', 
                100: '#ccfbf1',
                500: '#14b8a6', 
                600: '#0d9488',
                700: '#0f766e', 
            },
            gray: defaultTheme.colors.slate, 
        },
        boxShadow: {
            'soft': '0 4px 20px -2px rgba(0, 0, 0, 0.05)',
        },
        fontFamily: {
          sans: ['Inter', 'ui-sans-serif', 'system-ui'],
        },

    },
  },
  plugins: [],
}
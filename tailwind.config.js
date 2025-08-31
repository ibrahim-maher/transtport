/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./app/Modules/**/*.blade.php",
  ],
  theme: {
    extend: {
      colors: {
        // Extract these from your Figma design system
        primary: {
          50: '#eff6ff',
          500: '#3b82f6',
          600: '#2563eb',
          700: '#1d4ed8',
        },
        secondary: {
          500: '#f59e0b',
          600: '#d97706',
        },
        // Add more colors from Figma
      },
      fontFamily: {
        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
        // Add fonts from Figma
      },
      spacing: {
        // Custom spacing from Figma
      },
      borderRadius: {
        // Custom border radius from Figma
      }
    },
  },
  plugins: [],
}
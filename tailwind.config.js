/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './templates/**/*.php',
    './src/styles/**/*.scss',
  ],
  theme: {
    screens: {
      'xs': '480px',
      'sm': '640px',
      'md': '768px',
      'lg': '1024px',
      'xl': '1280px',
      '2xl': '1536px',
    },
    extend: {
      colors: {
        primary: 'var(--primary-color)',  // Use the CSS variables
        secondary: 'var(--secondary-color)',
        dark: 'var(--dark-color)',
        light: 'var(--light-color)',
      },
    },
  },
  plugins: [],
}


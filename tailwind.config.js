/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './templates/**/*.html',
    './parts/**/*.html',
    './inc/**/*.php',
    './*.php',
  ],
  theme: {
    extend: {
      colors: {
        navy: '#4B196F',
        navydeep: '#33104D',
        action: '#611972',
        actiondark: '#4B196F',
        charcoal: '#3A3B3D',
        mist: '#F4EEF8',
        ink: '#1d1a20',
      },
      fontFamily: {
        display: ['Archivo', 'sans-serif'],
        body: ['"Source Sans 3"', 'sans-serif'],
      },
    },
  },
  plugins: [],
};

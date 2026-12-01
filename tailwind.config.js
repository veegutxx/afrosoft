/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: 'class',
  content: [
    './*.php',
    './about/**/*.php',
    './our-work/**/*.php',
    './our-team/**/*.php',
    './careers/**/*.php',
    './quality-policy/**/*.php',
    './contact/**/*.php',
    './404/**/*.php',
    './admin/**/*.php',
    './includes/**/*.php',
    './assets/js/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        afro: {
          blue: '#181b4c',
          'blue-dark': '#0c0e2b',
          'blue-deep': '#080a20',
          'blue-surface': '#12153d',
          'blue-muted': '#262b6e',
          'blue-light': '#eef0fa',
          red: '#9c1c1f',
          'red-dark': '#7e1518',
          'red-bright': '#c4272b',
          'red-light': '#fdf2f2',
          gray: '#939598',
          'gray-light': '#f5f6f8',
          'gray-border': '#e2e5ec',
        },
      },
      fontFamily: {
        display: ['"Plus Jakarta Sans"', '"Inter"', 'system-ui', 'sans-serif'],
        sans: ['"Inter"', 'system-ui', '-apple-system', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
      },
      boxShadow: {
        hairline: '0 1px 2px rgba(24, 27, 76, 0.04)',
        subtle: '0 4px 12px rgba(24, 27, 76, 0.06)',
        modal: '0 12px 28px rgba(8, 10, 32, 0.16)',
      },
    },
  },
  plugins: [],
};

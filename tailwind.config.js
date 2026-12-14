/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: 'class',
  content: [
    './app/Views/pelanggan/**/*.php',
    './app/Views/layout/pelanggan/**/*.php',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Instrument Sans"', 'system-ui', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
      },
      colors: {
        /* Warm Editorial dark ramp mapped to existing forest tokens to keep class edits minimal */
        forest: {
          950: '#12110f',
          900: '#161513',
          800: '#1c1a18',
          700: '#262421',
        },
        warm: {
          50: '#fdfbf7',
          100: '#f7f4ee',
          200: '#efe9df',
          300: '#dcd3c5',
          500: '#7b7266',
          600: '#5e554a',
          800: '#262421',
          900: '#1c1a18',
          950: '#161513',
        },
        /* Ember/Amber accent mapped to limebrand tokens and explicit ember scale */
        limebrand: {
          400: '#fbbf24',
          500: '#f59e0b',
          600: '#b45309',
        },
        ember: {
          400: '#fbbf24',
          500: '#f59e0b',
          600: '#d97706',
          700: '#b45309',
        },
      },
    },
  },
  plugins: [],
};


module.exports = {
  content: [
    './app/views/**/*.php',
    './app/core/helpers.php',
    './public/assets/js/**/*.js',
  ],
  safelist: [
    {
      pattern: /animate-(slide-in|scale-in)/,
    },
  ],
  theme: {
    extend: {
      colors: {
        gray: {
          50: '#F8F8F4',
          100: '#EFEEE7',
          200: '#DFDED3',
          300: '#C9C8BA',
          400: '#A6A596',
          500: '#77796C',
          600: '#5D6054',
          700: '#44493F',
          800: '#2E3530',
          900: '#1D2326',
        },
        primary: {
          DEFAULT: '#1D2326',
          50: '#F3F3EC',
          100: '#E6E6D9',
          200: '#CECFBD',
          300: '#ADB09A',
          400: '#868B76',
          500: '#626957',
          600: '#474F43',
          700: '#1D2326',
          800: '#171C1F',
          900: '#101518',
          950: '#080C0F',
        },
        accent: {
          DEFAULT: '#DDDCC5',
          50: '#F9F8F1',
          100: '#F0EFE2',
          200: '#E7E6D4',
          300: '#DDDCC5',
          400: '#C9C8A7',
          500: '#ADAD83',
          600: '#8D9062',
          700: '#6C7047',
          800: '#4A5135',
          900: '#2D3625',
        },
      },
      fontFamily: {
        sans: ['DM Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      boxShadow: {
        card: '0 1px 2px 0 rgba(24, 27, 32, 0.04)',
      },
      keyframes: {
        'slide-in': {
          '0%': { transform: 'translateY(20px)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' },
        },
        'scale-in': {
          '0%': { transform: 'scale(0.95)', opacity: '0' },
          '100%': { transform: 'scale(1)', opacity: '1' },
        },
      },
      animation: {
        'slide-in': 'slide-in 0.35s ease-out forwards',
        'scale-in': 'scale-in 0.2s ease-out forwards',
      },
    },
  },
  plugins: [],
};

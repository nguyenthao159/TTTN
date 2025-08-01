import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/**/**/**/*.blade.php",
        "./resources/**/**/**/**/*.js",
        "./resources/**/**/**/*.vue",
      ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            animation: {
                // adjust speed according to your need
                marquee: 'marquee 20s linear infinite',
              },
              keyframes: {
                marquee: {
                  '0%': { transform: 'translateX(100%)' },
                  '100%': { transform: 'translateX(-200%)' },
                },
               
              }
        },
    },
    plugins: [],
    variants: {
        extend: {
          animation: ['hover', 'focus'],
        }
      },
};

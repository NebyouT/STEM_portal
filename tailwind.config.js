import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                ddu: {
                    blue: '#1B4DA1',
                    'blue-dark': '#153D80',
                    'blue-light': '#2A5FBF',
                    yellow: '#FFD600',
                    'yellow-dark': '#D4B200',
                    sand: '#D8B283',
                    'sand-light': '#E8D5B5',
                    green: '#00A550',
                    'green-dark': '#008A43',
                    bronze: '#C28E38',
                    'bronze-dark': '#A07530',
                    dark: '#221F1F',
                    'dark-light': '#3A3636',
                },
            },
        },
    },

    plugins: [forms],
};

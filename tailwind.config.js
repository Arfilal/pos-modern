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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50: '#eef7ff', 100: '#d9edff', 200: '#bcdcff', 300: '#8ec4ff',
                    400: '#59a2ff', 500: '#337dff', 600: '#1d5cf5', 700: '#1548d8',
                    800: '#173bb0', 900: '#19358a', 950: '#142254',
                },
            },
        },
    },
    plugins: [forms],
};

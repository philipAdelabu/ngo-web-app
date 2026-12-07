import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                brand: {
                    50:  '#eef7f2',
                    100: '#d6ebe0',
                    200: '#acd7c1',
                    300: '#7abf9e',
                    400: '#4ba67a',
                    500: '#2d8c5f',
                    600: '#1e7050',
                    700: '#175a41',
                    800: '#124633',
                    900: '#0d3527',
                },
                accent: { DEFAULT: '#f59e0b', dark: '#d97706' },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [forms],
};
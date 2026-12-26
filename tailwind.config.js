import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    // The site is light only. 'class' stops vendor views (pagination) from
    // following the visitor's dark system theme.
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree Variable', 'Figtree Fallback', ...defaultTheme.fontFamily.sans],
            },
            // One accent colour. Everything else is white or slate.
            colors: {
                primary: {
                    DEFAULT: '#2563eb',
                    dark: '#1d4ed8',
                    soft: '#eff6ff',
                },
                dark: '#0f172a',
            },
        },
    },

    plugins: [forms],
};

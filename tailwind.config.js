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
                // Set per layout in app.css: the website and the admin panel use different fonts.
                sans: ['var(--font-body)', ...defaultTheme.fontFamily.sans],
                heading: ['var(--font-heading)', ...defaultTheme.fontFamily.sans],
            },
            // The values are in resources/css/app.css (:root). Change them there.
            colors: {
                // Text-safe green: links, small text and icons on light backgrounds.
                primary: {
                    DEFAULT: 'rgb(var(--color-emerald-deep) / <alpha-value>)',
                    dark: 'rgb(var(--color-navy) / <alpha-value>)',
                    soft: 'rgb(var(--color-emerald-tint) / <alpha-value>)',
                },
                // Bright green: button fills, decoration, and text on navy only.
                accent: 'rgb(var(--color-emerald) / <alpha-value>)',
                dark: 'rgb(var(--color-navy) / <alpha-value>)',
                soft: 'rgb(var(--color-grey) / <alpha-value>)',
                ink: 'rgb(var(--color-charcoal) / <alpha-value>)',
            },
        },
    },

    plugins: [forms],
};

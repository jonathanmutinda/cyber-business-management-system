import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                'brand-navy': '#102544',
                'brand-orange': '#F07828',
                'brand-gold': '#FFC857',
                'brand-mpesa': '#12805C',

                'light-surface': '#F8FAFC',
                'light-on-surface': '#1E293B',
                'light-surface-container': '#FFFFFF',
                'light-outline': '#E2E8F0',
            },

            fontFamily: {
                sans: ['Instrument Sans', ...defaultTheme.fontFamily.sans],
                display: ['Alatsi', ...defaultTheme.fontFamily.sans],
                body: ['Instrument Sans', ...defaultTheme.fontFamily.sans],
                mono: ['Spline Sans Mono', ...defaultTheme.fontFamily.mono],
            },

            backgroundImage: {
                'brand-sidebar': 'linear-gradient(160deg, #0B5E99 0%, #4A3D70 50%, #9E2630 100%)',
            },
        },
    },

    plugins: [forms],
};

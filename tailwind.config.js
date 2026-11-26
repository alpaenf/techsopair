import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    primary: '#174EA6',
                    action: '#2563EB',
                    'action-hover': '#1D4ED8',
                    accent: '#FACC15',
                    soft: '#F1F5F9',
                    surface: '#FFFFFF',
                    text: '#334155',
                    muted: '#64748B',
                    border: '#E2E8F0',
                },
            },
        },
    },

    plugins: [forms],
};

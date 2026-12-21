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
            colors: {
                background: '#f9f9ff',
                surface: '#f9f9ff',
                'surface-container-lowest': '#ffffff',
                'surface-container-low': '#f0f3ff',
                'surface-container': '#e7eefe',
                'surface-variant': '#dce2f3',
                'on-background': '#151c27',
                'on-surface': '#151c27',
                'on-surface-variant': '#3d4a42',
                'outline-variant': '#bccac0',
                primary: '#006948',
                'primary-container': '#00855d',
                'on-primary': '#ffffff',
                secondary: '#2b6954',
                'secondary-container': '#adedd3',
                error: '#ba1a1a',
                'error-container': '#ffdad6',
            },
            spacing: {
                'margin-desktop': '40px',
                'margin-mobile': '16px',
                gutter: '24px',
            },
            maxWidth: {
                'container-max': '1280px',
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                'headline-xl': ['36px', { lineHeight: '44px', letterSpacing: '-0.02em', fontWeight: '700' }],
                'headline-md': ['20px', { lineHeight: '28px', fontWeight: '600' }],
                'body-md': ['16px', { lineHeight: '24px', fontWeight: '400' }],
                'body-sm': ['14px', { lineHeight: '20px', fontWeight: '400' }],
                'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.05em', fontWeight: '600' }],
            },
        },
    },

    plugins: [forms],
};

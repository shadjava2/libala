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
                sans: ['Lato', 'Figtree', ...defaultTheme.fontFamily.sans],
                display: ['Cormorant Garamond', 'Georgia', 'serif'],
            },
            colors: {
                wedding: {
                    50: '#fff8f6',
                    100: '#ffeeea',
                    200: '#ffd9d2',
                    300: '#ffb8ab',
                    400: '#ff8a7a',
                    500: '#f45d52',
                    600: '#e03d36',
                    700: '#bc2e2c',
                    800: '#9b2928',
                    900: '#802826',
                    950: '#451a1a',
                },
            },
            keyframes: {
                'amb-drift-1': {
                    '0%, 100%': { transform: 'translate(0, 0) scale(1)' },
                    '25%': { transform: 'translate(8%, -6%) scale(1.04)' },
                    '50%': { transform: 'translate(-4%, 8%) scale(0.98)' },
                    '75%': { transform: 'translate(-6%, -3%) scale(1.02)' },
                },
                'amb-drift-2': {
                    '0%, 100%': { transform: 'translate(0, 0) scale(1)' },
                    '33%': { transform: 'translate(-10%, 5%) scale(1.06)' },
                    '66%': { transform: 'translate(5%, -8%) scale(0.95)' },
                },
                'amb-drift-3': {
                    '0%, 100%': { transform: 'translate(0, 0) rotate(0deg)' },
                    '50%': { transform: 'translate(4%, 6%) rotate(8deg)' },
                },
                'float-gentle': {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                'float-gentle-delayed': {
                    '0%, 100%': { transform: 'translateY(0) scale(1)' },
                    '50%': { transform: 'translateY(-14px) scale(1.02)' },
                },
                'heart-tap': {
                    '0%, 100%': { transform: 'scale(1)' },
                    '12%': { transform: 'scale(1.12)' },
                    '28%': { transform: 'scale(1)' },
                },
                'icon-sway': {
                    '0%, 100%': { transform: 'rotate(-2deg) translateY(0)' },
                    '50%': { transform: 'rotate(2deg) translateY(-3px)' },
                },
                'shimmer-slow': { '0%': { opacity: '0.5' }, '50%': { opacity: '0.85' }, '100%': { opacity: '0.5' } },
                'velvet-glow': {
                    '0%, 100%': { transform: 'translate(-50%, -50%) scale(1)', opacity: '0.35' },
                    '50%': { transform: 'translate(-50%, -50%) scale(1.1)', opacity: '0.55' },
                },
            },
            animation: {
                'amb-drift-1': 'amb-drift-1 22s ease-in-out infinite',
                'amb-drift-2': 'amb-drift-2 28s ease-in-out infinite',
                'amb-drift-3': 'amb-drift-3 18s ease-in-out infinite',
                'float-gentle': 'float-gentle 5s ease-in-out infinite',
                'float-gentle-delayed': 'float-gentle-delayed 6.5s ease-in-out 0.8s infinite',
                'heart-tap': 'heart-tap 2.2s ease-in-out infinite',
                'heart-tap-delay': 'heart-tap 2.2s ease-in-out 0.7s infinite',
                'icon-sway': 'icon-sway 4s ease-in-out infinite',
                'icon-sway-rev': 'icon-sway 4.2s ease-in-out reverse infinite',
                'shimmer-slow': 'shimmer-slow 4s ease-in-out infinite',
                'velvet-glow': 'velvet-glow 7s ease-in-out infinite',
            },
        },
    },

    plugins: [forms],
};

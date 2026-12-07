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

    darkMode: 'class',

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Outfit', 'Poppins', ...defaultTheme.fontFamily.sans],
            },

            colors: {
                /* pine — hijau hutan */
                pine: {
                    50: '#EAF6F0',
                    100: '#D2EBDE',
                    200: '#A6D8C0',
                    300: '#74C0A0',
                    400: '#43A47C',
                    500: '#1F7A4D', // token spesifikasi
                    600: '#1A6B45',
                    700: '#14532D', // token spesifikasi
                    800: '#104529',
                    900: '#0F3D2E', // token spesifikasi
                    950: '#072018',
                },

                /* mist — kabut */
                mist: {
                    50: '#F6FAFB',
                    100: '#E8F1F2', // token spesifikasi
                    200: '#CFE3E6', // token spesifikasi
                    300: '#B2D3D8',
                    400: '#8DB7BE',
                    500: '#6899A2',
                    600: '#527D86',
                    700: '#43656D',
                    800: '#3A545B',
                    900: '#33484E',
                },

                /* glacier — biru gletser */
                glacier: {
                    50: '#F0F9FF',
                    100: '#E0F2FE',
                    200: '#BAE6FD',
                    300: '#7DD3FC',
                    400: '#38BDF8', // token spesifikasi
                    500: '#0EA5E9', // token spesifikasi
                    600: '#0284C7',
                    700: '#0369A1',
                    800: '#075985',
                    900: '#0C4A6E',
                },

                /* dusk — senja, aksen CTA */
                dusk: {
                    50: '#FFFBEB',
                    100: '#FEF3C7',
                    200: '#FDE68A',
                    300: '#FCD34D',
                    400: '#FB923C', // token spesifikasi
                    500: '#F59E0B', // token spesifikasi
                    600: '#D97706',
                    700: '#B45309',
                    800: '#92400E',
                    900: '#78350F',
                },

                /* mountain — slate gunung (teks/latar gelap) */
                mountain: {
                    50: '#EEF6FA',
                    100: '#D9EAF1',
                    200: '#B4D3E0',
                    300: '#7FB3C7',
                    400: '#4E8FA9',
                    500: '#357490',
                    600: '#2A5D75',
                    700: '#244D61',
                    800: '#12303D', // token spesifikasi
                    900: '#0B1F2A', // token spesifikasi
                    950: '#06141C',
                },

                /* snow — salju */
                snow: '#FFFFFF',

                /* Kompatibilitas gaya lama (aman dipakai sementara) */
                primary: {
                    50: '#EAF6F0',
                    100: '#D2EBDE',
                    200: '#A6D8C0',
                    300: '#74C0A0',
                    400: '#43A47C',
                    500: '#1F7A4D',
                    600: '#1A6B45',
                    700: '#14532D',
                    800: '#104529',
                    900: '#0F3D2E',
                    950: '#072018',
                },
            },

            boxShadow: {
                glass: '0 10px 30px -12px rgba(11, 31, 42, .28), 0 2px 8px -4px rgba(11, 31, 42, .12)',
                'glass-lg': '0 28px 64px -28px rgba(11, 31, 42, .38), 0 6px 18px -8px rgba(11, 31, 42, .16)',
                'glass-inset': 'inset 0 1px 0 0 rgba(255, 255, 255, .65)',
                'glow-dusk': '0 12px 28px -10px rgba(245, 158, 11, .6)',
                'glow-glacier': '0 12px 28px -10px rgba(14, 165, 233, .45)',
            },

            keyframes: {
                'float-slow': {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-8px)' },
                },
                twinkle: {
                    '0%, 100%': { opacity: '.25' },
                    '50%': { opacity: '.9' },
                },
                'trail-dash': {
                    to: { strokeDashoffset: '-24' },
                },
            },

            animation: {
                'float-slow': 'float-slow 7s ease-in-out infinite',
                twinkle: 'twinkle 4s ease-in-out infinite',
                'trail-dash': 'trail-dash 1.4s linear infinite',
            },
        },
    },

    plugins: [forms],
};

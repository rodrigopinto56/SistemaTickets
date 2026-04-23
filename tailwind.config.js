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
                primary: {
                    DEFAULT: '#4F46E5', // Indigo moderno
                    dark: '#4338CA',
                    light: '#6366F1',
                },

                accent: {
                    DEFAULT: '#22C55E', // Verde elegante (acciones positivas)
                },

                dark: {
                    bg: '#0F172A',      // Fondo oscuro pro
                    card: '#1E293B',    // Cards
                    border: '#334155',
                },

                soft: {
                    bg: '#F8FAFC',      // Fondo claro moderno
                }
            },

            boxShadow: {
                soft: '0 4px 20px rgba(0,0,0,0.05)',
                card: '0 10px 30px rgba(0,0,0,0.08)',
            },

            borderRadius: {
                xl: '1rem',
                '2xl': '1.5rem',
            }
        },
    },

    plugins: [forms],
};
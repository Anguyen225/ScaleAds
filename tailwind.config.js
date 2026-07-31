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
                // Định nghĩa màu tùy chỉnh dựa trên biến CSS để dễ đổi màu
                brand: {
                    50: 'var(--color-brand-50)',
                    100: 'var(--color-brand-100)',
                    500: 'var(--color-brand-500)', // Màu chính
                    600: 'var(--color-brand-600)', // Màu hover
                    700: 'var(--color-brand-700)',
                }
            }
        },
    },

    plugins: [forms],
};

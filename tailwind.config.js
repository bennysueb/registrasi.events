import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './vendor/livewire/livewire/src/Features/SupportPagination/views/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Roboto', ...defaultTheme.fontFamily.sans],
                serif: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'primary': '#f8f7f0',      // Hijau Pinus yang dalam dan elegan
                'secondary': {
                    light: '#F8F7F2',  // Off-white / Krem untuk latar belakang
                    dark: '#034EA2',   // Charcoal yang lebih lembut
                },
                'accent': '#FDD20C',
                'green': {
                    DEFAULT: '#03a27aff',
                    light: '#4ade80',
                    dark: '#065f46',
                },

                'greener': '#034EA2',
                'footer': '#1f2937',


            },
        },
    },

    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
        require('@tailwindcss/aspect-ratio'),
    ],
};

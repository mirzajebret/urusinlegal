import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    // Properti 'content' sekarang dikelola oleh @source di app.css
    // content: [
    //     './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    //     './storage/framework/views/*.php',
    //     './resources/views/**/*.blade.php',
    //     './resources/js/**/*.js',
    // ],

    theme: {
        extend: {
            // Warna kustom sekarang sepenuhnya dikelola oleh tema DaisyUI di app.css
            colors: {},
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            animation: {
                blob: 'blob 25s infinite',
            },
            keyframes: {
                blob: {
                    '0%': {
                        transform: 'translate(0px, 0px) scale(1) rotate(0deg)',
                    },
                    '25%': {
                        transform: 'translate(40px, -60px) scale(1.1) rotate(90deg)',
                    },
                    '50%': {
                        transform: 'translate(-50px, 70px) scale(0.9) rotate(180deg)',
                    },
                    '75%': {
                        transform: 'translate(20px, -30px) scale(1.05) rotate(270deg)',
                    },
                    '100%': {
                        transform: 'translate(0px, 0px) scale(1) rotate(360deg)',
                    },
                },
            },
        },
    },

    plugins: [
        // Plugin sekarang dimuat menggunakan @plugin di app.css
        // require('@tailwindcss/forms'),
        // require('daisyui'),
    ],
};

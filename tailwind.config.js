import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },

            colors: {
                primary: '#244E85',
                secondary: '#638BC0',
                accent: '#E8EFF8',
                background: '#F8FAFC',
                surface: '#FFFFFF',
                ink: '#1E293B',
                income: '#16A34A',
                expense: '#DC2626',
                warning: '#D97706',
            },
        },
    },

    plugins: [forms],
};
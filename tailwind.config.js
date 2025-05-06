/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                'simnaker': {
                    'blue': '#0EA5E9',
                    'darkBlue': '#1A1F2C',
                    'secondary': '#3B82F6',
                    'light': '#EFF6FF',
                    'neutral': '#8E9196',
                }
            }
        },
    },
    plugins: [],
} 
/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
    ],

    theme: {
        extend: {
            colors: {
                primary: '#EAB308', // Yellow
                navy: '#1E3A8A',    // Dark Blue
                secondary: '#3B82F6', // Blue
                card: '#FFFFFF',    // White
                light: '#F8FAFC',
            },

            fontFamily: {
                sans: ['Inter', 'sans-serif'],
                heading: ['Poppins', 'sans-serif'],
            },
        },
    },

    plugins: [],
}
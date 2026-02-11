/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',      // important for Vue components
        './resources/**/*.ts',       // if using TS
    ],
    theme: {
        extend: {},
    },
    plugins: [],
}

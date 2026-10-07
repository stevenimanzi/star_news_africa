/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                "brand-blue": "#00205B",
                "brand-gold": "#FBB03B",
                "brand-red": "#ED1C24",
            },
        },
    },
    plugins: [],
};

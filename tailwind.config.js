/** @type {import('tailwindcss').Config} */
module.exports = {
    content: ["./**/*.php"],
    theme: {
        extend: {
            colors: {
                main_green: "#338D94",
                darker_green: "#063F43",
                off_white: "#F3F3F3",
                light_grey: "#EFEFEF",
                white: "#fff",
                black: "#000",
                alert_red: "#B61E2D",
            },
        },
    },
    variants: {},
    plugins: [require("@tailwindcss/forms")],
};

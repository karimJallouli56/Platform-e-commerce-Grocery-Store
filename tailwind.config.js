import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./resources/js/**/*.js",
        "./resources/js/**/*.vue",
        "./resources/**/*.html",
        "./node_modules/swiper/swiper-bundle.css", // <- pour swiper CSS
    ],
    safelist: [
        "swiper-pagination-bullet",
        "swiper-pagination-bullet-active",
        "bg-gray-300",
        "bg-gray-800",
        "w-3",
        "h-3",
        "rounded-full",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                freshGreen: {
                    DEFAULT: "#0aad0a", //'bg-freshGreen', 'text-freshGreen', etc.
                    light: "#559055", //'bg-freshGreen-light', etc.
                    dark: "#088E08", //'bg-freshGreen-dark', etc.
                },
                darkGray: {
                    DEFAULT: "#1F2933",
                    light: "#515151",
                },
                grey: {
                    DEFAULT: "#DCDCDC",
                },
            },
        },
    },
    plugins: [require("@tailwindcss/forms")],
    darkMode: "class",
};

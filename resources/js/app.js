import "./bootstrap";
import Swiper from "swiper";
import "swiper/swiper-bundle.css";
import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

document.addEventListener("DOMContentLoaded", function () {
    const swiper = new Swiper(".swiper", {
        loop: true,
        autoplay: {
            delay: 5000,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            bulletClass:
                "swiper-pagination-bullet bg-gray-300 w-3 h-3 rounded-full",
            bulletActiveClass: "swiper-pagination-bullet-active bg-freshGreen",
        },
    });
});

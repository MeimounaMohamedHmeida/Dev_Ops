import "./bootstrap";

document.addEventListener("DOMContentLoaded", () => {
    const menuBtn = document.getElementById("menu-btn");
    const mobileMenu = document.getElementById("mobile-menu");

    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });
    }

    const productTrack = document.getElementById("productTrack");
    const dots = document.querySelectorAll(".dot");

    if (productTrack && dots.length > 0) {
        let currentSlide = 0;
        const totalSlides = dots.length;

        function updateSlider() {
            productTrack.style.transform = `translateX(-${
                currentSlide * 100
            }%)`;

            dots.forEach((dot, index) => {
                if (index === currentSlide) {
                    dot.classList.remove("bg-gray-300");
                    dot.classList.add("bg-medicalBlue");
                } else {
                    dot.classList.remove("bg-medicalBlue");
                    dot.classList.add("bg-gray-300");
                }
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        }

        dots.forEach((dot) => {
            dot.addEventListener("click", () => {
                currentSlide = parseInt(dot.getAttribute("data-slide"));
                updateSlider();
            });
        });

        setInterval(nextSlide, 4000);
    }
});

const input = document.getElementById("imageInput");
const preview = document.getElementById("preview");

input.addEventListener("change", function () {
    const file = this.files[0];
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove("hidden");
    }
});

document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".picture_slider_wrap").forEach((sliderWrap) => {
        const slider = sliderWrap.querySelector(".picture_slider");
        const slides = Array.from(sliderWrap.querySelectorAll(".picture"));
        const prevButton = sliderWrap.querySelector(".slider_button_prev");
        const nextButton = sliderWrap.querySelector(".slider_button_next");
        const dots = Array.from(sliderWrap.parentElement.querySelectorAll(".picture_dots a"));

        if (!slider || slides.length <= 1 || !prevButton || !nextButton) {
            return;
        }

        let currentIndex = 0;

        const updateUi = () => {
            prevButton.disabled = currentIndex === 0;
            nextButton.disabled = currentIndex === slides.length - 1;

            dots.forEach((dot, index) => {
                dot.classList.toggle("is-active", index === currentIndex);
            });
        };

        const scrollToSlide = (index) => {
            currentIndex = Math.max(0, Math.min(index, slides.length - 1));
            slider.scrollTo({
                left: slides[currentIndex].offsetLeft,
                behavior: "smooth",
            });
            updateUi();
        };

        prevButton.addEventListener("click", () => {
            scrollToSlide(currentIndex - 1);
        });

        nextButton.addEventListener("click", () => {
            scrollToSlide(currentIndex + 1);
        });

        slider.addEventListener("scroll", () => {
            const sliderCenter = slider.scrollLeft + slider.clientWidth / 2;
            let nearestIndex = currentIndex;
            let nearestDistance = Number.POSITIVE_INFINITY;

            slides.forEach((slide, index) => {
                const slideCenter = slide.offsetLeft + slide.clientWidth / 2;
                const distance = Math.abs(sliderCenter - slideCenter);

                if (distance < nearestDistance) {
                    nearestDistance = distance;
                    nearestIndex = index;
                }
            });

            if (nearestIndex !== currentIndex) {
                currentIndex = nearestIndex;
                updateUi();
            }
        }, { passive: true });

        updateUi();
    });
});


  document.addEventListener("DOMContentLoaded", function () {
    new Swiper(".my-slider", {
        loop: true,
        slidesPerView: 1,
        spaceBetween: 0,
        speed: 600,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
    });
});

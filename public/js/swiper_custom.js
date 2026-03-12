new Swiper(".isoSwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    speed: 1000,
    autoplay: {
        delay: 2500,
        disableOnInteraction: false,
    },
    breakpoints: {
        640: { slidesPerView: 1 },
        1024: { slidesPerView: 1 },
    },
});

new Swiper(".hseSwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    speed: 1000,
    autoplay: {
        delay: 2500,
        disableOnInteraction: false,
    },
    breakpoints: {
        640: { slidesPerView: 1 },
        1024: { slidesPerView: 1 },
    },
});
new Swiper(".partnerSwiper1", {
    loop: true,
    grabCursor: true,
    speed: 5000,
    spaceBetween: 16,
    autoplay: {
        delay: 0,
        disableOnInteraction: false,
    },
    breakpoints: {
        0: {
            slidesPerView: 3,
        },
        640: {
            slidesPerView: 4,
        },
        1024: {
            slidesPerView: 5,
        },
    },
});

new Swiper(".partnerSwiper2", {
    loop: true,
    grabCursor: true,
    speed: 5000,
    spaceBetween: 16,
    autoplay: {
        delay: 0,
        disableOnInteraction: false,
        reverseDirection: true,
    },
    breakpoints: {
        0: {
            slidesPerView: 3,
        },
        640: {
            slidesPerView: 4,
        },
        1024: {
            slidesPerView: 5,
        },
    },
});

 new Swiper(".imageSwiper1", {
    loop: true,
    centeredSlides: true,
    slidesPerView: 1,
    spaceBetween: 20,
    autoplay: {
        delay: 0,
        disableOnInteraction: false,
        reverseDirection: true,
    },
    speed:2500,
    breakpoints: {
        640: {
            slidesPerView: 1,
        },
        768: {
            slidesPerView: 2,
        },
        1024: {
            slidesPerView: 2,
        },
    },

    effect: "coverflow",
    grabCursor: true,

    coverflowEffect: {
        rotate: 0,
        stretch: 0,
        depth: 150,
        modifier: 1,
        slideShadows: false,
    },
});
 new Swiper(".imageSwiper2", {
    loop: true,
    centeredSlides: true,
    slidesPerView: 1,
    spaceBetween: 20,
    autoplay: {
        delay: 0,
        disableOnInteraction: false,
        reverseDirection: true,
    },
    speed:2500,
    breakpoints: {
        640: {
            slidesPerView: 1,
        },
        768: {
            slidesPerView: 2,
        },
        1024: {
            slidesPerView: 2,
        },
    },

    effect: "coverflow",
    grabCursor: true,

    coverflowEffect: {
        rotate: 0,
        stretch: 0,
        depth: 150,
        modifier: 1,
        slideShadows: false,
    },
});

function initSwiper(className) {
    return new Swiper(className, {
        slidesPerView: 1,
        spaceBetween: 30,
        centeredSlides: true,
        loop: true,
        speed: 500,
        // pagination: {
        //     el: `${className} .swiper-pagination`,
        //     clickable: true,
        // },

        navigation: {
            nextEl: `${className} .swiper-button-next`,
            prevEl: `${className} .swiper-button-prev`,
        },

        breakpoints: {
            768: {
                slidesPerView: 1,
            },
            1024: {
                slidesPerView: 1,
            },
        },
    });
}

initSwiper(".mySwiperImages");
initSwiper(".mySwiperCarbon");
initSwiper(".mySwiperCO");
initSwiper(".mySwiperDrilling");
initSwiper(".mySwiperDesalination");
initSwiper(".mySwiperPlant");
initSwiper(".mySwiperFiltration");
initSwiper(".mySwiperEngineering");

new Swiper(".imageSwiper", {
    slidesPerView: 1,
    spaceBetween: 30,
    centeredSlides: true,
    loop: true,

    speed: 4000, // semakin besar semakin smooth

    autoplay: {
        delay: 0,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
    },

    pagination: {
        el: `${className} .swiper-pagination`,
        clickable: true,
    },

    navigation: {
        nextEl: `${className} .swiper-button-next`,
        prevEl: `${className} .swiper-button-prev`,
    },
    breakpoints: {
        640: {
            slidesPerView: 1,
        },
        768: {
            slidesPerView: 2,
        },
        1024: {
            slidesPerView: 3,
        },
    },
});

new Swiper(".imageSwiper2", {
    loop: true,
    speed: 800,
    autoplay: {
        delay: 4000,
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
});

// CONTRACT SWIPER
new Swiper(".contractSwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    speed: 3500,
    loop: true,
    grabCursor: true,

    autoplay: {
        delay: 3000, // 3 detik
        disableOnInteraction: false,
    },
});

// BIDDER SWIPER
new Swiper(".bidderSwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    speed: 2500,
    loop: true,
    grabCursor: true,

    autoplay: {
        delay: 3500,
        disableOnInteraction: false,
    },
});

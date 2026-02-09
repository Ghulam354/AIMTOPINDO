<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - AIMTOPINDO NUANSA KIMIA</title>
    <!-- favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('/asset/icon/favicon.ico') }}">
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- swiper js -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- AOS JS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- ALPINE JS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Font Google -->
    <!-- <link rel="preconnect" href="https://fonts.googleapis.com"> -->
    <!-- <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> -->
    <!-- <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Special+Gothic+Expanded+One&display=swap" rel="stylesheet"> -->
    <!-- style -->
    <style>
        body::-webkit-scrollbar {
            width: 3px;
            height: 8px;
            background-color: #aaaaaa;
        }

        .certificateSwiper .swiper-slide {
            transition: all 0.4s ease;
            opacity: 0.6;
        }

        .certificateSwiper .swiper-slide-active {
            transform: scale(1.15);
            opacity: 1;
            z-index: 10;
        }

        .certificateSwiper .swiper-slide-prev,
        .certificateSwiper .swiper-slide-next {
            transform: scale(0.95);
            opacity: 0.85;
        }

        .partnerSwiper .swiper-slide {
            transition: transform 0.4s ease;
        }

        .partnerSwiper .swiper-slide-active {
            /* transform: scale(1.05); */
        }

        .imageSwiper .swiper-slide {
            transform: scale(0.85);
            transition: transform 0.4s ease, opacity 0.4s ease;
            opacity: 0.6;
        }

        .imageSwiper .swiper-slide-active {
            transform: scale(1);
            opacity: 1;
            z-index: 10;
        }

        [x-cloak] {
            display: none !important;
        }

        .montserrat {
            font-family: "Montserrat", sans-serif;
            font-optical-sizing: auto;
            font-style: normal;
        }
    </style>


</head>

<body class="m-0 p-0 overflow-x-hidden montserrat">
    <header
        x-data="{ mobileOpen: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 30"
        :class="scrolled ? 'bg-white backdrop-blur-md shadow-lg' : 'bg-transparent text-white'"
        class="fixed top-0 left-0 w-full z-50 transition-all duration-300">
        @include('component.navbar')
    </header>

    <!-- MAIN CONTENT -->
    <main class="relative z-10">
        @yield('content')
    </main>

    <footer class="">
        @include('component.footer')
    </footer>

    @include('component.priviewimg')

    <!-- Alpine JS (WAJIB untuk preview image) -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Swiper -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- INIT AOS -->
    <script>
        AOS.init({
            duration: 900,
            easing: 'ease-out-cubic'
        });
    </script>

    <!-- SWIPER INIT -->
    <script>
        let currentLang = 'id';

        function toggleLanguage() {
            document.querySelectorAll('.lang').forEach(el => {
                el.textContent = currentLang === 'id' ?
                    el.dataset.en :
                    el.dataset.id;
            });

            currentLang = currentLang === 'id' ? 'en' : 'id';
            event.target.textContent = currentLang === 'id' ? 'EN' : 'ID';
        }

        new Swiper(".certificateSwiper", {
            slidesPerView: 3,
            centeredSlides: true,
            spaceBetween: 30,
            loop: true,
            grabCursor: true,
            speed: 800,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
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
                    slidesPerView: 3
                },
                640: {
                    slidesPerView: 4
                },
                1024: {
                    slidesPerView: 5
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
                    slidesPerView: 3
                },
                640: {
                    slidesPerView: 4
                },
                1024: {
                    slidesPerView: 5
                },
            },
        });

        new Swiper(".mySwiper3", {
            slidesPerView: 1,
            spaceBetween: 24,
            centeredSlides: true,
            loop: true,
            scrollbar: {
                el: ".swiper-scrollbar",
                hide: true,
            },
            speed: 3500,
            autoplay: {
                delay: 0,
                disableOnInteraction: false,
                reverseDirection: true,
            }
        });

        new Swiper(".imageSwiper", {
            loop: true,
            centeredSlides: true,
            slidesPerView: 1,
            spaceBetween: 30,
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
            breakpoints: {
                640: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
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
    </script>

    <!-- VIDEO LOOP CONTROL -->
    <script>
        const video = document.getElementById("conceptVideo");

        if (video) {
            const delay = 5000;

            video.addEventListener("ended", () => {
                setTimeout(() => {
                    video.currentTime = 5;
                    video.play();
                }, delay);
            });
        }
    </script>

</body>


</html>
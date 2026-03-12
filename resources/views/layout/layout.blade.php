<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - AIMTOPINDO NUANSA KIMIA</title>
    <!-- favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('/asset/icon/favicon.ico') }}">
    <!-- font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- swiper js -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- AOS JS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- ALPINE JS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Fancy Box -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.css" />
    <style>
        .poppins {
            font-family: "Poppins", sans-serif;
            font-weight: 400;
            font-style: normal;
        }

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
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>



</head>

<body class="m-0 p-0 overflow-x-hidden poppins">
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


    <!-- Fancybox JS -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.umd.js"></script>


    <!-- Alpine JS (WAJIB untuk preview image) -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Swiper -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script src="{{ asset('js/swiper_custom.js') }}"></script>
    <script src="{{ asset('js/aos_custom.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    <script>
        Fancybox.bind("[data-fancybox='hse'] , [data-fancybox='iso'] , [data-fancybox='gallery'], [data-fancybox='contract'], [data-fancybox='bidder'], [data-fancybox='kegiatan'], [data-fancybox='tim-kami'],[data-fancybox='certificates']", {
            Thumbs: {
                autoStart: true,
            },

            Toolbar: {
                display: {
                    left: ["infobar"],
                    middle: [],
                    right: ["zoom", "slideshow", "fullscreen", "close"],
                },
            },

            Carousel: {
                infinite: false,
            },

            Image: {
                zoom: true,
            },

            caption: function(fancybox, carousel, slide) {
                return `${slide.index + 1} of ${carousel.slides.length}<br>${slide.caption || ""}`;
            },
        });

        

        Fancybox.bind("[data-fancybox]", {
            Thumbs: {
                autoStart: true,
            },
            Toolbar: {
                display: {
                    left: ["infobar"],
                    middle: [],
                    right: ["zoom", "slideshow", "fullscreen", "close"],
                },
            },
            Carousel: {
                infinite: false,
            },
        });
    </script>

</body>


</html>
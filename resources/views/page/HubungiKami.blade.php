@extends("layout.layout")

@section('title','Hubungi Kami')

@section('content')
<section class="relative w-full h-[300px] overflow-hidden">

    <!-- Background Image -->
    <img
        src="{{ asset('asset/Galeri/Lingkup_Bisnis/Bioteknologi/microbial_water_treatment/wtp-menggung-pertamina-ep.jpg') }}"
        class="absolute inset-0 w-full h-full object-cover object-[50%_70%]"
        alt="Bioteknologi">
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black/40"></div>
    <!-- Text Content -->
    <div class="relative z-10 h-full text-center flex flex-col justify-center px-10">
        <p class="text-4xl font-extrabold text-white uppercase tracking-widest" data-aos="fade-down" data-aos-duration="1000">
            {{__('app.htitle')}}
        </p>
        <h1 class="text-sm md:text-2xl font-semibold text-white mt-2" data-aos="fade-up" data-aos-duration="1000">
            {{__('app.subtitle')}}
        </h1>
    </div>
</section>

<section class="bg-[#00A36A] py-16">
    <div class="container mx-auto px-4">

        <h1 class="text-4xl font-bold text-white text-center mb-12"
            data-aos="fade-up">
            Kontak
        </h1>

        <div class="flex flex-wrap justify-center gap-8">

            <!-- Telepon -->
            <a href="tel:0227305497"
                class="bg-white w-64 rounded-2xl shadow-lg p-6 text-center
               hover:scale-105 hover:shadow-2xl transition"
                data-aos="flip-right">

                <div class="w-24 h-24 mx-auto mb-4 rounded-full
                    bg-[#00A36A]/10 flex items-center justify-center">

                    <!-- Phone SVG -->
                    <svg class="w-12 h-12 text-[#00A36A]" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 5a2 2 0 012-2h2.28a2 2 0 011.95 1.57l.57 2.29a2 2 0 01-.45 1.86l-1.27 1.27a16 16 0 006.36 6.36l1.27-1.27a2 2 0 011.86-.45l2.29.57A2 2 0 0121 16.72V19a2 2 0 01-2 2h-1C9.16 21 3 14.84 3 7V5z" />
                    </svg>
                </div>

                <h3 class="text-2xl font-extrabold text-[#00A36A]">
                    Telepon
                </h3>

                <p class="text-[#00A36A] text-sm font-bold mt-1">
                    (022) 7305497
                </p>
            </a>

            <!-- Email -->
            <a href="mailto:aimtopindonuansa@gmail.com"
                class="bg-white w-64 rounded-2xl shadow-lg p-6 text-center
               hover:scale-105 hover:shadow-2xl transition"
                data-aos="fade-down">

                <div class="w-24 h-24 mx-auto mb-4 rounded-full
                    bg-[#00A36A]/10 flex items-center justify-center">

                    <!-- Email SVG -->
                    <svg class="w-12 h-12 text-[#00A36A]" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>

                <h3 class="text-2xl font-extrabold text-[#00A36A]">
                    Email
                </h3>

                <p class="text-[#00A36A] text-sm font-bold mt-1 break-all">
                    aimtopindonuansa@gmail.com
                </p>
            </a>

            <!-- Fax -->
            <div class="bg-white w-64 rounded-2xl shadow-lg p-6 text-center
                hover:scale-105 hover:shadow-2xl transition"
                data-aos="flip-left">

                <div class="w-24 h-24 mx-auto mb-4 rounded-full
                    bg-[#00A36A]/10 flex items-center justify-center">

                    <!-- Fax SVG -->
                    <svg class="w-12 h-12 text-[#00A36A]" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6z" />
                    </svg>
                </div>

                <h3 class="text-2xl font-extrabold text-[#00A36A]">
                    Fax
                </h3>

                <p class="text-[#00A36A] text-sm font-bold mt-1">
                    0227313208
                </p>
            </div>

        </div>


    </div>
</section>

<section class="flex" id="">
    <div class="w-full  p-5">
        <h1 class="text-center text-4xl font-extrabold text-[#00A36A]"
            data-aos="fade-down"
            data-aos-duration="800"
            data-aos-delay="500">
            {{ __('app.address_title') }}
        </h1>
        <div class="flex p-5">
            <div class="w-full flex justify-center rounded-2xl bg-[#00A36A]  py-20" data-aos="zoom-in" data-aos-duration="800">

                <div class="flex gap-8 flex-wrap justify-center">

                    @foreach ($lokasi as $loc)
                    <!-- CARD -->
                    <div class="relative 
    w-[260px] h-[350px]
    sm:w-[300px] sm:h-[350px]
    md:w-[320px] md:h-[380px]
    rounded-3xl overflow-hidden shadow-xl group
">

                        <!-- MAP (RESPONSIVE) -->
                        <div class="w-full h-full rounded-3xl overflow-hidden">
                            <div class="w-full h-full aspect-[3/4] sm:aspect-[4/5] md:aspect-video">
                                <iframe
                                    src="{{ $loc['map'] }}"
                                    class="w-full h-full border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen>
                                </iframe>
                            </div>
                        </div>

                        <!-- HOVER DETECTOR -->
                        <div class="absolute inset-0 z-10"></div>

                        <!-- GRADIENT -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent pointer-events-none"></div>

                        <!-- INFO PANEL -->
                        <div class="
        absolute top-0 left-0 h-full w-[220px]
        sm:w-[240px]
        bg-white/95 backdrop-blur-xl
        p-5
        transform -translate-x-full
        group-hover:translate-x-0
        transition duration-500 ease-out
        z-20
        shadow-2xl
    ">
                            <h3 class="text-lg font-bold text-[#00A36A]">
                                {{ $loc['title'] }}
                            </h3>

                            <p class="text-sm text-[#00A36A] leading-relaxed whitespace-pre-line">
                                {{ $loc['alamat'] }}
                            </p>
                        </div>

                        <!-- TITLE -->
                        <div class="absolute bottom-4 left-4 right-4 text-white z-20 ">
                            <h3 class="text-lg sm:text-xl font-semibold ">
                                {{ $loc['short'] }}
                            </h3>
                        </div>

                    </div>
                    @endforeach


                </div>
            </div>
        </div>

    </div>
</section>
@endsection
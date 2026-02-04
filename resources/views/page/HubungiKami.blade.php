@extends("layout.layout")

@section('title','Hubungi Kami')

@section('content')
<section class="relative w-full h-[300px] overflow-hidden">

    <!-- Background Image -->
    <img
        src="{{ asset('asset/galeri/lingkup_bisnis/biotechnology/microbial_water_treatment/wtp-menggung-pertamina-ep.jpg') }}"
        class="absolute inset-0 w-full h-full object-cover object-[50%_70%]"
        alt="Bioteknologi">
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black/40"></div>
    <!-- Text Content -->
    <div class="relative z-10 h-full text-center flex flex-col justify-center px-10">
        <p class="text-4xl font-extrabold text-white uppercase tracking-widest" data-aos="flip-up" data-aos-duration="1000">
            {{__('app.htitle')}}
        </p>
        <h1 class="text-sm md:text-2xl font-semibold text-white mt-2" data-aos="flip-down" data-aos-duration="1000">
            {{__('app.subtitle')}}
        </h1>
    </div>
</section>
<section class="flex" id="">
    <div class="w-full  p-5">
        <h1 class="text-center text-4xl font-extrabold text-[#00A36A]" data-aos="flip-left" data-aos-duration="800" data-aos-delay="500">{{ __('app.address_title') }}</h1>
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
                        <div class="absolute bottom-4 left-4 right-4 text-white z-20">
                            <h3 class="text-lg sm:text-xl font-semibold">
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

<section class="p-6 bg-[#00A36A] text-white">
    <div class="max-w-6xl mx-auto">

        <!-- TITLE -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold" data-aos="flip-up" data-aos-duration="1000">{{__('app.form_section_title')}}</h1>
            <p class="text-white/80 mt-2" data-aos="flip-down" data-aos-duration="1000">
                {{__('app.form_section_subtitle')}}
            </p>
        </div>

        <!-- CONTENT -->
        <div class="grid grid-cols-1 md:grid-cols-2 items-center" data-aos="zoom-in" data-aos-duration="1000">

            <!-- IMAGE SLIDER -->
            <div class="hidden md:block h-full">
                <div class="swiper imageSwiper2 h-full rounded-bl-2xl rounded-tl-2xl overflow-hidden shadow-2xl">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide">
                            <img
                                src="{{ asset('/asset/sdm/SDM9.jpeg') }}"
                                class="w-full h-full object-cover"
                                alt="Kerja Sama 1"
                                loading="lazy">
                        </div>

                        <div class="swiper-slide">
                            <img
                                src="{{ asset('/asset/sdm/SDM10.jpeg') }}"
                                class="w-full h-full object-cover"
                                alt="Kerja Sama 2"
                                loading="lazy">
                        </div>

                        <div class="swiper-slide">
                            <img
                                src="{{ asset('/asset/sdm/SDM11.jpeg') }}"
                                class="w-full h-full object-cover"
                                alt="Kerja Sama 3"
                                loading="lazy">
                        </div>

                    </div>
                    <!-- Pagination -->
                    <div class="swiper-pagination"></div>
                </div>
            </div>

            <!-- FORM -->
            <div class="w-full bg-white text-gray-800
                        rounded-2xl
                        md:rounded-tr-2xl md:rounded-br-2xl
                        md:rounded-tl-none md:rounded-bl-none
                        shadow-2xl p-8">

                <h2 class="text-2xl font-bold mb-6 text-center text-[#00A36A]">
                    {{__('app.form_title')}}
                </h2>

                <form action="{{ route('hubungi.kami.kirim') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="flex flex-col">
                        <label class="mb-2 text-sm font-medium">{{ __('app.label_name') }}</label>
                        <input
                            type="text"
                            name="full_name"
                            required
                            class="px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#00A36A] focus:outline-none">
                    </div>

                    <div class="flex flex-col">
                        <label class="mb-2 text-sm font-medium">{{ __('app.label_phone') }}</label>
                        <input
                            type="tel"
                            name="no_telp"
                            required
                            class="px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#00A36A] focus:outline-none">
                    </div>

                    <div class="flex flex-col">
                        <label class="mb-2 text-sm font-medium">{{ __('app.label_email') }}</label>
                        <input
                            type="email"
                            name="email"
                            required
                            class="px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#00A36A] focus:outline-none">
                    </div>

                    <div class="flex flex-col">
                        <label class="mb-2 text-sm font-medium">{{ __('app.label_message') }}</label>
                        <textarea
                            name="message"
                            rows="4"
                            required
                            class="px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#00A36A] focus:outline-none resize-none"></textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-[#00A36A] text-white py-3 rounded-lg font-semibold hover:bg-[#008f5c] transition">
                        {{ __('app.submit') }}
                    </button>

                    @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                        {{ session('success') }}
                    </div>
                    @endif
                </form>

            </div>
        </div>

    </div>
</section>


@endsection
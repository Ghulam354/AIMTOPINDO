@extends("layout.layout")

@section('title','Halaman Utama')

@section('content')
<!-- section 1 -->
<section class="relative w-full h-screen overflow-hidden">
    <!-- Background Video -->
    <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover">
        <source src="{{ asset('asset/video/video_2_2.mp4') }}" type="video/mp4">
    </video>

    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/60 flex items-center justify-center px-6 md:px-12">

        <div class="max-w-4xl text-center md:text-left" data-aos="flip-up">

            <!-- Title -->
            <h1 class="text-white
                       text-3xl sm:text-4xl md:text-6xl lg:text-7xl
                       font-extrabold tracking-widest select-none">
                AIMTOPINDO
            </h1>

            <!-- Description -->
            <p class="mt-4 md:mt-6
                      text-sm sm:text-base md:text-lg lg:text-xl
                      font-semibold text-white leading-relaxed select-none">
                {{ __('app.homeT') }}
            </p>

            <!-- Button -->
            <div class="mt-6 flex justify-center md:justify-start" data-aos="flip-down" data-aos-delay="200">

                <a href="https://youtu.be/T_zbIUO0wBo?si=zr9JyIroGBQ_jhWh" class="inline-flex items-center gap-2
                          px-6 py-3
                          bg-[#00A36A] hover:bg-[#008f5c]
                          rounded-full
                          text-white font-bold text-sm md:text-base
                          transition duration-300">

                    <img src="{{ asset('/asset/icon/information-circle.svg') }}" class="w-5 h-5 select-none"
                        loading="lazy">

                    <span class="select-none">{{ __('app.button1') }}</span>
                </a>

            </div>

        </div>

    </div>
</section>

<!-- section2 -->
<section class="flex justify-center bg-[#00A36A] py-16 px-6 md:px-12">
    <div class="max-w-5xl text-center">

        <!-- Title -->
        <h2 class="font-extrabold
                   text-3xl sm:text-4xl md:text-5xl
                   text-white mb-6 select-none" data-aos="flip-left">
            {{__('app.aboutT')}}
        </h2>

        <!-- Description -->
        <p class="font-medium text-sm sm:text-base md:text-lg text-white leading-relaxed mx-auto max-w-3xl select-none"
            data-aos="flip-right">
            {{__('app.aboutS')}}
        </p>

        <!-- Button -->
        <div class="mt-8 flex justify-center" data-aos="flip-down" data-aos-delay="150">

            <a href="/Tentang/ProfilPerusahaan" class="inline-flex items-center gap-2
                      px-6 py-3
                      bg-white hover:bg-gray-100
                      rounded-full
                      font-bold text-[#00A36A]
                      text-sm md:text-base
                      transition">

                <img src="{{ asset('/asset/icon/information-circle-00A36A.svg') }}" class="w-5 h-5" loading="lazy">

                <span class="select-none">{{ __('app.button1') }}</span>
            </a>
        </div>

    </div>
</section>


<!-- section 3 -->
<section class="bg-white py-12 md:py-16 px-4 sm:px-6 md:px-12">

    <!-- header -->
    <div class="max-w-5xl mx-auto text-center mb-12 md:mb-16">
        <h2
            class="font-extrabold text-3xl sm:text-4xl md:text-5xl
                   text-[#00A36A] mb-6 select-none"
            data-aos="flip-up">
            {{ __('app.HSET') }}
        </h2>

        <p
            class="font-medium text-sm sm:text-base md:text-lg
                   text-[#00A36A] leading-relaxed
                   max-w-3xl mx-auto select-none"
            data-aos="flip-left">
            {{ __('app.HSES') }}
        </p>
    </div>

    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-16">

        {{-- ================= ISO ================= --}}
        <div>
            <h2 class="text-center font-extrabold
                   text-2xl sm:text-3xl md:text-4xl
                   text-[#00A36A] mb-10 select-none"
                data-aos="flip-up">
                {{__('app.isoC')}}
            </h2>

            <div class="relative">
                <div class="swiper isoSwiper py-6">
                    <div class="swiper-wrapper">

                        @foreach ($isoCertificates as $cert)
                        <div class="swiper-slide flex justify-center">
                            <a href="{{ asset($cert['img']) }}"
                                data-fancybox="iso"
                                data-caption="{{ $cert['title'] }}"
                                class="group relative block cursor-zoom-in">

                                <div class="absolute inset-0 bg-gray-200 animate-pulse rounded-xl"></div>

                                <img src="{{ asset($cert['img']) }}"
                                    class="w-[200px] sm:w-[240px] md:w-[300px]
                                           max-w-full
                                           shadow-xl rounded-xl bg-white
                                           opacity-0 transition-all duration-500
                                           group-hover:scale-105"
                                    loading="lazy"
                                    onload="
                                        this.previousElementSibling.classList.add('hidden');
                                        this.classList.remove('opacity-0');
                                    ">

                                <div class="absolute inset-0 bg-black/60 opacity-0
                                            group-hover:opacity-100 transition
                                            flex items-end p-4 rounded-xl">
                                    <p class="text-white text-sm font-semibold">
                                        {{ $cert['title'] }}
                                    </p>
                                </div>

                            </a>
                        </div>
                        @endforeach

                    </div>

                    <div class="swiper-pagination iso-pagination mt-6"></div>
                </div>
            </div>
        </div>


        {{-- ================= HSE ================= --}}
        <div>
            <h2 class="text-center font-extrabold
                   text-2xl sm:text-3xl md:text-4xl
                   text-[#00A36A] mb-10 select-none"
                data-aos="flip-up">
                {{ __('app.HSEP') }}
            </h2>

            <div class="relative">
                <div class="swiper hseSwiper py-6">
                    <div class="swiper-wrapper">

                        @foreach ($hseCertificates as $cert)
                        <div class="swiper-slide flex justify-center">
                            <a href="{{ asset($cert['img']) }}"
                                data-fancybox="hse"
                                data-caption="{{ $cert['title'] }}"
                                class="group relative block cursor-zoom-in">

                                <div class="absolute inset-0 bg-gray-200 animate-pulse rounded-xl"></div>

                                <img src="{{ asset($cert['img']) }}"
                                    class="w-[200px] sm:w-[240px] md:w-[300px]
                                           max-w-full
                                           shadow-xl rounded-xl bg-white
                                           opacity-0 transition-all duration-500
                                           group-hover:scale-105"
                                    loading="lazy"
                                    onload="
                                        this.previousElementSibling.classList.add('hidden');
                                        this.classList.remove('opacity-0');
                                    ">

                                <div class="absolute inset-0 bg-black/60 opacity-0
                                            group-hover:opacity-100 transition
                                            flex items-end p-4 rounded-xl">
                                    <p class="text-white text-sm font-semibold">
                                        {{ $cert['title'] }}
                                    </p>
                                </div>

                            </a>
                        </div>
                        @endforeach

                    </div>

                    <div class="swiper-pagination hse-pagination mt-6"></div>
                </div>
            </div>
        </div>

    </div>

</section>


<!-- SECTION LINGKUP BISNIS -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">

        <!-- TITLE -->
        <div class="text-center mb-14">
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-[#00A36A]" data-aos="fade-down">
                {{__('app.business_area')}}
            </h2>
            <p class="mt-4 text-[#00A36A]/80 font-semibold" data-aos="fade-up">
                {{ __('app.card_business') }}
            </p>
        </div>

        <!-- CARD GRID -->
        <div class="grid gap-8 md:grid-cols-3">

            <!-- CARD 1 -->
            <a href="/lingkupbisnis/Bioteknologi" class="group block rounded-3xl overflow-hidden bg-white shadow-xl
                      hover:-translate-y-2 hover:shadow-2xl
                      transition duration-500" data-aos="flip-left">

                <!-- IMAGE -->
                <div class="relative h-[290px] overflow-hidden">
                    <img src="{{ asset('/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_h2s_removal/bsru-cpp-donggi.jpg') }}"
                        class="w-full h-full object-cover
                                group-hover:scale-110 transition duration-700" loading="lazy">
                    <div class="absolute inset-0 bg-black/40"></div>
                </div>

                <!-- CONTENT -->
                <div class="p-6">
                    <h3 class="text-xl font-extrabold text-[#00A36A] mb-2 select-none">
                        {{__('app.title')}}
                    </h3>
                    <p class="text-sm font-medium text-gray-600 select-none">
                        {{__('app.card_bio')}}
                    </p>
                </div>
            </a>

            <!-- CARD 2 -->
            <a href="/lingkupbisnis/NonChemicalProcessingTechnology" class="group block rounded-3xl overflow-hidden bg-white shadow-xl
                      hover:-translate-y-2 hover:shadow-2xl
                      transition duration-500" data-aos="flip-left">

                <div class="relative h-[290px] overflow-hidden">
                    <img src="{{ asset('/asset/Galeri/Lingkup_Bisnis/NonChemicalTeknologi/activated_carbon_production/activated-carbon-replacement.jpg') }}"
                        class="w-full h-full object-cover
                                group-hover:scale-110 transition duration-700" loading="lazy">
                    <div class="absolute inset-0 bg-black/40"></div>
                </div>

                <div class="p-6">
                    <h3 class="text-xl font-extrabold text-[#00A36A] mb-2 select-none">
                        {{__('app.hero_title')}}
                    </h3>
                    <p class="text-sm font-medium text-gray-600 select-none">
                        {{__('app.card_non')}}
                    </p>
                </div>
            </a>

            <!-- CARD 3 -->
            <a href="/lingkupbisnis/GasOilService" class="group block rounded-3xl overflow-hidden bg-white shadow-xl
                      hover:-translate-y-2 hover:shadow-2xl
                      transition duration-500" data-aos="flip-left">

                <div class="relative h-[290px] overflow-hidden">
                    <img src="{{ asset('/asset/galeri/lingkup_bisnis/OilGasService/plantturnarroundservicemechanicalcleaning/cpp-donggi2.jpg') }}"
                        class="w-full h-full object-cover
                                group-hover:scale-110 transition duration-700" loading="lazy">
                    <div class="absolute inset-0 bg-black/40"></div>
                </div>

                <div class="p-6">
                    <h3 class="text-xl font-extrabold text-[#00A36A] mb-2">
                        {{__('app.ghero_title')}}
                    </h3>
                    <p class="text-sm font-medium text-gray-600">
                        {{__('app.card_gas')}}
                    </p>
                </div>
            </a>

        </div>
    </div>
</section>

<!-- section 4  -->
<section class="py-16 bg-[#00A36A] overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Title -->
        <h2 class="text-white font-extrabold
                   text-2xl sm:text-3xl md:text-4xl
                   mb-12 text-center select-none" data-aos="fade-left" data-aos-delay="200">
            {{__('app.Work')}}
        </h2>

        <!-- ===== Slider 1 ===== -->
        <div class="swiper partnerSwiper1 mb-6">
            <div class="swiper-wrapper">
                @foreach ($partners1 as $partner1)
                <div class="swiper-slide flex justify-center">
                    <div class="bg-white rounded-2xl
                                w-[180px] sm:w-[200px]
                                h-[120px] sm:h-[130px]
                                flex flex-col items-center justify-center
                                shadow-md">

                        <img src="{{ asset($partner1['logo']) }}" class="max-w-[120px] max-h-[60px] object-contain"
                            loading="lazy">

                        <p class="mt-2 text-[10px] sm:text-[11px]
                                  font-semibold text-gray-600
                                  text-center uppercase">
                            {{ $partner1['name'] }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- ===== Slider 2 (Reverse) ===== -->
        <div class="swiper partnerSwiper2">
            <div class="swiper-wrapper">
                @foreach ($partners2 as $partner2)

                <div class="swiper-slide flex justify-center">
                    <div class="bg-white rounded-2xl
                                w-[180px] sm:w-[200px]
                                h-[120px] sm:h-[130px]
                                flex flex-col items-center justify-center
                                shadow-md">

                        <img src="{{ asset($partner2['logo']) }}" class="max-w-[120px] max-h-[60px] object-contain"
                            loading="lazy">

                        <p class="mt-2 text-[10px] sm:text-[11px]
                                  font-semibold text-gray-600
                                  text-center uppercase">
                            {{ $partner2['name'] }}
                        </p>
                    </div>
                </div>


                @endforeach
            </div>
        </div>

        <!-- Divider -->
        <div class="flex justify-center mt-14">
            <div class="w-1/2 h-1 bg-white rounded-full"></div>
        </div>

    </div>
</section>
<script>
    function certificatePreview() {
        return {
            isOpen: false,
            current: 0,
            images: [
                "{{ asset('/asset/sertifikat/ISO-9001-2015-n.jpg') }}",
                "{{ asset('/asset/sertifikat/ISO-9001-2015.jpg') }}",
                "{{ asset('/asset/sertifikat/ISO-14001-2015-n.jpg') }}",
                "{{ asset('/asset/sertifikat/ISO-14001-2015.jpg') }}",
                "{{ asset('/asset/sertifikat/ISO-45001-2018.jpg') }}",
                "{{ asset('/asset/sertifikat/OHSAS-18001-2007.jpg') }}"
            ],

            open(index) {
                this.current = index;
                this.isOpen = true;
                document.body.classList.add('overflow-hidden');
            },

            close() {
                this.isOpen = false;
                document.body.classList.remove('overflow-hidden');
            },

            next() {
                this.current = (this.current + 1) % this.images.length;
            },

            prev() {
                this.current = (this.current - 1 + this.images.length) % this.images.length;
            }
        }
    }
</script>

@endsection
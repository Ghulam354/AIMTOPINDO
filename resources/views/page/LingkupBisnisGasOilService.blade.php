@extends("layout.layout")

@section('title', 'Lingkup Bisnis')

@section('content')

<!-- HERO -->
<section class="relative w-full h-[220px] md:h-[300px] ">
    <img src="{{ asset('asset/Galeri/Lingkup_Bisnis/OilGasService/drilingwastewatertreatment/drilling-waste-water-treatment3.jpg') }}"
        class="absolute inset-0 w-full h-full object-cover object-[50%_65%]" alt="Oil & Gas Service">

    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-4 md:px-10">
        <p class="text-xs md:text-sm font-semibold text-white uppercase tracking-widest" data-aos="fade-down">
            {{ __('app.business_area') }}
        </p>
        <h1 class="text-3xl md:text-5xl font-bold text-white mt-2" data-aos="fade-left">
            {{__('app.ghero_title')}}
        </h1>
    </div>
</section>

<!-- DESKRIPSI -->
<div class="px-4 md:px-8 mt-6">
    <div class="bg-[#00A36A] p-4 md:p-6 rounded-lg">
        <p class="text-base md:text-xl font-medium leading-relaxed text-white" >
            {{ __('app.gdesc') }}
        </p>
    </div>
</div>

<!-- TAB -->
<div x-data="{ tab: 'Driling_Waste_Water_Treatment' }" class="px-4 md:px-8 mt-8">

    <!-- TAB BUTTON -->
    @php
    $tabs = [
    'Driling_Waste_Water_Treatment' => __('app.gtab1_title'),
    'Mobile_Destanation_Plant' => __('app.gtab2_title'),
    'Plant_Turn_Around_Service' => __('app.gtab3_title'),
    'Filtration_service' => __('app.gtab4_title'),
    'Engineering_Procurement_Construction' => __('app.gtab5_title'),
    ];
    @endphp

    <div class="w-full mb-6">

        <!-- TAB AREA (SCROLLABLE, SCROLLBAR HIDDEN) -->
        <div class="bg-white px-4 pt-3 overflow-x-auto ">
            <div class="flex gap-8 min-w-max">

                @foreach ($tabs as $key => $label)
                <button @click="tab = '{{ $key }}'" :class="tab === '{{ $key }}'
                    ? 'bg-[#2F5F42] text-white'
                    : 'text-[#00A36A] hover:text-[#2F5F42]'" class="px-6 py-2 text-sm md:text-base font-bold
                       rounded-lg whitespace-nowrap transition-all duration-300">
                    {{ $label }}
                </button>
                @endforeach

            </div>
        </div>

    </div>


    <!-- ========= TAB CONTENT TEMPLATE ========= -->

    <!-- TAB 1 -->
    <div x-show="tab === 'Driling_Waste_Water_Treatment'" x-transition>
        <div class="bg-[#00A36A] rounded-3xl my-5 p-5 md:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <!-- SWIPER -->
                <div class="swiper mySwiperDrilling w-full relative">

                    <div class="swiper-wrapper">
                        @foreach ($drillingwastewatertreatment as $dw)
                        <div class="swiper-slide flex justify-center">
                            <div class="group relative w-full max-w-[650px] overflow-hidden rounded-2xl shadow-md">
                                <img src="{{ asset($dw['img']) }}"
                                    class="w-full h-[400px] object-cover transition-transform duration-500 group-hover:scale-110"
                                    alt="{{ __($dw['title_key'] ?? 'app.default_title') }}"
                                    loading="lazy">

                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center px-6 text-center">
                                    <h4 class="text-white text-lg font-semibold">
                                        {{ __($dw['title_key'] ?? 'app.default_title') }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="swiper-button-next text-[#00a36a]"></div>
                    <div class="swiper-button-prev text-[#00a36a]"></div>
                </div>
                <!-- TEXT -->
                <div class="text-white">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4" data-aos="fade-down">
                        {{__('app.gtab1_title')}}
                    </h3>
                    <p class="text-base sm:text-lg md:text-xl font-medium mb-4" data-aos="fade-left">
                        {{__('app.gtab1_sub')}}
                    </p>
                    <p class="text-base sm:text-lg md:text-xl font-medium leading-relaxed" data-aos="fade-left"
                        data-aos-delay="200">
                        {{__('app.gtab1_desc')}}
                    </p>
                </div>

            </div>
        </div>
    </div>

    <!-- TAB 2 -->
    <div x-show="tab === 'Mobile_Destanation_Plant'" x-transition>
        <div class="bg-[#00A36A] rounded-3xl my-5 p-5 md:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <div class="swiper mySwiperDesalination w-full relative">
                    <div class="swiper-wrapper">
                        @foreach ($mobiledesalinationplant as $md)
                        <div class="swiper-slide flex justify-center">
                            <div class="group relative w-full max-w-[650px] overflow-hidden rounded-2xl shadow-md">
                                <img src="{{ asset($md['img']) }}"
                                    class="w-full h-[400px] object-cover transition-transform duration-500 group-hover:scale-110"
                                    alt="{{ __($md['title_key'] ?? 'app.default_title') }}"
                                    loading="lazy">

                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center px-6 text-center">
                                    <h4 class="text-white text-lg font-semibold">
                                        {{ __($md['title_key'] ?? 'app.default_title') }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="swiper-button-next text-[#00a36a]"></div>
                    <div class="swiper-button-prev text-[#00a36a]"></div>
                </div>

                <div class="text-white">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4" data-aos="fade-down">
                        {{__('app.gtab2_title')}}
                    </h3>
                    <p class="text-base sm:text-lg md:text-xl font-medium mb-4" data-aos="fade-left">
                        {{__('app.gtab2_sub')}}
                    </p>
                    <p class="text-base sm:text-lg md:text-xl font-medium leading-relaxed" data-aos="fade-left">
                        {{__('app.gtab2_desc')}}
                    </p>
                </div>

            </div>
        </div>
    </div>

    <!-- TAB 3 -->
    <div x-show="tab === 'Plant_Turn_Around_Service'" x-transition>
        <div class="bg-[#00A36A] rounded-3xl my-5 p-5 md:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <div class="swiper mySwiperPlant w-full relative">
                    <div class="swiper-wrapper">
                        @foreach ($plantturnaround as $pta)
                        <div class="swiper-slide flex justify-center">
                            <div class="group relative w-full max-w-[650px] overflow-hidden rounded-2xl shadow-md">
                                <img src="{{ asset($pta['img']) }}"
                                    class="w-full h-[400px] object-cover transition-transform duration-500 group-hover:scale-110"
                                    alt="{{ __($pta['title_key'] ?? 'app.default_title') }}"
                                    loading="lazy">

                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center px-6 text-center">
                                    <h4 class="text-white text-lg font-semibold">
                                        {{ __($pta['title_key'] ?? 'app.default_title') }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="swiper-button-next text-[#00a36a]"></div>
                    <div class="swiper-button-prev text-[#00a36a]"></div>
                </div>

                <div class="text-white">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4" data-aos="fade-down">
                        {{__('app.gtab3_title')}}
                    </h3>
                    <p class="text-base sm:text-lg md:text-xl font-medium mb-4" data-aos="fade-left">
                        {{__('app.gtab3_desc')}}
                    </p>
                </div>

            </div>
        </div>
    </div>

    <!-- TAB 4 -->
    <div x-show="tab === 'Filtration_service'" x-transition>
        <div class="bg-[#00A36A] rounded-3xl my-5 p-5 md:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <div class="swiper mySwiperFiltration w-full relative">
                    <div class="swiper-wrapper">
                        @foreach ($filtrationservice as $fs)
                        <div class="swiper-slide flex justify-center">
                            <div class="group relative w-full max-w-[650px] overflow-hidden rounded-2xl shadow-md">
                                <img src="{{ asset($fs['img']) }}"
                                    class="w-full h-[400px] object-cover transition-transform duration-500 group-hover:scale-110"
                                    alt="{{ __($fs['title_key'] ?? 'app.default_title') }}"
                                    loading="lazy">

                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center px-6 text-center">
                                    <h4 class="text-white text-lg font-semibold">
                                        {{ __($fs['title_key'] ?? 'app.default_title') }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="swiper-button-next text-[#00a36a]"></div>
                    <div class="swiper-button-prev text-[#00a36a]"></div>
                </div>

                <div class="text-white">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4" data-aos="fade-down">
                        {{__('app.gtab4_title')}}
                    </h3>
                    <p class="text-base sm:text-lg md:text-xl font-medium mb-4" data-aos="fade-left">
                        {{__('app.gtab4_desc')}}
                    </p>
                </div>

            </div>
        </div>
    </div>

    <!-- TAB 5 -->
    <div x-show="tab === 'Engineering_Procurement_Construction'" x-transition>
        <div class="bg-[#00A36A] rounded-3xl my-5 p-5 md:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <div class="swiper mySwiperEngineering w-full relative">

                    <div class="swiper-wrapper">
                        @foreach ($engineeringprocurement as $ep)
                        <div class="swiper-slide flex justify-center">
                            <div class="group relative w-full max-w-[650px] overflow-hidden rounded-2xl shadow-md">

                                <!-- IMAGE -->
                                <img src="{{ asset($ep['img']) }}"
                                    class="w-full h-[400px] object-cover transition-transform duration-500 group-hover:scale-110"
                                    alt="{{ __($ep['title_key'] ?? 'app.default_title') }}"
                                    loading="lazy">

                                <!-- HOVER TITLE -->
                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center px-6 text-center">
                                    <h4 class="text-white text-lg font-semibold">
                                        {{ __($ep['title_key'] ?? 'app.default_title') }}
                                    </h4>
                                </div>

                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Navigation -->
                    <div class="swiper-button-next text-[#00a36a]"></div>
                    <div class="swiper-button-prev text-[#00a36a]"></div>

                </div>

                <div class="text-white">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4" data-aos="fade-down">
                        {{__('app.gtab5_title')}}
                    </h3>
                    <p class="text-base sm:text-lg md:text-xl font-medium mb-4" data-aos="fade-left">
                        {{__('app.gtab5_desc')}}
                    </p>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
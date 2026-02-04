@extends("layout.layout")

@section('title', 'Lingkup Bisnis')

@section('content')

<!-- HERO -->
<section class="relative w-full h-[220px] md:h-[300px] overflow-hidden">
    <img
        src="{{ asset('/asset/galeri/lingkup_bisnis/oil&gasservice/drilingwastewatertreatment/drilling-waste-water-treatment3.jpg') }}"
        class="absolute inset-0 w-full h-full object-cover object-[50%_65%]"
        alt="Oil & Gas Service">

    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-4 md:px-10">
        <p class="text-xs md:text-sm font-semibold text-white uppercase tracking-widest" data-aos="fade-down">
            {{ __('app.ghero_sub') }}
        </p>
        <h1 class="text-3xl md:text-5xl font-bold text-white mt-2" data-aos="fade-left">
            {{__('app.ghero_title')}}
        </h1>
    </div>
</section>

<!-- DESKRIPSI -->
<div class="px-4 md:px-8 mt-6">
    <div class="bg-[#00A36A] p-4 md:p-6 rounded-lg">
        <p class="text-base md:text-xl font-semibold leading-relaxed text-white" data-aos="fade-left">
            {{ __('app.gdesc') }}
        </p>
    </div>
</div>

<!-- TAB -->
<div x-data="{ tab: 'Driling_Waste_Water_Treatment' }" class="px-4 md:px-8 mt-8">

    <!-- TAB BUTTON -->
    <div class="flex gap-3 mb-6 overflow-x-auto pb-2 scrollbar-hide">
        @php
        $tabs = [
        'Driling_Waste_Water_Treatment' => __('app.gtab1'),
        'Mobile_Destanation_Plant' => __('app.gtab2'),
        'Plant_Turn_Around_Service' => __('app.gtab3'),
        'Filtration_service' => __('app.gtab4'),
        'Engineering_Procurement_Construction' => __('app.gtab5'),
        ];
        @endphp

        @foreach ($tabs as $key => $label)
        <button
            @click="tab = '{{ $key }}'"
            :class="tab === '{{ $key }}'
                ? 'bg-[#2F5F42] text-white'
                : 'bg-white text-[#00A36A]'"
            class="px-5 py-2 font-bold rounded-3xl whitespace-nowrap transition">
            {{ $label }}
        </button>
        @endforeach
    </div>

    <!-- ========= TAB CONTENT TEMPLATE ========= -->

    <!-- TAB 1 -->
    <div x-show="tab === 'Driling_Waste_Water_Treatment'" x-transition>
        <div class="bg-[#00A36A] rounded-3xl my-5 p-5 md:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <!-- SWIPER -->
                <div class="swiper mySwiper3 w-full">
                    <div class="swiper-wrapper">
                        @foreach ($drillingwastewatertreatment as $dw)
                        <div class="swiper-slide flex justify-center">
                            <div class="w-full max-w-[320px] sm:max-w-[400px] md:max-w-[450px] lg:max-w-[500px] aspect-square overflow-hidden rounded-3xl">
                                <img src="{{ asset($dw['img']) }}" class="w-full h-full object-cover"
                                loading="lazy">
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="swiper-scrollbar mt-4"></div>
                </div>

                <!-- TEXT -->
                <div class="text-white">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4" data-aos="fade-down">
                        {{__('app.gtab1_title')}}
                    </h3>
                    <p class="text-base sm:text-lg md:text-xl font-semibold mb-4" data-aos="fade-up">
                        {{__('app.gtab1_sub')}}
                    </p>
                    <p class="text-base sm:text-lg md:text-xl font-semibold leading-relaxed" data-aos="fade-up" data-aos-delay="200">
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

                <div class="swiper mySwiper3 w-full">
                    <div class="swiper-wrapper">
                        @foreach ($mobiledesalinationplant as $md)
                        <div class="swiper-slide flex justify-center">
                            <div class="w-full max-w-[450px] aspect-square overflow-hidden rounded-3xl">
                                <img src="{{ asset($md['img']) }}" class="w-full h-full object-cover"
                                loading="lazy">
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="swiper-scrollbar mt-4"></div>
                </div>

                <div class="text-white">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4" data-aos="fade-down">
                        {{__('app.gtab2_title')}}
                    </h3>
                    <p class="text-base sm:text-lg md:text-xl font-semibold mb-4" data-aos="fade-up">
                        {{__('app.gtab2_sub')}}
                    </p>
                    <p class="text-base sm:text-lg md:text-xl font-semibold leading-relaxed" data-aos="fade-down">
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

                <div class="swiper mySwiper3 w-full">
                    <div class="swiper-wrapper">
                        @foreach ($plantturnaround as $pta)
                        <div class="swiper-slide flex justify-center">
                            <div class="w-full max-w-[450px] aspect-square overflow-hidden rounded-3xl">
                                <img src="{{ asset($pta['img']) }}" class="w-full h-full object-cover"
                                loading="lazy">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="text-white">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4" data-aos="fade-down">
                        {{__('app.gtab3_title')}}
                    </h3>
                    <p class="text-base sm:text-lg md:text-xl font-semibold mb-4" data-aos="fade-up">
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

                <div class="swiper mySwiper3 w-full">
                    <div class="swiper-wrapper">
                        @foreach ($filtrationservice as $fs)
                        <div class="swiper-slide flex justify-center">
                            <div class="w-full max-w-[450px] aspect-square overflow-hidden rounded-3xl">
                                <img src="{{ asset($fs['img']) }}" class="w-full h-full object-cover"
                                loading="lazy">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="text-white">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4" data-aos="fade-down">
                        {{__('app.gtab4_title')}}
                    </h3>
                    <p class="text-base sm:text-lg md:text-xl font-semibold mb-4" data-aos="fade-up">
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

                <div class="swiper mySwiper3 w-full">
                    <div class="swiper-wrapper">
                        @foreach ($engineeringprocurement as $ep)
                        <div class="swiper-slide flex justify-center">
                            <div class="w-full max-w-[450px] aspect-square overflow-hidden rounded-3xl">
                                <img src="{{ asset($ep['img']) }}" class="w-full h-full object-cover"
                                loading="lazy">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="text-white">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-4" data-aos="fade-down">
                        {{__('app.gtab5_title')}}
                    </h3>
                    <p class="text-base sm:text-lg md:text-xl font-semibold mb-4" data-aos="fade-up">
                        {{__('app.gtab5_desc')}}
                    </p>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
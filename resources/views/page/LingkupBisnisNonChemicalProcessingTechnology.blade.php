@extends("layout.layout")

@section('title', 'Lingkup Bisnis')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative w-full h-[220px] md:h-[300px] overflow-hidden">
    <img
        src="{{ asset('/asset/galeri/lingkup_bisnis/nonchemicaltechnology/co2_removal/co2-removal-psa.jpg') }}"
        class="absolute inset-0 w-full h-full object-cover object-[50%_70%]"
        alt="Non Chemical Processing">

    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-10">
        <p class="text-xs md:text-sm font-semibold text-white uppercase tracking-widest" data-aos="fade-down">
            {{ __('app.hero_sub') }}
        </p>
        <h1 class="text-3xl md:text-5xl font-bold text-white mt-2" data-aos="fade-left">
            {{ __('app.hero_title') }}
        </h1>
    </div>
</section>

<!-- ================= DESKRIPSI ================= -->
<div class="px-4 md:px-8 mt-6">
    <div class="bg-[#00A36A] p-5 md:p-6 rounded-xl">
        <p class="text-base md:text-xl font-semibold leading-relaxed text-white" data-aos="fade-left">
            {{ __('app.desc') }}
        </p>
    </div>
</div>

<!-- ================= TAB SECTION ================= -->
<div x-data="{ tab: 'Activated_Carbon_production' }" class="px-4 md:px-8 mt-8">

    <!-- TAB BUTTON -->
    <div class="flex gap-3 mb-5 overflow-x-auto pb-2 scrollbar-hide">
        <button
            @click="tab = 'Activated_Carbon_production'"
            :class="tab === 'Activated_Carbon_production'
                ? 'bg-[#2F5F42] text-white'
                : 'bg-white text-[#00A36A]'"
            class="px-4 md:px-5 py-2 text-sm md:text-base font-bold rounded-3xl whitespace-nowrap transition">
            {{ __('app.tab1') }}
        </button>

        <button
            @click="tab = 'CO₂_Removal'"
            :class="tab === 'CO₂_Removal'
                ? 'bg-[#2F5F42] text-white'
                : 'bg-white text-[#00A36A]'"
            class="px-4 md:px-5 py-2 text-sm md:text-base font-bold rounded-3xl whitespace-nowrap transition">
            {{ __('app.tab2') }}
        </button>

        <button
            @click="tab = 'Carbon_Capture_&_Utilization'"
            :class="tab === 'Carbon_Capture_&_Utilization'
                ? 'bg-[#2F5F42] text-white'
                : 'bg-white text-[#00A36A]'"
            class="px-4 md:px-5 py-2 text-sm md:text-base font-bold rounded-3xl whitespace-nowrap transition">
            {{ __('app.tab3') }}
        </button>
    </div>

    <!-- ================= TAB 1 ================= -->
    <div x-show="tab === 'Activated_Carbon_production'" x-transition>
        <div class="bg-[#00A36A] rounded-3xl my-6 p-6 md:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <!-- SWIPER -->
                <div class="swiper mySwiper3 w-full">
                    <div class="swiper-wrapper">
                        @foreach ($activatedcarbonproduction as $ac)
                        <div class="swiper-slide flex justify-center">
                            <div class="w-full max-w-[500px] aspect-square md:h-[500px] rounded-3xl overflow-hidden">
                                <img
                                    src="{{ asset($ac['img']) }}"
                                    class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                                    alt="Activated Carbon"
                                    loading="lazy">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- TEXT -->
                <div class="text-white">
                    <h3 class="text-3xl md:text-5xl font-bold mb-4 md:mb-6" data-aos="fade-down">
                        {{ __('app.tab1') }}
                    </h3>
                    <p class="text-base md:text-2xl font-semibold leading-relaxed mb-4" data-aos="fade-up">
                        {{__('app.tab1_sub')}}
                    </p>
                    <p class="text-base md:text-2xl font-semibold leading-relaxed" data-aos="fade-down">
                        {{__('app.tab1_desc')}}
                    </p>
                </div>

            </div>
        </div>
    </div>

    <!-- ================= TAB 2 ================= -->
    <div x-show="tab === 'CO₂_Removal'" x-transition>
        <div class="bg-[#00A36A] rounded-3xl my-6 p-6 md:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <div class="swiper mySwiper3 w-full">
                    <div class="swiper-wrapper">
                        @foreach ($co2removal as $co)
                        <div class="swiper-slide flex justify-center">
                            <div class="w-full max-w-[500px] aspect-square md:h-[500px] rounded-3xl overflow-hidden">
                                <img
                                    src="{{ asset($co['img']) }}"
                                    class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                                    alt="CO2 Removal"
                                    loading="lazy">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="text-white">
                    <h3 class="text-3xl md:text-5xl font-bold mb-4 md:mb-6" data-aos="fade-down">
                        {{ __('app.tab2') }}
                    </h3>
                    <p class="text-base md:text-2xl font-semibold leading-relaxed mb-4" data-aos="fade-left">
                        {{__('app.tab2_sub')}}
                    </p>
                    <p class="text-base md:text-2xl font-semibold leading-relaxed" data-aos="fade-down">
                        {{__('app.tab2_desc')}}
                    </p>
                </div>

            </div>
        </div>
    </div>

    <!-- ================= TAB 3 ================= -->
    <div x-show="tab === 'Carbon_Capture_&_Utilization'" x-transition>
        <div class="bg-[#00A36A] rounded-3xl my-6 p-6 md:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <div class="swiper mySwiper3 w-full">
                    <div class="swiper-wrapper">
                        @foreach ($carboncapture as $cb)
                        <div class="swiper-slide flex justify-center">
                            <div class="w-full max-w-[500px] aspect-square md:h-[500px] rounded-3xl overflow-hidden">
                                <img
                                    src="{{ asset($cb['img']) }}"
                                    class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                                    alt="Carbon Capture"
                                    loading="lazy">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="text-white">
                    <h3 class="text-3xl md:text-5xl font-bold mb-4 md:mb-6" data-aos="fade-down">
                        {{ __('app.tab3') }}
                    </h3>
                    <p class="text-base md:text-2xl font-semibold leading-relaxed mb-4" data-aos="fade-left">
                        {{__('app.tab3_sub')}}
                    </p>
                    <p class="text-base md:text-2xl font-semibold leading-relaxed" data-aos="fade-down">
                        {{__('app.tab3_desc')}}

                    </p>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
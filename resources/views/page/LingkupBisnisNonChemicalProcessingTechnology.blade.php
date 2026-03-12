@extends("layout.layout")

@section('title', 'Lingkup Bisnis')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative w-full h-[220px] md:h-[300px] overflow-hidden">
    <img src="{{ asset('asset/Galeri/Lingkup_Bisnis/NonChemicalTeknologi/co2_removal/co2-removal-psa.jpg') }}"
        class="absolute inset-0 w-full h-full object-cover object-[50%_70%]" alt="Non Chemical Processing">

    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-10">
        <p class="text-xs md:text-sm font-bold text-white uppercase tracking-widest" data-aos="fade-down">
            {{ __('app.business_area') }}
        </p>
        <h1 class="text-3xl md:text-5xl font-semibold text-white mt-2" data-aos="fade-left">
            {{ __('app.hero_title') }}
        </h1>
    </div>
</section>

<!-- ================= DESKRIPSI ================= -->
<div class="px-4 md:px-8 mt-6">
    <div class="bg-[#00A36A] p-5 md:p-6 rounded-xl">
        <p class="text-base md:text-xl font-medium leading-relaxed text-white" data-aos="fade-left">
            {{ __('app.desc') }}
        </p>
    </div>
</div>

<!-- ================= TAB SECTION ================= -->
<div x-data="{ tab: 'Activated_Carbon_production' }" class="px-4 md:px-8 mt-8">

    <div class="w-full mb-6">
        <!-- TAB PUTIH -->
        <div class="bg-white px-4 pt-3 overflow-x-auto scrollbar-hide">
            <div class="flex gap-8 min-w-max">

                <button @click="tab = 'Activated_Carbon_production'" :class="tab === 'Activated_Carbon_production'
                    ? 'bg-[#2F5F42] text-white'
                    : 'text-[#00A36A] hover:text-[#2F5F42]'" class="px-6 py-2 text-sm md:text-base font-bold
                       rounded-t-lg whitespace-nowrap transition-all duration-300">
                    {{ __('app.tab1') }}
                </button>

                <button @click="tab = 'CO₂_Removal'" :class="tab === 'CO₂_Removal'
                    ? 'bg-[#2F5F42] text-white'
                    : 'text-[#00A36A] hover:text-[#2F5F42]'" class="px-6 py-2 text-sm md:text-base font-bold
                       rounded-t-lg whitespace-nowrap transition-all duration-300">
                    {{ __('app.tab2') }}
                </button>

                <button @click="tab = 'Carbon_Capture_&_Utilization'" :class="tab === 'Carbon_Capture_&_Utilization'
                    ? 'bg-[#2F5F42] text-white'
                    : 'text-[#00A36A] hover:text-[#2F5F42]'" class="px-6 py-2 text-sm md:text-base font-bold
                       rounded-t-lg whitespace-nowrap transition-all duration-300">
                    {{ __('app.tab3') }}
                </button>

            </div>
        </div>
    </div>

    <!-- ================= TAB 1 ================= -->
    <div x-show="tab === 'Activated_Carbon_production'" x-transition>
        <div class="bg-[#00A36A] rounded-3xl my-6 p-6 md:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 lg:gap-12 items-center">

                <!-- SWIPER -->
                <div class="swiper mySwiperCarbon w-full overflow-hidden relative">

                    <div class="swiper-wrapper">
                        @foreach ($activatedcarbonproduction as $ac)
                        <div class="swiper-slide flex justify-center">

                            <div class="group relative w-full max-w-[650px] overflow-hidden rounded-2xl shadow-md">

                                <!-- IMAGE -->
                                <img src="{{ asset($ac['img']) }}"
                                    class="w-full h-[400px] object-cover transition-transform duration-500 group-hover:scale-110"
                                    alt="{{ __($ac['title_key'] ?? 'app.default_title') }}"
                                    loading="lazy">

                                <!-- HOVER TITLE -->
                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center px-6 text-center">
                                    <h4 class="text-white text-lg md:text-2xl font-bold">
                                        {{ __($ac['title_key'] ?? 'app.default_title') }}
                                    </h4>
                                </div>

                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="swiper-pagination"></div>

                    <!-- Navigation -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>

                </div>

                <!-- TEXT -->
                <div class="text-white">
                    <h3 class="text-3xl md:text-5xl font-bold mb-4 md:mb-6" data-aos="fade-down">
                        {{ __('app.tab1') }}
                    </h3>
                    <p class="text-base md:text-2xl font-medium leading-relaxed mb-4" data-aos="fade-left">
                        {{__('app.tab1_sub')}}
                    </p>
                    <p class="text-base md:text-2xl font-medium leading-relaxed" data-aos="fade-left">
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

                <div class="swiper mySwiperCO w-full">
                    <div class="swiper-wrapper">
                        @foreach ($co2removal as $co)
                        <div class="swiper-slide flex justify-center">

                            <div
                                class="group relative w-full max-w-[650px] overflow-hidden rounded-2xl shadow-md">
                                <!-- IMAGE -->
                                <img src="{{ asset($co['img']) }}"
                                    class="w-full h-[400px] object-cover transition-transform duration-500 group-hover:scale-110"
                                    alt="{{ __($co['title_key'] ?? 'app.default_title') }}" loading="lazy">
                                <!-- HOVER TITLE -->
                                <div
                                    class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center px-6 text-center">
                                    <h4 class="text-white text-lg md:text-2xl font-bold">
                                        {{ __($co['title_key'] ?? 'app.default_title') }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <!-- Navigation -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>

                <div class="text-white">
                    <h3 class="text-3xl md:text-5xl font-bold mb-4 md:mb-6" data-aos="fade-down">
                        {{ __('app.tab2') }}
                    </h3>
                    <p class="text-base md:text-2xl font-medium leading-relaxed mb-4" data-aos="fade-left">
                        {{__('app.tab2_sub')}}
                    </p>
                    <p class="text-base md:text-2xl font-medium leading-relaxed" data-aos="fade-left">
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

                            <div
                                class="group relative w-full max-w-[650px] overflow-hidden rounded-2xl shadow-md">
                                <!-- IMAGE -->
                                <img src="{{ asset($cb['img']) }}"
                                    class="w-full h-[400px] object-cover transition-transform duration-500 group-hover:scale-110"
                                    alt="{{ __($cb['title_key'] ?? 'app.default_title') }}" loading="lazy">
                                <!-- HOVER TITLE -->
                                <div
                                    class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center px-6 text-center">
                                    <h4 class="text-white text-lg md:text-2xl font-bold">
                                        {{ __($cb['title_key'] ?? 'app.default_title') }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="text-white">
                    <h3 class="text-3xl md:text-5xl font-bold mb-4 md:mb-6" data-aos="fade-down">
                        {{ __('app.tab3') }}
                    </h3>
                    <p class="text-base md:text-2xl font-medium leading-relaxed mb-4" data-aos="fade-left">
                        {{__('app.tab3_sub')}}
                    </p>
                    <p class="text-base md:text-2xl font-medium leading-relaxed" data-aos="fade-left">
                        {{__('app.tab3_desc')}}

                    </p>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
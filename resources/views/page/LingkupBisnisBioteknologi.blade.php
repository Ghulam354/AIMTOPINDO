@extends("layout.layout")

@section('title', __('app.title'))

@section('content')

<!-- ================= HERO ================= -->
<section class="relative w-full h-[220px] md:h-[300px] overflow-hidden">
    <img src="{{ asset('asset/galeri/lingkup_bisnis/Bioteknologi/microbial_water_treatment/wtp-menggung-pertamina-ep.jpg') }}"
        class="absolute inset-0 w-full h-full object-cover object-[50%_70%]" alt="Bioteknologi">

    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-10">
        <p class="text-xs md:text-sm font-semibold text-white uppercase tracking-widest" data-aos="fade-down">
            {{ __('app.business_area') }}
        </p>
        <h1 class="text-3xl md:text-5xl font-bold text-white mt-2" data-aos="fade-left">
            {{ __('app.title') }}
        </h1>
    </div>
</section>

<!-- ================= DESKRIPSI ================= -->
<div class="px-4 md:px-8 mt-6">
    <div class="bg-[#00A36A] p-5 md:p-6 rounded-xl">
        <p class="text-base md:text-xl font-medium leading-relaxed text-white">
            {{ __('app.ndesc') }}
        </p>
    </div>
</div>

<!-- ================= TAB ================= -->
<div x-data="{ tab: 'tab_h2s' }" class="px-4 md:px-8 mt-10">

    @php
    $tabs = [
    'tab_h2s' => __('app.tab_h2s'),
    'tab_meor' => __('app.tab_meor'),
    'tab_mwt' => __('app.tab_mwt'),
    'tab_biof' => __('app.tab_biof'),
    'tab_biogas'=> __('app.tab_biogas'),
    ];

    $contents = [
    'tab_h2s' => $microbialremovalh2s,
    'tab_meor' => $microbialenchancedoilrecovery,
    'tab_mwt' => $microbialwatertreatment,
    'tab_biof' => $biofertilizer,
    'tab_biogas'=> $pemurnianbiogas,
    ];
    @endphp

    <div class="w-full">

        <!-- TAB AREA -->
        <div class="bg-white px-4 pt-3">
            <div class="flex gap-8 overflow-x-auto scrollbar-hide">

                @foreach($tabs as $key => $label)
                <button
                    @click="tab='{{ $key }}'"
                    :class="tab==='{{ $key }}'
                    ? 'bg-[#2F5F42] text-white'
                    : 'text-[#00A36A] hover:text-[#2F5F42]'"
                    class="relative px-6 py-2 text-sm md:text-base font-bold whitespace-nowrap
                       rounded-t-lg transition-all duration-300">
                    {{ $label }}
                </button>
                @endforeach

            </div>
        </div>

    </div>


    <!-- TAB CONTENT -->
    @foreach($contents as $key => $images)
    <div x-show="tab === '{{ $key }}'" x-transition>
        <div class="bg-[#00A36A] my-6 p-6 md:p-10 rounded-xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-12 items-center">

                <div class="swiper mySwiperImages w-full relative">

                    <div class="swiper-wrapper">
                        @foreach ($images as $item)
                        <div class="swiper-slide flex justify-center">
                            <div class="group relative w-full max-w-[650px] overflow-hidden rounded-2xl shadow-md">

                                <!-- IMAGE -->
                                <img src="{{ asset($item['img']) }}"
                                    alt="{{ __($item['title_key'] ?? 'app.default_title') }}"
                                    class="w-full h-[400px] object-cover transition-transform duration-500 group-hover:scale-110">

                                <!-- OVERLAY -->
                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center px-6 text-center">
                                    <h4 class="text-white text-lg md:text-2xl font-bold">
                                        {{ __($item['title_key'] ?? 'app.default_title') }}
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

                <!-- TEXT -->
                <div class="text-white">
                    <h3 class="text-3xl md:text-5xl font-bold mb-4" >
                        {{ __('app.' . $key) }}
                    </h3>

                    <p class="text-base md:text-xl font-medium leading-relaxed" >
                        {{ __('app.desc_' . $key) }}
                    </p>
                </div>

            </div>
        </div>
    </div>
    @endforeach


</div>

@endsection
@extends("layout.layout")

@section('title', 'Lingkup Bisnis')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative w-full h-[220px] md:h-[300px] overflow-hidden">
    <img
        src="{{ asset('asset/galeri/lingkup_bisnis/biotechnology/microbial_water_treatment/wtp-menggung-pertamina-ep.jpg') }}"
        class="absolute inset-0 w-full h-full object-cover object-[50%_70%]"
        alt="Bioteknologi">

    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-10">
        <p class="text-xs md:text-sm font-semibold text-white uppercase tracking-widest" data-aos="fade-down">
            {{__('app.scope')}}
        </p>
        <h1 class="text-3xl md:text-5xl font-bold text-white mt-2" data-aos="fade-left">
            {{ __('app.title') }}
        </h1>
    </div>
</section>

<!-- ================= DESKRIPSI ================= -->
<div class="px-4 md:px-8 mt-6">
    <div class="bg-[#00A36A] p-5 md:p-6 rounded-xl">
        <p class="text-base md:text-xl font-semibold leading-relaxed text-white" data-aos="fade-left">
            {{ __('app.ndesc') }}
        </p>
    </div>
</div>

<!-- ================= TAB CONTENT ================= -->
<div x-data="{ tab: 'tab_h2s' }" class="px-4 md:px-8 mt-8">

    <!-- TAB BUTTON -->
    <div class="flex gap-3 mb-5 overflow-x-auto pb-2 scrollbar-hide">
        @php
        $tabs = [
        'tab_h2s' => __('app.tab_h2s'),
        'tab_meor' => __('app.tab_meor'),
        'tab_mwt' => __('app.tab_mwt'),
        'tab_biof' => __('app.tab_biof'),
        'tab_biogas'=> __('app.tab_biogas'),
        ];
        @endphp

        @foreach($tabs as $key => $label)
        <button
            @click="tab = '{{ $key }}'"
            :class="tab === '{{ $key }}'
            ? 'bg-[#2F5F42] text-white'
            : 'bg-white text-[#00A36A]'"
            class="px-4 md:px-5 py-2 text-sm md:text-base font-bold rounded-3xl whitespace-nowrap transition">
            {{ $label }}
        </button>
        @endforeach
    </div>

    <!-- ================= CONTENT LOOP ================= -->
    @php
    $contents = [
    'tab_h2s' => $microbialremovalh2s,
    'tab_meor' => $microbialenchancedoilrecovery,
    'tab_mwt' => $microbialwatertreatment,
    'tab_biof' => $biofertilizer,
    'tab_biogas'=> $pemurnianbiogas,
    ];
    @endphp

    @foreach($contents as $key => $images)
    <div x-show="tab === '{{ $key }}'" x-transition>
        <div class="bg-[#00A36A] rounded-3xl my-6 p-6 md:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <!-- SWIPER IMAGES -->
                <div class="swiper mySwiper3 w-full">
                    <div class="swiper-wrapper">
                        @foreach ($images as $img)
                        <div class="swiper-slide flex justify-center">
                            <div class="w-full max-w-[500px] aspect-square md:h-[500px] overflow-hidden rounded-3xl">
                                <img src="{{ asset($img['img']) }}"
                                    class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                                    alt="{{ __('app.' . $key) }}"
                                    loading="lazy">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- TEXT -->
                <div class="text-white">
                    <h3 class="text-3xl md:text-5xl font-bold mb-4 md:mb-6" data-aos="fade-down">
                        {{ __('app.' . $key) }}
                    </h3>
                    <p class="text-base md:text-2xl font-semibold leading-relaxed" data-aos="fade-down">
                        {{ __('app.content_desc') }}
                    </p>
                </div>

            </div>
        </div>
    </div>
    @endforeach

</div>

@endsection
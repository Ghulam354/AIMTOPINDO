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
        <p class="text-4xl font-extrabold text-white uppercase tracking-widest" data-aos="fade-down" data-aos-duration="1000">
            {{__('app.htitle')}}
        </p>
        <h1 class="text-sm md:text-2xl font-semibold text-white mt-2" data-aos="fade-up" data-aos-duration="1000">
            {{__('app.subtitle')}}
        </h1>
    </div>
</section>

<section class="bg-[#00A36A] flex justify-center items-center" id="">
    <div class="">
        <div class="p-3">
            <h1 class="text-4xl font-bold text-white text-center">Hubungi Kami</h1>
            <div class="m-2 grid grid-cols-3 gap-3">
                <!-- card -->
                <div class="flex m-2 bg-white p-2 rounded-2xl w-[250px] ">
                    <div class="flex justify-center items-center">
                        <div class="icon w-[65px] h-[65px] rounded-xl bg-gray-200">
                        </div>
                    </div>
                    <div class="title px-3 text-start flex items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-[#00A36A]">Whatsapp</h1>
                            <h1 class="text-lg font-light text-[#00A36A]">s2039270273</h1>
                        </div>
                    </div>
                </div>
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
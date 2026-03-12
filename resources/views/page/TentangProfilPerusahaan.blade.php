@extends('layout.layout')

@section('title','Profile Perusahaan')

@section('content')

<!-- HERO -->
<section
  class="relative min-h-[220px] sm:min-h-[260px] md:min-h-[300px] bg-cover bg-center flex items-center justify-center overflow-hidden"
  style="background-image: url('/asset/ProfilPerusahaan/aimtop-home.jpg');">
  <div class="absolute inset-0 bg-black/50"></div>

  <div class="relative text-center text-white px-4" data-aos="fade-down">
    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold">
      {{__('app.prot')}}
    </h1>
    <p class="mt-2 text-xs sm:text-sm md:text-base">
      {{__('app.pros')}}
    </p>
  </div>
</section>

<!-- TENTANG KAMI -->
<section class="bg-white py-12 sm:py-16 overflow-hidden">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 text-center" data-aos="fade-up">
    <h2 class="font-extrabold text-2xl sm:text-3xl md:text-5xl text-[#00A36A] mb-6">
      {{ __('app.tent') }}
    </h2>
    <p class="font-semibold text-sm sm:text-base md:text-lg text-[#00A36A] leading-relaxed mx-auto max-w-3xl">
      {{ __('app.tets') }}
    </p>
  </div>
</section>

<!-- VISI & MISI -->
<section class="bg-[#00A36A] py-12 sm:py-16 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-20 grid grid-cols-1 lg:grid-cols-2 gap-10">

    <div class="max-w-md" data-aos="fade-right">
      <h2 class="text-white text-xl sm:text-2xl lg:text-4xl font-bold mb-4">{{__('app.vist')}}</h2>
      <p class="text-white text-sm sm:text-base lg:text-xl leading-relaxed font-medium">
        {{__('app.viss')}}
      </p>
    </div>

    <div class="max-w-md lg:text-right lg:justify-self-end" data-aos="fade-left">
      <h2 class="text-white text-xl sm:text-2xl lg:text-4xl font-bold mb-4">{{__('app.mist')}}</h2>
      <p class="text-white text-sm sm:text-base lg:text-xl leading-relaxed font-medium">
        {{__('app.miss')}}
      </p>
    </div>

  </div>
</section>

<!-- SEJARAH & KEUNGGULAN -->
<section class="bg-white py-12 sm:py-16 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-20 grid grid-cols-1 lg:grid-cols-2 gap-10">

    <div class="max-w-md" data-aos="fade-right">
      <h2 class="text-[#00A36A] text-xl sm:text-2xl lg:text-4xl font-bold mb-4">{{__('app.sejt')}}</h2>
      <p class="text-[#00A36A] text-sm sm:text-base lg:text-xl leading-relaxed font-medium">
        {{__('app.sejs')}}
      </p>
    </div>

    <div class="max-w-md lg:text-right lg:justify-self-end" data-aos="fade-left">
      <h2 class="text-[#00A36A] text-xl sm:text-2xl lg:text-4xl font-bold mb-4">{{__('app.keut')}}</h2>
      <p class="text-[#00A36A] text-sm sm:text-base lg:text-xl leading-relaxed font-medium">
        {{__('app.keus')}}
      </p>
    </div>

  </div>
</section>

<!-- TECHNOLOGY DEVELOPMENT -->
<section class="bg-[#00A36A] py-12 sm:py-16 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6" data-aos="fade-up">

    <h2 class="text-center text-xl sm:text-2xl md:text-3xl font-bold text-white mb-8 sm:mb-10">
      {{__('app.tdct')}}
    </h2>

    <div class="flex justify-center overflow-hidden">
      <video
        class="w-full max-w-4xl rounded-xl shadow-xl"
        autoplay
        muted
        loop
        playsinline>
        <source src="/asset/ProfilPerusahaan/TDC_1.mp4" type="video/mp4">
      </video>
    </div>

  </div>
</section>

<!-- PORTOFOLIO & KLIEN -->
<section class="bg-white py-12 sm:py-16 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-20 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

    <div class="max-w-md" data-aos="fade-right">
      <h2 class="text-[#00A36A] text-xl sm:text-2xl md:text-4xl font-bold mb-4">{{__('app.portt')}}</h2>
      <p class="text-[#00A36A] text-sm sm:text-base md:text-xl leading-relaxed font-medium">
        {{__('app.ports')}}
      </p>
    </div>

    <div class="max-w-md md:text-right md:justify-self-end" data-aos="fade-left">
      <h2 class="text-[#00A36A] text-xl sm:text-2xl md:text-4xl font-bold mb-4">{{__('app.klit')}}</h2>
      <p class="text-[#00A36A] text-sm sm:text-base md:text-xl leading-relaxed font-medium">
        {{__('app.klis')}}
      </p>
    </div>

  </div>
</section>

<!-- binder and cotract history -->
<section class="bg-[#00A36A] py-10 sm:py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

      {{-- ================= CONTRACT ================= --}}
      <div>
        <h3 class="text-white font-bold text-sm sm:text-base mb-4 text-center"
          data-aos="fade-down">
          {{ __('app.condt') }}
        </h3>

        <div class="swiper contractSwiper">
          <div class="swiper-wrapper">

            @foreach ($contractImages as $img)
            <div class="swiper-slide">
              <a href="{{ asset('asset/portfolio/contract/'.$img) }}"
                data-fancybox="contract"
                data-caption="{{ __('app.contract_title') }}"
                class="group relative block rounded-xl overflow-hidden shadow-md">

                <!-- IMAGE -->
                <img
                  src="{{ asset('asset/portfolio/contract/'.$img) }}"
                  class="w-full h-[420px] object-contain transition duration-300"
                  alt="Contract Portfolio">

                <!-- OVERLAY -->
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300"></div>

                <!-- CAPTION -->
                <div class="absolute inset-0 flex items-center justify-center">
                  <h3
                    class="text-white text-xl font-bold tracking-wide
               opacity-0 translate-y-3
               group-hover:opacity-100 group-hover:translate-y-0
               transition duration-300">
                    {{ __('app.contract_title') }}
                  </h3>
                </div>

              </a>
            </div>
            @endforeach

          </div>
        </div>
      </div>

      {{-- ================= BIDDER ================= --}}
      <div>
        <h3 class="text-white font-bold text-sm sm:text-base mb-4 text-center"
          data-aos="fade-down">
          {{ __('app.biddt') }}
        </h3>

        <div class="swiper bidderSwiper">
          <div class="swiper-wrapper">

            @foreach ($bidderImages as $img)
            <div class="swiper-slide">
              <a href="{{ asset('asset/portfolio/bidder/'.$img) }}"
                data-fancybox="bidder"
                data-caption="{{ __('app.bidder_title') }}"
                class="group relative block rounded-xl overflow-hidden shadow-md">

                <!-- IMAGE -->
                <img
                  src="{{ asset('asset/portfolio/bidder/'.$img
                  ) }}"
                  class="w-full h-[420px] object-contain transition duration-300"
                  alt="Bidder Portfolio">

                <!-- OVERLAY -->
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300"></div>

                <!-- CAPTION -->
                <div class="absolute inset-0 flex items-center justify-center">
                  <h3
                    class="text-white text-xl font-bold tracking-wide
               opacity-0 translate-y-3
               group-hover:opacity-100 group-hover:translate-y-0
               transition duration-300">
                    {{ __('app.bidder_title') }}
                  </h3>
                </div>

              </a>
            </div>
            @endforeach

          </div>

        </div>
      </div>

    </div>

  </div>
</section>

<!-- KEGIATAN -->
<section class="bg-white py-14 sm:py-20 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <h2 class="text-center text-xl sm:text-2xl md:text-3xl font-bold text-green-700 mb-8 sm:mb-10">
      {{ __('app.kegt') }}
    </h2>

    <div class="swiper imageSwiper1 overflow-hidden">
      <div class="swiper-wrapper items-center">

        @foreach ($kegiatan as $item)
        <div class="swiper-slide">
          <a
            href="{{ asset($item['img']) }}"
            data-fancybox="kegiatan"
            data-caption="{{ __($item['title_key']) }}"
            class="group block">

            <div class="relative w-full h-[200px] sm:h-[240px] md:h-[260px] lg:h-[300px]
                        overflow-hidden rounded-xl shadow-lg">

              <!-- IMAGE -->
              <img
                src="{{ asset($item['img']) }}"
                class="w-full h-full object-cover transition-transform duration-500
                       group-hover:scale-110">

              <!-- HOVER TITLE -->
              <div
                class="absolute inset-0 bg-black/60 opacity-0
                       group-hover:opacity-100 transition
                       flex items-end p-4">

                <p class="text-white text-sm font-semibold">
                  {{ __($item['title_key']) }}
                </p>
              </div>

            </div>
          </a>
        </div>
        @endforeach

      </div>
    </div>

  </div>
</section>


@endsection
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

<!-- DOWNLOAD PORTFOLIO -->
<section class="bg-[#00A36A] py-10 sm:py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-center">

      <!-- Contract Experiences -->
      <div>
        <h3 class="text-white font-bold text-sm sm:text-base mb-4"
          data-aos="fade-down">
          {{__('app.condt')}}
        </h3>
        <a
          href="/asset/portfolio/Contract-Experiences-PT-ANK-Portfolio.pdf"
          target="_blank"
          class="inline-block bg-white text-[#00A36A] font-bold px-8 py-2 rounded-full
                 hover:bg-gray-100 transition"
          data-aos="fade-up">
          {{__('app.down')}}
        </a>
      </div>

      <!-- Bidder Experiences -->
      <div>
        <h3 class="text-white font-bold text-sm sm:text-base mb-4" data-aos="fade-down">
          {{__('app.biddt')}}
        </h3>
        <a
          href="/asset/portfolio/Bidder-Experiences-PT-ANK-Portfolio.pdf"
          target="_blank"
          class="inline-block bg-white text-[#00A36A] font-bold px-8 py-2 rounded-full
                 hover:bg-gray-100 transition"
                 data-aos="fade-up">
          {{__('app.down')}}
        </a>
      </div>

    </div>

  </div>
</section>


<!-- KEGIATAN -->
<section class="bg-white py-14 sm:py-20 overflow-hidden" >
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <h2 class="text-center text-xl sm:text-2xl md:text-3xl font-bold text-green-700 mb-8 sm:mb-10">
      {{__('app.kegt')}}
    </h2>

    <div class="swiper imageSwiper overflow-hidden">
      <div class="swiper-wrapper items-center">

        @foreach ($kegiatan as $image)
        <div class="swiper-slide">
          <div class="w-full h-[200px] sm:h-[240px] md:h-[260px] lg:h-[300px] overflow-hidden rounded-xl shadow-lg">
            <img
              src="{{ asset($image) }}"
              class="w-full h-full object-cover">
          </div>
        </div>
        @endforeach
      </div>
    </div>

  </div>
</section>

@endsection
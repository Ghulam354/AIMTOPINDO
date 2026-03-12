@extends('layout.layout')

@section('title', 'Sumber Daya Manusia')

@section('content')

<!-- HERO -->
<section
  class="relative min-h-[220px] sm:min-h-[260px] md:min-h-[300px] bg-cover bg-center flex items-center justify-center overflow-hidden"
  style="background-image: url('/asset/sdm/SDM-Fire-drill2.jpeg');">
  <div class="absolute inset-0 bg-black/50"></div>

  <div class="relative text-center text-white px-4" data-aos="fade-down">
    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold">
      {{__('app.sdmt')}}
    </h1>
    <p class="mt-2 text-xs sm:text-sm md:text-base">
      {{ __('app.sdms') }}
    </p>
  </div>
</section>

<!-- KEUNGGULAN -->
<section class="bg-white py-14 sm:py-20 md:py-24 overflow-hidden">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 relative">

    <!-- GARIS PLUS (DESKTOP ONLY) -->
    <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-px bg-green-600/40"></div>
    <div class="hidden md:block absolute top-1/2 left-0 right-0 h-px bg-green-600/40"></div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-12 sm:gap-y-16 md:gap-y-24 gap-x-6 md:gap-x-20 text-center">

      <div class="px-2 sm:px-6" data-aos="fade-down">
        <h3 class="text-green-600 font-bold text-xl sm:text-2xl mb-3">{{__('app.kompt')}}</h3>
        <p class="text-sm sm:text-base md:text-lg text-gray-700 leading-relaxed">
          {{__('app.komps')}}
        </p>
      </div>

      <div class="px-2 sm:px-6" data-aos="fade-left">
        <h3 class="text-green-600 font-bold text-xl sm:text-2xl mb-3">{{ __('app.proft') }}</h3>
        <p class="text-sm sm:text-base md:text-lg text-gray-700 leading-relaxed">
          {{ __('app.profs') }}
        </p>
      </div>

      <div class="px-2 sm:px-6" data-aos="fade-right">
        <h3 class="text-green-600 font-bold text-xl sm:text-2xl mb-3">{{ __('app.sert') }}</h3>
        <p class="text-sm sm:text-base md:text-lg text-gray-700 leading-relaxed">
          {{ __('app.sers') }}
        </p>
      </div>

      <div class="px-2 sm:px-6" data-aos="fade-up">
        <h3 class="text-green-600 font-bold text-xl sm:text-2xl mb-3">{{ __('app.bert') }}</h3>
        <p class="text-sm sm:text-base md:text-lg text-gray-700 leading-relaxed">
          {{ __('app.bers') }}
        </p>
      </div>

    </div>
  </div>
</section>


<!-- STRUKTUR ORGANISASI -->
<section class="bg-[#00A36A] py-12 sm:py-16 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <h2 class="text-center text-white text-2xl sm:text-3xl font-bold mb-8 sm:mb-10" data-aos="fade-up">
      {{ __('app.orgt') }}
    </h2>

    <div class="flex justify-center overflow-hidden" data-aos="flip-up">
      <img
        src="/asset/sdm/sturktur-organisasi2_JPG.jpg"
        alt="Struktur Organisasi"
        class="max-w-full max-h-[70vh] object-contain rounded-lg shadow-lg bg-white p-3 sm:p-4">
    </div>

  </div>
</section>

<!-- TIM KAMI -->
<section class="bg-white py-14 sm:py-20 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <h2
      class="text-center text-xl sm:text-2xl md:text-3xl
             font-bold text-green-700 mb-8 sm:mb-10"
      data-aos="fade-up">
      {{ __('app.timt') }}
    </h2>

    <div class="swiper imageSwiper2 overflow-hidden">
      <div class="swiper-wrapper items-center">

        @foreach ($timkami as $item)
        <div class="swiper-slide">
          <a
            href="{{ asset($item['img']) }}"
            data-fancybox="tim-kami"
            data-caption="{{ __($item['title_key']) }}"
            class="group block">

            <div
              class="relative w-full h-[200px] sm:h-[240px] md:h-[260px] lg:h-[300px]
                     overflow-hidden rounded-xl shadow-lg">

              <!-- IMAGE -->
              <img
                src="{{ asset($item['img']) }}"
                alt="{{ __($item['title_key']) }}"
                class="w-full h-full object-cover
                       transition-transform duration-500
                       group-hover:scale-110"
                loading="lazy">

              <!-- HOVER OVERLAY -->
              <div
                class="absolute inset-0 bg-black/60
                       opacity-0 group-hover:opacity-100
                       transition flex items-end p-4">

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
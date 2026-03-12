@extends('layout.layout')
@section('title', 'Galeri')

@section('content')

<div class="font-sans">

    <!-- ================= HERO ================= -->
    <section class="relative w-full h-[220px] md:h-[300px] overflow-hidden">
        <img src="{{ asset('/asset/ProfilPerusahaan/Picture2.jpg') }}"
            class="absolute inset-0 w-full h-full object-cover object-[50%_65%]"
            loading="lazy">

        <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-6">
            <h1 class="text-4xl font-extrabold text-white uppercase tracking-widest">
                {{ __('app.ttitle') }}
            </h1>
            <p class="text-sm md:text-xl text-white mt-2">
                {{ __('app.tsubtitle') }}
            </p>
        </div>
    </section>

    <!-- ================= GALERI ================= -->
    <div class="min-h-screen bg-[#f5f6f8] py-20">
        <div class="max-w-7xl mx-auto px-8">

            <div class="flex flex-col lg:flex-row gap-20">

                <!-- ================= SIDEBAR ================= -->
                <div class="w-full lg:w-1/4">

                    <h2 class="text-4xl font-bold text-gray-800 mb-10">
                        {{ __('app.Kategori') }}
                        <span class="block w-16 h-1 bg-[#00A36A] mt-4"></span>
                    </h2>

                    <ul class="space-y-10">

                        {{-- Semua --}}
                        <li>
                            <a href="{{ route('GaleriV2') }}"
                                class="flex justify-between items-center pl-6 border-l-4 transition-all duration-300
               {{ !$PilihKategori 
                    ? 'border-[#00A36A] text-[#00A36A] font-semibold' 
                    : 'border-gray-300 text-gray-600 hover:text-[#00A36A]' }}">

                                <span class="text-lg">
                                    {{ __('app.Semua_foto') }}
                                </span>

                                <span class="text-xl">→</span>
                            </a>
                        </li>

                        {{-- List kategori --}}
                        @foreach($kategori as $slug => $label)
                        <li>
                            <a href="{{ route('GaleriV2', ['kategori' => $slug]) }}"
                                class="flex justify-between items-center pl-6 border-l-4 transition-all duration-300
               {{ $PilihKategori == $slug 
                    ? 'border-[#00A36A] text-[#00A36A] font-semibold' 
                    : 'border-gray-300 text-gray-600 hover:text-[#00A36A]' }}">

                                <span class="text-lg">
                                    {{ __($label) }}
                                </span>

                                <span class="text-xl">→</span>
                            </a>
                        </li>
                        @endforeach

                    </ul>
                </div>

                <!-- ================= CONTENT ================= -->
                <div class="w-full lg:w-3/4">

                    <!-- Title -->
                    <h3 class="text-5xl font-bold text-gray-800">
                        {{ $PilihKategori ? __($PilihKategori) : __('app.Semua_foto') }}
                    </h3>

                    <p class="text-gray-500 mt-4 mb-16 text-lg">
                        {{ __('app.Menampilkan_semua') }}
                        {{ $PilihKategori ? __($PilihKategori) : __('app.Semua_foto') }}
                    </p>


                    <!-- ================= GRID ================= -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">

                        @foreach($poto as $item)
                        <div class="group">

                            <!-- THUMBNAIL UTAMA -->
                            <a href="{{ asset($item['photos'][0]) }}"
                                data-fancybox="{{ $item['kategori'] }}-{{ Str::slug($item['title']) }}"
                                data-caption="{{ $item['title'] }}"
                                class="block overflow-hidden rounded-lg shadow-md relative">

                                <img src="{{ asset($item['photos'][0]) }}"
                                    class="w-full h-[420px] object-cover 
                        group-hover:scale-105 
                        transition duration-500">

                                <!-- Overlay -->
                                <div class="absolute inset-0 bg-black/30 opacity-0 
                        group-hover:opacity-100 
                        transition duration-300 
                        flex items-center justify-center">

                                    <span class="text-white text-sm font-semibold tracking-wide">
                                        Lihat Galeri
                                    </span>
                                </div>
                            </a>

                            <!-- HIDDEN IMAGES UNTUK SLIDER -->
                            @foreach($item['photos'] as $index => $photo)
                            @if($index != 0)
                            <a href="{{ asset($photo) }}"
                                data-fancybox="{{ $item['kategori'] }}-{{ Str::slug($item['title']) }}"
                                data-caption="{{ $item['title'] }}"
                                class="hidden">
                            </a>
                            @endif
                            @endforeach

                        </div>
                        @endforeach

                    </div>

                    <!-- ================= PAGINATION ================= -->
                    <div class="mt-20 flex justify-center">
                        {{ $poto->links('pagination::tailwind') }}
                    </div>

                </div>

            </div>
        </div>
    </div>

</div>

@endsection
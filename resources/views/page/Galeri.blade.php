@extends('layout.layout')
@section('title', 'Galeri')

@section('content')

<div x-data="galleryModal()" class="font-sans">

    <!-- HERO -->
    <section class="relative w-full h-[220px] md:h-[300px] overflow-hidden">
        <img src="{{ asset('/asset/Picture2.jpg') }}"
             class="absolute inset-0 w-full h-full object-cover object-[50%_65%]" loading="lazy">
        <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-6" >
            <h1 class="text-4xl font-extrabold text-white uppercase tracking-widest" data-aos="fade-down">
                {{ __('app.ttitle') }}
            </h1>
            <p class="text-sm md:text-xl text-white mt-2" data-aos="fade-up">
                {{__('app.tsubtitle')}}
            </p>
        </div>
    </section>

    <!-- ================= PENGHARGAAN ================= -->
    <section class="py-14">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-2xl font-bold mb-6 text-[#00A36A]" data-aos="fade-up">{{__('app.awards')}}</h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach ($penghargaan as $i => $ph)
                <div
                    class="group relative aspect-video rounded-xl overflow-hidden cursor-pointer"
                    @click.prevent="openModal(
                        {{ $i }},
                        @js(collect($penghargaan)->pluck('img')),
                        @js(collect($penghargaan)->pluck('title'))
                    )"
                >
                    <img src="{{ asset($ph['img']) }}"
                         class="w-full h-full object-cover transition group-hover:scale-105"
                         alt="{{ $ph['title'] ?? 'Penghargaan' }}">

                    <div class="absolute inset-0 bg-black/40 flex items-end p-4 opacity-0 group-hover:opacity-100 transition">
                        <span class="text-white font-semibold text-sm truncate">
                            {{ $ph['title'] ?? 'Penghargaan' }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= HSE ================= -->
    <section class="py-14 bg-[#00A36A]">
            <div class="max-w-7xl mx-auto px-6">
                <h2 class="text-2xl font-bold mb-6 text-[#ffff]" data-aos="fade-up">{{__('app.certificateHSE')}}</h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                    @foreach ($sertifikathse as $i => $se)
                    <div
                        class="group relative aspect-video rounded-xl overflow-hidden cursor-pointer"
                        @click.prevent="openModal(
                            {{ $i }},
                            @js(collect($sertifikathse)->pluck('img')),
                            @js(collect($sertifikathse)->pluck('title'))
                        )"
                    >
                        <img src="{{ asset($se['img']) }}"
                             class="w-full h-full object-cover transition group-hover:scale-105"
                             alt="{{ $se['title'] ?? 'Penghargaan' }}">

                        <div class="absolute inset-0 bg-black/40 flex items-end p-4 opacity-0 group-hover:opacity-100 transition">
                            <span class="text-white font-semibold text-sm truncate">
                                {{ $se['title'] ?? 'Penghargaan' }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

    <!-- ================= FASILITAS ================= -->
    <section class="bg-[#ffff] py-14">
        <div class="max-w-7xl mx-auto px-6" >
            <h2 class="text-2xl font-bold text-[#00A36A] mb-6" data-aos="fade-up">{{__('app.facilities')}}</h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach ($fasilitas as $i => $fs)
                <div
                    class="group relative aspect-video rounded-xl overflow-hidden cursor-pointer"
                    @click.prevent="openModal(
                        {{ $i }},
                        @js(collect($fasilitas)->pluck('img')),
                        @js(collect($fasilitas)->pluck('title'))
                    )"
                >
                    <img src="{{ asset($fs['img']) }}"
                         class="w-full h-full object-cover">

                    <div class="absolute inset-0 bg-black/40 flex items-end p-4 opacity-0 group-hover:opacity-100 transition">
                        <span class="text-white font-semibold text-sm truncate">
                            {{ $fs['title'] ?? 'Fasilitas' }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= CSR ================= -->
    <section class="py-14 bg-[#00A36A]">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-2xl font-bold mb-6 text-[#ffff]" data-aos="fade-up">{{__('app.csr')}}</h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach ($csr as $i => $cr)
                <div
                    class="group relative aspect-video rounded-xl overflow-hidden cursor-pointer"
                    @click.prevent="openModal(
                        {{ $i }},
                        @js(collect($csr)->pluck('img')),
                        @js(collect($csr)->pluck('title'))
                    )"
                >
                    <img src="{{ asset($cr['img']) }}"
                         class="w-full h-full object-cover">

                    <div class="absolute inset-0 bg-black/40 flex items-end p-4 opacity-0 group-hover:opacity-100 transition">
                        <span class="text-white font-semibold text-sm truncate">
                            {{ $cr['title'] ?? 'CSR' }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= MODAL ================= -->
    <template x-if="isOpen">
        <div
            class="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4 pt-[90px]"
            @click.self="closeModal"
            @keydown.window.arrow-right="nextImage"
            @keydown.window.arrow-left="prevImage"
            @keydown.window.escape="closeModal"
        >
            <div class="relative max-w-5xl w-full">

                <!-- IMAGE -->
                <img :src="currentImage"
                     class="max-h-[80vh] mx-auto object-contain rounded-xl shadow-2xl"
                     :alt="currentTitle">

                <!-- TITLE -->
                <p class="text-center text-white font-semibold mt-4"
                   x-text="currentTitle"></p>

                <!-- PREV -->
                <button
                    @click.stop="prevImage"
                    class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/60 hover:bg-black text-white w-12 h-12 rounded-full">
                    ❮
                </button>

                <!-- NEXT -->
                <button
                    @click.stop="nextImage"
                    class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/60 hover:bg-black text-white w-12 h-12 rounded-full">
                    ❯
                </button>
            </div>
        </div>
    </template>

</div>

<!-- ================= SCRIPT ================= -->
<script>
function galleryModal() {
    return {
        isOpen: false,
        images: [],
        titles: [],
        index: 0,

        get currentImage() {
            return this.images[this.index];
        },

        get currentTitle() {
            return this.titles[this.index] ?? '';
        },

        openModal(startIndex, imgs, titles) {
            this.index = startIndex;
            this.images = imgs;
            this.titles = titles;
            this.isOpen = true;
            document.body.classList.add('overflow-hidden');
        },

        closeModal() {
            this.isOpen = false;
            document.body.classList.remove('overflow-hidden');
        },

        nextImage() {
            this.index = (this.index + 1) % this.images.length;
        },

        prevImage() {
            this.index = (this.index - 1 + this.images.length) % this.images.length;
        }
    }
}
</script>

@endsection

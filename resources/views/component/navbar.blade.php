<header x-data="{ scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 50"
    :class="scrolled ? 'bg-white shadow-md' : 'bg-transparent'"
    class="fixed top-0 left-0 w-full z-50 transition-all duration-300">

    <div class="p-4">
        <div class="flex items-center justify-between font-extrabold px-1">

            <!-- LOGO -->
            <div class="flex items-center ">
                <!-- LOGO -->
                <img src="{{ asset('/public/asset/Icon/cropped-logo-ANK-baru-icon-192x192.png') }}"
                    alt="AIMTOP INDO Logo"
                    class="h-12 w-auto object-contain"></a>

                <!-- TEXT -->
                <a href="/" class="leading-tight">
                    <span class="text-xl md:text-3xl font-extrabold text-gray-500" @scroll.window="scrolled = window.scrollY > 30" :class="scrolled ? '' : ' text-white'">
                        AIMTOP <span class="text-sm md:text-xl md font-bold">INDO</span>
                    </span>
                </a>
            </div>


            <!-- HAMBURGER -->
            <button @click="mobileOpen = !mobileOpen"
                class="md:hidden text-gray-500 text-3xl" @scroll.window="scrolled = window.scrollY > 30" :class="scrolled ? '' : ' text-white'">
                ☰
            </button>

            <!-- DESKTOP MENU -->
            <nav class="hidden md:flex items-center gap-8 text-gray-500 font-medium"
                @scroll.window="scrolled = window.scrollY > 30"
                :class="scrolled ? '' : ' text-white'">

                <!-- ABOUT -->
                <div class="relative" x-data="{ open: false }" x-cloak>
                    <button @click="open = !open" class="flex items-center gap-1">
                        {{ __('app.tent') }} <span>▾</span>
                    </button>

                    <div x-show="open" @click.outside="open = false" x-cloak
                        class="absolute mt-2 bg-white text-gray-700 rounded-lg shadow-lg w-56">
                        <a href="/Tentang/ProfilPerusahaan"
                            class="block px-4 py-2 hover:bg-gray-100 rounded-lg">
                            {{ __('app.prot') }}
                        </a>
                        <a href="/Tentang/SumberDayaManusia"
                            class="block px-4 py-2 hover:bg-gray-100 rounded-lg">
                            {{ __('app.sdmt') }}
                        </a>
                    </div>
                </div>

                <!-- BUSINESS -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-1">
                        {{ __('app.business_area') }} <span>▾</span>
                    </button>

                    <div x-show="open" @click.outside="open = false" x-cloak
                        class="absolute mt-2 bg-white text-gray-700 rounded-lg shadow-lg w-72">
                        <a href="/lingkupbisnis/Bioteknologi" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">
                            {{ __('app.title') }}
                        </a>
                        <a href="/lingkupbisnis/NonChemicalProcessingTechnology" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">
                            {{ __('app.hero_title') }}
                        </a>
                        <a href="/lingkupbisnis/GasOilService" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">
                            {{ __('app.ghero_title') }}
                        </a>
                    </div>
                </div>

                <a href="/GaleriV2">{{ __('app.gallery') }}</a>
                <a href="/HubungiKami">{{ __('app.contact') }}</a>

                <!-- LANGUAGE -->
                <a href="{{ url('/lang/' . (app()->getLocale() === 'id' ? 'en' : 'id')) }}"
                    class="border border-white px-3 py-1 rounded-lg text-sm hover:bg-white hover:text-[#00A36A] transition">
                    {{ app()->getLocale() === 'id' ? 'EN' : 'ID' }}
                </a>

            </nav>
        </div>
    </div>

    <!-- MOBILE MENU -->
    <div x-show="mobileOpen" x-transition x-cloak
        class="md:hidden bg-[#00A36A] text-white px-6 pb-6">

        <div class="border-b border-white/30 py-3">
            <p class="font-semibold">{{ __('app.tent') }}</p>
            <div class="ml-4 mt-2 space-y-2 text-sm grid grid-cols-1">
                <a href="/Tentang/ProfilPerusahaan">{{ __('app.prot') }}</a>
                <a href="/Tentang/SumberDayaManusia">{{ __('app.sdmt') }}</a>
            </div>
        </div>

        <div class="border-b border-white/30 py-3">
            <p class="font-semibold">{{ __('app.business_area') }}</p>
            <div class="ml-4 mt-2 space-y-2 text-sm grid grid-cols-1">
                <a href="/lingkupbisnis/Bioteknologi">{{ __('app.title') }}</a>
                <a href="/lingkupbisnis/NonChemicalProcessingTechnology">{{ __('app.hero_title') }}</a>
                <a href="/lingkupbisnis/GasOilService">{{ __('app.ghero_title') }}</a>
            </div>
        </div>
        <a href="/GaleriV2" class="block py-2 font-semibold">{{ __('app.gallery') }}</a>
        <a href="/HubungiKami" class="block py-1 font-semibold">{{ __('app.contact') }}</a>

        <!-- LANGUAGE -->
        <a href="{{ url('/lang/' . (app()->getLocale() === 'id' ? 'en' : 'id')) }}"
            class="mt-4 block border border-white px-3 py-2 rounded-lg text-sm font-bold text-center">
            {{ app()->getLocale() === 'id' ? 'EN' : 'ID' }}
        </a>
    </div>
</header>
<footer class="bg-white border-gray-300 mt-1 Montserrat">
    <div class="max-w-7xl mx-auto px-6 py-10 text-center">

        <!-- Logo -->
        <div class="flex justify-center mb-4">
            <img src="{{ asset('asset/cropped-logo-ANK-ls-180x60.jpg') }}" alt="AIMTOP INDO" class="h-14">
        </div>

        <!-- Address -->
        <div class="text-sm text-[#00A36A] max-w-3xl mx-auto">
            <a href="https://www.google.com/maps/place/PT.+Aimtopindo+Nuansa+Kimia/@-6.9375778,107.6353365,14z/data=!4m10!1m2!2m1!1saimtopindo+nuansa+kimia!3m6!1s0x2e68e600c8b032b1:0x74e8d22456fed5bf!8m2!3d-6.9375628!4d107.6713981!15sChdhaW10b3BpbmRvIG51YW5zYSBraW1pYZIBEGNvcnBvcmF0ZV9vZmZpY2XgAQA!16s%2Fg%2F1tds99h0?entry=ttu&g_ep=EgoyMDI2MDEyOC4wIKXMDSoASAFQAw%3D%3D">{{ __('app.address_full') }}</a>
        </div>
        <!-- Divider -->
        <div class="border-t border-gray-400 my-8"></div>

        <!-- Footer Links -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm text-gray-700">

            <!-- Sitemap -->
            <div class=" text-[#00A36A] px-0 text-start md:px-3 md:text-end">
                <div class="border-b border-white/30">
                    <p class="font-semibold text-black">{{ __('app.about_us') }}</p>
                    <div class="ml-4 mt-2 space-y-2 text-sm grid grid-cols-1">
                        <a href="/Tentang/ProfilPerusahaan">{{ __('app.company_profile') }}</a>
                        <a href="/Tentang/SumberDayaManusia">{{ __('app.human_resource') }}</a>
                    </div>
                </div>

                <div class="border-b border-white/30 py-3">
                    <p class="font-semibold text-black">{{ __('app.business_area') }}</p>
                    <div class="ml-4 mt-2 space-y-2 text-sm grid grid-cols-1">
                        <a href="/lingkupbisnis/Bioteknologi">{{ __('app.biotechnology') }}</a>
                        <a href="/lingkupbisnis/NonChemicalProcessingTechnology">{{ __('app.non_chemical') }}</a>
                        <a href="/lingkupbisnis/GasOilService">{{ __('app.gas_oil') }}</a>
                    </div>
                </div>
                <a href="/Galeri" class="block py-0.5 text-[#00A36A]">{{ __('app.gallery') }}</a>
                <a href="/HubungiKami" class="block py-0.5 text-[#00A36A]">{{ __('app.contact') }}</a>
            </div>
            <!-- Social Media -->
            <div class="bg-white max-w-sm">
                <h4 class="font-semibold mb-4 text-gray-800 text-start">
                    {{ __('app.follow_us') }}
                </h4>

                <ul class="space-y-4 text-sm text-gray-700">

                    <!-- Email -->
                    <li class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-[#00A36A]/10 flex items-center justify-center">
                            <!-- Email Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#00A36A]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-18 8h18a2 2 0 002-2V6a2 2 0 00-2-2H3a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-start">Email</p>
                            <a href="mailto:aimtopindok@gmail.com"
                                class="text-[#00A36A] hover:underline">
                                aimtopindok@gmail.com
                            </a>
                        </div>
                    </li>

                    <!-- LinkedIn -->
                    <li class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-[#00A36A]/10 flex items-center justify-center">
                            <!-- LinkedIn Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#00A36A]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M4.98 3.5C4.98 4.88 3.86 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1 4.98 2.12 4.98 3.5zM.5 8h4v16h-4V8zM8.5 8h3.8v2.2h.1c.5-.9 1.9-2.2 3.9-2.2 4.2 0 5 2.8 5 6.4V24h-4v-7.8c0-1.9 0-4.3-2.6-4.3-2.6 0-3 2-3 4.1V24h-4V8z" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-start">LinkedIn</p>
                            <a href="https://www.linkedin.com/company/pt-aimtopindo-nuansa-kimia/"
                                target="_blank"
                                class="text-[#00A36A] hover:underline">
                                PT Aimtopindo Nuansa Kimia
                            </a>
                        </div>
                    </li>

                    <!-- YouTube -->
                    <li class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-[#00A36A]/10 flex items-center justify-center">
                            <!-- YouTube Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#00A36A]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.5 6.2s-.2-1.6-.9-2.3c-.8-.9-1.6-.9-2-1C17.8 2.5 12 2.5 12 2.5h0s-5.8 0-8.6.4c-.4.1-1.2.1-2 .9C.7 4.6.5 6.2.5 6.2S0 8.1 0 10v2c0 1.9.5 3.8.5 3.8s.2 1.6.9 2.3c.8.9 1.9.9 2.4 1C6.2 19.5 12 19.5 12 19.5s5.8 0 8.6-.4c.4-.1 1.2-.1 2-.9.7-.7.9-2.3.9-2.3s.5-1.9.5-3.8v-2c0-1.9-.5-3.8-.5-3.8zM9.5 14.5v-5l5.5 2.5-5.5 2.5z" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-start">YouTube</p>
                            <a href="https://www.youtube.com/@AIMTOPIndoNuansaKimia"
                                class="text-[#00A36A] hover:underline">
                                AIMTOP Indo Nuansa Kimia
                            </a>
                        </div>
                    </li>

                    <!-- instagram -->
                    <li class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-[#00A36A]/10 flex items-center justify-center">
                            <!-- isntagram Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 text-[#00A36A]"
                                fill="currentColor"
                                viewBox="0 0 24 24">
                                <path d="M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zm0 1.5A4.25 4.25 0 003.5 7.75v8.5A4.25 4.25 0 007.75 20.5h8.5a4.25 4.25 0 004.25-4.25v-8.5A4.25 4.25 0 0016.25 3.5h-8.5z" />
                                <path d="M12 7a5 5 0 100 10 5 5 0 000-10zm0 1.5a3.5 3.5 0 110 7 3.5 3.5 0 010-7z" />
                                <circle cx="17.5" cy="6.5" r="1" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-start">Instagram</p>
                            <a href="https://www.instagram.com/aimtopindonuansakimia?igsh=MTlpaGdyMjFseHFiMQ=="
                                class="text-[#00A36A] hover:underline">
                                aimtopindonuansakimia
                            </a>
                        </div>
                    </li>

                    </li>

                </ul>
            </div>


        </div>

    </div>

    <!-- Bottom Bar -->
    <div class="bg-[#00A36A] text-white text-sm text-center py-3">
        <div class="">
            © Copyright by PT Aimtop Indo Nuansa Kimia 2026 ·
            <a href="#" class="underline hover:text-gray-200">Privacy Policy</a>
        </div>
    </div>
</footer>
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class WebController extends Controller
{
    public function HalamanUtama()
    {
        // kebijakan hse
        $hseCertificates =
            [
                [
                    'img' => '/asset/sertifikat/HSE Policy 2026/1.png',
                    'title' => 'Sertifikasi Kebijakan HSE'
                ],
                [
                    'img' => '/asset/sertifikat/HSE Policy 2026/2.png',
                    'title' => 'Sertifikasi Kebijakan HSE'
                ],
                [
                    'img' => '/asset/sertifikat/HSE Policy 2026/3.png',
                    'title' => 'Sertifikasi Kebijakan HSE'
                ],
                [
                    'img' => '/asset/sertifikat/HSE Policy 2026/4.png',
                    'title' => 'Sertifikasi Kebijakan HSE'
                ],
            ];
        // iso
        $isoCertificates =
            [
                [
                    'img' => '/asset/sertifikat/ISO/ISO_45001_2018.png',
                    'title' => 'ISO 45001 2018'
                ],
                [
                    'img' => '/asset/sertifikat/ISO/ISO_37001_2016.png',
                    'title' => 'ISO 37001 2016'
                ],
                [
                    'img' => '/asset/sertifikat/ISO/ISO_14001_2015.png',
                    'title' => 'ISO 14001 2015'
                ],
                [
                    'img' => '/asset/sertifikat/ISO/ISO_9001_2015.png',
                    'title' => 'ISO 9001 2015'
                ],
            ];

        $partners1 =
            [
                [
                    'name' => 'Badan Riset dan Inovasi Nasional',
                    'logo' => '/asset/kerja_sama/BRIN.png',
                ],
                [
                    'name' => 'Institut Teknologi Del',
                    'logo' => '/asset/kerja_sama/DEL.jpg',
                ],
                [
                    'name' => 'ENERGI DAN SUMBER DAYA MINERAL',
                    'logo' => '/asset/kerja_sama/ESDM.png',
                ],
                [
                    'name' => 'Institut Teknologi Bandung',
                    'logo' => '/asset/kerja_sama/ITB.png',
                ],
                [
                    'name' => 'Institut Teknologi Sumatera',
                    'logo' => '/asset/kerja_sama/ITERA.png',
                ],
                [
                    'name' => 'MITSUBISHI',
                    'logo' => '/asset/kerja_sama/MITSUBISHI.png',
                ],
            ];

        $partners2 =
            [
                [
                    'name' => 'PERTAMINA',
                    'logo' => '/asset/kerja_sama/PERTAMINA.png',
                ],
                [
                    'name' => 'PERTAMINA GEOTHERMAL',
                    'logo' => '/asset/kerja_sama/PERTAMINAG.png',
                ],
                [
                    'name' => 'Universitas Bhakti Husada Indonesia',
                    'logo' => '/asset/kerja_sama/BHI.png',
                ],
                [
                    'name' => 'Telkom University',
                    'logo' => '/asset/kerja_sama/TELKOM.png',
                ],
                [
                    'name' => 'THORCON',
                    'logo' => '/asset/kerja_sama/THORCON.png',
                ],
                [
                    'name' => 'UNIVERSITAS SULTAN AGENG TIRTAYASA',
                    'logo' => '/asset/kerja_sama/UNIVERSITAS_SULTAN_AGENG_TIRTAYASA.png',
                ],
            ];

        return view("page.HalamanUtama", compact('partners1', 'partners2', 'hseCertificates', 'isoCertificates'));
    }
    public function ProfilPerusahaan()
    {
        $kegiatan = [
            [
                'img' => '/asset/Galeri/Kegiatan/Basic_Fire_Fighting/ (4).png',
                'title_key' => 'app.kegiatan.fire_drill',
            ],
            [
                'img' => '/asset/Galeri/Kegiatan/Confined_Space/ (4).png',
                'title_key' => 'app.kegiatan.training',
            ],
            [
                'img' => '/asset/Galeri/Kegiatan/OperationNMaintenece/Fabrikasi.jpeg',
                'title_key' => 'app.kegiatan.Fabrikasi',
            ],
            [
                'img' => '/asset/Galeri/Kegiatan/Lab/1.PNG',
                'title_key' => 'app.kegiatan.Lab',
            ],
            [
                'img' => '/asset/ProfilPerusahaan/enhanced-photo.png',
                'title_key' => 'app.kegiatan.Operation_Maintence',
            ],
        ];

        $bidderImages = [
            '1.png',
            '2.png',
            '3.png',
            '4.png',
            '5.png',
            '6.png',
            '7.png',
        ];

        $contractImages = [
            '1.png',
            '2.png',
        ];

        return view("page.TentangProfilPerusahaan", compact('kegiatan', 'bidderImages', 'contractImages'));
    }
    public function SDM()
    {

        $timkami = [
            [
                'img' => '/asset/Galeri/Kegiatan/TEAM/ (1).jpg',
                'title_key' => 'app.timt',
            ],
            [
                'img' => '/asset/Galeri/Kegiatan/KP_Magang_PKL/1.jpeg',
                'title_key' => 'KP , Magang , KP ',
            ],
            [
                'img' => '/asset/Galeri/Kegiatan/TEAM/ (12).png',
                'title_key' => 'app.timt',
            ],
            [
                'img' => '/asset/Galeri/Kegiatan/TEAM/ (16).png',
                'title_key' => 'app.timt',
            ],
            [
                'img' => '/asset/Galeri/Kegiatan/TEAM/ (18).png',
                'title_key' => 'app.timt',
            ],

        ];

        return view("page.TentangSDM", compact('timkami'));
    }
    public function LingkupBisnisBioteknologi()
    {

        $microbialremovalh2s =
            [
                [
                    'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_h2s_removal/bsru-cpp-donggi.jpg',
                    'title_key' => 'BSRU CPP DONGGI',
                ],
                [
                    'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_h2s_removal/bsru-cpp-gundih.jpg',
                    'title_key' => 'BSRU CPP GUNDIH',
                ],
                [
                    'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_h2s_removal/bsru-cpp-matindok.jpg',
                    'title_key' => 'BSRU CPP MATINDOK',
                ],
                [
                    'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_h2s_removal/h2s-removal-ncg-pltp.jpg',
                    'title_key' => 'H₂S REMOVAL NCG PLTP',
                ],
            ];

        $microbialenchancedoilrecovery = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_enhanced_oil_recovery/jatibarang-field.jpg',
                'title_key' => 'JATIBARANG FIELD',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_enhanced_oil_recovery/jirak-field.jpg',
                'title_key' => 'JIRAK FIELD PERTAMINA EP',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_enhanced_oil_recovery/kawengan-field.jpg',
                'title_key' => 'KAWENGAN FIELD',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_enhanced_oil_recovery/mangunjaya-field.jpg',
                'title_key' => 'MANGUNJAYA FIELD',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_enhanced_oil_recovery/melibur-field.jpg',
                'title_key' => 'MELIBUR FIELD',
            ],

            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_enhanced_oil_recovery/nglobo-field.jpg',
                'title_key' => 'NGLOBO FIELD',
            ],
        ];

        $microbialwatertreatment = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_water_treatment/balongan-pertamina-ep.jpg',
                'title_key' => 'PENGELOLAAN AIR LIMBAH (IPAL) MOS BALONGAN, PERTAMINA EP',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_water_treatment/ipal-ogt-balongan-pertamina-ep.jpg',
                'title_key' => 'IPAL OGT BALONGAN, PERTAMINA EP',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_water_treatment/perochina-jabung-jambi.jpg',
                'title_key' => 'PETROCHINA JABUNG, JAMBI',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/microbial_water_treatment/wtp-menggung-pertamina-ep.jpg',
                'title_key' => 'WTP MENGGUNG, PERTAMINA EP',
            ],
        ];
        $biofertilizer = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/bio_fertilizer/integrated-farming-donggi-cepu2.jpg',
                'title_key' => 'INTEGRATED FARMING DONGGI & CEPU',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/bio_fertilizer/integrated-farming-donggi-cepu3.jpg',
                'title_key' => 'INTEGRATED FARMING DONGGI & CEPU',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/bio_fertilizer/shelter-bio-sulfur.jpg',
                'title_key' => 'SHELTER BIO SULFUR',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/bio_fertilizer/solid-fertilizer-plant.jpg',
                'title_key' => 'SOLID FERTILIZER PLANT',
            ],
        ];
        $pemurnianbiogas = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/pemurnian_biogas/pemurnian-biogas-menjadi-biomethan-ptpn-5-1.jpg',
                'title_key' => 'app.tab_biogas',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/pemurnian_biogas/pemurnian-biogas-menjadi-biomethan-ptpn-5-2.jpg',
                'title_key' => 'app.tab_biogas',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/pemurnian_biogas/pemurnian-biogas-menjadi-biomethan-ptpn-5-3.jpg',
                'title_key' => 'app.tab_biogas',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/Bioteknologi/pemurnian_biogas/pemurnian-biogas-menjadi-biomethan-ptpn-5-4.jpg',
                'title_key' => 'app.tab_biogas',
            ],
        ];
        return view("page.LingkupBisnisBioteknologi", compact('microbialremovalh2s', 'microbialenchancedoilrecovery', 'microbialwatertreatment', 'biofertilizer', 'pemurnianbiogas'));
    }
    public function LingkupBisnisNonChemicalProcessingTechnology()
    {
        $activatedcarbonproduction = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/NonChemicalTeknologi/activated_carbon_production/activated-carbon-plant-garut.jpg',
                'title_key' => 'ACTIVATED CARBON PLANT GARUT',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/NonChemicalTeknologi/activated_carbon_production/activated-carbon-plant-garut2.jpg',
                'title_key' => 'ACTIVATED CARBON PLANT GARUT',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/NonChemicalTeknologi/activated_carbon_production/activated-carbon-plant-manado.jpg',
                'title_key' => 'ACTIVATED CARBON PLANT MANADO',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/NonChemicalTeknologi/activated_carbon_production/activated-carbon-production1.jpg',
                'title_key' => 'ACTIVATED CARBON PRODUCTION',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/NonChemicalTeknologi/activated_carbon_production/activated-carbon-production2.jpg',
                'title_key' => 'ACTIVATED CARBON PRODUCTION',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/NonChemicalTeknologi/activated_carbon_production/activated-carbon-replacement.jpg',
                'title_key' => 'ACTIVATED CARBON REPLACEMENT',
            ],
        ];

        $co2removal = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/NonChemicalTeknologi/co2_removal/co2-removal-pertamina-ep-randegan2.png',
                'title_key' => 'CO₂ REMOVAL PERTAMINA EP RANDEGAN',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/NonChemicalTeknologi/co2_removal/co2-removal-psa.jpg',
                'title_key' => 'CO₂ REMOVAL - PRESSURE SWING ADSORPTION (PSA)',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/NonChemicalTeknologi/co2_removal/co2-removal-psa2.jpg',
                'title_key' => 'CO₂ REMOVAL - PRESSURE SWING ADSORPTION (PSA)',
            ],
        ];

        $carboncapture = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/NonChemicalTeknologi/carbon_capture_& _utilization/carbon-capture-2.jpg',
                'title_key' => 'CARBON CAPTURE & UTILIZATION',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/NonChemicalTeknologi/carbon_capture_& _utilization/carbon-capture-4.jpg',
                'title_key' => 'CARBON CAPTURE & UTILIZATION',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/NonChemicalTeknologi/carbon_capture_& _utilization/carbon-capture.jpg',
                'title_key' => 'CARBON CAPTURE & UTILIZATION',
            ],
            [
                'img' => '/asset/Galeri/Lingkup_Bisnis/NonChemicalTeknologi/carbon_capture_& _utilization/carbon-capture-5.jpg',
                'title_key' => 'CARBON CAPTURE & UTILIZATION',
            ],
            [
                'img' => '/asset/Galeri/Lingkup_Bisnis/NonChemicalTeknologi/carbon_capture_& _utilization/carbon-capture-6.jpg',
                'title_key' => 'CARBON CAPTURE & UTILIZATION',
            ],
        ];
        return view('page.LingkupBisnisNonChemicalProcessingTechnology', compact('activatedcarbonproduction', 'co2removal', 'carboncapture'));
    }
    public function LingkupBisnisGasOilService()
    {

        $drillingwastewatertreatment = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/drilingwastewatertreatment/drilling-waste-water-treatment.jpg',
                'title_key' => 'PERTAMINA EP',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/drilingwastewatertreatment/drilling-waste-water-treatment2.jpg',
                'title_key' => 'PERTAMINA EP',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/drilingwastewatertreatment/drilling-waste-water-treatment3.jpg',
                'title_key' => 'PERTAMINA EP',
            ],

        ];

        $engineeringprocurement = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/engineeringprocurement&construction(epc)/after-treatment-fix-cpp-donggi-pertamina1.jpg',
                'title_key' => 'AFTER TREATMENT FIX UNIT CPP DONGGI PERTAMINA',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/engineeringprocurement&construction(epc)/after-treatment-fix-cpp-gundih-pertamina1.jpg',
                'title_key' => 'AFTER TREATMENT FIX UNIT CPP GUNDIH PERTAMINA',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/engineeringprocurement&construction(epc)/after-treatment-fix-cpp-gundih-pertamina2.jpg',
                'title_key' => 'AFTER TREATMENT FIX UNIT CPP GUNDIH PERTAMINA',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/engineeringprocurement&construction(epc)/after-treatment-fix-cpp-matindok-pertamina1.jpg',
                'title_key' => 'AFTER TREATMENT FIX UNIT CPP MATINDOK PERTAMINA',
            ],
        ];

        $filtrationservice = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/filtrationservice/FILTRATION 1.jpg',
                'title_key' => 'RAW WATER',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/filtrationservice/FILTRATION 2.png',
                'title_key' => 'REJECT WATER',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/filtrationservice/FILTRATION 3.png',
                'title_key' => 'TREATED WATER',
            ],
        ];
        $mobiledesalinationplant = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/mobiledesalinationplant/mdp1.jpg',
                'title_key' => 'COCOCO PHILLIPS INDONESIA',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/mobiledesalinationplant/mdp2.png',
                'title_key' => 'COCOCO PHILLIPS INDONESIA',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/mobiledesalinationplant/offshore.png',
                'title_key' => 'MEDCO ENERGI NATUNA (OFFSHORE)',
            ],
        ];
        $plantturnaround = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/plantturnarroundservicemechanicalcleaning/cpp-donggi.jpg',
                'title_key' => 'CLEANING H₂S ABSORBER CPP DONGGI-MATINDOK',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/plantturnarroundservicemechanicalcleaning/cpp-donggi2.jpg',
                'title_key' => 'TURN AROUND CPP DONGGI – MECHANICAL CLEANING CPP GUNDIH, PERTAMINA EP',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/plantturnarroundservicemechanicalcleaning/cpp-donggi3.jpg',
                'title_key' => 'TURN ARROUND CPP DONGGI',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/plantturnarroundservicemechanicalcleaning/cpp-gundih.jpg',
                'title_key' => 'CLEANING BSRU CPP GUNDIH',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/OilGasService/plantturnarroundservicemechanicalcleaning/cpp-gundih3.jpg',
                'title_key' => 'MECHANICAL CLEANING CPP GUNDIH',
            ],
        ];
        return view("page.LingkupBisnisGasOilService", compact('drillingwastewatertreatment', 'engineeringprocurement', 'filtrationservice', 'mobiledesalinationplant', 'plantturnaround'));
    }
    public function hubungikami()
    {


        $lokasi = [
            [
                'title' => 'PT Aimtopindo Nuansa Kimia Main Office',
                'short' => 'PT Aimtopindo Nuansa Kimia Main Office',
                'alamat' => "Kompleks Perkantoran Puteraco Gading Regency Kav. A.II-No. 10, Jl. Soekarno Hatta, Bandung,40292",
                'phone' => '(0622)27305497',
                'email' => 'info@aimtopindo.co.id',
                'map' => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d31684.85069597392!2d107.6353492!3d-6.9375628!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e600c8b032b1%3A0x74e8d22456fed5bf!2sPT.%20Aimtopindo%20Nuansa%20Kimia!5e0!3m2!1sid!2sid!4v1769563386008!5m2!1sid!2sid',
            ],
            [
                'title' => 'PT Aimtopindo Nuansa Kimia Workshop',
                'short' => 'PT Aimtopindo Nuansa Kimia Workshop',
                'alamat' => "Kawasan Industri De Primaterra Blok B4 No. 5-6, Jl. Raya Sapan Kelurahan No.8, RT.001/RW.001, Tegalluar, Bojongsoang, Bandung Regency, West Java 40241",
                'phone' => '-',
                'email' => '-',
                'map' => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d31682.465984824037!2d107.6539909!3d-6.9729131!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68c267362eee0f%3A0x123f7af609c19ee!2sPT%20Aimtopindo%20Nuansa%20Kimia!5e0!3m2!1sid!2sid!4v1769565039554!5m2!1sid!2sid',
            ],
            [
                'title' => 'PT Aimtopindo Nuansa Kimia Field Office Donggi',
                'short' => 'PT Aimtopindo Nuansa Kimia Field Office Donggi',
                'alamat' => "Jl. Trans Sulawesi, Desa Pandanwangi, Kec. Toili Barat, Sulawesi Tengah",
                'phone' => '-',
                'email' => '-',
                'map' => 'https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3988.4002580434308!2d122.3086127749661!3d-1.5276419984580476!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMcKwMzEnMzkuNSJTIDEyMsKwMTgnNDAuMyJF!5e0!3m2!1sen!2sid!4v1772091158607!5m2!1sen!2sid',
            ],
            [
                'title' => 'PT Aimtopindo Nuansa Kimia Field Office Cepu',
                'short' => 'PT Aimtopindo Nuansa Kimia Field Office Cepu',
                'alamat' => "Desa Sumber, Kecamatan Kradenan, Kab. Blora, Jawa Tengah",
                'phone' => '-',
                'email' => '-',
                'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31666.12563963435!2d111.44748999999999!3d-7.21049995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e775e4b3b868861%3A0xe42cac7ed94792ad!2sSumber%2C%20Kacamatan%20Sub-District%2C%20Kabupaten%20Blora%2C%20Jawa%20Tengah!5e0!3m2!1sid!2sid!4v1769565701865!5m2!1sid!2sid',
            ],
        ];

        return view('page.HubungiKami', compact('lokasi'));
    }
    public function Galeri2(Request $request)
    {
        $PilihKategori = $request->get('kategori');

        // Sidebar (slug => translation key)
        $kategori = [
            'penghargaan' => 'app.Penghargaan',
            'publikasi' => 'app.Publikasi',
            'kegiatan-eksternal' => 'app.Kegiatan_Eksternal',
            'kegiatan-internal' => 'app.Kegiatan_Internal',
            'fasilitas' => 'app.Fasilitas',
        ];

        // Mapping slug ke kategori data
        $mapKategori = [
            'penghargaan' => 'sertifikasi',
            'publikasi' => 'publikasi',
            'kegiatan-eksternal' => 'eksternal',
            'kegiatan-internal' => 'internal',
            'fasilitas' => 'fasilitas',
        ];

        // Data galeri
        $data = collect([

            // -------------------------------------------
            // Penghargaan
            // -------------------------------------------

            [
                'kategori' => 'sertifikasi',
                'title' => 'Penghargaan Best HSSE Performance dalam kegiatan HSSE Contractor Communication Forum 2025',
                'photos' => [
                    'asset/Galeri/Sertifikat/Penghargaan_Best_HSSE_Performance_Pertamina_EP_CPP_DMF.jpeg',
                ]
            ],
            [
                'kategori' => 'sertifikasi',
                'title' => 'Sertfikat 2nd PlaceEORLAB Innovation KementrianESDM 2022',
                'photos' => [
                    '/asset/Galeri/Sertifikat/Sertfikat_2nd_PlaceEORLAB_Innovation_KementrianESDM_2022.jpg',
                ]
            ],
            [
                'kategori' => 'sertifikasi',
                'title' => 'PB Presentasi Teknologi Bio surfaktan Mikroba EOR presentasi IATMI 2019',
                'photos' => [
                    'asset/Galeri/Sertifikat/PB_Presentasi-Teknologi-Bio-surfaktan-Mikroba-EOR_presentasi-IATMI-2019.jpg',
                ]
            ],
            [
                'kategori' => 'sertifikasi',
                'title' => 'Penghargaan Satuan Kerja Khusus Minyak dan Gas 2019',
                'photos' => [
                    'asset/Galeri/Sertifikat/PG_SKK-MIGAS-2019.jpg',
                ]
            ],
            [
                'kategori' => 'sertifikasi',
                'title' => 'Penghargaan Rintisan Teknologi 2018',
                'photos' => [
                    'asset/Galeri/Sertifikat/Penghargaan_Rintisan_Teknologi_2018.jpg',
                ]
            ],
            [
                'kategori' => 'sertifikasi',
                'title' => 'Sertifikat Penghargaan Rintisan Teknologi Industri 2018',
                'photos' => [
                    '/asset/Galeri/Sertifikat/Sertifikat_Penghargaan_Rintisan_Teknologi_Industri_2018.png',
                ]
            ],
            [
                'kategori' => 'sertifikasi',
                'title' => 'Penghargaan rintisan teknologi 2016',
                'photos' => [
                    'asset/Galeri/Sertifikat/PG_rintisan-teknologi-2016.jpg',
                ]
            ],

            [
                'kategori' => 'sertifikasi',
                'title' => 'Sertifikat Penghargaan Rintisan Teknologi Industri 2016',
                'photos' => [
                    '/asset/Galeri/Sertifikat/Sertifikat_Penghargaan_Rintisan_Teknologi_Industri_2016.png',
                ]
            ],
            [
                'kategori' => 'sertifikasi',
                'title' => 'PB Solid Phase Extraction ( SPE ) 2015',
                'photos' => [
                    'asset/Galeri/Sertifikat/PB_SPE-2015.jpg',
                ]
            ],

            // -------------------------------------------
            // Publikasi
            // -------------------------------------------

            [
                'kategori' => 'publikasi',
                'title' => 'Best Performance dalam Kegiatan HSSE Contractor Communication Forum 2025 ',
                'photos' => [
                    '/asset/Galeri/Publikasi/Best_Performance_HSSE_Contractor.jpg',
                ]
            ],
            [
                'kategori' => 'publikasi',
                'title' => 'Penghargaan Ganesa Widya Jasa Utama Juli 2025',
                'photos' => [
                    '/asset/Galeri/Publikasi/Penghargaan_Ganesa_Widya_Jasa_Utama.jpg',
                ]
            ],
            [
                'kategori' => 'publikasi',
                'title' => 'Kerjasama Dengan Institute Pendidikan ITB 2024',
                'photos' => [
                    '/asset/Galeri/Publikasi/KerjaSamaInstitut_Pendidikan.jpg',
                ]
            ],
            [
                'kategori' => 'publikasi',
                'title' => 'Photo 2nd PlaceEORLAB Innovation KementrianESDM 2022',
                'photos' => [
                    '/asset/Galeri/Publikasi/Photo_2nd_PlaceEORLAB_Innovation_KementrianESDM_2022.jpg',
                ]
            ],
            [
                'kategori' => 'publikasi',
                'title' => '(Belum ada title) ',
                'photos' => [
                    '/asset/Galeri/Publikasi/KerjaSamaWithPertaminaGE_1.jpg',
                ]
            ],
            [
                'kategori' => 'publikasi',
                'title' => 'PB Workshop Production Enhancement Technology SKK Migas 2019',
                'photos' => [
                    'asset/Galeri/Publikasi/PB_Workshop-Production-Enhancement-Technology-SKK-Migas-2019.jpg',
                ]
            ],

            [
                'kategori' => 'publikasi',
                'title' => 'Photo KerjaSama Bersama Pt Pertamina EP',
                'photos' => [
                    '/asset/Galeri/Publikasi/Photo_KerjaSamaWith_PtPertaminaEP_1.jpg',
                ]
            ],
            [
                'kategori' => 'publikasi',
                'title' => 'Photo KerjaSama Bersama Pt Thorchon',
                'photos' => [
                    '/asset/Galeri/Publikasi/PhotoKerjasamaWithPtThorchon_1.png',
                ]
            ],

            // -------------------------------------------
            // Kegiatan Eksternal
            // -------------------------------------------

            [
                'kategori' => 'eksternal',
                'title' => 'Kolaborasi dengan Institute Pendidikan Telkom (2026)',
                'photos' => [
                    'asset/Galeri/Kegiatan/INSTITUTE/Kolaborasi_di_Bidang_Pendidikan_(TELKOM)/ (1).jpeg',
                    'asset/Galeri/Kegiatan/INSTITUTE/Kolaborasi_di_Bidang_Pendidikan_(TELKOM)/ (3).jpeg',
                    'asset/Galeri/Kegiatan/INSTITUTE/Kolaborasi_di_Bidang_Pendidikan_(TELKOM)/ (4).jpeg',
                ]
            ],
            [
                'kategori' => 'eksternal',
                'title' => 'Konstribusi Ke Yayasan SSB Al-Azhar  ( 14 januari 2026 )',
                'photos' => [
                    'asset/Galeri/CSR/Kontribusi_SSB_di_Al_Azhar/ (1).jpeg',
                    'asset/Galeri/CSR/Kontribusi_SSB_di_Al_Azhar/ (2).jpeg',
                    'asset/Galeri/CSR/Kontribusi_SSB_di_Al_Azhar/ (3).jpeg',
                ]
            ],
            [
                'kategori' => 'eksternal',
                'title' => 'HSSE Contractor Communication Forum 2025 di PT Pertamina EP Cepu Zona 11 (November 2025)',
                'photos' => [
                    '/asset/Galeri/Kegiatan/HSSE_Contractor_Communication_Forum_2025_PTPertaminaCepuZona11_November_2025/ (2).png',
                    '/asset/Galeri/Kegiatan/HSSE_Contractor_Communication_Forum_2025_PTPertaminaCepuZona11_November_2025/ (1).png',
                    '/asset/Galeri/Kegiatan/HSSE_Contractor_Communication_Forum_2025_PTPertaminaCepuZona11_November_2025/ (1).mp4',
                ]
            ],
            [
                'kategori' => 'eksternal',
                'title' => 'HSSE Contractor Communication Forum 2025 , PT Pertamina EP Zona 13 ( November 2025 )',
                'photos' => [
                    '/asset/Galeri/Kegiatan/HSSE_Communication_Forum_2025_PTPertaminaEPZona13_13Nov/21.png',
                    '/asset/Galeri/Kegiatan/HSSE_Communication_Forum_2025_PTPertaminaEPZona13_13Nov/19.png',
                    '/asset/Galeri/Kegiatan/HSSE_Communication_Forum_2025_PTPertaminaEPZona13_13Nov/20.png',
                ]
            ],
            [
                'kategori' => 'eksternal',
                'title' => 'Kolaborasi dengan Institute Pendidikan ITB (2025)',
                'photos' => [
                    'asset/Galeri/Kegiatan/INSTITUTE/Kolaborasi_di_Bidang_Pendidikan_(ITB)/ (4).png',
                    'asset/Galeri/Kegiatan/INSTITUTE/Kolaborasi_di_Bidang_Pendidikan_(ITB)/ (2).png',
                    'asset/Galeri/Kegiatan/INSTITUTE/Kolaborasi_di_Bidang_Pendidikan_(ITB)/ (3).png',
                ]
            ],
            [
                'kategori' => 'eksternal',
                'title' => 'WORKSHOP IMPLEMENTASI BIOFERTILIZER ( - )',
                'photos' => [
                    '/asset/Galeri/Kegiatan/Implementasi_Bio/ (5).jpg',
                    '/asset/Galeri/Kegiatan/Implementasi_Bio/ (2).jpg',
                    '/asset/Galeri/Kegiatan/Implementasi_Bio/ (3).jpg',
                ]
            ],

            [
                'kategori' => 'eksternal',
                'title' => 'Kegiatan Pelestarian Lingkungan ( 2 Maret 2018 )',
                'photos' => [
                    '/asset/Galeri/CSR/Masyarakat/Penanaman_Pohon_1.jpg',
                    '/asset/Galeri/CSR/Masyarakat/Penanaman_Pohon_2.jpg',
                ]
            ],
            [
                'kategori' => 'eksternal',
                'title' => 'Kegiatan Rehabilitasi Bantuan Kepada Korban Bencana Alam ( - )',
                'photos' => [
                    '/asset/Galeri/CSR/Masyarakat/Rehabilitas_Korban_Bencana.jpg',
                ]
            ],

            // -------------------------------------------
            // Kegiatan internal
            // -------------------------------------------

            [
                'kategori' => 'internal',
                'title' => 'pelatihan Confined Space Entry & Rescue ( September 2025 )',
                'photos' => [
                    '/asset/Galeri/Kegiatan/Confined_Space/ (1).png',
                    '/asset/Galeri/Kegiatan/Confined_Space/ (2).png',
                    '/asset/Galeri/Kegiatan/Confined_Space/ (3).png',
                ]
            ],
            [
                'kategori' => 'internal',
                'title' => 'Departemen HSE menyelenggarakan kegiatan Pengecekan Kesehatan Dasar',
                'photos' => [
                    'asset/Galeri/Kegiatan/Pengecekan_Kesehatan/ (1).jpg',
                    'asset/Galeri/Kegiatan/Pengecekan_Kesehatan/ (2).jpg',
                ]
            ],
            [
                'kategori' => 'internal',
                'title' => 'Pelatihan Dasar Fire Fighting ',
                'photos' => [
                    '/asset/Galeri/Kegiatan/Basic_Fire_Fighting/ (1).png',
                    '/asset/Galeri/Kegiatan/Basic_Fire_Fighting/ (5).png',
                    '/asset/Galeri/Kegiatan/Basic_Fire_Fighting/ (4).png',
                ]
            ],
            [
                'kategori' => 'internal',
                'title' => 'Kegiatan Olahraga Bersama',
                'photos' => [
                    '/asset/Galeri/Kegiatan/Olahraga/1.jpeg',
                ]
            ],
        ]);



        // Filter jika ada kategori
        if ($PilihKategori && isset($mapKategori[$PilihKategori])) {
            $data = $data->where('kategori', $mapKategori[$PilihKategori])->values();
        }

        // Pagination manual
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 6;

        $currentItems = $data->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $poto = new LengthAwarePaginator(
            $currentItems,
            $data->count(),
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'query' => request()->query()
            ]
        );

        return view('page.Galeri2', compact('kategori', 'poto', 'PilihKategori'));
    }
}

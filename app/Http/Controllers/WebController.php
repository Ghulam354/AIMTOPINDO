<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebController extends Controller
{
    public function HalamanUtama()
    {

        $partners1 = [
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

        $partners2 = [
            [
                'name' => 'PERTAMINA',
                'logo' => '/asset/kerja_sama/PERTAMINA.png',
            ],
            [
                'name' => 'PERTAMINA GEOTHERMAL',
                'logo' => '/asset/kerja_sama/PERTAMINAG.png',
            ],
            [
                'name' => 'Sekolah Tinggi Ilmu Kesehatan',
                'logo' => '/asset/kerja_sama/STIKES.png',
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

        return view("page.HalamanUtama", compact('partners1', 'partners2'));
    }

    public function LingkupBisnisBioteknologi()
    {

        $microbialremovalh2s = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_h2s_removal/bsru-cpp-donggi.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_h2s_removal/bsru-cpp-gundih.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_h2s_removal/bsru-cpp-matindok.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_h2s_removal/h2s-removal-ncg-pltp.jpg',
            ],
        ];

        $microbialenchancedoilrecovery = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_enhanced_oil_recovery/jatibarang-field.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_enhanced_oil_recovery/jirak-field.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_enhanced_oil_recovery/kawengan-field.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_enhanced_oil_recovery/mangunjaya-field.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_enhanced_oil_recovery/melibur-field.jpg',
            ],

            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_enhanced_oil_recovery/nglobo-field.jpg',
            ],
        ];

        $microbialwatertreatment = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_water_treatment/balongan-pertamina-ep.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_water_treatment/ipal-ogt-balongan-pertamina-ep.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_water_treatment/perochina-jabung-jambi.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/microbial_water_treatment/wtp-menggung-pertamina-ep.jpg',
            ],
        ];
        $biofertilizer = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/bio_fertilizer/integrated-farming-donggi-cepu2.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/bio_fertilizer/integrated-farming-donggi-cepu3.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/bio_fertilizer/shelter-bio-sulfur.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/bio_fertilizer/solid-fertilizer-plant.jpg',
            ],
        ];
        $pemurnianbiogas = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/pemurnian_biogas/pemurnian-biogas-menjadi-biomethan-ptpn-5-1.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/pemurnian_biogas/pemurnian-biogas-menjadi-biomethan-ptpn-5-2.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/pemurnian_biogas/pemurnian-biogas-menjadi-biomethan-ptpn-5-3.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/biotechnology/pemurnian_biogas/pemurnian-biogas-menjadi-biomethan-ptpn-5-4.jpg',
            ],
        ];
        return view("page.LingkupBisnisBioteknologi", compact('microbialremovalh2s', 'microbialenchancedoilrecovery', 'microbialwatertreatment', 'biofertilizer', 'pemurnianbiogas'));
    }

    public function LingkupBisnisNonChemicalProcessingTechnology()
    {
        $activatedcarbonproduction = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/activated_carbon_production/activated-carbon-plant-garut.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/activated_carbon_production/activated-carbon-plant-garut2.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/activated_carbon_production/activated-carbon-plant-manado.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/activated_carbon_production/activated-carbon-production1.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/activated_carbon_production/activated-carbon-production2.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/activated_carbon_production/activated-carbon-replacement.jpg',
            ],
        ];

        $co2removal = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/co2_removal/co2-removal-pertamina-ep-randegan.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/co2_removal/co2-removal-pertamina-ep-randegan2.png',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/co2_removal/co2-removal-psa.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/co2_removal/co2-removal-psa2.jpg',
            ],
        ];

        $carboncapture = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/carbon_capture_& _utilization/carbon-capture-2.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/carbon_capture_& _utilization/carbon-capture-3.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/carbon_capture_& _utilization/carbon-capture-4.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/nonchemicaltechnology/carbon_capture_& _utilization/carbon-capture.jpg',
            ],
        ];
        return view('page.LingkupBisnisNonChemicalProcessingTechnology', compact('activatedcarbonproduction', 'co2removal', 'carboncapture'));
    }

    public function LingkupBisnisGasOilService()
    {

        $drillingwastewatertreatment = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/drilingwastewatertreatment/drilling-waste-water-treatment.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/drilingwastewatertreatment/drilling-waste-water-treatment2.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/drilingwastewatertreatment/drilling-waste-water-treatment3.jpg',
            ],

        ];

        $engineeringprocurement = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/engineeringprocurement&construction(epc)/after-treatment-fix-cpp-donggi-pertamina1.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/engineeringprocurement&construction(epc)/after-treatment-fix-cpp-donggi-pertamina2.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/engineeringprocurement&construction(epc)/after-treatment-fix-cpp-gundih-pertamina1.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/engineeringprocurement&construction(epc)/after-treatment-fix-cpp-gundih-pertamina2.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/engineeringprocurement&construction(epc)/after-treatment-fix-cpp-matindok-pertamina1.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/engineeringprocurement&construction(epc)/after-treatment-fix-cpp-matindok-pertamina2.jpg',
            ],
        ];

        $filtrationservice = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/filtrationservice/FILTRATION 1.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/filtrationservice/FILTRATION 1.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/filtrationservice/FILTRATION 1.jpg',
            ],
        ];
        $mobiledesalinationplant = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/mobiledesalinationplant/mdp1.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/mobiledesalinationplant/mdp2.png',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/mobiledesalinationplant/offshore.png',
            ],
        ];
        $plantturnaround = [
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/plantturnarroundservicemechanicalcleaning/cpp-donggi.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/plantturnarroundservicemechanicalcleaning/cpp-donggi2.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/plantturnarroundservicemechanicalcleaning/cpp-donggi3.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/plantturnarroundservicemechanicalcleaning/cpp-gundih.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/plantturnarroundservicemechanicalcleaning/cpp-gundih2.jpg',
            ],
            [
                'img' => '/asset/galeri/lingkup_bisnis/oil&gasservice/plantturnarroundservicemechanicalcleaning/cpp-gundih3.jpg',
            ],
        ];
        return view("page.LingkupBisnisGasOilService", compact('drillingwastewatertreatment', 'engineeringprocurement', 'filtrationservice', 'mobiledesalinationplant', 'plantturnaround'));
    }

    public function ProfilPerusahaan()
    {

        $kegiatan = [
            '/asset/sdm/SDM-Fire-drill.jpeg',
            '/asset/sdm/SDM-Fire-drill2.jpeg',
            '/asset/sdm/SDM-Fire-drill3.jpeg',
            '/asset/sdm/SDM-Fire-drill4.jpeg',
            '/asset/sdm/SDM-training.jpeg',
        ];

        return view("page.TentangProfilPerusahaan", compact('kegiatan'));
    }
    public function SDM()
    {

        $timkami = [
            '/asset/sdm/Cleaning-BSRU-CPP-Gundih-j (1).jpg',
            '/asset/sdm/Cleaning-H2S-Absorber-CPP-Donggi-j.jpg',
            '/asset/sdm/SDM-Fire-drill.jpeg',
            '/asset/sdm/SDM-Fire-drill2.jpeg',
            '/asset/sdm/SDM-Fire-drill3.jpeg',
            '/asset/sdm/SDM-Fire-drill4.jpeg',
            '/asset/sdm/SDM-training.jpeg',
            '/asset/sdm/SDM6_JPG.jpg',
            '/asset/sdm/SDM7_JPG.jpg',
            '/asset/sdm/SDM8_J.jpg',
            '/asset/sdm/SDM9.jpeg',
            '/asset/sdm/SDM10.jpeg',
            '/asset/sdm/SDM11.jpeg',
        ];

        return view("page.TentangSDM", compact('timkami'));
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
                'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31907.268301970056!2d122.2543499270095!3d-1.5231754507778996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d85aa2f9607b60d%3A0x2c27ad64c738c93c!2sPandan%20Wangi%2C%20Kec.%20Toili%20Bar.%2C%20Kabupaten%20Banggai%2C%20Sulawesi%20Tengah!5e0!3m2!1sid!2sid!4v1769565479476!5m2!1sid!2sid',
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
    public function Galeri()
    {
        $penghargaan = [
            ['img' => 'asset/galeri/galeri2/penghargaan/PB_Presentasi-Teknologi-Bio-surfaktan-Mikroba-EOR_presentasi-IATMI-2019.jpg'],
            ['img' => 'asset/galeri/galeri2/penghargaan/PB_SPE-2015.jpg'],
            ['img' => 'asset/galeri/galeri2/penghargaan/PB_Workshop-Production-Enhancement-Technology-–-SKK-Migas-2019.jpg'],
            ['img' => 'asset/galeri/galeri2/penghargaan/PG_rintisan-teknologi-2016.jpg'],
            ['img' => 'asset/galeri/galeri2/penghargaan/PG_rintisan-teknologi-2018.jpg'],
            ['img' => 'asset/galeri/galeri2/penghargaan/PG_SKK-MIGAS-2019.jpg'],
        ];

        $sertifikathse = [
            ['img' => 'asset/sertifikat/ISO-9001-2015-n.jpg'],
            ['img' => 'asset/sertifikat/ISO-9001-2015.jpg'],
            ['img' => 'asset/sertifikat/ISO-14001-2015-n.jpg'],
            ['img' => 'asset/sertifikat/ISO-14001-2015.jpg'],
            ['img' => 'asset/sertifikat/ISO-45001-2018.jpg'],
            ['img' => 'asset/sertifikat/OHSAS-18001-2007.jpg'],
        ];

        $fasilitas = [
            ['img' => 'asset/galeri/galeri2/fasilitas/ACP_A-C-PLANT-GARUT-j.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/ACP_A-C-PLANT-MANADO-j.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/acp1-j.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/acp2-j.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/equi1.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/equi2-j.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/equi3.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/lab1.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/lab2.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/pilot-plan1-j.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/pilot-plan2.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/pilot-plan3-j.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/wrksh1-j.jpg'],
            ['img' => 'asset/galeri/galeri2/fasilitas/wrksh3-j.jpg'],
        ];

        $csr = [
            ['img' => 'asset/galeri/galeri2/csr/CSR-6.jpg'],
            ['img' => 'asset/galeri/galeri2/csr/csr-7.jpeg'],
            ['img' => 'asset/galeri/galeri2/csr/csr-8.jpeg'],
            ['img' => 'asset/galeri/galeri2/csr/csr-rehbilitasi-korban-bencana.jpg'],
            ['img' => 'asset/galeri/galeri2/csr/SDM5_JPG.jpg'],
        ];

        $penghargaanImgs = collect($penghargaan)
            ->pluck('img')
            ->map(fn($img) => asset($img))
            ->values()
            ->toArray();

        return view('page.Galeri', compact('penghargaan', 'sertifikathse','penghargaanImgs','fasilitas','csr'));
    }
}

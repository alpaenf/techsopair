<?php

namespace Database\Seeders;

use App\Models\Component;
use App\Models\ComponentPrice;
use App\Models\DamageCategory;
use App\Models\Device;
use App\Models\RepairGuide;
use App\Models\Symptom;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TechSoePairSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Demo User
        User::firstOrCreate(
            ['email' => 'user@techsoepair.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Damage Categories
        $categories = [
            [
                'name' => 'Layar',
                'slug' => 'layar',
                'description' => 'Kerusakan kaca luar, panel sentuh (digitizer), panel display LCD atau OLED, serta garis atau dead pixel.',
                'icon' => 'Smartphone',
            ],
            [
                'name' => 'Baterai',
                'slug' => 'baterai',
                'description' => 'Penurunan kapasitas baterai, baterai kembung, perangkat cepat panas, atau mati mendadak.',
                'icon' => 'BatteryCharging',
            ],
            [
                'name' => 'Kamera',
                'slug' => 'kamera',
                'description' => 'Kaca lensa retak, fokus tidak berfungsi, gambar buram, atau kamera blank hitam.',
                'icon' => 'Camera',
            ],
            [
                'name' => 'Port Charger',
                'slug' => 'port-charger',
                'description' => 'Pengisian daya longgar, tidak terdeteksi, charging lambat, atau pin konektor rusak.',
                'icon' => 'Cable',
            ],
            [
                'name' => 'Lainnya',
                'slug' => 'lainnya',
                'description' => 'Kerusakan tombol fisik, speaker, mikrofon, sinyal jaringan, atau casing belakang.',
                'icon' => 'Cpu',
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = DamageCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. Symptoms
        $symptomsData = [
            'layar' => [
                'Pemeriksaan Rutin: Layar jernih, sentuhan normal, dan kaca mulus (Kondisi Prima)',
                'Kaca depan retak tetapi sentuhan masih normal',
                'Layar retak parah dan sebagian sentuhan mati',
                'Layar bergaris warna-warni vertikal atau horizontal',
                'Layar blank hitam sama sekali tetapi mesin masih menyala',
                'Muncul bercak hitam (ink bleed) atau dead pixel',
                'Ghost touch (layar bergerak sendiri tanpa disentuh)',
                'Goresan / baret halus atau dalam pada kaca layar (Scratch)',
                'Noda permanen atau titik noda pada panel display (Stain / Spot)',
                'Residu minyak atau rembesan cairan pada layar dan bodi (Oil Contamination)',
            ],
            'baterai' => [
                'Pemeriksaan Rutin: Pengisian daya normal dan persentase baterai stabil (Kondisi Prima)',
                'Persentase baterai turun drastis dalam waktu singkat',
                'Perangkat mati mendadak saat baterai masih 20-30%',
                'Bagian belakang perangkat menggelembung atau layar terangkat',
                'Perangkat cepat terasa panas meskipun hanya penggunaan ringan',
                'Hanya bisa menyala jika kabel charger terhubung terus-menerus',
            ],
            'kamera' => [
                'Pemeriksaan Rutin: Lensa jernih dan fokus kamera bekerja normal (Kondisi Prima)',
                'Kaca pelindung kamera luar pecah atau baret parah',
                'Kamera utama tidak bisa mengunci fokus (blurry/buram)',
                'Aplikasi kamera force close atau hanya menampilkan layar hitam',
                'Terdapat bintik hitam permanen pada hasil foto',
                'Kamera bergetar atau berbunyi mendesing saat dibuka (OIS error)',
            ],
            'port-charger' => [
                'Pemeriksaan Rutin: Port charger bersih dan koneksi kabel rapat normal (Kondisi Prima)',
                'Kabel charger harus diposisikan pada sudut tertentu agar terisi',
                'Perangkat tidak merespons sama sekali saat dihubungkan ke charger',
                'Pengisian daya sangat lambat (tidak masuk fast charging)',
                'Konektor USB-C / Lightning kendor atau terasa goyang',
                'Muncul peringatan kelembapan atau cairan terus-menerus',
            ],
            'lainnya' => [
                'Pemeriksaan Rutin: Perangkat berfungsi normal dan bodi mulus tanpa keluhan (Kondisi Prima)',
                'Tombol power atau volume macet dan tidak membal',
                'Suara speaker pecah, kresek-kresek, atau tidak bersuara',
                'Mikrofon tidak menangkap suara saat panggilan telepon',
                'Sinyal Wi-Fi atau seluler sangat lemah dan sering terputus',
                'Backdoor kaca belakang pecah atau rangka bengkok',
            ],
        ];

        foreach ($symptomsData as $slug => $symptomsList) {
            $catId = $categoryModels[$slug]->id;
            foreach ($symptomsList as $symptomName) {
                Symptom::firstOrCreate([
                    'damage_category_id' => $catId,
                    'name' => $symptomName,
                ]);
            }
        }

        // 4. Devices & Components with Benchmark Pricing
        $devices = [
            [
                'brand' => 'Apple',
                'model' => 'iPhone 11',
                'estimated_market_value' => 3800000,
                'release_year' => 2019,
                'components' => [
                    ['name' => 'Layar LCD Original / OEM', 'category' => 'Layar', 'min' => 450000, 'max' => 750000, 'labor_min' => 100000, 'labor_max' => 150000],
                    ['name' => 'Baterai Pengganti Berkualitas', 'category' => 'Baterai', 'min' => 300000, 'max' => 500000, 'labor_min' => 75000, 'labor_max' => 125000],
                    ['name' => 'Modul Kamera Belakang', 'category' => 'Kamera', 'min' => 500000, 'max' => 850000, 'labor_min' => 100000, 'labor_max' => 150000],
                    ['name' => 'Konektor Charging Port Lightning', 'category' => 'Port Charger', 'min' => 200000, 'max' => 350000, 'labor_min' => 100000, 'labor_max' => 150000],
                ],
            ],
            [
                'brand' => 'Apple',
                'model' => 'iPhone 12',
                'estimated_market_value' => 5500000,
                'release_year' => 2020,
                'components' => [
                    ['name' => 'Layar OLED Super Retina OEM', 'category' => 'Layar', 'min' => 850000, 'max' => 1400000, 'labor_min' => 150000, 'labor_max' => 200000],
                    ['name' => 'Baterai Standar Berkualitas', 'category' => 'Baterai', 'min' => 350000, 'max' => 600000, 'labor_min' => 100000, 'labor_max' => 150000],
                    ['name' => 'Modul Kamera Belakang', 'category' => 'Kamera', 'min' => 700000, 'max' => 1100000, 'labor_min' => 150000, 'labor_max' => 200000],
                    ['name' => 'Fleksibel Port Lightning', 'category' => 'Port Charger', 'min' => 250000, 'max' => 450000, 'labor_min' => 100000, 'labor_max' => 150000],
                ],
            ],
            [
                'brand' => 'Apple',
                'model' => 'iPhone 13',
                'estimated_market_value' => 7800000,
                'release_year' => 2021,
                'components' => [
                    ['name' => 'Layar OLED Original Disassembled / High OEM', 'category' => 'Layar', 'min' => 1200000, 'max' => 2200000, 'labor_min' => 150000, 'labor_max' => 250000],
                    ['name' => 'Baterai Grade A+', 'category' => 'Baterai', 'min' => 450000, 'max' => 750000, 'labor_min' => 100000, 'labor_max' => 150000],
                    ['name' => 'Kamera Belakang Dual Sensor', 'category' => 'Kamera', 'min' => 900000, 'max' => 1400000, 'labor_min' => 150000, 'labor_max' => 200000],
                    ['name' => 'Port Lightning Flex Assembly', 'category' => 'Port Charger', 'min' => 300000, 'max' => 500000, 'labor_min' => 125000, 'labor_max' => 175000],
                ],
            ],
            [
                'brand' => 'Samsung',
                'model' => 'Galaxy S21 5G',
                'estimated_market_value' => 4200000,
                'release_year' => 2021,
                'components' => [
                    ['name' => 'Layar Dynamic AMOLED 2X', 'category' => 'Layar', 'min' => 1100000, 'max' => 1800000, 'labor_min' => 125000, 'labor_max' => 200000],
                    ['name' => 'Baterai 4000mAh OEM', 'category' => 'Baterai', 'min' => 250000, 'max' => 450000, 'labor_min' => 75000, 'labor_max' => 125000],
                    ['name' => 'Modul Triple Kamera', 'category' => 'Kamera', 'min' => 600000, 'max' => 950000, 'labor_min' => 100000, 'labor_max' => 150000],
                    ['name' => 'Papan Sub-board USB Type-C', 'category' => 'Port Charger', 'min' => 150000, 'max' => 300000, 'labor_min' => 75000, 'labor_max' => 125000],
                ],
            ],
            [
                'brand' => 'Samsung',
                'model' => 'Galaxy A54 5G',
                'estimated_market_value' => 3400000,
                'release_year' => 2023,
                'components' => [
                    ['name' => 'Layar Super AMOLED 120Hz', 'category' => 'Layar', 'min' => 750000, 'max' => 1250000, 'labor_min' => 100000, 'labor_max' => 150000],
                    ['name' => 'Baterai 5000mAh Original Service Pack', 'category' => 'Baterai', 'min' => 250000, 'max' => 400000, 'labor_min' => 75000, 'labor_max' => 100000],
                    ['name' => 'Kamera Utama 50MP OIS', 'category' => 'Kamera', 'min' => 400000, 'max' => 700000, 'labor_min' => 100000, 'labor_max' => 150000],
                    ['name' => 'Papan Konektor USB-C', 'category' => 'Port Charger', 'min' => 120000, 'max' => 250000, 'labor_min' => 75000, 'labor_max' => 100000],
                ],
            ],
            [
                'brand' => 'Xiaomi',
                'model' => 'Redmi Note 12',
                'estimated_market_value' => 1800000,
                'release_year' => 2023,
                'components' => [
                    ['name' => 'Layar AMOLED 120Hz', 'category' => 'Layar', 'min' => 350000, 'max' => 600000, 'labor_min' => 75000, 'labor_max' => 125000],
                    ['name' => 'Baterai BN5E 5000mAh', 'category' => 'Baterai', 'min' => 150000, 'max' => 280000, 'labor_min' => 50000, 'labor_max' => 100000],
                    ['name' => 'Modul Kamera Utama 50MP', 'category' => 'Kamera', 'min' => 250000, 'max' => 450000, 'labor_min' => 75000, 'labor_max' => 100000],
                    ['name' => 'Papan Bawah USB-C Charging', 'category' => 'Port Charger', 'min' => 80000, 'max' => 160000, 'labor_min' => 50000, 'labor_max' => 75000],
                ],
            ],
            [
                'brand' => 'Xiaomi',
                'model' => 'POCO X5 Pro 5G',
                'estimated_market_value' => 2700000,
                'release_year' => 2023,
                'components' => [
                    ['name' => 'Layar Flow AMOLED 120Hz', 'category' => 'Layar', 'min' => 600000, 'max' => 1050000, 'labor_min' => 100000, 'labor_max' => 150000],
                    ['name' => 'Baterai 5000mAh 67W Turbo', 'category' => 'Baterai', 'min' => 220000, 'max' => 380000, 'labor_min' => 75000, 'labor_max' => 100000],
                    ['name' => 'Kamera Utama 108MP', 'category' => 'Kamera', 'min' => 450000, 'max' => 750000, 'labor_min' => 100000, 'labor_max' => 125000],
                    ['name' => 'Papan Fleksibel USB-C', 'category' => 'Port Charger', 'min' => 100000, 'max' => 200000, 'labor_min' => 50000, 'labor_max' => 80000],
                ],
            ],
            [
                'brand' => 'Oppo',
                'model' => 'Reno 8 5G',
                'estimated_market_value' => 2900000,
                'release_year' => 2022,
                'components' => [
                    ['name' => 'Layar AMOLED 90Hz', 'category' => 'Layar', 'min' => 650000, 'max' => 1100000, 'labor_min' => 100000, 'labor_max' => 150000],
                    ['name' => 'Baterai 4500mAh 80W SuperVOOC', 'category' => 'Baterai', 'min' => 220000, 'max' => 380000, 'labor_min' => 75000, 'labor_max' => 100000],
                    ['name' => 'Sensor Kamera Sony IMX766', 'category' => 'Kamera', 'min' => 450000, 'max' => 800000, 'labor_min' => 100000, 'labor_max' => 150000],
                    ['name' => 'Port USB Type-C Board', 'category' => 'Port Charger', 'min' => 110000, 'max' => 220000, 'labor_min' => 60000, 'labor_max' => 90000],
                ],
            ],
            [
                'brand' => 'Vivo',
                'model' => 'V27 5G',
                'estimated_market_value' => 3100000,
                'release_year' => 2023,
                'components' => [
                    ['name' => 'Layar 3D Curved AMOLED 120Hz', 'category' => 'Layar', 'min' => 950000, 'max' => 1600000, 'labor_min' => 150000, 'labor_max' => 200000],
                    ['name' => 'Baterai 4600mAh 66W FlashCharge', 'category' => 'Baterai', 'min' => 240000, 'max' => 420000, 'labor_min' => 75000, 'labor_max' => 120000],
                    ['name' => 'Kamera Belakang 50MP OIS Sony IMX766V', 'category' => 'Kamera', 'min' => 550000, 'max' => 900000, 'labor_min' => 100000, 'labor_max' => 150000],
                    ['name' => 'Modul Port Charger Type-C', 'category' => 'Port Charger', 'min' => 120000, 'max' => 230000, 'labor_min' => 60000, 'labor_max' => 90000],
                ],
            ],
        ];

        foreach ($devices as $devData) {
            $device = Device::updateOrCreate(
                ['brand' => $devData['brand'], 'model' => $devData['model']],
                [
                    'estimated_market_value' => $devData['estimated_market_value'],
                    'release_year' => $devData['release_year'],
                    'is_active' => true,
                ]
            );

            foreach ($devData['components'] as $compData) {
                $component = Component::firstOrCreate(
                    ['device_id' => $device->id, 'name' => $compData['name']],
                    ['category' => $compData['category']]
                );

                ComponentPrice::firstOrCreate(
                    [
                        'component_id' => $component->id,
                        'quality_tier' => 'Original / OEM Benchmark',
                    ],
                    [
                        'price_min' => $compData['min'],
                        'price_max' => $compData['max'],
                        'labor_cost_min' => $compData['labor_min'],
                        'labor_cost_max' => $compData['labor_max'],
                        'price_type' => 'referensi',
                        'source' => 'TechSoePair Service Benchmark Q4 2026',
                        'updated_at_source' => now(),
                    ]
                );
            }
        }

        // 5. Repair Guides
        $guides = [
            [
                'title' => 'Cara Merawat Baterai Smartphone agar Tetap Sehat dan Awet',
                'slug' => 'cara-merawat-baterai-smartphone-awet',
                'category' => 'Baterai',
                'reading_time' => 5,
                'summary' => 'Pelajari kebiasaan pengisian daya yang benar untuk menjaga battery health smartphone dan memperlambat degradasi kimiawi baterai lithium.',
                'content' => "Baterai lithium-ion yang digunakan pada sebagian besar smartphone modern memiliki siklus pakai terbatas. Rata-rata baterai mempertahankan kapasitas optimalnya hingga sekitar 500 siklus pengisian penuh.

Berikut adalah prinsip utama menjaga kesehatan baterai:
1. Hindari baterai drop di bawah 20% secara rutin: Menguras baterai hingga 0% memberikan tekanan kimiawi yang lebih besar.
2. Batasi pengisian semalaman jika ponsel mudah panas: Gunakan fitur battery protection atau optimized battery charging bawaan sistem operasi.
3. Hindari menggunakan ponsel untuk bermain game berat saat sedang di-charge: Kombinasi panas dari prosesor dan proses pengisian mempercepat degradasi sel baterai.
4. Gunakan charger dan kabel dengan sertifikasi resmi: Charger berkualitas rendah sering kali menghasilkan arus yang tidak stabil.

Jika baterai smartphone Anda sudah menunjukkan tanda menggelembung atau mati mendadak pada persentase tertentu, segera lakukan penggantian di teknisi profesional untuk mencegah kerusakan komponen lain.",
            ],
            [
                'title' => 'Pertolongan Pertama saat Layar Smartphone Retak atau Tergores',
                'slug' => 'pertolongan-pertama-layar-smartphone-retak',
                'category' => 'Layar',
                'reading_time' => 4,
                'summary' => 'Langkah aman mengamankan data dan mencegah pecahan kaca menyebar ketika layar smartphone Anda mengalami retak atau benturan fisik.',
                'content' => "Layar smartphone terdiri dari beberapa lapisan: lapisan kaca terluar (glass), panel sentuh (digitizer), dan panel penampil gambar (LCD atau AMOLED).

Ketika smartphone terjatuh dan kaca mengalami retak:
1. Periksa fungsi sentuhan: Tes apakah area sentuhan masih responsif secara menyeluruh di seluruh permukaan.
2. Amankan data dengan segera: Lakukan backup kontak, foto, dan file penting ke cloud atau komputer sebelum kerusakan menyebar.
3. Tutup retakan dengan tempered glass atau selotip bening halus: Langkah ini mencegah serpihan kaca tajam melukai jari dan melindungi debu masuk ke celah panel display.
4. Hindari menekan area retak dengan keras: Tekanan berlebih dapat merusak lapisan AMOLED di bawah kaca, menyebabkan bercak hitam tinta permanen.

Diagnosis visual awal di TechSoePair dapat membantu Anda mengetahui apakah cukup mengganti kaca luar (glass replacement) atau harus mengganti satu modul layar utuh.",
            ],
            [
                'title' => 'Mengatasi Port Charger Kendor dan Masalah Pengisian Daya',
                'slug' => 'mengatasi-port-charger-kendor-dan-masalah-daya',
                'category' => 'Port Charger',
                'reading_time' => 4,
                'summary' => 'Panduan membersihkan kotoran serat di lubang USB-C atau Lightning secara aman tanpa merusak pin konektor listrik.',
                'content' => "Masalah pengisian daya kendor sering kali bukan disebabkan oleh kerusakan komponen internal, melainkan penumpukan serat kain atau debu yang memadat di bagian dalam port charger.

Cara membersihkan port pengisian dengan aman:
1. Matikan smartphone sepenuhnya sebelum membersihkan lubang port.
2. Gunakan tusuk gigi kayu halus atau sikat interdental kering berbulu sangat lembut.
3. Jangan pernah menggunakan jarum logam, klip kertas, atau peniti tajam, karena logam dapat memicu korsleting pada pin konektor.
4. Bersihkan serat secara perlahan dengan gerakan mencungkil ke arah luar.
5. Coba gunakan kabel charger lain untuk memastikan masalah bukan pada kabel.

Jika pin di dalam port sudah aus, patah, atau hangus karena korsleting, penggantian modul sub-board konektor adalah solusi yang aman dan terjangkau.",
            ],
            [
                'title' => 'Tips Merawat Modul Kamera Smartphone agar Tetap Jernih dan Tajam',
                'slug' => 'tips-merawat-modul-kamera-smartphone',
                'category' => 'Kamera',
                'reading_time' => 3,
                'summary' => 'Menjaga kebersihan lensa, mencegah goresan kaca kamera, dan melindungi sistem stabilizer OIS dari getaran ekstrem.',
                'content' => "Kamera smartphone modern memiliki sistem optik mikro yang sangat sensitif, termasuk motor fokus otomatis dan stabilisasi gambar optik (OIS).

Tips menjaga performa kamera:
1. Hindari menempatkan ponsel pada dudukan stang sepeda motor bermesin getaran tinggi tanpa vibration dampener, karena getaran dapat merusak giroskop motor OIS kamera.
2. Bersihkan kaca kamera menggunakan kain mikrofiber bersih. Hindari mengusap lensa dengan baju berbahan kasar yang mengandung partikel debu tajam.
3. Gunakan case pelindung yang memiliki bibir pelindung lebih tinggi dari tonjolan kamera (camera bump).
4. Hindari menembakkan laser langsung ke sensor kamera saat berada di konser atau acara pertunjukan.

Jika hasil foto terdapat bayangan hitam permanen yang tidak hilang setelah kaca dibersihkan, kemungkinan terdapat debu yang masuk ke dalam sensor atau piksel sensor mengalami kerusakan.",
            ],
            [
                'title' => 'Panduan Keputusan: Kapan Smartphone Lebih Layak Diperbaiki vs Diganti',
                'slug' => 'panduan-keputusan-repair-vs-replace-smartphone',
                'category' => 'Umum',
                'reading_time' => 6,
                'summary' => 'Rumus perhitungan rasio biaya perbaikan terhadap harga pasar perangkat bekas untuk menentukan keputusan finansial yang tepat.',
                'content' => "Menghadapi smartphone rusak sering kali menimbulkan dilema: apakah lebih baik mengeluarkan uang untuk servis, atau menambahkan anggaran untuk membeli unit baru?

Pedoman pertimbangan berdasarkan nilai ekonomis:
1. Rasio Biaya di Bawah 30%: Jika biaya estimasi servis kurang dari 30% dari nilai pasar smartphone saat ini, perbaikan sangat direkomendasikan karena memberikan efisiensi biaya tertinggi.
2. Rasio Biaya 30% hingga 50%: Perbaikan masih layak dipertimbangkan jika perangkat masih menerima update keamanan resmi dan performanya masih memenuhi kebutuhan sehari-hari.
3. Rasio Biaya di Atas 50%: Jika perbaikan melebihi 50% nilai pasar atau perangkat sudah berusia lebih dari 4 tahun tanpa dukungan update sistem operasi, membeli unit pengganti umumnya lebih menguntungkan dalam jangka panjang.

TechSoePair menghitung estimasi ini secara otomatis berdasarkan data referensi harga komponen dan nilai estimasi pasar perangkat Anda secara transparan.",
            ],
        ];

        foreach ($guides as $guide) {
            RepairGuide::updateOrCreate(['slug' => $guide['slug']], $guide);
        }
    }
}

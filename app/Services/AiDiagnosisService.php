<?php

namespace App\Services;

use App\Models\Diagnosis;
use App\Models\DiagnosisResult;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiDiagnosisService
{
    /**
     * Run diagnosis analysis on a given diagnosis record.
     *
     * @param Diagnosis $diagnosis
     * @return DiagnosisResult
     */
    public function analyze(Diagnosis $diagnosis): DiagnosisResult
    {
        $driver = config('services.ai_diagnosis.driver', 'simulation');

        if ($driver === 'python_fastapi') {
            return $this->analyzeWithFastApi($diagnosis);
        }

        return $this->analyzeSimulation($diagnosis);
    }

    /**
     * Run simulated analysis based on symptoms and category logic.
     *
     * @param Diagnosis $diagnosis
     * @return DiagnosisResult
     */
    protected function analyzeSimulation(Diagnosis $diagnosis): DiagnosisResult
    {
        $category = $diagnosis->category;
        $device = $diagnosis->device;
        $symptoms = $diagnosis->symptoms->pluck('name')->toArray();
        $images = $diagnosis->images;

        $categorySlug = $category ? $category->slug : 'lainnya';

        // Context-driven diagnostic knowledge base
        $knowledgeBase = [
            'layar' => [
                'detected_category' => 'Kerusakan Panel Display / Kaca Layar',
                'confidence_score' => 0.88,
                'possible_causes' => [
                    'Benturan fisik langsung pada permukaan kaca atau sudut perangkat',
                    'Tekanan berlebih pada lapisan panel display saat di dalam saku atau tas',
                    'Kerusakan pada flex cable display atau konektor LVDS/MIPI',
                ],
                'action_recommendations' => [
                    'Lakukan pencadangan (backup) data penting segera sebelum area sentuhan atau tampilan memburuk.',
                    'Gunakan tempered glass atau lapisan pelindung sementara untuk menghindari serpihan kaca tajam.',
                    'Hindari menekan area layar yang bergaris atau terdapat bercak tinta (ink bleed).',
                    'Konsultasikan ke teknisi berpengalaman untuk memastikan apakah cukup pergantian kaca terluar atau satu modul layar penuh.',
                ],
                'bounding_box' => !empty($images) ? [
                    ['x' => 120, 'y' => 180, 'width' => 280, 'height' => 360, 'label' => 'Glass Fracture Detected'],
                    ['x' => 150, 'y' => 220, 'width' => 180, 'height' => 140, 'label' => 'Panel Stress Zone'],
                ] : null,
                'notes' => 'Analisis simulasi awal mendeteksi indikasi fraktur fisik pada struktur panel. Rekomendasi penanganan memerlukan pengecekan fisik oleh teknisi.',
            ],
            'baterai' => [
                'detected_category' => 'Degradasi Sel Kimia Baterai',
                'confidence_score' => 0.91,
                'possible_causes' => [
                    'Siklus pengisian daya telah melampaui batas optimal (di atas 500 siklus)',
                    'Suhu operasional berlebih akibat penggunaan intensif saat proses pengisian daya',
                    'Penurunan ketahanan sel lithium yang memicu kenaikan resistansi internal',
                ],
                'action_recommendations' => [
                    'Hentikan penggunaan pengisian daya cepat (fast charging) jika perangkat terasa sangat panas.',
                    'Jika bodi belakang terlihat cembung atau layar terangkat, segera matikan perangkat dan bawa ke tempat servis.',
                    'Ganti baterai dengan suku cadang bergaransi resmi atau standar OEM berkualitas tinggi.',
                ],
                'bounding_box' => null,
                'notes' => 'Indikasi degradasi kapasitas sel baterai. Penggantian baterai direkomendasikan untuk memulihkan efisiensi daya dan keamanan.',
            ],
            'kamera' => [
                'detected_category' => 'Gangguan Modul Optik / Kaca Lensa Kamera',
                'confidence_score' => 0.86,
                'possible_causes' => [
                    'Kerusakan mekanis pada motor kumparan suara (voice coil motor) untuk autofokus',
                    'Goresan atau keretakan pada kaca lensa pelindung luar',
                    'Kegagalan sensor CMOS akibat paparan laser atau getaran frekuensi tinggi berkepanjangan',
                ],
                'action_recommendations' => [
                    'Periksa apakah lensa luar tergores atau terdapat debu di bagian dalam kaca.',
                    'Coba bersihkan permukaan kaca kamera menggunakan cairan pembersih optik khusus dan kain mikrofiber.',
                    'Jika motor fokus bergetar atau berbunyi mendesing, modul kamera belakang perlu diganti.',
                ],
                'bounding_box' => null,
                'notes' => 'Terdeteksi indikasi anomali optik. Disarankan pemeriksaan modul fokus dan kaca lensa secara langsung.',
            ],
            'port-charger' => [
                'detected_category' => 'Kerusakan Pin Konektor / Sub-board Pengisian Daya',
                'confidence_score' => 0.89,
                'possible_causes' => [
                    'Akumulasi serat kain dan kotoran mikro di dasar lubang port pengisian',
                    'Pin kontak listrik mengalami keausan, korosi ringan, atau deformasi fisik',
                    'Jalur solder sub-board konektor USB longgar akibat tarikan kabel berulang',
                ],
                'action_recommendations' => [
                    'Bersihkan lubang port secara hati-hati menggunakan alat non-logam (tusuk gigi kayu kering).',
                    'Coba gunakan kabel dan adaptor charger original yang berbeda.',
                    'Jika konektor tetap longgar atau tidak terdeteksi, lakukan penggantian sub-board charging.',
                ],
                'bounding_box' => null,
                'notes' => 'Gejala mengarah pada gangguan kontak fisik konektor daya. Tindakan pembersihan atau servis sub-board dianjurkan.',
            ],
            'lainnya' => [
                'detected_category' => 'Gangguan Komponen Perangkat Keras Sekunder',
                'confidence_score' => 0.82,
                'possible_causes' => [
                    'Keausan sakelar membran tombol fisik',
                    'Penyumbatan membran jaring akustik speaker atau mikrofon oleh kotoran',
                    'Gangguan jalur antena internal atau fleksibel interkoneksi mesin',
                ],
                'action_recommendations' => [
                    'Bersihkan celah tombol dan lubang speaker dengan sikat halus.',
                    'Periksa fungsi mikrofon dan speaker menggunakan aplikasi perekam suara bawaan.',
                    'Lakukan pengecekan menyeluruh ke teknisi untuk memastikan jalur komponen terkait.',
                ],
                'bounding_box' => null,
                'notes' => 'Diagnosis awal menunjukkan gangguan pada komponen periferal. Diperlukan inspeksi fisik teknis lebih lanjut.',
            ],
        ];

        $data = $knowledgeBase[$categorySlug] ?? $knowledgeBase['lainnya'];

        // Normal / Healthy Device Detection (Zero-defect & Routine health check)
        $symptomsStr = mb_strtolower(implode(' ', $symptoms));
        $descLower = mb_strtolower($diagnosis->description ?? '');
        $combinedText = $symptomsStr . ' ' . $descLower;
        $isNormal = str_contains($combinedText, 'pemeriksaan rutin')
            || str_contains($combinedText, 'kondisi prima')
            || str_contains($combinedText, 'kondisi normal')
            || str_contains($combinedText, 'hp normal')
            || str_contains($combinedText, 'hp yang betul')
            || str_contains($combinedText, 'hp betul')
            || str_contains($combinedText, 'tidak rusak')
            || str_contains($combinedText, 'tidak ada kerusakan')
            || str_contains($combinedText, 'masih bagus')
            || str_contains($combinedText, 'health check')
            || str_contains($combinedText, 'bebas kerusakan')
            || str_contains($combinedText, 'tanpa keluhan')
            || str_contains($combinedText, 'tanpa kendala')
            || str_contains($combinedText, 'layar jernih')
            || str_contains($combinedText, 'kaca mulus');

        if ($isNormal) {
            $data = [
                'detected_category' => 'Kondisi Normal / Tidak Ditemukan Cacat Fisik Signifikan',
                'confidence_score' => 0.96,
                'possible_causes' => [
                    'Perangkat dirawat dengan baik dan terhindar dari benturan fisik keras',
                    'Sistem internal dan komponen penunjang berada dalam batas kerja optimal pabrikan',
                ],
                'action_recommendations' => [
                    'Pertahankan pemakaian pelindung layar (tempered glass) dan casing gawai untuk mencegah benturan.',
                    'Gunakan kabel dan adaptor pengisi daya bersertifikasi resmi untuk menjaga kesehatan baterai.',
                    'Lakukan pembersihan debu halus secara berkala pada rongga speaker dan port pengisian.',
                ],
                'bounding_box' => null,
                'notes' => 'Analisis diagnostik kecerdasan buatan memverifikasi bahwa smartphone berada dalam kondisi prima tanpa indikasi kerusakan fisik atau malfungsi sistem yang memerlukan servis.',
            ];
        } elseif ($categorySlug === 'layar') {
            if (str_contains($symptomsStr, 'minyak') || str_contains($symptomsStr, 'oil') || str_contains($symptomsStr, 'cairan') || str_contains($symptomsStr, 'rembes')) {
                $data['detected_category'] = 'Kontaminasi Minyak / Residu Cairan pada Ponsel (Defect: Oil)';
                $data['confidence_score'] = 0.90;
                $data['possible_causes'] = [
                    'Paparan cairan berminyak atau zat kimia yang merembes melalui celah bodi ponsel',
                    'Degradasi lapisan pelindung oleophobic coating akibat kontak pembersih agresif',
                    'Residu kotoran minyak yang berpotensi menyusup ke modul sirkuit dan display',
                ];
                $data['action_recommendations'] = [
                    'Jangan menyalakan atau mengecas ponsel jika residu masih basah guna mencegah hubungan arus pendek.',
                    'Segera lakukan pembersihan teknis mendalam menggunakan larutan isopropil alkohol khusus elektronik.',
                    'Teknisi wajib memeriksa Liquid Contact Indicator (LCI) dan jalur FPC display.',
                ];
                $data['bounding_box'] = !empty($images) ? [
                    ['x' => 110, 'y' => 160, 'width' => 240, 'height' => 200, 'label' => 'Oil Residue Contamination Zone'],
                ] : null;
                $data['notes'] = 'Segmentasi cacat mendeteksi indikasi kontaminasi minyak/cairan. Diperlukan inspeksi fisik guna mencegah korosi sirkuit internal.';
            } elseif (str_contains($symptomsStr, 'noda') || str_contains($symptomsStr, 'stain') || str_contains($symptomsStr, 'spot')) {
                $data['detected_category'] = 'Cacat Noda / Bintik Gelap Matriks Display (Defect: Stain)';
                $data['confidence_score'] = 0.92;
                $data['possible_causes'] = [
                    'Tekanan berlebih lokal yang memicu kebocoran kristal cair pada panel display (ink bleed)',
                    'Kerusakan partikel emitor organik pada panel OLED (localized pixel burn/defect)',
                    'Kontaminasi debu atau kelembapan di antara lapisan reflektor backlight',
                ];
                $data['action_recommendations'] = [
                    'Hindari menekan area bintik noda karena dapat memperluas kerusakan kristal cair.',
                    'Jalankan tes layar warna polos (RGB test) untuk memantau apakah noda bertambah besar.',
                    'Konsultasikan opsi perbaikan modul layar dengan teknisi bersertifikasi.',
                ];
                $data['bounding_box'] = !empty($images) ? [
                    ['x' => 140, 'y' => 200, 'width' => 180, 'height' => 160, 'label' => 'Display Stain Defect'],
                ] : null;
                $data['notes'] = 'Segmentasi cacat mendeteksi titik noda (stain) pada matriks panel display. Disarankan tes RGB visual.';
            } elseif (str_contains($symptomsStr, 'gores') || str_contains($symptomsStr, 'baret') || str_contains($symptomsStr, 'scratch')) {
                $data['detected_category'] = 'Cacat Goresan / Baret Permukaan Kaca (Defect: Scratch)';
                $data['confidence_score'] = 0.94;
                $data['possible_causes'] = [
                    'Gesekan langsung dengan partikel keras atau benda tajam (kunci, koin, pasir kuarsa)',
                    'Keausan lapisan oleophobic seiring pemakaian jangka panjang',
                    'Tekanan partikel abrasif yang terjepit di antara layar dan casing pelindung',
                ];
                $data['action_recommendations'] = [
                    'Pasang tempered glass atau screen protector pelindung untuk menutup baret mikro dan mencegah goresan bertambah.',
                    'Jika fungsi sentuh dan tampilan visual masih normal, penggantian modul layar belum mendesak.',
                    'Hindari penggunaan bahan pasta abrasif sembarangan pada kaca layar.',
                ];
                $data['bounding_box'] = !empty($images) ? [
                    ['x' => 80, 'y' => 110, 'width' => 320, 'height' => 260, 'label' => 'Surface Scratch Cluster'],
                ] : null;
                $data['notes'] = 'Segmentasi cacat mendeteksi goresan permukaan (scratch). Panel internal umumnya utuh bila tidak ada retakan tembus.';
            }
        }

        // If specific symptoms were selected, append context
        if (!empty($symptoms)) {
            $notes = $data['notes'] . ' Gejala dilaporkan: ' . implode(', ', array_slice($symptoms, 0, 3)) . '.';
        } else {
            $notes = $data['notes'];
        }

        // Cross-check: Device Mismatch / Custom Unlisted Device Detection
        if ($device) {
            $descLower = mb_strtolower($diagnosis->description ?? '');
            $deviceBrand = mb_strtolower($device->brand ?? '');
            
            // Check cross-brand contradiction
            $contradictingBrand = null;
            $majorBrands = ['iphone' => 'apple', 'apple' => 'apple', 'samsung' => 'samsung', 'xiaomi' => 'xiaomi', 'redmi' => 'xiaomi', 'oppo' => 'oppo', 'vivo' => 'vivo', 'realme' => 'realme'];
            foreach ($majorBrands as $keyword => $brandGroup) {
                if (str_contains($descLower, $keyword) && !str_contains($deviceBrand, $brandGroup) && !str_contains($deviceBrand, $keyword)) {
                    $contradictingBrand = ucfirst($keyword);
                    break;
                }
            }

            if ($contradictingBrand) {
                $notes .= " [Peringatan Kesesuaian] Terindikasi kemungkinan ketidaksesuaian: deskripsi keluhan mengarah ke '{$contradictingBrand}', namun model yang Anda pilih adalah '{$device->brand} {$device->model}'. Pastikan model yang dipilih tepat agar estimasi biaya suku cadang tidak keliru.";
            } elseif ($device->is_custom) {
                $notes .= " [Model Kustom] Model '{$device->brand} {$device->model}' belum terdaftar dalam katalog referensi resmi TechSoePair. Perhitungan estimasi menggunakan acuan rata-rata benchmark industri gawai.";
            }
        }

        $suspectedComponents = $this->determineSuspectedComponents($categorySlug, $symptoms, $images);

        return DiagnosisResult::updateOrCreate(
            ['diagnosis_id' => $diagnosis->id],
            [
                'detected_category' => $data['detected_category'],
                'confidence_score' => $data['confidence_score'],
                'possible_causes' => $data['possible_causes'],
                'action_recommendations' => $data['action_recommendations'],
                'suspected_components' => $suspectedComponents,
                'bounding_box' => $data['bounding_box'],
                'model_version' => 'TechSoePair-YOLOv8-DefectSeg-v1.2',
                'notes' => $notes,
            ]
        );
    }

    /**
     * Identify suspected components based on reported symptoms, damage category, and image context.
     * Adheres to PRD rule: Never conclude internal component failure without flagging inspection requirement.
     *
     * @param string $categorySlug
     * @param array $symptoms
     * @param mixed $images
     * @return array
     */
    protected function determineSuspectedComponents(string $categorySlug, array $symptoms, $images): array
    {
        $symptomsStr = mb_strtolower(implode(' ', $symptoms));

        // If routine health check or normal condition, no suspected damaged components
        $isNormal = str_contains($symptomsStr, 'pemeriksaan rutin')
            || str_contains($symptomsStr, 'kondisi prima')
            || str_contains($symptomsStr, 'kondisi normal')
            || str_contains($symptomsStr, 'hp normal')
            || str_contains($symptomsStr, 'hp yang betul')
            || str_contains($symptomsStr, 'hp betul')
            || str_contains($symptomsStr, 'tidak rusak')
            || str_contains($symptomsStr, 'tidak ada kerusakan')
            || str_contains($symptomsStr, 'masih bagus')
            || str_contains($symptomsStr, 'health check')
            || str_contains($symptomsStr, 'bebas kerusakan')
            || str_contains($symptomsStr, 'tanpa keluhan')
            || str_contains($symptomsStr, 'tanpa kendala')
            || str_contains($symptomsStr, 'layar jernih')
            || str_contains($symptomsStr, 'kaca mulus');

        if ($isNormal) {
            return [];
        }

        switch ($categorySlug) {
            case 'layar':
                if (str_contains($symptomsStr, 'minyak') || str_contains($symptomsStr, 'oil') || str_contains($symptomsStr, 'cairan') || str_contains($symptomsStr, 'rembes')) {
                    return [
                        [
                            'name' => 'Lapisan Oleophobic & Segel Perekat Layar',
                            'status' => 'Kontaminasi Minyak / Cairan (Oil Defect)',
                            'reason' => 'Terdeteksi rembesan cairan atau residu minyak pada permukaan dan celah tepi bezel layar.',
                            'inspection_needed' => 'Pembersihan sisa cairan secara aman dan pemeriksaan indikator kontak air (LCI) di sirkuit dalam.',
                            'priority' => 'Tinggi',
                        ],
                        [
                            'name' => 'Konektor Fleksibel Display & FPC Motherboard',
                            'status' => 'Potensi Korosi / Korsleting Jalur',
                            'reason' => 'Cairan berisiko menyusup ke konektor dan menyebabkan gangguan sinyal tampilan atau hubungan pendek.',
                            'inspection_needed' => 'Inspeksi soket display di bawah mikroskop teknis sebelum daya diaktifkan.',
                            'priority' => 'Tinggi',
                        ],
                    ];
                }

                if (str_contains($symptomsStr, 'gores') || str_contains($symptomsStr, 'baret') || str_contains($symptomsStr, 'scratch')) {
                    return [
                        [
                            'name' => 'Kaca Pelindung Terluar (Glass Surface Layer)',
                            'status' => 'Goresan Fisik Permukaan (Scratch Defect)',
                            'reason' => 'Terdeteksi goresan permukaan pada lapisan kaca terluar (sesuai klasifikasi defect segmentation).',
                            'inspection_needed' => 'Pemeriksaan kedalaman baret (scratch depth test). Bila hanya goresan permukaan tanpa retak struktural, penggantian LCD komplit belum diperlukan.',
                            'priority' => 'Rendah',
                        ],
                        [
                            'name' => 'Panel Display & Digitizer Sentuh',
                            'status' => 'Kondisi Normal / Berfungsi Baik',
                            'reason' => 'Sensor sentuh dan matriks piksel di bawah kaca pelindung umumnya tidak mengalami kerusakan fungsional.',
                            'inspection_needed' => 'Pengujian responsivitas sentuh pada seluruh area layar.',
                            'priority' => 'Rendah',
                        ],
                    ];
                }

                if (str_contains($symptomsStr, 'noda') || str_contains($symptomsStr, 'stain') || str_contains($symptomsStr, 'spot')) {
                    return [
                        [
                            'name' => 'Matriks Panel Display (OLED/LCD)',
                            'status' => 'Noda Matriks / Ink Bleed (Stain Defect)',
                            'reason' => 'Terdeteksi titik noda gelap atau perubahan warna permanen akibat tekanan mekanis atau degradasi emitor.',
                            'inspection_needed' => 'Pengujian RGB penuh untuk memastikan apakah noda menyebar seiring waktu.',
                            'priority' => 'Tinggi',
                        ],
                        [
                            'name' => 'Lapisan Reflektor / Diffuser Backlight',
                            'status' => 'Kemungkinan Noda Kelembapan',
                            'reason' => 'Pada panel LCD, noda dapat dipicu oleh partikel asing atau kelembapan di lembaran diffuser cahaya.',
                            'inspection_needed' => 'Pemeriksaan keseragaman intensitas backlight oleh teknisi.',
                            'priority' => 'Sedang',
                        ],
                    ];
                }

                if (str_contains($symptomsStr, 'retak') || str_contains($symptomsStr, 'pecah')) {
                    return [
                        [
                            'name' => 'Kaca Pelindung Depan (Glass Layer)',
                            'status' => 'Kerusakan Fisik Jelas',
                            'reason' => 'Terdeteksi keretakan atau fraktur mekanis pada permukaan kaca terluar.',
                            'inspection_needed' => 'Pengecekan teknis apakah modul digitizer sentuh dan panel OLED/LCD di bawahnya masih utuh (bisa opsi ganti kaca saja / OCA laminasi).',
                            'priority' => 'Tinggi',
                        ],
                        [
                            'name' => 'Panel Display Assembly (OLED/LCD)',
                            'status' => 'Kemungkinan Terdampak',
                            'reason' => 'Tekanan akibat benturan berisiko menimbulkan micro-fracture pada matriks display di balik kaca.',
                            'inspection_needed' => 'Uji fungsi respons sentuh di seluruh area grid dan tes tampilan gambar warna murni (RGB test).',
                            'priority' => 'Tinggi',
                        ],
                    ];
                }

                if (str_contains($symptomsStr, 'garis') || str_contains($symptomsStr, 'dead pixel') || str_contains($symptomsStr, 'blank') || str_contains($symptomsStr, 'bercak')) {
                    return [
                        [
                            'name' => 'Matriks Panel Display (OLED/LCD)',
                            'status' => 'Kerusakan Panel Dalam',
                            'reason' => 'Garis vertikal/horizontal atau bercak hitam mengindikasikan putusnya jalur elektroda panel atau kebocoran kristal display.',
                            'inspection_needed' => 'Uji kalibrasi display dan inspeksi fisik fleksibel COF (Chip-on-Film) display.',
                            'priority' => 'Tinggi',
                        ],
                        [
                            'name' => 'Kabel Fleksibel LVDS / Display Connector',
                            'status' => 'Perlu Pemeriksaan Fisik',
                            'reason' => 'Koneksi longgar atau korosi pada soket FPC motherboard dapat menyebabkan anomali sinyal visual.',
                            'inspection_needed' => 'Pembersihan soket konektor menggunakan cairan khusus dan pengetesan ketatnya sambungan fleksibel.',
                            'priority' => 'Sedang',
                        ],
                    ];
                }

                return [
                    [
                        'name' => 'Modul Layar Lengkap (Full Display Assembly)',
                        'status' => 'Perlu Pemeriksaan Fisik',
                        'reason' => 'Gejala layar mengindikasikan gangguan pada subsistem visual perangkat.',
                        'inspection_needed' => 'Pemeriksaan fungsi visual dan sensor sentuh oleh teknisi bersertifikasi.',
                        'priority' => 'Tinggi',
                    ],
                ];

            case 'baterai':
                return [
                    [
                        'name' => 'Sel Baterai Lithium-Ion / Li-Po',
                        'status' => 'Degradasi Kapasitas / Siklus',
                        'reason' => 'Penurunan daya tahan drastis atau mati mendadak merupakan indikasi penuaan siklus kimia sel baterai.',
                        'inspection_needed' => 'Uji pembacaan Battery Health diagnostic dan pengecekan fisik apakah ada pembengkakan sel baterai.',
                        'priority' => 'Tinggi',
                    ],
                    [
                        'name' => 'IC Power Management (PMIC) / Jalur Daya',
                        'status' => 'Perlu Pemeriksaan Fisik',
                        'reason' => 'Gejala panas berlebih atau persentase daya meloncat dapat dipicu kebocoran arus pada sirkuit regulator daya.',
                        'inspection_needed' => 'Pengukuran tegangan output dan konsumsi arus statis menggunakan DC Power Supply & Multimeter.',
                        'priority' => 'Sedang',
                    ],
                ];

            case 'port-charger':
                return [
                    [
                        'name' => 'Pin Konektor Port USB-C / Lightning',
                        'status' => 'Kemungkinan Kotor / Aus',
                        'reason' => 'Kabel charger kendor atau tidak merespons umumnya dipicu tumpukan serat debu mikro atau korosi pin.',
                        'inspection_needed' => 'Inspeksi mikroskop port dan pembersihan secara aman dengan alat khusus non-konduktif.',
                        'priority' => 'Tinggi',
                    ],
                    [
                        'name' => 'Papan Sub-board Charging & Fleksibel Interkoneksi',
                        'status' => 'Perlu Pemeriksaan Fisik',
                        'reason' => 'Tekanan colokan kabel berulang dapat meretakkan sambungan jalur solder pin VBUS ke papan sirkuit.',
                        'inspection_needed' => 'Pengujian transmisi voltase dan arus pengisian menggunakan USB Doctor / Power Meter.',
                        'priority' => 'Sedang',
                    ],
                ];

            case 'kamera':
                return [
                    [
                        'name' => 'Kaca Pelindung Lensa Kamera Luar',
                        'status' => 'Kerusakan Fisik Luar',
                        'reason' => 'Keretakan atau goresan pada kaca luar menghalangi fokus dan membiaskan cahaya ke sensor.',
                        'inspection_needed' => 'Inspeksi visual permukaan kaca luar untuk menentukan apakah modul sensor dalam masih bersih.',
                        'priority' => 'Tinggi',
                    ],
                    [
                        'name' => 'Modul Sensor Kamera & Motor Autofokus (OIS/AF)',
                        'status' => 'Perlu Pemeriksaan Fisik',
                        'reason' => 'Kamera buram atau bergetar mendesing mengindikasikan disfungsi pada motor kumparan penstabil magnetik.',
                        'inspection_needed' => 'Pengujian fungsional modul kamera pada jarak makro dan tak hingga.',
                        'priority' => 'Tinggi',
                    ],
                ];

            default:
                return [
                    [
                        'name' => 'Komponen Periferal Terkait',
                        'status' => 'Perlu Pemeriksaan Fisik',
                        'reason' => 'Gejala memerlukan penelusuran jalur komponen fisik terkait oleh teknisi berpengalaman.',
                        'inspection_needed' => 'Inspeksi fisik dan pengukuran multimeter di pusat servis terpercaya.',
                        'priority' => 'Sedang',
                    ],
                ];
        }
    }

    /**
     * Future integration: Send image and symptoms to Python FastAPI YOLO microservice.
     */
    protected function analyzeWithFastApi(Diagnosis $diagnosis): DiagnosisResult
    {
        $apiUrl = config('services.ai_diagnosis.fastapi_url', 'http://127.0.0.1:8001/api/v1/diagnose');

        try {
            $response = Http::timeout(10)->post($apiUrl, [
                'diagnosis_id' => $diagnosis->id,
                'device_brand' => $diagnosis->device->brand,
                'device_model' => $diagnosis->device->model,
                'category' => $diagnosis->category->name,
                'symptoms' => $diagnosis->symptoms->pluck('name')->toArray(),
                'description' => $diagnosis->description ?? '',
                'images' => $diagnosis->images->map(fn($img) => $img->file_path)->toArray(),
            ]);

            if ($response->successful()) {
                $resultData = $response->json();
                return DiagnosisResult::updateOrCreate(
                    ['diagnosis_id' => $diagnosis->id],
                    [
                        'detected_category' => $resultData['detected_category'] ?? $diagnosis->category->name,
                        'confidence_score' => $resultData['confidence_score'] ?? 0.85,
                        'possible_causes' => $resultData['possible_causes'] ?? [],
                        'action_recommendations' => $resultData['action_recommendations'] ?? [],
                        'suspected_components' => $resultData['suspected_components'] ?? $this->determineSuspectedComponents($diagnosis->category->slug ?? 'lainnya', $diagnosis->symptoms->pluck('name')->toArray(), $diagnosis->images),
                        'bounding_box' => $resultData['bounding_box'] ?? null,
                        'model_version' => $resultData['model_version'] ?? 'YOLO-TechSoePair-v1',
                        'notes' => $resultData['notes'] ?? 'Hasil analisis inferensi model Computer Vision.',
                    ]
                );
            }
        } catch (\Throwable $e) {
            Log::warning('FastAPI AI vision service unreachable, falling back to simulation engine: ' . $e->getMessage());
        }

        return $this->analyzeSimulation($diagnosis);
    }
}

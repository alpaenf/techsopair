<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GooglePlacesService
{
    /**
     * Map smartphone brand to specific search query according to TechSoePair specification.
     *
     * @param string $brand
     * @return string
     */
    public function getBrandSearchKeyword(string $brand): string
    {
        $b = mb_strtolower(trim($brand));

        if (str_contains($b, 'apple') || str_contains($b, 'iphone')) {
            return 'Service iPhone';
        }

        if (str_contains($b, 'samsung')) {
            return 'Service Samsung';
        }

        if (str_contains($b, 'xiaomi') || str_contains($b, 'redmi') || str_contains($b, 'poco')) {
            return 'Service Xiaomi';
        }

        if (str_contains($b, 'oppo') || str_contains($b, 'realme')) {
            return 'Service Oppo';
        }

        if (str_contains($b, 'vivo') || str_contains($b, 'iqoo')) {
            return 'Service Vivo';
        }

        return 'Service HP';
    }

    /**
     * Search nearby smartphone repair centers using Google Places API (or curated fallback).
     *
     * @param float $lat
     * @param float $lng
     * @param int $radiusMeters
     * @param string $brand
     * @param string|null $manualLocation
     * @return array
     */
    public function searchNearby(
        float $lat,
        float $lng,
        int $radiusMeters = 5000,
        string $brand = 'Smartphone',
        ?string $manualLocation = null
    ): array {
        $keyword = $this->getBrandSearchKeyword($brand);
        $apiKey = config('services.google.maps_api_key');

        // If manual location name is given and coordinates are near 0 or not given, geocode or search by text
        if ($manualLocation && empty($lat) && empty($lng)) {
            $coords = $this->resolveCityCoordinates($manualLocation);
            $lat = $coords['lat'];
            $lng = $coords['lng'];
        }

        // If Google Maps API key is configured, call Google Places API
        if (!empty($apiKey)) {
            try {
                $places = $this->queryGooglePlacesApi($lat, $lng, $radiusMeters, $keyword, $apiKey);
                if (!empty($places)) {
                    return [
                        'status' => 'success',
                        'is_simulated' => false,
                        'source' => 'Google Places API (Live)',
                        'keyword_used' => $keyword,
                        'search_center' => ['lat' => $lat, 'lng' => $lng],
                        'radius_meters' => $radiusMeters,
                        'total_results' => count($places),
                        'places' => $places,
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning('Google Places API call failed: ' . $e->getMessage() . '. Falling back to benchmark repair directory.');
            }
        }

        // Fallback: Curated repair places directory sorted by Haversine distance
        $curatedPlaces = $this->getCuratedRepairDirectory($lat, $lng, $radiusMeters, $keyword, $brand);

        return [
            'status' => 'success',
            'is_simulated' => true,
            'source' => 'TechSoePair Curated Repair Directory (Simulasi - Tambahkan GOOGLE_MAPS_API_KEY di .env)',
            'keyword_used' => $keyword,
            'search_center' => ['lat' => $lat, 'lng' => $lng],
            'radius_meters' => $radiusMeters,
            'total_results' => count($curatedPlaces),
            'places' => $curatedPlaces,
        ];
    }

    /**
     * Query Google Places Nearby Search API.
     */
    protected function queryGooglePlacesApi(
        float $lat,
        float $lng,
        int $radius,
        string $keyword,
        string $apiKey
    ): array {
        $url = 'https://maps.googleapis.com/maps/api/place/nearbysearch/json';

        $response = Http::timeout(8)->get($url, [
            'location' => "{$lat},{$lng}",
            'radius' => $radius,
            'keyword' => $keyword,
            'type' => 'point_of_interest',
            'key' => $apiKey,
        ]);

        if (!$response->successful()) {
            return [];
        }

        $data = $response->json();
        $results = $data['results'] ?? [];
        $places = [];

        foreach ($results as $item) {
            $pLat = $item['geometry']['location']['lat'] ?? null;
            $pLng = $item['geometry']['location']['lng'] ?? null;
            $dist = ($pLat && $pLng) ? $this->calculateHaversineDistance($lat, $lng, $pLat, $pLng) : null;

            $placeId = $item['place_id'] ?? null;
            $mapsUrl = $placeId
                ? "https://www.google.com/maps/place/?q=place_id:{$placeId}"
                : "https://www.google.com/maps/search/?api=1&query=" . urlencode($item['name'] . ' ' . ($item['vicinity'] ?? ''));

            $directionUrl = ($pLat && $pLng)
                ? "https://www.google.com/maps/dir/?api=1&destination={$pLat},{$pLng}"
                : "https://www.google.com/maps/search/?api=1&query=" . urlencode($item['name']);

            $places[] = [
                'id' => $placeId ?? 'g_' . md5($item['name']),
                'name' => $item['name'],
                'address' => $item['vicinity'] ?? $item['formatted_address'] ?? 'Alamat tersedia di Google Maps',
                'rating' => isset($item['rating']) ? (float) $item['rating'] : null,
                'user_ratings_total' => $item['user_ratings_total'] ?? 0,
                'phone_number' => null, // Nearby search doesn't return phone directly without Place Details
                'latitude' => $pLat,
                'longitude' => $pLng,
                'distance_km' => $dist !== null ? round($dist, 2) : null,
                'google_maps_url' => $mapsUrl,
                'directions_url' => $directionUrl,
                'is_verified_authorized' => false, // Per PRD: Do not claim authorized without verification
                'brand_specialization' => $keyword,
                'open_now' => $item['opening_hours']['open_now'] ?? null,
            ];
        }

        // Sort by distance ascending
        usort($places, fn($a, $b) => ($a['distance_km'] ?? 999) <=> ($b['distance_km'] ?? 999));

        return $places;
    }

    /**
     * Curated repair center directory for Indonesia metropolitan areas.
     * Computes Haversine distance from user's current coordinates.
     */
    protected function getCuratedRepairDirectory(
        float $userLat,
        float $userLng,
        int $radiusMeters,
        string $keyword,
        string $brand
    ): array {
        // Benchmark repair center nodes in major tech retail centers
        $allCenters = [
            // Jakarta & Sekitarnya
            [
                'name' => "Mitra Service {$brand} Roxy Mas",
                'address' => 'ITC Roxy Mas Lt. 2 No. 45, Jl. KH Hasyim Ashari, Gambir, Jakarta Pusat',
                'lat' => -6.1663,
                'lng' => 106.8041,
                'rating' => 4.8,
                'reviews' => 142,
                'phone' => '+62 21 6385 1234',
            ],
            [
                'name' => "Pusat Servis {$brand} Ambasador",
                'address' => 'Mal Ambasador Lt. 3 Jembatan 2, Jl. Prof. DR. Satrio, Kuningan, Jakarta Selatan',
                'lat' => -6.2234,
                'lng' => 106.8248,
                'rating' => 4.7,
                'reviews' => 98,
                'phone' => '+62 21 576 0987',
            ],
            [
                'name' => "Klinik Gadget & Repair {$brand} Cempaka Mas",
                'address' => 'ITC Cempaka Mas Lt. 4 Blok H, Sumur Batu, Kemayoran, Jakarta Pusat',
                'lat' => -6.1631,
                'lng' => 106.8772,
                'rating' => 4.6,
                'reviews' => 76,
                'phone' => '+62 21 4288 3344',
            ],
            [
                'name' => "Spesialis Servis {$brand} Mall Kelapa Gading",
                'address' => 'Mall Kelapa Gading 3 Lt. LG, Jl. Boulevard Raya, Kelapa Gading, Jakarta Utara',
                'lat' => -6.1576,
                'lng' => 106.9085,
                'rating' => 4.9,
                'reviews' => 210,
                'phone' => '+62 21 4585 2200',
            ],
            [
                'name' => "Depok Repair Center {$brand}",
                'address' => 'Depok Town Square Lt. 2 Blok SS, Jl. Margonda Raya No. 1, Beji, Depok',
                'lat' => -6.3732,
                'lng' => 106.8335,
                'rating' => 4.7,
                'reviews' => 84,
                'phone' => '+62 21 7887 5566',
            ],
            [
                'name' => "Tangerang Phone Care ({$keyword})",
                'address' => 'Supermal Karawaci Lt. e-Center, Jl. Boulevard Diponegoro, Tangerang',
                'lat' => -6.2248,
                'lng' => 106.6074,
                'rating' => 4.8,
                'reviews' => 125,
                'phone' => '+62 21 5421 8899',
            ],
            // Bandung
            [
                'name' => "Bandung Electronic Center (BEC) Service {$brand}",
                'address' => 'Istana BEC Lt. 2 Blok F-08, Jl. Purnawarman No. 13-15, Babakan Ciamis, Bandung',
                'lat' => -6.9067,
                'lng' => 107.6083,
                'rating' => 4.8,
                'reviews' => 165,
                'phone' => '+62 22 420 7788',
            ],
            // Purbalingga & Karesidenan Banyumas
            [
                'name' => "Purbalingga Phone Care ({$keyword})",
                'address' => 'Jl. Jenderal Soedirman No. 45, Purbalingga Lor, Kec. Purbalingga, Kabupaten Purbalingga',
                'lat' => -7.3886,
                'lng' => 109.3639,
                'rating' => 4.8,
                'reviews' => 94,
                'phone' => '+62 281 891 234',
            ],
            [
                'name' => "Klinik Smartphone & Service {$brand} Karangsentul",
                'address' => 'Jl. MT Haryono No. 18, Karangsentul, Kec. Padamara, Kabupaten Purbalingga',
                'lat' => -7.3940,
                'lng' => 109.3670,
                'rating' => 4.7,
                'reviews' => 76,
                'phone' => '+62 281 892 567',
            ],
            [
                'name' => "Spesialis Servis Handphone Bobotsari Purbalingga",
                'address' => 'Jl. Kolonel Sugiri No. 8, Bobotsari, Kabupaten Purbalingga',
                'lat' => -7.3082,
                'lng' => 109.3871,
                'rating' => 4.8,
                'reviews' => 52,
                'phone' => '+62 281 893 112',
            ],
            // Purwokerto (Banyumas - ~15 km dari Purbalingga)
            [
                'name' => "Purwokerto Tech Repair Center ({$keyword}) Rita SuperMall",
                'address' => 'Rita SuperMall Lt. 2 Blok Tech-12, Jl. Jend. Sudirman No. 296, Purwokerto, Banyumas',
                'lat' => -7.4244,
                'lng' => 109.2304,
                'rating' => 4.9,
                'reviews' => 215,
                'phone' => '+62 281 635 889',
            ],
            [
                'name' => "Klinik Gadget & Spesialis Servis {$brand} Unsoed",
                'address' => 'Jl. HR Bunyamin No. 88, Grendeng, Purwokerto Utara, Banyumas',
                'lat' => -7.4080,
                'lng' => 109.2450,
                'rating' => 4.8,
                'reviews' => 148,
                'phone' => '+62 281 627 400',
            ],
            [
                'name' => "Mitra Phone Solution {$brand} Moro Mall",
                'address' => 'Kawasan Moro Mall Lt. 1, Jl. Perintis Kemerdekaan No. 7, Purwokerto Selatan',
                'lat' => -7.4320,
                'lng' => 109.2410,
                'rating' => 4.7,
                'reviews' => 110,
                'phone' => '+62 281 638 900',
            ],
            // Cilacap
            [
                'name' => "Cilacap Phone Service Center ({$keyword})",
                'address' => 'Jl. Gatot Subroto No. 52, Sidanegara, Cilacap Tengah, Kabupaten Cilacap',
                'lat' => -7.7180,
                'lng' => 109.0150,
                'rating' => 4.7,
                'reviews' => 88,
                'phone' => '+62 282 534 112',
            ],
            // Tegal & Pekalongan
            [
                'name' => "Tegal Gadget Repair ({$keyword}) Pacific Mall",
                'address' => 'Pacific Mall Lt. 2, Jl. Mayjend Sutoyo No. 35, Pekauman, Kota Tegal',
                'lat' => -6.8690,
                'lng' => 109.1380,
                'rating' => 4.8,
                'reviews' => 130,
                'phone' => '+62 283 351 200',
            ],
            [
                'name' => "Pekalongan Phone Care ({$keyword}) Plaza",
                'address' => 'Plaza Pekalongan Lt. 1, Jl. Nusantara No. 5, Keputran, Kota Pekalongan',
                'lat' => -6.8920,
                'lng' => 109.6750,
                'rating' => 4.7,
                'reviews' => 75,
                'phone' => '+62 285 421 800',
            ],
            // Surabaya
            [
                'name' => "Surabaya Gadget Care ({$keyword}) WTC",
                'address' => 'WTC Surabaya Lt. 4 R-421, Jl. Pemuda No. 27-31, Genteng, Surabaya',
                'lat' => -7.2644,
                'lng' => 112.7486,
                'rating' => 4.8,
                'reviews' => 189,
                'phone' => '+62 31 531 9900',
            ],
            // Yogyakarta
            [
                'name' => "Jogja Phone Repair Solution ({$keyword})",
                'address' => 'Jogjatronik Mall Lt. 2 No. 14, Jl. Brigjen Katamso No. 75, Gondomanan, Yogyakarta',
                'lat' => -7.8052,
                'lng' => 110.3698,
                'rating' => 4.9,
                'reviews' => 140,
                'phone' => '+62 274 388 900',
            ],
            // Semarang
            [
                'name' => "Semarang Tech Care ({$keyword}) Plasa Simpanglima",
                'address' => 'Plasa Simpanglima Lt. 3, Jl. KH Ahmad Dahlan No. 1, Semarang',
                'lat' => -6.9922,
                'lng' => 110.4227,
                'rating' => 4.7,
                'reviews' => 68,
                'phone' => '+62 24 845 2211',
            ],
            // Medan
            [
                'name' => "Medan Smart Repair ({$keyword}) Plaza Millenium",
                'address' => 'Plaza Millenium ICT Center Lt. 3, Jl. Kapten Muslim No. 111, Helvetia, Medan',
                'lat' => 3.5975,
                'lng' => 98.6475,
                'rating' => 4.8,
                'reviews' => 112,
                'phone' => '+62 61 845 3300',
            ],
            // Makassar
            [
                'name' => "Makassar Cell Care ({$keyword}) MTC Karebosi",
                'address' => 'MTC Karebosi Lt. 3 Blok B-12, Jl. Ahmad Yani, Makassar',
                'lat' => -5.1352,
                'lng' => 119.4108,
                'rating' => 4.7,
                'reviews' => 79,
                'phone' => '+62 411 363 4400',
            ],
            // Denpasar
            [
                'name' => "Bali Gadget Service ({$keyword}) Teuku Umar",
                'address' => 'Jl. Teuku Umar No. 88, Dauh Puri Kauh, Denpasar Barat, Bali',
                'lat' => -8.6745,
                'lng' => 115.2075,
                'rating' => 4.8,
                'reviews' => 92,
                'phone' => '+62 361 228 900',
            ],
        ];

        $results = [];
        $radiusKm = $radiusMeters / 1000;

        foreach ($allCenters as $center) {
            $dist = $this->calculateHaversineDistance($userLat, $userLng, $center['lat'], $center['lng']);

            // If user coordinates are around default (0, 0) or far away, include closest ones up to 6
            $mapsUrl = "https://www.google.com/maps/search/?api=1&query=" . urlencode($center['name'] . ' ' . $center['address']);
            $directionUrl = "https://www.google.com/maps/dir/?api=1&destination={$center['lat']},{$center['lng']}";

            $results[] = [
                'id' => 'sim_' . md5($center['name']),
                'name' => $center['name'],
                'address' => $center['address'],
                'rating' => $center['rating'],
                'user_ratings_total' => $center['reviews'],
                'phone_number' => $center['phone'],
                'latitude' => $center['lat'],
                'longitude' => $center['lng'],
                'distance_km' => round($dist, 1),
                'google_maps_url' => $mapsUrl,
                'directions_url' => $directionUrl,
                'is_verified_authorized' => false,
                'brand_specialization' => $keyword,
                'open_now' => true,
            ];
        }

        // Sort by distance ascending
        usort($results, fn($a, $b) => $a['distance_km'] <=> $b['distance_km']);

        // Filter within radius if applicable, or return top 6 closest
        $filtered = array_filter($results, fn($r) => $r['distance_km'] <= $radiusKm);
        if (count($filtered) >= 3) {
            return array_values($filtered);
        }

        // Always provide at least top 5 results so user experience is smooth and informative
        return array_slice($results, 0, 6);
    }

    /**
     * Calculate Great-Circle distance using Haversine formula (in kilometers).
     */
    public function calculateHaversineDistance(
        float $lat1,
        float $lon1,
        float $lat2,
        float $lon2
    ): float {
        $earthRadius = 6371; // Earth radius in km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Approximate coordinate resolution for Indonesian cities.
     */
    protected function resolveCityCoordinates(string $cityName): array
    {
        $city = mb_strtolower(trim($cityName));

        $cityMap = [
            // Karesidenan Banyumas & Jawa Tengah Bagian Barat / Selatan
            'purbalingga' => ['lat' => -7.3886, 'lng' => 109.3639],
            'purwokerto' => ['lat' => -7.4244, 'lng' => 109.2304],
            'banyumas' => ['lat' => -7.5144, 'lng' => 109.2941],
            'cilacap' => ['lat' => -7.7279, 'lng' => 109.0059],
            'banjarnegara' => ['lat' => -7.3986, 'lng' => 109.6972],
            'kebumen' => ['lat' => -7.6686, 'lng' => 109.6521],
            'wonosobo' => ['lat' => -7.3639, 'lng' => 109.9000],
            'tegal' => ['lat' => -6.8694, 'lng' => 109.1402],
            'brebes' => ['lat' => -6.8703, 'lng' => 109.0436],
            'pemalang' => ['lat' => -6.8906, 'lng' => 109.3808],
            'pekalongan' => ['lat' => -6.8886, 'lng' => 109.6753],
            'batang' => ['lat' => -6.9114, 'lng' => 109.7314],
            // Jawa Tengah Lainnya & DIY
            'semarang' => ['lat' => -6.9667, 'lng' => 110.4167],
            'salatiga' => ['lat' => -7.3305, 'lng' => 110.5084],
            'magelang' => ['lat' => -7.4706, 'lng' => 110.2178],
            'solo' => ['lat' => -7.5755, 'lng' => 110.8243],
            'surakarta' => ['lat' => -7.5755, 'lng' => 110.8243],
            'klaten' => ['lat' => -7.7056, 'lng' => 110.6033],
            'sukoharjo' => ['lat' => -7.6826, 'lng' => 110.8354],
            'kudus' => ['lat' => -6.8048, 'lng' => 110.8405],
            'pati' => ['lat' => -6.7558, 'lng' => 111.0378],
            'jepara' => ['lat' => -6.5925, 'lng' => 110.6781],
            'yogyakarta' => ['lat' => -7.7956, 'lng' => 110.3695],
            'jogja' => ['lat' => -7.7956, 'lng' => 110.3695],
            'sleman' => ['lat' => -7.7167, 'lng' => 110.3556],
            'bantul' => ['lat' => -7.8890, 'lng' => 110.3297],
            // Jabodetabek
            'jakarta' => ['lat' => -6.2088, 'lng' => 106.8456],
            'jakarta selatan' => ['lat' => -6.2615, 'lng' => 106.8106],
            'jakarta pusat' => ['lat' => -6.1805, 'lng' => 106.8284],
            'jakarta barat' => ['lat' => -6.1683, 'lng' => 106.7588],
            'jakarta utara' => ['lat' => -6.1384, 'lng' => 106.8640],
            'jakarta timur' => ['lat' => -6.2250, 'lng' => 106.9004],
            'depok' => ['lat' => -6.4025, 'lng' => 106.7942],
            'tangerang' => ['lat' => -6.1783, 'lng' => 106.6319],
            'tangerang selatan' => ['lat' => -6.2889, 'lng' => 106.7179],
            'bekasi' => ['lat' => -6.2383, 'lng' => 106.9756],
            'bogor' => ['lat' => -6.5971, 'lng' => 106.8060],
            // Jawa Barat
            'bandung' => ['lat' => -6.9175, 'lng' => 107.6191],
            'cimahi' => ['lat' => -6.8722, 'lng' => 107.5422],
            'cirebon' => ['lat' => -6.7320, 'lng' => 108.5523],
            'tasikmalaya' => ['lat' => -7.3274, 'lng' => 108.2207],
            'garut' => ['lat' => -7.2278, 'lng' => 107.9086],
            'sukabumi' => ['lat' => -6.9277, 'lng' => 106.9299],
            'serang' => ['lat' => -6.1104, 'lng' => 106.1640],
            'cilegon' => ['lat' => -6.0174, 'lng' => 106.0538],
            // Jawa Timur
            'surabaya' => ['lat' => -7.2575, 'lng' => 112.7521],
            'malang' => ['lat' => -7.9666, 'lng' => 112.6326],
            'sidoarjo' => ['lat' => -7.4478, 'lng' => 112.7183],
            'gresik' => ['lat' => -7.1566, 'lng' => 112.6555],
            'kediri' => ['lat' => -7.8480, 'lng' => 112.0178],
            'jember' => ['lat' => -8.1724, 'lng' => 113.7007],
            'banyuwangi' => ['lat' => -8.2192, 'lng' => 114.3691],
            // Luar Jawa
            'medan' => ['lat' => 3.5952, 'lng' => 98.6722],
            'palembang' => ['lat' => -2.9761, 'lng' => 104.7754],
            'padang' => ['lat' => -0.9471, 'lng' => 100.4172],
            'pekanbaru' => ['lat' => 0.5071, 'lng' => 101.4478],
            'lampung' => ['lat' => -5.4500, 'lng' => 105.2667],
            'bandar lampung' => ['lat' => -5.4500, 'lng' => 105.2667],
            'denpasar' => ['lat' => -8.6705, 'lng' => 115.2126],
            'bali' => ['lat' => -8.6705, 'lng' => 115.2126],
            'makassar' => ['lat' => -5.1477, 'lng' => 119.4327],
            'balikpapan' => ['lat' => -1.2379, 'lng' => 116.8289],
            'samarinda' => ['lat' => -0.5022, 'lng' => 117.1536],
            'pontianak' => ['lat' => -0.0263, 'lng' => 109.3425],
            'banjarmasin' => ['lat' => -3.3194, 'lng' => 114.5908],
            'manado' => ['lat' => 1.4748, 'lng' => 124.8421],
        ];

        foreach ($cityMap as $key => $coords) {
            if (str_contains($city, $key)) {
                return $coords;
            }
        }

        // Default: Jakarta Pusat Monas
        return ['lat' => -6.1754, 'lng' => 106.8272];
    }
}

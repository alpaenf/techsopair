<?php

namespace App\Services;

use App\Models\Diagnosis;
use App\Models\RepairDecisionRule;

class RepairVsReplaceService
{
    /**
     * Helper to get a dynamic rule value with default fallback.
     */
    protected function getRule(string $key, mixed $default): mixed
    {
        try {
            $rule = RepairDecisionRule::where('rule_key', $key)->first();
            return $rule ? $rule->typed_value : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    /**
     * Evaluate repair feasibility considering:
     * - Dynamic decision rules from admin database
     * - Estimated repair cost vs device market value
     * - Spare part availability
     * - Physical & symptom risk factors (water damage, short circuit, battery swelling)
     * - Device age & operating system lifecycle
     *
     * Returns one of three standardized recommendation types:
     * 1. 'repair' ('Recommended to Repair')
     * 2. 'further_inspection' ('Further Inspection Required')
     * 3. 'replace' ('Consider Replacement')
     *
     * @param int $totalCostMin
     * @param int $totalCostMax
     * @param int|null $deviceValue
     * @param Diagnosis|null $diagnosis
     * @param array|null $tierData
     * @return array{type: string, title: string, reason: string, ratio: float|null, risk_level: string}
     */
    public function evaluate(
        int $totalCostMin,
        int $totalCostMax,
        ?int $deviceValue,
        ?Diagnosis $diagnosis = null,
        ?array $tierData = null
    ): array {
        // Fetch dynamic rule thresholds from database
        $strongRatio = (float) $this->getRule('repair_threshold_ratio_strong', 35);
        $standardRatio = (float) $this->getRule('repair_threshold_ratio_standard', 55);
        $replaceRatio = (float) $this->getRule('replace_threshold_ratio', 65);
        $ageYears = (int) $this->getRule('device_age_threshold_years', 6);
        $ageRatio = (float) $this->getRule('device_age_ratio_threshold', 40);
        $hazardKeywordsStr = (string) $this->getRule('critical_hazard_keywords', 'air, cairan, korslet, hangus, mati total, terbakar, kembung');
        $hazardKeywords = array_map('trim', explode(',', strtolower($hazardKeywordsStr)));

        // 0. Check for Optimal / Healthy Condition (Zero Repair Needed)
        if ($totalCostMin === 0 && $totalCostMax === 0) {
            return [
                'type' => 'optimal',
                'title' => 'Kondisi Optimal - Bebas Kerusakan',
                'reason' => 'Perangkat Anda dalam kondisi prima dan tidak terdeteksi indikasi kerusakan komponen fisik atau fungsional yang memerlukan perbaikan. Tidak ada biaya servis yang diperlukan. Tetap jaga pemeliharaan perangkat secara preventif.',
                'ratio' => 0.0,
                'risk_level' => 'low',
            ];
        }

        // 1. Check for Critical Hardware / Motherboard Hazards from reported symptoms
        if ($diagnosis && $diagnosis->relationLoaded('symptoms')) {
            $symptomTexts = $diagnosis->symptoms->pluck('name')
                ->merge($diagnosis->symptoms->pluck('description'))
                ->filter()
                ->implode(' ');

            $lowerTexts = mb_strtolower($symptomTexts . ' ' . ($diagnosis->description ?? ''));

            $isHazard = false;
            foreach ($hazardKeywords as $keyword) {
                if (!empty($keyword) && str_contains($lowerTexts, $keyword)) {
                    $isHazard = true;
                    break;
                }
            }

            if ($isHazard) {
                return [
                    'type' => 'further_inspection',
                    'title' => 'Further Inspection Required',
                    'reason' => 'Terdeteksi indikasi potensi risiko korsleting, paparan cairan, atau kelainan daya kritis pada perangkat. Kerusakan jalur motherboard dan IC daya tidak dapat dipastikan hanya dari luar. Diperlukan pemeriksaan fisik mendalam oleh teknisi di meja servis sebelum memutuskan pembelian suku cadang untuk menghindari biaya tak terduga.',
                    'ratio' => null,
                    'risk_level' => 'high',
                ];
            }
        }

        // 2. Check for Missing Spare Parts / Cost Availability
        if ($tierData && isset($tierData['is_available']) && !$tierData['is_available']) {
            return [
                'type' => 'further_inspection',
                'title' => 'Further Inspection Required',
                'reason' => 'Referensi harga suku cadang resmi untuk model ini belum tersedia secara pasti di katalog benchmark pasar saat ini. Diperlukan konfirmasi langsung dengan teknisi mengenai ketersediaan dan kesesuaian fisik komponen sebelum perbaikan dilakukan.',
                'ratio' => null,
                'risk_level' => 'medium',
            ];
        }

        // 3. Check for Missing Device Market Value
        if (empty($deviceValue) || $deviceValue <= 0) {
            return [
                'type' => 'further_inspection',
                'title' => 'Further Inspection Required',
                'reason' => 'Data estimasi nilai pasar untuk model perangkat ini belum mencukupi untuk menghasilkan perbandingan ekonomis yang akurat. Konsultasikan dengan teknisi terpercaya untuk penilaian fisik unit.',
                'ratio' => null,
                'risk_level' => 'medium',
            ];
        }

        $averageCost = ($totalCostMin + $totalCostMax) / 2;
        $ratioPercentage = ($averageCost / $deviceValue) * 100;
        $formattedCost = 'Rp ' . number_format($averageCost, 0, ',', '.');
        $formattedValue = 'Rp ' . number_format($deviceValue, 0, ',', '.');
        $formattedRatio = number_format($ratioPercentage, 1, ',', '.');

        // 4. Check Device Age & Lifecycle
        $currentYear = (int) date('Y');
        $releaseYear = $diagnosis?->device?->release_year;
        $deviceAge = $releaseYear ? ($currentYear - (int) $releaseYear) : null;

        if ($deviceAge !== null && $deviceAge >= $ageYears && $ratioPercentage > $ageRatio) {
            return [
                'type' => 'replace',
                'title' => 'Consider Replacement',
                'reason' => "Perangkat telah memasuki usia pemakaian sekitar {$deviceAge} tahun (rilis tahun {$releaseYear}) dan umumnya telah melewati masa dukungan pembaruan sistem operasi serta keamanan. Mengingat rasio estimasi biaya servis ({$formattedCost}) mencapai {$formattedRatio}% dari nilai pasar gawai ({$formattedValue}), mempertimbangkan penggantian ke perangkat yang lebih baru dinilai lebih layak dan aman dalam jangka panjang.",
                'ratio' => round($ratioPercentage, 2),
                'risk_level' => 'high',
            ];
        }

        // 5. Dynamic Financial Ratio Thresholds
        if ($ratioPercentage <= $strongRatio) {
            return [
                'type' => 'repair',
                'title' => 'Recommended to Repair',
                'reason' => "Estimasi rata-rata biaya servis ({$formattedCost}) hanya berkisar {$formattedRatio}% dari estimasi nilai pasar gawai ({$formattedValue}). Memperbaiki perangkat adalah keputusan yang sangat hemat, memiliki nilai ekonomis tinggi, dan berkontribusi langsung memperpanjang usia gawai serta mencegah limbah elektronik (SDG 12.5).",
                'ratio' => round($ratioPercentage, 2),
                'risk_level' => 'low',
            ];
        }

        if ($ratioPercentage <= $standardRatio) {
            return [
                'type' => 'repair',
                'title' => 'Recommended to Repair',
                'reason' => "Estimasi rata-rata biaya servis ({$formattedCost}) mencapai {$formattedRatio}% dari nilai pasar gawai ({$formattedValue}). Biaya perbaikan masih berada dalam batas wajar dan ekonomis dibanding membeli gawai baru sekelas. Perbaikan direkomendasikan dengan tetap memeriksa ketersediaan garansi pengerjaan teknisi.",
                'ratio' => round($ratioPercentage, 2),
                'risk_level' => 'medium',
            ];
        }

        if ($ratioPercentage <= $replaceRatio) {
            return [
                'type' => 'further_inspection',
                'title' => 'Further Inspection Required',
                'reason' => "Estimasi biaya servis ({$formattedCost}) mencapai {$formattedRatio}% dari nilai pasar gawai ({$formattedValue}). Biaya perbaikan mendekati titik impas ekonomis. Disarankan berkonsultasi langsung dengan teknisi untuk memastikan tidak ada kerusakan komponen lain sebelum menyetujui servis.",
                'ratio' => round($ratioPercentage, 2),
                'risk_level' => 'medium',
            ];
        }

        return [
            'type' => 'replace',
            'title' => 'Consider Replacement',
            'reason' => "Estimasi total biaya servis ({$formattedCost}) telah mencapai {$formattedRatio}% dari perkiraan nilai pasar gawai ({$formattedValue}). Dari sudut pandang ekonomis, biaya perbaikan dinilai tidak sebanding dengan sisa nilai unit. Mempertimbangkan pembelian gawai pengganti yang lebih baru dinilai lebih menguntungkan secara finansial jangka panjang.",
            'ratio' => round($ratioPercentage, 2),
            'risk_level' => 'high',
        ];
    }
}

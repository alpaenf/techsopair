<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Diagnosis TechSoePair #TSP-{{ str_pad($diagnosis->id, 5, '0', STR_PAD_LEFT) }} - {{ $diagnosis->device->brand }} {{ $diagnosis->device->model }}</title>
    <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
    <link rel="shortcut icon" type="image/x-icon" href="/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #0F172A;
            background-color: #F8FAFC;
            font-size: 13px;
            line-height: 1.5;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .no-print-bar {
            background: #0F172A;
            color: white;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            border: none;
        }
        .btn-primary {
            background: #174EA6;
            color: white;
        }
        .btn-primary:hover {
            background: #1A73E8;
        }
        .btn-secondary {
            background: #334155;
            color: white;
        }
        .btn-secondary:hover {
            background: #475569;
        }

        .page-container {
            max-width: 800px;
            margin: 30px auto;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
            border: 1px solid #E2E8F0;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 24px;
            border-bottom: 2px solid #E2E8F0;
            margin-bottom: 24px;
        }
        .logo-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-text {
            font-size: 22px;
            font-weight: 800;
            color: #174EA6;
            letter-spacing: -0.5px;
        }
        .logo-text span {
            color: #F9AB00;
        }
        .report-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: #E8F0FE;
            color: #174EA6;
            padding: 4px 10px;
            border-radius: 6px;
            margin-top: 4px;
        }
        .report-meta {
            text-align: right;
            font-size: 12px;
            color: #64748B;
        }
        .doc-number {
            font-family: 'JetBrains Mono', monospace;
            font-size: 14px;
            font-weight: 700;
            color: #0F172A;
        }

        .section-title {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #1E293B;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .section-title::before {
            content: "";
            display: inline-block;
            width: 4px;
            height: 14px;
            background: #174EA6;
            border-radius: 2px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }
        .info-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 14px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px dashed #E2E8F0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            color: #64748B;
            font-size: 12px;
        }
        .info-value {
            font-weight: 600;
            color: #0F172A;
            font-size: 12px;
            text-align: right;
        }

        .table-custom {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .table-custom th {
            background: #F1F5F9;
            color: #334155;
            text-align: left;
            padding: 10px 12px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            border: 1px solid #CBD5E1;
        }
        .table-custom td {
            padding: 10px 12px;
            border: 1px solid #E2E8F0;
            font-size: 12px;
        }
        .table-custom tr:nth-child(even) td {
            background: #F8FAFC;
        }

        .badge-priority-tinggi {
            background: #FEE2E2;
            color: #991B1B;
            font-weight: 700;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 4px;
            display: inline-block;
        }
        .badge-priority-sedang {
            background: #FEF3C7;
            color: #92400E;
            font-weight: 700;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 4px;
            display: inline-block;
        }
        .badge-priority-rendah {
            background: #E0E7FF;
            color: #3730A3;
            font-weight: 700;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 4px;
            display: inline-block;
        }

        .decision-box {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            border: 1px solid #CBD5E1;
        }
        .decision-repair {
            background: #F0FDF4;
            border-color: #86EFAC;
            color: #166534;
        }
        .decision-further {
            background: #FEFCE8;
            border-color: #FDE047;
            color: #854D0E;
        }
        .decision-replace {
            background: #FFF1F2;
            border-color: #FECDD3;
            color: #9F1239;
        }

        .technician-box {
            border: 1px dashed #94A3B8;
            border-radius: 12px;
            padding: 16px;
            margin-top: 24px;
            background: #FAFAFA;
        }
        .tech-sig-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-top: 12px;
        }
        .sig-line {
            border-bottom: 1px solid #475569;
            height: 60px;
            margin-bottom: 4px;
        }

        .footer {
            margin-top: 30px;
            padding-top: 16px;
            border-top: 1px solid #E2E8F0;
            text-align: center;
            font-size: 11px;
            color: #94A3B8;
        }

        @media print {
            body {
                background: white;
            }
            .no-print-bar {
                display: none !important;
            }
            .page-container {
                box-shadow: none;
                border: none;
                padding: 0;
                margin: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- Floating Action Bar (Hidden on Print) -->
    <div class="no-print-bar">
        <div style="display: flex; align-items: center; gap: 12px;">
            <span style="font-weight: 700; font-size: 14px;">Lembar Diagnosis TechSoePair</span>
            <span style="background: rgba(255,255,255,0.15); padding: 2px 8px; border-radius: 4px; font-size: 11px; font-family: 'JetBrains Mono', monospace;">
                #TSP-{{ str_pad($diagnosis->id, 5, '0', STR_PAD_LEFT) }}
            </span>
        </div>
        <div style="display: flex; align-items: center; gap: 8px;">
            <a href="/diagnosis/{{ $diagnosis->id }}" class="btn-action btn-secondary">
                Kembali ke Detail
            </a>
            <button onclick="window.print()" class="btn-action btn-primary">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <div class="page-container">
        <!-- Header -->
        <div class="header">
            <div>
                <div class="logo-title">
                    <div class="logo-text">Tech<span>Soe</span>Pair</div>
                </div>
                <div class="report-badge">Official AI Diagnostic Assessment</div>
                <p style="font-size: 11px; color: #64748B; margin-top: 4px;">Platform Kecerdasan Buatan Diagnosis & Evaluasi Perbaikan Smartphone</p>
            </div>
            <div class="report-meta">
                <div class="doc-number">#TSP-{{ str_pad($diagnosis->id, 5, '0', STR_PAD_LEFT) }}</div>
                <div>Tanggal Cetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
                <div>Status: <strong style="color: #16A34A; text-transform: uppercase;">{{ $diagnosis->status }}</strong></div>
            </div>
        </div>

        <!-- 1. Metadata Perangkat & Pemilik -->
        <div class="section-title">1. Informasi Perangkat & Pelapor</div>
        <div class="grid-2">
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Nama Pengguna</span>
                    <span class="info-value">{{ $diagnosis->user->name ?? 'Pengguna Terdaftar' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email Kontak</span>
                    <span class="info-value">{{ $diagnosis->user->email ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Kategori Kerusakan</span>
                    <span class="info-value">{{ $diagnosis->category->name ?? 'Umum' }}</span>
                </div>
            </div>
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Merek & Model</span>
                    <span class="info-value">{{ $diagnosis->device->brand }} {{ $diagnosis->device->model }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tahun Rilis</span>
                    <span class="info-value">{{ $diagnosis->device->release_year ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Estimasi Nilai Pasar</span>
                    <span class="info-value">Rp {{ number_format($diagnosis->device->estimated_market_value ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- 2. Gejala yang Dikeluhkan -->
        <div class="section-title">2. Gejala & Catatan Pengguna</div>
        <div class="info-box" style="margin-bottom: 24px;">
            <p style="font-weight: 700; margin-bottom: 6px; font-size: 12px; color: #334155;">Gejala yang Terpilih:</p>
            <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 8px;">
                @forelse($diagnosis->symptoms as $sym)
                    <span style="background: #E2E8F0; color: #0F172A; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 6px;">
                        • {{ $sym->name }}
                    </span>
                @empty
                    <span style="color: #94A3B8; font-style: italic; font-size: 11px;">Tidak ada gejala spesifik dipilih.</span>
                @endforelse
            </div>
            @if($diagnosis->description)
                <p style="font-size: 12px; color: #475569; border-top: 1px dashed #CBD5E1; padding-top: 8px; margin-top: 6px;">
                    <strong>Deskripsi Tambahan:</strong> "{{ $diagnosis->description }}"
                </p>
            @endif
        </div>

        <!-- 3. Hasil Analisis AI & YOLOv8 Defect Vision -->
        @if($diagnosis->result)
        <div class="section-title">3. Hasil Inferensi AI & Computer Vision</div>
        <div class="info-box" style="margin-bottom: 16px; background: #F8FAFC; border-left: 4px solid #174EA6;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <span style="font-weight: 800; font-size: 13px; color: #0F172A;">
                    {{ $diagnosis->result->detected_category }}
                </span>
                <span style="font-weight: 700; font-size: 11px; background: #E8F0FE; color: #174EA6; padding: 2px 8px; border-radius: 4px;">
                    Skor Keyakinan: {{ round(($diagnosis->result->confidence_score ?? 0.85) * 100) }}%
                </span>
            </div>
            <p style="font-size: 11px; color: #64748B; margin-bottom: 4px;">
                Model Engine: <strong>{{ $diagnosis->result->model_version ?? 'TechSoePair-YOLOv8-DefectSeg-v1.2' }}</strong>
            </p>
            <p style="font-size: 12px; color: #334155;">{{ $diagnosis->result->notes }}</p>
        </div>

        @if(!empty($diagnosis->result->suspected_components))
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 25%;">Komponen Dicurigai</th>
                    <th style="width: 20%;">Indikasi Kondisi</th>
                    <th style="width: 40%;">Rekomendasi Pemeriksaan Fisik</th>
                    <th style="width: 15%; text-align: center;">Prioritas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($diagnosis->result->suspected_components as $comp)
                <tr>
                    <td><strong>{{ $comp['name'] ?? '-' }}</strong></td>
                    <td>{{ $comp['status'] ?? '-' }}</td>
                    <td style="color: #475569; font-size: 11px;">{{ $comp['inspection_needed'] ?? $comp['reason'] ?? '-' }}</td>
                    <td style="text-align: center;">
                        @php
                            $p = strtolower($comp['priority'] ?? 'sedang');
                        @endphp
                        <span class="badge-priority-{{ $p }}">{{ ucfirst($p) }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        @endif

        <!-- 4. Estimasi Biaya Perbaikan (Multi-Tier) -->
        @if($diagnosis->repairCost)
        <div class="section-title">4. Estimasi Biaya Perbaikan Benchmark Pasar</div>
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Tingkat Kualitas Suku Cadang</th>
                    <th>Estimasi Harga Komponen</th>
                    <th>Biaya Jasa Teknisi</th>
                    <th style="text-align: right;">Total Estimasi Biaya</th>
                </tr>
            </thead>
            <tbody>
                @if($diagnosis->repairCost->original_total)
                <tr>
                    <td><strong>Original (OEM Service Center)</strong></td>
                    <td>Rp {{ number_format($diagnosis->repairCost->original_part_price ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($diagnosis->repairCost->service_fee ?? 0, 0, ',', '.') }}</td>
                    <td style="text-align: right; font-weight: 700; color: #174EA6;">
                        Rp {{ number_format($diagnosis->repairCost->original_total, 0, ',', '.') }}
                    </td>
                </tr>
                @endif
                @if($diagnosis->repairCost->oem_total)
                <tr>
                    <td><strong>High-Grade OEM / Premium</strong></td>
                    <td>Rp {{ number_format($diagnosis->repairCost->oem_part_price ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($diagnosis->repairCost->service_fee ?? 0, 0, ',', '.') }}</td>
                    <td style="text-align: right; font-weight: 700; color: #174EA6;">
                        Rp {{ number_format($diagnosis->repairCost->oem_total, 0, ',', '.') }}
                    </td>
                </tr>
                @endif
                @if($diagnosis->repairCost->aftermarket_total)
                <tr>
                    <td><strong>Aftermarket Standar</strong></td>
                    <td>Rp {{ number_format($diagnosis->repairCost->aftermarket_part_price ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($diagnosis->repairCost->service_fee ?? 0, 0, ',', '.') }}</td>
                    <td style="text-align: right; font-weight: 700; color: #174EA6;">
                        Rp {{ number_format($diagnosis->repairCost->aftermarket_total, 0, ',', '.') }}
                    </td>
                </tr>
                @endif
                @if(!$diagnosis->repairCost->original_total && !$diagnosis->repairCost->oem_total)
                <tr>
                    <td><strong>Perkiraan Kisaran Biaya</strong></td>
                    <td colspan="2">Rentang Biaya Keseluruhan (Part + Jasa)</td>
                    <td style="text-align: right; font-weight: 700; color: #174EA6;">
                        Rp {{ number_format($diagnosis->repairCost->estimated_cost_min, 0, ',', '.') }} - Rp {{ number_format($diagnosis->repairCost->estimated_cost_max, 0, ',', '.') }}
                    </td>
                </tr>
                @endif
            </tbody>
        </table>

        <!-- 5. Rekomendasi Keputusan Repair vs Replace -->
        <div class="section-title">5. Rekomendasi Keputusan Repair vs Replace</div>
        @php
            $recType = $diagnosis->repairCost->recommendation_type ?? 'further_inspection';
            $boxClass = match($recType) {
                'optimal' => 'decision-repair',
                'repair' => 'decision-repair',
                'replace' => 'decision-replace',
                default => 'decision-further',
            };
        @endphp
        <div class="decision-box {{ $boxClass }}">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <h4 style="font-size: 14px; font-weight: 800;">
                    Rekomendasi: {{ $diagnosis->repairCost->recommendation_title ?? 'Pemeriksaan Lebih Lanjut' }}
                </h4>
                @if($diagnosis->repairCost->cost_to_value_ratio)
                <span style="font-size: 11px; font-weight: 700; background: rgba(0,0,0,0.06); padding: 2px 8px; border-radius: 4px;">
                    Rasio Biaya: {{ round($diagnosis->repairCost->cost_to_value_ratio, 1) }}% Nilai Perangkat
                </span>
                @endif
            </div>
            <p style="font-size: 12px; line-height: 1.6;">
                {{ $diagnosis->repairCost->recommendation_reason }}
            </p>
        </div>
        @endif

        <!-- 6. Lembar Verifikasi Teknisi Servis -->
        <div class="technician-box">
            <p style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.5px;">
                Untuk Diisi oleh Teknisi Tempat Servis Mitra / Pemeriksa:
            </p>
            <div class="tech-sig-grid">
                <div>
                    <p style="font-size: 11px; color: #64748B;">Catatan Tambahan Pemeriksaan Fisik Meja Servis:</p>
                    <div style="border-bottom: 1px dotted #CBD5E1; height: 24px; margin-top: 4px;"></div>
                    <div style="border-bottom: 1px dotted #CBD5E1; height: 24px;"></div>
                </div>
                <div style="text-align: center;">
                    <p style="font-size: 11px; color: #64748B;">Tanda Tangan & Stempel Servis:</p>
                    <div class="sig-line"></div>
                    <p style="font-size: 11px; color: #475569;">( .................................................. )</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Dokumen ini diterbitkan secara otomatis oleh sistem TechSoePair sebagai referensi awal analisis kerusakan dan estimasi benchmark.</p>
            <p style="margin-top: 2px;">TechSoePair mendukung SDG 12: Konsumsi dan Produksi yang Bertanggung Jawab melalui perpanjangan siklus hidup perangkat elektronik.</p>
        </div>
    </div>

</body>
</html>

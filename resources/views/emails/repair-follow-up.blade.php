<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Perbaikan Perangkat TechSoePair</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #F8FAFC;
            color: #0F172A;
            margin: 0;
            padding: 20px;
            font-size: 14px;
            line-height: 1.6;
        }
        .container {
            max-width: 580px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #E2E8F0;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }
        .header {
            background: #174EA6;
            color: white;
            padding: 24px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .header h1 span {
            color: #F9AB00;
        }
        .content {
            padding: 30px;
        }
        .device-box {
            background: #F1F5F9;
            border-radius: 12px;
            padding: 16px;
            margin: 20px 0;
            border-left: 4px solid #174EA6;
        }
        .btn-cta {
            display: inline-block;
            background: #174EA6;
            color: #ffffff !important;
            font-weight: 700;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 10px;
            margin: 20px 0 10px;
            text-align: center;
        }
        .sdg-badge {
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
            border-radius: 10px;
            padding: 12px;
            margin-top: 24px;
            font-size: 12px;
        }
        .footer {
            background: #F8FAFC;
            padding: 16px;
            text-align: center;
            font-size: 11px;
            color: #64748B;
            border-top: 1px solid #E2E8F0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Tech<span>Soe</span>Pair</h1>
            <p style="margin: 4px 0 0; font-size: 12px; opacity: 0.9;">Tindak Lanjut Hasil Diagnosis & Dampak Keberlanjutan</p>
        </div>
        <div class="content">
            <p>Halo, <strong>{{ $diagnosis->user->name ?? 'Pengguna TechSoePair' }}</strong>!</p>
            
            <p>Beberapa hari yang lalu, Anda telah melakukan diagnosis kerusakan smartphone melalui sistem TechSoePair:</p>

            <div class="device-box">
                <p style="margin: 0; font-weight: 700; font-size: 15px; color: #0F172A;">
                    {{ $diagnosis->device->brand }} {{ $diagnosis->device->model }}
                </p>
                <p style="margin: 4px 0 0; font-size: 12px; color: #475569;">
                    Kategori Kerusakan: <strong>{{ $diagnosis->category->name }}</strong>
                </p>
                <p style="margin: 2px 0 0; font-size: 12px; color: #64748B;">
                    Nomor Rujukan: #TSP-{{ str_pad($diagnosis->id, 5, '0', STR_PAD_LEFT) }}
                </p>
            </div>

            <p>Bagaimana kondisi smartphone Anda saat ini? Apakah Anda telah membawa perangkat ke teknisi servis, memutuskan mengganti unit, atau masih mempertimbangkannya?</p>

            <div style="text-align: center;">
                <a href="{{ url('/diagnosis/' . $diagnosis->id) }}" class="btn-cta">
                    Konfirmasi Status Smartphone Anda
                </a>
            </div>

            <div class="sdg-badge">
                <strong>Mengapa konfirmasi Anda sangat penting?</strong><br>
                Satu klik konfirmasi Anda membantu kami mengukur kontribusi nyata pengurangan limbah elektronik (*e-waste*) dan perpanjangan usia gawai dalam kerangka <strong>SDG 12: Konsumsi & Produksi yang Bertanggung Jawab</strong>.
            </div>
        </div>
        <div class="footer">
            <p>Email ini dikirim otomatis oleh sistem TechSoePair. Anda menerima pesan ini karena telah melakukan diagnosis perangkat.</p>
            <p style="margin-top: 4px;">&copy; {{ date('Y') }} TechSoePair. All rights reserved.</p>
        </div>
    </div>
</body>
</html>

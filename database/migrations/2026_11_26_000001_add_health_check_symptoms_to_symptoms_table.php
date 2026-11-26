<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $categories = DB::table('damage_categories')->get();

        $healthCheckSymptoms = [
            'layar' => [
                'name' => 'Pemeriksaan Rutin: Layar jernih, sentuhan normal, dan kaca mulus (Kondisi Prima)',
                'description' => 'Tidak ditemukan retakan, baret, goresan, titik noda mati, atau garis warna pada panel layar display.',
            ],
            'baterai' => [
                'name' => 'Pemeriksaan Rutin: Pengisian daya normal dan persentase baterai stabil (Kondisi Prima)',
                'description' => 'Bodi tidak menggelembung, suhu normal saat pengisian, dan daya tahan baterai sesuai pemakaian wajar.',
            ],
            'kamera' => [
                'name' => 'Pemeriksaan Rutin: Lensa jernih dan fokus kamera bekerja normal (Kondisi Prima)',
                'description' => 'Kaca pelindung kamera mulus tanpa goresan dan motor autofokus/OIS bekerja hening tanpa getaran.',
            ],
            'port-charger' => [
                'name' => 'Pemeriksaan Rutin: Port charger bersih dan koneksi kabel rapat normal (Kondisi Prima)',
                'description' => 'Lubang port bebas dari karat dan serat debu, konektor kabel charger menancap kuat tanpa goyang.',
            ],
            'lainnya' => [
                'name' => 'Pemeriksaan Rutin: Perangkat berfungsi normal dan bodi mulus tanpa keluhan (Kondisi Prima)',
                'description' => 'Pemeriksaan kondisi umum perangkat untuk verifikasi kesehatan fisik dan fungsi smartphone secara menyeluruh.',
            ],
        ];

        foreach ($categories as $cat) {
            $slug = $cat->slug;
            $data = $healthCheckSymptoms[$slug] ?? $healthCheckSymptoms['lainnya'];

            $exists = DB::table('symptoms')
                ->where('damage_category_id', $cat->id)
                ->where('name', $data['name'])
                ->exists();

            if (!$exists) {
                DB::table('symptoms')->insert([
                    'damage_category_id' => $cat->id,
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('symptoms')
            ->where('name', 'like', 'Pemeriksaan Rutin%')
            ->delete();
    }
};

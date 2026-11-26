# PRODUCT REQUIREMENT DOCUMENT (PRD)

# TechSoePair Web Application

**Versi:** 1.0\
**Status:** Draft\
**Jenis Produk:** AI-Powered Smartphone Repair Intelligence Platform\
**Platform:** Web Application\
**Bahasa Antarmuka:** Bahasa Indonesia

------------------------------------------------------------------------

## 1. Ringkasan Produk

TechSoePair adalah platform berbasis kecerdasan buatan yang membantu
pengguna memahami kemungkinan kerusakan smartphone melalui analisis foto
dan gejala, memperoleh estimasi biaya perbaikan, serta mempertimbangkan
apakah perangkat lebih layak diperbaiki atau diganti.

Dokumen ini berfokus pada pengembangan **rumah web TechSoePair**, yaitu
aplikasi utama yang menjadi fondasi layanan sebelum integrasi model AI
secara penuh.

### 1.1 Visi Produk

Menyediakan akses informasi diagnosis awal dan keputusan perbaikan
smartphone yang lebih mudah dipahami, transparan, dan terukur.

### 1.2 Proposisi Nilai

TechSoePair menggabungkan empat kemampuan utama:

1.  Deteksi kerusakan visual melalui gambar.
2.  Analisis gejala yang dialami pengguna.
3.  Estimasi biaya perbaikan berdasarkan referensi harga.
4.  Rekomendasi keputusan repair atau replace.

### 1.3 Batasan Produk

-   MVP berfokus pada smartphone.
-   Deteksi visual awal berfokus pada kerusakan layar.
-   Hasil diagnosis merupakan indikasi awal, bukan pengganti pemeriksaan
    teknisi.
-   Harga yang tidak memiliki sumber valid harus ditandai sebagai
    simulasi atau estimasi.
-   Fitur teknisi, marketplace servis, pembayaran, dan SaaS bisnis belum
    termasuk MVP.

------------------------------------------------------------------------

## 2. Tujuan Pengembangan

1.  Menyediakan website profesional sebagai pintu masuk seluruh layanan
    TechSoePair.
2.  Memudahkan pengguna melakukan diagnosis awal smartphone.
3.  Menampilkan hasil analisis kerusakan secara informatif.
4.  Menyediakan estimasi biaya berdasarkan data referensi.
5.  Membantu pengguna membandingkan biaya perbaikan dengan nilai
    perangkat.
6.  Menyimpan riwayat diagnosis pengguna.
7.  Menyiapkan arsitektur agar model AI Python dapat diintegrasikan
    tanpa mengubah keseluruhan aplikasi.

### 2.1 Indikator Keberhasilan MVP

-   Pengguna dapat menyelesaikan alur diagnosis dari pemilihan perangkat
    hingga melihat hasil.
-   Foto dan data diagnosis tersimpan dengan aman.
-   Hasil diagnosis dapat ditampilkan kembali melalui riwayat.
-   Estimasi biaya dapat dihitung dari referensi data yang tersedia.
-   Rekomendasi repair vs replace memiliki dasar perhitungan yang dapat
    dijelaskan.
-   Website responsif dan konsisten dengan design system.

------------------------------------------------------------------------

## 3. Target Pengguna

  -----------------------------------------------------------------------
  Segmen                              Kebutuhan
  ----------------------------------- -----------------------------------
  Pengunjung                          Memahami manfaat TechSoePair dan
                                      mencoba layanan

  Pengguna terdaftar                  Melakukan diagnosis dan menyimpan
                                      riwayat

  Teknisi servis (ekspansi)           Memanfaatkan informasi diagnosis
                                      dan calon pelanggan

  Tempat servis (ekspansi)            Mengakses layanan bisnis berbasis
                                      SaaS
  -----------------------------------------------------------------------

MVP berfokus pada pengunjung dan pengguna terdaftar. Fitur khusus
teknisi dan tempat servis direncanakan pada fase pengembangan
berikutnya.

------------------------------------------------------------------------

## 4. Ruang Lingkup MVP

### 4.1 Termasuk MVP

-   Landing page.
-   Registrasi, login, logout, dan pemulihan kata sandi.
-   Dashboard pengguna.
-   Form diagnosis smartphone.
-   Pemilihan merek dan model perangkat.
-   Input kategori kerusakan dan gejala.
-   Upload foto kondisi perangkat.
-   Halaman hasil diagnosis.
-   Estimasi biaya berbasis referensi.
-   Rekomendasi repair vs replace.
-   Riwayat dan detail diagnosis.
-   Halaman panduan perawatan.
-   Halaman tentang produk.

### 4.2 Tidak Termasuk MVP

-   Marketplace teknisi.
-   Booking tempat servis.
-   Pembayaran online.
-   Chat langsung dengan teknisi.
-   Dashboard SaaS untuk tempat servis.
-   Aplikasi mobile native.
-   Diagnosis seluruh komponen hardware secara otomatis.
-   Klaim diagnosis pasti hanya berdasarkan foto.

------------------------------------------------------------------------

## 5. Identitas Visual dan Design System

### 5.1 Arah Desain

**Tema:** Modern, Professional, Clean, Aesthetic, Technology-oriented.

Prinsip desain:

-   Layout bersih dengan whitespace yang cukup.
-   Hierarki tipografi jelas.
-   Komponen dan radius konsisten.
-   Navigasi sederhana dan mudah dipahami.
-   Card dengan border halus dan bayangan ringan.
-   Animasi ringan dan tidak mengganggu.
-   Tampilan responsif untuk desktop, tablet, dan smartphone.
-   Tidak menggunakan emoji pada seluruh antarmuka.

### 5.2 Palet Warna

  -----------------------------------------------------------------------
  Token                   Hex                     Penggunaan
  ----------------------- ----------------------- -----------------------
  Primary Blue            `#174EA6`               Identitas brand,
                                                  navigasi, heading
                                                  penting

  Action Blue             `#2563EB`               CTA, link, elemen
                                                  interaktif

  White                   `#FFFFFF`               Background utama dan
                                                  card

  Accent Yellow           `#FACC15`               Highlight, badge, aksen

  Soft Background         `#F1F5F9`               Background section dan
                                                  dashboard

  Primary Text            `#334155`               Teks utama

  Secondary Text          `#64748B`               Teks pendukung

  Border                  `#E2E8F0`               Garis pemisah dan
                                                  border komponen
  -----------------------------------------------------------------------

Proporsi visual yang disarankan:

-   Putih dan soft background: 65%.
-   Biru: 30%.
-   Kuning: 5%.

Warna kuning digunakan sebagai aksen, bukan untuk paragraf panjang atau
teks kecil karena keterbacaan dan kontrasnya.

### 5.3 Tipografi

**Font utama: Plus Jakarta Sans** dari Google Fonts.

  Weight         Penggunaan
  -------------- -------------------------
  400 Regular    Body text
  500 Medium     Label dan teks navigasi
  600 Semibold   Subheading dan tombol
  700 Bold       Heading dan judul utama

### 5.4 Komponen UI

-   Button: primary, secondary, outline, dan text.
-   Input: text, select, textarea, checkbox.
-   Card: default, feature, statistic, diagnosis result.
-   Badge: status diagnosis dan kategori.
-   Modal dan dialog konfirmasi.
-   Toast atau inline alert.
-   Upload area dengan drag-and-drop.
-   Skeleton loading.
-   Empty state.
-   Pagination.
-   Breadcrumb.

Gunakan Lucide Icons untuk ikon antarmuka. Jangan menggunakan emoji
sebagai pengganti ikon.

------------------------------------------------------------------------

## 6. Struktur Navigasi dan Halaman

### 6.1 Navigasi Publik

-   Beranda
-   Diagnosis
-   Panduan
-   Tentang
-   Masuk
-   Mulai Diagnosis

### 6.2 Navigasi Pengguna Terautentikasi

-   Dashboard
-   Diagnosis Baru
-   Riwayat Diagnosis
-   Panduan
-   Profil
-   Keluar

### 6.3 Daftar Halaman

  Halaman          URL                    Akses          Fungsi
  ---------------- ---------------------- -------------- --------------------
  Beranda          `/`                    Publik         Landing page
  Diagnosis        `/diagnosis`           Pengguna       Memulai diagnosis
  Panduan          `/guides`              Publik         Daftar artikel
  Detail panduan   `/guides/{slug}`       Publik         Membaca artikel
  Tentang          `/about`               Publik         Informasi produk
  Login            `/login`               Publik         Autentikasi
  Register         `/register`            Publik         Registrasi
  Dashboard        `/dashboard`           Pengguna       Ringkasan pengguna
  Riwayat          `/diagnosis/history`   Pengguna       Daftar diagnosis
  Detail hasil     `/diagnosis/{id}`      Pemilik data   Detail diagnosis
  Profil           `/profile`             Pengguna       Pengaturan profil

------------------------------------------------------------------------

## 7. Spesifikasi Fitur

### 7.1 Landing Page

**Prioritas:** P0

**Tujuan:** Memperkenalkan TechSoePair dan mengarahkan pengunjung untuk
memulai diagnosis.

Bagian halaman:

1.  Navbar.
2.  Hero section dengan headline, deskripsi, dan CTA.
3.  Penjelasan masalah yang diselesaikan.
4.  Feature cards.
5.  Cara kerja TechSoePair.
6.  Section repair vs replace.
7.  Artikel atau panduan perawatan pilihan.
8.  CTA akhir.
9.  Footer.

CTA utama: **Mulai Diagnosis**.

Landing page harus menjelaskan bahwa hasil analisis merupakan diagnosis
awal berbantuan AI.

### 7.2 Autentikasi

**Prioritas:** P0

Fitur:

-   Register.
-   Login.
-   Logout.
-   Forgot password.
-   Validasi form.
-   Proteksi route pengguna.

Gunakan Laravel Breeze dengan Vue dan Inertia sebagai fondasi
autentikasi, kemudian sesuaikan UI dengan design system TechSoePair.

### 7.3 Form Diagnosis

**Prioritas:** P0

**Tujuan:** Mengumpulkan informasi perangkat, gejala, dan foto untuk
proses diagnosis.

Alur:

1.  Pengguna memulai diagnosis.
2.  Memilih merek smartphone.
3.  Memilih atau mengisi model perangkat.
4.  Memilih kategori keluhan.
5.  Memilih gejala yang dialami.
6.  Menambahkan deskripsi opsional.
7.  Mengunggah foto.
8.  Meninjau data.
9.  Mengirim diagnosis.

Field:

  -----------------------------------------------------------------------
  Field                   Tipe                    Ketentuan
  ----------------------- ----------------------- -----------------------
  Brand                   Select                  Merek smartphone

  Device model            Select/input            Model perangkat

  Damage category         Select                  Layar, baterai, kamera,
                                                  port charger, lainnya

  Symptoms                Checkbox                Satu atau lebih gejala

  Description             Textarea                Opsional

  Image                   File upload             Maksimal 3 foto
  -----------------------------------------------------------------------

Validasi upload:

-   Format: JPG, JPEG, PNG, WEBP.
-   Ukuran maksimal: 5 MB per gambar.
-   Maksimal: 3 gambar per diagnosis.
-   Validasi MIME type dan ukuran di frontend serta backend.
-   Foto disimpan pada storage privat.
-   Nama file dibuat aman dan tidak menggunakan nama asli yang diberikan
    pengguna.

### 7.4 Hasil Diagnosis

**Prioritas:** P0

Informasi yang ditampilkan:

-   Identitas perangkat.
-   Foto yang dianalisis.
-   Kategori kerusakan yang terdeteksi.
-   Lokasi kerusakan jika model mendukung bounding box.
-   Tingkat keyakinan model jika tersedia.
-   Kemungkinan penyebab.
-   Rekomendasi tindakan.
-   Estimasi biaya.
-   Rekomendasi repair atau replace.

Status diagnosis yang disarankan:

-   `pending`: menunggu analisis.
-   `processing`: sedang dianalisis.
-   `completed`: analisis selesai.
-   `failed`: analisis gagal.

Jika AI belum tersedia, gunakan status simulasi khusus development.
Jangan menampilkan data simulasi sebagai hasil AI sungguhan di
lingkungan produksi.

### 7.5 Estimasi Biaya Perbaikan

**Prioritas:** P0

Komponen perhitungan:

-   Harga komponen.
-   Estimasi ongkos jasa.
-   Biaya tambahan jika ada.

Sistem harus menampilkan rentang estimasi jika harga tidak pasti.

Setiap referensi harga sebaiknya menyimpan:

-   Sumber data.
-   Tanggal pembaruan.
-   Model perangkat.
-   Komponen.
-   Rentang harga.
-   Jenis harga: referensi, simulasi, atau input mitra.

Jangan menghasilkan harga pasar yang tidak memiliki sumber. Jika data
belum tersedia, tampilkan bahwa estimasi belum dapat diberikan.

### 7.6 Repair vs Replace Recommendation

**Prioritas:** P0

Tujuan: Membantu pengguna membandingkan biaya perbaikan dengan nilai
perangkat.

Input:

-   Estimasi biaya perbaikan.
-   Estimasi nilai perangkat saat ini.
-   Harga perangkat pengganti jika tersedia.

Output:

-   Rekomendasi perbaikan.
-   Pertimbangkan penggantian.
-   Data belum cukup untuk memberikan rekomendasi.

Rekomendasi harus disertai alasan dan angka yang digunakan. Jangan
membuat keputusan mutlak hanya berdasarkan satu persentase tanpa
menjelaskan asumsi.

### 7.7 Dashboard Pengguna

**Prioritas:** P1

Komponen:

-   Welcome section.
-   Ringkasan jumlah diagnosis.
-   Diagnosis terbaru.
-   Shortcut diagnosis baru.
-   Riwayat diagnosis.
-   Informasi akun.

### 7.8 Riwayat Diagnosis

**Prioritas:** P1

Fitur:

-   Daftar diagnosis milik pengguna.
-   Tanggal diagnosis.
-   Model smartphone.
-   Kategori kerusakan.
-   Status analisis.
-   Akses detail hasil.
-   Pagination.

Pengguna hanya boleh mengakses diagnosis miliknya sendiri.

### 7.9 Panduan Perawatan

**Prioritas:** P1

Kategori konten:

-   Perawatan baterai.
-   Perawatan layar.
-   Perawatan kamera.
-   Perawatan port charger.
-   Perawatan smartphone secara umum.

MVP dapat menggunakan artikel statis yang dikelola melalui database.

### 7.10 Profil Pengguna

**Prioritas:** P1

-   Melihat informasi profil.
-   Memperbarui nama dan email sesuai aturan autentikasi.
-   Mengubah kata sandi.
-   Keluar dari akun.

------------------------------------------------------------------------

## 8. User Flow

### 8.1 Alur Pengunjung

1.  Membuka landing page.
2.  Membaca informasi produk.
3.  Memilih CTA diagnosis.
4.  Jika belum login, diarahkan ke login atau registrasi.
5.  Setelah autentikasi, masuk ke form diagnosis.

### 8.2 Alur Diagnosis

``` mermaid
flowchart TD
    A["Mulai Diagnosis"] --> B["Pilih Merek Smartphone"]
    B --> C["Pilih Model Perangkat"]
    C --> D["Pilih Kategori Keluhan"]
    D --> E["Isi Gejala"]
    E --> F["Upload Foto"]
    F --> G["Review Data"]
    G --> H["Kirim Diagnosis"]
    H --> I["Proses Analisis"]
    I --> J["Tampilkan Hasil"]
    J --> K["Estimasi Biaya"]
    K --> L["Rekomendasi Repair atau Replace"]
    L --> M["Simpan ke Riwayat"]
```

------------------------------------------------------------------------

## 9. Arsitektur Teknologi

### 9.1 Stack

  Layer             Teknologi
  ----------------- -----------------------
  Backend           Laravel 13
  Frontend          Vue 3 Composition API
  Bridge            Inertia.js
  Styling           Tailwind CSS
  Database          MySQL
  Authentication    Laravel Breeze
  Icons             Lucide Icons
  Font              Plus Jakarta Sans
  AI Service        Python + FastAPI
  Computer Vision   YOLO

### 9.2 Arsitektur Komunikasi

``` mermaid
flowchart TD
    A["Browser"] --> B["Vue 3 + Inertia.js"]
    B --> C["Laravel 13 Backend"]
    C --> D[("MySQL")]
    C --> E["Python FastAPI"]
    E --> F["YOLO Model"]
    F --> E
    E --> C
    C --> B
```

Laravel menjadi pusat pengelolaan aplikasi, autentikasi, data, dan
business logic. Python FastAPI menangani inference model AI.

Integrasi AI harus dibuat melalui service abstraction agar endpoint dan
implementasi model dapat diganti tanpa mengubah alur utama aplikasi.

------------------------------------------------------------------------

## 10. Rancangan Database

Tabel awal:

  Tabel                 Fungsi
  --------------------- ---------------------------
  `users`               Data pengguna
  `devices`             Merek dan model perangkat
  `damage_categories`   Kategori kerusakan
  `symptoms`            Daftar gejala
  `diagnoses`           Data diagnosis
  `diagnosis_images`    Foto diagnosis
  `diagnosis_results`   Hasil analisis
  `components`          Komponen perangkat
  `component_prices`    Referensi harga komponen
  `repair_costs`        Estimasi biaya perbaikan
  `repair_guides`       Artikel panduan

### 10.1 Relasi

-   User memiliki banyak diagnosis.
-   Device dapat digunakan pada banyak diagnosis.
-   Diagnosis memiliki banyak foto.
-   Diagnosis memiliki satu atau lebih hasil analisis sesuai rancangan
    model.
-   Damage category memiliki banyak symptoms.
-   Device memiliki banyak components.
-   Component memiliki banyak component prices.
-   Repair guide dapat memiliki kategori.

Gunakan foreign key, index, timestamp, dan constraint yang sesuai.

------------------------------------------------------------------------

## 11. Non-Functional Requirements

### 11.1 Performance

-   Halaman publik harus ringan.
-   Gunakan pagination untuk data daftar.
-   Optimalkan ukuran gambar sebelum ditampilkan.
-   Gunakan lazy loading untuk gambar yang tidak langsung terlihat.
-   Hindari query N+1.

### 11.2 Security

-   Password wajib menggunakan hashing Laravel.
-   Terapkan CSRF protection.
-   Terapkan validasi server-side.
-   Terapkan authorization untuk seluruh data privat.
-   Foto diagnosis disimpan secara privat.
-   Batasi ukuran dan tipe file upload.
-   Hindari menampilkan stack trace pada production.
-   Simpan secret dan API key dalam environment variables.

### 11.3 Usability

-   Responsive pada desktop, tablet, dan smartphone.
-   Form memiliki label dan pesan error yang jelas.
-   Tampilkan loading state saat proses berjalan.
-   Tampilkan empty state saat belum ada riwayat.
-   Tampilkan error state jika proses gagal.
-   Gunakan kontras warna yang memadai.

### 11.4 Maintainability

-   Gunakan reusable Vue components.
-   Pisahkan layout publik dan authenticated.
-   Gunakan Form Request untuk validasi kompleks.
-   Gunakan service class untuk business logic.
-   Gunakan migration dan seeder.
-   Pisahkan integrasi AI dari controller.
-   Gunakan penamaan konsisten.

------------------------------------------------------------------------

## 12. Acceptance Criteria

### P0 - Wajib

-   [ ] Landing page dapat diakses.
-   [ ] Register berfungsi.
-   [ ] Login dan logout berfungsi.
-   [ ] Halaman diagnosis dapat diakses setelah autentikasi.
-   [ ] Pengguna dapat memilih merek dan model smartphone.
-   [ ] Pengguna dapat mengisi kategori dan gejala.
-   [ ] Pengguna dapat mengunggah foto sesuai ketentuan.
-   [ ] Validasi form berjalan di frontend dan backend.
-   [ ] Diagnosis tersimpan di database.
-   [ ] Status diagnosis dapat ditampilkan.
-   [ ] Halaman hasil diagnosis tersedia.
-   [ ] Estimasi biaya menggunakan referensi data.
-   [ ] Rekomendasi repair vs replace menampilkan alasan.
-   [ ] Tidak ada hasil simulasi yang diklaim sebagai hasil AI produksi.

### P1 - Penting

-   [ ] Dashboard pengguna tersedia.
-   [ ] Riwayat diagnosis tersedia.
-   [ ] Detail diagnosis dapat dibuka oleh pemilik data.
-   [ ] Panduan perawatan tersedia.
-   [ ] Profil pengguna dapat diperbarui.
-   [ ] Pagination berjalan.
-   [ ] Empty, loading, dan error state tersedia.

### Design Quality

-   [ ] Warna mengikuti design system.
-   [ ] Plus Jakarta Sans digunakan konsisten.
-   [ ] Tidak ada emoji dalam UI.
-   [ ] Tampilan responsif.
-   [ ] Navigasi berfungsi.
-   [ ] Komponen reusable.
-   [ ] Tidak ada placeholder yang terlihat seperti fitur selesai.

------------------------------------------------------------------------

## 13. Tahapan Implementasi

  Fase   Fokus                                   Output
  ------ --------------------------------------- --------------------------
  1      Setup Laravel, Vue, Inertia, Tailwind   Fondasi project
  2      Design system dan komponen              UI foundation
  3      Landing page dan halaman publik         Public website
  4      Authentication                          Login dan register
  5      Diagnosis form dan upload               Input diagnosis
  6      Database dan business logic             Data diagnosis tersimpan
  7      Hasil diagnosis dan estimasi            Alur hasil awal
  8      Dashboard dan riwayat                   User workspace
  9      Panduan dan profil                      Halaman pendukung
  10     Testing dan refinement                  MVP rumah web

Implementasi dilakukan bertahap. Pastikan setiap fase dapat dijalankan
sebelum melanjutkan ke fase berikutnya.

------------------------------------------------------------------------

## 14. Instruksi Implementasi untuk AI Coding Agent

Bertindak sebagai Senior Full-Stack Developer dan UI/UX Engineer.

Bangun rumah web TechSoePair berdasarkan PRD ini.

### Aturan wajib

1.  Gunakan Laravel 13.
2.  Gunakan Vue 3 Composition API.
3.  Gunakan Inertia.js.
4.  Gunakan Tailwind CSS.
5.  Gunakan MySQL.
6.  Gunakan Plus Jakarta Sans.
7.  Gunakan Lucide Icons.
8.  Jangan menggunakan React.
9.  Jangan menggunakan emoji.
10. Jangan membuat AI palsu atau hasil diagnosis yang menyesatkan.
11. Jangan menyimpan foto diagnosis pada lokasi publik tanpa kontrol
    akses.
12. Jangan membangun fitur di luar scope tanpa alasan yang jelas.

### Urutan kerja

**Phase 1: Project Setup** - Periksa environment dan struktur project. -
Periksa versi PHP, Composer, Node, dan package manager. - Siapkan
Laravel 13. - Pasang Vue, Inertia, dan Tailwind. - Siapkan
autentikasi. - Buat design tokens dan font.

**Phase 2: Public Website** - Buat landing page. - Buat halaman
panduan. - Buat halaman tentang. - Pastikan navigasi dan responsive
layout.

**Phase 3: Authentication** - Buat register, login, logout, dan forgot
password. - Terapkan proteksi route.

**Phase 4: Diagnosis** - Buat form diagnosis. - Buat pemilihan perangkat
dan gejala. - Implementasikan upload foto. - Implementasikan validasi.

**Phase 5: Business Logic** - Buat migration dan relasi database. -
Implementasikan penyimpanan diagnosis. - Buat hasil diagnosis dengan
status yang benar. - Buat estimasi biaya berbasis referensi. - Buat
perhitungan repair vs replace.

**Phase 6: User Workspace** - Buat dashboard. - Buat riwayat
diagnosis. - Buat detail diagnosis. - Buat profil pengguna.

**Phase 7: Quality Assurance** - Uji seluruh alur. - Periksa
authorization. - Periksa keamanan upload. - Uji responsive layout. -
Perbaiki error dan inkonsistensi UI.

### Aturan pengerjaan

-   Periksa project yang tersedia sebelum mengubah file.
-   Jangan menimpa pekerjaan yang sudah ada tanpa pemeriksaan.
-   Gunakan reusable components.
-   Hindari satu file Vue yang terlalu besar.
-   Jangan menggunakan hardcoded data sebagai pengganti business logic
    produksi.
-   Buat seeder hanya untuk data awal yang memang diperlukan.
-   Dokumentasikan konfigurasi dan cara menjalankan project.
-   Setelah setiap fase, laporkan file yang dibuat, perubahan penting,
    dan hasil pengujian.

Mulai dari Phase 1. Jangan langsung melompat ke seluruh implementasi
sekaligus.

------------------------------------------------------------------------

## 15. Catatan Pengembangan Berikutnya

Fase lanjutan setelah rumah web stabil:

1.  Audit dan preprocessing dataset gambar.
2.  Training dan evaluasi model Computer Vision.
3.  Pengembangan Symptom Diagnosis Engine.
4.  Pengembangan Repair Cost Estimator dengan referensi harga.
5.  Integrasi Python FastAPI ke Laravel.
6.  Pengujian hasil diagnosis dengan skenario terkontrol.
7.  Pengembangan dashboard teknisi dan model SaaS.

**Prinsip utama:** TechSoePair harus membedakan data referensi,
simulasi, dan hasil AI. Transparansi hasil lebih penting daripada
menampilkan fitur AI yang belum terbukti.

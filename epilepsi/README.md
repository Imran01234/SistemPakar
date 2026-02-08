# Sistem Pakar Diagnosa Epilepsi
### Metode Backward Chaining dengan Certainty Factor

---

##  Deskripsi Sistem

Sistem pakar ini dirancang untuk membantu mendiagnosa jenis epilepsi berdasarkan gejala yang dialami pasien menggunakan metode **Backward Chaining**. Sistem ini menggunakan teknik inferensi mundur yang dimulai dari hipotesis (penyakit) dan mencari bukti (gejala) yang mendukungnya.

### Fitur Utama:
-  Diagnosa 7 jenis epilepsi berbeda
-  Metode Backward Chaining untuk inferensi
-  Perhitungan Certainty Factor (CF) untuk tingkat kepastian
-  Interface web yang user-friendly dan responsif
-  Sistem penilaian keyakinan gejala oleh user
-  Riwayat diagnosa tersimpan di database
-  Rekomendasi penanganan dan pencegahan

---

## Jenis Epilepsi yang Dapat Didiagnosa

1. **Epilepsi Umum Tonik-Klonik (Grand Mal)** - P001
2. **Epilepsi Absence (Petit Mal)** - P002
3. **Epilepsi Parsial Sederhana** - P003
4. **Epilepsi Parsial Kompleks** - P004
5. **Epilepsi Mioklonik** - P005
6. **Epilepsi Atonik (Drop Attack)** - P006
7. **Status Epileptikus** - P007

---

## Cara Kerja Backward Chaining

### Prinsip Dasar:
Backward chaining bekerja dengan cara **mundur** dari kesimpulan (hipotesis) ke fakta yang mendukungnya.

### Alur Kerja:
1. **Mulai dari Hipotesis**: Sistem memiliki 7 kemungkinan penyakit epilepsi
2. **Cari Bukti Pendukung**: Untuk setiap penyakit, sistem mencari gejala-gejala yang mendukung
3. **Cocokkan dengan Input User**: Bandingkan gejala dari basis pengetahuan dengan gejala yang dipilih user
4. **Hitung Certainty Factor**: 
   - CF(H,E) = CF(H) × CF(E)
   - CF Kombinasi: CF₁,₂ = CF₁ + CF₂ × (1 - CF₁)
5. **Tentukan Diagnosa**: Penyakit dengan CF tertinggi menjadi hasil diagnosa

### Contoh Ilustrasi:
```
Hipotesis: Epilepsi Grand Mal (P001)
↓
Cari gejala yang mendukung dari basis pengetahuan:
- G001: Kejang seluruh tubuh (CF Pakar: 0.95)
- G002: Kehilangan kesadaran (CF Pakar: 0.95)
- G003: Kekakuan tubuh (CF Pakar: 0.90)
↓
Cocokkan dengan gejala yang dipilih user:
✓ G001 dipilih (CF User: 1.0)
✓ G002 dipilih (CF User: 0.8)
✓ G003 dipilih (CF User: 1.0)
↓
Hitung CF untuk setiap gejala:
- CF(H,E₁) = 0.95 × 1.0 = 0.95
- CF(H,E₂) = 0.95 × 0.8 = 0.76
- CF(H,E₃) = 0.90 × 1.0 = 0.90
↓
Kombinasikan CF:
- CF₁,₂ = 0.95 + 0.76 × (1 - 0.95) = 0.988
- CF_total = 0.988 + 0.90 × (1 - 0.988) = 0.999
↓
Hasil: Epilepsi Grand Mal dengan tingkat kepastian 99.9%
```

---

## Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Font**: Google Fonts (Crimson Pro, DM Sans)
- **Design Pattern**: MVC-like structure

---

## Struktur File

```
sistem-pakar-epilepsi/
│
├── index.php           # Halaman utama (form diagnosa)
├── process.php         # Backend logic backward chaining
├── config.php          # Konfigurasi database
├── style.css           # Stylesheet
├── script.js           # JavaScript frontend
├── database.sql        # Schema dan data database
└── README.md          # Dokumentasi (file ini)
```

---

##  Instalasi

### Prasyarat:
- XAMPP / WAMP / LAMP / MAMP (atau server lokal lainnya)
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web Browser (Chrome, Firefox, Safari, Edge)

### Langkah Instalasi:

1. **Download dan Extract File**
   ```
   Download semua file sistem pakar epilepsi
   Extract ke folder htdocs (untuk XAMPP) atau www (untuk WAMP)
   ```

2. **Buat Database**
   - Buka phpMyAdmin (http://localhost/phpmyadmin)
   - Klik "New" untuk membuat database baru
   - Nama database: `sistem_pakar_epilepsi`
   - Collation: `utf8mb4_general_ci`

3. **Import Database**
   - Pilih database `sistem_pakar_epilepsi`
   - Klik tab "Import"
   - Choose file → pilih `database.sql`
   - Klik "Go" untuk import

4. **Konfigurasi Database** (opsional)
   - Buka file `config.php`
   - Sesuaikan kredensial database jika berbeda:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'sistem_pakar_epilepsi');
   ```

5. **Jalankan Aplikasi**
   - Start Apache dan MySQL di XAMPP/WAMP
   - Buka browser
   - Akses: `http://localhost/sistem-pakar-epilepsi/index.php`

---

##  Cara Penggunaan

### 1. Isi Data Pasien
- Masukkan nama lengkap pasien
- Masukkan umur dalam tahun
- Pilih jenis kelamin

### 2. Pilih Gejala
- Centang semua gejala yang dialami pasien
- Untuk setiap gejala yang dipilih, pilih tingkat keyakinan:
  - **0.2**: Sangat Tidak Yakin
  - **0.4**: Tidak Yakin
  - **0.6**: Cukup Yakin
  - **0.8**: Yakin
  - **1.0**: Sangat Yakin (default)

### 3. Submit Diagnosa
- Klik tombol "🔍 Diagnosa Sekarang"
- Sistem akan memproses dengan metode backward chaining
- Hasil diagnosa akan ditampilkan beserta:
  - Nama penyakit
  - Tingkat kepastian (Certainty Factor)
  - Deskripsi penyakit
  - Gejala yang cocok dengan perhitungan CF
  - Rekomendasi penanganan
  - Saran pencegahan

### 4. Lihat Hasil
- Hasil diagnosa utama ditampilkan dengan CF tertinggi
- Kemungkinan diagnosa lainnya juga ditampilkan (jika ada)
- Anda dapat mencetak hasil diagnosa

---

## 🔬 Penjelasan Certainty Factor

### Formula CF:
1. **CF untuk satu gejala**:
   ```
   CF(H,E) = CF(H) × CF(E)
   ```
   - CF(H) = Certainty Factor dari pakar (basis pengetahuan)
   - CF(E) = Certainty Factor dari user (tingkat keyakinan)

2. **CF kombinasi untuk multiple gejala**:
   ```
   CF₁,₂ = CF₁ + CF₂ × (1 - CF₁)
   ```

### Interpretasi Nilai CF:
- **0.0 - 0.2**: Sangat tidak pasti
- **0.2 - 0.4**: Tidak pasti
- **0.4 - 0.6**: Cukup pasti
- **0.6 - 0.8**: Pasti
- **0.8 - 1.0**: Sangat pasti

---

##  Struktur Database

### Tabel: `penyakit`
- `id_penyakit` (VARCHAR): Kode unik penyakit
- `nama_penyakit` (VARCHAR): Nama penyakit
- `deskripsi` (TEXT): Deskripsi penyakit
- `penanganan` (TEXT): Cara penanganan
- `pencegahan` (TEXT): Cara pencegahan

### Tabel: `gejala`
- `id_gejala` (VARCHAR): Kode unik gejala
- `nama_gejala` (VARCHAR): Nama gejala
- `bobot` (DECIMAL): Bobot gejala

### Tabel: `basis_pengetahuan`
- `id_rule` (INT): ID rule
- `id_penyakit` (VARCHAR): Foreign key ke tabel penyakit
- `id_gejala` (VARCHAR): Foreign key ke tabel gejala
- `cf_pakar` (DECIMAL): Certainty Factor dari pakar

### Tabel: `riwayat_diagnosa`
- `id_diagnosa` (INT): ID diagnosa
- `nama_pasien` (VARCHAR): Nama pasien
- `umur` (INT): Umur pasien
- `jenis_kelamin` (ENUM): L/P
- `gejala_dipilih` (TEXT): List gejala yang dipilih
- `hasil_diagnosa` (VARCHAR): ID penyakit hasil diagnosa
- `nilai_cf` (DECIMAL): Nilai CF hasil diagnosa
- `tanggal_diagnosa` (TIMESTAMP): Waktu diagnosa

---

## Disclaimer

**PENTING**: 
- Sistem ini adalah sistem pakar berbasis pengetahuan untuk **referensi awal** saja
- Hasil diagnosa **BUKAN** merupakan diagnosa medis yang definitif
- Selalu **konsultasikan dengan dokter spesialis neurologi** untuk diagnosa dan penanganan yang tepat
- Sistem ini tidak menggantikan pemeriksaan medis profesional
- Jangan gunakan sistem ini untuk self-diagnosis tanpa konsultasi medis

---

## Referensi

1. **Backward Chaining**:
   - Russell, S., & Norvig, P. (2020). Artificial Intelligence: A Modern Approach
   - Turban, E., et al. (2010). Decision Support and Business Intelligence Systems

2. **Certainty Factor**:
   - Shortliffe, E. H., & Buchanan, B. G. (1975). A model of inexact reasoning in medicine
   - Giarratano, J., & Riley, G. (2004). Expert Systems: Principles and Programming

3. **Epilepsi**:
   - WHO. (2023). Epilepsy Fact Sheet
   - International League Against Epilepsy (ILAE)

---

## Pengembangan Lebih Lanjut

Beberapa ide pengembangan:
- [ ] Tambah metode Forward Chaining untuk perbandingan
- [ ] Implementasi fuzzy logic untuk CF yang lebih dinamis
- [ ] Export hasil diagnosa ke PDF
- [ ] Dashboard admin untuk manajemen basis pengetahuan
- [ ] API endpoint untuk integrasi dengan sistem lain
- [ ] Machine learning untuk update CF berdasarkan feedback
- [ ] Multi-language support (English, etc.)

---

## Support

Jika ada pertanyaan atau masalah:
1. Periksa dokumentasi ini terlebih dahulu
2. Periksa konfigurasi database dan file
3. Pastikan semua file ada dan tidak corrupt
4. Cek error log di browser console atau PHP error log

---

## Lisensi

Sistem ini dibuat untuk tujuan edukasi dan pembelajaran.

---

## Acknowledgments

Terima kasih kepada:
- WHO dan ILAE untuk informasi epilepsi
- Komunitas PHP dan MySQL
- Para ahli AI dan Expert Systems

---

**Version**: 1.0.0  
**Last Updated**: 2024  
**Author**: [Your Name]

---

-- Database: sistem_pakar_epilepsi
-- Sistem Pakar Diagnosa Epilepsi 

CREATE DATABASE IF NOT EXISTS sistem_pakar_epilepsi;
USE sistem_pakar_epilepsi;

-- Tabel Penyakit Epilepsi
CREATE TABLE IF NOT EXISTS penyakit (
    id_penyakit VARCHAR(10) PRIMARY KEY,
    nama_penyakit VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    penanganan TEXT,
    pencegahan TEXT
);

-- Tabel Gejala
CREATE TABLE IF NOT EXISTS gejala (
    id_gejala VARCHAR(10) PRIMARY KEY,
    nama_gejala VARCHAR(200) NOT NULL,
    bobot DECIMAL(3,2) DEFAULT 1.0
);

-- Tabel Basis Pengetahuan (Rules)
CREATE TABLE IF NOT EXISTS basis_pengetahuan (
    id_rule INT AUTO_INCREMENT PRIMARY KEY,
    id_penyakit VARCHAR(10) NOT NULL,
    id_gejala VARCHAR(10) NOT NULL,
    cf_pakar DECIMAL(3,2) NOT NULL,
    FOREIGN KEY (id_penyakit) REFERENCES penyakit(id_penyakit),
    FOREIGN KEY (id_gejala) REFERENCES gejala(id_gejala)
);

-- Tabel Riwayat Diagnosa
CREATE TABLE IF NOT EXISTS riwayat_diagnosa (
    id_diagnosa INT AUTO_INCREMENT PRIMARY KEY,
    nama_pasien VARCHAR(100),
    umur INT,
    jenis_kelamin ENUM('L', 'P'),
    gejala_dipilih TEXT,
    hasil_diagnosa VARCHAR(10),
    nilai_cf DECIMAL(5,2),
    tanggal_diagnosa TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hasil_diagnosa) REFERENCES penyakit(id_penyakit)
);

-- Insert Data Penyakit
INSERT INTO penyakit (id_penyakit, nama_penyakit, deskripsi, penanganan, pencegahan) VALUES
('P1', 'Epilepsi Umum', 
 'Epilepsi adalah gangguan neurologis kronis yang ditandai oleh kejang berulang akibat aktivitas listrik abnormal di otak.',
 'Obat Antikejang: Seperti lamotrigin, levetirasetam, atau valproat untuk mengontrol kejang. Efektif pada 70% kasus; dosis disesuaikan. Operasi atau Terapi Canggih: Untuk kejang refrakter, seperti reseksi otak atau stimulasi saraf vagus (VNS). Diet ketogenik juga membantu beberapa orang.',
 'Hindari pemicu: Kurang tidur, stres, alkohol, kafein, atau cahaya berkedip. Rutinitas sehat: Tidur cukup, olahraga ringan, makan seimbang, dan hindari merokok. Keamanan: Gunakan gelang medis; ikuti aturan mengemudi jika diperlukan.'),

('P2', 'Epilepsi Parsial Primer',
 'Epilepsi parsial adalah gangguan saraf yang ditandai oleh kejang yang bermula dari satu bagian tertentu pada otak. Karena hanya sebagian otak yang terlibat, gejala kejang bisa berbeda-beda tergantung area otak yang terkena.',
 'Epilepsi parsial dapat berkembang menjadi kejang umum (tonik-klonik) jika aktivitas listrik menyebar ke seluruh otak. Penyebab: Cedera kepala, Infeksi otak, Tumor otak, Stroke, Kelainan perkembangan otak, Faktor genetik.',
 'Epilepsi parsial umumnya ditangani dengan: Obat anti epilepsi, Terapi bedah (jika obat tidak efektif), Perubahan gaya hidup untuk menghindari pemicu kejang.'),

('P3', 'Epilepsi Parsial Sekunder',
 'Epilepsi sekunder (juga disebut epilepsi simptomatik) adalah epilepsi yang terjadi akibat adanya penyebab atau kerusakan otak yang jelas. Artinya, kejang muncul sebagai akibat penyakit atau cedera tertentu, bukan terjadi tanpa sebab.',
 'Karena epilepsi sekunder disebabkan oleh gangguan tertentu pada otak, maka solusi utama adalah: Operasi tumor otak, Pengobatan infeksi otak (meningitis, ensefalitis), Penanganan stroke, Terapi pada cedera kepala.',
 'Penggunaan Obat Antiepilepsi, Diberikan untuk mengontrol dan mencegah kejang, Diminum secara teratur sesuai anjuran dokter, Tidak boleh dihentikan tiba-tiba');

-- Insert Data Gejala
INSERT INTO gejala (id_gejala, nama_gejala, bobot) VALUES
('A1', 'Hilang kesadaran', 0.8),
('A2', 'Kontrakasi otot kepala', 0.4),
('A3', 'Kejang toknik klonik', 0.6),
('A4', 'Keluar busa dari mulut', 0.8),
('A5', 'Mengeluarkan urine', 0.1),
('A6', 'Mengorok', 0.6),
('A7', 'Keterbelakangan mental', 0.4),
('A8', 'Melempar benda', 0.8),
('A9', 'Rasa kesemutan', 0.1),
('A10', 'Daya ingat terganggu', 0.4),
('A11', 'Timbulnya halusinasi', 0.6),
('A12', 'Berlari tanpa tujuan', 0.8),
('A13', 'Faktor Keturunan', 0.4);

-- Insert Data Basis Pengetahuan 
-- Epilepsi Umum
INSERT INTO basis_pengetahuan (id_penyakit, id_gejala, cf_pakar) VALUES
('P1', 'A1', 0.8),
('P1', 'A2', 0.4),
('P1', 'A3', 0.6),
('P1', 'A4', 0.8),
('P1', 'A5', 0.1),
('P1', 'A6', 0.6),
('P1', 'A7', 0.4),
('P1', 'A8', 0.8);
 
-- Epilepsi parsial primer
INSERT INTO basis_pengetahuan (id_penyakit, id_gejala, cf_pakar) VALUES
('P2', 'A9', 0.1),
('P2', 'A10', 0.4),
('P2', 'A11', 0.6),
('P2', 'A12', 0.8),
('P2', 'A13', 0.4);

-- Epilepsi Parsial Sekunder
INSERT INTO basis_pengetahuan (id_penyakit, id_gejala, cf_pakar) VALUES
('P3', 'A1', 0.8),
('P3', 'A2', 0.4),
('P3', 'A3', 0.6),
('P3', 'A9', 0.1),
('P3', 'A10', 0.4),
('P3', 'A11', 0.6);
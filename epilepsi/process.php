<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nama_pasien = isset($_POST['nama_pasien']) ? trim($_POST['nama_pasien']) : '';
$umur = isset($_POST['umur']) ? intval($_POST['umur']) : 0;
$jenis_kelamin = isset($_POST['jenis_kelamin']) ? $_POST['jenis_kelamin'] : '';

// Ambil gejala yang dipilih
$gejala_dipilih = isset($_POST['gejala']) ? $_POST['gejala'] : [];
$cf_user = isset($_POST['cf']) ? $_POST['cf'] : [];

// Validasi input
if (empty($nama_pasien) || $umur <= 0 || empty($jenis_kelamin) || empty($gejala_dipilih)) {
    header('Location: index.php?error=invalid_input');
    exit;
}

$conn = getConnection();

// Step 1: Ambil semua penyakit (hipotesis)
$query_penyakit = "SELECT * FROM penyakit";
$result_penyakit = $conn->query($query_penyakit);

$hasil_diagnosa = [];

// Step 2 & 3: Untuk setiap penyakit, lakukan backward chaining
while ($penyakit = $result_penyakit->fetch_assoc()) {
    $id_penyakit = $penyakit['id_penyakit'];

    // Ambil gejala-gejala yang terkait dengan penyakit ini dari basis pengetahuan
    $query_rules = "SELECT bk.id_gejala, bk.cf_pakar, g.nama_gejala 
                    FROM basis_pengetahuan bk
                    JOIN gejala g ON bk.id_gejala = g.id_gejala
                    WHERE bk.id_penyakit = ?";

    $stmt = $conn->prepare($query_rules);
    $stmt->bind_param("s", $id_penyakit);
    $stmt->execute();
    $result_rules = $stmt->get_result();

    $gejala_penyakit = [];
    while ($rule = $result_rules->fetch_assoc()) {
        $gejala_penyakit[$rule['id_gejala']] = [
            'cf_pakar' => floatval($rule['cf_pakar']),
            'nama_gejala' => $rule['nama_gejala']
        ];
    }

    // Step 4: Hitung Certainty Factor
    $cf_results = [];
    $gejala_matching = [];

    foreach ($gejala_dipilih as $id_gejala) {
        if (isset($gejala_penyakit[$id_gejala])) {
            $cf_pakar = $gejala_penyakit[$id_gejala]['cf_pakar'];
            $cf_user_value = isset($cf_user[$id_gejala]) ? floatval($cf_user[$id_gejala]) : 1.0;

            // CF(H,E) = CF(H) * CF(E)
            $cf_he = $cf_pakar * $cf_user_value;

            $cf_results[] = $cf_he;
            $gejala_matching[] = [
                'id_gejala' => $id_gejala,
                'nama_gejala' => $gejala_penyakit[$id_gejala]['nama_gejala'],
                'cf_pakar' => $cf_pakar,
                'cf_user' => $cf_user_value,
                'cf_he' => $cf_he
            ];
        }
    }

    // Kombinasikan semua CF bertahap sesuai rumus CF kombinasi
    $cf_total = 0;
    if (!empty($cf_results)) {
        $cf_total = $cf_results[0];

        for ($i = 1; $i < count($cf_results); $i++) {
            $cf_total = $cf_total + $cf_results[$i] * (1 - $cf_total);
        }
    }

    // Bulatkan 3 angka di belakang koma agar hasil akhir benar
    $cf_total = round($cf_total, 3);

    if ($cf_total > 0) {
        $hasil_diagnosa[] = [
            'penyakit' => $penyakit,
            'cf_total' => $cf_total,
            'gejala_matching' => $gejala_matching,
            'jumlah_gejala' => count($gejala_matching)
        ];
    }
}

// Step 5: Urutkan berdasarkan CF tertinggi
usort($hasil_diagnosa, function ($a, $b) {
    return $b['cf_total'] <=> $a['cf_total'];
});

// Ambil diagnosa dengan CF tertinggi
$diagnosa_utama = !empty($hasil_diagnosa) ? $hasil_diagnosa[0] : null;

// Simpan ke riwayat diagnosa
if ($diagnosa_utama) {
    $id_penyakit_hasil = $diagnosa_utama['penyakit']['id_penyakit'];
    $cf_hasil = $diagnosa_utama['cf_total'];
    $gejala_dipilih_str = implode(',', $gejala_dipilih);

    $query_insert = "INSERT INTO riwayat_diagnosa (nama_pasien, umur, jenis_kelamin, gejala_dipilih, hasil_diagnosa, nilai_cf) 
                     VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_insert = $conn->prepare($query_insert);
    $stmt_insert->bind_param("sisssd", $nama_pasien, $umur, $jenis_kelamin, $gejala_dipilih_str, $id_penyakit_hasil, $cf_hasil);
    $stmt_insert->execute();
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosa - Sistem Pakar Epilepsi</title>
    <link rel="stylesheet" href="style.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;600;700&family=DM+Sans:wght@400;500;700&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="container">
        <!-- Header -->
        <header>
            <h1>Hasil Diagnosa</h1>
            <p class="subtitle">Sistem Pakar Epilepsi - Certainty Factor</p>
        </header>

        <!-- Data Pasien -->
        <div class="card">
            <h2>👤 Data Pasien</h2>
            <div class="patient-info">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Pasien:</label>
                        <div style="padding: 0.75rem; background: white; border-radius: 0.5rem; font-weight: 600;">
                            <?= htmlspecialchars($nama_pasien) ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Umur:</label>
                        <div style="padding: 0.75rem; background: white; border-radius: 0.5rem; font-weight: 600;">
                            <?= $umur ?> Tahun
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin:</label>
                        <div style="padding: 0.75rem; background: white; border-radius: 0.5rem; font-weight: 600;">
                            <?= $jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php if ($diagnosa_utama): ?>
            <!-- Hasil Diagnosa Utama -->
            <div class="card result-card">
                <div class="result-header">
                    <div class="result-icon">🔬</div>
                    <div>
                        <h2 class="result-title">Hasil Diagnosa</h2>
                        <p style="color: var(--text-secondary); margin: 0;">Berdasarkan analisis Certainty Factor</p>
                    </div>
                </div>

                <div class="result-content">
                    <div class="diagnosis-info">
                        <div class="diagnosis-label">Diagnosa:</div>
                        <div class="diagnosis-value"><?= htmlspecialchars($diagnosa_utama['penyakit']['nama_penyakit']) ?>
                        </div>
                    </div>

                    <div class="diagnosis-info">
                        <div class="diagnosis-label">Tingkat Kepastian (Certainty Factor):</div>
                        <div class="diagnosis-value"><?= number_format($diagnosa_utama['cf_total'] * 100, 1) ?>%</div>
                        <div class="cf-meter">
                            <div class="cf-fill" style="width: <?= ($diagnosa_utama['cf_total'] * 100) ?>%">
                                <?= number_format($diagnosa_utama['cf_total'] * 100, 1) ?>%
                            </div>
                        </div>
                    </div>

                    <div class="diagnosis-info">
                        <div class="diagnosis-label">Deskripsi Penyakit:</div>
                        <p style="color: var(--text-secondary); line-height: 1.8; margin-top: 0.5rem;">
                            <?= htmlspecialchars($diagnosa_utama['penyakit']['deskripsi']) ?>
                        </p>
                    </div>

                    <div class="diagnosis-info">
                        <div class="diagnosis-label">Gejala yang Cocok:</div>
                        <div style="margin-top: 0.75rem;">
                            <?php foreach ($diagnosa_utama['gejala_matching'] as $idx => $gejala_match): ?>
                                <div
                                    style="padding: 0.75rem; background: #f0f9ff; border-left: 4px solid var(--primary); border-radius: 0.5rem; margin-bottom: 0.5rem;">
                                    <div style="font-weight: 600; color: var(--text-primary);">
                                        <?= ($idx + 1) ?>. <?= htmlspecialchars($gejala_match['nama_gejala']) ?>
                                    </div>
                                    <div style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                        CF Pakar: <?= number_format($gejala_match['cf_pakar'] * 100, 0) ?>% |
                                        CF User: <?= number_format($gejala_match['cf_user'] * 100, 0) ?>% |
                                        CF(H,E): <?= number_format($gejala_match['cf_he'] * 100, 3) ?>%
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="treatment-section">
                        <h4>Penanganan yang Disarankan:</h4>
                        <p><?= nl2br(htmlspecialchars($diagnosa_utama['penyakit']['penanganan'])) ?></p>
                    </div>

                    <div class="treatment-section">
                        <h4>Pencegahan:</h4>
                        <p><?= nl2br(htmlspecialchars($diagnosa_utama['penyakit']['pencegahan'])) ?></p>
                    </div>

                    <?php if ($diagnosa_utama['penyakit']['id_penyakit'] == 'P007'): ?>
                        <div class="alert alert-error">
                            <span style="font-size: 1.5rem;"></span>
                            <div>
                                <strong>DARURAT MEDIS!</strong><br>
                                Status Epileptikus adalah kondisi darurat. Segera hubungi 119 atau bawa ke IGD terdekat!
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="alert alert-warning">
                        <span style="font-size: 1.5rem;"></span>
                        <div>
                            <strong>Disclaimer:</strong> Hasil diagnosa ini hanya untuk referensi awal.
                            Mohon konsultasikan dengan dokter spesialis neurologi untuk diagnosis dan penanganan yang tepat.
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- Tidak Ada Diagnosa -->
            <div class="card">
                <div class="alert alert-warning">
                    <span style="font-size: 1.5rem;">⚠️</span>
                    <div>
                        <strong>Tidak dapat menentukan diagnosa</strong><br>
                        Gejala yang dipilih tidak cukup untuk menentukan jenis epilepsi.
                        Mohon periksa kembali gejala atau konsultasikan dengan dokter.
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Button Kembali -->
        <div class="button-group" style="justify-content: center;">
            <a href="index.php" class="btn btn-primary" style="text-decoration: none;">
                <span></span> Kembali ke Beranda
            </a>
            <button onclick="window.print()" class="btn btn-secondary">
                <span></span> Cetak Hasil
            </button>
        </div>

        <!-- Footer -->
        <footer>
            <p class="footer-note">⚠️ Disclaimer: Sistem ini hanya untuk referensi. Konsultasikan dengan dokter untuk
                diagnosis yang akurat.</p>
        </footer>
    </div>

    <style>
        @media print {

            .button-group,
            footer {
                display: none;
            }

            body {
                background: white;
            }

            .card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
</body>

</html>
<?php closeConnection($conn); ?>
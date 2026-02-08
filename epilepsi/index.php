<?php
// index.php - Halaman Utama Sistem Pakar Diagnosa Epilepsi
require_once 'config.php';

// Ambil semua gejala dari database
$conn = getConnection();
$query_gejala = "SELECT * FROM gejala ORDER BY id_gejala";
$result_gejala = $conn->query($query_gejala);

// Ambil semua penyakit untuk info
$query_penyakit = "SELECT * FROM penyakit ORDER BY id_penyakit";
$result_penyakit = $conn->query($query_penyakit);
$penyakit_list = [];
while ($row = $result_penyakit->fetch_assoc()) {
    $penyakit_list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Diagnosa Epilepsi</title>
    <link rel="stylesheet" href="style.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;600;700&family=DM+Sans:wght@400;500;700&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="container">
        <!-- Header -->
        <header>
            <h1>Sistem Pakar Diagnosa Epilepsi</h1>
        </header>

        <!-- Info Section -->
        <div class="card info-card">
            <h2>Tentang Sistem</h2>
            <div class="section-intro">
                <p><strong>Cara Kerja:</strong> Sistem akan memeriksa setiap kemungkinan penyakit epilepsi, kemudian
                    mencari gejala-gejala yang mendukung diagnosis tersebut dari input yang Anda berikan. Nilai
                    kepastian (Certainty Factor) akan dihitung untuk setiap kemungkinan penyakit.</p>
            </div>
        </div>

        <!-- Form Diagnosa -->
        <div class="card">
            <h2>Form Diagnosa Pasien</h2>
            <form id="diagnosisForm" method="POST" action="process.php">
                <!-- Data Pasien -->
                <div class="patient-info">
                    <h3>Data Pasien</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nama_pasien">Nama Pasien:</label>
                            <input type="text" id="nama_pasien" name="nama_pasien" required
                                placeholder="Masukkan nama lengkap">
                        </div>
                        <div class="form-group">
                            <label for="umur">Umur:</label>
                            <input type="number" id="umur" name="umur" min="1" max="150" required placeholder="Tahun">
                        </div>
                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin:</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih...</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Gejala -->
                <div class="symptoms-section">
                    <h3>Pilih Gejala yang Dialami</h3>
                    <p class="helper-text">Pilih semua gejala yang sesuai dengan kondisi pasien:</p>

                    <div class="diagnosis-form">
                        <?php
                        $no = 1;
                        while ($gejala = $result_gejala->fetch_assoc()):
                            ?>
                            <div class="symptom-group">
                                <div class="symptom-item">
                                    <input type="checkbox" id="gejala_<?= $gejala['id_gejala'] ?>" name="gejala[]"
                                        value="<?= $gejala['id_gejala'] ?>"
                                        data-nama="<?= htmlspecialchars($gejala['nama_gejala']) ?>">
                                    <label for="gejala_<?= $gejala['id_gejala'] ?>">
                                        <span class="symptom-number"><?= $no++ ?>.</span>
                                        <?= htmlspecialchars($gejala['nama_gejala']) ?>
                                    </label>
                                    <div class="cf-input-wrapper">
                                        <label for="cf_<?= $gejala['id_gejala'] ?>" class="cf-label">Tingkat
                                            Keyakinan:</label>
                                        <select id="cf_<?= $gejala['id_gejala'] ?>" name="cf[<?= $gejala['id_gejala'] ?>]"
                                            class="cf-select" disabled>
                                            <option value="0">Pilih Keyakinan</option>
                                            <option value="0.2">Sangat Tidak Yakin (0.2)</option>
                                            <option value="0.4">Tidak Yakin (0.4)</option>
                                            <option value="0.6">Cukup Yakin (0.6)</option>
                                            <option value="0.8">Yakin (0.8)</option>
                                            <option value="1.0" selected>Sangat Yakin (1.0)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <!-- Button Group -->
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        <span></span> Diagnosa Sekarang
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <span></span> Reset Form
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Penyakit -->
        <div class="card">
            <h2>Jenis Epilepsi yang Dapat Didiagnosa</h2>
            <div class="disease-list">
                <?php foreach ($penyakit_list as $penyakit): ?>
                    <div class="disease-item">
                        <div class="disease-header">
                            <h3><?= htmlspecialchars($penyakit['nama_penyakit']) ?></h3>
                            <span class="disease-code"><?= $penyakit['id_penyakit'] ?></span>
                        </div>
                        <p class="disease-desc"><?= htmlspecialchars($penyakit['deskripsi']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Footer -->
        <footer>
            <p class="footer-note">⚠️ Disclaimer: Sistem ini hanya untuk referensi. Konsultasikan dengan dokter untuk
                diagnosis yang akurat.</p>
        </footer>
    </div>

    <script src="script.js"></script>
</body>

</html>
<?php closeConnection($conn); ?>
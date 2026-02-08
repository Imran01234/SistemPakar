<?php
// detail.php - Halaman Detail Diagnosa
require_once 'config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: history.php');
    exit;
}

$id_diagnosa = intval($_GET['id']);
$conn = getConnection();

// Ambil detail diagnosa
$query_detail = "SELECT rd.*, p.nama_penyakit, p.deskripsi, p.penanganan, p.pencegahan
                 FROM riwayat_diagnosa rd
                 JOIN penyakit p ON rd.hasil_diagnosa = p.id_penyakit
                 WHERE rd.id_diagnosa = ?";
$stmt = $conn->prepare($query_detail);
$stmt->bind_param("i", $id_diagnosa);
$stmt->execute();
$result_detail = $stmt->get_result();

if ($result_detail->num_rows == 0) {
    header('Location: history.php');
    exit;
}

$diagnosa = $result_detail->fetch_assoc();

// Ambil gejala yang dipilih
$gejala_ids = explode(',', $diagnosa['gejala_dipilih']);
$query_gejala = "SELECT * FROM gejala WHERE id_gejala IN ('" . implode("','", $gejala_ids) . "')";
$result_gejala = $conn->query($query_gejala);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Diagnosa - Sistem Pakar Epilepsi</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header>
            <h1>Detail Diagnosa</h1>
            <p class="subtitle">Sistem Pakar Epilepsi</p>
        </header>

        <!-- Data Pasien -->
        <div class="card">
            <h2>👤 Data Pasien</h2>
            <div class="patient-info">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Pasien:</label>
                        <div style="padding: 0.75rem; background: white; border-radius: 0.5rem; font-weight: 600;">
                            <?php echo htmlspecialchars($diagnosa['nama_pasien']); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Umur:</label>
                        <div style="padding: 0.75rem; background: white; border-radius: 0.5rem; font-weight: 600;">
                            <?php echo $diagnosa['umur']; ?> Tahun
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin:</label>
                        <div style="padding: 0.75rem; background: white; border-radius: 0.5rem; font-weight: 600;">
                            <?php echo $diagnosa['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Diagnosa:</label>
                        <div style="padding: 0.75rem; background: white; border-radius: 0.5rem; font-weight: 600;">
                            <?php echo date('d F Y H:i', strtotime($diagnosa['tanggal_diagnosa'])); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gejala yang Dipilih -->
        <div class="card">
            <h2>Gejala yang Dipilih</h2>
            <div class="diagnosis-form">
                <?php
                $no = 1;
                while ($gejala = $result_gejala->fetch_assoc()):
                ?>
                <div class="symptom-group">
                    <div class="symptom-item">
                        <span class="symptom-number"><?php echo $no++; ?>.</span>
                        <label style="flex: 1;">
                            <?php echo htmlspecialchars($gejala['nama_gejala']); ?>
                        </label>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Hasil Diagnosa -->
        <div class="card result-card">
            <div class="result-header">
                <div class="result-icon">🔬</div>
                <div>
                    <h2 class="result-title">Hasil Diagnosa</h2>
                    <p style="color: var(--text-secondary); margin: 0;">Berdasarkan analisis Backward Chaining</p>
                </div>
            </div>

            <div class="result-content">
                <div class="diagnosis-info">
                    <div class="diagnosis-label">Diagnosa:</div>
                    <div class="diagnosis-value"><?php echo htmlspecialchars($diagnosa['nama_penyakit']); ?></div>
                </div>

                <div class="diagnosis-info">
                    <div class="diagnosis-label">Tingkat Kepastian (Certainty Factor):</div>
                    <div class="diagnosis-value"><?php echo number_format($diagnosa['nilai_cf'] * 100, 2); ?>%</div>
                    <div class="cf-meter">
                        <div class="cf-fill" style="width: <?php echo ($diagnosa['nilai_cf'] * 100); ?>%">
                            <?php echo number_format($diagnosa['nilai_cf'] * 100, 2); ?>%
                        </div>
                    </div>
                </div>

                <div class="diagnosis-info">
                    <div class="diagnosis-label">Deskripsi Penyakit:</div>
                    <p style="color: var(--text-secondary); line-height: 1.8; margin-top: 0.5rem;">
                        <?php echo htmlspecialchars($diagnosa['deskripsi']); ?>
                    </p>
                </div>

                <div class="treatment-section">
                    <h4>Penanganan yang Disarankan:</h4>
                    <p><?php echo nl2br(htmlspecialchars($diagnosa['penanganan'])); ?></p>
                </div>

                <div class="treatment-section">
                    <h4>Pencegahan:</h4>
                    <p><?php echo nl2br(htmlspecialchars($diagnosa['pencegahan'])); ?></p>
                </div>

                <div class="alert alert-warning">
                    <span style="font-size: 1.5rem;">⚠️</span>
                    <div>
                        <strong>Disclaimer:</strong> Hasil diagnosa ini hanya untuk referensi awal.
                        Mohon konsultasikan dengan dokter spesialis neurologi untuk diagnosis dan penanganan yang tepat.
                    </div>
                </div>
            </div>
        </div>

        <!-- Button Group -->
        <div class="button-group" style="justify-content: center;">
            <a href="history.php" class="btn btn-secondary" style="text-decoration: none;">
                <span></span> Kembali ke Riwayat
            </a>
            <button onclick="window.print()" class="btn btn-primary">
                <span></span> Cetak Detail
            </button>
        </div>

        <!-- Footer -->
        <footer>
            <p class="footer-note">⚠️ Disclaimer: Sistem ini hanya untuk referensi. Konsultasikan dengan dokter untuk diagnosis yang akurat.</p>
        </footer>
    </div>

    <style>
        @media print {
            .button-group, footer { display: none; }
            body { background: white; }
            .card { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
</body>
</html>
<?php closeConnection($conn); ?>
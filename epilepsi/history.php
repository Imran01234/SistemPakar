<?php
// history.php - Halaman Riwayat Diagnosa
require_once 'config.php';

$conn = getConnection();

// Ambil semua riwayat diagnosa
$query_history = "SELECT rd.*, p.nama_penyakit, p.deskripsi, p.penanganan, p.pencegahan
                  FROM riwayat_diagnosa rd
                  JOIN penyakit p ON rd.hasil_diagnosa = p.id_penyakit
                  ORDER BY rd.tanggal_diagnosa DESC";
$result_history = $conn->query($query_history);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Diagnosa - Sistem Pakar Epilepsi</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        .history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background: white;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 4px 6px var(--shadow);
        }
        .history-table th,
        .history-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }
        .history-table th {
            background: var(--primary);
            color: white;
            font-weight: 600;
        }
        .history-table tr:hover {
            background: #f8fafc;
        }
        .cf-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .cf-high { background: var(--success); color: white; }
        .cf-medium { background: var(--warning); color: white; }
        .cf-low { background: var(--error); color: white; }
        .detail-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            cursor: pointer;
            font-size: 0.875rem;
            transition: background 0.2s;
        }
        .detail-btn:hover {
            background: var(--primary-dark);
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }
        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 0.75rem;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
        }
        .close {
            float: right;
            font-size: 2rem;
            cursor: pointer;
            color: var(--text-secondary);
        }
        .close:hover {
            color: var(--text-primary);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header>
            <h1>Riwayat Diagnosa</h1>
            <p class="subtitle">Sistem Pakar Epilepsi</p>
        </header>

        <!-- Riwayat Diagnosa -->
        <div class="card">
            <h2>📋 Daftar Riwayat Diagnosa</h2>
            <?php if ($result_history->num_rows > 0): ?>
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Pasien</th>
                        <th>Umur</th>
                        <th>Jenis Kelamin</th>
                        <th>Diagnosa</th>
                        <th>CF</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result_history->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_diagnosa'])); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_pasien']); ?></td>
                        <td><?php echo $row['umur']; ?> tahun</td>
                        <td><?php echo $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_penyakit']); ?></td>
                        <td>
                            <span class="cf-badge <?php 
                                $cf = $row['nilai_cf'];
                                if ($cf >= 0.7) echo 'cf-high';
                                elseif ($cf >= 0.4) echo 'cf-medium';
                                else echo 'cf-low';
                            ?>">
                                <?php echo number_format($cf * 100, 2); ?>%
                            </span>
                        </td>
                        <td>
                            <button class="detail-btn" onclick="showDetail(<?php echo $row['id_diagnosa']; ?>)">Detail</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="alert alert-warning">
                <span style="font-size: 1.5rem;">📭</span>
                <div>
                    <strong>Belum ada riwayat diagnosa</strong><br>
                    Riwayat diagnosa akan muncul setelah ada pasien yang melakukan diagnosis.
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Button Kembali -->
        <div class="button-group" style="justify-content: center;">
            <a href="index.php" class="btn btn-primary" style="text-decoration: none;">
                <span></span> Kembali ke Beranda
            </a>
        </div>

        <!-- Footer -->
        <footer>
            <p class="footer-note">⚠️ Disclaimer: Sistem ini hanya untuk referensi. Konsultasikan dengan dokter untuk diagnosis yang akurat.</p>
        </footer>
    </div>

    <!-- Modal Detail -->
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Detail Diagnosa</h2>
            <div id="modalContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>

    <script>
        function showDetail(id) {
            // Fetch detail data via AJAX or redirect to detail page
            // For simplicity, we'll redirect to a detail page
            window.location.href = 'detail.php?id=' + id;
        }

        function closeModal() {
            document.getElementById('detailModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('detailModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
<?php closeConnection($conn); ?>
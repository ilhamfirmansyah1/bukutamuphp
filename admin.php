<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// 1. Hitung total data untuk statistik card
$hitung_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesan");
$data_total = mysqli_fetch_assoc($hitung_total);

$hitung_dijawab = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesan WHERE balasan IS NOT NULL AND balasan != ''");
$data_dijawab = mysqli_fetch_assoc($hitung_dijawab);

$hitung_belum = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesan WHERE balasan IS NULL OR balasan = ''");
$data_belum = mysqli_fetch_assoc($hitung_belum);


// 2. Proses Hapus Pesan
if (isset($_GET['hapus'])) {
    $id_hapus = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM pesan WHERE id = '$id_hapus'");
    header("Location: admin.php");
    exit;
}

// 3. Proses Simpan Balasan
if (isset($_POST['kirim_balasan'])) {
    $id_pesan = mysqli_real_escape_string($koneksi, $_POST['id_pesan']);
    $balasan = mysqli_real_escape_string($koneksi, $_POST['balasan']);

    $query_balas = "UPDATE pesan SET balasan = '$balasan' WHERE id = '$id_pesan'";
    mysqli_query($koneksi, $query_balas);
    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Kendali Admin - Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="admin-wrapper">
        
        <!-- SIDEBAR NAVIGASI KIRI -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <h2>Admin Console</h2>
                <span style="font-size: 11px; color: #64748b;">v2.0 - Kedinasan Template</span>
            </div>
            <ul class="sidebar-menu">
                <li><a href="admin.php" class="active">📊 Data Kunjungan</a></li>
                <li><a href="index.php" target="_blank">🌐 Lihat Halaman Depan</a></li>
            </ul>
            <div style="padding: 20px;">
                <a href="logout.php" style="color: #ef4444; text-decoration: none; font-size: 13px; font-weight: 600; display: block; text-align: center; padding: 10px; background: #1e293b; border-radius: 6px;">Keluar Sistem</a>
            </div>
        </aside>

        <!-- KONTEN UTAMA KANAN -->
        <main class="admin-main">
            
            <!-- HEADER UTAMA -->
            <header class="admin-header">
                <div>
                    <h1>Daftar Agenda Pengunjung</h1>
                    <p style="margin: 5px 0 0 0; color: #64748b; font-size: 14px;">Kelola respon verifikasi dan jadwal booking tamu.</p>
                </div>
                <div style="font-size: 14px; font-weight: 500; color: #334155;">
                    Halo, <span style="color: #0284c7;">Administrator</span>
                </div>
            </header>

            <!-- KARTU STATISTIK RINGKAS -->
            <section class="admin-stats-grid">
                <div class="stat-card" style="border-top: 4px solid #0284c7;">
                    <span class="stat-title">Total Pengunjung</span>
                    <span class="stat-value"><?php echo $data_total['total']; ?></span>
                </div>
                <div class="stat-card" style="border-top: 4px solid #10b981;">
                    <span class="stat-title">Sudah Diverifikasi</span>
                    <span class="stat-value"><?php echo $data_dijawab['total']; ?></span>
                </div>
                <div class="stat-card" style="border-top: 4px solid #f59e0b;">
                    <span class="stat-title">Belum Direspon</span>
                    <span class="stat-value"><?php echo $data_belum['total']; ?></span>
                </div>
            </section>

            <!-- CARD COMPONENT UNTUK TABEL DATA -->
            <section class="admin-table-card">
                <div class="table-responsive">
                    <table class="table-admin">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 20%;">Identitas Tamu</th>
                                <th style="width: 15%;">Tujuan</th>
                                <th style="width: 25%;">Maksud / Perihal Kunjungan</th>
                                <th style="width: 25%;">Tindakan & Respon Petugas</th>
                                <th style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ambil_data = mysqli_query($koneksi, "SELECT * FROM pesan ORDER BY waktu DESC");
                            if (mysqli_num_rows($ambil_data) > 0) {
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($ambil_data)) {
                                    $status_badge = (!empty($row['balasan'])) ? '<span class="badge-status status-done">Selesai</span>' : '<span class="badge-status status-pending">Menunggu</span>';
                                    
                                    echo "<tr>";
                                    echo "<td style='text-align:center; font-weight:bold; color:#64748b;'>" . $no++ . "</td>";
                                    
                                    // Kolom Identitas
                                    echo "<td>
                                            <strong>" . htmlspecialchars($row['nama_pemohon']) . "</strong><br>
                                            <span style='font-size:12px; color:#64748b;'>📞 " . htmlspecialchars($row['nomor_hp']) . "</span><br>
                                            <span style='font-size:12px; color:#64748b;'>✉️ " . htmlspecialchars($row['email']) . "</span>
                                          </td>";
                                    
                                    // Kolom Tujuan
                                    echo "<td><span style='background:#f1f5f9; padding:4px 8px; border-radius:4px; font-weight:500; font-size:12px; color:#334155;'>" . htmlspecialchars($row['konsultasi_dengan']) . "</span></td>";
                                    
                                    // Kolom Isi Pesan
                                    echo "<td>
                                            <p style='margin:0 0 8px 0; line-height:1.4;'>" . nl2br(htmlspecialchars($row['isi_pesan'])) . "</p>
                                            <small style='color:#94a3b8; font-size:11px;'>🕒 " . $row['waktu'] . "</small> " . $status_badge . "
                                          </td>";
                                    
                                    // Kolom Input Tanggapan Petugas
                                    echo "<td>
                                            <form action='' method='POST' style='margin:0;'>
                                                <input type='hidden' name='id_pesan' value='" . $row['id'] . "'>
                                                <textarea name='balasan' class='admin-reply-box' rows='2' placeholder='Tulis arahan, nomor antrean, atau status verifikasi...'>" . htmlspecialchars($row['balasan'] ?? '') . "</textarea>
                                                <button type='submit' name='kirim_balasan' class='btn-sheets-save' style='background-color:#0284c7; margin-top:5px; padding:6px 12px; border-radius:4px;'>Simpan Respon</button>
                                            </form>
                                          </td>";
                                    
                                    // Kolom Aksi Hapus/Edit
                                    echo "<td>
                                            <div style='display:flex; flex-direction:column; gap:5px;'>
                                                <a href='edit.php?id=" . $row['id'] . "' class='action-link action-edit' style='margin:0;'>✏️ Edit</a>
                                                <a href='admin.php?hapus=" . $row['id'] . "' class='action-link action-delete' style='margin:0;' onclick='return confirm(\"Hapus permanen data kunjungan ini?\")'>🗑️ Hapus</a>
                                            </div>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center; padding: 40px; color:#94a3b8; font-style:italic;'>Belum ada data kunjungan masuk.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

</body>
</html>
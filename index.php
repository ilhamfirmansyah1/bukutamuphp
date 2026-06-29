
<?php 
include 'koneksi.php'; 

$sukses_kirim = false;

if (isset($_POST['kirim'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pemohon']);
    $hp = mysqli_real_escape_string($koneksi, $_POST['nomor_hp']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $konsultasi = mysqli_real_escape_string($koneksi, $_POST['konsultasi_dengan']);
    $isi_pesan = mysqli_real_escape_string($koneksi, $_POST['isi_pesan']);

    if (!empty($nama) && !empty($hp) && !empty($email) && !empty($konsultasi) && !empty($isi_pesan)) {
        $query = "INSERT INTO pesan (nama_pemohon, nomor_hp, email, konsultasi_dengan, isi_pesan) 
                  VALUES ('$nama', '$hp', '$email', '$konsultasi', '$isi_pesan')";
        if (mysqli_query($koneksi, $query)) {
            $sukses_kirim = true; // Menandakan pengiriman data berhasil
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Booking Kunjungan - Buku Tamu Elektronik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header Portal Aplikasi -->
    <header class="gov-header">
        <div class="gov-brand">
            <div style="font-size: 24px;">🏢</div>
            <div class="gov-logo-text">
                <h1>Daftar Buku Tamu Bidang PHP</h1>
                <p>ATR / BPN Provinsi Sumatera Selatan</p>
            </div>
        </div>
    </header>

    <div style="padding: 0 20px; margin-top: 40px;">
        <div style="max-width: 550px; margin: 0 auto;">

            <?php if ($sukses_kirim) : ?>
                <!-- HALAMAN KONFIRMASI (JIKA SUKSES) -->
                <div class="gov-card" style="text-align: center; padding: 40px 30px;">
                    <div style="font-size: 50px; margin-bottom: 15px;">✅</div>
                    <h2 style="color: #0f172a; margin-bottom: 10px;">Jadwal Berhasil Dikirim!</h2>
                    <p style="color: #64748b; font-size: 14px; line-height: 1.6; margin-bottom: 25px;">
                        Terima kasih, data kunjungan Anda telah aman tersimpan di dalam sistem internal kami. 
                        Petugas kami akan segera melakukan verifikasi agenda Anda.
                    </p>
                    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin-bottom: 20px;">
                    <a href="index.php" class="btn-gov-submit" style="text-decoration: none; display: inline-block; width: auto; padding: 12px 30px;">
                        Buat Jadwal Baru
                    </a>
                </div>

            <?php else : ?>
                <!-- FORMULIR INPUT UTAMA (JIKA BELUM KIRIM) -->
                <div class="gov-card">
                    <h2>Form Jadwal Kunjungan</h2>
                    <p style="color: #64748b; font-size: 13px; margin-top: -5px; margin-bottom: 20px;">
                        🔒 Data yang Anda masukkan dilindungi dan hanya dapat dilihat oleh petugas internal.
                    </p>
                    
                    <form action="" method="POST">
                        <div class="gov-form-group">
                            <label>Nama Lengkap Pemohon</label>
                            <input type="text" name="nama_pemohon" class="gov-input" required placeholder="Contoh: Andi Wijaya">
                        </div>

                        <div class="gov-form-group">
                            <label>Nomor WhatsApp (Aktif)</label>
                            <input type="text" name="nomor_hp" class="gov-input" required placeholder="Contoh: 081234567xxx">
                        </div>

                        <div class="gov-form-group">
                            <label>Alamat Email</label>
                            <input type="email" name="email" class="gov-input" required placeholder="Contoh: andi@email.com">
                        </div>

                        <div class="gov-form-group">
                            <label>Unit / Divisi Tujuan</label>
                            <select name="konsultasi_dengan" class="gov-input" required>
                                <option value="">-- Pilih Tujuan Destinasi Kunjungan --</option>
                                <option value="Customer Service">Customer Service / Loket Informasi</option>
                                <option value="Tim Teknis / IT">Tim Teknis / Infrastruktur IT</option>
                                <option value="Konsultan Hukum">Bagian Hukum & Perundang-undangan</option>
                                <option value="Bagian Keuangan">Bagian Verifikasi Keuangan</option>
                            </select>
                        </div>

                        <div class="gov-form-group">
                            <label>Perihal Kunjungan / Maksud & Tujuan</label>
                            <textarea name="isi_pesan" class="gov-input" rows="4" required placeholder="Tuliskan secara ringkas agenda kunjungan Anda..."></textarea>
                        </div>

                        <button type="submit" name="kirim" class="btn-gov-submit">Kirim Jadwal Booking</button>
                    </form>
                </div>
            <?php endif; ?>

        </div>
    </div>

</body>

</html>
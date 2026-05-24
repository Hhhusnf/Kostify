<?php
session_start();
require 'Database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') { header("Location: index.php"); exit; }

$db = new Database();

if (isset($_POST['kirim_tagihan'])) {
    $id_penghuni = $_POST['id_penghuni'];
    $bulan = $_POST['bulan'];
    
    $qKamar = mysqli_query($db->koneksi, "SELECT harga FROM kamar JOIN penghuni ON kamar.id_kamar = penghuni.id_kamar WHERE penghuni.id_penghuni = '$id_penghuni'");
    $dKamar = mysqli_fetch_assoc($qKamar);
    $total_all_in = $dKamar['harga'];

    mysqli_query($db->koneksi, "INSERT INTO tagihan (id_penghuni, bulan, total_tagihan, status_bayar) VALUES ('$id_penghuni', '$bulan', '$total_all_in', 'belum_lunas')");
    header("Location: tagihan_admin.php"); exit;
}

if (isset($_GET['terima_uang'])) {
    $id = $_GET['terima_uang'];
    mysqli_query($db->koneksi, "UPDATE tagihan SET status_bayar = 'lunas' WHERE id_tagihan = '$id'");
    header("Location: tagihan_admin.php"); exit;
}

$penghuniActive = mysqli_query($db->koneksi, "SELECT * FROM penghuni");
$queryRiwayat = "SELECT tagihan.*, penghuni.nama_lengkap, kamar.nomor_kamar FROM tagihan 
                 JOIN penghuni ON tagihan.id_penghuni = penghuni.id_penghuni 
                 JOIN kamar ON penghuni.id_kamar = kamar.id_kamar ORDER BY tagihan.id_tagihan DESC";
$riwayat = mysqli_query($db->koneksi, $queryRiwayat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Tagihan</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body>
    <div class="container">
        
        <div class="card border-blue">
            <h1 style="color: #0F172A; margin: 0 0 5px 0; font-size: 22px;">Kelola Tagihan</h1>
            <p style="color: #64748B; margin: 0; font-size: 14px;">Buat tagihan bulanan dan konfirmasi pembayaran masuk.</p>
        </div>

        <div class="card border-blue">
            <h3>+ Buat Tagihan Baru</h3>
            <form method="POST" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Pilih Penghuni</label>
                        <select name="id_penghuni" required>
                            <option value="">-- Pilih --</option>
                            <?php while($row = mysqli_fetch_assoc($penghuniActive)): ?>
                                <option value="<?= $row['id_penghuni'] ?>"><?= $row['nama_lengkap'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Bulan Tagihan</label>
                        <input type="text" name="bulan" placeholder="Contoh: Mei 2026" required>
                    </div>
                </div>
                <button type="submit" name="kirim_tagihan" class="btn-primary" style="margin-top: 20px;">Kirim Tagihan</button>
            </form>
        </div>

        <h3 style="color: #F8FAFC; font-size: 16px; margin-bottom: 15px;">Riwayat Pembayaran</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>BULAN</th>
                        <th>KAMAR & NAMA</th>
                        <th>TOTAL (ALL IN)</th>
                        <th>STATUS</th>
                        <th>AKSI OWNER</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($riwayat)) : ?>
                    <tr>
                        <td><strong><?= $r['bulan'] ?></strong></td>
                        <td>
                            <span style="display:block; color: #0F172A; font-weight: 600;">Kamar <?= $r['nomor_kamar'] ?></span>
                            <span style="font-size: 12px; color: #64748B;"><?= $r['nama_lengkap'] ?></span>
                        </td>
                        <td><strong>Rp <?= number_format($r['total_tagihan'], 0, ',', '.') ?></strong></td>
                        <td>
                            <?php if($r['status_bayar'] == 'lunas'): ?>
                                <span class="badge hijau">LUNAS</span>
                            <?php else: ?>
                                <span class="badge merah">BELUM LUNAS</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($r['status_bayar'] == 'belum_lunas'): ?>
                                <a href="?terima_uang=<?= $r['id_tagihan'] ?>" class="btn-primary" style="background:#10B981; padding: 6px 12px; font-size:12px; text-decoration:none;">Terima Uang</a>
                            <?php else: ?>
                                <em style="color: #64748B; font-size: 13px;">Selesai</em>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 25px;">
            <a href="dashboard_admin.php" class="btn-outline">← Kembali ke Dashboard</a>
        </div>

    </div>
</body>
</html>
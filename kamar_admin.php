<?php
session_start();
require 'Database.php';
require 'Kamar.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') { header("Location: index.php"); exit; }

$db = new Database();
$kamarObj = new Kamar($db);

$is_edit = false;
$id_edit = '';
$val_nomor = '';
$val_harga = '';
$val_status = 'kosong';

if (isset($_GET['edit'])) {
    $is_edit = true;
    $id_edit = $_GET['edit'];
    $dataLama = $kamarObj->ambilKamarPerId($id_edit);
    if ($dataLama) {
        $val_nomor = $dataLama['nomor_kamar'];
        $val_harga = $dataLama['harga'];
        $val_status = $dataLama['status'];
    }
}

if (isset($_POST['simpan_kamar'])) {
    $kamarObj->tambahKamar($_POST['nomor_kamar'], $_POST['harga_sewa']);
    header("Location: kamar_admin.php"); exit;
}

if (isset($_POST['update_kamar'])) {
    $kamarObj->ubahKamar($_POST['id_kamar'], $_POST['nomor_kamar'], $_POST['harga_sewa'], $_POST['status_kamar']);
    header("Location: kamar_admin.php"); exit;
}

if (isset($_GET['hapus'])) {
    $kamarObj->hapusKamar($_GET['hapus']);
    header("Location: kamar_admin.php"); exit;
}

$daftarKamar = $kamarObj->tampilKamar();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kamar</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body>
    <div class="container">
        
        <div class="card border-green">
            <h1 style="color: #0F172A; margin: 0 0 5px 0; font-size: 22px;">Kelola Kamar</h1>
            <p style="color: #64748B; margin: 0; font-size: 14px;">Manajemen data ketersediaan dan harga sewa kamar.</p>
        </div>

        <div class="card border-blue">
            <h3><?= $is_edit ? "Form Edit Kamar: " . $val_nomor : "Tambah Kamar Baru" ?></h3>
            <form method="POST" action="kamar_admin.php">
                
                <?php if($is_edit): ?>
                    <input type="hidden" name="id_kamar" value="<?= $id_edit ?>">
                    <input type="hidden" name="status_kamar" value="<?= $val_status ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nomor Kamar</label>
                        <input type="text" name="nomor_kamar" placeholder="Contoh: B1" value="<?= $val_nomor ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Harga Sewa (Rp)</label>
                        <input type="number" name="harga_sewa" placeholder="Contoh: 500000" value="<?= $val_harga ?>" required>
                    </div>
                </div>

                <div style="margin-top: 20px; display: flex; gap: 10px;">
                    <?php if($is_edit): ?>
                        <button type="submit" name="update_kamar" class="btn-primary" style="background-color: #F59E0B;">Simpan Perubahan</button>
                        <a href="kamar_admin.php" class="btn-outline" style="color: #475569; border-color: #CBD5E1; background: #F8FAFC; padding: 10px 20px;">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="simpan_kamar" class="btn-primary">+ Simpan Kamar</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <h3 style="color: #F8FAFC; font-size: 16px; margin-bottom: 15px;">Daftar Kamar Saat Ini</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>NO. KAMAR</th>
                        <th>HARGA SEWA</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftarKamar as $k) : ?>
                    <tr>
                        <td><strong><?= $k['nomor_kamar'] ?></strong></td>
                        <td>Rp <?= number_format($k['harga'], 0, ',', '.') ?></td>
                        <td><span class="badge <?= $k['status'] == 'terisi' ? 'merah' : 'hijau' ?>"><?= strtoupper($k['status']) ?></span></td>
                        <td>
                            <a href="?edit=<?= $k['id_kamar'] ?>" class="btn-aksi-edit" style="text-decoration: none; display: inline-block;">Edit</a>
                            <a href="?hapus=<?= $k['id_kamar'] ?>" onclick="return confirm('Apakah kamu yakin ingin menghapus kamar <?= $k['nomor_kamar'] ?>?');" class="btn-aksi-hapus" style="text-decoration: none; display: inline-block;">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 25px;">
            <a href="dashboard_admin.php" class="btn-outline">← Kembali ke Dashboard</a>
        </div>

    </div>
</body>
</html>
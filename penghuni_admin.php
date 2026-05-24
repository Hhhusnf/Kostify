<?php
session_start();
require 'Database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') { header("Location: index.php"); exit; }

$db = new Database();

$is_edit = false;
$id_edit = '';
$val_nama = '';
$val_id_kamar = '';
$val_username = '';
$val_password = '';
$val_tanggal = date('Y-m-d');
$id_user_edit = '';
$id_kamar_lama = '';

if (isset($_GET['edit'])) {
    $is_edit = true;
    $id_edit = $_GET['edit'];
    $queryEdit = mysqli_query($db->koneksi, "SELECT p.*, u.username, u.password FROM penghuni p JOIN users u ON p.id_user = u.id_user WHERE p.id_penghuni = '$id_edit'");
    if ($dataEdit = mysqli_fetch_assoc($queryEdit)) {
        $val_nama = $dataEdit['nama_lengkap'];
        $val_id_kamar = $dataEdit['id_kamar'];
        $val_username = $dataEdit['username'];
        $val_password = $dataEdit['password'];
        $val_tanggal = $dataEdit['tanggal_masuk'];
        $id_user_edit = $dataEdit['id_user'];
        $id_kamar_lama = $dataEdit['id_kamar'];
    }
}

if (isset($_POST['simpan_penghuni'])) {
    $nama = $_POST['nama_lengkap'];
    $id_kamar = $_POST['id_kamar'];
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $tgl = $_POST['tanggal_masuk'];

    mysqli_query($db->koneksi, "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', 'resident')");
    $id_user_baru = mysqli_insert_id($db->koneksi);
    
    mysqli_query($db->koneksi, "INSERT INTO penghuni (id_user, id_kamar, nama_lengkap, tanggal_masuk) VALUES ('$id_user_baru', '$id_kamar', '$nama', '$tgl')");

    mysqli_query($db->koneksi, "UPDATE kamar SET status = 'terisi' WHERE id_kamar = '$id_kamar'");
    header("Location: penghuni_admin.php"); exit;
}

if (isset($_POST['update_penghuni'])) {
    $id_penghuni = $_POST['id_penghuni'];
    $id_user = $_POST['id_user'];
    $id_kamar_baru = $_POST['id_kamar'];
    $id_kamar_lama_post = $_POST['id_kamar_lama'];
    
    $nama = $_POST['nama_lengkap'];
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $tgl = $_POST['tanggal_masuk'];

    mysqli_query($db->koneksi, "UPDATE users SET username = '$user', password = '$pass' WHERE id_user = '$id_user'");
  
    mysqli_query($db->koneksi, "UPDATE penghuni SET nama_lengkap = '$nama', id_kamar = '$id_kamar_baru', tanggal_masuk = '$tgl' WHERE id_penghuni = '$id_penghuni'");

    if ($id_kamar_baru != $id_kamar_lama_post) {
        mysqli_query($db->koneksi, "UPDATE kamar SET status = 'kosong' WHERE id_kamar = '$id_kamar_lama_post'"); // Kosongkan kamar lama
        mysqli_query($db->koneksi, "UPDATE kamar SET status = 'terisi' WHERE id_kamar = '$id_kamar_baru'"); // Isi kamar baru
    }

    header("Location: penghuni_admin.php"); exit;
}

if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
   
    $qHapus = mysqli_query($db->koneksi, "SELECT id_kamar, id_user FROM penghuni WHERE id_penghuni = '$id_hapus'");
    if ($dData = mysqli_fetch_assoc($qHapus)) {
        $kamar_kosong = $dData['id_kamar'];
        $user_hapus = $dData['id_user'];

        mysqli_query($db->koneksi, "UPDATE kamar SET status = 'kosong' WHERE id_kamar = '$kamar_kosong'");
        mysqli_query($db->koneksi, "DELETE FROM users WHERE id_user = '$user_hapus'");
    }
    header("Location: penghuni_admin.php"); exit;
}

$kamarQuery = "SELECT * FROM kamar WHERE status = 'kosong'";
if ($is_edit) {
    $kamarQuery = "SELECT * FROM kamar WHERE status = 'kosong' OR id_kamar = '$id_kamar_lama'";
}
$kamarTersedia = mysqli_query($db->koneksi, $kamarQuery);

$queryPenghuni = "SELECT penghuni.*, kamar.nomor_kamar, users.username FROM penghuni 
                  JOIN kamar ON penghuni.id_kamar = kamar.id_kamar 
                  JOIN users ON penghuni.id_user = users.id_user ORDER BY penghuni.id_penghuni DESC";
$daftarPenghuni = mysqli_query($db->koneksi, $queryPenghuni);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Penghuni</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body>
    <div class="container">
        
        <div class="card border-blue">
            <h1 style="color: #0F172A; margin: 0 0 5px 0; font-size: 22px;">Kelola Penghuni</h1>
            <p style="color: #64748B; margin: 0; font-size: 14px;">Registrasi anak kos baru dan pemberian hak akses login.</p>
        </div>

        <div class="card border-blue">
            <h3><?= $is_edit ? "Form Edit Data: " . $val_nama : "+ Registrasi Penghuni Baru" ?></h3>
            <form method="POST" action="penghuni_admin.php">
                
                <?php if($is_edit): ?>
                    <input type="hidden" name="id_penghuni" value="<?= $id_edit ?>">
                    <input type="hidden" name="id_user" value="<?= $id_user_edit ?>">
                    <input type="hidden" name="id_kamar_lama" value="<?= $id_kamar_lama ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" placeholder="Contoh: Budi Santoso" value="<?= $val_nama ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Pilih Kamar (Yang Kosong)</label>
                        <select name="id_kamar" required>
                            <option value="">-- Pilih Kamar --</option>
                            <?php while($row = mysqli_fetch_assoc($kamarTersedia)): ?>
                                <option value="<?= $row['id_kamar'] ?>" <?= $val_id_kamar == $row['id_kamar'] ? 'selected' : '' ?>>
                                    <?= $row['nomor_kamar'] ?> (Rp <?= number_format($row['harga'],0,',','.') ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Username (Untuk Login)</label>
                        <input type="text" name="username" placeholder="Contoh: budi123" value="<?= $val_username ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password (Untuk Login)</label>
                        <input type="text" name="password" placeholder="Contoh: rahasia123" value="<?= $val_password ?>" required>
                    </div>
                </div>
                <div class="form-group" style="margin-top: 15px;">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" value="<?= $val_tanggal ?>" required>
                </div>
                
                <div style="margin-top: 20px; display: flex; gap: 10px;">
                    <?php if($is_edit): ?>
                        <button type="submit" name="update_penghuni" class="btn-primary" style="background-color: #F59E0B;">Simpan Perubahan</button>
                        <a href="penghuni_admin.php" class="btn-outline" style="color: #475569; border-color: #CBD5E1; background: #F8FAFC; padding: 10px 20px;">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="simpan_penghuni" class="btn-primary">Simpan & Beri Akses</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <h3 style="color: #F8FAFC; font-size: 16px; margin-bottom: 15px;">Daftar Penghuni Saat Ini</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>NO. KAMAR</th>
                        <th>NAMA LENGKAP</th>
                        <th>USERNAME</th>
                        <th>TANGGAL MASUK</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = mysqli_fetch_assoc($daftarPenghuni)) : ?>
                    <tr>
                        <td><strong><?= $p['nomor_kamar'] ?></strong></td>
                        <td><?= $p['nama_lengkap'] ?></td>
                        <td><span class="badge" style="background:#EEF2FF; color:#4F46E5; text-transform:none;"><?= $p['username'] ?></span></td>
                        <td><?= date('d M Y', strtotime($p['tanggal_masuk'])) ?></td>
                        <td>
                            <a href="?edit=<?= $p['id_penghuni'] ?>" class="btn-aksi-edit" style="text-decoration: none; display: inline-block;">Edit</a>
                            <a href="?hapus=<?= $p['id_penghuni'] ?>" onclick="return confirm('Yakin ingin menghapus dan mengeluarkan penghuni <?= $p['nama_lengkap'] ?>?');" class="btn-aksi-hapus" style="text-decoration: none; display: inline-block;">Hapus</a>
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
<?php
session_start();
require 'Database.php';
require 'Tagihan.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'resident') { header("Location: index.php"); exit; }

$db = new Database();
$tagihanObj = new Tagihan($db);
$dataResident = $tagihanObj->getDetailTagihanUser($_SESSION['id_user']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Resident</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        
        <div class="card border-yellow card-title">
            <img src="https://ui-avatars.com/api/?name=<?= $dataResident ? $dataResident['nama_lengkap'] : 'Resident' ?>&background=F59E0B&color=fff" class="profile-img">
            <div>
                <h1>Hello, Resident!</h1>
                <p>Selamat beristirahat, <strong><?= $dataResident ? $dataResident['nama_lengkap'] : $_SESSION['username'] ?? 'User' ?></strong></p>
            </div>
        </div>

        <?php if ($dataResident): ?>
            <div class="card border-blue">
                <h4 class="label" style="text-align: left;">TAGIHAN BULAN: <?= strtoupper($dataResident['bulan']) ?></h4>
                <h2 style="font-size: 32px; color: #0F172A; margin: 5px 0;">Rp <?= number_format($dataResident['total_tagihan'], 0, ',', '.') ?></h2>
                
                <div style="margin-top: 15px; display: flex; align-items: center; gap: 15px; background: <?= $dataResident['status_bayar'] == 'belum_lunas' ? '#FEF2F2' : '#F0FDF4' ?>; padding: 15px; border-radius: 8px;">
                    <span class="badge <?= $dataResident['status_bayar'] == 'belum_lunas' ? 'merah' : 'hijau' ?>">
                        <?= strtoupper(str_replace('_', ' ', $dataResident['status_bayar'])) ?>
                    </span>
                    <span style="color: <?= $dataResident['status_bayar'] == 'belum_lunas' ? '#EF4444' : '#10B981' ?>; font-size: 14px; font-weight: 500;">
                        <?= $dataResident['status_bayar'] == 'belum_lunas' ? 'Silakan transfer ke rekening Owner bulan ini.' : 'Terima kasih, tagihan sudah lunas.' ?>
                    </span>
                </div>
            </div>

            <div class="card">
                <h3>Kamar <?= $dataResident['nomor_kamar'] ?></h3>
                <p style="color: #334155; margin: 5px 0; font-size: 14px;"><strong>Atas Nama:</strong> <?= $dataResident['nama_lengkap'] ?></p>
                <p style="color: #334155; margin: 5px 0; font-size: 14px;"><strong>Harga Sewa Pokok:</strong> Rp <?= number_format($dataResident['harga'], 0, ',', '.') ?> / bulan</p>
            </div>

        <?php else: ?>
            <div class="card border-red" style="background-color: #FEF2F2;">
                <h3 style="color: #DC2626; margin-bottom: 15px;">Status: Menunggu Kunci Kamar</h3>
                <p style="color: #475569; margin: 0; font-size: 15px;">Akun kamu sudah aktif, tapi Owner belum memasukkan kamu ke kamar manapun.</p>
            </div>
        <?php endif; ?>

        <div style="margin-top: 25px;">
            <a href="logout.php" class="btn-outline">Keluar (Logout)</a>
        </div>

    </div>
</body>
</html>
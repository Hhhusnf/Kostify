<?php
session_start();
require 'Database.php';
require 'Tagihan.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') { header("Location: index.php"); exit; }

$db = new Database();
$tagihanObj = new Tagihan($db);
$totalPemasukan = $tagihanObj->hitungTotalPemasukan();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Owner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        
        <div class="card border-blue card-title">
            <img src="fotoprofil.jpg" class="profile-img">
            <div>
                <h1>Welcome back, Owner!</h1>
                <p>Monitoring Management Kostify • <strong>owner</strong></p>
            </div>
        </div>

        <div class="card">
            <h4 class="label">TOTAL PEMASUKAN KAS </h4>
            <h2 class="big-number">Rp <?= number_format($totalPemasukan, 0, ',', '.') ?></h2>
        </div>

        <h3 style="color: #F8FAFC; margin-bottom: 15px; font-size: 16px;">Shortcut Management Menu</h3>
        <div class="menu-grid">
            <a href="kamar_admin.php" class="menu-btn">Manage Kamar</a>
            <a href="penghuni_admin.php" class="menu-btn">Manage Penghuni</a>
            <a href="tagihan_admin.php" class="menu-btn">Manage Tagihan</a>
        </div>

        <a href="logout.php" class="btn-outline">Logout</a>
        
    </div>
</body>
</html>
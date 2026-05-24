<?php
session_start();
require 'Database.php';
require 'User.php';

$db = new Database();
$error = "";

if (isset($_POST['btn_login'])) {
    $userObj = new User($db);
    $role = $userObj->login($_POST['username'], $_POST['password']);

    if ($role == 'owner') {
        header("Location: dashboard_admin.php");
        exit;
    } else if ($role == 'resident') {
        header("Location: dashboard_user.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Masuk | Kostify</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">
            
            <img src="loginpage.jpg" alt="Comfy Room Pixel Art" class="login-illustration">

            <h2>Kostify</h2>
            <p class="subtitle">Platform Manajemen Kos Digital. <br>Simplify Your Kost Management!!!</p>

            <?php if ($error) : ?>
                <p style="color: red; font-size: 13px; margin-top: -10px; margin-bottom: 20px;">
                    <b><?= $error; ?></b>
                </p>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Ketik username kamu..." required autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Isi password..." required>
                </div>

                <button type="submit" name="btn_login" style="background-color: #3B82F6; color: #FFFFFF; border: none; padding: 14px; width: 100%; border-radius: 8px; font-weight: 600; cursor: pointer; margin-top: 10px; font-size: 15px; font-family: 'Plus Jakarta Sans', sans-serif;">Masuk Sekarang</button>
            </form>
        </div>
    </div>

</body>
</html>
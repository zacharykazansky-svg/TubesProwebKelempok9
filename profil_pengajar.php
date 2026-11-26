<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <?php session_start(); ?>
     <h1>Identitas Pengajar</h1>
     <li>Username :<?= $_SESSION['username']; ?></li>
     <li>Email :<?= $_SESSION['email']; ?></li>
     <li>Password :<?= $_SESSION['password']; ?></li>
     <li>Nomor Pengajar :<?= $_SESSION['nomorPengajar']; ?></li>
     <li>Pendidikan :<?= $_SESSION['pendidikan']; ?></li>
     <a href="halaman_pengajar.php">Keluar</a>
</body>
</html>
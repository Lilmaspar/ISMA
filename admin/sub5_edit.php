<?php
include "config.php";
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM sub5 WHERE id='$id'");
$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Mitra - PT. ISMA</title>
  <link rel="icon" type="image/png" href="../assets/img/pelindo2.png">
  <style>
    body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:0;}
    header{background:#2c3e50;color:white;padding:15px 30px;text-align:center;}
    .container{max-width:700px;margin:40px auto;background:white;padding:30px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);}
    h2{text-align:center;margin-bottom:25px;}
    label{font-weight:bold;display:block;margin-bottom:8px;margin-top:15px;}
    input[type="text"], input[type="file"], select{width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;font-size:15px;}
    img{margin:10px 0;max-height:80px;}
    button{margin-top:20px;background:#27ae60;color:white;border:none;padding:12px 20px;font-size:16px;border-radius:8px;cursor:pointer;width:100%;}
    button:hover{background:#219150;}
    .back-link{display:inline-block;margin-top:20px;text-decoration:none;color:#2980b9;}
    .back-link:hover{text-decoration:underline;}
  </style>
</head>
<body>
  <header><h1>Mitra PT. ISMA</h1></header>
  <div class="container">
    <h2>Edit Mitra</h2>

    <form action="sub5_update.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $data['id'] ?>">

      <label>Nama Mitra</label>
      <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>

      <label>Kategori</label>
      <select name="kategori" required>
        <option value="Pelindo Group" <?= ($data['kategori'] == 'Pelindo Group') ? 'selected' : '' ?>>Pelindo Group</option>
        <option value="Non Pelindo" <?= ($data['kategori'] == 'Non Pelindo') ? 'selected' : '' ?>>Non Pelindo</option>
        <option value="Organisasi" <?= ($data['kategori'] == 'Organisasi') ? 'selected' : '' ?>>Organisasi</option>
      </select>

      <label>Logo Sekarang</label><br>
      <img src="../<?= $data['gambar'] ?>" alt="<?= $data['nama'] ?>"><br>

      <label>Upload Logo Baru</label>
      <input type="file" name="gambar">

      <button type="submit">💾 Update</button>
    </form>

    <a href="sub5_list.php" class="back-link">← Kembali ke Daftar Mitra</a>
  </div>
</body>
</html>

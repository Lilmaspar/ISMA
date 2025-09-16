<?php
include "config.php";
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kategori = $_POST['kategori'];
    $nama = $_POST['nama'];
    $gambar = $_FILES['gambar']['name'];

    $targetDir = "../assets/img/mitra/";
    $targetFile = $targetDir . basename($gambar);

    // path yang disimpan ke database
    $dbPath = "assets/img/mitra/" . basename($gambar);

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
        $query = "INSERT INTO sub5 (kategori, nama, gambar) 
                  VALUES ('$kategori', '$nama', '$dbPath')";
        mysqli_query($conn, $query);
        header("Location: sub5_list.php?msg=✅ Mitra berhasil ditambahkan!");
        exit();
    } else {
        $error = "Gagal upload gambar.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Mitra - PT. ISMA</title>
  <link rel="icon" type="image/png" href="../assets/img/pelindo2.png">
  <style>
    body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:0;}
    header{background:#2c3e50;color:white;padding:15px 30px;text-align:center;}
    .container{max-width:700px;margin:40px auto;background:white;padding:30px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);}
    h2{text-align:center;margin-bottom:25px;}
    label{font-weight:bold;display:block;margin-bottom:8px;margin-top:15px;}
    input[type="text"], input[type="file"], select{width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;font-size:15px;}
    button{margin-top:20px;background:#27ae60;color:white;border:none;padding:12px 20px;font-size:16px;border-radius:8px;cursor:pointer;width:100%;}
    button:hover{background:#219150;}
    .back-link{display:inline-block;margin-top:20px;text-decoration:none;color:#2980b9;}
    .back-link:hover{text-decoration:underline;}
    .error{color:red;text-align:center;margin-bottom:15px;}
  </style>
</head>
<body>
  <header><h1>Mitra PT. ISMA</h1></header>
  <div class="container">
    <h2>Tambah Mitra Baru</h2>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post" enctype="multipart/form-data">
      <label>Kategori</label>
      <select name="kategori" required>
        <option value="Pelindo Group">Pelindo Group</option>
        <option value="Non Pelindo">Non Pelindo</option>
        <option value="Organisasi">Organisasi</option>
      </select>

      <label>Nama Mitra</label>
      <input type="text" name="nama" placeholder="contoh: PT. Contoh Mitra" required>

      <label>Upload Logo</label>
      <input type="file" name="gambar" required>

      <button type="submit">💾 Simpan</button>
    </form>
    <a href="sub5_list.php" class="back-link">← Kembali ke Daftar Mitra</a>
  </div>
</body>
</html>

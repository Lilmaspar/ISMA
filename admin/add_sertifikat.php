<?php
include "config.php";
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_perusahaan = mysqli_real_escape_string($conn, $_POST['nama_perusahaan']);
    $nama_sertifikat  = mysqli_real_escape_string($conn, $_POST['nama_sertifikat']);
    $tahun_terbit     = mysqli_real_escape_string($conn, $_POST['tahun_terbit']); // full tanggal

    // Validasi tanggal (server-side)
    if ($tahun_terbit > date('Y-m-d')) {
        $error = "Tanggal terbit tidak boleh lebih dari hari ini.";
    }

    if (empty($error)) {
        $file_name = $_FILES['file_sertifikat']['name'];
        $tmp_name  = $_FILES['file_sertifikat']['tmp_name'];
        $file_size = $_FILES['file_sertifikat']['size'];
        $target_dir = "../assets/img/sertifikat/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

        $max_size = 1048576; // 1MB
        $allowed_ext = ['pdf','jpg','jpeg','png'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if ($file_size > $max_size) {
            $error = "Ukuran file terlalu besar. Maksimal 1MB.";
        } elseif (!in_array($ext, $allowed_ext)) {
            $error = "File tidak diperbolehkan. Hanya PDF, JPG, JPEG, PNG.";
        } else {
            $new_file_name = time().'_'.$file_name;
            if (move_uploaded_file($tmp_name, $target_dir.$new_file_name)) {
                $sql = "INSERT INTO sertifikat (nama_perusahaan, nama_sertifikat, tahun_terbit, file_sertifikat, created_at) 
                        VALUES ('$nama_perusahaan','$nama_sertifikat','$tahun_terbit','$new_file_name', NOW())";
                if (mysqli_query($conn, $sql)) {
                    header("Location: sertifikat.php?msg=✅ Sertifikat berhasil ditambahkan!");
                    exit();
                } else {
                    $error = "Terjadi kesalahan: " . mysqli_error($conn);
                }
            } else {
                $error = "Gagal upload file.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Sertifikat - PT. ISMA</title>
  <link rel="icon" type="image/png" href="../assets/img/pelindo2.png">

  <!-- Flatpickr CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">

  <style>
    body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:0;}
    header{background:#2c3e50;color:white;padding:15px 30px;text-align:center;}
    .container{max-width:700px;margin:40px auto;background:white;padding:30px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);}
    h2{text-align:center;margin-bottom:25px;}
    label{font-weight:bold;display:block;margin-bottom:8px;margin-top:15px;}
    input[type="text"], input[type="file"], textarea, select{width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;font-size:15px;}
    button{margin-top:20px;background:#27ae60;color:white;border:none;padding:12px 20px;font-size:16px;border-radius:8px;cursor:pointer;width:100%;}
    button:hover{background:#219150;}
    .back-link{display:inline-block;margin-top:20px;text-decoration:none;color:#2980b9;}
    .back-link:hover{text-decoration:underline;}
    .error-msg{color:red;text-align:center;margin-bottom:15px;}
  </style>
</head>
<body>
  <header><h1>Tambah Sertifikat PT. ISMA</h1></header>
  <div class="container">
    <h2>Form Tambah Data Sertifikat</h2>

    <?php if (!empty($error)): ?>
      <p class="error-msg"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" id="sertifikatForm">
      <label>Nama Perusahaan</label>
      <input type="text" name="nama_perusahaan" required>

      <label>Nama Sertifikat</label>
      <input type="text" name="nama_sertifikat" required>

      <label>Tanggal Terbit</label>
      <input type="text" id="tanggalTerbit" name="tahun_terbit" required>
      <div id="dateError" class="error-msg" style="display:none;"></div>

      <label>File Sertifikat (PDF/JPG/PNG)</label>
      <input type="file" name="file_sertifikat" required>

      <button type="submit">💾 Simpan</button>
    </form>
    <a href="sertifikat.php" class="back-link">← Kembali ke Daftar Sertifikat</a>
  </div>

  <!-- Flatpickr JS + Locale Indonesia -->
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
  <script>
    flatpickr("#tanggalTerbit", {
      dateFormat: "Y-m-d",
      maxDate: "today",
      minDate: "1900-01-01",
      defaultDate: "today",
      locale: "id"
    });

    document.getElementById("sertifikatForm").addEventListener("submit", function(e) {
      const dateInput = document.getElementById("tanggalTerbit");
      const errorDiv = document.getElementById("dateError");
      const today = new Date().toISOString().split("T")[0];

      if (dateInput.value > today) {
        e.preventDefault();
        errorDiv.style.display = "block";
        errorDiv.textContent = "Tanggal terbit tidak boleh lebih dari hari ini.";
        dateInput.focus();
      } else {
        errorDiv.style.display = "none";
      }
    });
  </script>
</body>
</html>

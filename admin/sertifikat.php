<?php
include "config.php";
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Ambil data sertifikat, urut berdasarkan tahun terbit terbaru dulu, lalu created_at
$result = mysqli_query($conn, "SELECT * FROM sertifikat ORDER BY tahun_terbit DESC, created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Sertifikat - PT. ISMA</title>
  <link rel="icon" type="image/png" href="../assets/img/pelindo2.png">
  <style> 
  body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
  }

  header {
    background: #2c3e50;
    color: white;
    padding: 15px 30px;
    text-align: center;
  }

  .container {
    max-width: 1100px;
    margin: 30px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  }

  h2 {
    margin-bottom: 20px;
    color: #2c3e50;
    text-align: center;
  }

  .btn-add {
    display: inline-block;
    padding: 10px 16px;
    background: #27ae60;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    margin-bottom: 15px;
  }
  .btn-add:hover { background: #219150;}

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
  }

  table th, table td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
  }

  table th {
    background: #2c3e50;
    color: white;
  }

  table tr:hover {
    background: #f1f1f1;
  }

  img.preview-img {
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    max-width: 80px;
  }

  /* Action buttons container */
  .action{
      display:flex;
      gap:8px;
      justify-content:center;
      align-items:center;
      height: 100%;
  }
  .action a{
      padding: 10px;
    margin-top: 30px;
    margin-bottom: 30px;
      border-radius:5px;
      font-size:14px;
      text-decoration:none;
      color:white;
      text-align:center;
  }

  .container2 {
    text-align: right; /* tombol jadi rata kanan */
  }

  /* Warna tombol */
  .edit {
    background: #2980b9;
  }
  .edit:hover {
    background: #1f6693;
  }

  .delete {
    background: #e74c3c;
  }
  .delete:hover {
    background: #c0392b;
  }
  </style>
</head>
<body>
  <header>
    <h1>Sertifikat PT. ISMA</h1>
  </header>

  <div class="container">
    <a href="admin.php" class="back-link">← Kembali</a>
    <h2>Daftar Sertifikat</h2>
    <div class="container2">
      <a href="add_sertifikat.php" class="btn-add">+ Tambah Sertifikat</a>
      <br><br>
      <table>
        <tr>
          <th>Nama Perusahaan</th>
          <th>Nama Sertifikat</th>
          <th>Tahun Terbit</th>
          <th>File</th>
          <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= htmlspecialchars($row['nama_perusahaan']) ?></td>
            <td><?= htmlspecialchars($row['nama_sertifikat']) ?></td>
            <td><?= $row['tahun_terbit'] ?></td>
            <td>
              <?php
                $ext = strtolower(pathinfo($row['file_sertifikat'], PATHINFO_EXTENSION));
                $filePath = "../assets/img/sertifikat/" . $row['file_sertifikat'];
                if(in_array($ext, ['jpg','jpeg','png','gif','webp']) && file_exists($filePath)) {
                    echo '<img src="'.htmlspecialchars($filePath).'" alt="File Sertifikat" class="preview-img">';
                } elseif(file_exists($filePath)) {
                    echo '<a href="'.htmlspecialchars($filePath).'" target="_blank" class="edit">Lihat File</a>';
                } else {
                    echo '<span style="color:red;">File tidak ditemukan</span>';
                }
              ?>
            </td>
            <td class="action">
              <a href="edit_sertifikat.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
              <a href="delete_sertifikat.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </div>

</body>
</html>

<?php 
include "config.php"; 
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kontak - PT. ISMA</title>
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

img {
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
    <h1>Kontak PT. ISMA</h1>
  </header>

  <div class="container">
    <a href="admin.php" class="back-link">← Kembali</a>
    <h2>Daftar Kontak</h2>
    <div class="container2">
      <a href="add_contact.php" class="btn-add">+ Tambah Kontak</a>
        <br><br>
        <table>
            <tr>
                <th>Jenis</th>
                <th>Tipe</th>
                <th>Label</th>
                <th>Isi</th>
                <th>Aksi</th>
            </tr>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM contact ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>
                        <td>{$row['section']}</td>
                        <td>{$row['type']}</td>
                        <td>{$row['label']}</td>
                        <td>{$row['value']}</td>
                        <td class='action'>
                            <a href='edit_contact.php?id={$row['id']}' class='edit'>Edit</a> 
                            <a href='delete_contact.php?id={$row['id']}' class='delete' onclick=\"return confirm('Yakin hapus data ini?')\">Delete</a>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>

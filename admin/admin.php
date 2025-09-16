<?php
include "config.php";
// Mulai session PHP
session_start();

// Cek apakah pengguna sudah login, jika tidak, arahkan kembali ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// Logika untuk logout
if (isset($_GET['logout'])) {
    // Hapus semua variabel session
    $_SESSION = array();

    // Hapus session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    // Hancurkan session
    session_destroy();
    
    // Arahkan ke halaman login
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin - PT ISMA</title>
   <link rel="icon" type="image/png" sizes="32x32" href="../assets/img/structure/logo.png">
    <link rel="shortcut icon" href="../assets/img/logo.png" type="image/x-icon">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      display: flex;
      background: #f4f6f9;
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
      background: #2c3e50;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 20px;
      color: #fff;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
      font-size: 20px;
      font-weight: bold;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
    }

    .sidebar ul li {
      padding: 15px 20px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .sidebar ul li:hover {
      background: #34495e;
    }

    .sidebar ul li a {
      color: #fff;
      text-decoration: none;
      display: block;
    }

    /* Main content */
    .main-content {
      margin-left: 250px;
      padding: 20px;
      width: 100%;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #fff;
      padding: 15px 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }

    .topbar h1 {
      font-size: 22px;
      color: #2c3e50;
    }

    .topbar .user {
      font-weight: bold;
      color: #2c3e50;
    }

    /* Dashboard cards */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .card {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .card h3 {
      margin-bottom: 10px;
      font-size: 18px;
      color: #2c3e50;
    }

    .card p {
      font-size: 16px;
      color: #555;
    }

    /* Table */
    .table-container {
      margin-top: 30px;
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    table th, table td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: left;
    }

    table th {
      background: #2c3e50;
      color: #fff;
    }

    table tr:nth-child(even) {
      background: #f9f9f9;
    }

    .sidebar {
    width: 220px;
    height: 100vh; /* supaya penuh sepanjang layar */
    background: #2c3e50;
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: space-between; /* menu di atas, logout di bawah */
    padding: 20px 0;
    }

    .sidebar h2 {
    text-align: center;
    margin-bottom: 20px;
    }

    .sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
    }

    .sidebar ul li {
    padding: 15px 20px;
    }

    .sidebar ul li a {
    text-decoration: none;
    color: white;
    display: block;
    }

    .sidebar ul li a:hover {
    background: #34495e;
    }

    .logout-container {
    margin-top: auto; /* dorong ke bawah */
    padding: 20px;
    }

    .logout-btn {
    display: block;
    background: red;
    color: white;
    text-align: center;
    padding: 10px;
    border-radius: 5px;
    text-decoration: none;
    }

    .logout-btn:hover {
    background: darkred;
    }

  </style>
</head>
<body>
  <div class="sidebar">
    <h2>ADMIN PT ISMA</h2>
    <ul>
        <li><a href="news.php">Kelola Berita</a></li>
        <li><a href="structure.php">Kelola Struktur</a></li>
        <li><a href="moment.php">Kelola Momen</a></li>
        <li><a href="contact.php">Kelola Kontak</a></li>   
        <li><a href="admin_sub1.php">Kelola Aspek Hukum</a></li>    
        <li><a href="sub5_list.php">Kelola Mitra</a></li>
        <li><a href="sertifikat.php">Kelola Sertifikat</a></li>
        <li><a href="karir.php">Kelola Karir</a></li>      
    </ul>
        <div class="logout-container">
            <a href="?logout=true" class="logout-btn">Logout</a>
        </div>
    </div>

  <div class="main-content">
    <h1 style="margin-bottom: 20px;">Dashboard Admin</h1>
    <!-- Dashboard Cards -->
<style>
  .cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-top: 30px;
  }

  .card {
    background: linear-gradient(135deg, #87cefa, #e6f7ff); /* biru langit ke putih */
    color: #003366; /* teks biru tua */
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.25);
  }

  .card h3 {
    margin-bottom: 12px;
    font-size: 18px;
    font-weight: 600;
    color: #004080; /* judul biru gelap */
  }

  .card p {
    font-size: 28px;
    font-weight: bold;
    color: #000; /* angka hitam biar jelas */
  }
</style>

<div class="cards">
  
  <!-- Berita -->
  <div class="card">
    <h3>Total Berita</h3>
    <p>
      <?php 
      $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM news");
      $d = mysqli_fetch_assoc($q);
      echo $d['total'];
      ?>
    </p>
  </div>

  <!-- Struktur -->
  <div class="card">
    <h3>Total Struktur</h3>
    <p>
      <?php 
      $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM struktur_jabatan");
      $d = mysqli_fetch_assoc($q);
      echo $d['total'];
      ?>
    </p>
  </div>

  <!-- Momen -->
  <div class="card">
    <h3>Total Momen</h3>
    <p>
      <?php 
      $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM moment");
      $d = mysqli_fetch_assoc($q);
      echo $d['total'];
      ?>
    </p>
  </div>

  <!-- Kontak -->
  <div class="card">
    <h3>Total Kontak</h3>
    <p>
      <?php 
      $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM contact");
      $d = mysqli_fetch_assoc($q);
      echo $d['total'];
      ?>
    </p>
  </div>

  <!-- Aspek Hukum -->
  <div class="card">
    <h3>Total Aspek Hukum</h3>
    <p>
      <?php 
      $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM sub1");
      $d = mysqli_fetch_assoc($q);
      echo $d['total'];
      ?>
    </p>
  </div>

  <!-- Mitra -->
  <div class="card">
    <h3>Total Mitra</h3>
    <p>
      <?php 
      $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM sub5");
      $d = mysqli_fetch_assoc($q);
      echo $d['total'];
      ?>
    </p>
  </div>

  <!-- Sertifikat -->
  <div class="card">
    <h3>Total Sertifikat</h3>
    <p>
      <?php 
      $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM sertifikat");
      $d = mysqli_fetch_assoc($q);
      echo $d['total'];
      ?>
    </p>
  </div>
</div>

</body>
</html>
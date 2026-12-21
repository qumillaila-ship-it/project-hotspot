<?php
include 'php/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kab = $_POST['kabupaten']; $bulan = (int)$_POST['bulan']; $jml = (int)$_POST['jumlah_hotspot'];
  $stmt = mysqli_prepare($conn, "INSERT INTO hotspot_bulanan (bulan, kabupaten, jumlah_hotspot) VALUES (?, ?, ?)");
  mysqli_stmt_bind_param($stmt, "isi", $bulan, $kab, $jml);
  mysqli_stmt_execute($stmt);
  header("Location: tabel.php"); exit;
}
$namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$daftar = mysqli_query($conn, "SELECT DISTINCT kabupaten FROM hotspot_bulanan ORDER BY kabupaten");
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Data Hotspot</title>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/tema.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-karhutla">
  <div class="container-fluid px-3">
    <a class="navbar-brand fw-bold" href="index.php">Karhutla Kalimantan Tengah <span class="fw-normal text-secondary">2026</span></a>
    <div class="nav-tautan">
      <a href="index.php">Beranda</a>
      <a href="peta.html">Peta</a>
      <a href="tabel.php" aria-current="page">Data tabel</a>
    </div>
  </div>
</nav>
<main class="container">
  <div class="kartu-form">
    <h1 class="h4 mb-4">Tambah data hotspot</h1>
    <form method="post">
      <div class="mb-3">
        <label for="kabupaten" class="form-label">Kabupaten</label>
        <select id="kabupaten" name="kabupaten" class="form-select" required>
          <?php while ($k = mysqli_fetch_row($daftar)) { echo '<option>' . htmlspecialchars($k[0]) . '</option>'; } ?>
        </select>
      </div>
      <div class="mb-3">
        <label for="bulan" class="form-label">Bulan</label>
        <select id="bulan" name="bulan" class="form-select" required>
          <?php for ($i = 1; $i <= 12; $i++) echo "<option value='$i'>{$namaBulan[$i]}</option>"; ?>
        </select>
      </div>
      <div class="mb-4">
        <label for="jumlah" class="form-label">Jumlah hotspot</label>
        <input type="number" id="jumlah" name="jumlah_hotspot" min="0" class="form-control" required>
      </div>
      <button class="btn btn-utama">Simpan</button>
      <a href="tabel.php" class="btn btn-garis">Batal</a>
    </form>
  </div>
</main>
</body>
</html>
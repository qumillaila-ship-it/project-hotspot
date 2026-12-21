<?php
include 'php/koneksi.php';
$hasil = mysqli_query($conn, "SELECT id, kabupaten, bulan, jumlah_hotspot FROM hotspot_bulanan ORDER BY kabupaten, bulan");
$bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Hotspot Karhutla Kalimantan Tengah 2026</title>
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

<main class="container my-4">
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <h1 class="h3 mb-0">Data hotspot per kabupaten per bulan</h1>
    <a href="tambah.php" class="btn btn-utama">Tambah data</a>
  </div>

  <div class="gulir">
    <table class="table table-hover align-middle tabel-data">
      <thead><tr><th>No</th><th>Kabupaten</th><th>Bulan</th><th>Jumlah hotspot</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php $no = 1; while ($r = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($r['kabupaten']) ?></td>
          <td><?= $bulan[$r['bulan']] ?></td>
          <td><?= number_format($r['jumlah_hotspot'], 0, ',', '.') ?></td>
          <td class="text-nowrap">
            <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-garis">Edit</a>
            <a href="hapus.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-garis" onclick="return confirm('Hapus data ini?')">Hapus</a>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>
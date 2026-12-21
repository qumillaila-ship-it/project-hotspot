<?php
include 'php/koneksi.php';
$bln = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

$total = (int)mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(jumlah_hotspot) FROM hotspot_bulanan"))[0];
$puncak = mysqli_fetch_assoc(mysqli_query($conn, "SELECT bulan, SUM(jumlah_hotspot) t FROM hotspot_bulanan GROUP BY bulan ORDER BY t DESC LIMIT 1"));
$kabTop = mysqli_fetch_assoc(mysqli_query($conn, "SELECT kabupaten, SUM(jumlah_hotspot) t FROM hotspot_bulanan GROUP BY kabupaten ORDER BY t DESC LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Titik Panas Karhutla Kalimantan Tengah 2026</title>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <link href="css/tema.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-karhutla">
  <div class="container-fluid px-3">
    <a class="navbar-brand fw-bold" href="index.php">Karhutla Kalimantan Tengah <span class="fw-normal text-secondary">2026</span></a>
    <div class="nav-tautan">
      <a href="index.php" aria-current="page">Beranda</a>
      <a href="peta.html">Peta</a>
      <a href="tabel.php">Data tabel</a>
      <a href="#" data-bs-toggle="modal" data-bs-target="#infoModal">Info pembuat</a>
    </div>
  </div>
</nav>

<header class="hero">
  <div id="peta-hero" aria-hidden="true"></div>
  <div class="container hero-isi">
    <h1 class="display-5 mb-3">Sebaran titik panas karhutla di Kalimantan Tengah 2026</h1>
    <p class="fs-5 mb-4 col-lg-6 px-0">Pemantauan hotspot per kabupaten dan per bulan, 15 Januari sampai 3 Desember 2026.</p>
    <a href="peta.html" class="btn btn-utama btn-lg me-2">Buka peta</a>
    <a href="tabel.php" class="btn btn-garis btn-lg">Lihat data tabel</a>
  </div>
</header>

<main class="container py-5">
  <div class="ringkasan mb-5">
    <div><div class="nilai"><?= number_format($total, 0, ',', '.') ?></div><div class="ket">Total hotspot terpantau</div></div>
    <div><div class="nilai"><?= $bln[$puncak['bulan']] ?></div><div class="ket">Bulan dengan hotspot terbanyak (<?= number_format($puncak['t'], 0, ',', '.') ?> hotspot)</div></div>
    <div><div class="nilai"><?= htmlspecialchars($kabTop['kabupaten']) ?></div><div class="ket">Kabupaten dengan hotspot terbanyak (<?= number_format($kabTop['t'], 0, ',', '.') ?> hotspot)</div></div>
  </div>

  <div class="row g-5">
    <div class="col-lg-7 bagian-halaman">
      <h2>Latar belakang</h2>
      <p>Musim karhutla 2026 tercatat sebagai salah satu yang terparah. Jumlah titik panas nasional per 24 Oktober 2026 telah melampaui total sepanjang 2015, tahun dengan titik terbanyak sebelumnya (BNPB, dikutip Katadata, 2026).</p>
      <p>Kalimantan Tengah menjadi provinsi prioritas penanganan, dengan status siaga darurat bencana karhutla dari 26 Mei sampai 31 Oktober 2026 (Mongabay, 2026). Sistem ini menampilkan sebaran hotspot agar wilayah dan bulan paling rawan mudah dibaca.</p>
    </div>
    <div class="col-lg-5 bagian-halaman">
      <h2>Sumber data</h2>
      <ul class="mb-0">
        <li>Titik panas: NASA FIRMS, sensor MODIS (Terra dan Aqua), confidence 30 ke atas.</li>
        <li>Batas administrasi kabupaten: GADM.</li>
        <li>Rekapitulasi hotspot per kabupaten per bulan: hasil pengolahan di ArcGIS Pro.</li>
      </ul>
    </div>
  </div>

  <div class="catatan mt-5">Hotspot merupakan indikasi anomali suhu permukaan yang terdeteksi satelit. Jumlahnya tidak sama dengan jumlah kejadian kebakaran maupun luas lahan yang terbakar (Kemenhut, 2026).</div>
</main>

<footer class="situs py-4">
  <div class="container small">
    <div class="fw-semibold">Sistem Informasi Titik Panas Karhutla Kalimantan Tengah 2026</div>
    <div>Pemrograman Geospasial: Web, Departemen Teknologi Kebumian, Sekolah Vokasi, Universitas Gadjah Mada</div>
  </div>
</footer>

<div class="modal fade" id="infoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Info pembuat</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
    <div class="modal-body">
      <table class="table mb-0">
        <tr><th>Nama</th><td>Qumil Laila</td></tr>
        <tr><th>NIM</th><td>25/568241/SV/27403</td></tr>
        <tr><th>Kelas</th><td>B</td></tr>
      </table>
    </div>
  </div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const WMS = 'http://localhost:8080/geoserver/karhutla/wms';
const m = L.map('peta-hero', {
  zoomControl: false, dragging: false, scrollWheelZoom: false, doubleClickZoom: false,
  boxZoom: false, keyboard: false, touchZoom: false, attributionControl: false
}).setView([-1.7, 109.4], 7);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { className: 'tile-gelap' }).addTo(m);
L.tileLayer.wms(WMS, { layers: 'karhutla:kab_kalteng', styles: 'batas_kabupaten', format: 'image/png', transparent: true }).addTo(m);
L.tileLayer.wms(WMS, { layers: 'karhutla:hotspot_titik', styles: 'hotspot_karhutla', format: 'image/png', transparent: true }).addTo(m);
</script>
</body>
</html>
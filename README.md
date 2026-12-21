# WebGIS Titik Panas Karhutla Kalimantan Tengah 2026

Dikembangkan oleh **Qumil Laila** (25/568241/SV/27403), Kelas B  
Praktikum Pemrograman Geospasial: Web, Sarjana Terapan Sistem Informasi Geografis, Sekolah Vokasi, Universitas Gadjah Mada

## Deskripsi Produk

WebGIS tematik kebencanaan yang menampilkan sebaran titik panas (hotspot) di Kalimantan Tengah periode 15 Januari sampai 3 Desember 2026. Tujuannya agar wilayah dan bulan paling rawan mudah dibaca.

Hotspot adalah indikasi anomali suhu permukaan dari satelit, bukan jumlah kejadian kebakaran maupun luas lahan terbakar.

## Fitur

- **Landing page:** latar belakang dan ringkasan total hotspot, bulan puncak, serta kabupaten dengan hotspot terbanyak.
- **Peta interaktif:** layer batas kabupaten dan hotspot, empat peta dasar, kontrol layer, skala, dan minimap.
- **Tabel data:** rekap hotspot per kabupaten per bulan dari database, dengan tambah, ubah, dan hapus data.

## Teknologi

| Teknologi | Fungsi |
|---|---|
| HTML, CSS | Struktur dan tampilan halaman |
| Bootstrap 5 | Tata letak dan komponen antarmuka |
| Leaflet JS | Peta interaktif |
| Leaflet MiniMap (plugin) | Peta kecil penunjuk lokasi |
| PHP, MySQL | Pengolahan dan penyimpanan data |
| GeoServer (WMS) | Publikasi data spasial |

## Sumber Data

- Titik panas: NASA FIRMS, sensor MODIS (Terra dan Aqua), confidence 30 ke atas.
- Batas administrasi kabupaten: GADM.
- Rekap hotspot per kabupaten per bulan: pengolahan di ArcGIS Pro.

## Tangkapan Layar

### Landing Page
![Landing page](screenshot/landingpage.png)
![Landing page ringkasan](screenshot/landingpage1.png)

### Info Pembuat
![Info pembuat](screenshot/pembuat.png)

### Peta Interaktif
![Peta interaktif](screenshot/peta.png)
![Detail peta interaktif](screenshot/peta1.png)

### Tabel Data & CRUD
![Tabel data](screenshot/tabel.png)
![Tambah data](screenshot/tambah.png)
![Edit data](screenshot/edit.png)
![Hapus data](screenshot/hapus.png)

## Cara Menjalankan

1. Salin folder proyek ke `htdocs` XAMPP, lalu nyalakan Apache dan MySQL.
2. Buat database `karhutla_kalteng` dan impor tabel `hotspot_bulanan`.
3. Di GeoServer, buat workspace `karhutla`, publikasikan layer `kab_kalteng` dan `hotspot_titik`, serta buat style `batas_kabupaten` dan `hotspot_karhutla`.
4. Buka `http://localhost/karhutla/`.

<?php
include 'php/koneksi.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "DELETE FROM hotspot_bulanan WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
header("Location: tabel.php");
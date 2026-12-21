<?php
$conn = mysqli_connect("localhost", "root", "", "karhutla_kalteng");
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }
<?php
$conn = mysqli_connect("localhost", "root", "", "e_puskesmas");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
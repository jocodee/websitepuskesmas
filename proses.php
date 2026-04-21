<?php
include 'koneksi.php';

$nik    = $_POST['nik'];
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$telp   = $_POST['telp'];
$poli   = $_POST['poli'];

// cek pasien
$cek = mysqli_query($conn, "SELECT * FROM pasien WHERE nik='$nik'");

if (mysqli_num_rows($cek) > 0) {
    $data = mysqli_fetch_assoc($cek);
    $id_pasien = $data['id_pasien'];
} else {
    mysqli_query($conn, "INSERT INTO pasien (nik, nama_lengkap, alamat, no_telp)
    VALUES ('$nik','$nama','$alamat','$telp')");

    $id_pasien = mysqli_insert_id($conn);
}

// insert pendaftaran
mysqli_query($conn, "INSERT INTO pendaftaran (id_pasien, id_poli)
VALUES ('$id_pasien','$poli')");

// redirect sukses
header("Location: suksesdaftar.php?nama=$nama&poli=$poli");
exit;
?>
<?php
$nama = $_GET['nama'];
$poli = $_GET['poli'];

// ubah id poli jadi nama
switch ($poli) {
  case 1: $nama_poli = "Poli Umum"; break;
  case 2: $nama_poli = "Poli Anak"; break;
  case 3: $nama_poli = "Poli Gigi"; break;
  case 4: $nama_poli = "Poli Kandungan"; break;
  default: $nama_poli = "Tidak diketahui";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pendaftaran Berhasil</title>
</head>
<body>

  <h2>✅ Pendaftaran Berhasil!</h2>

  <p>Halo <b><?= $nama ?></b>, Anda berhasil mendaftar.</p>
  <p>Silakan menuju <b><?= $nama_poli ?></b>.</p>

  <a href="pageklinik.html">Kembali ke Beranda</a>

</body>
</html>
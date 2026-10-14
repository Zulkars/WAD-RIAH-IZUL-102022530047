<?php

include "koneksi.php";

$nama = $_POST['nama_lengkap'];
$nik = $_POST['nik'];
$no_hp = $_POST['no_hp'];
$email = $_POST['email'];
$alamat = $_POST['alamat'];
$no_sim = $_POST['no_sim'];

$query = "INSERT INTO pelanggan 
          (nama_lengkap, nik, no_hp, email, alamat, no_sim)
          VALUES 
          ('$nama', '$nik', '$no_hp', '$email', '$alamat', '$no_sim')";

$result = mysqli_query($conn, $query);

if ($result) {
    echo "Data pelanggan berhasil disimpan!";
} else {
    echo "Data gagal disimpan: " . mysqli_error($conn);
}

?>
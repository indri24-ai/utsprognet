<?php

// Memasukkan file class-pembeli.php untuk mengakses class pembeli
include_once '../config/class-pembeli.php';
// Membuat objek dari class pembeli
$pembeli = new Pembeli();
// Mengambil id pembeli dari parameter GET
$id = $_GET['id'];
// Memanggil method deletePembeli untuk menghapus data pembeli berdasarkan id
$delete = $pembeli->deletePembeli($id);
// Mengecek apakah proses delete berhasil atau tidak - true/false
if($delete){
    // Jika berhasil, redirect ke halaman data-list.php dengan status deletesuccess
    header("Location: ../data-list.php?status=deletesuccess");
} else {
    // Jika gagal, redirect ke halaman data-list.php dengan status deletefailed
    header("Location: ../data-list.php?status=deletefailed");
}

?>
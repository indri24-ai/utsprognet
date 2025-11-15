<?php

// Memasukkan file class-pembeli.php untuk mengakses class Pembeli
include_once '../config/class-pembeli.php';
// Membuat objek dari class Pembeli
$pembeli = new Pembeli();
// Mengambil data pembeli dari form edit menggunakan metode POST dan menyimpannya dalam array
$dataPembeli = [
    'id' => $_POST['id'],
    'kode' => $_POST['kode'],
    'nama' => $_POST['nama'],
    'alamat' => $_POST['alamat'],
    'telp' => $_POST['telp'],
    'email' => $_POST['email'],
    'barang' => $_POST['barang'],
    'jumlah' => $_POST['jumlah'],
    'cabang' => $_POST['cabang'],
];
// Memanggil method editpembeli untuk mengupdate data pembeli dengan parameter array $dataPembeli
$edit = $pembeli->editPembeli($dataPembeli);
// Mengecek apakah proses edit berhasil atau tidak - true/false
if($edit){
    // Jika berhasil, redirect ke halaman data-list.php dengan status editsuccess
    header("Location: ../data-list.php?status=editsuccess");
} else {
    // Jika gagal, redirect ke halaman data-edit.php dengan status failed dan membawa id pembeli
    header("Location: ../data-edit.php?id=".$dataPembeli['id']."&status=failed");
}

?>
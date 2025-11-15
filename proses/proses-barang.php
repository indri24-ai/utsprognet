<?php

// Memasukkan file class-master.php untuk mengakses class MasterData
include '../config/class-master.php';
// Membuat objek dari class MasterData
$master = new MasterData();
// Mengecek aksi yang dilakukan berdasarkan parameter GET 'aksi'
if($_GET['aksi'] == 'inputbarang'){
    // Mengambil data barang dari form input menggunakan metode POST dan menyimpannya dalam array
    $dataBarang = [
        'berat' => $_POST['berat'],
        'nama' => $_POST['nama'],
        

    ];
    // Memanggil method inputbarang untuk memasukkan data barang dengan parameter array $databarang
    $input = $master->inputBarang($dataBarang);
    if($input){
        // Jika berhasil, redirect ke halaman master-barang-list.php dengan status inputsuccess
        header("Location: ../master-barang-list.php?status=inputsuccess");
    } else {
        // Jika gagal, redirect ke halaman master-barang-input.php dengan status failed
        header("Location: ../master-barang-input.php?status=failed");
    }
} elseif($_GET['aksi'] == 'updatebarang'){
    // Mengambil data barang dari form edit menggunakan metode POST dan menyimpannya dalam array
    $dataBarang = [
        'id' => $_POST['id'],
        'nama' => $_POST['nama'],
        'berat' => $_POST['berat']
        

    ];
    // Memanggil method updatebarang untuk mengupdate data barang dengan parameter array $databarang
    $update = $master->updateBarang($dataBarang);
    if($update){
        // Jika berhasil, redirect ke halaman master-barang-list.php dengan status editsuccess
        header("Location: ../master-barang-list.php?status=editsuccess");
    } else {
        // Jika gagal, redirect ke halaman master-barang-edit.php dengan status failed dan membawa id barang
        header("Location: ../master-barang-edit.php?id=".$dataBarang['id']."&status=failed");
    }
} elseif($_GET['aksi'] == 'deletebarang'){
    // Mengambil id barang dari parameter GET
    $id = $_GET['id'];
    // Memanggil method deletebarang untuk menghapus data barang berdasarkan id
    $delete = $master->deleteBarang($id);
    if($delete){
        // Jika berhasil, redirect ke halaman master-barang-list.php dengan status deletesuccess
        header("Location: ../master-barang-list.php?status=deletesuccess");
    } else {
        // Jika gagal, redirect ke halaman master-barang-list.php dengan status deletefailed
        header("Location: ../master-barang-list.php?status=deletefailed");
    }
}

?>
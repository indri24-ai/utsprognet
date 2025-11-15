<?php

// Memasukkan file class-master.php untuk mengakses class MasterData
include '../config/class-master.php';
// Membuat objek dari class MasterData
$master = new MasterData();
// Mengecek aksi yang dilakukan berdasarkan parameter GET 'aksi'
if($_GET['aksi'] == 'inputcabang'){
    // Mengambil data cabang dari form input menggunakan metode POST dan menyimpannya dalam array
    $dataCabang = [
        'nama' => $_POST['nama']
    ];
    // Memanggil method inputcabang untuk memasukkan data cabang dengan parameter array $datacabang
    $input = $master->inputCabang($dataCabang);
    if($input){
        header("Location: ../master-cabang-list.php?status=inputsuccess");
    } else {
        header("Location: ../master-cabang-input.php?status=failed");
    }
} elseif($_GET['aksi'] == 'updatecabang'){
    // Mengambil data cabang dari form edit menggunakan metode POST dan menyimpannya dalam array
    $dataCabang = [
        'id' => $_POST['id'],
        'nama' => $_POST['nama']
    ];
    // Memanggil method updatecabang untuk mengupdate data cabang dengan parameter array $datacabang
    $update = $master->updateCabang($dataCabang);
    if($update){
        header("Location: ../master-cabang-list.php?status=editsuccess");
    } else {
        header("Location: ../master-cabang-edit.php?id=".$dataCabang['id']."&status=failed");
    }
} elseif($_GET['aksi'] == 'deletecabang'){
    // Mengambil id cabang dari parameter GET
    $id = $_GET['id'];
    // Memanggil method deletecabang untuk menghapus data cabang berdasarkan id
    $delete = $master->deleteCabang($id);
    if($delete){
        header("Location: ../master-cabang-list.php?status=deletesuccess");
    } else {
        header("Location: ../master-cabang-list.php?status=deletefailed");
    }
}

?>
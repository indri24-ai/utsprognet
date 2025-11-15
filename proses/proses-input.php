<?php
include '../config/class-pembeli.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pembeli = new Pembeli();

    $dataPembeli = [
        'kode'   => $_POST['kode'] ?? '',
        'nama' => $_POST['nama'] ?? '',
        'alamat'  => $_POST['alamat'] ?? '',
        'telp'   => $_POST['telp'] ?? '',
        'email' => $_POST['email'] ?? '',
        'barang' => $_POST['barang'] ?? '',
        'jumlah' => (int)($_POST['jumlah'] ?? 0),
        'cabang' => $_POST['cabang'] ?? ''
    ];

    if ($pembeli->inputPembeli($dataPembeli)) {
        header("Location: ../data-list.php?status=inputsuccess");
        exit;
    } else {
        header("Location: ../data-input.php?status=failed");
        exit;
    }
} else {
    header("Location: ../data-input.php?status=invalidaccess");
    exit;
}
?>

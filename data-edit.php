<?php 

include_once 'config/class-master.php';
include_once 'config/class-pembeli.php';

$master = new MasterData();
$pembeli = new Pembeli();

// Ambil daftar barang dan cabang
$barangList = $master->getBarang();
$cabangList = $master->getCabang();


// Ambil data pembeli
$dataPembeli = $pembeli->getUpdatePembeli($_GET['id']);


if(isset($_GET['status'])){
    if($_GET['status'] == 'failed'){
        echo "<script>alert('Gagal mengubah data Pembeli. Silakan coba lagi.');</script>";
    }
}

?>
<!doctype html>
<html lang="en">
<head>
    <?php include 'template/header.php'; ?>
</head>
<body class="layout-fixed fixed-header fixed-footer sidebar-expand-lg sidebar-open bg-body-tertiary">
<div class="app-wrapper">

    <?php include 'template/navbar.php'; ?>
    <?php include 'template/sidebar.php'; ?>

    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6"><h3 class="mb-0">Edit Data</h3></div>
                    <div class="col-sm-6">
                       
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                      
                           
                            <form action="proses/proses-edit.php" method="POST">
                                <div class="card-body">
                                    <input type="hidden" name="id" value="<?php echo $dataPembeli['id'] ?? 0; ?>">

                                    <div class="mb-3">
                                        <label for="kode" class="form-label">Kode</label>
                                        <input type="number" class="form-control" id="kode" name="kode" 
                                               value="<?php echo $dataPembeli['kode'] ?? ''; ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" id="nama" name="nama" 
                                               value="<?php echo $dataPembeli['nama'] ?? ''; ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="alamat" class="form-label">Alamat</label>
                                        <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan Alamat Lengkap Sesuai KTP" required><?php echo $dataPembeli['alamat'] ?? ''; ?></textarea>
                                    </div>


                                    <div class="mb-3">
                                        <label for="telp" class="form-label">Nomor Telepon</label>
                                        <input type="tel" class="form-control" id="telp" name="telp" 
                                               value="<?php echo $dataPembeli['telp'] ?? ''; ?>" pattern="[0-9+\-\s()]{6,20}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo $dataPembeli['email'] ?? ''; ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="barang" class="form-label">Pembelian Barang</label>
                                        <select class="form-select" id="barang" name="barang" required>
                                            <option value="" disabled>Pilih Barang</option>
                                            <?php 
                                            foreach ($barangList as $barang){
                                                $selected = ($dataPembeli['barang'] ?? 0) == $barang['id'] ? 'selected' : '';
                                                echo '<option value="'.$barang['id'].'" '.$selected.'>'.$barang['nama'].'</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="jumlah" class="form-label">Jumlah Barang</label>
                                        <input type="number" class="form-control" id="jumlah" name="jumlah" 
                                               value="<?php echo $dataPembeli['jumlah'] ?? ''; ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="cabang" class="form-label">Suku Cabang</label>
                                        <select class="form-select" id="cabang" name="cabang" required>
                                            <option value="" disabled>Pilih Cabang</option>
                                            <?php
                                            foreach ($cabangList as $cabang){
                                                $selected = ($dataPembeli['cabang'] ?? 0) == $cabang['id'] ? 'selected' : '';
                                                echo '<option value="'.$cabang['id'].'" '.$selected.'>'.$cabang['nama'].'</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>

                                </div>

                                <div class="card-footer">
                                    <button type="button" class="btn btn-danger me-2 float-start" onclick="window.location.href='data-list.php'">Batal</button>
                                    <button type="submit" class="btn btn-warning float-end">Update Data</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'template/footer.php'; ?>
</div>
<?php include 'template/script.php'; ?>
</body>
</html>

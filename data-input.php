<?php 

include_once 'config/class-master.php';
$master = new MasterData();
// Mengambil daftar program studi, cabang, dan status pembeli
$barangList = $master->getBarang();
// Mengambil daftar cabang
$cabangList = $master->getCabang();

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
							<div class="col-sm-6">
								<h3 class="mb-0">Input Pembeli</h3>
							</div>
							
						</div>
					</div>
				</div>

				<div class="app-content">
					<div class="container-fluid">
						<div class="row">
							<div class="col-12">
								
                                    <form action="proses/proses-input.php" method="POST">
									    <div class="card-body">
                                            <div class="mb-3">
                                                <label for="kode" class="form-label">Kode</label>
                                                <input type="number" class="form-control" id="kode" name="kode" placeholder="Masukkan Kode" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="nama" class="form-label">Nama Lengkap</label>
                                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama Lengkap Pelanggan" required>
                                            </div>
                                             <div class="mb-3">
                                                <label for="alamat" class="form-label">Alamat</label>
                                                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan Alamat Lengkap Sesuai KTP" required></textarea>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="telp" class="form-label">Nomor Telepon</label>
                                                <input type="tel" class="form-control" id="telp" name="telp" placeholder="Masukkan Nomor Telpon/HP" pattern="[0-9+\-\s()]{6,20}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email Valid dan Benar" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="barang" class="form-label">Pembelian Barang</label>
                                                <select class="form-select" id="barang" name="barang" required>
                                                    <option value="" selected disabled>Pilih Barang yang Diinginkan</option>
                                                    <?php 
                                                    // Iterasi daftar program studi dan menampilkannya sebagai opsi dalam dropdown
                                                    foreach ($barangList as $barang){
                                                        echo '<option value="'.$barang['id'].'">'.$barang['nama'].'</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                             <div class="mb-3">
                                                <label for="jumlah" class="form-label">Jumlah Barang</label>
                                                <input type="number" class="form-control" id="jumlah" name="jumlah" placeholder="Jumlah Pembelian Barang" pattern="[0-9+\-\s()]{6,20}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="cabang" class="form-label">Suku Cabang</label>
                                                <select class="form-select" id="cabang" name="cabang" required>
                                                    <option value="" selected disabled>Pilih Suku Cabang Terdekat</option>
                                                    <?php
                                                    // Iterasi daftar cabang dan menampilkannya sebagai opsi dalam dropdown
                                                    foreach ($cabangList as $cabang){
                                                        echo '<option value="'.$cabang['id'].'">'.$cabang['nama'].'</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
									    <div class="card-footer">
                                            <button type="button" class="btn btn-danger me-2 float-start" onclick="window.location.href='data-list.php'">Batal</button>
                                            <button type="reset" class="btn btn-secondary me-2 float-start">Reset</button>
                                            <button type="submit" class="btn btn-primary float-end">Submit</button>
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
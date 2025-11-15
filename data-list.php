<?php

include_once 'config/class-pembeli.php';
$pembeli = new Pembeli();
// Menampilkan alert berdasarkan status yang diterima melalui parameter GET
if(isset($_GET['status'])){
	// Mengecek nilai parameter GET 'status' dan menampilkan alert yang sesuai menggunakan JavaScript
	if($_GET['status'] == 'inputsuccess'){
		echo "<script>alert('Data pembeli berhasil ditambahkan.');</script>";
	} else if($_GET['status'] == 'editsuccess'){
		echo "<script>alert('Data pembeli berhasil diubah.');</script>";
	} else if($_GET['status'] == 'deletesuccess'){
		echo "<script>alert('Data pembeli berhasil dihapus.');</script>";
	} else if($_GET['status'] == 'deletefailed'){
		echo "<script>alert('Gagal menghapus data pembeli. Silakan coba lagi.');</script>";
	}
}
$dataPembeli = $pembeli->getAllPembeli();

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
								<h3 class="mb-0">Daftar Pembeli</h3>
							</div>
							
						</div>
					</div>
				</div>

				<div class="app-content">
					<div class="container-fluid">
						<div class="row">
							<div class="col-12">
								
									
									<div class="card-body p-0 table-responsive">
										<table class="table " role="table">
											<thead>
												<tr>
													<th>No</th>
													<th>Kode</th>
													<th>Nama</th>
													<th>Alamat</th>
													<th>No Telp</th>
													<th>Email</th>
													<th>Barang</th>
													<th>Jumlah</th>
													<th>Cabang</th>
													<th class="text-center">Aksi</th>
												</tr>
											</thead>
											<tbody>
												<?php
													if(count($dataPembeli) == 0){
													    echo '<tr class="align-middle">
															<td colspan="10" class="text-center">Tidak ada data pembeli.</td>
														</tr>';
													} else {
														foreach ($dataPembeli as $index => $pembeli){
															echo '<tr class="align-middle">
																<td>'.($index + 1).'</td>
																<td>'.$pembeli['kode'].'</td>
																<td>'.$pembeli['nama'].'</td>
																<td>'.$pembeli['alamat'].'</td>
																<td>'.$pembeli['telp'].'</td>
																<td>'.$pembeli['email'].'</td>
																<td>'.$pembeli['barang'].'</td>
																<td>'.$pembeli['jumlah'].'</td>
																<td>'.$pembeli['cabang'].'</td>
																<td class="text-center">
																	<button type="button" class="btn btn-sm btn-warning me-1" onclick="window.location.href=\'data-edit.php?id='.$pembeli['id'].'\'"><i class="bi bi-pencil-fill"></i> Edit</button>
																	<button type="button" class="btn btn-sm btn-danger" onclick="if(confirm(\'Yakin ingin menghapus data pembeli ini?\')){window.location.href=\'proses/proses-delete.php?id='.$pembeli['id'].'\'}"><i class="bi bi-trash-fill"></i> Hapus</button>
																</td>
															</tr>';
														}
													}
												?>
											</tbody>
										</table>
									</div>
									<div class="card-footer">
										<button type="button" class="btn btn-primary" onclick="window.location.href='data-input.php'"><i class="bi bi-plus-lg"></i> Tambah Pembeli</button>
									</div>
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
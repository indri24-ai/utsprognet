<!doctype html>
<html lang="en">
	<head>
		<?php include 'template/header.php'; // Menyertakan header template ?>
	</head>

	<body class="layout-fixed fixed-header fixed-footer sidebar-expand-lg sidebar-open bg-body-tertiary">
			
		<div class="app-wrapper">

			<?php include 'template/navbar.php'; // Menyertakan navbar template ?>
			<?php include 'template/sidebar.php'; // Menyertakan sidebar template ?>

			<main class="app-main">

				
				<div class="app-content">
					<div class="container-fluid">
						<div class="row justify-content-center">
							<div class="col-12">

								<div class="card-body">
									<!-- Judul -->
									<h3>Toko Perhiasan</h3>
									<h3>Cordia Store</h3>

									<!-- Tombol navigasi -->
									<div class="mt-4">
										<a href="data-input.php" class="btn btn-primary btn-lg">INPUT Pembeli</a>
										<a href="data-list.php" class="btn btn-success btn-lg">Detail Data</a>
										<a href="master-barang-list.php" class="btn btn-warning btn-lg">Data BARANG</a>
									</div>

									<!-- Deretan gambar produk -->
									<div class="product-row">
										<div class="product product-1"></div>
										<div class="product product-2"></div>
										<div class="product product-3"></div>
										<div class="product product-4"></div>
										<div class="product product-5"></div>
									</div>
								</div>

							</div>
						</div>
					</div>
				</div>

			</main>

			<?php include 'template/footer.php'; // Menyertakan footer template ?>

		</div>
		
		<?php include 'template/script.php'; // Menyertakan script template ?>

	</body>
</html>

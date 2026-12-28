<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2 align-items-center">
				<div class="col-sm-6">
					<h1 class="m-0 text-dark font-weight-bold">
						<i class="fas fa-box mr-2 text-primary"></i> Pengiriman
					</h1>
				</div><!-- /.col -->
				<div class="col-sm-6">
					<ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
						<li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
						<li class="breadcrumb-item active">Data Kirim</li>
					</ol>
				</div><!-- /.col -->
			</div><!-- /.row -->
		</div><!-- /.container-fluid -->
	</div><!-- /.content-header -->

   <!-- Main content -->
	<div class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12">
					<div class="card">
						<div class="card-body">
                     <p class="mb-1"><strong>Tanggal Pesanan:</strong> <?php echo htmlspecialchars(isset($pesanan['tanggal_pesanan']) ? $pesanan['tanggal_pesanan'] : '-'); ?></p>
                     <p class="mb-1"><strong>Pelanggan:</strong> <?php echo htmlspecialchars(isset($pesanan['nama_pelanggan']) ? $pesanan['nama_pelanggan'] : '-'); ?></p>
                     <p class="mb-1"><strong>Alamat:</strong> <?php echo htmlspecialchars((isset($pesanan['alamat']) ? $pesanan['alamat'] : '-') . ', ' . (isset($pesanan['kota']) ? $pesanan['kota'] : '')); ?></p>
                     <hr>
                     <?php if (!empty($pengiriman)) : ?>
                        <p class="mb-1"><strong>Tanggal Kirim:</strong> <?php echo htmlspecialchars(isset($pengiriman['tanggal_kirim']) ? $pengiriman['tanggal_kirim'] : '-'); ?></p>
                        <p class="mb-1"><strong>Ekspedisi:</strong> <?php echo htmlspecialchars(isset($pengiriman['ekspedisi']) ? $pengiriman['ekspedisi'] : '-'); ?></p>
                        <p class="mb-1"><strong>No. Resi:</strong> <?php echo htmlspecialchars(isset($pengiriman['no_resi']) ? $pengiriman['no_resi'] : '-'); ?></p>
                     <?php else : ?>
                        <div class="alert alert-info">Belum ada data pengiriman.</div>
                     <?php endif; ?>
                     <br>
                     <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-secondary">Kembali</a>
                     <a href="<?= base_url('admin/pesanan/input-kirim/' . (isset($pesanan['id_pesanan']) ? $pesanan['id_pesanan'] : '')) ?>" class="btn btn-primary">Input Pengiriman</a>
                  </div>
					</div>
				</div><!-- /.col-md-6 -->
			</div><!-- /.row -->
		</div><!-- /.container-fluid -->
	</div>
</div>
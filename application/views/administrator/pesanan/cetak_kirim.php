<style>
@media print {
   .main-footer {
      display: none !important;
   }
}
</style>

<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2 align-items-center">
				<div class="col-sm-6">
					<h1 class="m-0 text-dark font-weight-bold">
						<i class="fas fa-shipping-fast mr-2 text-primary"></i> Pengiriman Pesanan
					</h1>
				</div><!-- /.col -->
				<div class="col-sm-6">
					<ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
						<li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
						<li class="breadcrumb-item active">Input Pengiriman</li>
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
                     <p class="mb-1"><strong>Tanggal Kirim:</strong> <?php echo htmlspecialchars(isset($pengiriman['tanggal_kirim']) ? $pengiriman['tanggal_kirim'] : '-'); ?></p>
                     <p class="mb-1"><strong>Ekspedisi:</strong> <?php echo htmlspecialchars(isset($pengiriman['ekspedisi']) ? $pengiriman['ekspedisi'] : '-'); ?></p>
                     <p class="mb-1"><strong>No. Resi:</strong> <?php echo htmlspecialchars(isset($pengiriman['no_resi']) ? $pengiriman['no_resi'] : '-'); ?></p>

                     <div class="table-responsive">
                        <table class="table table-bordered">
                           <thead>
                              <tr>
                                 <th>No</th>
                                 <th>Produk</th>
                                 <th>Jumlah</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php $no = 1;
                              foreach ($items as $item) : ?>
                                 <tr>
                                       <td><?php echo $no++; ?></td>
                                       <td><?php echo htmlspecialchars(isset($item['nama_produk']) ? $item['nama_produk'] : '-'); ?></td>
                                       <td><?php echo (int) (isset($item['jumlah']) ? $item['jumlah'] : 0); ?></td>
                                 </tr>
                              <?php endforeach; ?>
                           </tbody>
                        </table>

                        <div class="d-print-none mb-3">
                           <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-secondary">Kembali</a>
                           <button onclick="window.print()" class="btn btn-success">Cetak</button>
                        </div>
                     </div>
                  </div>
					</div>
				</div><!-- /.col-md-6 -->
			</div><!-- /.row -->
		</div><!-- /.container-fluid -->
	</div>
</div>
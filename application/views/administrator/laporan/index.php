<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<div class="content-header">
      <div class="container-fluid">
         <div class="row mb-2 align-items-center">
	            <div class="col-sm-6">
                  <h1 class="m-0 text-dark font-weight-bold">
                     <i class="fas fa-file-invoice-dollar mr-2 text-primary"></i> Laporan
                  </h1>
	            </div><!-- /.col -->
	            <div class="col-sm-6">
                  <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                     <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>"> Home</a></li>
                     <li class="breadcrumb-item active">Laporan</li>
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
							<h5 class="card-title" style="font-size: 1.5rem;"><b>Laporan Penjualan</b></h5>
							<div class="clearfix"></div>
							<br>

                     <form method="post" class="d-print-none" style="margin-bottom: 12px;">
                        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                           <input type="date" class="form-control" style="width: auto;" name="tgl_mulai" value="<?php echo htmlspecialchars(isset($tgl_mulai) ? $tgl_mulai : ''); ?>">
                           <input type="date" class="form-control" style="width: auto;" name="tgl_akhir" value="<?php echo htmlspecialchars(isset($tgl_akhir) ? $tgl_akhir : ''); ?>">
                           <button type="submit" class="btn btn-primary">Tampil</button>
                           <button onclick="window.print()" type="button" class="btn btn-success">Cetak</button>
                        </div>
                     </form>

                     <table class="table table-bordered table-hover">
                        <thead>
                           <tr>
                                 <th>No</th>
                                 <th>Tanggal</th>
                                 <th>Nama</th>
                                 <th>Total Pesanan</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php if (empty($list_laporan)) : ?>
                                 <tr>
                                    <td colspan="4" class="text-center">Belum ada data. Silakan pilih tanggal mulai dan tanggal akhir.</td>
                                 </tr>
                           <?php else : ?>
                                 <?php $no = 1; $total = 0;
                                 foreach ($list_laporan as $laporan) :
                                    $total += (int) (isset($laporan['total_pesanan']) ? $laporan['total_pesanan'] : 0); ?>
                                    <tr>
                                       <td><?php echo $no; ?></td>
                                       <td><?php echo htmlspecialchars(isset($laporan['tanggal_pesanan']) ? $laporan['tanggal_pesanan'] : ''); ?></td>
                                       <td><?php echo htmlspecialchars(isset($laporan['nama_pelanggan']) ? $laporan['nama_pelanggan'] : '-'); ?></td>
                                       <td>Rp. <?php echo number_format(isset($laporan['total_pesanan']) ? $laporan['total_pesanan'] : 0); ?></td>
                                    </tr>
                                 <?php $no++; endforeach; ?>
                                 <tr>
                                    <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                                    <td><strong>Rp. <?php echo number_format($total); ?></strong></td>
                                 </tr>
                           <?php endif; ?>
                        </tbody>
                     </table>
                  </div>
					</div>
				</div><!-- /.col-md-6 -->
			</div><!-- /.row -->
		</div><!-- /.container-fluid -->
	</div>
</div>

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
                     <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>"> Home</a></li>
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
							<h5 class="card-title" style="font-size: 1.5rem;"><b>Input Data Pengiriman</b></h5>
							<div class="clearfix"></div>
							<br>

                     <form method="post">
                        <div class="mb-3">
                           <label for="tanggal_kirim" class="form-label">Tanggal Kirim</label>
                           <input type="date" class="form-control" name="tanggal_kirim" id="tanggal_kirim" value="<?php echo htmlspecialchars(isset($pengiriman['tanggal_kirim']) ? $pengiriman['tanggal_kirim'] : date('Y-m-d')); ?>">
                        </div>
                        <div class="mb-3">
                           <label for="ekspedisi" class="form-label">Ekspedisi</label>
                           <input type="text" class="form-control" name="ekspedisi" id="ekspedisi" value="<?php echo htmlspecialchars(isset($pengiriman['ekspedisi']) ? $pengiriman['ekspedisi'] : ''); ?>">
                        </div>
                        <div class="mb-3">
                           <label for="no_resi" class="form-label">No. Resi</label>
                           <input type="text" class="form-control" name="no_resi" id="no_resi" value="<?php echo htmlspecialchars(isset($pengiriman['no_resi']) ? $pengiriman['no_resi'] : ''); ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-danger">Kembali</a>
                     </form>
                  </div>
					</div>
				</div><!-- /.col-md-6 -->
			</div><!-- /.row -->
		</div><!-- /.container-fluid -->
	</div>
</div>
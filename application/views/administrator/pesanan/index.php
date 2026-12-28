<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark font-weight-bold">
                        <i class="fas fa-shopping-bag mr-2 text-primary"></i> Pesanan
                    </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>"> Home</a></li>
                        <li class="breadcrumb-item active">Pesanan</li>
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
                            <h5 class="card-title" style="font-size: 1.5rem;"><b>Data Pesanan</b></h5>
                            <div class="clearfix"></div>
                            <br>

                            <!-- Flashdata Message -->
                            <?php if ($this->session->flashdata('message')) : ?>
                                <?= $this->session->flashdata('message') ?>
                            <?php endif ?>

                            <!-- Tabel Data -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th style="width: 45px;" class="text-center">No.</th>
                                            <th>Tanggal</th>
                                            <th>Nama</th>
                                            <th>Item</th>
                                            <th>Total Pesanan</th>
                                            <th>Status</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($list_pesanan)) : ?>
                                            <tr>
                                                <td colspan="7" class="text-center">Belum ada data pesanan.</td>
                                            </tr>
                                        <?php else : ?>
                                            <?php
                                            $no = 1;
                                            foreach ($list_pesanan as $pesanan) :
                                            ?>
                                                <tr data-widget="expandable-table" aria-expanded="false">
                                                    <td class="text-center"><?= $no ?></td>
                                                    <td><?= htmlspecialchars(isset($pesanan['tanggal_pesanan']) ? $pesanan['tanggal_pesanan'] : '-') ?></td>
                                                    <td><?= htmlspecialchars(isset($pesanan['nama_pelanggan']) ? $pesanan['nama_pelanggan'] : '-') ?></td>
                                                    <td>
                                                        <?php if (!empty($pesanan['items'])) : ?>
                                                            <ul class="mb-0 pl-3">
                                                                <?php foreach ($pesanan['items'] as $item) : ?>
                                                                    <?php
                                                                        $nama_produk = isset($item['nama_produk']) ? $item['nama_produk'] : '-';
                                                                        $harga_item = isset($item['harga']) ? (float) $item['harga'] : 0;
                                                                        $jumlah_item = isset($item['jumlah']) ? (int) $item['jumlah'] : 0;
                                                                    ?>
                                                                    <li><?= htmlspecialchars($nama_produk) ?> - Rp. <?= number_format($harga_item, 0, ',', '.') ?> - Jumlah <?= $jumlah_item ?></li>
                                                                <?php endforeach; ?>
                                                            </ul>
                                                        <?php else : ?>
                                                            <span class="text-muted">Tidak ada item.</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>Rp. <?= number_format(isset($pesanan['total_pesanan']) ? (float) $pesanan['total_pesanan'] : 0, 0, ',', '.') ?></td>
                                                    <td>
                                                        <?php if ((isset($pesanan['status_pembayaran']) ? $pesanan['status_pembayaran'] : '') == 'Bayar') : ?>
                                                            <span class="badge bg-success">Bayar</span><br>
                                                        <?php else : ?>
                                                            <span class="badge bg-warning text-dark">Menunggu Pembayaran</span><br>
                                                        <?php endif; ?>
                                                        <?php if (!empty($pesanan['pengiriman'])) : ?>
                                                            <span class="badge bg-info text-dark">Sudah Dikirim</span><br>
                                                            <small class="text-muted"><?php echo htmlspecialchars(isset($pesanan['pengiriman']['ekspedisi']) ? $pesanan['pengiriman']['ekspedisi'] : '-'); ?> - <?php echo htmlspecialchars(isset($pesanan['pengiriman']['no_resi']) ? $pesanan['pengiriman']['no_resi'] : '-'); ?> (<?php echo htmlspecialchars(isset($pesanan['pengiriman']['tanggal_kirim']) ? $pesanan['pengiriman']['tanggal_kirim'] : '-'); ?>)</small>
                                                        <?php else : ?>
                                                            <span class="badge bg-secondary">Belum Dikirim</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <a href="<?= base_url('admin/pesanan/cetak/' . $pesanan['id_pesanan']) ?>">
                                                            <span class="badge bg-success">Cetak Struk</span>
                                                        </a>
                                                        <?php if ((isset($pesanan['status_pembayaran']) ? $pesanan['status_pembayaran'] : '') === 'Bayar') : ?>
                                                            <?php if (!empty($pesanan['pengiriman'])) : ?>
                                                                <a href="<?= base_url('admin/pesanan/data-kirim/' . $pesanan['id_pesanan']) ?>">
                                                                    <span class="badge bg-secondary">Data Kirim</span>
                                                                </a><br>
                                                                <a href="<?= base_url('admin/pesanan/cetak-kirim/' . $pesanan['id_pesanan']) ?>">
                                                                    <span class="badge bg-warning">Cetak Kirim</span>
                                                                </a>
                                                                <a href="<?= base_url('admin/pesanan/input-kirim/' . $pesanan['id_pesanan']) ?>">
                                                                    <span class="badge bg-primary">Ubah Pengiriman</span>
                                                                </a>
                                                            <?php else : ?>
                                                                <a href="<?= base_url('admin/pesanan/input-kirim/' . $pesanan['id_pesanan']) ?>">
                                                                    <span class="badge bg-primary">Input Pengiriman</span>
                                                                </a>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php
                                                $no++;
                                            endforeach;
                                            ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div><!-- /.col-lg-12 -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div><!-- /.content -->
</div><!-- /.content-wrapper -->
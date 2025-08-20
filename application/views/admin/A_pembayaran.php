<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Konfirmasi Pembayaran</h1>
        <div>
            <a href="" data-toggle="modal" data-target="#printModal" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                    class="fas fa-download fa-sm text-white-50"></i> Generate PDF</a>
            <a href="" data-toggle="modal" data-target="#excelModal" class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm"><i
                    class="fas fa-download fa-sm text-white-50"></i> Generate Excel</a>

        </div>

    </div>
    <div class="card shadow mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary ">Listrik<span class="text-info">Ku.</span></h6>
            <a href="" class="btn btn-primary" data-toggle="modal" data-target="#penggunaanBaruModal" class="btn btn-primary btn-sm float-right">Tambah Penggunaan</a>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered " id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>no</th>
                            <th>Nama Pelanggan</th>
                            <th>Bulan</th>
                            <th>BANK</th>
                            <th>Nama Pemilik Bank</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $i = 1;
                        foreach ($pembayaran as $p) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $p['nama_pelanggan']; ?></td>
                                <td><?= $p['bulan']; ?></td>
                                <td><?= $p['bank']; ?></td>
                                <td><?= $p['nama_pengirim']; ?></td>
                                <td><img style="width: 100px;" src="<?= base_url('assets/img/uploads/') . $p['gambar']; ?>" alt=""></td>
                                <td>
                                    <div>
                                        <div class="d-flex flex-wrap">
                                            <a id="hapusBTN" type="button"
                                                class="btn btn-danger btn-sm mb-3 d-flex"
                                                data-toggle="modal"
                                                data-target="#hapusModal<?= $p['id_pembayaran']; ?>">
                                                <i class="fas fa-trash-alt"></i>
                                                <p class="ml-2" style="margin-bottom: 0;"> Hapus</p>
                                            </a>
                                        </div>
                                        <div class="d-flex flex-wrap">
                                            <a class="btn btn-primary btn-sm" href="<?= base_url('assets/img/uploads/') . $p['gambar']; ?>" target="_blank">
                                                <i class="fas fa-eye"></i> Bukti Pembayaran
                                            </a>
                                        </div>
                                    </div>
                                </td>



                            </tr>
                            <!-- Hapus Modal -->
                            <div class="modal fade" id="hapusModal<?= $p['id_pembayaran']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Siap Untuk Menghapus?</h5>
                                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">Apaa Anda Yakin Untuk Menghapus?.</div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                                            <a class="btn btn-danger" href="<?php echo site_url('admin/A_pembayaran/hapus/' . $p['id_pembayaran']); ?>">Hapus</a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
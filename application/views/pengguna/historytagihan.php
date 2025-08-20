<div class="container" style="height: 550px;">
    <h1 class="font-weight-bold text-primary">Riwayat Tagihan</h1>
    <hr>
    <div class="card bg-white">
        <table class="table table-hover text-center">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>Nama Pelanggan</th>
                    <th>No kwh</th>
                    <th>Total Penggunaan</th>
                    <th>Bulan</th>
                    <th>Total Tagihan</th>
                    <th>Status</th>
                    <!-- <th>Aksi</th> -->
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                foreach ($tagihan as $p) : ?>
                    <tr>
                        <th><?= $i++; ?></th>
                        <td><?= $p['nama_pelanggan']; ?></td>
                        <td><?= $p['nomor_kwh']; ?></td>
                        <td><?= $p['jumlah_meter']; ?></td>
                        <td><?= $p['bulan']; ?></td>
                        <td>Rp.<?= number_format($p['total_tagihan'], 0, ',', '.'); ?></td>
                        <td> <?php if ($p['status'] == 'Belum Dibayar') : ?>
                                <p class="btn btn-danger btn-sm mb-0"><?= $p['status'] ?></p>
                            <?php else : ?>
                                <p class="btn btn-success btn-sm mb-0"><?= $p['status'] ?></p>
                            <?php endif; ?>
                        </td>
                        <!-- <td>
                            <div class="col-12">
                                <button id="editBTN" type="button"
                                    class="btn btn-primary btn-sm d-flex"
                                    data-toggle="modal"
                                    data-target="#editModal">
                                    <i class="fas fa-edit"></i>
                                    <p style="margin-bottom: 0;">Edit</p>
                                </button>
                                <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <form action="<?= site_url('pelanggan/P_tagihan/historytagihan'); ?>" method="post">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Data Pelanggan</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="text" name="id_pelanggan" value="<?= $p['id_pelanggan']; ?>">
                                                    <input type="text" name="id_tagihan" value="<?= $p['id_tagihan']; ?>">
                                                    <div class="alert alert-info mb-3 " role="alert">
                                                        <h6 class="font-weight-bold mb-0">Bank BCA : 123456789</h6>
                                                        <p class="mb-0">An.ListrikKu</p>
                                                    </div>
                                                    <div class="mb-3">
                                                        <input type="text" class="form-control" id="exampleInputEmail1" name="bank" placeholder="Nama Bank Pengirim">
                                                        <?= form_error('bank', '<small class="text-danger pl-2">', '</small>'); ?>
                                                    </div>
                                                    <div class="mb-3">
                                                        <input type="text" class="form-control" id="exampleInputPassword1" name="nama" placeholder="Nama Pemilik Bank Pengirim">
                                                        <?= form_error('nama', '<small class="text-danger pl-2">', '</small>'); ?>
                                                    </div>
                                                    <div class="mb-3">
                                                        <input type="file" class="form-control form-control-user" id="gambar" name="gambar">
                                                        <?= form_error('gambar', '<small class="text-danger pl-2">', '</small>'); ?>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td> -->
                    </tr>

                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
<div class="modal fade" id="flashSuccessModal" tabindex="-1" role="dialog" aria-labelledby="flashSuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-success text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="flashSuccessModalLabel">Berhasil!</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?= $this->session->flashdata('success'); ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Flashdata Error -->
<div class="modal fade" id="flashErrorModal" tabindex="-1" role="dialog" aria-labelledby="flashErrorModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-danger text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="flashErrorModalLabel">Gagal!</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?= $this->session->flashdata('error'); ?>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        <?php if ($this->session->flashdata('success')) : ?>
            $('#flashSuccessModal').modal('show');
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')) : ?>
            $('#flashErrorModal').modal('show');
        <?php endif; ?>
    });
</script>
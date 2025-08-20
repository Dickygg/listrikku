<div class="container mt-5" style="height: 550px;">
    <?php if (empty($tagihan)) : ?>
        <div class="d-flex justify-content-center mt-5">
            <h1>Tagihan Bulan Ini belum Ada!</h1>
        </div>
    <?php else : ?>

        <div class="row g-2 mb-3">
            <div class="col-md-7">
                <div class="card text-center">
                    <?php
                    foreach ($tagihan as $t) : ?>
                        <div class="card-header bg-white d-flex justify-content-between">
                            <h5 class="font-weight-bold text-primary">Tagihan Bulan ini.</h5>
                            <?php if ($t['status'] == 'Belum Dibayar') : ?>
                                <p class="btn btn-danger btn-sm mb-0"><?= $t['status'] ?></p>
                            <?php else : ?>
                                <p class="btn btn-success btn-sm mb-0"><?= $t['status'] ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="d-flex justify-content-between">
                                    <h6 class="font-weight-bold">Tagihan Pokok :</h6>
                                    <h6 class="font-weight-bold"><?= number_format($t['tagihan_pokok'], 0, ',', '.'); ?></h6>
                                </li>
                                <hr>
                                <li class="d-flex justify-content-between">
                                    <h6 class="font-weight-bold">Biaya Admin :</h6>
                                    <h6 class="font-weight-bold"><?= number_format($t['biaya_admin'], 0, ',', '.'); ?></h6>
                                </li>
                                <hr>
                                <li class="d-flex justify-content-between">
                                    <h6 class="font-weight-bold">Total Pembayaran :</h6>
                                    <h6 class="font-weight-bold"><?= number_format($t['total_tagihan'], 0, ',', '.'); ?></h6>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer mb-0 bg-white d-flex justify-content-between">
                            <h6 class="font-weight-bold">No KWH: <?= $t['nomor_kwh']; ?></h6>
                            <h6 class="font-weight-bold">Jumlah penggunaan: <?= $t['jumlah_meter']; ?></h6>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col">
                <div class="card text-center">
                    <div class="card-header bg-white text-black mb-0">
                        <?php
                        foreach ($tagihan as $t) : ?>
                            <div>
                                <h5 class="font-weight-bold"><i class="bi bi-wallet"></i> Konfirmasi Pembayaran</h5>
                                <p class="small">Nominal Pembayaran Rp.<span class="font-weight-bold"><?= number_format($t['total_tagihan'], 0, ',', '.'); ?></span></p>
                            </div>
                            <div class="alert alert-info mb-0 " role="alert">
                                <h6 class="font-weight-bold mb-0">Bank BCA : 123456789</h6>
                                <p class="mb-0">An.ListrikKu</p>
                            </div>
                    </div>
                    <div class="card-body">
                        <h5 class="font-weight-bold"><i class="bi bi-cloud-arrow-up-fill"></i> Upload Bukti Pembayaran</h5>
                        <form action="<?= base_url('pelanggan/P_tagihan'); ?>" method="post"
                            enctype="multipart/form-data">
                            <input type="hidden" class="form-control" id="exampleInputEmail1" name="id_pelanggan" value="<?= $t['id_pelanggan']; ?>">
                            <input type="hidden" class="form-control" id="exampleInputEmail1" name="id_tagihan" value="<?= $t['id_tagihan']; ?>">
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
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                    <div class="card-footer bg-white text-black">
                        2 days ago
                    </div>
                <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>




</div>
<!-- modal Succes -->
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
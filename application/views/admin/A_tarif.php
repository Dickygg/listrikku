<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary ">Listrik<span class="text-info">Ku.</span></h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered " id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>no</th>
                                    <th>Daya</th>
                                    <th>Harga PerKWH</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($tarif as $p) : ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= $p['daya']; ?></td>
                                        <td><?= number_format($p['tarif_perkwh'], 0, ',', '.'); ?></td>
                                        <td>
                                            <div class="row aligin-items-center">
                                                <div class=" col-12" style="margin-bottom: 5px;">
                                                    <button id="hapusBTN" type="button"
                                                        class="btn btn-danger btn-sm mr-2 d-flex"
                                                        data-toggle="modal"
                                                        data-target="#hapusModal<?= $p['id_tarif']; ?>">
                                                        <i class="fas fa-trash-alt"></i>
                                                        <p style="margin-bottom: 0;">Hapus</p>
                                                    </button>
                                                </div>
                                                <div class="col-12">
                                                    <button id="editBTN" type="button"
                                                        class="btn btn-primary btn-sm d-flex"
                                                        data-toggle="modal"
                                                        data-target="#editModal"
                                                        data-id="<?= $p['id_tarif']; ?>"
                                                        data-daya="<?= $p['daya']; ?>"
                                                        data-tarif="<?= $p['tarif_perkwh']; ?>">
                                                        <i class="fas fa-edit"></i>
                                                        <p style="margin-bottom: 0;">Edit</p>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>



                                    </tr>
                                    <!-- Hapus Modal -->
                                    <div class="modal fade" id="hapusModal<?= $p['id_tarif']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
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
                                                    <a class="btn btn-danger" href="<?php echo site_url('admin/A_tarif/hapus/' . $p['id_tarif']); ?>">Hapus</a>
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
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-header bg-white text-black mb-0">
                    <div>
                        <h5 class="font-weight-bold"><i class="bi bi-archive"></i> Tambah Tarif</h5>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="font-weight-bold"><i class="bi bi-currency-dollar"></i> Masukan Data Tarif</h5>
                    <form action="<?= base_url('admin/A_tarif'); ?>" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <input type="text" class="form-control" id="exampleInputEmail1" name="daya" placeholder="Daya">
                            <?= form_error('daya', '<small class="text-danger pl-2">', '</small>'); ?>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="exampleInputPassword1" name="tarif_perkwh" placeholder="Masukan Tarif Per KWH ">
                            <?= form_error('tarif_perkwh', '<small class="text-danger pl-2">', '</small>'); ?>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- modal succes -->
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

<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= site_url('admin/A_tarif/editdata'); ?>" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data tarif</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- id_user hidden -->
                    <input type="hidden" name="id_tarif" id="edit-id-tarif">

                    <div class="form-group">
                        <label>Daya</label>
                        <input type="text" class="form-control" id="edit-daya" name="daya" placeholder="Daya tidak tersedia">
                    </div>
                    <div class="form-group">
                        <label>Tarif PerKWH</label>
                        <input type="text" class="form-control" id="tarif" name="tarif_perkwh" placeholder="Daya tidak tersedia">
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

<script>
    $(document).ready(function() {
        <?php if ($this->session->flashdata('success')) : ?>
            $('#flashSuccessModal').modal('show');
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')) : ?>
            $('#flashErrorModal').modal('show');
        <?php endif; ?>
    });

    // script Edit
    $(document).on('click', 'button[data-target="#editModal"]', function() {
        var id = $(this).data('id');
        var daya = $(this).data('daya');
        var tarif = $(this).data('tarif');

        $('#edit-id-tarif').val(id);
        $('#edit-daya').val(daya);
        $('#tarif').val(tarif);
    });
</script>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Pelanggan</h1>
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
            <a href="" class="btn btn-primary" data-toggle="modal" data-target="#pelangganBaruModal" class="btn btn-primary btn-sm float-right">Tambah pelanggan</a>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered " id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>no</th>
                            <th>Nama Pelanggan</th>
                            <th>No KWH</th>
                            <th>Alamat</th>
                            <th>WAT</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $i = 1;
                        foreach ($pelanggan as $p) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $p['nama_pelanggan']; ?></td>
                                <td><?= $p['nomor_kwh']; ?></td>
                                <td><?= $p['alamat']; ?></td>
                                <td><?php if ($p['id_tarif'] == 3): ?>
                                        <p class=" m-2 text-center">900</p>
                                    <?php else : ?>
                                        <p class=" m-2 text-center">1300</p>
                                    <?php endif; ?>
                                </td>

                                <td><?= $p['username']; ?></td>
                                <td><?= $p['email']; ?></td>
                                <td>
                                    <div class="col-12">
                                        <button id="editBTN" type="button"
                                            class="btn btn-primary btn-sm d-flex"
                                            data-toggle="modal"
                                            data-target="#editModal"
                                            data-id="<?= $p['id_pelanggan']; ?>"
                                            data-nama="<?= $p['nama_pelanggan']; ?>"
                                            data-tarif="<?= $p['id_tarif']; ?>"
                                            data-alamat="<?= $p['alamat']; ?>">
                                            <i class="fas fa-edit"></i>
                                            <p style="margin-bottom: 0;">Edit</p>
                                        </button>
                                    </div>
            </div>
            </td>



            </tr>
            <!-- Hapus Modal -->
            <div class="modal fade" id="hapusModal<?= $p['id_pelanggan']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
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
                            <a class="btn btn-danger" href="<?php echo site_url('admin/A_pelanggan/hapus/' . $p['id_pelanggan']); ?>">Hapus</a>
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
<!-- modal tambah pengguna -->
<div class="modal fade" id="pelangganBaruModal" tabindex="-1"
    role="dialog" aria-labelledby="pelangganBaruModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"
                    id="pelangganbaruModalLabel">Tambah Pelanggan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('admin/A_pelanggan'); ?>" method="post"
                enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <select type="text" class="form-control form-control-user" id="tarif" name="tarif">
                            <option value="">Pilih Kategori</option>
                            <?php
                            foreach ($tarif as $k) { ?>
                                <option value="<?= $k['id_tarif'] ?>"><?= $k['daya'] ?></option>
                            <?php } ?>
                        </select>
                        <?= form_error('tarif', '<small class="text-danger pl-2">', '</small>'); ?>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="nama_pelanggan" name="nama_pelanggan"
                            placeholder="Nama Pelanggan">
                        <?= form_error('nama_pelanggan', '<small class="text-danger pl-2">', '</small>'); ?>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="no_kwh" name="no_kwh"
                            placeholder="No KWH">
                        <?= form_error('no_kwh', '<small class="text-danger pl-2">', '</small>'); ?>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="alamat" name="alamat"
                            placeholder="alamat">
                        <?= form_error('alamat', '<small class="text-danger pl-2">', '</small>'); ?>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="email" name="email"
                            placeholder="Email">
                        <?= form_error('email', '<small class="text-danger pl-2">', '</small>'); ?>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="username" name="username"
                            placeholder="Username">
                        <?= form_error('username', '<small class="text-danger pl-2">', '</small>'); ?>
                    </div>
                    <div class="form-group">
                        <input type="password" class="form-control form-control-user" id="password" name="password"
                            placeholder="Password">
                        <?= form_error('password', '<small class="text-danger pl-2">', '</small>'); ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-ban"></i> Close</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- edit -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= site_url('admin/A_pelanggan/editdata'); ?>" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Pelanggan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- id_user hidden -->
                    <input type="hidden" name="id_pelanggan" id="edit-id-pelanggan">

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" class="form-control" id="edit-nama" name="nama" readonly placeholder="Nama tidak tersedia">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" class="form-control" id="edit-alamat" name="alamat" placeholder="Nama tidak tersedia">
                    </div>

                    <div class="form-group">
                        <label>WATT</label>
                        <select name="id_tarif" id="id_tarif" class="form-control">
                            <option value="3">900</option>
                            <option value="4">1300</option>
                        </select>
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
        <?php if (validation_errors()) : ?>
            $('#pelangganBaruModal').modal('show');
        <?php endif; ?>
    });
</script>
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
        var nama = $(this).data('nama');
        var tarif = $(this).data('tarif');
        var alamat = $(this).data('alamat');

        $('#edit-id-pelanggan').val(id);
        $('#edit-nama').prop('readonly', false).val(nama).prop('readonly', true);
        $('#id_tarif').val(tarif);
        $('#edit-alamat').val(alamat);
    });
</script>
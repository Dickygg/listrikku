<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Penggunaan Listrik</h1>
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
                            <th>Tahun</th>
                            <th>WAT</th>
                            <th>Meter Awal</th>
                            <th>Meter Akhir</th>
                            <th>Total Penggunaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $i = 1;
                        foreach ($penggunaan as $p) : ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $p['nama_pelanggan']; ?></td>
                                <td><?= $p['bulan']; ?></td>
                                <td><?= $p['tahun']; ?></td>
                                <td><?php if ($p['id_tarif'] == 3): ?>
                                        <p class=" m-2 text-center">900</p>
                                    <?php else : ?>
                                        <p class=" m-2 text-center">1300</p>
                                    <?php endif; ?>
                                </td>

                                <td><?= $p['meter_awal']; ?></td>
                                <td><?= $p['meter_akhir']; ?></td>
                                <td><?= $p['total_meter']; ?></td>
                                <td>
                                    <div class="row aligin-items-center">
                                        <div class=" col-12" style="margin-bottom: 5px;">
                                            <button id="hapusBTN" type="button"
                                                class="btn btn-danger btn-sm mr-2 d-flex"
                                                data-toggle="modal"
                                                data-target="#hapusModal<?= $p['id_penggunaan']; ?>">
                                                <i class="fas fa-trash-alt"></i>
                                                <p style="margin-bottom: 0;">Hapus</p>
                                            </button>
                                        </div>
                                    </div>
                                </td>



                            </tr>
                            <!-- Hapus Modal -->
                            <div class="modal fade" id="hapusModal<?= $p['id_penggunaan']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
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
                                            <a class="btn btn-danger" href="<?php echo site_url('admin/A_penggunaan/hapus/' . $p['id_penggunaan']); ?>">Hapus</a>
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
<div class="modal fade" id="penggunaanBaruModal" tabindex="-1"
    role="dialog" aria-labelledby="penggunaanBaruModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"
                    id="penggunaanbaruModalLabel">Tambah penggunaan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('admin/A_penggunaan'); ?>" method="post"
                enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <select type="text" class="form-control form-control-user" id="id_pelanggan" name="id_pelanggan">
                            <option value="">Pilih Pelanggan</option>
                            <?php
                            foreach ($pelanggan as $k) { ?>
                                <option value="<?= $k['id_pelanggan'] ?>"><?= $k['nama_pelanggan'] ?></option>
                            <?php } ?>
                        </select>
                        <?= form_error('tarif', '<small class="text-danger pl-2">', '</small>'); ?>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="tahun" name="tahun"
                            placeholder="Tahun">
                        <?= form_error('tahun', '<small class="text-danger pl-2">', '</small>'); ?>
                    </div>
                    <div class="form-group">
                        <select type="text" class="form-control form-control-user" id="bulan" name="bulan">
                            <option value="">Pilih Bulan</option>
                            <option value="Jan">January</option>
                            <option value="Feb">Febuary</option>
                            <option value="Mar">Maret</option>
                            <option value="Apr">April</option>
                            <option value="May">May</option>
                            <option value="Jun">June</option>
                            <option value="Jul">July</option>
                            <option value="Aug">August</option>
                            <option value="Sep">September</option>
                            <option value="Oct">October</option>
                            <option value="Nov">November</option>
                            <option value="Dec">December</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="meter_awal" name="meter_awal"
                            placeholder="Meter Awal">
                        <?= form_error('meter_awal', '<small class="text-danger pl-2">', '</small>'); ?>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" id="meter_akhir" name="meter_akhir"
                            placeholder="Meter akhir">
                        <?= form_error('meter_akhir', '<small class="text-danger pl-2">', '</small>'); ?>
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
<script>
    $(document).ready(function() {
        <?php if (validation_errors()) : ?>
            $('#penggunaanBaruModal').modal('show');
        <?php endif; ?>
    });

    $(document).ready(function() {
        <?php if ($this->session->flashdata('success')) : ?>
            $('#flashSuccessModal').modal('show');
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')) : ?>
            $('#flashErrorModal').modal('show');
        <?php endif; ?>
    });
</script>
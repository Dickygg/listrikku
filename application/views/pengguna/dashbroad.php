<div class="container-fluid">
    <!-- jumbotron Start -->
    <div class="jumbotron mt-2 bg-cover text-white"
        style="background-image: linear-gradient(to bottom, rgba(54, 118, 96, 0.6) 0%,rgba(0,0,0,0.6) 100%)">
        <div class="container">
            <h1 class="display-4 font-extrabold">Bayar Tagihan Lebih Mudah!</h1>
            <p class="lead">“Aplikasi ListrikKu adalah sistem berbasis website yang dirancang khusus untuk mempermudah pelanggan dalam mengelola dan membayar tagihan listrik pascabayar. Melalui platform ini, pelanggan dapat melihat rincian tagihan, histori pembayran listrik, serta melakukan konfirmasi pembayaran dengan mudah dan cepat.”</p>
            <hr class="my-4">
            <p>ListrikKu hadir untuk memberikan kemudahan dalam proses pencatatan penggunaan listrik, transparansi biaya, dan kecepatan dalam pelayanan pembayaran. Dengan sistem ini, pelanggan tidak perlu lagi repot datang langsung—cukup akses dari rumah dan semua data tersaji lengkap. </p>
            <p><a class="btn btn-primary btn-lg" href="<?= base_url('pelanggan/P_tagihan'); ?>" role="button">Lihat Tagihan Anda! &raquo;</a>
            </p>
        </div>
    </div>
    <!-- jumbotron end -->

    <!-- info start -->
    <!-- <div class="row g-3 mr-2 ml-2">
        <div class="col-md-5">
            <?php foreach ($tarif as $t) : ?>
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="font-weight-bold">Informasi KWH</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-5 mt-4">
                            <h3><i class="bi bi-lightning-fill"></i></h3>
                            <h5 class="font-weight-bold mt-2"><?= $t['nomor_kwh'] ?></h5>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h6 class="font-weight-bold mt-2">Daya : <?= $t['daya']; ?></h6>
                            <h6 class="font-weight-bold mt-2">Tarif : Rp.<?= number_format($t['tarif_perkwh'], 0, ',', '.') ?></h6>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
        </div>
        <div class="col">
            <div class="row gx-3">
                <div class="col-md-6  mb-3">
                    <div class="card border-left-primary shadow h-100 py-2 bg-light">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-md font-weight-bold text-primary text-uppercase mb-1">Jumlah Pelanggan</div>
                                    <div class="h1 mb-0 font-weight-bold text-dark">3
                                    </div>
                                    <div class="col-auto">
                                        <a href="<?= base_url('user/anggota'); ?>"><i
                                                class="fas fa-users fa-3x text-secondary"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6  mb-3">
                    <div class="card border-left-primary shadow h-100 py-2 bg-light">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-md font-weight-bold text-primary text-uppercase mb-1">Jumlah Pelanggan</div>
                                    <div class="h1 mb-0 font-weight-bold text-dark">3
                                    </div>
                                    <div class="col-auto">
                                        <a href="<?= base_url('user/anggota'); ?>"><i
                                                class="fas fa-users fa-3x text-secondary"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6  mb-3">
                    <div class="card border-left-primary shadow h-100 py-2 bg-light">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-md font-weight-bold text-primary text-uppercase mb-1">Jumlah Pelanggan</div>
                                    <div class="h1 mb-0 font-weight-bold text-dark">3
                                    </div>
                                    <div class="col-auto">
                                        <a href="<?= base_url('user/anggota'); ?>"><i
                                                class="fas fa-users fa-3x text-secondary"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- info end -->
</div>
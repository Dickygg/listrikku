<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4 ">

                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-0 text-hijaumuda font-weight-bold">Selamat Datang, <?= $user['username']; ?>!</p>
                        <p><?= date('l-F-Y'); ?></p>
                    </div>
                    <img style="height: 100px" src="<?= base_url('assets/img/undraw_posting_photo.svg') ?>" alt="">
                </div>
            </div>
        </div>
    </div>
    <div class="jumbotron mt-2 bg-cover text-white"
        style="background-image: linear-gradient(to bottom, rgba(54, 118, 96, 0.6) 0%,rgba(0,0,0,0.6) 100%)">
        <div class="container">
            <h1 class="display-4 font-extrabold">Membuat Tagihan Lebih Mudah!</h1>
            <p class="lead">“Aplikasi ListrikKu adalah sistem berbasis website yang dirancang khusus untuk mempermudah pelanggan dalam mengelola dan membayar tagihan listrik pascabayar. Melalui platform ini, pelanggan dapat melihat rincian tagihan, histori pembayran listrik, serta melakukan konfirmasi pembayaran dengan mudah dan cepat.”</p>
            <hr class="my-4">
            <p>ListrikKu hadir untuk memberikan kemudahan dalam proses pencatatan penggunaan listrik, transparansi biaya, dan kecepatan dalam pelayanan pembayaran. Dengan sistem ini, pelanggan tidak perlu lagi repot datang langsung—cukup akses dari rumah dan semua data tersaji lengkap. </p>
            <p><a class="btn btn-primary btn-lg" href="<?= base_url('admin/A_tagihan'); ?>" role="button">Lihat Data Tagihan&raquo;</a>
            </p>
        </div>
    </div>
    <!-- row card-->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2 bg-light">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-md font-weight-bold text-primary text-uppercase mb-1">Jumlah Pelanggan</div>
                            <div class="h1 mb-0 font-weight-bold text-dark"><?=
                                                                            $this->usersM->get_user_Where(['id_level' => 1])->num_rows();
                                                                            ?></div>
                        </div>
                        <div class="col-auto">
                            <a href="<?= base_url('user/anggota'); ?>"><i
                                    class="fas fa-users fa-3x text-secondary"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2 bg-light">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-md font-weight-bold text-info text-uppercase mb-1">Tagihan Belum Bayar</div>
                            <div class="h1 mb-0 font-weight-bold text-dark"><?=
                                                                            $this->tagihanM->get_tagihanWhere(['status' => 'Belum Dibayar'])->num_rows();
                                                                            ?></div>
                        </div>
                        <div class="col-auto">
                            <a href="<?= base_url('user/anggota'); ?>"><i
                                    class="bi bi-currency-dollar fa-3x text-secondary"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
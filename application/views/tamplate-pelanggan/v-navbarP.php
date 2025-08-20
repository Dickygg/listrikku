<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm mb-3">
    <div class="container-fluid">
        <a class="navbar-brand font-weight-bold" href="<?= base_url('pelanggan/P_dashbroad') ?>"><i class="bi bi-lightning-charge-fill"></i>Listrik<span class="text-info">Ku</span></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarPelanggan"
            aria-controls="navbarPelanggan" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarPelanggan">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('pelanggan/P_dashbroad') ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('pelanggan/P_tagihan') ?>">Tagihan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('pelanggan/P_tagihan/historytagihan') ?>">History Tagihan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('pelanggan/P_pembayaran') ?>">Pembayaran</a>
                </li>
                <li class="nav-item dropdown arrow">
                    <a class="nav-link dropdown-toggle" href="#"
                        id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="mr-2 d-lg-inline text-info medium">Hallo, <?= $user['username']; ?>!</span>
                    </a>
                    <!-- Dropdown - User Information -->
                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="<?=
                                                        base_url('admin/profile'); ?>">
                            <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                            Profile Saya
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?=
                                                        base_url('Auth/logout'); ?>" data-toggle="modal" data-target="#logoutModal">
                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                            Logout
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- Sidebar -->
<ul class="navbar-nav bg-hijautua sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon">
            <i class="bi bi-lightning-charge-fill"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Listrik<span class="text-info">Ku</span></div>
    </a>
    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Looping Menu-->
    <!-- Heading -->
    <div class="sidebar-heading">
        Home
    </div>
    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <!-- Nav Item - Dashboard -->
    <li class="nav-item">
        <a class="nav-link pb-0" href="<?=
                                        base_url('admin/A_dashbroad'); ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span></a>
    </li>
    <hr class="sidebar-divider mt-3">
    <!-- Heading -->
    <div class="sidebar-heading">
        User
    </div>
    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <!-- Nav Item - Dashboard -->
    <li class="nav-item">
        <a class="nav-link pb-0" href="<?=
                                        base_url('admin/A_pelanggan'); ?>">
            <i class="fas fa-users"></i>
            <span>Pelanggan</span></a>
    </li>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider mt-3">
    <!-- Heading -->
    <div class="sidebar-heading">
        Listrik
    </div>
    <li class="nav-item active">
    <li class="nav-item">
        <a class="nav-link pb-0" href="<?=
                                        base_url('admin/A_penggunaan'); ?>">
            <i class="bi bi-lightning-fill"></i>
            <span>Penggunaan</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link pb-0" href="<?=
                                        base_url('admin/A_tarif'); ?>">
            <i class="bi bi-tag-fill"></i>
            <span>Tarif</span></a>
    </li>
    <hr class="sidebar-divider mt-3">
    <div class="sidebar-heading">
        Transaksi
    </div>
    <li class="nav-item">
        <a class="nav-link pb-0" href="<?=
                                        base_url('admin/A_tagihan'); ?>">
            <i class="bi bi-currency-dollar"></i>
            <span>Tagihan</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link pb-0" href="<?=
                                        base_url('admin/A_pembayaran'); ?>">
            <i class="bi bi-cloud-arrow-up-fill"></i>
            <span>Konfrimasi Pembayaran</span></a>
    </li>
    </li>
    <hr class="sidebar-divider mt-3">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0"
            id="sidebarToggle"></button>
    </div>
</ul>
<!-- End of Sidebar -- >
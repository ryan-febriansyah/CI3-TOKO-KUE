<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon">
          <i class="fas fa-warehouse"></i>
        </div>
        <div class="sidebar-brand-text mx-3">ADMIN</div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Tables -->
      <li class="nav-item">
        <a class="nav-link" href="<?= base_url('admin/Dataproduk'); ?>">
          <i class="fas fa-file-invoice-dollar"></i>
          <span>DATA PRODUK</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="<?= base_url('admin/Invoice'); ?>">
          <i class="fas fa-table"></i>
          <span>INVOICES</span></a>
      </li>
      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>
    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>

          <!-- Topbar Search -->
          <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search" method="post" action="<?php echo base_url('admin/Dataproduk/cari'); ?>">
            <div class="input-group">
              <?= form_open('admin/Dataproduk/cari/'); ?>
              <input type="text" class="form-control bg-light border-0 small" placeholder="Cari Kue" name="keyword">
              <div class="input-group-append">
                <button class="btn btn-primary" type="submit">
                  <i class="fas fa-search fa-sm"></i>
                </button>
                <?= form_close(); ?>
              </div>
            </div>
          </form>
          <div class="navbar">
            <ul class="navbar-nav ml-auto">
              <ul class="na navbar-nav navbar-right">
                <?php if ($this->session->userdata('username')) { ?>
                  <li>
                    <div class="mr-3">Hallo, <?= $this->session->userdata('username') ?></div>
                  </li>
                  <li><?= anchor('Auth/logout', '<div class="btn btn-sm btn-danger">Logout</div>'); ?></li>
                <?php } else { ?>
                  <li><?= anchor('Auth/logout', '<div class="btn btn-sm btn-success">Login</div>'); ?></li>
                <?php } ?>
              </ul>
              <div class="topbar-divider d-none d-sm-block"></div>
            </ul>
          </div>

        </nav>
        <!-- End of Topbar -->
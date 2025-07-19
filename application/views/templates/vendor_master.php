<!DOCTYPE html>
<html lang="en">
<?php $this->load->view('templates/includes/header') ?>

<body>
    <!-- Begin page -->
    <div id="wrapper">
        
        <!-- Topbar Start -->
        <div class="navbar-custom">
            <ul class="list-unstyled topnav-menu float-right mb-0">
                <li class="dropdown notification-list">
                    <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <?php if ($this->App->aplikasi()['image']): ?>
                        <div class="member-avatar avatar-xl mx-auto d-block">
                            <img src="<?= base_url('image/') ?>profileuser/<?php echo $this->App->aplikasi()['image']; ?>" class="rounded-circle img-thumbnail" alt="profile-image">
                        </div>
                        <?php else: ?>
                        <div class="member-avatar avatar-xl mx-auto d-block">
                            <img src="<?= base_url('image/') ?>profileuser/default/avatar-2.png" class="rounded-circle img-thumbnail" alt="profile-image">
                        </div>   
                        <?php endif ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Selamat Datang Vendor!</h6>
                        </div>

                        <a href="<?php echo base_url() ?>vendor_tender/profile" class="dropdown-item notify-item">
                            <i class="fe-user"></i>
                            <strong><?php 
                                if (strlen($this->App->aplikasi()['nama']) > 14) {
                                    echo "******";
                                } else {
                                    echo $this->App->aplikasi()['nama'];
                                } 
                            ?></strong>
                        </a>

                        <a href="<?php echo base_url() ?>vendor_tender/profile" class="dropdown-item notify-item">
                            <i class="fe-settings"></i>
                            <span>Profile Settings</span>
                        </a>

                        <a href="<?php echo base_url() ?>vendor_spk" class="dropdown-item notify-item">
                            <i class="fe-file-text"></i>
                            <span>SPK - Surat Perintah Kerja</span>
                        </a>

                        <div class="dropdown-divider"></div>

                        <a href="<?= base_url('auth/logout') ?>" class="dropdown-item notify-item">
                            <i class="fe-log-out"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </li>
            </ul>

            <!-- LOGO -->
            <div class="logo-box">
                <a href="<?php echo site_url() ?>vendor_tender" class="logo text-center">
                    <span class="logo-lg">
                        <img src="<?= base_url('templates/') ?>assets/images/logo-white.png" alt="" height="38">
                    </span>
                    <span class="logo-sm">
                        <img src="<?= base_url('templates/') ?>assets/images/logo-sm1.png" alt="" height="15">
                    </span>
                </a>
            </div>

            <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
                <li>
                    <button class="button-menu-mobile waves-effect waves-light">
                        <i class="fe-menu"></i>
                    </button>
                </li>
            </ul>
        </div>
        <!-- end Topbar -->

        
        <?php $this->load->view('templates/includes/sidebar') ?>
        
        <?php echo $contents ?>

    </div>
    <!-- END wrapper -->

    <?php $this->load->view('templates/includes/footer') ?>

</body>
</html>
<!DOCTYPE html>
<html>

<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8" />
    <title>Ceisa 4.0</title>

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url() ?>assets\vendors\images\apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url() ?>assets\vendors\images\favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url() ?>assets\vendors\images\favicon-16x16.png" />

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />

    <!-- Google Font -->
    <!-- <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" /> -->
    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets\vendors\styles\core.css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets\vendors\styles\icon-font.min.css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets\vendors\styles\style.css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets\src\plugins\datatables\css\dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets\src\plugins\datatables\css\responsive.bootstrap4.min.css" />

    <?php if (isset($vendor_css)) : ?> <!-- Dymamic page loaded js -->
        <?php foreach ($vendor_css as $vcs) : ?>
            <link rel="stylesheet" type="text/css" href="<?= base_url($vcs) ?>">
        <?php endforeach; ?>
    <?php endif; ?>

</head>

<body>
    <div class="pre-loader">
        <div class="pre-loader-box">
            <div class="loader-logo">
                <img src="<?= base_url('assets') ?>/vendors/images/deskapp-logo.png" alt="" />
            </div>
            <div class="loader-progress" id="progress_div">
                <div class="bar" id="bar1"></div>
            </div>
            <div class="percent" id="percent1">0%</div>
            <div class="loading-text">Loading...</div>
        </div>
    </div>

    <?php $this->load->view('template/header.php') ?>
    <?php $this->load->view('template/right-sidebar.php') ?>

    <div class="left-side-bar">
        <div class="brand-logo">
            <a href="">
                <img src="<?= base_url('assets') ?>/vendors/images/deskapp-logo.png" alt="" class="dark-logo" />
                <img src="<?= base_url('assets') ?>/vendors/images/deskapp-logo-white.png" alt="" class="light-logo" />
            </a>
            <div class="close-sidebar" data-toggle="left-sidebar-close">
                <i class="ion-close-round"></i>
            </div>
        </div>
        <div class="menu-block customscroll">
            <?php $this->load->view('template/sidebar.php') ?>
        </div>
    </div>
    <div class="mobile-menu-overlay"></div>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="page-header">
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="title">
                                <h4><?= $title ?></h4>
                            </div>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <?= $label[0] ?>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">
                                        <?= $label[1] ?>
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <?php $this->load->view($content) ?>
            </div>
            <div class="footer-wrap pd-20 mb-20 card-box">
                <a href="mailto: sysdev@megamarinepride.com">Info Ceisa 4.0</a>
            </div>
        </div>
    </div>
    <!-- welcome modal end -->
    <script>
        var base_url = '<?= base_url() ?>';

        function notifikasi(type, value) {
            if (type == 'error') {
                var titles = 'Oops...';
            } else {
                var titles = 'Success!';
            }

            swal({
                type: type,
                title: titles,
                text: value,
                showConfirmButton: false,
                timer: 2000
            })
        }
    </script>
    <!-- js -->
    <script src="<?= base_url('assets') ?>/vendors/scripts/core.js"></script>
    <script src="<?= base_url('assets') ?>/vendors/scripts/script.min.js"></script>
    <script src="<?= base_url('assets') ?>/vendors/scripts/process.js"></script>
    <script src="<?= base_url('assets') ?>/vendors/scripts/layout-settings.js"></script>
    <!-- add sweet alert js & css in footer -->
    <script src="<?= base_url('assets/') ?>src/plugins/sweetalert2/sweetalert2.all.js"></script>
    <script src="<?= base_url('assets/') ?>src/plugins/sweetalert2/sweet-alert.init.js"></script>
    <!-- buttons for Export datatable -->
    <script src="<?= base_url('assets/') ?>src/plugins/datatables/js/jquery.dataTables.min.js"></script>
    <script src="<?= base_url('assets/') ?>src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?= base_url('assets/') ?>src/plugins/datatables/js/dataTables.responsive.min.js"></script>
    <script src="<?= base_url('assets/') ?>src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
    <script src="<?= base_url('assets/') ?>src/plugins/datatables/js/dataTables.buttons.min.js"></script>
    <script src="<?= base_url('assets/') ?>src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
    <script src="<?= base_url('assets/') ?>src/plugins/datatables/js/buttons.print.min.js"></script>
    <script src="<?= base_url('assets/') ?>src/plugins/datatables/js/buttons.html5.min.js"></script>
    <script src="<?= base_url('assets/') ?>src/plugins/datatables/js/buttons.flash.min.js"></script>
    <script src="<?= base_url('assets/') ?>src/plugins/datatables/js/pdfmake.min.js"></script>
    <script src="<?= base_url('assets/') ?>src/plugins/datatables/js/vfs_fonts.js"></script>
    <?php if (isset($vendor_js)) : ?>
        <!-- Dymamic page loaded js -->
        <?php foreach ($vendor_js as $vjs) : ?>
            <script src="<?= base_url($vjs) . "?rndstr=" . date("YmdHis") ?>" type="text/javascript"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>

</html>
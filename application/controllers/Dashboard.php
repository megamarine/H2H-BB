<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        auth(true);
    }

    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'sidebar' => 'dashboard',
            'label' => ['Home', 'Dashboard'],
            'content' => 'dashboard/dashboard.php',
            'vendor_css' => [],
            'vendor_js' => [
                'assets/src/plugins/apexcharts/apexcharts.min.js',
                'assets/src/plugins/datatables/js/jquery.dataTables.min.js',
                'assets/src/plugins/datatables/js/dataTables.bootstrap4.min.js',
                'assets/src/plugins/datatables/js/dataTables.responsive.min.js',
                'assets/src/plugins/datatables/js/responsive.bootstrap4.min.js',
                'assets/vendors/scripts/dashboard.js'
            ]
        ];
        $this->load->view('apps', $data);
    }
}

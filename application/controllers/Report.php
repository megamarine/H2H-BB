<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Report extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        auth(true);
    }

    public function index()
    {
        $this->load->model('m_codeigniter');
        $data = [
            'title'         => 'Report Excell',
            'sidebar'       => 'report',
            'label'         => ['Home', 'Report Excell'],
            'content'       => access(4) ? 'report/index.php' : '403.php',
            'vendor_js'     => [
                'assets/js/report.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    function exportExcell()
    {
        $post = $this->input->post();
        echo json_encode($post);
    }
}

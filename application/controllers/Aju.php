<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Aju extends CI_Controller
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
            'title'         => 'Master Nomor Aju',
            'sidebar'       => 'aju',
            'label'         => ['Settings', 'Nomor Aju'],
            'content'       => access(3.1) ? 'aju/index.php' : '403.php',
            'vendor_js'     => [
                'assets/js/aju.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    public function tableAju()
    {
        $this->load->model('m_codeigniter');
        $data['list'] = $this->m_codeigniter->get('nomor_aju')->result();

        $output = $this->load->view('aju/table-aju', $data, true);
        echo json_encode($output);
    }

    public function dataUpdateAju()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $data['update'] = $this->m_codeigniter->get_where('nomor_aju', ['ID' => $id])->row();

        $output = $this->load->view('aju/update-aju', $data, true);
        echo json_encode($output);
    }

    public function updateAju()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'LAST_NUMBER' => $post['lastNumber'],
        ];
        $update = $this->m_codeigniter->update('nomor_aju', $data, ['ID' => $post['id']]);

        if ($update) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Update Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Update',
            ];
        }

        echo json_encode($output);
    }
}

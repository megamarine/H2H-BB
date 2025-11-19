<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ref_jenistpb extends CI_Controller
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
            'title'         => 'Referensi Jenis TPB',
            'sidebar'       => 'ref_jenistpb',
            'label'         => ['Referensi', 'Jenis TPB'],
            'content'       =>  access(2.2) ? 'ref-jenistpb/index.php' : '403.php',
            'vendor_js'     => [
                'assets/js/ref_jenistpb.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    public function tableJenistpb()
    {
        $this->load->model('m_codeigniter');
        $data['list'] = $this->m_codeigniter->get('referensi_jenis_tpb')->result();

        $output = $this->load->view('ref-jenistpb/table-jenistpb', $data, true);
        echo json_encode($output);
    }

    public function addJenistpb()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_JENIS_TPB' => $post['kodeJenistpb'],
            'URAIAN_JENIS_TPB' => strtoupper($post['uraianJenistpb']),
        ];
        $insert = $this->m_codeigniter->insert('referensi_jenis_tpb', $data);

        if ($insert) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Tambahkan',
            ];
        }

        echo json_encode($output);
    }

    public function dataUpdateJenistpb()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $data['update'] = $this->m_codeigniter->get_where('referensi_jenis_tpb', ['ID' => $id])->row();

        $output = $this->load->view('ref-jenistpb/update-jenistpb', $data, true);
        echo json_encode($output);
    }

    public function updateJenistpb()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_JENIS_TPB' => $post['kodeJenistpb'],
            'URAIAN_JENIS_TPB' => strtoupper($post['uraianJenistpb']),
        ];

        $update = $this->m_codeigniter->update('referensi_jenis_tpb', $data, ['ID' => $post['id']]);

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

    public function deleteJenistpb()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $delete = $this->m_codeigniter->delete('referensi_jenis_tpb', ['ID' => $id]);

        if ($delete) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Delete Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Delete',
            ];
        }

        echo json_encode($output);
    }
}

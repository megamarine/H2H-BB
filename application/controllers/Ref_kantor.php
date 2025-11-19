<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ref_kantor extends CI_Controller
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
            'title'         => 'Referensi Kantor Pabean',
            'sidebar'       => 'ref_kantor',
            'label'         => ['Referensi', 'Kantor Pabean'],
            'content'       => access(2.1) ? 'ref-kantor/index.php' : '403.php',
            'vendor_js'     => [
                'assets/js/ref_kantor.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    public function tableKantor()
    {
        $this->load->model('m_codeigniter');
        $data['list'] = $this->m_codeigniter->get('referensi_kantor_pabean')->result();

        $output = $this->load->view('ref-kantor/table-kantor', $data, true);
        echo json_encode($output);
    }

    public function addKantor()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_KANTOR' => $post['kodeKantor'],
            'URAIAN_KANTOR' => strtoupper($post['uraianKantor']),
        ];
        $insert = $this->m_codeigniter->insert('referensi_kantor_pabean', $data);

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

    public function dataUpdateKantor()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $data['update'] = $this->m_codeigniter->get_where('referensi_kantor_pabean', ['ID' => $id])->row();

        $output = $this->load->view('ref-kantor/update-kantor', $data, true);
        echo json_encode($output);
    }

    public function updateKantor()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_KANTOR' => $post['kodeKantor'],
            'URAIAN_KANTOR' => strtoupper($post['uraianKantor']),
        ];

        $update = $this->m_codeigniter->update('referensi_kantor_pabean', $data, ['ID' => $post['id']]);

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

    public function deleteKantor()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $delete = $this->m_codeigniter->delete('referensi_kantor_pabean', ['ID' => $id]);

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

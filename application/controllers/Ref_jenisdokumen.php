<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ref_jenisdokumen extends CI_Controller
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
            'title'         => 'Referensi Jenis Dokumen',
            'sidebar'       => 'ref_jenisdokumen',
            'label'         => ['Referensi', 'Jenis Dokumen'],
            'content'       => access(2.3) ? 'ref-jenisdokumen/index.php' : '403.php',
            'vendor_js'     => [
                'assets/js/ref_jenisdokumen.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    public function tableJenisdokumen()
    {
        $this->load->model('m_codeigniter');
        $data['list'] = $this->m_codeigniter->get('referensi_dokumen')->result();

        $output = $this->load->view('ref-jenisdokumen/table-jenisdokumen', $data, true);
        echo json_encode($output);
    }

    public function addJenisdokumen()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_DOKUMEN' => $post['kodeDokumen'],
            'URAIAN_DOKUMEN' => strtoupper($post['uraianDokumen']),
        ];
        $insert = $this->m_codeigniter->insert('referensi_dokumen', $data);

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

    public function dataUpdateJenisdokumen()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $data['update'] = $this->m_codeigniter->get_where('referensi_dokumen', ['ID' => $id])->row();

        $output = $this->load->view('ref-jenisdokumen/update-jenisdokumen', $data, true);
        echo json_encode($output);
    }

    public function updateJenisdokumen()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_DOKUMEN' => $post['kodeDokumen'],
            'URAIAN_DOKUMEN' => strtoupper($post['uraianDokumen']),
        ];

        $update = $this->m_codeigniter->update('referensi_dokumen', $data, ['ID' => $post['id']]);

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

    public function deleteJenisdokumen()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $delete = $this->m_codeigniter->delete('referensi_dokumen', ['ID' => $id]);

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

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ref_tujuanpengiriman extends CI_Controller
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
            'title'         => 'Referensi Tujuan Pengiriman',
            'sidebar'       => 'ref_tujuanpengiriman',
            'label'         => ['Referensi', 'Tujuan Pengiriman'],
            'content'       => access(2.4) ? 'ref-tujuanpengiriman/index.php' : '403.php',
            'vendor_js'     => [
                'assets/js/ref_tujuanpengiriman.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    public function tableTujuanPengiriman()
    {
        $this->load->model('m_codeigniter');
        $data['list'] = $this->m_codeigniter->get('referensi_tujuan_pengiriman')->result();

        $output = $this->load->view('ref-tujuanpengiriman/table-tujuanpengiriman', $data, true);
        echo json_encode($output);
    }

    public function addTujuanPengiriman()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_DOKUMEN' => $post['kodeDokumen'],
            'KODE_TUJUAN_PENGIRIMAN' => $post['kodeTujuanPengiriman'],
            'URAIAN_TUJUAN_PENGIRIMAN' => strtoupper($post['uraianTujuanPengiriman']),
        ];
        $insert = $this->m_codeigniter->insert('referensi_tujuan_pengiriman', $data);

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

    public function dataUpdateTujuanPengiriman()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $data['update'] = $this->m_codeigniter->get_where('referensi_tujuan_pengiriman', ['ID' => $id])->row();

        $output = $this->load->view('ref-tujuanpengiriman/update-tujuanpengiriman', $data, true);
        echo json_encode($output);
    }

    public function updateTujuanPengiriman()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_DOKUMEN' => $post['kodeDokumen'],
            'KODE_TUJUAN_PENGIRIMAN' => $post['kodeTujuanPengiriman'],
            'URAIAN_TUJUAN_PENGIRIMAN' => strtoupper($post['uraianTujuanPengiriman']),
        ];

        $update = $this->m_codeigniter->update('referensi_tujuan_pengiriman', $data, ['ID' => $post['id']]);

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

    public function deleteTujuanPengiriman()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $delete = $this->m_codeigniter->delete('referensi_tujuan_pengiriman', ['ID' => $id]);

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

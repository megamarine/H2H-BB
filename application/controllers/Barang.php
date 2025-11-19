<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang extends CI_Controller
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
            'title'         => 'Master Barang',
            'sidebar'       => 'barang',
            'label'         => ['Settings', 'Barang'],
            'content'       => access(3.4) ? 'barang/index.php' : '403.php',
            'vendor_js'     => [
                'assets/js/barang.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    public function tableBarang()
    {
        $this->load->model('m_codeigniter');
        $data['list'] = $this->m_codeigniter->get('barang')->result();

        $output = $this->load->view('barang/table-barang', $data, true);
        echo json_encode($output);
    }

    public function addBarang()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_BARANG' => strtoupper($post['kode_barang']),
            'KODE_HS' => strtoupper($post['kode_hs']),
            'NAMA_BARANG' => strtoupper($post['nama_barang']),
            'SPESIFIKASI_BARANG' => strtoupper($post['spesifikasi_barang']),
        ];

        $insert = $this->m_codeigniter->insert('barang', $data);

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

    public function dataUpdateBarang()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $data['update'] = $this->m_codeigniter->get_where('barang', ['ID' => $id])->row();

        $output = $this->load->view('barang/update-barang', $data, true);
        echo json_encode($output);
    }

    public function updateBarang()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_BARANG' => strtoupper($post['kode_barang']),
            'KODE_HS' => strtoupper($post['kode_hs']),
            'NAMA_BARANG' => strtoupper($post['nama_barang']),
            'SPESIFIKASI_BARANG' => strtoupper($post['spesifikasi_barang']),
        ];
        $update = $this->m_codeigniter->update('barang', $data, ['ID' => $post['id']]);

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

    public function deleteBarang()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $delete = $this->m_codeigniter->delete('barang', ['ID' => $id]);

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

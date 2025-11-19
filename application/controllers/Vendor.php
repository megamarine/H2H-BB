<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Vendor extends CI_Controller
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
            'title'         => 'Master Vendor',
            'sidebar'       => 'vendor',
            'label'         => ['Settings', 'Vendor'],
            'content'       => access(3.4) ? 'vendor/index.php' : '403.php',
            'vendor_js'     => [
                'assets/js/vendor.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    public function tableVendor()
    {
        $this->load->model('m_codeigniter');
        $data['list'] = $this->m_codeigniter->get('vendor')->result();

        $output = $this->load->view('vendor/table-vendor', $data, true);
        echo json_encode($output);
    }

    public function addVendor()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_VENDOR' => strtoupper($post['kode_vendor']),
            'NPWP' => strtoupper($post['npwp']),
            'NAMA_VENDOR' => strtoupper($post['nama_vendor']),
            'ALAMAT_VENDOR' => strtoupper($post['alamat_vendor']),
            // 'TYPE_FP' => strtoupper($post['type_fp'])
        ];

        $insert = $this->m_codeigniter->insert('vendor', $data);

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

    public function dataUpdateVendor()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $data['update'] = $this->m_codeigniter->get_where('vendor', ['ID' => $id])->row();

        $output = $this->load->view('vendor/update-vendor', $data, true);
        echo json_encode($output);
    }

    public function updateVendor()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_VENDOR' => strtoupper($post['kode_vendor']),
            'NPWP' => strtoupper($post['npwp']),
            'NAMA_VENDOR' => strtoupper($post['nama_vendor']),
            'ALAMAT_VENDOR' => strtoupper($post['alamat_vendor']),
            // 'TYPE_FP' => strtoupper($post['type_fp'])
        ];
        $update = $this->m_codeigniter->update('vendor', $data, ['ID' => $post['id']]);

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

    public function deleteVendor()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $delete = $this->m_codeigniter->delete('vendor', ['ID' => $id]);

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

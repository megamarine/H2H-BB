<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Roles extends CI_Controller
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
            'title'         => 'Master Roles',
            'sidebar'       => 'roles',
            'label'         => ['Settings', 'Roles'],
            'content'       => access(3.5) ? 'roles/index.php' : '403.php',
            'vendor_js'     => [
                'assets/js/roles.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    public function tableRoles()
    {
        $this->load->model('m_codeigniter');
        $data['list'] = $this->m_codeigniter->get('roles')->result();

        $output = $this->load->view('roles/table-roles', $data, true);
        echo json_encode($output);
    }

    public function addRoles()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'NAMA_ROLE' => strtoupper($post['nama_role']),
            'ROLE_AKSES' => implode(',', $post['access'])
        ];

        $insert = $this->m_codeigniter->insert('roles', $data);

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

    public function dataUpdateRoles()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $data['update'] = $this->m_codeigniter->get_where('roles', ['ID' => $id])->row();

        $output = $this->load->view('roles/update-roles', $data, true);
        echo json_encode($output);
    }

    public function updateRoles()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'NAMA_ROLE' => strtoupper($post['nama_role']),
            'ROLE_AKSES' => implode(',', $post['access'])
        ];
        $update = $this->m_codeigniter->update('roles', $data, ['ID' => $post['id']]);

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

    public function deleteRoles()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $delete = $this->m_codeigniter->delete('roles', ['ID' => $id]);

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

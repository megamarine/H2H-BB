<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Users extends CI_Controller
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
            'title'         => 'Master Users',
            'sidebar'       => 'users',
            'label'         => ['Settings', 'Users'],
            'content'       => access(3.2) ? 'users/index.php' : '403.php',
            'roles'         => $this->m_codeigniter->get('roles')->result(),
            'vendor_js'     => [
                'assets/js/users.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    public function addUsers()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'API_ACCESS' => $post['api_access'],
            'USERNAME' => $post['username'],
            'FULLNAME' => strtoupper($post['fullname']),
            'JABATAN' => strtoupper($post['jabatan']),
            'KODE_KANTOR' => strtoupper($post['kode_kantor']),
            'ID_ROLES' => $post['id_roles'],
            'PASSWORD' => $post['api_access'] == 1 ? null : password_hash($post['username'], PASSWORD_BCRYPT),
            'ACTIVE' => 1
        ];
        $insert = $this->m_codeigniter->insert('users', $data);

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

    public function tableUsers()
    {
        $this->load->model('m_codeigniter');
        $data['list'] = $this->m_codeigniter->get_where('users', ['ACTIVE' => 1])->result();

        $output = $this->load->view('users/table-users', $data, true);
        echo json_encode($output);
    }

    public function dataUpdateUsers()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $data['update'] = $this->m_codeigniter->get_where('users', ['ID' => $id])->row();
        $data['roles'] = $this->m_codeigniter->get('roles')->result();

        $output = $this->load->view('users/update-users', $data, true);
        echo json_encode($output);
    }

    public function updateUsers()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'API_ACCESS' => $post['api_access'],
            'USERNAME' => $post['username'],
            'FULLNAME' => strtoupper($post['fullname']),
            'JABATAN' => strtoupper($post['jabatan']),
            'KODE_KANTOR' => strtoupper($post['kode_kantor']),
            'ID_ROLES' => $post['id_roles'],
        ];

        $update = $this->m_codeigniter->update('users', $data, ['ID' => $post['id']]);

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

    public function deleteUsers()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $delete = $this->m_codeigniter->update('users', ['ACTIVE' => 0], ['ID' => $id]);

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

    public function resetPass()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $user = $this->m_codeigniter->get_where('users', ['ID' => $id])->row();
        $proses = $this->m_codeigniter->update('users', ['PASSWORD' => password_hash($user->USERNAME, PASSWORD_BCRYPT)], ['ID' => $id]);

        if ($proses) {
            $output =  [
                'status' => true,
                'message' => 'Password Berhasil Di Reset Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Reset',
            ];
        }

        echo json_encode($output);
    }

    function changePassword()
    {
        $this->load->model('m_codeigniter');
        $data = [
            'title'         => 'Change Password',
            'sidebar'       => 'password',
            'label'         => ['Home', 'Change Password'],
            'content'       => user()->API_ACCESS == 0 ? 'users/change-password.php' : '403.php',
            'vendor_js'     => [
                'assets/js/users.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    public function newPassword()
    {
        $this->load->model('m_codeigniter');
        $password = $this->input->post('password_old');
        $password_new = $this->input->post('password_new');
        if (password_verify($password, user()->PASSWORD)) {
            $token_web = password_hash("'" . user()->USERNAME . "_" . date('Y-m-d H:i:s') . "'", PASSWORD_DEFAULT);
            $this->m_codeigniter->update('users', ['TOKEN' => $token_web, 'PASSWORD' => password_hash($password_new, PASSWORD_BCRYPT)], ['ID' => user()->ID]);
            echo json_encode(['status' => true, 'message' => 'Sukses Change Password']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Password Old Salah']);
        }
    }
}

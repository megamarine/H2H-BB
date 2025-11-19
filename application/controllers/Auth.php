<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function index()
    {
        $this->load->view('auth');
        if (auth()) {
            redirect(base_url());
        }
    }

    public function login()
    {
        $this->load->library('form_validation');
        $this->load->library('encryption');
        $this->load->model('m_codeigniter');

        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == false) {
            echo json_encode(['status' => false, 'messege' => 'Isi username dan password terlebih dahulu']);
            die();
        }

        $username = $this->input->post('username');
        $password =  $this->input->post('password');

        $cek_local = $this->db->query("select u.*, r.NAMA_ROLE, r.ROLE_AKSES from users u join roles r on r.ID = u.ID_ROLES where u.USERNAME = '$username' and u.ACTIVE = 1")->row();

        if (empty($cek_local)) {
            echo json_encode(['status' => false, 'messege' => 'Username tidak terdaftar pada lokal server']);
            die();
        }

        $token_web = password_hash("'" . $username . "_" . date('Y-m-d H:i:s') . "'", PASSWORD_DEFAULT);

        if ($cek_local->API_ACCESS == 1) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, api()->url . "/nle-oauth/v1/user/login");
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['username' => $username, 'password' => $password]));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $server_output = json_decode(curl_exec($ch));
            curl_close($ch);

            if (empty($server_output->status) || empty($server_output->item)) {
                echo json_encode(['status' => false, 'messege' => '[Portal User] Error Connect To API']);
                die();
            }

            if ($server_output->status == 'success') {
                $date = strtotime("+5 minutes", strtotime(date('Y-m-d H:i:s')));
                $expire =  date('Y-m-d H:i:s', $date);
                $ip = $_SERVER['REMOTE_ADDR'];
                if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
                    $ip = $_SERVER['HTTP_CLIENT_IP'];
                } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
                }
                $this->db->update('users', ['TOKEN' => $token_web, 'LAST_ACCESS' => $ip], ['username' => $username]);
                $cek_local = $this->db->query("select u.*, r.NAMA_ROLE, r.ROLE_AKSES from users u join roles r on r.ID = u.ID_ROLES where u.USERNAME = '$username'")->row();
                $user = (object) array_merge((array) $cek_local, (array) $server_output->item);

                $this->session->set_userdata([
                    'login' => true,
                    'ciesa' => true,
                    'user'  => $user,
                    'expired_token' => $expire
                ]);
                echo json_encode(['status' => true, 'messege' => '[Portal User] ' . $server_output->message]);
            } else {
                echo json_encode(['status' => false, 'messege' => '[Portal User] ' . $server_output->message]);
            }
        } else {
            if (password_verify($password, $cek_local->PASSWORD)) {
                $this->session->set_userdata([
                    'login' => true,
                    'ciesa' => true,
                    'user'  => $cek_local,
                    'expired_token' => null
                ]);
                echo json_encode(['status' => true, 'messege' => '[Local User] Sukses Login']);
            } else {
                echo json_encode(['status' => false, 'messege' => '[Local User] Username atau password salah']);
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect();
    }
}

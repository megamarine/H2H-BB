<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
if (!function_exists('refresh_token')) {
    function refresh_token()
    {
        $ci = &get_instance();
        $ci->load->library('session');

        $user = $ci->session->userdata();
        $token = $user['user']->refresh_token;

        if (empty($token)) {
            return redirect(base_url('Auth/logout'));
        }

        $authorization = "Authorization: $token";
        $ch = curl_init();

        if (api()->type == 'dev') {
            curl_setopt($ch, CURLOPT_URL, api()->url . "/auth-amws/v1/user/update-token");
        } else {
            curl_setopt($ch, CURLOPT_URL, api()->url . "/nle-oauth/v1/user/update-token");
        }
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: Application/json", $authorization));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $server_output = json_decode(curl_exec($ch));
        curl_close($ch);

        if (empty($server_output->item)) {
            return redirect(base_url('Auth/logout'));
        }

        $date = strtotime("+15 minutes", strtotime(date('Y-m-d H:i:s')));
        $expire =  date('Y-m-d H:i:s', $date);

        $username = $user['user']->USERNAME;

        $cek_local = $ci->db->query("select u.*, r.NAMA_ROLE, r.ROLE_AKSES from users u join roles r on r.ID = u.ID_ROLES where u.USERNAME = '$username'")->row();

        $user = (object) array_merge((array) $cek_local, (array) $server_output->item);

        $ci->session->set_userdata('user', $user);
        $ci->session->set_userdata('expired_token', $expire);
    }
}

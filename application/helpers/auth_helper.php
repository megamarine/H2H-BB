<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
if (!function_exists('auth')) {
    /**
     * Authentication helper
     * Check if user has been authenticated
     *
     * @param boolean $redirect if true redirect to auth page
     * @param string $role the user role
     * @return void
     */
    function auth($redirect = false)
    {
        $ci = &get_instance();
        $cekToken = empty($ci->session->userdata('login')) ? null : $ci->db->get_where('users', ['TOKEN' => user()->TOKEN])->row();

        if ($ci->session->userdata('login') != true || $ci->session->userdata('ciesa') != true || empty($cekToken)) {
            if ($redirect == true) {
                return redirect(base_url('auth'));
            } else {
                return false;
            }
        }
        return true;
    }
}

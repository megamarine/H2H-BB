<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
if (!function_exists('access')) {
    function access($id)
    {
        $ci = &get_instance();
        $ci->load->library('session');

        $access = explode(',', user()->ROLE_AKSES);

        if (in_array($id, $access)) {
            return true;
        } else {
            return false;
        }
    }
}

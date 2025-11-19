<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
if (!function_exists('get_bc')) {
    function get_bc($aju)
    {
        return substr($aju, 4, 2);
    }
}

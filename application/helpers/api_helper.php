<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
if (!function_exists('api')) {
    function api()
    {
        $api = (object) ['url' => "https://apis-gw.beacukai.go.id", 'type' => 'prd'];
        return $api;
    }
}

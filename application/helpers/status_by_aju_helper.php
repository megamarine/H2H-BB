<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
if (!function_exists('status_by_aju')) {
    function status_by_aju($nomoraju)
    {
        $ci = &get_instance();
        $ci->load->library('session');

        if ($ci->session->userdata('expired_token') < date('Y-m-d H:i:s')) {
            refresh_token();
        }

        $token = user()->access_token;
        $authorization = "Authorization: Bearer $token";
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, api()->url . "/openapi/status/" . $nomoraju);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: Application/json", $authorization));
        $server_output = json_decode(curl_exec($ch));
        curl_close($ch);

        if (!empty($server_output->dataStatus)) {
            $data_status = $server_output->dataStatus;
            $data_respon = $server_output->dataRespon;
            $dataStatus = array();
            foreach ($data_status as $key => $value) {
                $dataStatus = [
                    'nomorAju' => $value->nomorAju,
                    'nomorDaftar' => $value->nomorDaftar,
                    'tanggalDaftar' => empty($value->tanggalDaftar) ? null : date('Y-m-d', strtotime($value->tanggalDaftar)),
                    'kodeProses' => $value->kodeProses,
                    'waktuStatus' => $value->waktuStatus,
                    'keterangan' => $value->keterangan,
                    'kodeDokumen' => $value->kodeDokumen
                ];

                $cek = $ci->db->get_where('datastatus', ['nomorAju' => $value->nomorAju, 'kodeProses' => $value->kodeProses])->row();

                if (empty($cek)) {
                    $ci->db->insert('datastatus', $dataStatus);
                } else {
                    $ci->db->update('datastatus', $dataStatus, ['nomorAju' => $value->nomorAju, 'kodeProses' => $value->kodeProses]);
                }
            }

            $dataRespon = array();
            foreach ($data_respon as $key => $value) {
                $dataRespon = [
                    'nomorAju' => $value->nomorAju,
                    'kodeRespon' => $value->kodeRespon,
                    'nomorDaftar' => $value->nomorDaftar,
                    'tanggalDaftar' => $value->tanggalDaftar,
                    'nomorRespon' => $value->nomorRespon,
                    'tanggalRespon' => $value->tanggalRespon,
                    'waktuRespon' => $value->waktuRespon,
                    'keterangan' => $value->keterangan,
                    'pdf' => $value->pdf,
                    'kodeDokumen' => $value->kodeDokumen
                ];

                $cek = $ci->db->get_where('datarespon', ['nomorAju' => $value->nomorAju, 'nomorRespon' => $value->nomorRespon])->row();

                if (empty($cek)) {
                    $ci->db->insert('datarespon', $dataRespon);
                } else {
                    $ci->db->update('datarespon', $dataRespon, ['nomorAju' => $value->nomorAju, 'nomorRespon' => $value->nomorRespon]);
                }
            }
        }
    }
}

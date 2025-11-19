<?php
class M_datarespon extends CI_Model
{
    private $table = 'datarespon';

    function getDetail($nomor_aju)
    {
        return $this->db->query("SELECT r.*, rr.URAIAN_RESPON from $this->table r join referensi_respon rr on r.kodeRespon = rr.KODE_RESPON where nomorAju = '$nomor_aju' group by kodeRespon order by waktuRespon")->result();
    }
}

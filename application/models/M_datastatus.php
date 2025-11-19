<?php
class M_datastatus extends CI_Model
{
    private $table = 'datastatus';

    function getDetail($nomor_aju)
    {
        return $this->db->query("SELECT * from $this->table where nomorAju = '$nomor_aju' order by waktuStatus")->result();
    }
}

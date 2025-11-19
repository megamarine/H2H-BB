<?php

class M_jaminan extends CI_Model
{
    private $table = 'ciesa_jaminan';

    function getJaminan($nomorAju)
    {
        $this->db->select('j.*, rjj.URAIAN_JENIS_JAMINAN')->from($this->table . ' j');
        $this->db->join('referensi_jenis_jaminan rjj', 'rjj.KODE_JENIS_JAMINAN = j.KODE_JENIS_JAMINAN', 'left');
        $this->db->where('j.NOMOR_AJU', $nomorAju);
        return $this->db->get()->result();
    }
}

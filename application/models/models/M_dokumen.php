<?php

class M_dokumen extends CI_Model
{
    private $table = 'ciesa_dokumen';

    function getDokumen($nomorAju)
    {
        $this->db->select('d.*, rd.URAIAN_DOKUMEN')->from($this->table . ' d');
        $this->db->join('referensi_dokumen rd', 'rd.KODE_DOKUMEN = d.KODE_DOKUMEN');
        $this->db->where('d.NOMOR_AJU', $nomorAju);
        return $this->db->get()->result();
    }
}

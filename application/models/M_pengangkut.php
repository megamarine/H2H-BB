<?php

class M_pengangkut extends CI_Model
{
    private $table = 'ciesa_pengangkut';

    function getPengangkut($nomorAju)
    {
        $this->db->select('p.*, rca.URAIAN_CARA_ANGKUT')->from($this->table . ' p');
        $this->db->join('referensi_cara_angkut rca', 'rca.KODE_CARA_ANGKUT = p.KODE_CARA_ANGKUT', 'left');
        $this->db->where('p.NOMOR_AJU', $nomorAju);
        return $this->db->get()->row();
    }
}

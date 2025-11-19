<?php

class M_header extends CI_Model
{
    private $table = 'ciesa_header';

    function preview($nomorAju)
    {
        return $this->db->query("SELECT 
            ch.KODE_DOKUMEN,
            ch.NOMOR_AJU,
            ch.KODE_KANTOR,
            ch.KODE_KANTOR_TUJUAN,
            ch.KODE_JENIS_TPB,
            ch.KODE_TUJUAN_TPB ,
            ch.KODE_TUJUAN_PENGIRIMAN,
            ch.KODE_TUJUAN_PEMASUKAN,
            ch.KODE_CARA_BAYAR,
            ch.KODE_VALUTA,
            ch.CIF,
            ch.HARGA_PENYERAHAN,
            ch.NDPBM,
            ch.VOLUME,
            ch.NETTO,
            ch.BRUTO,
            ch.KOTA_TTD,
            ch.TANGGAL_TTD,
            ch.TANGGAL_AJU,
            ch.NAMA_TTD,
            ch.JABATAN_TTD,
            ch.DASAR_PENGENAAN_PAJAK,
            ch.TARIF_PPN_PAJAK,
            ch.PPN_PAJAK,
            ch.TARIF_PPNBM_PAJAK,
            ch.PPNBM_PAJAK,
            ch.TANGGAL_BUKTI_BAYAR,
            ch.NOMOR_BUKTI_BAYAR,
            ch.KODE_PELABUHAN_BONGKAR,
            rkp.URAIAN_KANTOR,
            rkp2.URAIAN_KANTOR as URAIAN_KANTOR_TUJUAN,
            rkp3.URAIAN_KANTOR as URAIAN_KANTOR_BONGKAR,
            rjt.URAIAN_JENIS_TPB,
            rjt2.URAIAN_JENIS_TPB as URAIAN_JENIS_TPB_TUJUAN,
            rtp.URAIAN_TUJUAN_PENGIRIMAN,
            rtp2.URAIAN_TUJUAN_PEMASUKAN,
            rv.URAIAN_VALUTA,
            en.NOMOR_IDENTITAS,
            rcb.URAIAN_CARA_BAYAR,
            rp.URAIAN_PELABUHAN
            from ciesa_header ch 
            left join referensi_kantor_pabean rkp on ch.KODE_KANTOR = rkp.KODE_KANTOR 
            left join referensi_kantor_pabean rkp2 on ch.KODE_KANTOR_TUJUAN = rkp2.KODE_KANTOR 
            left join referensi_kantor_pabean rkp3 on ch.KODE_KANTOR_BONGKAR = rkp3.KODE_KANTOR 
            left join referensi_jenis_tpb rjt on ch.KODE_JENIS_TPB = rjt.KODE_JENIS_TPB 
            left join referensi_jenis_tpb rjt2 on ch.KODE_TUJUAN_TPB = rjt2.KODE_JENIS_TPB 
            left join referensi_tujuan_pengiriman rtp on ch.KODE_TUJUAN_PENGIRIMAN = rtp.KODE_TUJUAN_PENGIRIMAN and ch.KODE_DOKUMEN = rtp.KODE_DOKUMEN
            left join referensi_tujuan_pemasukan rtp2 on ch.KODE_TUJUAN_PEMASUKAN = rtp2.KODE_TUJUAN_PEMASUKAN and ch.KODE_DOKUMEN = rtp2.KODE_DOKUMEN
            left join referensi_valuta rv on ch.KODE_VALUTA = rv.KODE_VALUTA 
            left join ciesa_entitas en on ch.KODE_PEMBAYAR = en.KODE_ENTITAS AND ch.NOMOR_AJU = en.NOMOR_AJU 
            left join referensi_cara_bayar rcb on ch.KODE_CARA_BAYAR = rcb.KODE_CARA_BAYAR
            left join referensi_pelabuhan rp on ch.KODE_PELABUHAN_BONGKAR = rp.KODE_PELABUHAN 
            where ch.NOMOR_AJU = '$nomorAju'
        ")->row();
    }
}

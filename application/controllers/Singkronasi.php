<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Singkronasi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        auth(true);
    }

    public function tableSingkronasi()
    {
        $this->load->model('m_codeigniter');
        $nomorAju = $this->input->post('aju');
        $header = $this->m_codeigniter->get_where('ciesa_header', ['NOMOR_AJU' => $nomorAju])->row();

        if (empty($header->SALES_ORDER)) {
            echo json_encode("<center><h4>No. Order Kosong!</h4><center>");
            die();
        }

        $periode = date('ym');
        $docp_number = $this->m_codeigniterdb2->query("select * from docp where period = '$periode' order by docp desc limit 1")->row();

        if (empty($docp_number)) {
            $nomor = str_pad(1, 6, '0', STR_PAD_LEFT);
        } else {
            $explode = explode('-', $docp_number->docp);
            $nomor = str_pad(intval($explode[2]) + 1, 6, '0', STR_PAD_LEFT);
        }

        $docp = "BC1-" . date('ym') . "-" . $nomor;
        switch ($header->KODE_DOKUMEN) {
            case '25':
                $jnsp = 'BC 2.5';
                $entitas = $this->db->get_where('ciesa_entitas', ['NOMOR_AJU' => $nomorAju, 'KODE_ENTITAS' => 8])->row();
                break;
            case '27':
                $jnsp = 'BC 2.7';
                $entitas = $this->db->get_where('ciesa_entitas', ['NOMOR_AJU' => $nomorAju, 'KODE_ENTITAS' => 8])->row();
                break;
            case '40':
                $jnsp = 'BC 4.0';
                $entitas = $this->db->get_where('ciesa_entitas', ['NOMOR_AJU' => $nomorAju, 'KODE_ENTITAS' => 9])->row();
                break;
            case '41':
                $jnsp = 'BC 4.1';
                $entitas = $this->db->get_where('ciesa_entitas', ['NOMOR_AJU' => $nomorAju, 'KODE_ENTITAS' => 8])->row();
                break;

            default:
                # code...
                break;
        }

        //docpd
        $dokumen999 = $this->db->get_where('ciesa_dokumen', ['NOMOR_AJU' => $nomorAju, 'KODE_DOKUMEN' => 999])->row(); // ambil dokumen dengan kode 999
        $status = $this->db->query("SELECT max(nomorDaftar) as nomorDaftar from datastatus where nomorAju = '$nomorAju'")->row(); // ambil nomor daftar data status

        $data_docpd = [
            'docp' => $docp,
            'nodoc' => $dokumen999->NOMOR_DOKUMEN,
            'datedoc' => $dokumen999->TANGGAL_DOKUMEN,
            'remmark' => '',
            'no' =>  '1',
            'no_bc' => $nomorAju,
            'nopen' => $status->nomorDaftar,
        ];

        $cek_docpd = $this->m_codeigniterdb2->get_where('docpd', ['nodoc' => $dokumen999->NOMOR_DOKUMEN])->row();
        if (empty($cek_docpd)) {
            $transaksi_db[] = $this->m_codeigniterdb2->insert('docpd', $data_docpd);
            $docp = $docp;
        } else {
            $docp = $cek_docpd->docp;
        }

        $data_docp = [
            'docp' => $docp,
            'date' => $header->CREATED_AT,
            'jnsp' => $jnsp,
            'oms' => $header->SALES_ORDER,
            'remmark' => '',
            'chusr' => '',
            'chtime' => date('d/m/Y H:i'),
            'period' => date('ym'),
            'delete' => 0,
            'form' => '',
        ];

        $transaksi_db = [];
        $cek_docp = $this->m_codeigniterdb2->get_where('docp', ['docp' => $docp])->row();
        if (empty($cek_docp)) {
            $transaksi_db[] = $this->m_codeigniterdb2->insert('docp', $data_docp);
        } else {
            $docp = $cek_docp->docp;
        }

        $barang = $this->db->get_where('ciesa_barang', ['NOMOR_AJU' => $nomorAju])->result();
        $vendor = $this->db->get_where('vendor', ['NPWP' => $entitas->NOMOR_IDENTITAS])->row();

        $split999 = explode('-', $dokumen999->NOMOR_DOKUMEN);
        if (in_array($split999[0], ['SPM', 'SMT'])) { // doc keluar
            foreach ($barang as $key => $value) {
                $bckeluar = [
                    'jenis' => $jnsp,
                    'nodoc' => $value->NOMOR_AJU,
                    'nopen' => $status->nomorDaftar,
                    'datedoc' => $dokumen999->TANGGAL_DOKUMEN,
                    'sjh' => $dokumen999->NOMOR_DOKUMEN,
                    'sjhdate' => date('Y-m-d 00:00:00', strtotime($dokumen999->TANGGAL_DOKUMEN)),
                    'qty' => $value->JUMLAH_SATUAN,
                    'inv' => $value->KODE_BARANG,
                    'remark' => $value->URAIAN,
                    'qty1' => $value->JUMLAH_SATUAN,
                    'unit' => $value->KODE_SATUAN,
                    'val' => $value->HARGA_PENYERAHAN,
                    'supplier' => $vendor->NAMA_VENDOR,
                    'form' => '',
                    'loc' => '',
                    'sub' => $vendor->KODE_VENDOR,
                ];
                $cek_bckeluar = $this->m_codeigniterdb2->get_where('bckeluar', ['nopen' => $status->nomorDaftar, 'inv' => $value->KODE_BARANG])->row();
                if (empty($cek_bckeluar)) {
                    $transaksi_db[] = $this->m_codeigniterdb2->insert('bckeluar', $bckeluar);
                } else {
                    $transaksi_db[] = $this->m_codeigniterdb2->update('bckeluar', $bckeluar, ['nopen' => $status->nomorDaftar, 'inv' => $value->KODE_BARANG]);
                }
            }
        } elseif (in_array($split999[0], ['SPB', 'LPJ'])) { // doc masuk
            foreach ($barang as $key => $value) {
                $bcmasuk = [
                    'jenis' => $jnsp,
                    'nodoc' => $value->NOMOR_AJU,
                    'nopen' => $status->nomorDaftar,
                    'datedoc' => $dokumen999->TANGGAL_DOKUMEN,
                    'lpb' => $dokumen999->NOMOR_DOKUMEN,
                    'lpbdate' => date('Y-m-d 00:00:00', strtotime($dokumen999->TANGGAL_DOKUMEN)),
                    'supplier' => $vendor->NAMA_VENDOR,
                    'inv' => $value->KODE_BARANG,
                    'remark' => $value->URAIAN,
                    'qty' => $value->JUMLAH_SATUAN,
                    'unit' => $value->KODE_SATUAN,
                    'val' => $value->HARGA_PENYERAHAN,
                    'sub' => $vendor->KODE_VENDOR,
                    'no_spb' => $value->SERI_BARANG,
                ];
                $cek_bcmasuk = $this->m_codeigniterdb2->get_where('bcmasuk', ['nopen' => $status->nomorDaftar, 'no_spb' => $value->SERI_BARANG])->row();
                if (empty($cek_bcmasuk)) {
                    $transaksi_db[] = $this->m_codeigniterdb2->insert('bcmasuk', $bcmasuk);
                } else {
                    $transaksi_db[] = $this->m_codeigniterdb2->update('bcmasuk', $bcmasuk, ['nopen' => $status->nomorDaftar, 'no_spb' => $value->SERI_BARANG]);
                }
            }
        }

        $data_view = [
            'docp' => $this->m_codeigniterdb2->get_where('docp', ['docp' => $docp])->row(),
            'docpd' => $this->m_codeigniterdb2->get_where('docpd', ['no_bc' => $nomorAju])->row(),
            'bcmasuk' => $this->m_codeigniterdb2->get_where('bcmasuk', ['nodoc' => $nomorAju])->result(),
            'bckeluar' => $this->m_codeigniterdb2->get_where('bckeluar', ['nodoc' => $nomorAju])->result()
        ];

        if (in_array(true, $transaksi_db)) {
            $response =  [
                'status' => true,
                'message' => 'Singkronasi Sukses',
            ];
        } else {
            $response =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        $output = [
            'view' => $this->load->view('singkronasi/table-singkronasi', $data_view, true),
            'response' => $response
        ];
        echo json_encode($output);
    }
}

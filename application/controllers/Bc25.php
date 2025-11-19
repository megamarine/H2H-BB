<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bc25 extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        auth(true);
    }

    public function index()
    {
        $data = [
            'title'         => 'BC 2.5',
            'sidebar'       => 'bc25',
            'label'         => ['Dokumen Pabean', 'BC 2.5'],
            'content'       => access(1.2) ? 'bc25/index.php' : '403.php',
            'vendor_css'    => [],
            'vendor_js'     => [
                'assets/js/bc25.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    function tableListDoc()
    {
        $data = [
            'list' => $this->db->query("SELECT 
                rkp.URAIAN_KANTOR,
                ds.nomorDaftar as NO_DAFTAR,
                ds.tanggalDaftar AS TGL_DAFTAR,
                ds.waktuStatus as WAKTU_STATUS,
                ds.keterangan as KETERANGAN_STATUS,
                dr.id as ID_RESPON,
                dr.waktuRespon as WAKTU_RESPON,
                dr.keterangan as KETERANGAN_RESPON,
                dr.nomorRespon as NOMOR_RESPON,
                dr.pdf as PDF_RESPON,
                cd.KODE_DOKUMEN as KODE_DOKUMEN999,
                ch.*
                from ciesa_header ch 
                left join referensi_kantor_pabean rkp on ch.KODE_KANTOR = rkp.KODE_KANTOR 
                left join (
                    SELECT 
                    * 
                    FROM datastatus 
                    WHERE waktuStatus in (
                        SELECT MAX(waktuStatus) from datastatus group by nomorAju  
                    )
                ) ds on ds.nomorAju = ch.NOMOR_AJU 
                left join (
                    SELECT 
                    *
                    FROM datarespon d  
                    WHERE waktuRespon in (
                        SELECT MAX(waktuRespon) from datarespon group by nomorAju  
                    )
                ) dr on dr.nomorAju = ch.NOMOR_AJU 
                left join (select * from ciesa_dokumen where KODE_DOKUMEN = 999) cd on ch.NOMOR_AJU = cd.NOMOR_AJU
                where ch.DELETED_BY IS NULL
                and ch.KODE_DOKUMEN = 25
                GROUP by ch.NOMOR_AJU        
                ORDER BY ch.ID asc
            ")->result()
        ];
        $output = $this->load->view('bc25/table-list', $data, true);
        echo json_encode($output);
    }

    public function saveAju()
    {
        $year = date('Y');
        $get_last_aju = $this->db->query("SELECT LAST_NUMBER from nomor_aju where KODE_DOKUMEN = 25 and YEAR(UPDATED_AT) = '$year'")->row();

        if (empty($get_last_aju)) {
            $nomor = str_pad(1, 6, '0', STR_PAD_LEFT);
        } else {
            $nomor = str_pad(intval($get_last_aju->LAST_NUMBER) + 1, 6, '0', STR_PAD_LEFT);
        }

        $nomoraju = '000025017185' . date('Ymd') . '' . $nomor;

        $this->db->update('nomor_aju', ['LAST_NUMBER' => $nomor], ['KODE_DOKUMEN' => 25]);

        $post = [
            'NOMOR_AJU' => $nomoraju,
            'KODE_DOKUMEN' => 25,
            'KODE_KANTOR' => user()->KODE_KANTOR,
            'KODE_JENIS_TPB' => 1,
            'TANGGAL_AJU' => date('Y-m-d'),
            'TARIF_PPN_PAJAK' => null,
            'CREATED_BY' => user()->ID,
        ];

        $this->db->insert('ciesa_header', $post);

        redirect(base_url('bc25/addBc/' . $nomoraju . '?sec=header'));
    }

    public function addBc($nomoraju)
    {
        $sec = $this->input->get('sec');
        $header =  $this->m_codeigniter->get_where('ciesa_header', ['NOMOR_AJU' => $nomoraju, 'DELETED_BY' => null])->row();

        if (empty($header) || !in_array($sec, ['header', 'entitas', 'dokumen', 'pengangkut', 'kemasan', 'transaksi', 'barang', 'pungutan', 'pernyataan', 'preview'])) {
            redirect('Bc25');
        }

        switch ($sec) {
            case 'header':
                $master['kantor'] = $this->m_codeigniter->get('referensi_kantor_pabean')->result();
                $master['jenis_tpb'] = $this->m_codeigniter->get('referensi_jenis_tpb')->result();
                $master['tujuan_pengiriman'] = $this->m_codeigniter->get_where('referensi_tujuan_pengiriman', ['KODE_DOKUMEN' => $header->KODE_DOKUMEN])->result();
                $master['cara_bayar'] = $this->m_codeigniter->get('referensi_cara_bayar')->result();
                $master['pelabuhan'] = $this->m_codeigniter->get('referensi_pelabuhan')->result();
                $master['detail'] = $this->m_codeigniter->get_where('ciesa_header', ['NOMOR_AJU' => $nomoraju])->row();
                $file_view = 'header';
                break;

            case 'entitas':
                $master['detail'] = $this->m_codeigniter->get_where('ciesa_entitas', ['NOMOR_AJU' => $nomoraju])->result();
                $master['kantor'] = $this->m_codeigniter->get_where('kantor', ['ID' => 1])->row();
                $master['vendor'] = $this->m_codeigniter->get('vendor')->result();
                $master['negara'] = $this->m_codeigniter->get('referensi_negara')->result();
                $master['ref_kantor'] = $this->m_codeigniter->get('kantor')->result();
                $file_view = 'entitas';
                break;

            case 'dokumen':
                $master['ref_fasilitas'] = $this->m_codeigniter->get('referensi_fasilitas_dokumen')->result();
                $master['ref_dokumen'] = $this->m_codeigniter->get('referensi_dokumen')->result();
                $master['detail'] = $this->m_codeigniter->get_where('ciesa_dokumen', ['NOMOR_AJU' => $nomoraju])->result();
                $file_view = 'dokumen';
                break;

            case 'pengangkut':
                $master['ref_cara_angkut'] = $this->m_codeigniter->get('referensi_cara_angkut')->result();
                $master['negara'] = $this->m_codeigniter->get('referensi_negara')->result();
                $master['tps'] = $this->m_codeigniter->get('referensi_tps')->result();
                $master['pelabuhan'] = $this->m_codeigniter->get('referensi_pelabuhan')->result();
                $master['detail'] = $this->m_codeigniter->get_where('ciesa_header', ['NOMOR_AJU' => $nomoraju])->row();
                $master['pengangkut'] = $this->m_codeigniter->get_where('ciesa_pengangkut', ['NOMOR_AJU' => $nomoraju])->row();
                $file_view = 'pengangkut';
                break;

            case 'kemasan':
                $master['ref_kemasan'] = $this->m_codeigniter->get('referensi_kemasan')->result();
                $master['ref_ukuran_kontainer'] = $this->m_codeigniter->get('referensi_ukuran_kontainer')->result();
                $master['ref_jenis_kontainer'] = $this->m_codeigniter->get('referensi_jenis_kontainer')->result();
                $master['ref_tipe_kontainer'] = $this->m_codeigniter->get('referensi_tipe_kontainer')->result();
                $file_view = 'kemasan';
                break;

            case 'transaksi':
                $master['ref_valuta'] = $this->m_codeigniter->get('referensi_valuta')->result();
                $master['ref_harga'] = $this->m_codeigniter->get('referensi_harga')->result();
                $master['ref_asuransi'] = $this->m_codeigniter->get('referensi_asuransi')->result();
                $master['detail'] = $this->m_codeigniter->get_where('ciesa_header', ['NOMOR_AJU' => $nomoraju])->row();
                $file_view = 'transaksi';
                break;

            case 'barang':
                $master['ref_satuan'] = $this->m_codeigniter->get('referensi_satuan')->result();
                $master['ref_kemasan'] = $this->m_codeigniter->get('referensi_kemasan')->result();
                $master['ref_tarif_fasilitas'] = $this->m_codeigniter->get('referensi_tarif_fasilitas')->result();
                $master['ref_kode_guna'] = $this->m_codeigniter->get('referensi_kode_guna')->result();
                $master['ref_kondisi_barang'] = $this->m_codeigniter->get('referensi_kondisi_barang')->result();
                $master['ref_kategori_barang'] = $this->m_codeigniter->get('referensi_kategori_barang')->result();
                $master['ref_kategori_barangbc25'] = $this->m_codeigniter->get('referensi_kategori_barangbc25')->result();
                $master['ref_negara'] = $this->m_codeigniter->get('referensi_negara')->result();
                $master['kantor'] = $this->m_codeigniter->get('referensi_kantor_pabean')->result();
                $file_view = 'barang';
                break;

            case 'pungutan':
                $master['detail'] = $this->m_codeigniter->get_where('ciesa_header', ['NOMOR_AJU' => $nomoraju])->row();
                $master['entitas'] = $this->m_codeigniter->get_where('ciesa_entitas', ['NOMOR_AJU' => $nomoraju])->result();
                $file_view = 'pungutan';
                break;

            case 'pernyataan':
                $master['detail'] = $this->m_codeigniter->get_where('ciesa_header', ['NOMOR_AJU' => $nomoraju])->row();
                $master['kantor'] = $this->m_codeigniter->get_where('kantor', ['KODE_KANTOR' => user()->KODE_KANTOR])->row();
                $file_view = 'pernyataan';
                break;


            case 'preview':
                $master['header'] = $this->m_header->preview($nomoraju);
                $master['entitas'] = array_group_by($this->m_codeigniter->get_where('ciesa_entitas', ['NOMOR_AJU' => $nomoraju])->result(), 'KODE_ENTITAS');
                $master['dokumen'] = $this->m_dokumen->getDokumen($nomoraju);
                $master['pengangkut'] = $this->m_pengangkut->getPengangkut($nomoraju);
                $master['kemasan'] = $this->m_codeigniter->get_where('ciesa_kemasan', ['NOMOR_AJU' => $nomoraju])->result();
                $master['barang'] = $this->m_codeigniter->get_where('ciesa_barang', ['NOMOR_AJU' => $nomoraju])->result();
                $master['bahanbaku'] = $this->m_codeigniter->get_where('ciesa_bahanbaku', ['NOMOR_AJU' => $nomoraju])->result();
                $master['bahanbakutarif'] = array_group_by($this->m_codeigniter->get_where('ciesa_bahanbakutarif', ['NOMOR_AJU' => $nomoraju])->result(), 'ID_BAHANBAKU');
                $master['barangtarif'] = array_group_by($this->m_codeigniter->get_where('ciesa_barangtarif', ['NOMOR_AJU' => $nomoraju])->result(), 'ID_BARANG');
                $file_view = 'preview';
                break;

            default:
                $master = [];
                break;
        }

        $data = [
            'title'         => 'Add BC 2.5 (' . substr($nomoraju, 0, 6) . '-' . substr($nomoraju, 6, 6) . '-' . substr($nomoraju, 12, 8) . '-' . substr($nomoraju, 20, 6) . ')',
            'label'         => ['Dokumen Pabean', 'BC 2.5'],
            'sidebar'       => 'bc25',
            'nomoraju'      => $nomoraju,
            'master'        => $master,
            'content'       => 'bc25/add.php',
            'section_add'   => 'bc25/section-add/' . $file_view . '.php',
            'vendor_js'     => [
                'assets/js/bc25.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    public function addHeader()
    {
        $post = $this->input->post();

        $nomoraju = $post['nomorAju'];

        $post = [
            'NOMOR_AJU' => $nomoraju,
            'KODE_KANTOR' => !empty($post['kodeKantor']) ? $post['kodeKantor'] : null,
            'KODE_JENIS_TPB' => !empty($post['kodeJenisTpb']) ? $post['kodeJenisTpb'] : null,
            'KODE_TUJUAN_PENGIRIMAN' => !empty($post['kodeTujuanPengiriman']) ? $post['kodeTujuanPengiriman'] : null,
            'KODE_KANTOR_TUJUAN' => !empty($post['kodeKantorTujuan']) ? $post['kodeKantorTujuan'] : null,
            'KODE_TUJUAN_TPB' => !empty($post['kodeTujuanTpb']) ? $post['kodeTujuanTpb'] : null,
            'KODE_CARA_BAYAR' => !empty($post['kodeCaraBayar']) ? $post['kodeCaraBayar'] : null,
            'KODE_PELABUHAN_BONGKAR' => !empty($post['kodePelabuhanBongkar']) ? $post['kodePelabuhanBongkar'] : null,
            'KODE_KANTOR_BONGKAR' => !empty($post['kodeKantorBongkar']) ? $post['kodeKantorBongkar'] : null,
            'SALES_ORDER' => !empty($post['salesOrder']) ? $post['salesOrder'] : null,
        ];

        $update = $this->m_codeigniter->update('ciesa_header', $post, ['NOMOR_AJU' => $nomoraju]);

        $redirect = base_url('bc25/addBc/' . $nomoraju . '?sec=entitas');
        if ($update) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
                'redirect' => $redirect
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
                'redirect' => $redirect
            ];
        }

        echo json_encode($output);
    }

    // public function autoFillVendor()
    // {
    //     $id = $this->input->post('id');
    //     $vendor = $this->db->get_where('vendor', ['ID' => $id])->row();
    //     echo json_encode($vendor);
    // }
    public function autoFillVendor()
    {
        $id = $this->input->post('id');
        $vendor = $this->db->get_where('vendor', ['ID' => $id])->row();

        if ($vendor) {
            // Cek panjang NPWP
            $npwp = $vendor->NPWP;
            if (strlen($npwp) == 16) {
                $npwp .= '000000';
            }

            // Kembalikan data dalam bentuk array agar bisa modifikasi value-nya
            $response = [
                'NAMA_VENDOR'   => $vendor->NAMA_VENDOR,
                'NPWP'          => $npwp,
                'ALAMAT_VENDOR' => $vendor->ALAMAT_VENDOR,
                'TYPE_FP'       => $vendor->TYPE_FP
            ];

            echo json_encode($response);
        } else {
            echo json_encode([]);
        }
    }

    public function addEntitas()
    {
        $post = $this->input->post();

        $nomoraju = $post['nomorAju'];
        foreach ($post['namaEntitas'] as $key => $value) {
            $data = [
                'NOMOR_AJU' => $post['nomorAju'],
                'SERI' => $key,
                'KODE_ENTITAS' => $key,
                'KODE_JENIS_IDENTITAS' => !empty($post['kodeJenisIdentitas'][$key]) ? $post['kodeJenisIdentitas'][$key] : null,
                'NOMOR_IDENTITAS' => !empty($post['nomorIdentitas'][$key]) ? strtoupper($post['nomorIdentitas'][$key]) : null,
                'NAMA_ENTITAS' => !empty($post['namaEntitas'][$key]) ? strtoupper($post['namaEntitas'][$key]) : null,
                'ALAMAT_ENTITAS' => !empty($post['alamatEntitas'][$key]) ? strtoupper($post['alamatEntitas'][$key]) : null,
                'NIB_ENTITAS' => !empty($post['nibEntitas'][$key]) ? $post['nibEntitas'][$key] : null,
                'KODE_JENIS_API' => !empty($post['kodeJenisApi'][$key]) ? $post['kodeJenisApi'][$key] : null,
                'KODE_STATUS' => null,
                'NOMOR_IJIN_ENTITAS' => !empty($post['nomorIjinEntitas'][$key]) ? strtoupper($post['nomorIjinEntitas'][$key]) : null,
                'TANGGAL_IJIN_ENTITAS' => !empty($post['tanggalIjinEntitas'][$key]) ? $post['tanggalIjinEntitas'][$key] : null,
                'KODE_NEGARA' => !empty($post['kodeNegara'][$key]) ? $post['kodeNegara'][$key] : null,
                'NIPER_ENTITAS' => null,
                'ID_VENDOR' => !empty($post['idVendor'][$key]) ? $post['idVendor'][$key] : null,
                'ID_KANTOR' => !empty($post['idKantor'][$key]) ? $post['idKantor'][$key] : null,
                'TYPE_FP' => !empty($post['typefp'][$key]) ? $post['typefp'][$key] : null,
            ];
            $cek = $this->m_codeigniter->get_where('ciesa_entitas', ['NOMOR_AJU' => $nomoraju, 'SERI' => $key])->result();
            if (!empty($cek)) {
                $update[] = $this->m_codeigniter->update('ciesa_entitas', $data, ['NOMOR_AJU' => $nomoraju, 'SERI' => $key]);
            } else {
                $update[] = $this->m_codeigniter->insert('ciesa_entitas', $data);
            }
        }

        $redirect = base_url('bc25/addBc/' . $nomoraju . '?sec=dokumen');
        if (in_array(true, $update)) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
                'redirect' => $redirect
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
                'redirect' => $redirect
            ];
        }

        echo json_encode($output);
    }

    public function table_sec_dokumen()
    {
        $nomoraju = $this->input->post('nomoraju');
        $data = [
            'list' => $this->m_dokumen->getDokumen($nomoraju)
        ];

        $output = $this->load->view("bc25/section-add/table-dokumen.php", $data, true);

        echo json_encode($output);
    }

    public function addDokumen()
    {
        $post = $this->input->post();

        $nomoraju = $post['nomorAju'];
        $get_seri = $this->db->query("select max(SERI) as SERI from ciesa_dokumen where NOMOR_AJU = '$nomoraju'")->row();

        $data = [
            'NOMOR_AJU' => $nomoraju,
            'SERI' => $get_seri->SERI + 1,
            'KODE_DOKUMEN' => $post['jenisDokumen'],
            'NOMOR_DOKUMEN' => strtoupper($post['nomorDokumen']),
            'TANGGAL_DOKUMEN' => date('Y-m-d', strtotime($post['tanggalDokumen'])),
            'KODE_FASILITAS' => empty($post['kodeFasilitas']) || $post['jenisDokumen'] != 999 ? null : $post['kodeFasilitas'],
        ];

        $insert = $this->m_codeigniter->insert('ciesa_dokumen', $data);

        if ($insert) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    public function dataUpdateSecDokumen()
    {
        $id = $this->input->post('id');
        $data = [
            'list' => $this->m_codeigniter->get_where('ciesa_dokumen', ['ID' => $id])->row(),
            'ref_dokumen' => $this->db->get('referensi_dokumen')->result(),
            'ref_fasilitas' => $this->db->get('referensi_fasilitas_dokumen')->result()
        ];

        $output = $this->load->view("bc25/section-add/update-dokumen.php", $data, true);

        echo json_encode($output);
    }

    public function updateDokumen()
    {
        $post = $this->input->post();

        $data = [
            'KODE_DOKUMEN' => $post['jenisDokumen'],
            'NOMOR_DOKUMEN' => strtoupper($post['nomorDokumen']),
            'TANGGAL_DOKUMEN' => date('Y-m-d', strtotime($post['tanggalDokumen'])),
            'KODE_FASILITAS' => empty($post['kodeFasilitas']) || $post['jenisDokumen'] != 999 ? null : $post['kodeFasilitas'],
        ];

        $update = $this->m_codeigniter->update('ciesa_dokumen', $data, ['ID' => $post['id']]);

        if ($update) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Update Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    public function deleteSecDokumen()
    {
        $id = $this->input->post('id');

        $delete = $this->m_codeigniter->delete('ciesa_dokumen', ['ID' => $id]);

        if ($delete) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Hapus Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    public function addPengangkut()
    {
        $post = $this->input->post();
        $nomoraju = $post['nomoraju'];

        $post = [
            'NOMOR_AJU' => $nomoraju,
            'SERI' => 1,
            'NAMA_PENGANGKUT' => empty($post['namaPengangkut']) ? null : strtoupper($post['namaPengangkut']),
            'NOMOR_PENGANGKUT' => empty($post['nomorPengangkut']) ? null : strtoupper($post['nomorPengangkut']),
            'KODE_CARA_ANGKUT' => empty($post['kodeCaraAngkut']) ? null : $post['kodeCaraAngkut']
        ];

        $cek = $this->m_codeigniter->get_where('ciesa_pengangkut', ['NOMOR_AJU' => $nomoraju])->result();

        if (!empty($cek)) {
            $update = $this->m_codeigniter->update('ciesa_pengangkut', $post, ['NOMOR_AJU' => $nomoraju]);
        } else {
            $update = $this->m_codeigniter->insert('ciesa_pengangkut', $post);
        }

        $redirect = base_url('bc25/addBc/' . $nomoraju . '?sec=kemasan');
        if ($update) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
                'redirect' => $redirect
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
                'redirect' => $redirect
            ];
        }

        echo json_encode($output);
    }

    public function table_sec_kemasan()
    {
        $nomoraju = $this->input->post('nomoraju');
        $data = [
            'list' => $this->m_codeigniter->get_where('ciesa_kemasan', ['NOMOR_AJU' => $nomoraju])->result()
        ];

        $output = $this->load->view("bc25/section-add/table-kemasan.php", $data, true);

        echo json_encode($output);
    }

    public function addKemasan()
    {
        $post = $this->input->post();

        $nomoraju = $post['nomorAju'];
        $get_seri = $this->db->query("select max(SERI) as SERI from ciesa_kemasan where NOMOR_AJU = '$nomoraju'")->row();

        $data = [
            'NOMOR_AJU' => $nomoraju,
            'SERI' => $get_seri->SERI + 1,
            'KODE_KEMASAN' => $post['jenisKemasan'],
            'JUMLAH_KEMASAN' => $post['jumlahKemasan'],
            'MEREK' => $post['merekKemasan'],
        ];

        $insert = $this->m_codeigniter->insert('ciesa_kemasan', $data);

        if ($insert) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    public function dataUpdateSecKemasan()
    {
        $id = $this->input->post('id');
        $data = [
            'list' => $this->m_codeigniter->get_where('ciesa_kemasan', ['ID' => $id])->row(),
            'ref_kemasan' => $this->db->get('referensi_kemasan')->result()
        ];

        $output = $this->load->view("bc25/section-add/update-kemasan.php", $data, true);

        echo json_encode($output);
    }

    public function updateKemasan()
    {
        $post = $this->input->post();

        $data = [
            'KODE_KEMASAN' => $post['jenisKemasan'],
            'JUMLAH_KEMASAN' => $post['jumlahKemasan'],
            'MEREK' => $post['merekKemasan'],
        ];

        $update = $this->m_codeigniter->update('ciesa_kemasan', $data, ['ID' => $post['id']]);

        if ($update) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Update Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    public function deleteSecKemasan()
    {
        $id = $this->input->post('id');

        $delete = $this->m_codeigniter->delete('ciesa_kemasan', ['ID' => $id]);

        if ($delete) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Hapus Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    public function table_sec_kontainer()
    {
        $nomoraju = $this->input->post('nomoraju');
        $data = [
            'list' => $this->db->query("SELECT 
            ck.*,
            ruk.URAIAN_UKURAN_KONTAINER,
            rjk.URAIAN_JENIS_KONTAINER,
            rtk.URAIAN_TIPE_KONTAINER 
            from ciesa_kontainer ck
            join referensi_ukuran_kontainer ruk on ck.KODE_UKURAN_KONTAINER = ruk.KODE_UKURAN_KONTAINER 
            join referensi_jenis_kontainer rjk on ck.KODE_JENIS_KONTAINER = rjk.KODE_JENIS_KONTAINER 
            join referensi_tipe_kontainer rtk on ck.KODE_TIPE_KONTAINER = rtk.KODE_TIPE_KONTAINER
            where NOMOR_AJU = $nomoraju")->result()
        ];

        $output = $this->load->view("bc25/section-add/table-kontainer.php", $data, true);

        echo json_encode($output);
    }

    public function addKontainer()
    {
        $post = $this->input->post();

        $nomoraju = $post['nomorAju'];
        $get_seri = $this->db->query("select max(SERI) as SERI from ciesa_kontainer where NOMOR_AJU = '$nomoraju'")->row();

        $data = [
            'NOMOR_AJU' => $nomoraju,
            'SERI' => $get_seri->SERI + 1,
            'NOMOR_KONTAINER' => $post['nomorKontainer'],
            'KODE_UKURAN_KONTAINER' => $post['ukuranKontainer'],
            'KODE_JENIS_KONTAINER' => $post['jenisKontainer'],
            'KODE_TIPE_KONTAINER' => $post['tipeKontainer'],
        ];

        $insert = $this->m_codeigniter->insert('ciesa_kontainer', $data);

        if ($insert) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    public function dataUpdateSecKontainer()
    {
        $id = $this->input->post('id');
        $data = [
            'list' => $this->m_codeigniter->get_where('ciesa_kontainer', ['ID' => $id])->row(),
            'ref_ukuran_kontainer' => $this->db->get('referensi_ukuran_kontainer')->result(),
            'ref_jenis_kontainer' => $this->db->get('referensi_jenis_kontainer')->result(),
            'ref_tipe_kontainer' => $this->db->get('referensi_tipe_kontainer')->result(),
        ];

        $output = $this->load->view("bc25/section-add/update-kontainer.php", $data, true);

        echo json_encode($output);
    }

    public function updateKontainer()
    {
        $post = $this->input->post();

        $data = [
            'NOMOR_KONTAINER' => $post['nomorKontainer'],
            'KODE_UKURAN_KONTAINER' => $post['ukuranKontainer'],
            'KODE_JENIS_KONTAINER' => $post['jenisKontainer'],
            'KODE_TIPE_KONTAINER' => $post['tipeKontainer'],
        ];

        $update = $this->m_codeigniter->update('ciesa_kontainer', $data, ['ID' => $post['id']]);

        if ($update) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Update Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    public function deleteSecKontainer()
    {
        $id = $this->input->post('id');

        $delete = $this->m_codeigniter->delete('ciesa_kontainer', ['ID' => $id]);

        if ($delete) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Hapus Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    function getValuta()
    {
        $jenis = $this->input->post('valuta');

        if ($this->session->userdata('expired_token') < date('Y-m-d H:i:s')) {
            refresh_token();
        }

        $token = user()->access_token;
        $authorization = "Authorization: Bearer $token";
        $ch = curl_init();

        if (api()->type == 'dev') {
            curl_setopt($ch, CURLOPT_URL, api()->url . "/Referensi/v1/kurs/" . $jenis);
        } else {
            curl_setopt($ch, CURLOPT_URL, api()->url . "/openapi/kurs/" . $jenis);
        }

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: Application/json", $authorization));
        $server_output = json_decode(curl_exec($ch));
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($httpcode == 200) {
            $nilai = empty($server_output->data[0]->nilaiKurs) ? 0 : $server_output->data[0]->nilaiKurs;
            echo json_encode(['status' => true, 'message' => 'Success Get Data Kurs From Server Beacukai', 'value' => $nilai]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Error Get Data Kurs From Server Beacukai']);
        }
    }

    public function addTransaksi()
    {
        $post = $this->input->post();
        $nomoraju = $post['nomorAju'];
        $post = [
            'HARGA_PENYERAHAN' => empty($post['hargaPenyerahan']) ? null : $post['hargaPenyerahan'],
            'HARGA_PEROLEHAN' => empty($post['hargaPerolehan']) ? null : $post['hargaPerolehan'],
            'BRUTO' => empty($post['bruto']) ? null : $post['bruto'],
            'NETTO' => empty($post['netto']) ? null : $post['netto'],
            'NILAI_JASA' => empty($post['nilaiJasa']) ? null : $post['nilaiJasa'],
            'UANG_MUKA' => empty($post['uangMuka']) ? null : $post['uangMuka'],
            'DISKON' => empty($post['diskon']) ? null : $post['diskon'],
            'VOLUME' => empty($post['volume']) ? null : $post['volume'],
            'KODE_VALUTA' => empty($post['valuta']) ? null : $post['valuta'],
            'NDPBM' => empty($post['ndpbm']) ? null : $post['ndpbm'],
            'CIF' => empty($post['cif']) ? null : $post['cif'],
            'PPN_PAJAK' => empty($post['ppnPajak']) ? null : $post['ppnPajak'],
            'TARIF_PPN_PAJAK' => empty($post['tarifPpnPajak']) ? null : $post['tarifPpnPajak'],
            'PPNBM_PAJAK' => empty($post['ppnbmPajak']) ? null : $post['ppnbmPajak'],
            'TARIF_PPNBM_PAJAK' => empty($post['tarifPpnbmPajak']) ? null : $post['tarifPpnbmPajak'],
            'KODE_INCOTERM' => empty($post['kodeIncoterm']) ? null : $post['kodeIncoterm'],
            'NILAI_BARANG' => empty($post['nilaiBarang']) ? null : $post['nilaiBarang'],
            // 'NILAI_PABEAN' => empty($post['nilaiPabean']) ? null : $post['nilaiPabean'],
            'BIAYA_TAMBAHAN' => empty($post['biayaTambahan']) ? null : $post['biayaTambahan'],
            'BIAYA_PENGURANG' => empty($post['biayaPengurang']) ? null : $post['biayaPengurang'],
            'FOB' => empty($post['fob']) ? null : $post['fob'],
            'FREIGHT' => empty($post['freight']) ? null : $post['freight'],
            'KODE_ASURANSI' => empty($post['kodeAsuransi']) ? null : $post['kodeAsuransi'],
            'ASURANSI' => empty($post['asuransi']) ? null : $post['asuransi'],
            'KODE_KENA_PAJAK' => empty($post['kodeKenaPajak']) ? null : $post['kodeKenaPajak'],
        ];

        $update = $this->m_codeigniter->update('ciesa_header', $post, ['NOMOR_AJU' => $nomoraju]);

        $redirect = base_url('bc25/addBc/' . $nomoraju . '?sec=barang');
        if ($update) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
                'redirect' => $redirect
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
                'redirect' => $redirect
            ];
        }

        echo json_encode($output);
    }

    function dataBarang()
    {
        $params = $this->input->post('term');
        $query = $this->db->query("SELECT 
            ID AS tag_id, 
            concat(KODE_BARANG,' - ',upper(NAMA_BARANG)) AS tag_value 
            from barang 
            where KODE_BARANG like '%$params%' or NAMA_BARANG like '%$params%'")->result_array();
        echo json_encode($query);
    }

    function dataBarangBahan()
    {
        $params = $this->input->post('term');
        $query = $this->db->query("SELECT 
            ID AS tag_id, 
            concat(KODE_BARANG,' - ',upper(NAMA_BARANG)) AS tag_value 
            from barang 
            where (KODE_BARANG like '%$params%' or NAMA_BARANG like '%$params%')")->result_array();
        echo json_encode($query);
    }

    public function autoFillBarang()
    {
        $id = $this->input->post('id');
        $barang = $this->db->get_where('barang', ['ID' => $id])->row();
        echo json_encode($barang);
    }

    public function table_sec_barang25()
    {
        $nomoraju = $this->input->post('nomoraju');
        $data = [
            'list' => $this->m_codeigniter->get_where('ciesa_barang', ['NOMOR_AJU' => $nomoraju])->result()
        ];

        $output = $this->load->view("bc25/section-add/table-barang25.php", $data, true);

        echo json_encode($output);
    }

    function addBarang25()
    {
        $post = $this->input->post();

        $nomoraju = $post['nomorAju'];
        $get_seri = $this->db->query("select max(SERI_BARANG) as SERI from ciesa_barang where NOMOR_AJU = '$nomoraju'")->row();

        $data = [
            'ID_REFBARANG' => empty($post['idRefBarang']) ? null : $post['idRefBarang'],
            'NOMOR_AJU' => $nomoraju,
            'SERI_BARANG' => $get_seri->SERI + 1,
            'HS' => strtoupper($post['hs']),
            'KODE_BARANG' => strtoupper($post['kodeBarang']),
            'URAIAN' => strtoupper($post['uraian']),
            'MEREK' => empty($post['merek']) ? '-' : strtoupper($post['merek']),
            'TIPE' => empty($post['tipe']) ? '-' : strtoupper($post['tipe']),
            'UKURAN' => empty($post['ukuran']) ? '-' : strtoupper($post['ukuran']),
            'SPESIFIKASI_LAIN' => empty($post['spesifikasiLain']) ? '-' : strtoupper($post['spesifikasiLain']),
            'KODE_GUNA_BARANG' => $post['kodeGunaBarang'],
            'KODE_KATEGORI_BARANG' => $post['kodeKategoriBarang'],
            'KODE_KONDISI_BARANG' => $post['kodeKondisiBarang'],
            'FLAG_4_TAHUN' => empty($post['flag4Tahun']) ? null : $post['flag4Tahun'],
            'KODE_PERHITUNGAN' => $post['kodePerhitungan'],
            'JUMLAH_SATUAN' => $post['jumlahSatuan'],
            'KODE_SATUAN' => $post['kodeSatuan'],
            'JUMLAH_KEMASAN' => $post['jumlahKemasan'],
            'KODE_KEMASAN' => $post['kodeKemasan'],
            'NETTO' => $post['netto'],
            'CIF' => str_replace(',', '', $post['cif']),
            'HARGA_PENYERAHAN' => str_replace(',', '', $post['hargaPenyerahan']),
        ];

        $insert = $this->m_codeigniter->insert_get_id('ciesa_barang', $data);

        $get_transaksi = $this->db->query("select sum(HARGA_PENYERAHAN) as HARGA_PENYERAHAN,  sum(NETTO) as NETTO,  sum(VOLUME) as VOLUME from ciesa_barang where NOMOR_AJU = '$nomoraju'")->row();
        $get_header = $this->db->get_where('ciesa_header', ['NOMOR_AJU' => $nomoraju])->row();
        $update_transaksi = $this->m_codeigniter->update('ciesa_header', [
            'HARGA_PENYERAHAN' => $get_transaksi->HARGA_PENYERAHAN,
            'DASAR_PENGENAAN_PAJAK' => $get_transaksi->HARGA_PENYERAHAN,
            'PPN_PAJAK' => $get_transaksi->HARGA_PENYERAHAN * ($get_header->TARIF_PPN_PAJAK / 100),
            'PPNBM_PAJAK' => $get_transaksi->HARGA_PENYERAHAN * ($get_header->TARIF_PPNBM_PAJAK / 100),
            'NETTO' => $get_transaksi->NETTO,
        ], ['NOMOR_AJU' => $nomoraju]);

        $cif = str_replace(',', '', $post['cif']);
        $hargaPenyerahan = str_replace(',', '', $post['hargaPenyerahan']);
        $data_barang_tarif = [];
        foreach ($post['kodeFasilitas'] as $key => $value) {
            if (empty($value)) {
                continue;
            }

            if ($post['kodePerhitungan'] == 0) {
                $keys = strtoupper($key);
                if ($keys == 'BM') {
                    $pungutan = $cif * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]);
                } else {
                    $pungutan = ($cif + ($cif * ($post['tarif']['bm'] / $post['tarifFasilitas'][$key])))  * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]);
                }
            } else {
                $pungutan =  $hargaPenyerahan * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]);
            }

            $data_barang_tarif[] = [
                'ID_BARANG' => $insert,
                'NOMOR_AJU' => $nomoraju,
                'SERI_BARANG' => $get_seri->SERI + 1,
                'KODE_PUNGUTAN' => $post['kodePungutan'][$key],
                'KODE_TARIF' => $post['kodeTarif'][$key],
                'TARIF' => $post['tarif'][$key],
                'KODE_FASILITAS' => $post['kodeFasilitas'][$key],
                'TARIF_FASILITAS' => $post['tarifFasilitas'][$key],
                'NILAI_BAYAR' => $post['kodeFasilitas'][$key] == 1 ? $pungutan : null,
                'NILAI_FASILITAS' => $post['kodeFasilitas'][$key] != 1 ? $pungutan : null,
                'KODE_SATUAN' => $post['kodeSatuan'],
                'JUMLAH_SATUAN' => $post['jumlahSatuan']
            ];
        }

        if (!empty($data_barang_tarif)) {
            $this->m_codeigniter->insert_batch('ciesa_barangtarif', $data_barang_tarif);
        }

        if ($insert) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    public function dataUpdateSecBarang25()
    {
        $id = $this->input->post('id');
        $list = $this->m_codeigniter->get_where('ciesa_barang', ['ID' => $id])->row();
        $data = [
            'list' => $list,
            'listTarif' => array_group_by($this->m_codeigniter->get_where('ciesa_barangtarif', ['ID_BARANG' => $id])->result(), 'KODE_PUNGUTAN'),
            'ref_satuan' => $this->db->get('referensi_satuan')->result(),
            'ref_kemasan' => $this->db->get('referensi_kemasan')->result(),
            'ref_tarif_fasilitas' => $this->db->get('referensi_tarif_fasilitas')->result(),
            'ref_kode_guna' => $this->m_codeigniter->get('referensi_kode_guna')->result(),
            'ref_kondisi_barang' => $this->m_codeigniter->get('referensi_kondisi_barang')->result(),
            'ref_kategori_barangbc25' => $this->m_codeigniter->get('referensi_kategori_barangbc25')->result(),
            'opt_ref_barang' => $this->m_codeigniter->get_where('barang', ['ID' => $list->ID_REFBARANG])->row(),
            'kantor' => $this->m_codeigniter->get('referensi_kantor_pabean')->result(),
        ];

        $output = $this->load->view("bc25/section-add/update-barang25.php", $data, true);

        echo json_encode($output);
    }

    function updateBarang25()
    {
        $post = $this->input->post();
        $id = $post['id'];
        $nomoraju = $post['nomoraju'];

        $data = [
            'ID_REFBARANG' => empty($post['idRefBarang']) ? null : $post['idRefBarang'],
            'HS' => strtoupper($post['hs']),
            'KODE_BARANG' => strtoupper($post['kodeBarang']),
            'URAIAN' => strtoupper($post['uraian']),
            'MEREK' => empty($post['merek']) ? '-' : strtoupper($post['merek']),
            'TIPE' => empty($post['tipe']) ? '-' : strtoupper($post['tipe']),
            'UKURAN' => empty($post['ukuran']) ? '-' : strtoupper($post['ukuran']),
            'SPESIFIKASI_LAIN' => empty($post['spesifikasiLain']) ? '-' : strtoupper($post['spesifikasiLain']),
            'KODE_GUNA_BARANG' => $post['kodeGunaBarang'],
            'KODE_KATEGORI_BARANG' => $post['kodeKategoriBarang'],
            'KODE_KONDISI_BARANG' => $post['kodeKondisiBarang'],
            'FLAG_4_TAHUN' => empty($post['flag4Tahun']) ? null : $post['flag4Tahun'],
            'KODE_PERHITUNGAN' => $post['kodePerhitungan'],
            'JUMLAH_SATUAN' => $post['jumlahSatuan'],
            'KODE_SATUAN' => $post['kodeSatuan'],
            'JUMLAH_KEMASAN' => $post['jumlahKemasan'],
            'KODE_KEMASAN' => $post['kodeKemasan'],
            'NETTO' => $post['netto'],
            'CIF' => str_replace(',', '', $post['cif']),
            'HARGA_PENYERAHAN' => str_replace(',', '', $post['hargaPenyerahan']),
        ];

        $update[] = $this->m_codeigniter->update('ciesa_barang', $data, ['ID' => $id]);

        $get_transaksi = $this->db->query("select sum(HARGA_PENYERAHAN) as HARGA_PENYERAHAN,  sum(NETTO) as NETTO,  sum(VOLUME) as VOLUME from ciesa_barang where NOMOR_AJU = '$nomoraju'")->row();
        $get_header = $this->db->get_where('ciesa_header', ['NOMOR_AJU' => $nomoraju])->row();
        $update_transaksi = $this->m_codeigniter->update('ciesa_header', [
            'HARGA_PENYERAHAN' => $get_transaksi->HARGA_PENYERAHAN,
            'DASAR_PENGENAAN_PAJAK' => $get_transaksi->HARGA_PENYERAHAN,
            'PPN_PAJAK' => $get_transaksi->HARGA_PENYERAHAN * ($get_header->TARIF_PPN_PAJAK / 100),
            'PPNBM_PAJAK' => $get_transaksi->HARGA_PENYERAHAN * ($get_header->TARIF_PPNBM_PAJAK / 100),
            'NETTO' => $get_transaksi->NETTO,
        ], ['NOMOR_AJU' => $nomoraju]);

        $cif = str_replace(',', '', $post['cif']);
        $hargaPenyerahan = str_replace(',', '', $post['hargaPenyerahan']);
        foreach ($post['kodeFasilitas'] as $key => $value) {
            if (empty($value) || $value == 'NULL') {
                $key = strtoupper($key);
                if ($key == 'BM') {
                    $this->db->query("DELETE FROM ciesa_barangtarif where ID_BARANG = $id and (KODE_PUNGUTAN = 'BM' or KODE_PUNGUTAN = 'BMKITE')");
                    $pungutan = $cif * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]);
                } else {
                    $this->db->query("DELETE FROM ciesa_barangtarif where ID_BARANG = $id and KODE_PUNGUTAN = '$key'");
                    $pungutan = 0;
                }
                continue;
            }

            if ($post['kodePerhitungan'] == 0) {
                $keys = strtoupper($key);
                if ($keys == 'BM') {
                    $pungutan = $cif * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]);
                } else {
                    $pungutan = ($cif + ($cif * ($post['tarif']['bm'] / $post['tarifFasilitas'][$key])))  * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]);
                }
            } else {
                if (empty($value) || $value == 'NULL') {
                    $key = strtoupper($key);
                    if ($key == 'BM') {
                        $this->db->query("DELETE FROM ciesa_barangtarif where ID_BARANG = $id and (KODE_PUNGUTAN = 'BM' or KODE_PUNGUTAN = 'BMKITE')");
                        $pungutan = $cif * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]);
                    } else {
                        $this->db->query("DELETE FROM ciesa_barangtarif where ID_BARANG = $id and KODE_PUNGUTAN = '$key'");
                        $pungutan = 0;
                    }
                    continue;
                }

                $pungutan = $hargaPenyerahan * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]);
            }

            $data_bahan_tarif = [
                'ID_BARANG' => $id,
                'KODE_PUNGUTAN' => $post['kodePungutan'][$key],
                'KODE_TARIF' => $post['kodeTarif'][$key],
                'TARIF' => $post['tarif'][$key],
                'KODE_FASILITAS' => $post['kodeFasilitas'][$key],
                'TARIF_FASILITAS' => $post['tarifFasilitas'][$key],
                'NILAI_BAYAR' => $post['kodeFasilitas'][$key] == 1 ? $pungutan : null,
                'NILAI_FASILITAS' => $post['kodeFasilitas'][$key] != 1 ? $pungutan : null,
                'KODE_SATUAN' => $post['kodeSatuan'],
                'JUMLAH_SATUAN' => $post['jumlahSatuan']
            ];

            if ($key == 'bm') {
                $cek = $this->db->query("SELECT * FROM ciesa_barangtarif where ID_BARANG = $id and (KODE_PUNGUTAN = 'BM' or KODE_PUNGUTAN = 'BMKITE')")->row();
            } else {
                $cek = $this->db->query("SELECT * FROM ciesa_barangtarif where ID_BARANG = $id and KODE_PUNGUTAN = '$key'")->row();
            }

            if (empty($cek)) {
                $update[] = $this->m_codeigniter->insert('ciesa_barangtarif', $data_bahan_tarif);
            } else {
                $update[] = $this->m_codeigniter->update('ciesa_barangtarif', $data_bahan_tarif, ['ID' => $cek->ID]);
            }
        }

        if (in_array(true, $update)) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    function deleteSecBarang25()
    {
        $id = $this->input->post('id');

        $get = $this->m_codeigniter->get_where('ciesa_barang', ['ID' => $id])->row();
        $delete = $this->m_codeigniter->delete('ciesa_barang', ['ID' => $id]);
        $get_bahanbaku = $this->m_codeigniter->get_where('ciesa_bahanbaku', ['ID_BARANG' => $id])->result();
        $this->m_codeigniter->delete('ciesa_barangtarif', ['ID_BARANG' => $id]);
        $this->m_codeigniter->delete('ciesa_bahanbaku', ['ID_BARANG' => $id]);

        if (!empty($get_bahanbaku)) {
            foreach ($get_bahanbaku as $key => $value) {
                $this->m_codeigniter->delete('ciesa_bahanbakutarif', ['ID_BAHANBAKU' =>  $value->ID]);
            }
        }

        $get_transaksi = $this->db->query("select sum(HARGA_PENYERAHAN) as HARGA_PENYERAHAN,  sum(NETTO) as NETTO,  sum(VOLUME) as VOLUME from ciesa_barang where NOMOR_AJU = '$get->NOMOR_AJU'")->row();
        $get_header = $this->db->get_where('ciesa_header', ['NOMOR_AJU' => $get->NOMOR_AJU])->row();
        $update_transaksi = $this->m_codeigniter->update('ciesa_header', [
            'HARGA_PENYERAHAN' => $get_transaksi->HARGA_PENYERAHAN,
            'DASAR_PENGENAAN_PAJAK' => $get_transaksi->HARGA_PENYERAHAN,
            'PPN_PAJAK' => $get_transaksi->HARGA_PENYERAHAN * ($get_header->TARIF_PPN_PAJAK / 100),
            'PPNBM_PAJAK' => $get_transaksi->HARGA_PENYERAHAN * ($get_header->TARIF_PPNBM_PAJAK / 100),
            'NETTO' => $get_transaksi->NETTO,
        ], ['NOMOR_AJU' => $get->NOMOR_AJU]);
        if ($delete) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Hapus Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    public function tableBahanImport()
    {
        $idbarang = $this->input->post('idbarang');

        $data = [
            'list' => $this->m_codeigniter->get_where('ciesa_bahanbaku', ['ID_BARANG' => $idbarang, 'KODE_ASAL_BAHAN_BAKU' => 0])->result()
        ];

        $output = $this->load->view("bc25/section-add/table-bahan-import.php", $data, true);

        echo json_encode($output);
    }

    public function tableBahanLokal()
    {
        $idbarang = $this->input->post('idbarang');

        $data = [
            'list' => $this->m_codeigniter->get_where('ciesa_bahanbaku', ['ID_BARANG' => $idbarang, 'KODE_ASAL_BAHAN_BAKU' => 1])->result()
        ];

        $output = $this->load->view("bc25/section-add/table-bahan-lokal.php", $data, true);

        echo json_encode($output);
    }

    public function addBahanBakuImport()
    {
        $post = $this->input->post();
        $nomoraju = $post['nomorAju'];
        $idbarang = $post['idBarang'];
        $get_seri = $this->db->query("select max(SERI_BAHAN_BAKU) as SERI from ciesa_bahanbaku where ID_BARANG = '$idbarang'")->row();
        $get_barang = $this->db->get_where('ciesa_barang', ['ID' => $idbarang])->row();
        $data = [
            'ID_REFBARANG' => empty($post['idRefBarang']) ? null : $post['idRefBarang'],
            'ID_BARANG' => $idbarang,
            'NOMOR_AJU' => $nomoraju,
            'SERI_BARANG' => $get_barang->SERI_BARANG,
            'SERI_BAHAN_BAKU' => $get_seri->SERI + 1,
            'KODE_ASAL_BAHAN_BAKU' => 0, //import
            'HS' => empty($post['hs']) ? null : strtoupper($post['hs']),
            'KODE_BARANG' => empty($post['kodeBarang']) ? null : strtoupper($post['kodeBarang']),
            'URAIAN' => empty($post['uraian']) ? null : strtoupper($post['uraian']),
            'MEREK' => empty($post['merek']) ? '-' : strtoupper($post['merek']),
            'TIPE' => empty($post['tipe']) ? '-' : strtoupper($post['tipe']),
            'UKURAN' => empty($post['ukuran']) ? '-' : strtoupper($post['ukuran']),
            'SPESIFIKASI_LAIN' => empty($post['spesifikasiLain']) ? '-' : strtoupper($post['spesifikasiLain']),
            'JUMLAH_SATUAN' => empty($post['jumlahSatuan']) ? null : $post['jumlahSatuan'],
            'KODE_SATUAN' => empty($post['kodeSatuan']) ? null : $post['kodeSatuan'],
            'HARGA_PEROLEHAN' => empty($post['hargaPerolehan']) ? null : $post['hargaPerolehan'],
            'HARGA_PENYERAHAN' => empty($post['hargaPenyerahan']) ? null : $post['hargaPenyerahan'],
            'NILAI_JASA' => empty($post['nilaiJasa']) ? null : $post['nilaiJasa'],
            'KODE_KANTOR_ASAL' => empty($post['kodeKantorAsal']) ? null : $post['kodeKantorAsal'],
            'KODE_DOKUMEN_ASAL' => empty($post['kodeDokumenAsal']) ? null : $post['kodeDokumenAsal'],
            'NOMOR_DAFTAR_ASAL' => empty($post['nomorDaftarAsal']) ? null : $post['nomorDaftarAsal'],
            'TANGGAL_DAFTAR_ASAL' => empty($post['tanggalDaftarAsal']) ? null : $post['tanggalDaftarAsal'],
            'NOMOR_AJU_ASAL' => empty($post['nomorAjuAsal']) ? null : $post['nomorAjuAsal'],
            'SERI_BARANG_ASAL' => empty($post['seriBarangAsal']) ? null : $post['seriBarangAsal'],
            'CIF' => empty($post['cif']) ? null : str_replace(',', '', $post['cif']),
            'CIF_RUPIAH' => empty($post['cifRupiah']) ? null : $post['cifRupiah'],
        ];

        $insert = $this->m_codeigniter->insert_get_id('ciesa_bahanbaku', $data);

        $cif = str_replace(',', '', $post['cif']);
        $data_bahan_tarif = [];
        foreach ($post['kodeFasilitas'] as $key => $value) {
            if (empty($value)) {
                continue;
            }

            $keys = strtoupper($key);
            if ($keys == 'BM') {
                $pungutan = $cif * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]);
            } else {
                $pungutan = ($cif + ($cif * ($post['tarif']['bm'] / $post['tarifFasilitas'][$key])))  * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]);
            }

            $data_bahan_tarif[] = [
                'ID_BAHANBAKU' => $insert,
                'NOMOR_AJU' => $nomoraju,
                'SERI_BARANG' => $get_barang->SERI_BARANG,
                'SERI_BAHAN_BAKU' => $get_seri->SERI + 1,
                'KODE_ASAL_BAHAN_BAKU' => 1, //lokal
                'KODE_PUNGUTAN' => $post['kodePungutan'][$key],
                'KODE_TARIF' => $post['kodeTarif'][$key],
                'TARIF' => $post['tarif'][$key],
                'KODE_FASILITAS' => $post['kodeFasilitas'][$key],
                'TARIF_FASILITAS' => $post['tarifFasilitas'][$key],
                'NILAI_BAYAR' => $post['kodeFasilitas'][$key] == 1 ? $pungutan : null,
                'NILAI_FASILITAS' => $post['kodeFasilitas'][$key] != 1 ? $pungutan : null,
                'KODE_SATUAN' => $post['kodeSatuan'],
                'JUMLAH_SATUAN' => $post['jumlahSatuan']
            ];
        }

        if (!empty($data_bahan_tarif)) {
            $this->m_codeigniter->insert_batch('ciesa_bahanbakutarif', $data_bahan_tarif);
        }

        if ($insert) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
                'idbarang' => $idbarang,
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
                'idbarang' => $idbarang,
            ];
        }

        echo json_encode($output);
    }

    public function dataUpdateBahanImport()
    {
        $id = $this->input->post('id');
        $bahan_baku = $this->m_codeigniter->get_where('ciesa_bahanbaku', ['ID' => $id])->row();
        $data = [
            'list' => $bahan_baku,
            'listTarif' => array_group_by($this->m_codeigniter->get_where('ciesa_bahanbakutarif', ['ID_BAHANBAKU' => $id])->result(), 'KODE_PUNGUTAN'),
            'ref_satuan' => $this->db->get('referensi_satuan')->result(),
            'ref_kemasan' => $this->db->get('referensi_kemasan')->result(),
            'ref_tarif_fasilitas' => $this->db->get('referensi_tarif_fasilitas')->result(),
            'ref_kantor' => $this->db->get('referensi_kantor_pabean')->result(),
            'opt_ref_barang' => $this->m_codeigniter->get_where('barang', ['ID' => $bahan_baku->ID_REFBARANG])->row(),
        ];

        $output = $this->load->view("bc25/section-add/update-bahan-import25.php", $data, true);
        echo json_encode($output);
    }

    public function updateBahanBakuImport()
    {
        $post = $this->input->post();
        $id = $post['id'];
        $get_bahan = $this->db->get_where('ciesa_bahanbaku', ['ID' => $id])->row();
        $data = [
            'ID_REFBARANG' => empty($post['idRefBarang']) ? null : $post['idRefBarang'],
            'HS' => empty($post['hs']) ? null : strtoupper($post['hs']),
            'KODE_BARANG' => empty($post['kodeBarang']) ? null : strtoupper($post['kodeBarang']),
            'URAIAN' => empty($post['uraian']) ? null : strtoupper($post['uraian']),
            'MEREK' => empty($post['merek']) ? '-' : strtoupper($post['merek']),
            'TIPE' => empty($post['tipe']) ? '-' : strtoupper($post['tipe']),
            'UKURAN' => empty($post['ukuran']) ? '-' : strtoupper($post['ukuran']),
            'SPESIFIKASI_LAIN' => empty($post['spesifikasiLain']) ? '-' : strtoupper($post['spesifikasiLain']),
            'JUMLAH_SATUAN' => empty($post['jumlahSatuan']) ? null : $post['jumlahSatuan'],
            'KODE_SATUAN' => empty($post['kodeSatuan']) ? null : $post['kodeSatuan'],
            'HARGA_PEROLEHAN' => empty($post['hargaPerolehan']) ? null : $post['hargaPerolehan'],
            'HARGA_PENYERAHAN' => empty($post['hargaPenyerahan']) ? null : $post['hargaPenyerahan'],
            'NILAI_JASA' => empty($post['nilaiJasa']) ? null : $post['nilaiJasa'],
            'KODE_KANTOR_ASAL' => empty($post['kodeKantorAsal']) ? null : $post['kodeKantorAsal'],
            'KODE_DOKUMEN_ASAL' => empty($post['kodeDokumenAsal']) ? null : $post['kodeDokumenAsal'],
            'NOMOR_DAFTAR_ASAL' => empty($post['nomorDaftarAsal']) ? null : $post['nomorDaftarAsal'],
            'TANGGAL_DAFTAR_ASAL' => empty($post['tanggalDaftarAsal']) ? null : $post['tanggalDaftarAsal'],
            'NOMOR_AJU_ASAL' => empty($post['nomorAjuAsal']) ? null : $post['nomorAjuAsal'],
            'SERI_BARANG_ASAL' => empty($post['seriBarangAsal']) ? null : $post['seriBarangAsal'],
            'CIF' => empty($post['cif']) ? null : str_replace(',', '', $post['cif']),
            'CIF_RUPIAH' => empty($post['cifRupiah']) ? null : $post['cifRupiah'],
        ];

        $update[] = $this->m_codeigniter->update('ciesa_bahanbaku', $data, ['ID' => $id]);

        $cif = str_replace(',', '', $post['cif']);
        $get_header =  $this->m_codeigniter->get_where('ciesa_header', ['NOMOR_AJU' => $get_bahan->NOMOR_AJU])->row();
        foreach ($post['kodeFasilitas'] as $key => $value) {
            if (empty($value) || $value == 'NULL') {
                $key = strtoupper($key);
                if ($key == 'BM') {
                    $this->db->query("DELETE FROM ciesa_bahanbakutarif where ID_BAHANBAKU = $id and (KODE_PUNGUTAN = 'BM' or KODE_PUNGUTAN = 'BMKITE')");
                    $pungutan = $cif * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]) * $get_header->NDPBM;
                } else {
                    $this->db->query("DELETE FROM ciesa_bahanbakutarif where ID_BAHANBAKU = $id and KODE_PUNGUTAN = '$key'");
                    $pungutan = 0;
                }
                continue;
            }

            $keys = strtoupper($key);
            if ($keys == 'BM') {
                $pungutan = $cif * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]) * $get_header->NDPBM;;
            } else {
                $pungutan = ($cif + ($cif * ($post['tarif']['bm'] / $post['tarifFasilitas'][$key])))  * ($post['tarif'][$key] / $post['tarifFasilitas'][$key]) * $get_header->NDPBM;;
            }

            $data_bahan_tarif = [
                'ID_BAHANBAKU' => $id,
                'NOMOR_AJU' => $get_bahan->NOMOR_AJU,
                'SERI_BARANG' => $get_bahan->SERI_BARANG,
                'SERI_BAHAN_BAKU' => $get_bahan->SERI_BAHAN_BAKU,
                'KODE_ASAL_BAHAN_BAKU' => 0, //import
                'KODE_PUNGUTAN' => $post['kodePungutan'][$key],
                'KODE_TARIF' => $post['kodeTarif'][$key],
                'TARIF' => $post['tarif'][$key],
                'KODE_FASILITAS' => $post['kodeFasilitas'][$key],
                'TARIF_FASILITAS' => $post['tarifFasilitas'][$key],
                'NILAI_BAYAR' => $post['kodeFasilitas'][$key] == 1 ? $pungutan : null,
                'NILAI_FASILITAS' => $post['kodeFasilitas'][$key] != 1 ? $pungutan : null,
                'KODE_SATUAN' => $post['kodeSatuan'],
                'JUMLAH_SATUAN' => $post['jumlahSatuan']
            ];

            if ($key == 'bm') {
                $cek = $this->db->query("SELECT * FROM ciesa_bahanbakutarif where ID_BAHANBAKU = $id and (KODE_PUNGUTAN = 'BM' or KODE_PUNGUTAN = 'BMKITE')")->row();
            } else {
                $cek = $this->db->query("SELECT * FROM ciesa_bahanbakutarif where ID_BAHANBAKU = $id and KODE_PUNGUTAN = '$key'")->row();
            }

            if (empty($cek)) {
                $update[] = $this->m_codeigniter->insert('ciesa_bahanbakutarif', $data_bahan_tarif);
            } else {
                $update[] = $this->m_codeigniter->update('ciesa_bahanbakutarif', $data_bahan_tarif, ['ID' => $cek->ID]);
            }
        }

        if (in_array(true, $update)) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
                'idbarang' => $get_bahan->ID_BARANG,
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
                'idbarang' => $get_bahan->ID_BARANG,
            ];
        }

        echo json_encode($output);
    }

    public function deleteBahanBakuImport()
    {
        $id = $this->input->post('id');

        $get = $this->m_codeigniter->get_where('ciesa_bahanbaku', ['ID' => $id])->row();
        $delete = $this->m_codeigniter->delete('ciesa_bahanbaku', ['ID' => $id]);
        $delete1 = $this->m_codeigniter->delete('ciesa_bahanbakutarif', ['ID_BAHANBAKU' => $id]);

        if ($delete || $delete1) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Hapus Pada Lokal Server',
                'idbarang' => $get->ID_BARANG,
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
                'idbarang' => $get->ID_BARANG,
            ];
        }

        echo json_encode($output);
    }

    public function addBahanBakuLokal()
    {
        $post = $this->input->post();
        $nomoraju = $post['nomorAju'];
        $idbarang = $post['idBarang'];
        $get_seri = $this->db->query("select max(SERI_BAHAN_BAKU) as SERI from ciesa_bahanbaku where ID_BARANG = '$idbarang'")->row();
        $get_barang = $this->db->get_where('ciesa_barang', ['ID' => $idbarang])->row();
        $data = [
            'ID_REFBARANG' => empty($post['idRefBarang']) ? null : $post['idRefBarang'],
            'ID_BARANG' => $idbarang,
            'NOMOR_AJU' => $nomoraju,
            'SERI_BARANG' => $get_barang->SERI_BARANG,
            'SERI_BAHAN_BAKU' => $get_seri->SERI + 1,
            'KODE_ASAL_BAHAN_BAKU' => 1, //lokal
            'HS' => strtoupper($post['hs']),
            'KODE_BARANG' => strtoupper($post['kodeBarang']),
            'URAIAN' => strtoupper($post['uraian']),
            'MEREK' => empty($post['merek']) ? '-' : strtoupper($post['merek']),
            'TIPE' => empty($post['tipe']) ? '-' : strtoupper($post['tipe']),
            'UKURAN' => empty($post['ukuran']) ? '-' : strtoupper($post['ukuran']),
            'SPESIFIKASI_LAIN' => empty($post['spesifikasiLain']) ? '-' : strtoupper($post['spesifikasiLain']),
            'JUMLAH_SATUAN' => $post['jumlahSatuan'],
            'KODE_SATUAN' => $post['kodeSatuan'],
            'HARGA_PEROLEHAN' => str_replace(',', '', $post['hargaPerolehan']),
            'HARGA_PENYERAHAN' => str_replace(',', '', $post['hargaPenyerahan']),
            'NILAI_JASA' => empty($post['nilaiJasa']) ? null : $post['nilaiJasa'],
            'KODE_KANTOR_ASAL' => $post['kodeKantorAsal'],
            'KODE_DOKUMEN_ASAL' => $post['kodeDokumenAsal'],
            'NOMOR_DAFTAR_ASAL' => $post['nomorDaftarAsal'],
            'TANGGAL_DAFTAR_ASAL' => $post['tanggalDaftarAsal'],
            'NOMOR_AJU_ASAL' => $post['nomorAjuAsal'],
            'SERI_BARANG_ASAL' => $post['seriBarangAsal'],

        ];

        $insert = $this->m_codeigniter->insert_get_id('ciesa_bahanbaku', $data);

        if (!empty($post['kodeFasilitas'])) {
            $pungutan = str_replace(',', '', $post['hargaPenyerahan']) * ($post['tarif'] / 100);
            $data_bahan_tarif = [
                'ID_BAHANBAKU' => $insert,
                'NOMOR_AJU' => $nomoraju,
                'SERI_BARANG' => $get_barang->SERI_BARANG,
                'SERI_BAHAN_BAKU' => $get_seri->SERI + 1,
                'KODE_ASAL_BAHAN_BAKU' => 1, //lokal
                'KODE_PUNGUTAN' => $post['kodePungutan'],
                'KODE_TARIF' => $post['kodeTarif'],
                'TARIF' => $post['tarif'],
                'KODE_FASILITAS' => $post['kodeFasilitas'],
                'TARIF_FASILITAS' => $post['tarifFasilitas'],
                'NILAI_BAYAR' => $post['kodeFasilitas'] == 1 ? $pungutan : null,
                'NILAI_FASILITAS' => $post['kodeFasilitas'] != 1 ? $pungutan : null,
                'KODE_SATUAN' => $post['kodeSatuan'],
                'JUMLAH_SATUAN' => $post['jumlahSatuan']
            ];

            $this->m_codeigniter->insert('ciesa_bahanbakutarif', $data_bahan_tarif);
        }

        if ($insert) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
                'idbarang' => $idbarang,
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
                'idbarang' => $idbarang,
            ];
        }

        echo json_encode($output);
    }

    public function dataUpdateBahanLokal()
    {
        $id = $this->input->post('id');
        $bahan_baku = $this->m_codeigniter->get_where('ciesa_bahanbaku', ['ID' => $id])->row();
        $data = [
            'list' => $bahan_baku,
            'listTarif' => $this->m_codeigniter->get_where('ciesa_bahanbakutarif', ['ID_BAHANBAKU' => $id])->row(),
            'ref_satuan' => $this->db->get('referensi_satuan')->result(),
            'ref_kemasan' => $this->db->get('referensi_kemasan')->result(),
            'ref_tarif_fasilitas' => $this->db->get('referensi_tarif_fasilitas')->result(),
            'ref_kantor' => $this->db->get('referensi_kantor_pabean')->result(),
            'opt_ref_barang' => $this->m_codeigniter->get_where('barang', ['ID' =>  $bahan_baku->ID_REFBARANG])->row(),
        ];

        $output = $this->load->view("bc25/section-add/update-bahan-lokal.php", $data, true);

        echo json_encode($output);
    }

    public function updateBahanBakuLokal()
    {
        $post = $this->input->post();
        $id = $post['id'];
        $get_bahan = $this->db->get_where('ciesa_bahanbaku', ['ID' => $id])->row();
        $data = [
            'ID_REFBARANG' => empty($post['idRefBarang']) ? null : $post['idRefBarang'],
            'HS' => empty($post['hs']) ? null : strtoupper($post['hs']),
            'KODE_BARANG' => empty($post['kodeBarang']) ? null : strtoupper($post['kodeBarang']),
            'URAIAN' => empty($post['uraian']) ? null : strtoupper($post['uraian']),
            'MEREK' => empty($post['merek']) ? '-' : strtoupper($post['merek']),
            'TIPE' => empty($post['tipe']) ? '-' : strtoupper($post['tipe']),
            'UKURAN' => empty($post['ukuran']) ? '-' : strtoupper($post['ukuran']),
            'SPESIFIKASI_LAIN' => empty($post['spesifikasiLain']) ? '-' : strtoupper($post['spesifikasiLain']),
            'JUMLAH_SATUAN' => empty($post['jumlahSatuan']) ? null : $post['jumlahSatuan'],
            'KODE_SATUAN' => empty($post['kodeSatuan']) ? null : $post['kodeSatuan'],
            'HARGA_PEROLEHAN' => empty($post['hargaPerolehan']) ? null : str_replace(',', '', $post['hargaPerolehan']),
            'HARGA_PENYERAHAN' => empty($post['hargaPenyerahan']) ? null : str_replace(',', '', $post['hargaPenyerahan']),
            'NILAI_JASA' => empty($post['nilaiJasa']) ? null : $post['nilaiJasa'],
            'KODE_KANTOR_ASAL' => empty($post['kodeKantorAsal']) ? null : $post['kodeKantorAsal'],
            'KODE_DOKUMEN_ASAL' => empty($post['kodeDokumenAsal']) ? null : $post['kodeDokumenAsal'],
            'NOMOR_DAFTAR_ASAL' => empty($post['nomorDaftarAsal']) ? null : $post['nomorDaftarAsal'],
            'TANGGAL_DAFTAR_ASAL' => empty($post['tanggalDaftarAsal']) ? null : $post['tanggalDaftarAsal'],
            'NOMOR_AJU_ASAL' => empty($post['nomorAjuAsal']) ? null : $post['nomorAjuAsal'],
            'SERI_BARANG_ASAL' => empty($post['seriBarangAsal']) ? null : $post['seriBarangAsal'],

        ];

        $update[] = $this->m_codeigniter->update('ciesa_bahanbaku', $data, ['ID' => $id]);

        if (!empty($post['kodeFasilitas'])) {

            $pungutan = str_replace(',', '', $post['hargaPenyerahan']) * ($post['tarif'] / 100);

            $data_bahan_tarif = [
                'ID_BAHANBAKU' => $id,
                'NOMOR_AJU' => $get_bahan->NOMOR_AJU,
                'SERI_BARANG' => $get_bahan->SERI_BARANG,
                'SERI_BAHAN_BAKU' => $get_bahan->SERI_BAHAN_BAKU,
                'KODE_ASAL_BAHAN_BAKU' => 1, //lokal
                'KODE_PUNGUTAN' => $post['kodePungutan'],
                'KODE_TARIF' => $post['kodeTarif'],
                'TARIF' => $post['tarif'],
                'KODE_FASILITAS' => $post['kodeFasilitas'],
                'TARIF_FASILITAS' => $post['tarifFasilitas'],
                'NILAI_BAYAR' => $post['kodeFasilitas'] == 1 ? $pungutan : null,
                'NILAI_FASILITAS' => $post['kodeFasilitas'] != 1 ? $pungutan : null,
                'KODE_SATUAN' => $post['kodeSatuan'],
                'JUMLAH_SATUAN' => $post['jumlahSatuan']
            ];

            $cek =  $this->db->get_where('ciesa_bahanbakutarif', ['ID_BAHANBAKU' => $id])->row();

            if (empty($cek)) {
                $update[] = $this->m_codeigniter->insert('ciesa_bahanbakutarif', $data_bahan_tarif);
            } else {
                $update[] = $this->m_codeigniter->update('ciesa_bahanbakutarif', $data_bahan_tarif, ['ID_BAHANBAKU' => $id]);
            }
        }

        if (in_array(true, $update)) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
                'idbarang' => $get_bahan->ID_BARANG,
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
                'idbarang' => $get_bahan->ID_BARANG,
            ];
        }

        echo json_encode($output);
    }

    public function deleteBahanBakuLokal()
    {
        $id = $this->input->post('id');

        $get = $this->m_codeigniter->get_where('ciesa_bahanbaku', ['ID' => $id])->row();
        $delete = $this->m_codeigniter->delete('ciesa_bahanbaku', ['ID' => $id]);
        $delete1 = $this->m_codeigniter->delete('ciesa_bahanbakutarif', ['ID_BAHANBAKU' => $id]);

        if ($delete || $delete1) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Hapus Pada Lokal Server',
                'idbarang' => $get->ID_BARANG,
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
                'idbarang' => $get->ID_BARANG,
            ];
        }

        echo json_encode($output);
    }

    public function table_sec_pungutan()
    {
        $nomoraju = $this->input->post('nomoraju');

        $data = [
            'list' => $this->m_codeigniter->get_where('ciesa_pungutan', ['NOMOR_AJU' => $nomoraju])->result()
        ];

        $output = $this->load->view("bc25/section-add/table-pungutan.php", $data, true);

        echo json_encode($output);
    }

    public function updatePungutan()
    {
        $nomoraju = $this->input->post('nomoraju');

        $query = $this->db->query("SELECT 
        KODE_JENIS_PUNGUTAN,
        KODE_FASILITAS_TARIF,
        sum(NILAI_PUNGUTAN) as NILAI_PUNGUTAN
        from (
        SELECT 
        KODE_PUNGUTAN as KODE_JENIS_PUNGUTAN,
        KODE_FASILITAS as KODE_FASILITAS_TARIF,
        sum(IF(KODE_FASILITAS = 1, NILAI_BAYAR , NILAI_FASILITAS)) as NILAI_PUNGUTAN 
        from ciesa_barangtarif
        where NOMOR_AJU = '$nomoraju'
        group by KODE_FASILITAS, KODE_PUNGUTAN
        ) as pungutan
        group by KODE_JENIS_PUNGUTAN, KODE_FASILITAS_TARIF
        ")->result_array();

        $KODE_FASILITAS_TARIF = implode(',', array_column($query, 'KODE_FASILITAS_TARIF'));

        if (empty($query)) {
            $delete = $this->db->query("delete from ciesa_pungutan where NOMOR_AJU = '$nomoraju'");
        } else {
            $delete = $this->db->query("delete from ciesa_pungutan where NOMOR_AJU = '$nomoraju' and KODE_FASILITAS_TARIF not in ($KODE_FASILITAS_TARIF)");
        }

        $update = false;
        foreach ($query as $key => $value) {
            $data = [
                'NOMOR_AJU' => $nomoraju,
                'KODE_JENIS_PUNGUTAN' => $value['KODE_JENIS_PUNGUTAN'],
                'KODE_FASILITAS_TARIF' => $value['KODE_FASILITAS_TARIF'],
                'NILAI_PUNGUTAN' => $value['NILAI_PUNGUTAN'],
            ];

            $cek = $this->m_codeigniter->get_where('ciesa_pungutan', ['NOMOR_AJU' => $nomoraju, 'KODE_FASILITAS_TARIF' => $value['KODE_FASILITAS_TARIF'], 'KODE_JENIS_PUNGUTAN' => $value['KODE_JENIS_PUNGUTAN']])->row();

            if (empty($cek)) {
                $update = $this->m_codeigniter->insert('ciesa_pungutan', $data);
            } else {
                $update = $this->m_codeigniter->update('ciesa_pungutan', $data, ['NOMOR_AJU' => $nomoraju, 'KODE_FASILITAS_TARIF' => $value['KODE_FASILITAS_TARIF'], 'KODE_JENIS_PUNGUTAN' => $value['KODE_JENIS_PUNGUTAN']]);
            }
        }

        if ($update || $delete) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Update Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    public function addPernyataan()
    {
        $post = $this->input->post();
        $nomoraju = $post['nomorAju'];

        $post = [
            'NOMOR_AJU' => $nomoraju,
            'KOTA_TTD' => strtoupper($post['kotaTtd']),
            'TANGGAL_TTD' => $post['tanggalTtd'],
            'NAMA_TTD' => strtoupper($post['namaTtd']),
            'JABATAN_TTD' => strtoupper($post['jabatanTtd'])
        ];

        $update = $this->m_codeigniter->update('ciesa_header', $post, ['NOMOR_AJU' => $nomoraju]);

        $redirect = base_url('bc25/addBc/' . $nomoraju . '?sec=preview');
        if ($update) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
                'redirect' => $redirect
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
                'redirect' => $redirect
            ];
        }

        echo json_encode($output);
    }

    public function sendDokumen()
    {
        $nomoraju = $this->input->post('nomoraju');

        $data_post = json_encode($this->template25($nomoraju));

        if ($this->session->userdata('expired_token') < date('Y-m-d H:i:s')) {
            refresh_token();
        }

        $token = user()->access_token;
        $authorization = "Authorization: Bearer $token";
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, api()->url . "/openapi/document");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_post);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: Application/json", $authorization));
        $server_output = json_decode(curl_exec($ch));

        curl_close($ch);

        if ($server_output->status == 'OK') {
            $this->db->update('ciesa_header', ['ID_RESPONSE' => $server_output->idHeader, 'SEND_BY' => user()->ID], ['NOMOR_AJU' => $nomoraju]);
            $output =  ['status' => true, 'message' => $server_output->message];
        } elseif ($server_output->status == 'failed') {
            $error = "";
            $x = 1;
            foreach ($server_output->message as $key => $value) {
                $error .= $x++ . ". " . $value . "<br>";
            }
            $output = ['status' => false, 'message' => $error];
        } else {
            $output =  ['status' => false, 'message' => $server_output->message];
        }

        echo json_encode($output);
    }

    function template25($nomoraju)
    {
        $get_header = $this->m_codeigniter->get_where('ciesa_header', ['NOMOR_AJU' => $nomoraju])->row();
        $get_entitas = $this->db->query("SELECT * FROM ciesa_entitas where NOMOR_AJU = '$nomoraju' order by KODE_ENTITAS")->result();
        $get_dokumen = $this->m_codeigniter->get_where('ciesa_dokumen', ['NOMOR_AJU' => $nomoraju])->result();
        $get_pengangkut = $this->m_codeigniter->get_where('ciesa_pengangkut', ['NOMOR_AJU' => $nomoraju])->result();
        $get_kontainer = $this->m_codeigniter->get_where('ciesa_kontainer', ['NOMOR_AJU' => $nomoraju])->result();
        $get_kemasan = $this->m_codeigniter->get_where('ciesa_kemasan', ['NOMOR_AJU' => $nomoraju])->result();
        $get_barang = $this->m_codeigniter->get_where('ciesa_barang', ['NOMOR_AJU' => $nomoraju])->result();

        $entittas = [];
        foreach ($get_entitas as $key => $value) {
            $entittas[$key] = [
                "alamatEntitas" => $value->ALAMAT_ENTITAS,
                "kodeEntitas" => $value->KODE_ENTITAS,
                "kodeJenisApi" => "01",
                "kodeJenisIdentitas" => "5", //NPWP 15 DIGIT
                "namaEntitas" => $value->NAMA_ENTITAS,
                "nibEntitas" => empty($value->NIB_ENTITAS) ? "" : $value->NIB_ENTITAS,
                "nomorIdentitas" => empty($value->NOMOR_IDENTITAS) ? "" : $value->NOMOR_IDENTITAS,
                "nomorIjinEntitas" => empty($value->NOMOR_IJIN_ENTITAS) ? "" : $value->NOMOR_IJIN_ENTITAS,
                "seriEntitas" => intval($value->SERI),
                "kodeStatus" => "10",
                "niperEntitas" => empty($value->NIPER_ENTITAS) ? "" : $value->NIPER_ENTITAS,
            ];

            if (!empty($value->TANGGAL_IJIN_ENTITAS)) {
                $entittas[$key]['tanggalIjinEntitas'] = $value->TANGGAL_IJIN_ENTITAS;
            }
        }

        $kemasan = [];
        foreach ($get_kemasan as $key => $value) {
            $kemasan[] = [
                "jumlahKemasan" => intval($value->JUMLAH_KEMASAN),
                "kodeJenisKemasan" => $value->KODE_KEMASAN,
                "merkKemasan" => $value->MEREK,
                "seriKemasan" => intval($value->SERI),
            ];
        }

        $kontainer = [];
        foreach ($get_kontainer as $key => $value) {
            $kontainer[] = [
                "kodeJenisKontainer" => $value->KODE_JENIS_KONTAINER,
                "kodeTipeKontainer" => $value->KODE_TIPE_KONTAINER,
                "kodeUkuranKontainer" => $value->KODE_UKURAN_KONTAINER,
                "nomorKontainer" =>  $value->NOMOR_KONTAINER,
                "seriKontainer" => $value->SERI
            ];
        }

        $dokumen = [];
        foreach ($get_dokumen as $key => $value) {
            $dokumen[] = [
                "idDokumen" => '',
                "kodeDokumen" => $value->KODE_DOKUMEN,
                "nomorDokumen" => $value->NOMOR_DOKUMEN,
                "seriDokumen" => intval($value->SERI),
                "tanggalDokumen" => $value->TANGGAL_DOKUMEN,
                "kodeFasilitas" => empty($value->KODE_FASILITAS) ? "" : $value->KODE_FASILITAS,
            ];
        }

        $pengangkut = [];
        foreach ($get_pengangkut as $key => $value) {
            $pengangkut[] = [
                "namaPengangkut" => empty($value->NAMA_PENGANGKUT) ? "" : $value->NAMA_PENGANGKUT,
                "nomorPengangkut" => empty($value->NOMOR_PENGANGKUT) ? "" : $value->NOMOR_PENGANGKUT,
                "kodeCaraAngkut" => empty($value->KODE_CARA_ANGKUT) ? "" : $value->KODE_CARA_ANGKUT,
                "seriPengangkut" => empty($value->SERI) ? "" : intval($value->SERI)
            ];
        }

        $barang = [];
        foreach ($get_barang as $keybarang => $valueBarang) {
            $bahan_baku = [];
            $get_bahan_baku =  $this->m_codeigniter->get_where('ciesa_bahanbaku', ['ID_BARANG' => $valueBarang->ID])->result();
            foreach ($get_bahan_baku as $keybahanbaku => $valueBahanBaku) {
                $get_bahan_baku_tarif =  $this->m_codeigniter->get_where('ciesa_bahanbakutarif', ['ID_BAHANBAKU' => $valueBahanBaku->ID])->result();
                $bahanBakuTarif = [];
                foreach ($get_bahan_baku_tarif as $keybahanbakutarif => $valueBahanBakuTarif) {
                    $bahanBakuTarif[] = [
                        "seriBahanBaku" => intval($valueBahanBakuTarif->SERI_BAHAN_BAKU),
                        "kodeJenisPungutan" => $valueBahanBakuTarif->KODE_PUNGUTAN,
                        "kodeFasilitasTarif" =>  $valueBahanBakuTarif->KODE_FASILITAS,
                        "nilaiBayar" => floatval($valueBahanBakuTarif->NILAI_BAYAR),
                        "nilaiFasilitas" => floatval($valueBahanBakuTarif->NILAI_FASILITAS),
                        "nilaiSudahDilunasi" => 0.00,
                        "tarif" => floatval($valueBahanBakuTarif->TARIF),
                        "tarifFasilitas" => floatval($valueBahanBakuTarif->TARIF_FASILITAS),
                        "jumlahSatuan" => floatval($valueBahanBakuTarif->JUMLAH_SATUAN),
                        "kodeJenisTarif" => $valueBahanBakuTarif->KODE_TARIF,
                    ];
                }

                $bahan_baku[] = [
                    "cif" =>  floatval($valueBahanBaku->CIF),
                    "cifRupiah" => floatval($valueBahanBaku->CIF_RUPIAH),
                    "hargaPenyerahan" => floatval($valueBahanBaku->HARGA_PENYERAHAN),
                    "hargaPerolehan" => floatval($valueBahanBaku->HARGA_PEROLEHAN),
                    "jumlahSatuan" => floatval($valueBahanBaku->JUMLAH_SATUAN),
                    "kodeSatuanBarang" => $valueBahanBaku->KODE_SATUAN,
                    "kodeAsalBahanBaku" => $valueBahanBaku->KODE_ASAL_BAHAN_BAKU,
                    "kodeBarang" => $valueBahanBaku->KODE_BARANG,
                    "kodeDokAsal" => $valueBahanBaku->KODE_DOKUMEN_ASAL,
                    "kodeKantor" => $valueBahanBaku->KODE_KANTOR_ASAL,
                    "merkBarang" => $valueBahanBaku->MEREK,
                    "ndpbm" => 0.00,
                    "nomorAjuDokAsal" => $valueBahanBaku->NOMOR_AJU_ASAL,
                    "nomorDaftarDokAsal" => $valueBahanBaku->NOMOR_DAFTAR_ASAL,
                    "posTarif" => $valueBahanBaku->HS,
                    "seriBahanBaku" => intval($valueBahanBaku->SERI_BAHAN_BAKU),
                    "seriBarang" =>  intval($valueBahanBaku->SERI_BARANG),
                    "seriBarangDokAsal" => intval($valueBahanBaku->SERI_BARANG_ASAL),
                    "seriIjin" => 0,
                    "spesifikasiLainBarang" => $valueBahanBaku->SPESIFIKASI_LAIN,
                    "tanggalDaftarDokAsal" => $valueBahanBaku->TANGGAL_DAFTAR_ASAL,
                    "tipeBarang" => $valueBahanBaku->TIPE,
                    "ukuranBarang" => $valueBahanBaku->UKURAN,
                    "uraianBarang" => $valueBahanBaku->URAIAN,
                    "bahanBakuTarif" => $bahanBakuTarif
                ];
            }

            $get_barang_tarif =  $this->m_codeigniter->get_where('ciesa_barangtarif', ['ID_BARANG' => $valueBarang->ID])->result();
            $barang_tarif = [];
            foreach ($get_barang_tarif as $a => $tarifBarang) {
                $barang_tarif[] = [
                    "kodeJenisTarif" => $tarifBarang->KODE_TARIF,
                    "jumlahSatuan" => floatval($tarifBarang->JUMLAH_SATUAN),
                    "kodeFasilitasTarif" => $tarifBarang->KODE_FASILITAS,
                    "kodeSatuanBarang" => $tarifBarang->KODE_SATUAN,
                    "nilaiBayar" => 0,
                    "nilaiFasilitas" => floatval($tarifBarang->NILAI_FASILITAS),
                    "nilaiSudahDilunasi" => 0.00,
                    "seriBarang" => intval($tarifBarang->SERI_BARANG),
                    "tarif" => floatval($tarifBarang->TARIF),
                    "tarifFasilitas" => floatval($tarifBarang->TARIF_FASILITAS),
                    "kodeJenisPungutan" => $tarifBarang->KODE_PUNGUTAN
                ];
            }

            $barang[] = [
                "bruto" => floatval($valueBarang->BRUTO),
                "cif" =>  floatval($valueBarang->CIF),
                "diskon" => 0.00,
                "fob" =>  0.00,
                "freight" => 0.00,
                "hargaEkspor" => 0.00,
                "hargaPenyerahan" => floatval($valueBarang->HARGA_PENYERAHAN),
                "isiPerKemasan" => 0,
                "jumlahKemasan" => floatval($valueBarang->JUMLAH_KEMASAN),
                "jumlahSatuan" => floatval($valueBarang->JUMLAH_SATUAN),
                "kodeBarang" => empty($valueBarang->KODE_BARANG) ? "" : $valueBarang->KODE_BARANG,
                "kodeGunaBarang" => $valueBarang->KODE_GUNA_BARANG,
                "kodeKategoriBarang" => empty($valueBarang->KODE_KATEGORI_BARANG) ? "" : $valueBarang->KODE_KATEGORI_BARANG,
                "kodeJenisKemasan" => empty($valueBarang->KODE_KEMASAN) ? "" : $valueBarang->KODE_KEMASAN,
                "kodeKondisiBarang" => empty($valueBarang->KODE_KONDISI_BARANG) ? "" : $valueBarang->KODE_KONDISI_BARANG,
                "kodePerhitungan" => $valueBarang->KODE_PERHITUNGAN,
                "kodeSatuanBarang" => empty($valueBarang->KODE_SATUAN) ? "" : $valueBarang->KODE_SATUAN,
                "merk" => empty($valueBarang->MEREK) ? "" : $valueBarang->MEREK,
                "netto" => floatval($valueBarang->NETTO),
                "nilaiBarang" => floatval($valueBarang->NILAI_BARANG),
                "posTarif" => empty($valueBarang->HS) ? "" : $valueBarang->HS,
                "seriBarang" => intval($valueBarang->SERI_BARANG),
                "spesifikasiLain" => empty($valueBarang->SPESIFIKASI_LAIN) ? "" : $valueBarang->SPESIFIKASI_LAIN,
                "tipe" => empty($valueBarang->TIPE) ? "" : $valueBarang->TIPE,
                "ukuran" => empty($valueBarang->UKURAN) ? "" : $valueBarang->UKURAN,
                "uraian" => empty($valueBarang->URAIAN) ? "" : $valueBarang->URAIAN,
                "ndpbm" => 0.00,
                "cifRupiah" => floatval($valueBarang->CIF_RUPIAH),
                "hargaPerolehan" => floatval($valueBarang->HARGA_PEROLEHAN),
                "kodeDokAsal" => empty($valueBarang->KODE_DOKUMEN_ASAL) ? "" : $valueBarang->KODE_DOKUMEN_ASAL,
                "flag4tahun" => empty($valueBarang->FLAG_4_TAHUN) ? "" : 'Y',
                "barangTarif" => $barang_tarif,
                "barangDokumen" => [],
                // "barangDokumen" => [
                //     "seriDokumen" => '',
                //     "seriIjin" => '',
                // ],
                "bahanBaku" => $bahan_baku
            ];
        }

        $data = [
            "isFinal" => false,
            "asalData" => 'S',
            "bruto" => floatval($get_header->BRUTO),
            "cif" => floatval($get_header->CIF),
            "disclaimer" => '1', //[1] Ya atau [0] Tidak
            "kodeJenisTpb" => $get_header->KODE_JENIS_TPB,
            "hargaPenyerahan" => floatval($get_header->HARGA_PENYERAHAN),
            "idPengguna" => '-',
            "jabatanTtd" => $get_header->JABATAN_TTD,
            "jumlahKontainer" => count($get_kontainer),
            "kodeCaraBayar" => $get_header->KODE_CARA_BAYAR,
            "kodeDokumen" => $get_header->KODE_DOKUMEN,
            "kodeKantor" => $get_header->KODE_KANTOR,
            "kodeLokasiBayar" => '1', //bank
            "kodeTujuanPengiriman" => $get_header->KODE_TUJUAN_PENGIRIMAN,
            "kodeValuta" => $get_header->KODE_VALUTA,
            "kotaTtd" => $get_header->KOTA_TTD,
            "namaTtd" => $get_header->NAMA_TTD,
            "ndpbm" => floatval($get_header->NDPBM),
            "netto" => floatval($get_header->NETTO),
            "nomorAju" => $get_header->NOMOR_AJU,
            "seri" => 0,
            "tanggalAju" => $get_header->TANGGAL_AJU,
            "tanggalTtd" => $get_header->TANGGAL_TTD,
            "volume" => floatval($get_header->VOLUME),
            "ppnPajak" => floatval($get_header->PPN_PAJAK),
            "ppnbmPajak" => floatval($get_header->PPNBM_PAJAK),
            "tarifPpnPajak" => floatval($get_header->TARIF_PPN_PAJAK),
            "tarifPpnbmPajak" => floatval($get_header->TARIF_PPNBM_PAJAK),
            "barang" => $barang,
            "entitas" => $entittas,
            "kemasan" => $kemasan,
            "kontainer" => $kontainer,
            "dokumen" => $dokumen,
            "pengangkut" => $pengangkut
        ];

        return $data;
    }

    function newAju()
    {
        $nomorAju = $this->input->post('id');
        $header = $this->db->get_where('ciesa_header', ['NOMOR_AJU' => $nomorAju, 'ID_RESPONSE' => null])->row();

        if (empty($header)) {
            echo json_encode(['status' => false, 'message' => 'Nomor Aju Tidak Bisa Dirubah']);
            die();
        }

        $year = date('Y');
        $get_last_aju = $this->db->query("SELECT LAST_NUMBER from nomor_aju where KODE_DOKUMEN = $header->KODE_DOKUMEN  and YEAR(UPDATED_AT) = '$year'")->row();

        if (empty($get_last_aju)) {
            $nomor = str_pad(1, 6, '0', STR_PAD_LEFT);
        } else {
            $nomor = str_pad(intval($get_last_aju->LAST_NUMBER) + 1, 6, '0', STR_PAD_LEFT);
        }

        $newAju = '000025017185' . date('Ymd') . '' . $nomor;

        $cek = $this->db->get_where('ciesa_header', ['NOMOR_AJU' => $newAju])->row();
        if (!empty($cek)) {
            $output =  ['status' => false, 'message' => 'Gagal update Nomor Aju, Cek Last Aju Pada Setting NOMOR AJU'];
            echo json_encode($output);
            die();
        }

        $this->db->update('nomor_aju', ['LAST_NUMBER' => $nomor], ['KODE_DOKUMEN' => $header->KODE_DOKUMEN]);
        $this->db->update('ciesa_bahanbaku', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);
        $this->db->update('ciesa_bahanbakutarif', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);
        $this->db->update('ciesa_barang', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);
        $this->db->update('ciesa_barangdokumen', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);
        $this->db->update('ciesa_barangtarif', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);
        $this->db->update('ciesa_dokumen', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);
        $this->db->update('ciesa_entitas', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);
        $this->db->update('ciesa_header', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);
        $this->db->update('ciesa_jaminan', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);
        $this->db->update('ciesa_kemasan', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);
        $this->db->update('ciesa_kontainer', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);
        $this->db->update('ciesa_pengangkut', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);
        $this->db->update('ciesa_pungutan', ['NOMOR_AJU' => $newAju], ['NOMOR_AJU' => $nomorAju]);

        echo json_encode(['status' => true, 'message' => 'Nomor Aju Berhasil Dirubah ' . $newAju]);
    }

    public function hapusDok()
    {
        $ip = $_SERVER['REMOTE_ADDR'];

        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }

        $id = $this->input->post('id');
        $header = $this->db->get_where('ciesa_header', ['ID' => $id])->row();
        $nomoraju = $header->NOMOR_AJU;
        $delete_header = $this->m_codeigniter->update('ciesa_header', ['DELETED_BY' => user()->ID, 'IP_DELETE' => $ip], ['NOMOR_AJU' => $nomoraju]);

        if ($delete_header) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Hapus Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Rubah',
            ];
        }

        echo json_encode($output);
    }

    function copyDok()
    {
        $id = $this->input->post('id');
        $header = $this->db->get_where('ciesa_header', ['ID' => $id])->row();
        $year = date('Y');
        $get_last_aju = $this->db->query("SELECT LAST_NUMBER from nomor_aju where KODE_DOKUMEN = $header->KODE_DOKUMEN and YEAR(UPDATED_AT) = '$year'")->row();

        if (empty($get_last_aju)) {
            $nomor = str_pad(1, 6, '0', STR_PAD_LEFT);
        } else {
            $nomor = str_pad(intval($get_last_aju->LAST_NUMBER) + 1, 6, '0', STR_PAD_LEFT);
        }

        $newAju = '000025017185' . date('Ymd') . '' . $nomor;

        $cek = $this->db->get_where('ciesa_header', ['NOMOR_AJU' => $newAju])->row();
        if (!empty($cek)) {
            $output =  ['status' => false, 'message' => 'Gagal Copy Data Dokumen, Cek Last Aju Pada Setting NOMOR AJU'];
            echo json_encode($output);
            die();
        }

        $this->m_codeigniter->update('nomor_aju', ['LAST_NUMBER' => $nomor], ['KODE_DOKUMEN' => $header->KODE_DOKUMEN]);

        $header_new = [
            'NOMOR_AJU' => $newAju,
            'KODE_DOKUMEN' => $header->KODE_DOKUMEN,
            'KODE_KANTOR' => $header->KODE_KANTOR,
            'KODE_KANTOR_BONGKAR' => $header->KODE_KANTOR_BONGKAR,
            'KODE_KANTOR_PERIKSA' => $header->KODE_KANTOR_PERIKSA,
            'KODE_KANTOR_TUJUAN' => $header->KODE_KANTOR_TUJUAN,
            'KODE_KANTOR_EKSPOR' => $header->KODE_KANTOR_EKSPOR,
            'KODE_JENIS_IMPOR' => $header->KODE_JENIS_IMPOR,
            'KODE_JENIS_EKSPOR' => $header->KODE_JENIS_EKSPOR,
            'KODE_JENIS_TPB' => $header->KODE_JENIS_TPB,
            'KODE_JENIS_PLB' => $header->KODE_JENIS_PLB,
            'KODE_JENIS_PROSEDUR' => $header->KODE_JENIS_PROSEDUR,
            'KODE_TUJUAN_PEMASUKAN' => $header->KODE_TUJUAN_PEMASUKAN,
            'KODE_TUJUAN_PENGIRIMAN' => $header->KODE_TUJUAN_PENGIRIMAN,
            'KODE_TUJUAN_TPB' => $header->KODE_TUJUAN_TPB,
            'KODE_CARA_DAGANG' => $header->KODE_CARA_DAGANG,
            'KODE_CARA_BAYAR' => $header->KODE_CARA_BAYAR,
            'KODE_CARA_BAYAR_LAINNYA' => $header->KODE_CARA_BAYAR_LAINNYA,
            'KODE_GUDANG_ASAL' => $header->KODE_GUDANG_ASAL,
            'KODE_GUDANG_TUJUAN' => $header->KODE_GUDANG_TUJUAN,
            'KODE_JENIS_KIRIM' => $header->KODE_JENIS_KIRIM,
            'KODE_JENIS_PENGIRIMAN' => $header->KODE_JENIS_PENGIRIMAN,
            'KODE_KATEGORI_EKSPOR' => $header->KODE_KATEGORI_EKSPOR,
            'KODE_KATEGORI_MASUK_FTZ' => $header->KODE_KATEGORI_MASUK_FTZ,
            'KODE_KATEGORI_KELUAR_FTZ' => $header->KODE_KATEGORI_KELUAR_FTZ,
            'KODE_KATEGORI_BARANG_FTZ' => $header->KODE_KATEGORI_BARANG_FTZ,
            'KODE_LOKASI' => $header->KODE_LOKASI,
            'KODE_PEMBAYAR' => $header->KODE_PEMBAYAR,
            'KODE_LOKASI_BAYAR' => $header->KODE_LOKASI_BAYAR,
            'LOKASI_ASAL' => $header->LOKASI_ASAL,
            'LOKASI_TUJUAN' => $header->LOKASI_TUJUAN,
            'KODE_DAERAH_ASAL' => $header->KODE_DAERAH_ASAL,
            'KODE_GUDANG_ASAL_DUP' => $header->KODE_GUDANG_ASAL_DUP,
            'KODE_GUDANG_TUJUAN_DUP' => $header->KODE_GUDANG_TUJUAN_DUP,
            'KODE_NEGARA_TUJUAN' => $header->KODE_NEGARA_TUJUAN,
            'KODE_TUTUP_PU' => $header->KODE_TUTUP_PU,
            'NOMOR_BC11' => $header->NOMOR_BC11,
            'TANGGAL_BC11' => $header->TANGGAL_BC11,
            'NOMOR_POS' => $header->NOMOR_POS,
            'NOMOR_SUB_POS' => $header->NOMOR_SUB_POS,
            'KODE_PELABUHAN_BONGKAR' => $header->KODE_PELABUHAN_BONGKAR,
            'KODE_PELABUHAN_MUAT' => $header->KODE_PELABUHAN_MUAT,
            'KODE_PELABUHAN_MUAT_AKHIR' => $header->KODE_PELABUHAN_MUAT_AKHIR,
            'KODE_PELABUHAN_TRANSIT' => $header->KODE_PELABUHAN_TRANSIT,
            'KODE_PELABUHAN_TUJUAN' => $header->KODE_PELABUHAN_TUJUAN,
            'KODE_PELABUHAN_EKSPOR' => $header->KODE_PELABUHAN_EKSPOR,
            'KODE_TPS' => $header->KODE_TPS,
            'TANGGAL_BERANGKAT' => $header->TANGGAL_BERANGKAT,
            'TANGGAL_EKSPOR' => $header->TANGGAL_EKSPOR,
            'TANGGAL_MASUK' => $header->TANGGAL_MASUK,
            'TANGGAL_MUAT' => $header->TANGGAL_MUAT,
            'TANGGAL_TIBA' => $header->TANGGAL_TIBA,
            'TANGGAL_PERIKSA' => $header->TANGGAL_PERIKSA,
            'TEMPAT_STUFFING' => $header->TEMPAT_STUFFING,
            'TANGGAL_STUFFING' => $header->TANGGAL_STUFFING,
            'KODE_TANDA_PENGAMAN' => $header->KODE_TANDA_PENGAMAN,
            'JUMLAH_TANDA_PENGAMAN' => $header->JUMLAH_TANDA_PENGAMAN,
            'FLAG_CURAH' => $header->FLAG_CURAH,
            'FLAG_SDA' => $header->FLAG_SDA,
            'FLAG_VD' => $header->FLAG_VD,
            'FLAG_AP_BK' => $header->FLAG_AP_BK,
            'FLAG_MIGAS' => $header->FLAG_MIGAS,
            'ASURANSI' => $header->ASURANSI,
            'KODE_ASURANSI' => $header->KODE_ASURANSI,
            'NILAI_BARANG' => $header->NILAI_BARANG,
            'NILAI_INCOTERM' => $header->NILAI_INCOTERM,
            'NILAI_MAKLON' => $header->NILAI_MAKLON,
            'ASURANSI_DUP' => $header->ASURANSI_DUP,
            'FREIGHT' => $header->FREIGHT,
            'FOB' => $header->FOB,
            'BIAYA_TAMBAHAN' => $header->BIAYA_TAMBAHAN,
            'BIAYA_PENGURANG' => $header->BIAYA_PENGURANG,
            'VD' => $header->VD,
            'CIF' => $header->CIF,
            'HARGA_PEROLEHAN' => $header->HARGA_PEROLEHAN,
            'HARGA_PENYERAHAN' => $header->HARGA_PENYERAHAN,
            'NDPBM' => $header->NDPBM,
            'TOTAL_DANA_SAWIT' => $header->TOTAL_DANA_SAWIT,
            'DASAR_PENGENAAN_PAJAK' => $header->DASAR_PENGENAAN_PAJAK,
            'NILAI_JASA' => $header->NILAI_JASA,
            'UANG_MUKA' => $header->UANG_MUKA,
            'BRUTO' => $header->BRUTO,
            'NETTO' => $header->NETTO,
            'VOLUME' => $header->VOLUME,
            'DISKON' => $header->DISKON,
            'KOTA_TTD' => $header->KOTA_TTD,
            'TANGGAL_TTD' => $header->TANGGAL_TTD,
            'TANGGAL_AJU' => $header->TANGGAL_AJU,
            'NAMA_TTD' => $header->NAMA_TTD,
            'NIK' => $header->NIK,
            'JABATAN_TTD' => $header->JABATAN_TTD,
            'KODE_VALUTA' => $header->KODE_VALUTA,
            'KODE_INCOTERM' => $header->KODE_INCOTERM,
            'KODE_JASA_KENA_PAJAK' => $header->KODE_JASA_KENA_PAJAK,
            'NOMOR_BUKTI_BAYAR' => $header->NOMOR_BUKTI_BAYAR,
            'TANGGAL_BUKTI_BAYAR' => $header->TANGGAL_BUKTI_BAYAR,
            'KODE_JENIS_NILAI' => $header->KODE_JENIS_NILAI,
            'DISCLAMER' => $header->DISCLAMER,
            'NOMOR_DAFTAR' => $header->NOMOR_DAFTAR,
            'TANGGAL_DAFTAR' => $header->TANGGAL_DAFTAR,
            'ASAL_DATA' => $header->ASAL_DATA,
            'JUMLAH_KONTAINER' => $header->JUMLAH_KONTAINER,
            'POS_BC11' => $header->POS_BC11,
            'SERI' => $header->SERI,
            'SUB_POS_BC11' => $header->SUB_POS_BC11,
            'KODE_KENA_PAJAK' => $header->KODE_KENA_PAJAK,
            'ID_PENGGUNA' => $header->ID_PENGGUNA,
            'PPN_PAJAK' => $header->PPN_PAJAK,
            'TARIF_PPN_PAJAK' => $header->TARIF_PPN_PAJAK,
            'PPNBM_PAJAK' => $header->PPNBM_PAJAK,
            'TARIF_PPNBM_PAJAK' => $header->TARIF_PPNBM_PAJAK,
            'KODE_PEMBAYARAN' => $header->KODE_PEMBAYARAN,
            'CREATED_BY' => user()->ID,
        ];

        $this->m_codeigniter->insert('ciesa_header', $header_new);

        $entitas = $this->db->get_where('ciesa_entitas', ['NOMOR_AJU' => $header->NOMOR_AJU])->result();
        $entitas_new = [];
        foreach ($entitas as $key => $value) {
            $entitas_new[] = [
                'NOMOR_AJU' => $newAju,
                'SERI' => $value->SERI,
                'KODE_ENTITAS' => $value->KODE_ENTITAS,
                'KODE_JENIS_IDENTITAS' => $value->KODE_JENIS_IDENTITAS,
                'NOMOR_IDENTITAS' => $value->NOMOR_IDENTITAS,
                'NAMA_ENTITAS' => $value->NAMA_ENTITAS,
                'ALAMAT_ENTITAS' => $value->ALAMAT_ENTITAS,
                'NIB_ENTITAS' => $value->NIB_ENTITAS,
                'KODE_JENIS_API' => $value->KODE_JENIS_API,
                'KODE_STATUS' => $value->KODE_STATUS,
                'NOMOR_IJIN_ENTITAS' => $value->NOMOR_IJIN_ENTITAS,
                'TANGGAL_IJIN_ENTITAS' => $value->TANGGAL_IJIN_ENTITAS,
                'KODE_NEGARA' => $value->KODE_NEGARA,
                'NIPER_ENTITAS' => $value->NIPER_ENTITAS,
                'ID_VENDOR' => $value->ID_VENDOR,
                'ID_KANTOR' => $value->ID_KANTOR,
                'TYPE_FP' => $value->TYPE_FP,
            ];
        }
        if (!empty($entitas_new)) {
            $this->m_codeigniter->insert_batch('ciesa_entitas', $entitas_new);
        }

        $dokumen = $this->db->get_where('ciesa_dokumen', ['NOMOR_AJU' => $header->NOMOR_AJU])->result();
        $dokumen_new = [];
        foreach ($dokumen as $key => $value) {
            $dokumen_new[] = [
                'NOMOR_AJU' => $newAju,
                'SERI' => $value->SERI,
                'KODE_DOKUMEN' => $value->KODE_DOKUMEN,
                'NOMOR_DOKUMEN' => $value->NOMOR_DOKUMEN,
                'TANGGAL_DOKUMEN' => $value->TANGGAL_DOKUMEN,
                'KODE_FASILITAS' => $value->KODE_FASILITAS,
                'KODE_IJIN' => $value->KODE_IJIN
            ];
        }
        if (!empty($dokumen_new)) {
            $this->m_codeigniter->insert_batch('ciesa_dokumen', $dokumen_new);
        }

        $pengangkut = $this->db->get_where('ciesa_pengangkut', ['NOMOR_AJU' => $header->NOMOR_AJU])->result();
        $pengangkut_new = [];
        foreach ($pengangkut as $key => $value) {
            $pengangkut_new[] = [
                'NOMOR_AJU' => $newAju,
                'SERI' => $value->SERI,
                'KODE_CARA_ANGKUT' => $value->KODE_CARA_ANGKUT,
                'NAMA_PENGANGKUT' => $value->NAMA_PENGANGKUT,
                'NOMOR_PENGANGKUT' => $value->NOMOR_PENGANGKUT,
                'KODE_BENDERA' => $value->KODE_BENDERA,
                'CALL_SIGN' => $value->CALL_SIGN,
                'FLAG_ANGKUT_PLB' => $value->FLAG_ANGKUT_PLB,
            ];
        }
        if (!empty($pengangkut_new)) {
            $this->m_codeigniter->insert_batch('ciesa_pengangkut', $pengangkut_new);
        }

        $kemasan = $this->db->get_where('ciesa_kemasan', ['NOMOR_AJU' => $header->NOMOR_AJU])->result();
        $kemasan_new = [];
        foreach ($kemasan as $key => $value) {
            $kemasan_new[] = [
                'NOMOR_AJU' => $newAju,
                'SERI' => $value->SERI,
                'KODE_KEMASAN' => $value->KODE_KEMASAN,
                'JUMLAH_KEMASAN' => $value->JUMLAH_KEMASAN,
                'MEREK' => $value->MEREK,
            ];
        }
        if (!empty($kemasan_new)) {
            $this->m_codeigniter->insert_batch('ciesa_kemasan', $kemasan_new);
        }

        $kontainer = $this->db->get_where('ciesa_kontainer', ['NOMOR_AJU' => $header->NOMOR_AJU])->result();
        $kontainer_new = [];
        foreach ($kontainer as $key => $value) {
            $kontainer_new[] = [
                'NOMOR_AJU' => $newAju,
                'SERI' => $value->SERI,
                'NOMOR_KONTAINER' => $value->NOMOR_KONTAINER,
                'KODE_UKURAN_KONTAINER' => $value->KODE_UKURAN_KONTAINER,
                'KODE_JENIS_KONTAINER' => $value->KODE_JENIS_KONTAINER,
                'KODE_TIPE_KONTAINER' => $value->KODE_TIPE_KONTAINER,
            ];
        }
        if (!empty($kontainer_new)) {
            $this->m_codeigniter->insert_batch('ciesa_kontainer', $kontainer_new);
        }

        $barang = $this->db->get_where('ciesa_barang', ['NOMOR_AJU' => $header->NOMOR_AJU])->result();
        foreach ($barang as $key_barang => $value_barang) {
            $barang_new = [
                'NOMOR_AJU' => $newAju,
                'ID_REFBARANG' => $value_barang->ID_REFBARANG,
                'SERI_BARANG' => $value_barang->SERI_BARANG,
                'HS' => $value_barang->HS,
                'KODE_BARANG' => $value_barang->KODE_BARANG,
                'URAIAN' => $value_barang->URAIAN,
                'MEREK' => $value_barang->MEREK,
                'TIPE' => $value_barang->TIPE,
                'UKURAN' => $value_barang->UKURAN,
                'SPESIFIKASI_LAIN' => $value_barang->SPESIFIKASI_LAIN,
                'KODE_SATUAN' => $value_barang->KODE_SATUAN,
                'JUMLAH_SATUAN' => $value_barang->JUMLAH_SATUAN,
                'KODE_KEMASAN' => $value_barang->KODE_KEMASAN,
                'JUMLAH_KEMASAN' => $value_barang->JUMLAH_KEMASAN,
                'KODE_DOKUMEN_ASAL' => $value_barang->KODE_DOKUMEN_ASAL,
                'KODE_KANTOR_ASAL' => $value_barang->KODE_KANTOR_ASAL,
                'NOMOR_DAFTAR_ASAL' => $value_barang->NOMOR_DAFTAR_ASAL,
                'TANGGAL_DAFTAR_ASAL' => $value_barang->TANGGAL_DAFTAR_ASAL,
                'NOMOR_AJU_ASAL' => $value_barang->NOMOR_AJU_ASAL,
                'SERI_BARANG_ASAL' => $value_barang->SERI_BARANG_ASAL,
                'NETTO' => $value_barang->NETTO,
                'BRUTO' => $value_barang->BRUTO,
                'VOLUME' => $value_barang->VOLUME,
                'SALDO_AWAL' => $value_barang->SALDO_AWAL,
                'SALDO_AKHIR' => $value_barang->SALDO_AKHIR,
                'JUMLAH_REALISASI' => $value_barang->JUMLAH_REALISASI,
                'CIF' => $value_barang->CIF,
                'CIF_RUPIAH' => $value_barang->CIF_RUPIAH,
                'NDPBM' => $value_barang->NDPBM,
                'FOB' => $value_barang->FOB,
                'ASURANSI' => $value_barang->ASURANSI,
                'FREIGHT' => $value_barang->FREIGHT,
                'NILAI_TAMBAH' => $value_barang->NILAI_TAMBAH,
                'DISKON' => $value_barang->DISKON,
                'HARGA_PENYERAHAN' => $value_barang->HARGA_PENYERAHAN,
                'HARGA_PEROLEHAN' => $value_barang->HARGA_PEROLEHAN,
                'HARGA_SATUAN' => $value_barang->HARGA_SATUAN,
                'HARGA_EKSPOR' => $value_barang->HARGA_EKSPOR,
                'HARGA_PATOKAN' => $value_barang->HARGA_PATOKAN,
                'NILAI_BARANG' => $value_barang->NILAI_BARANG,
                'NILAI_JASA' => $value_barang->NILAI_JASA,
                'NILAI_DANA_SAWIT' => $value_barang->NILAI_DANA_SAWIT,
                'NILAI_DEVISA' => $value_barang->NILAI_DEVISA,
                'PERSENTASE_IMPOR' => $value_barang->PERSENTASE_IMPOR,
                'KODE_ASAL_BARANG' => $value_barang->KODE_ASAL_BARANG,
                'KODE_DAERAH_ASAL' => $value_barang->KODE_DAERAH_ASAL,
                'KODE_GUNA_BARANG' => $value_barang->KODE_GUNA_BARANG,
                'KODE_JENIS_NILAI' => $value_barang->KODE_JENIS_NILAI,
                'JATUH_TEMPO_ROYALTI' => $value_barang->JATUH_TEMPO_ROYALTI,
                'KODE_KATEGORI_BARANG' => $value_barang->KODE_KATEGORI_BARANG,
                'KODE_KONDISI_BARANG' => $value_barang->KODE_KONDISI_BARANG,
                'KODE_NEGARA_ASAL' => $value_barang->KODE_NEGARA_ASAL,
                'KODE_PERHITUNGAN' => $value_barang->KODE_PERHITUNGAN,
                'PERNYATAAN_LARTAS' => $value_barang->PERNYATAAN_LARTAS,
                'FLAG_4_TAHUN' => $value_barang->FLAG_4_TAHUN,
                'SERI_IZIN' => $value_barang->SERI_IZIN,
                'TAHUN_PEMBUATAN' => $value_barang->TAHUN_PEMBUATAN,
                'KAPASITAS_SILINDER' => $value_barang->KAPASITAS_SILINDER,
                'KODE_BKC' => $value_barang->KODE_BKC,
                'KODE_KOMODITI_BKC' => $value_barang->KODE_KOMODITI_BKC,
                'KODE_SUB_KOMODITI_BKC' => $value_barang->KODE_SUB_KOMODITI_BKC,
                'FLAG_TIS' => $value_barang->FLAG_TIS,
                'ISI_PER_KEMASAN' => $value_barang->ISI_PER_KEMASAN,
                'JUMLAH_DILEKATKAN' => $value_barang->JUMLAH_DILEKATKAN,
                'JUMLAH_PITA_CUKAI' => $value_barang->JUMLAH_PITA_CUKAI,
                'HJE_CUKAI' => $value_barang->HJE_CUKAI,
                'TARIF_CUKAI' => $value_barang->TARIF_CUKAI,
                'KODE_JENIS_KEMASAN' => $value_barang->KODE_JENIS_KEMASAN,
                'KODE_SATUAN_BARANG' => $value_barang->KODE_SATUAN_BARANG,
                'POS_TARIF' => $value_barang->POS_TARIF,
                'KODE_ASAL_BAHAN_BAKU' => $value_barang->KODE_ASAL_BAHAN_BAKU,
                'UANG_MUKA' => $value_barang->UANG_MUKA,
            ];
            $id_barang = $this->m_codeigniter->insert_get_id('ciesa_barang', $barang_new);

            //barang tarif
            $barang_tarif = $this->db->get_where('ciesa_barangtarif', ['ID_BARANG' => $value_barang->ID])->result();
            if (!empty($barang_tarif)) {
                $barang_tarif_new = [];
                foreach ($barang_tarif as $key_barangtarif => $value_barangtarif) {
                    $barang_tarif_new[] = [
                        'ID_BARANG' => $id_barang,
                        'SORT' => $value_barangtarif->SORT,
                        'NOMOR_AJU' => $newAju,
                        'SERI_BARANG' => $value_barangtarif->SERI_BARANG,
                        'KODE_PUNGUTAN' => $value_barangtarif->KODE_PUNGUTAN,
                        'KODE_TARIF' => $value_barangtarif->KODE_TARIF,
                        'TARIF' => $value_barangtarif->TARIF,
                        'KODE_FASILITAS' => $value_barangtarif->KODE_FASILITAS,
                        'TARIF_FASILITAS' => $value_barangtarif->TARIF_FASILITAS,
                        'NILAI_BAYAR' => $value_barangtarif->NILAI_BAYAR,
                        'NILAI_FASILITAS' => $value_barangtarif->NILAI_FASILITAS,
                        'NILAI_SUDAH_DILUNASI' => $value_barangtarif->NILAI_SUDAH_DILUNASI,
                        'KODE_SATUAN' => $value_barangtarif->KODE_SATUAN,
                        'JUMLAH_SATUAN' => $value_barangtarif->JUMLAH_SATUAN,
                        'FLAG_BMT_SEMENTARA' => $value_barangtarif->FLAG_BMT_SEMENTARA,
                        'KODE_KOMODITI_CUKAI' => $value_barangtarif->KODE_KOMODITI_CUKAI,
                        'KODE_SUB_KOMODITI_CUKAI' => $value_barangtarif->KODE_SUB_KOMODITI_CUKAI,
                        'FLAG_TIS' => $value_barangtarif->FLAG_TIS,
                        'FLAG_PELEKATAN' => $value_barangtarif->FLAG_PELEKATAN,
                        'KODE_KEMASAN' => $value_barangtarif->KODE_KEMASAN,
                        'JUMLAH_KEMASAN' => $value_barangtarif->JUMLAH_KEMASAN,
                    ];
                }
                $this->m_codeigniter->insert_batch('ciesa_barangtarif', $barang_tarif_new);
            }

            //bahan baku
            $bahan_baku = $this->db->get_where('ciesa_bahanbaku', ['ID_BARANG' => $value_barang->ID])->result();
            if (!empty($bahan_baku)) {
                foreach ($bahan_baku as $key_bahan_baku => $value_bahan_baku) {
                    $bahan_baku_new = [
                        'ID_BARANG' => $id_barang,
                        'NOMOR_AJU' => $newAju,
                        'ID_REFBARANG' => $value_bahan_baku->ID_REFBARANG,
                        'SERI_BARANG' => $value_bahan_baku->SERI_BARANG,
                        'SERI_BAHAN_BAKU' => $value_bahan_baku->SERI_BAHAN_BAKU,
                        'KODE_ASAL_BAHAN_BAKU' => $value_bahan_baku->KODE_ASAL_BAHAN_BAKU,
                        'HS' => $value_bahan_baku->HS,
                        'KODE_BARANG' => $value_bahan_baku->KODE_BARANG,
                        'URAIAN' => $value_bahan_baku->URAIAN,
                        'MEREK' => $value_bahan_baku->MEREK,
                        'TIPE' => $value_bahan_baku->TIPE,
                        'UKURAN' => $value_bahan_baku->UKURAN,
                        'SPESIFIKASI_LAIN' => $value_bahan_baku->SPESIFIKASI_LAIN,
                        'KODE_SATUAN' => $value_bahan_baku->KODE_SATUAN,
                        'JUMLAH_SATUAN' => $value_bahan_baku->JUMLAH_SATUAN,
                        'KODE_KEMASAN' => $value_bahan_baku->KODE_KEMASAN,
                        'JUMLAH_KEMASAN' => $value_bahan_baku->JUMLAH_KEMASAN,
                        'KODE_DOKUMEN_ASAL' => $value_bahan_baku->KODE_DOKUMEN_ASAL,
                        'KODE_KANTOR_ASAL' => $value_bahan_baku->KODE_KANTOR_ASAL,
                        'NOMOR_DAFTAR_ASAL' => $value_bahan_baku->NOMOR_DAFTAR_ASAL,
                        'TANGGAL_DAFTAR_ASAL' => $value_bahan_baku->TANGGAL_DAFTAR_ASAL,
                        'NOMOR_AJU_ASAL' => $value_bahan_baku->NOMOR_AJU_ASAL,
                        'SERI_BARANG_ASAL' => $value_bahan_baku->SERI_BARANG_ASAL,
                        'NETTO' => $value_bahan_baku->NETTO,
                        'BRUTO' => $value_bahan_baku->BRUTO,
                        'VOLUME' => $value_bahan_baku->VOLUME,
                        'CIF' => $value_bahan_baku->CIF,
                        'CIF_RUPIAH' => $value_bahan_baku->CIF_RUPIAH,
                        'NDPBM' => $value_bahan_baku->NDPBM,
                        'HARGA_PENYERAHAN' => $value_bahan_baku->HARGA_PENYERAHAN,
                        'HARGA_PEROLEHAN' => $value_bahan_baku->HARGA_PEROLEHAN,
                        'NILAI_JASA' => $value_bahan_baku->NILAI_JASA,
                        'SERI_IZIN' => $value_bahan_baku->SERI_IZIN,
                        'KODE_BKC' => $value_bahan_baku->KODE_BKC,
                        'KODE_KOMODITI_BKC' => $value_bahan_baku->KODE_KOMODITI_BKC,
                        'KODE_SUB_KOMODITI_BKC' => $value_bahan_baku->KODE_SUB_KOMODITI_BKC,
                        'FLAG_TIS' => $value_bahan_baku->FLAG_TIS,
                        'ISI_PER_KEMASAN' => $value_bahan_baku->ISI_PER_KEMASAN,
                        'JUMLAH_DILEKATKAN' => $value_bahan_baku->JUMLAH_DILEKATKAN,
                        'JUMLAH_PITA_CUKAI' => $value_bahan_baku->JUMLAH_PITA_CUKAI,
                        'HJE_CUKAI' => $value_bahan_baku->HJE_CUKAI,
                        'TARIF_CUKAI' => $value_bahan_baku->TARIF_CUKAI,
                        'POS_TARIF' => $value_bahan_baku->POS_TARIF,
                        'KODE_DOKUMEN' => $value_bahan_baku->KODE_DOKUMEN,
                        'KODE_KANTOR' => $value_bahan_baku->KODE_KANTOR
                    ];
                    $id_bahan_baku = $this->m_codeigniter->insert_get_id('ciesa_bahanbaku', $bahan_baku_new);

                    $bahan_bakutarif = $this->db->get_where('ciesa_bahanbakutarif', ['ID_BAHANBAKU' => $value_bahan_baku->ID])->result();
                    if (!empty($bahan_bakutarif)) {
                        $bahan_bakutarif_new = [];
                        foreach ($bahan_bakutarif as $key_bahan_bakutarif => $value_bahan_bakutarif) {
                            $bahan_bakutarif_new[] = [
                                'ID_BAHANBAKU' => $id_bahan_baku,
                                'NOMOR_AJU' => $newAju,
                                'SERI_BARANG' => $value_bahan_bakutarif->SERI_BARANG,
                                'SERI_BAHAN_BAKU' => $value_bahan_bakutarif->SERI_BAHAN_BAKU,
                                'KODE_ASAL_BAHAN_BAKU' => $value_bahan_bakutarif->KODE_ASAL_BAHAN_BAKU,
                                'KODE_PUNGUTAN' => $value_bahan_bakutarif->KODE_PUNGUTAN,
                                'KODE_TARIF' => $value_bahan_bakutarif->KODE_TARIF,
                                'TARIF' => $value_bahan_bakutarif->TARIF,
                                'KODE_FASILITAS' => $value_bahan_bakutarif->KODE_FASILITAS,
                                'TARIF_FASILITAS' => $value_bahan_bakutarif->TARIF_FASILITAS,
                                'NILAI_BAYAR' => $value_bahan_bakutarif->NILAI_BAYAR,
                                'NILAI_FASILITAS' => $value_bahan_bakutarif->NILAI_FASILITAS,
                                'NILAI_SUDAH_DILUNASI' => $value_bahan_bakutarif->NILAI_SUDAH_DILUNASI,
                                'KODE_SATUAN' => $value_bahan_bakutarif->KODE_SATUAN,
                                'JUMLAH_SATUAN' => $value_bahan_bakutarif->JUMLAH_SATUAN,
                                'FLAG_BMT_SEMENTARA' => $value_bahan_bakutarif->FLAG_BMT_SEMENTARA,
                                'KODE_KOMODITI_CUKAI' => $value_bahan_bakutarif->KODE_KOMODITI_CUKAI,
                                'KODE_SUB_KOMODITI_CUKAI' => $value_bahan_bakutarif->KODE_SUB_KOMODITI_CUKAI,
                                'FLAG_TIS' => $value_bahan_bakutarif->FLAG_TIS,
                                'FLAG_PELEKATAN' => $value_bahan_bakutarif->FLAG_PELEKATAN,
                                'KODE_KEMASAN' => $value_bahan_bakutarif->KODE_KEMASAN,
                                'KODE_SUB_KOMODITI_CUKAI_DUP' => $value_bahan_bakutarif->KODE_SUB_KOMODITI_CUKAI_DUP,
                                'FLAG_TIS_DUP' => $value_bahan_bakutarif->FLAG_TIS_DUP,
                                'FLAG_PELEKATAN_DUP' => $value_bahan_bakutarif->FLAG_PELEKATAN_DUP,
                                'KODE_KEMASAN_DUP' => $value_bahan_bakutarif->KODE_KEMASAN_DUP,
                                'JUMLAH_KEMASAN' => $value_bahan_bakutarif->JUMLAH_KEMASAN,
                            ];
                        }
                        $this->m_codeigniter->insert_batch('ciesa_bahanbakutarif', $bahan_bakutarif_new);
                    }
                }
            }
        }

        $pungutan = $this->db->get_where('ciesa_pungutan', ['NOMOR_AJU' => $header->NOMOR_AJU])->result();
        $pungutan_new = [];
        foreach ($pungutan as $key => $value) {
            $pungutan_new[] = [
                'NOMOR_AJU' => $newAju,
                'KODE_FASILITAS_TARIF' => $value->KODE_FASILITAS_TARIF,
                'KODE_JENIS_PUNGUTAN' => $value->KODE_JENIS_PUNGUTAN,
                'NILAI_PUNGUTAN' => $value->NILAI_PUNGUTAN,
            ];
        }
        if (!empty($pungutan_new)) {
            $this->m_codeigniter->insert_batch('ciesa_pungutan', $pungutan_new);
        }

        $output =  ['status' => true, 'message' => 'Sukses Copy Data Dokumen ' . $newAju];
        echo json_encode($output);
    }


    public function detailStatus()
    {
        $this->load->model('m_datastatus');
        $nomor_aju = $this->input->post('nomorAju');
        status_by_aju($nomor_aju);
        $data['detail'] = $this->m_datastatus->getDetail($nomor_aju);

        $output = $this->load->view('bc25/detail-status', $data, true);

        echo json_encode($output);
    }

    function copySecBarang25()
    {
        $id = $this->input->post('id');
        $barang = $this->db->get_where('ciesa_barang', ['ID' => $id])->row();
        $nomorAju = $barang->NOMOR_AJU;
        $get_seri = $this->db->query("select max(SERI_BARANG) as SERI from ciesa_barang where NOMOR_AJU = '$nomorAju'")->row();

        $barang_new = [
            'NOMOR_AJU' => $nomorAju,
            'ID_REFBARANG' => $barang->ID_REFBARANG,
            'SERI_BARANG' => $get_seri->SERI + 1,
            'HS' => $barang->HS,
            'KODE_BARANG' => $barang->KODE_BARANG,
            'URAIAN' => $barang->URAIAN,
            'MEREK' => $barang->MEREK,
            'TIPE' => $barang->TIPE,
            'UKURAN' => $barang->UKURAN,
            'SPESIFIKASI_LAIN' => $barang->SPESIFIKASI_LAIN,
            'KODE_SATUAN' => $barang->KODE_SATUAN,
            'JUMLAH_SATUAN' => $barang->JUMLAH_SATUAN,
            'KODE_KEMASAN' => $barang->KODE_KEMASAN,
            'JUMLAH_KEMASAN' => $barang->JUMLAH_KEMASAN,
            'KODE_DOKUMEN_ASAL' => $barang->KODE_DOKUMEN_ASAL,
            'KODE_KANTOR_ASAL' => $barang->KODE_KANTOR_ASAL,
            'NOMOR_DAFTAR_ASAL' => $barang->NOMOR_DAFTAR_ASAL,
            'TANGGAL_DAFTAR_ASAL' => $barang->TANGGAL_DAFTAR_ASAL,
            'NOMOR_AJU_ASAL' => $barang->NOMOR_AJU_ASAL,
            'SERI_BARANG_ASAL' => $barang->SERI_BARANG_ASAL,
            'NETTO' => $barang->NETTO,
            'BRUTO' => $barang->BRUTO,
            'VOLUME' => $barang->VOLUME,
            'SALDO_AWAL' => $barang->SALDO_AWAL,
            'SALDO_AKHIR' => $barang->SALDO_AKHIR,
            'JUMLAH_REALISASI' => $barang->JUMLAH_REALISASI,
            'CIF' => $barang->CIF,
            'CIF_RUPIAH' => $barang->CIF_RUPIAH,
            'NDPBM' => $barang->NDPBM,
            'FOB' => $barang->FOB,
            'ASURANSI' => $barang->ASURANSI,
            'FREIGHT' => $barang->FREIGHT,
            'NILAI_TAMBAH' => $barang->NILAI_TAMBAH,
            'DISKON' => $barang->DISKON,
            'HARGA_PENYERAHAN' => $barang->HARGA_PENYERAHAN,
            'HARGA_PEROLEHAN' => $barang->HARGA_PEROLEHAN,
            'HARGA_SATUAN' => $barang->HARGA_SATUAN,
            'HARGA_EKSPOR' => $barang->HARGA_EKSPOR,
            'HARGA_PATOKAN' => $barang->HARGA_PATOKAN,
            'NILAI_BARANG' => $barang->NILAI_BARANG,
            'NILAI_JASA' => $barang->NILAI_JASA,
            'NILAI_DANA_SAWIT' => $barang->NILAI_DANA_SAWIT,
            'NILAI_DEVISA' => $barang->NILAI_DEVISA,
            'PERSENTASE_IMPOR' => $barang->PERSENTASE_IMPOR,
            'KODE_ASAL_BARANG' => $barang->KODE_ASAL_BARANG,
            'KODE_DAERAH_ASAL' => $barang->KODE_DAERAH_ASAL,
            'KODE_GUNA_BARANG' => $barang->KODE_GUNA_BARANG,
            'KODE_JENIS_NILAI' => $barang->KODE_JENIS_NILAI,
            'JATUH_TEMPO_ROYALTI' => $barang->JATUH_TEMPO_ROYALTI,
            'KODE_KATEGORI_BARANG' => $barang->KODE_KATEGORI_BARANG,
            'KODE_KONDISI_BARANG' => $barang->KODE_KONDISI_BARANG,
            'KODE_NEGARA_ASAL' => $barang->KODE_NEGARA_ASAL,
            'KODE_PERHITUNGAN' => $barang->KODE_PERHITUNGAN,
            'PERNYATAAN_LARTAS' => $barang->PERNYATAAN_LARTAS,
            'FLAG_4_TAHUN' => $barang->FLAG_4_TAHUN,
            'SERI_IZIN' => $barang->SERI_IZIN,
            'TAHUN_PEMBUATAN' => $barang->TAHUN_PEMBUATAN,
            'KAPASITAS_SILINDER' => $barang->KAPASITAS_SILINDER,
            'KODE_BKC' => $barang->KODE_BKC,
            'KODE_KOMODITI_BKC' => $barang->KODE_KOMODITI_BKC,
            'KODE_SUB_KOMODITI_BKC' => $barang->KODE_SUB_KOMODITI_BKC,
            'FLAG_TIS' => $barang->FLAG_TIS,
            'ISI_PER_KEMASAN' => $barang->ISI_PER_KEMASAN,
            'JUMLAH_DILEKATKAN' => $barang->JUMLAH_DILEKATKAN,
            'JUMLAH_PITA_CUKAI' => $barang->JUMLAH_PITA_CUKAI,
            'HJE_CUKAI' => $barang->HJE_CUKAI,
            'TARIF_CUKAI' => $barang->TARIF_CUKAI,
            'KODE_JENIS_KEMASAN' => $barang->KODE_JENIS_KEMASAN,
            'KODE_SATUAN_BARANG' => $barang->KODE_SATUAN_BARANG,
            'POS_TARIF' => $barang->POS_TARIF,
            'KODE_ASAL_BAHAN_BAKU' => $barang->KODE_ASAL_BAHAN_BAKU,
            'UANG_MUKA' => $barang->UANG_MUKA,
        ];
        $id_barang = $this->m_codeigniter->insert_get_id('ciesa_barang', $barang_new);

        //barang tarif
        $barang_tarif = $this->db->get_where('ciesa_barangtarif', ['ID_BARANG' => $barang->ID])->result();
        if (!empty($barang_tarif)) {
            $barang_tarif_new = [];
            foreach ($barang_tarif as $key_barangtarif => $value_barangtarif) {
                $barang_tarif_new[] = [
                    'ID_BARANG' => $id_barang,
                    'SORT' => $value_barangtarif->SORT,
                    'NOMOR_AJU' => $nomorAju,
                    'SERI_BARANG' => $get_seri->SERI + 1,
                    'KODE_PUNGUTAN' => $value_barangtarif->KODE_PUNGUTAN,
                    'KODE_TARIF' => $value_barangtarif->KODE_TARIF,
                    'TARIF' => $value_barangtarif->TARIF,
                    'KODE_FASILITAS' => $value_barangtarif->KODE_FASILITAS,
                    'TARIF_FASILITAS' => $value_barangtarif->TARIF_FASILITAS,
                    'NILAI_BAYAR' => $value_barangtarif->NILAI_BAYAR,
                    'NILAI_FASILITAS' => $value_barangtarif->NILAI_FASILITAS,
                    'NILAI_SUDAH_DILUNASI' => $value_barangtarif->NILAI_SUDAH_DILUNASI,
                    'KODE_SATUAN' => $value_barangtarif->KODE_SATUAN,
                    'JUMLAH_SATUAN' => $value_barangtarif->JUMLAH_SATUAN,
                    'FLAG_BMT_SEMENTARA' => $value_barangtarif->FLAG_BMT_SEMENTARA,
                    'KODE_KOMODITI_CUKAI' => $value_barangtarif->KODE_KOMODITI_CUKAI,
                    'KODE_SUB_KOMODITI_CUKAI' => $value_barangtarif->KODE_SUB_KOMODITI_CUKAI,
                    'FLAG_TIS' => $value_barangtarif->FLAG_TIS,
                    'FLAG_PELEKATAN' => $value_barangtarif->FLAG_PELEKATAN,
                    'KODE_KEMASAN' => $value_barangtarif->KODE_KEMASAN,
                    'JUMLAH_KEMASAN' => $value_barangtarif->JUMLAH_KEMASAN,
                ];
            }
            $this->m_codeigniter->insert_batch('ciesa_barangtarif', $barang_tarif_new);
        }

        //bahan baku
        $bahan_baku = $this->db->get_where('ciesa_bahanbaku', ['ID_BARANG' => $barang->ID])->result();
        if (!empty($bahan_baku)) {
            foreach ($bahan_baku as $key_bahan_baku => $value_bahan_baku) {
                $bahan_baku_new = [
                    'ID_BARANG' => $id_barang,
                    'ID_REFBARANG' => $value_bahan_baku->ID_REFBARANG,
                    'NOMOR_AJU' => $nomorAju,
                    'SERI_BARANG' => $get_seri->SERI + 1,
                    'SERI_BAHAN_BAKU' => $value_bahan_baku->SERI_BAHAN_BAKU,
                    'KODE_ASAL_BAHAN_BAKU' => $value_bahan_baku->KODE_ASAL_BAHAN_BAKU,
                    'HS' => $value_bahan_baku->HS,
                    'KODE_BARANG' => $value_bahan_baku->KODE_BARANG,
                    'URAIAN' => $value_bahan_baku->URAIAN,
                    'MEREK' => $value_bahan_baku->MEREK,
                    'TIPE' => $value_bahan_baku->TIPE,
                    'UKURAN' => $value_bahan_baku->UKURAN,
                    'SPESIFIKASI_LAIN' => $value_bahan_baku->SPESIFIKASI_LAIN,
                    'KODE_SATUAN' => $value_bahan_baku->KODE_SATUAN,
                    'JUMLAH_SATUAN' => $value_bahan_baku->JUMLAH_SATUAN,
                    'KODE_KEMASAN' => $value_bahan_baku->KODE_KEMASAN,
                    'JUMLAH_KEMASAN' => $value_bahan_baku->JUMLAH_KEMASAN,
                    'KODE_DOKUMEN_ASAL' => $value_bahan_baku->KODE_DOKUMEN_ASAL,
                    'KODE_KANTOR_ASAL' => $value_bahan_baku->KODE_KANTOR_ASAL,
                    'NOMOR_DAFTAR_ASAL' => $value_bahan_baku->NOMOR_DAFTAR_ASAL,
                    'TANGGAL_DAFTAR_ASAL' => $value_bahan_baku->TANGGAL_DAFTAR_ASAL,
                    'NOMOR_AJU_ASAL' => $value_bahan_baku->NOMOR_AJU_ASAL,
                    'SERI_BARANG_ASAL' => $value_bahan_baku->SERI_BARANG_ASAL,
                    'NETTO' => $value_bahan_baku->NETTO,
                    'BRUTO' => $value_bahan_baku->BRUTO,
                    'VOLUME' => $value_bahan_baku->VOLUME,
                    'CIF' => $value_bahan_baku->CIF,
                    'CIF_RUPIAH' => $value_bahan_baku->CIF_RUPIAH,
                    'NDPBM' => $value_bahan_baku->NDPBM,
                    'HARGA_PENYERAHAN' => $value_bahan_baku->HARGA_PENYERAHAN,
                    'HARGA_PEROLEHAN' => $value_bahan_baku->HARGA_PEROLEHAN,
                    'NILAI_JASA' => $value_bahan_baku->NILAI_JASA,
                    'SERI_IZIN' => $value_bahan_baku->SERI_IZIN,
                    'KODE_BKC' => $value_bahan_baku->KODE_BKC,
                    'KODE_KOMODITI_BKC' => $value_bahan_baku->KODE_KOMODITI_BKC,
                    'KODE_SUB_KOMODITI_BKC' => $value_bahan_baku->KODE_SUB_KOMODITI_BKC,
                    'FLAG_TIS' => $value_bahan_baku->FLAG_TIS,
                    'ISI_PER_KEMASAN' => $value_bahan_baku->ISI_PER_KEMASAN,
                    'JUMLAH_DILEKATKAN' => $value_bahan_baku->JUMLAH_DILEKATKAN,
                    'JUMLAH_PITA_CUKAI' => $value_bahan_baku->JUMLAH_PITA_CUKAI,
                    'HJE_CUKAI' => $value_bahan_baku->HJE_CUKAI,
                    'TARIF_CUKAI' => $value_bahan_baku->TARIF_CUKAI,
                    'POS_TARIF' => $value_bahan_baku->POS_TARIF,
                    'KODE_DOKUMEN' => $value_bahan_baku->KODE_DOKUMEN,
                    'KODE_KANTOR' => $value_bahan_baku->KODE_KANTOR
                ];
                $id_bahan_baku = $this->m_codeigniter->insert_get_id('ciesa_bahanbaku', $bahan_baku_new);

                $bahan_bakutarif = $this->db->get_where('ciesa_bahanbakutarif', ['ID_BAHANBAKU' => $value_bahan_baku->ID])->result();
                if (!empty($bahan_bakutarif)) {
                    $bahan_bakutarif_new = [];
                    foreach ($bahan_bakutarif as $key_bahan_bakutarif => $value_bahan_bakutarif) {
                        $bahan_bakutarif_new[] = [
                            'ID_BAHANBAKU' => $id_bahan_baku,
                            'NOMOR_AJU' => $nomorAju,
                            'SERI_BARANG' => $get_seri->SERI + 1,
                            'SERI_BAHAN_BAKU' => $value_bahan_bakutarif->SERI_BAHAN_BAKU,
                            'KODE_ASAL_BAHAN_BAKU' => $value_bahan_bakutarif->KODE_ASAL_BAHAN_BAKU,
                            'KODE_PUNGUTAN' => $value_bahan_bakutarif->KODE_PUNGUTAN,
                            'KODE_TARIF' => $value_bahan_bakutarif->KODE_TARIF,
                            'TARIF' => $value_bahan_bakutarif->TARIF,
                            'KODE_FASILITAS' => $value_bahan_bakutarif->KODE_FASILITAS,
                            'TARIF_FASILITAS' => $value_bahan_bakutarif->TARIF_FASILITAS,
                            'NILAI_BAYAR' => $value_bahan_bakutarif->NILAI_BAYAR,
                            'NILAI_FASILITAS' => $value_bahan_bakutarif->NILAI_FASILITAS,
                            'NILAI_SUDAH_DILUNASI' => $value_bahan_bakutarif->NILAI_SUDAH_DILUNASI,
                            'KODE_SATUAN' => $value_bahan_bakutarif->KODE_SATUAN,
                            'JUMLAH_SATUAN' => $value_bahan_bakutarif->JUMLAH_SATUAN,
                            'FLAG_BMT_SEMENTARA' => $value_bahan_bakutarif->FLAG_BMT_SEMENTARA,
                            'KODE_KOMODITI_CUKAI' => $value_bahan_bakutarif->KODE_KOMODITI_CUKAI,
                            'KODE_SUB_KOMODITI_CUKAI' => $value_bahan_bakutarif->KODE_SUB_KOMODITI_CUKAI,
                            'FLAG_TIS' => $value_bahan_bakutarif->FLAG_TIS,
                            'FLAG_PELEKATAN' => $value_bahan_bakutarif->FLAG_PELEKATAN,
                            'KODE_KEMASAN' => $value_bahan_bakutarif->KODE_KEMASAN,
                            'KODE_SUB_KOMODITI_CUKAI_DUP' => $value_bahan_bakutarif->KODE_SUB_KOMODITI_CUKAI_DUP,
                            'FLAG_TIS_DUP' => $value_bahan_bakutarif->FLAG_TIS_DUP,
                            'FLAG_PELEKATAN_DUP' => $value_bahan_bakutarif->FLAG_PELEKATAN_DUP,
                            'KODE_KEMASAN_DUP' => $value_bahan_bakutarif->KODE_KEMASAN_DUP,
                            'JUMLAH_KEMASAN' => $value_bahan_bakutarif->JUMLAH_KEMASAN,
                        ];
                    }
                    $this->m_codeigniter->insert_batch('ciesa_bahanbakutarif', $bahan_bakutarif_new);
                }
            }
        }

        $output =  ['status' => true, 'message' => 'Data Berhasil Di Simpan Pada Lokal Server'];
        echo json_encode($output);
    }
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kantor extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        auth(true);
    }

    public function index()
    {
        $this->load->model('m_codeigniter');
        $data = [
            'title'         => 'Master Kantor',
            'sidebar'       => 'kantor',
            'label'         => ['Settings', 'Kantor'],
            'content'       => access(3.3) ? 'kantor/index.php' : '403.php',
            'vendor_js'     => [
                'assets/js/kantor.js'
            ]
        ];
        $this->load->view('apps', $data);
    }

    public function addKantor()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_KANTOR' => strtoupper($post['kode_kantor']),
            'NPWP' => strtoupper($post['npwp']),
            'NAMA_KANTOR' => strtoupper($post['nama_kantor']),
            'ALAMAT_KANTOR' => strtoupper($post['alamat_kantor']),
            'NO_IZIN_TPB' => strtoupper($post['no_izin_tpb']),
            'TANGGAL_IZIN_TPB' => $post['tanggal_izin_tpb'],
            'NIB' => strtoupper($post['nib']),
            'TEMPAT_PERNYATAAN' => strtoupper($post['tempat_pernyataan']),
            'PIC_PERNYATAAN' => strtoupper($post['pic_pernyataan']),
            'JABATAN_PERNYATAAN' => strtoupper($post['jabatan_pernyataan'])
        ];

        $insert = $this->m_codeigniter->insert('kantor', $data);

        if ($insert) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Simpan Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Tambahkan',
            ];
        }

        echo json_encode($output);
    }

    public function tableKantor()
    {
        $this->load->model('m_codeigniter');
        $data['list'] = $this->m_codeigniter->get('kantor')->result();

        $output = $this->load->view('kantor/table-kantor', $data, true);
        echo json_encode($output);
    }

    public function dataUpdateKantor()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $data['update'] = $this->m_codeigniter->get_where('kantor', ['ID' => $id])->row();

        $output = $this->load->view('kantor/update-kantor', $data, true);
        echo json_encode($output);
    }

    public function updateKantor()
    {
        $this->load->model('m_codeigniter');
        $post = $this->input->post();
        $data = [
            'KODE_KANTOR' => strtoupper($post['kode_kantor']),
            'NPWP' => strtoupper($post['npwp']),
            'NAMA_KANTOR' => strtoupper($post['nama_kantor']),
            'ALAMAT_KANTOR' => strtoupper($post['alamat_kantor']),
            'NO_IZIN_TPB' => strtoupper($post['no_izin_tpb']),
            'TANGGAL_IZIN_TPB' => $post['tanggal_izin_tpb'],
            'NIB' => strtoupper($post['nib']),
            'TEMPAT_PERNYATAAN' => strtoupper($post['tempat_pernyataan']),
            'PIC_PERNYATAAN' => strtoupper($post['pic_pernyataan']),
            'JABATAN_PERNYATAAN' => strtoupper($post['jabatan_pernyataan'])
        ];
        $update = $this->m_codeigniter->update('kantor', $data, ['ID' => $post['id']]);

        if ($update) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Update Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Update',
            ];
        }

        echo json_encode($output);
    }

    public function deleteKantor()
    {
        $this->load->model('m_codeigniter');
        $id = $this->input->post('id');
        $delete = $this->m_codeigniter->delete('kantor', ['ID' => $id]);

        if ($delete) {
            $output =  [
                'status' => true,
                'message' => 'Data Berhasil Di Delete Pada Lokal Server',
            ];
        } else {
            $output =  [
                'status' => false,
                'message' => 'Tidak Ada Data Yang Di Delete',
            ];
        }

        echo json_encode($output);
    }
}

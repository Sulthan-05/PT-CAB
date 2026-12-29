<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fasilitas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->helper(['url', 'text']);
    }

    private function data_layout()
    {
        return [
            'header' => $this->db
                ->get('website_header')
                ->row_array(),

            'navigasi' => $this->db
                ->where('is_active', 1)
                ->order_by('urutan', 'ASC')
                ->get('website_navigasi')
                ->result_array(),

            'footer' => $this->db
                ->get('website_footer')
                ->row_array()
        ];
    }

    public function index()
    {
        $data = $this->data_layout();

        $kategoriAktif = trim((string) $this->input->get('kategori', TRUE));
        $keyword = trim((string) $this->input->get('q', TRUE));

        $semua = $this->db
            ->order_by('id_fasilitas', 'DESC')
            ->get('fasilitas')
            ->result_array();

        $kategoriMap = [];
        foreach ($semua as $row) {
            $kat = trim((string) ($row['kategori'] ?? ''));
            if ($kat !== '') {
                if (!isset($kategoriMap[$kat])) {
                    $kategoriMap[$kat] = 0;
                }
                $kategoriMap[$kat]++;
            }
        }

        if ($kategoriAktif !== '' && !array_key_exists($kategoriAktif, $kategoriMap)) {
            $kategoriAktif = '';
        }

        $this->db->from('fasilitas');

        if ($kategoriAktif !== '') {
            $this->db->where('kategori', $kategoriAktif);
        }

        if ($keyword !== '') {
            $this->db->group_start();
            $this->db->like('nama_fasilitas', $keyword);
            $this->db->or_like('deskripsi', $keyword);
            $this->db->or_like('kategori', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('id_fasilitas', 'DESC');

        $data['fasilitas'] = $this->db->get()->result_array();
        $data['total_semua'] = count($semua);
        $data['kategori_map'] = $kategoriMap;
        $data['kategori_aktif'] = $kategoriAktif;
        $data['keyword'] = $keyword;
        $data['kontak_wa'] = $this->db
            ->where('status', 'Aktif')
            ->like('nama_platform', 'whatsapp')
            ->order_by('id_kontak', 'ASC')
            ->get('kontak')
            ->row_array();
        $data['banner_slides'] = $this->db
            ->where('halaman', 'fasilitas')
            ->where('is_active', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('id_gambar', 'ASC')
            ->get('website_gambar')
            ->result_array();

        $this->load->view('public/layout/header', $data);
        $this->load->view('public/layout/page_slider', $data);
        $this->load->view('public/fasilitas/fasilitas', $data);
        $this->load->view('public/layout/footer', $data);
    }
}

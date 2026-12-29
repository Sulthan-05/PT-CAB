<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Informasi extends CI_Controller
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

        $kategoriValid = ['Event', 'Lowongan Kerja', 'Informasi Perusahaan'];
        $kategoriAktif = trim((string) $this->input->get('kategori', TRUE));
        if (!in_array($kategoriAktif, $kategoriValid, TRUE)) {
            $kategoriAktif = '';
        }

        $keyword = trim((string) $this->input->get('q', TRUE));

        // Hitung jumlah per kategori untuk filter pill
        $semuaTerbit = $this->db
            ->select('kategori')
            ->where('status', 'Terbit')
            ->get('informasi')
            ->result_array();

        $jumlahKategori = [
            'semua' => count($semuaTerbit),
            'Event' => 0,
            'Lowongan Kerja' => 0,
            'Informasi Perusahaan' => 0,
        ];

        foreach ($semuaTerbit as $row) {
            if (isset($jumlahKategori[$row['kategori']])) {
                $jumlahKategori[$row['kategori']]++;
            }
        }

        $this->db->from('informasi');
        $this->db->where('status', 'Terbit');

        if ($kategoriAktif !== '') {
            $this->db->where('kategori', $kategoriAktif);
        }

        if ($keyword !== '') {
            $this->db->group_start();
            $this->db->like('judul', $keyword);
            $this->db->or_like('ringkasan', $keyword);
            $this->db->or_like('isi', $keyword);
            $this->db->or_like('lokasi', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('tanggal_mulai', 'DESC');
        $this->db->order_by('created_at', 'DESC');

        $data['informasi'] = $this->db->get()->result_array();
        $data['kategori_list'] = $kategoriValid;
        $data['kategori_aktif'] = $kategoriAktif;
        $data['keyword'] = $keyword;
        $data['jumlah_kategori'] = $jumlahKategori;
        $data['banner_slides'] = $this->db
            ->where('halaman', 'informasi')
            ->where('is_active', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('id_gambar', 'ASC')
            ->get('website_gambar')
            ->result_array();

        $this->load->view('public/layout/header', $data);
        $this->load->view('public/layout/page_slider', $data);
        $this->load->view('public/informasi/informasi', $data);
        $this->load->view('public/layout/footer', $data);
    }

    public function detail($slug)
    {
        $data = $this->data_layout();

        $this->db->from('informasi');
        $this->db->where('status', 'Terbit');

        if (ctype_digit((string) $slug)) {
            $this->db->group_start();
            $this->db->where('id_informasi', (int) $slug);
            $this->db->or_where('slug', $slug);
            $this->db->group_end();
        } else {
            $this->db->where('slug', urldecode((string) $slug));
        }

        $item = $this->db->get()->row_array();

        if (!$item) {
            show_404();
            return;
        }

        $data['item'] = $item;
        $data['lainnya'] = $this->db
            ->where('status', 'Terbit')
            ->where('id_informasi !=', (int) $item['id_informasi'])
            ->order_by('created_at', 'DESC')
            ->limit(3)
            ->get('informasi')
            ->result_array();

        $this->load->view('public/layout/header', $data);
        $this->load->view('public/informasi/detail', $data);
        $this->load->view('public/layout/footer', $data);
    }
}

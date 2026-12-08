<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->helper(['url', 'text']);
    }

    public function index()
    {
        // HEADER WEBSITE
        $data['header'] = $this->db
            ->get('website_header')
            ->row_array();

        // NAVIGASI WEBSITE
        $data['navigasi'] = $this->db
            ->where('is_active', 1)
            ->order_by('urutan', 'ASC')
            ->get('website_navigasi')
            ->result_array();

        // KONTEN BERANDA
        $data['beranda'] = $this->db
            ->get('website_beranda')
            ->row_array();

        // PROFIL PERUSAHAAN
        $data['profil'] = $this->db
            ->order_by('id_profil', 'ASC')
            ->get('profil_perusahaan')
            ->row_array();

        // FOOTER WEBSITE
        $data['footer'] = $this->db
            ->get('website_footer')
            ->row_array();

        // SEMENTARA KOSONG SAMPAI TABELNYA DIHUBUNGKAN
        $data['story'] = [];
        $data['produk'] = [];

        // TAMPILKAN HALAMAN
        $this->load->view('public/layout/header', $data);
        $this->load->view('public/beranda', $data);
        $this->load->view('public/layout/footer', $data);
    }
}

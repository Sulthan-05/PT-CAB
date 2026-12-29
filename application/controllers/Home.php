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
        $data['header'] = $this->db
            ->get('website_header')
            ->row_array();

        $data['navigasi'] = $this->db
            ->where('is_active', 1)
            ->order_by('urutan', 'ASC')
            ->get('website_navigasi')
            ->result_array();

        $data['beranda'] = $this->db
            ->get('website_beranda')
            ->row_array();

        $data['profil'] = $this->db
            ->order_by('id_profil', 'ASC')
            ->get('profil_perusahaan')
            ->row_array();

        $data['footer'] = $this->db
            ->get('website_footer')
            ->row_array();

        // Story aktif yang belum melewati 24 jam
        $data['story'] = $this->db
            ->where('status', 'Aktif')
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->order_by('created_at', 'DESC')
            ->get('story')
            ->result_array();

        // Gambar slider beranda dari Kelola Gambar
        $data['banner_slides'] = $this->db
            ->where('halaman', 'beranda')
            ->where('is_active', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('id_gambar', 'ASC')
            ->get('website_gambar')
            ->result_array();

        $data['produk'] = [];

        $this->load->view('public/layout/header', $data);
        $this->load->view('public/beranda', $data);
        $this->load->view('public/layout/footer', $data);
    }
}

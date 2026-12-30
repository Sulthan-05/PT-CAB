<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Struktur extends CI_Controller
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

        $data['profil'] = $this->db
            ->order_by('id_profil', 'ASC')
            ->get('profil_perusahaan')
            ->row_array();

        $data['anggota'] = $this->db
            ->select('a.*, p.nama AS nama_atasan, p.jabatan AS jabatan_atasan')
            ->from('anggota_struktur a')
            ->join('anggota_struktur p', 'p.id_anggota = a.id_atasan', 'left')
            ->order_by('a.level', 'ASC')
            ->order_by('a.urutan', 'ASC')
            ->order_by('a.id_anggota', 'ASC')
            ->get()
            ->result_array();

        $data['footer'] = $this->db
            ->get('website_footer')
            ->row_array();

        $data['banner_slides'] = $this->db
            ->where('halaman', 'struktur')
            ->where('is_active', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('id_gambar', 'ASC')
            ->get('website_gambar')
            ->result_array();

        $this->load->view('public/layout/header', $data);
        $this->load->view('public/layout/page_slider', $data);
        $this->load->view('public/struktur/struktur', $data);
        $this->load->view('public/layout/footer', $data);
    }
}

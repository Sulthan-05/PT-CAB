<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();

        if (!$this->session->userdata('islog')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data = [
            'judul' => 'Dashboard',
            'total_fasilitas' => $this->db->count_all('fasilitas'),
            'total_informasi' => $this->db->count_all('informasi'),
            'total_kontak' => $this->db->count_all('kontak'),
            'total_produk' => $this->db->count_all('produk'),
            'pesan_baru' => $this->db->where('status', 'Baru')->count_all_results('pesan_masuk'),
            'total_struktur' => $this->db->count_all('anggota_struktur'),
        ];

        $this->load->view('admin/dashboard', $data);
    }
}

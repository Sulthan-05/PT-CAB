<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kontak extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form', 'text']);
    }

    private function data_halaman()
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

        $data['kontak_list'] = $this->db
            ->where('status', 'Aktif')
            ->order_by('id_kontak', 'ASC')
            ->get('kontak')
            ->result_array();

        $data['jam_operasional'] = $this->db
            ->order_by("FIELD(hari_enum, 'senin','selasa','rabu','kamis','jumat','sabtu')", '', FALSE)
            ->get('jam_operasional')
            ->result_array();

        $data['footer'] = $this->db
            ->get('website_footer')
            ->row_array();

        $data['banner_slides'] = $this->db
            ->where('halaman', 'kontak')
            ->where('is_active', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('id_gambar', 'ASC')
            ->get('website_gambar')
            ->result_array();

        return $data;
    }

    public function index()
    {
        $data = $this->data_halaman();

        $this->load->view('public/layout/header', $data);
        $this->load->view('public/layout/page_slider', $data);
        $this->load->view('public/kontak/kontak', $data);
        $this->load->view('public/layout/footer', $data);
    }

    public function kirim()
    {
        if ($this->input->method() !== 'post') {
            redirect('kontak-kami');
            return;
        }

        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[100]');
        $this->form_validation->set_rules('nomor_telepon', 'Nomor Telepon', 'trim|max_length[30]');
        $this->form_validation->set_rules('subjek', 'Subjek', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('pesan', 'Pesan', 'trim|required');
        $this->form_validation->set_rules('persetujuan_privasi', 'Persetujuan Privasi', 'required');

        $this->form_validation->set_message('required', '{field} wajib diisi.');
        $this->form_validation->set_message('valid_email', 'Format {field} tidak valid.');
        $this->form_validation->set_message('max_length', '{field} maksimal {param} karakter.');

        if ($this->form_validation->run() === FALSE) {
            $data = $this->data_halaman();
            $this->load->view('public/layout/header', $data);
            $this->load->view('public/kontak/kontak', $data);
            $this->load->view('public/layout/footer', $data);
            return;
        }

        $insert = [
            'nama' => $this->input->post('nama', TRUE),
            'email' => $this->input->post('email', TRUE),
            'nomor_telepon' => $this->input->post('nomor_telepon', TRUE) ?: NULL,
            'subjek' => $this->input->post('subjek', TRUE),
            'pesan' => $this->input->post('pesan', TRUE),
            'status' => 'Baru',
            'dikirim_pada' => date('Y-m-d H:i:s'),
            'persetujuan_privasi' => 1
        ];

        $ok = $this->db->insert('pesan_masuk', $insert);

        if ($ok) {
            $this->session->set_flashdata(
                'sukses_kontak',
                'Terima kasih! Pesan Anda telah kami terima dan akan segera ditindaklanjuti oleh tim kami.'
            );
        } else {
            $this->session->set_flashdata(
                'gagal_kontak',
                'Maaf, terjadi kendala saat mengirim pesan. Silakan coba kembali.'
            );
        }

        redirect('kontak-kami#form-kontak');
    }
}

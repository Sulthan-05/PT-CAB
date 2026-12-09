<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Foot extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('M_Footer');

        if (!$this->session->userdata('islog')) {
            redirect('auth/login');
        }

        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['footer'] = $this->M_Footer->get();

        $this->load->view('layout/head');
        $this->load->view('admin/website/footer', $data);
        $this->load->view('layout/foot');
    }

    public function simpan()
    {
        $this->form_validation->set_rules(
            'deskripsi',
            'Deskripsi',
            'required|max_length[1000]'
        );

        $this->form_validation->set_rules(
            'alamat',
            'Alamat',
            'max_length[500]'
        );

        $this->form_validation->set_rules(
            'lokasi_map',
            'Lokasi Google Maps',
            'max_length[5000]|callback_validasi_lokasi_map'
        );

        $this->form_validation->set_rules(
            'telepon',
            'Telepon',
            'max_length[40]'
        );

        $this->form_validation->set_rules(
            'email',
            'Email',
            'max_length[150]|valid_email'
        );

        $this->form_validation->set_rules(
            'instagram_url',
            'Instagram',
            'max_length[255]'
        );

        $this->form_validation->set_rules(
            'facebook_url',
            'TikTok',
            'max_length[255]'
        );

        $this->form_validation->set_rules(
            'youtube_url',
            'LinkedIn',
            'max_length[255]'
        );

        $this->form_validation->set_rules(
            'copyright',
            'Copyright',
            'required|max_length[255]'
        );

        if ($this->form_validation->run() === FALSE) {
            $data['footer'] = $this->M_Footer->get();

            $this->load->view('layout/head');
            $this->load->view('admin/website/footer', $data);
            $this->load->view('layout/foot');

            return;
        }

        $simpan = [
            'deskripsi'     => $this->input->post('deskripsi', TRUE),
            'alamat'        => $this->input->post('alamat', TRUE),
            'lokasi_map'    => $this->input->post('lokasi_map', TRUE),
            'telepon'       => $this->input->post('telepon', TRUE),
            'email'         => $this->input->post('email', TRUE),
            'instagram_url' => $this->input->post('instagram_url', TRUE),
            'facebook_url'  => $this->input->post('facebook_url', TRUE),
            'youtube_url'   => $this->input->post('youtube_url', TRUE),
            'copyright'     => $this->input->post('copyright', TRUE),
        ];

        $hasil = $this->M_Footer->simpan($simpan);

        if ($hasil) {
            $this->session->set_flashdata(
                'sukses',
                'Data footer berhasil disimpan.'
            );
        } else {
            $this->session->set_flashdata(
                'gagal',
                'Gagal menyimpan data footer.'
            );
        }

        redirect('admin/foot');
    }

    /**
     * Validasi URL Google Maps Embed.
     * Kolom boleh dikosongkan.
     */
    public function validasi_lokasi_map($url)
    {
        $url = trim($url);

        if ($url === '') {
            return TRUE;
        }

        $parsed = parse_url($url);

        if (
            !$parsed ||
            empty($parsed['scheme']) ||
            empty($parsed['host']) ||
            empty($parsed['path'])
        ) {
            $this->form_validation->set_message(
                'validasi_lokasi_map',
                'Masukkan URL Google Maps Embed yang valid.'
            );

            return FALSE;
        }

        $host = strtolower($parsed['host']);
        $path = strtolower($parsed['path']);

        $hostValid = in_array(
            $host,
            ['www.google.com', 'google.com', 'maps.google.com'],
            TRUE
        );

        $pathValid = strpos($path, '/maps/embed') === 0;

        if (
            strtolower($parsed['scheme']) !== 'https' ||
            !$hostValid ||
            !$pathValid
        ) {
            $this->form_validation->set_message(
                'validasi_lokasi_map',
                'Gunakan URL Embed Google Maps dari menu Bagikan atau Sematkan peta.'
            );

            return FALSE;
        }

        return TRUE;
    }
}

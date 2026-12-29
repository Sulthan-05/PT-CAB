<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gambar extends CI_Controller
{
    private $folder = 'assets/uploads/banner/';

    private $halamanList = [
        'beranda' => 'Beranda (Carousel Utama)',
        'tentang' => 'Tentang Kami',
        'produk' => 'Produk',
        'informasi' => 'Informasi',
        'fasilitas' => 'Fasilitas',
        'struktur' => 'Jajaran Struktur',
        'kontak' => 'Kontak Kami',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form']);

        if (!$this->session->userdata('islog')) {
            redirect('auth');
        }

        if (!is_dir(FCPATH . $this->folder)) {
            mkdir(FCPATH . $this->folder, 0777, true);
        }
    }

    public function index()
    {
        $halamanAktif = trim((string) $this->input->get('halaman', TRUE));
        if (!array_key_exists($halamanAktif, $this->halamanList)) {
            $halamanAktif = 'beranda';
        }

        $semua = $this->db->select('halaman, is_active')->get('website_gambar')->result_array();
        $jumlahPerHalaman = [];
        foreach ($this->halamanList as $key => $label) {
            $jumlahPerHalaman[$key] = 0;
        }
        foreach ($semua as $row) {
            if (isset($jumlahPerHalaman[$row['halaman']])) {
                $jumlahPerHalaman[$row['halaman']]++;
            }
        }

        $data['judul'] = 'Kelola Gambar & Banner';
        $data['halaman_list'] = $this->halamanList;
        $data['halaman_aktif'] = $halamanAktif;
        $data['jumlah_per_halaman'] = $jumlahPerHalaman;
        $data['gambar_list'] = $this->db
            ->where('halaman', $halamanAktif)
            ->order_by('urutan', 'ASC')
            ->order_by('id_gambar', 'ASC')
            ->get('website_gambar')
            ->result_array();

        $this->load->view('admin/gambar/index', $data);
    }

    public function tambah()
    {
        $defaultHalaman = trim((string) $this->input->get('halaman', TRUE));
        if (!array_key_exists($defaultHalaman, $this->halamanList)) {
            $defaultHalaman = 'beranda';
        }

        if ($this->input->method() !== 'post') {
            $data['judul'] = 'Tambah Gambar Banner';
            $data['aksi'] = 'tambah';
            $data['halaman_list'] = $this->halamanList;
            $data['default_halaman'] = $defaultHalaman;
            $data['item'] = null;
            $this->load->view('admin/gambar/form', $data);
            return;
        }

        $halaman = trim((string) $this->input->post('halaman', TRUE));
        if (!array_key_exists($halaman, $this->halamanList)) {
            $halaman = 'beranda';
        }

        $upload = $this->_upload_gambar(true);
        if (!$upload['ok']) {
            $this->session->set_flashdata('error', $upload['error']);
            redirect('admin/gambar/tambah?halaman=' . $halaman);
            return;
        }

        $this->db->insert('website_gambar', [
            'halaman' => $halaman,
            'judul' => trim((string) $this->input->post('judul', TRUE)) ?: NULL,
            'gambar' => $upload['file'],
            'urutan' => (int) $this->input->post('urutan'),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
        ]);

        $this->session->set_flashdata('success', 'Gambar banner berhasil ditambahkan.');
        redirect('admin/gambar?halaman=' . $halaman);
    }

    public function edit($id)
    {
        $item = $this->db->get_where('website_gambar', ['id_gambar' => (int) $id])->row_array();
        if (!$item) {
            show_404();
            return;
        }

        if ($this->input->method() !== 'post') {
            $data['judul'] = 'Edit Gambar Banner';
            $data['aksi'] = 'edit/' . (int) $id;
            $data['halaman_list'] = $this->halamanList;
            $data['default_halaman'] = $item['halaman'];
            $data['item'] = $item;
            $this->load->view('admin/gambar/form', $data);
            return;
        }

        $halaman = trim((string) $this->input->post('halaman', TRUE));
        if (!array_key_exists($halaman, $this->halamanList)) {
            $halaman = $item['halaman'];
        }

        $update = [
            'halaman' => $halaman,
            'judul' => trim((string) $this->input->post('judul', TRUE)) ?: NULL,
            'urutan' => (int) $this->input->post('urutan'),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
        ];

        if (!empty($_FILES['gambar']['name'])) {
            $upload = $this->_upload_gambar(false);
            if (!$upload['ok']) {
                $this->session->set_flashdata('error', $upload['error']);
                redirect('admin/gambar/edit/' . (int) $id);
                return;
            }
            if (!empty($item['gambar']) && is_file(FCPATH . $this->folder . $item['gambar'])) {
                @unlink(FCPATH . $this->folder . $item['gambar']);
            }
            $update['gambar'] = $upload['file'];
        }

        $this->db->where('id_gambar', (int) $id)->update('website_gambar', $update);
        $this->session->set_flashdata('success', 'Gambar banner berhasil diperbarui.');
        redirect('admin/gambar?halaman=' . $halaman);
    }

    public function hapus($id)
    {
        $item = $this->db->get_where('website_gambar', ['id_gambar' => (int) $id])->row_array();
        $halaman = $item['halaman'] ?? 'beranda';
        if ($item) {
            if (!empty($item['gambar']) && is_file(FCPATH . $this->folder . $item['gambar'])) {
                @unlink(FCPATH . $this->folder . $item['gambar']);
            }
            $this->db->delete('website_gambar', ['id_gambar' => (int) $id]);
            $this->session->set_flashdata('success', 'Gambar banner berhasil dihapus.');
        }
        redirect('admin/gambar?halaman=' . $halaman);
    }

    private function _upload_gambar($required)
    {
        if (empty($_FILES['gambar']['name'])) {
            if ($required) {
                return ['ok' => false, 'error' => 'File gambar wajib dipilih.'];
            }
            return ['ok' => true, 'file' => null];
        }

        $config = [
            'upload_path' => FCPATH . $this->folder,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size' => 5120,
            'encrypt_name' => TRUE,
        ];

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('gambar')) {
            return ['ok' => false, 'error' => strip_tags($this->upload->display_errors('', ''))];
        }

        return ['ok' => true, 'file' => $this->upload->data('file_name')];
    }
}

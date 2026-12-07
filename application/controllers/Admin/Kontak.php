
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kontak extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->helper(['url', 'form', 'security']);
        $this->load->library(['session', 'form_validation']);
    }

    // =====================================
    // DAFTAR INFORMASI KONTAK
    // =====================================
    public function index()
    {
        $data['judul'] = 'Informasi Kontak';
        $data['kontak'] = $this->db
            ->order_by('id_kontak', 'DESC')
            ->get('kontak')
            ->result_array();

        $this->load->view('admin/kontak/index', $data);
    }

    // =====================================
    // FORM TAMBAH
    // =====================================
    public function tambah()
    {
        $data['judul_form'] = 'Tambah Kontak';
        $data['aksi'] = 'tambah';

        $data['kontak'] = [
            'nama_platform' => '',
            'nama_akun' => '',
            'informasi' => '',
            'url' => '',
            'ikon' => '',
            'status' => 'Aktif'
        ];

        $this->load->view('admin/kontak/form', $data);
    }

    // =====================================
    // SIMPAN KONTAK
    // =====================================
    public function simpan()
    {
        $this->validasiKontak();

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata(
                'error',
                strip_tags(validation_errors())
            );

            redirect('admin/kontak/tambah');
            return;
        }

        $data = $this->ambilDataKontak();

        $this->db->insert('kontak', $data);

        $this->session->set_flashdata(
            'success',
            'Informasi kontak berhasil ditambahkan.'
        );

        redirect('admin/kontak');
    }

    // =====================================
    // FORM EDIT
    // =====================================
    public function edit($id)
    {
        $kontak = $this->db
            ->get_where('kontak', ['id_kontak' => $id])
            ->row_array();

        if (!$kontak) {
            show_404();
            return;
        }

        $data['judul_form'] = 'Edit Kontak';
        $data['aksi'] = 'edit';
        $data['kontak'] = $kontak;

        $this->load->view('admin/kontak/form', $data);
    }

    // =====================================
    // UPDATE KONTAK
    // =====================================
    public function update($id)
    {
        $kontak = $this->db
            ->get_where('kontak', ['id_kontak' => $id])
            ->row_array();

        if (!$kontak) {
            show_404();
            return;
        }

        $this->validasiKontak();

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata(
                'error',
                strip_tags(validation_errors())
            );

            redirect('admin/kontak/edit/' . $id);
            return;
        }

        $data = $this->ambilDataKontak();

        $this->db
            ->where('id_kontak', $id)
            ->update('kontak', $data);

        $this->session->set_flashdata(
            'success',
            'Informasi kontak berhasil diperbarui.'
        );

        redirect('admin/kontak');
    }

    // =====================================
    // HAPUS KONTAK
    // =====================================
    public function hapus($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
            return;
        }

        $this->db->delete('kontak', ['id_kontak' => $id]);

        $this->session->set_flashdata(
            'success',
            'Kontak berhasil dihapus.'
        );

        redirect('admin/kontak');
    }

    // =====================================
    // DAFTAR PESAN MASUK
    // =====================================
    public function pesan()
    {
        $cari = trim($this->input->get('cari', TRUE) ?? '');
        $status = trim($this->input->get('status', TRUE) ?? '');

        $this->db->from('pesan_masuk');

        if ($cari !== '') {
            $this->db->group_start();
            $this->db->like('nama', $cari);
            $this->db->or_like('email', $cari);
            $this->db->or_like('nomor_telepon', $cari);
            $this->db->or_like('subjek', $cari);
            $this->db->group_end();
        }

        if (in_array($status, [
            'Baru',
            'Dibaca',
            'Ditindaklanjuti',
            'Selesai'
        ], TRUE)) {
            $this->db->where('status', $status);
        }

        $data['pesan'] = $this->db
            ->order_by('dikirim_pada', 'DESC')
            ->get()
            ->result_array();

        $data['cari'] = $cari;
        $data['status_filter'] = $status;
        $data['jumlah_baru'] = $this->db
            ->where('status', 'Baru')
            ->count_all_results('pesan_masuk');

        $data['judul'] = 'Pesan Masuk';

        $this->load->view('admin/kontak/pesan', $data);
    }

    // =====================================
    // DETAIL PESAN
    // =====================================
    public function detail($id)
    {
        $pesan = $this->db
            ->get_where('pesan_masuk', ['id_pesan' => $id])
            ->row_array();

        if (!$pesan) {
            show_404();
            return;
        }

        if ($pesan['status'] === 'Baru') {
            $this->db
                ->where('id_pesan', $id)
                ->update('pesan_masuk', ['status' => 'Dibaca']);

            $pesan['status'] = 'Dibaca';
        }

        $data['pesan'] = $pesan;
        $data['judul'] = 'Detail Pesan';

        $this->load->view('admin/kontak/detail', $data);
    }

    // =====================================
    // UPDATE STATUS PESAN
    // =====================================
    public function update_status($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
            return;
        }

        $status = $this->input->post('status', TRUE);

        $daftarStatus = [
            'Baru',
            'Dibaca',
            'Ditindaklanjuti',
            'Selesai'
        ];

        if (!in_array($status, $daftarStatus, TRUE)) {
            $this->session->set_flashdata(
                'error',
                'Status pesan tidak valid.'
            );

            redirect('admin/kontak/pesan');
            return;
        }

        $this->db
            ->where('id_pesan', $id)
            ->update('pesan_masuk', ['status' => $status]);

        $this->session->set_flashdata(
            'success',
            'Status pesan berhasil diperbarui.'
        );

        redirect('admin/kontak/detail/' . $id);
    }

    // =====================================
    // HAPUS PESAN
    // =====================================
    public function hapus_pesan($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
            return;
        }

        $this->db->delete('pesan_masuk', ['id_pesan' => $id]);

        $this->session->set_flashdata(
            'success',
            'Pesan berhasil dihapus.'
        );

        redirect('admin/kontak/pesan');
    }

    // =====================================
    // VALIDASI FORM KONTAK
    // =====================================
    private function validasiKontak()
    {
        $this->form_validation->set_rules(
            'nama_platform',
            'Nama Platform',
            'required|trim|max_length[100]'
        );

        $this->form_validation->set_rules(
            'nama_akun',
            'Nama Akun',
            'required|trim|max_length[150]'
        );

        $this->form_validation->set_rules(
            'informasi',
            'Informasi',
            'trim|max_length[255]'
        );

        $this->form_validation->set_rules(
            'url',
            'URL',
            'trim|max_length[500]'
        );

        $this->form_validation->set_rules(
            'ikon',
            'Ikon',
            'trim|max_length[100]'
        );

        $this->form_validation->set_rules(
            'status',
            'Status',
            'required|in_list[Aktif,Nonaktif]'
        );
    }

    // =====================================
    // AMBIL DATA FORM
    // =====================================
    private function ambilDataKontak()
    {
        return [
            'nama_platform' => trim($this->input->post('nama_platform', TRUE)),
            'nama_akun' => trim($this->input->post('nama_akun', TRUE)),
            'informasi' => trim($this->input->post('informasi', TRUE)),
            'url' => trim($this->input->post('url', TRUE)),
            'ikon' => trim($this->input->post('ikon', TRUE)),
            'status' => $this->input->post('status', TRUE)
        ];
    }
}

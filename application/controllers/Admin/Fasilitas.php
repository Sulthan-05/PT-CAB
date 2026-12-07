
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fasilitas extends CI_Controller
{
    private $folder_foto = 'assets/uploads/fasilitas/';

    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form', 'file']);
    }

    // =========================
    // DAFTAR FASILITAS
    // =========================
    public function index()
    {
        $data['fasilitas'] = $this->db
            ->order_by('id_fasilitas', 'DESC')
            ->get('fasilitas')
            ->result_array();

        $this->load->view('admin/fasilitas/index', $data);
    }

    // =========================
    // FORM TAMBAH
    // =========================
    public function tambah()
    {
        $data['judul_form'] = 'Tambah Fasilitas';
        $data['aksi'] = 'tambah';

        $data['fasilitas'] = [
            'id_fasilitas' => '',
            'nama_fasilitas' => '',
            'kategori' => 'Umum',
            'deskripsi' => '',
            'foto' => ''
        ];

        $this->load->view('admin/fasilitas/form', $data);
    }

    // =========================
    // SIMPAN FASILITAS
    // =========================
    public function simpan()
    {
        $nama = trim($this->input->post('nama_fasilitas', TRUE));
        $kategori = $this->input->post('kategori', TRUE);
        $deskripsi = $this->input->post('deskripsi', TRUE);

        if (
            $nama === '' ||
            !in_array($kategori, ['Umum', 'Supplier', 'Customer'], TRUE)
        ) {
            $this->session->set_flashdata(
                'error',
                'Nama dan kategori fasilitas wajib diisi dengan benar.'
            );

            redirect('admin/fasilitas/tambah');
            return;
        }

        $foto = $this->_upload_foto();

        if ($foto === FALSE) {
            redirect('admin/fasilitas/tambah');
            return;
        }

        $data = [
            'nama_fasilitas' => $nama,
            'kategori' => $kategori,
            'deskripsi' => $deskripsi,
            'foto' => $foto
        ];

        $this->db->insert('fasilitas', $data);

        $this->session->set_flashdata(
            'success',
            'Fasilitas berhasil ditambahkan.'
        );

        redirect('admin/fasilitas');
    }

    // =========================
    // FORM EDIT
    // =========================
    public function edit($id = NULL)
    {
        $fasilitas = $this->db
            ->get_where('fasilitas', [
                'id_fasilitas' => $id
            ])
            ->row_array();

        if (!$fasilitas) {
            show_404();
            return;
        }

        $data['judul_form'] = 'Edit Fasilitas';
        $data['aksi'] = 'edit';
        $data['fasilitas'] = $fasilitas;

        $this->load->view('admin/fasilitas/form', $data);
    }

    // =========================
    // UPDATE FASILITAS
    // =========================
    public function update($id = NULL)
    {
        $fasilitas = $this->db
            ->get_where('fasilitas', [
                'id_fasilitas' => $id
            ])
            ->row_array();

        if (!$fasilitas) {
            show_404();
            return;
        }

        $nama = trim($this->input->post('nama_fasilitas', TRUE));
        $kategori = $this->input->post('kategori', TRUE);
        $deskripsi = $this->input->post('deskripsi', TRUE);

        if (
            $nama === '' ||
            !in_array($kategori, ['Umum', 'Supplier', 'Customer'], TRUE)
        ) {
            $this->session->set_flashdata(
                'error',
                'Nama dan kategori fasilitas wajib diisi dengan benar.'
            );

            redirect('admin/fasilitas/edit/' . $id);
            return;
        }

        $foto = $fasilitas['foto'];

        if (!empty($_FILES['foto']['name'])) {
            $foto_baru = $this->_upload_foto();

            if ($foto_baru === FALSE) {
                redirect('admin/fasilitas/edit/' . $id);
                return;
            }

            if (
                !empty($foto) &&
                file_exists(FCPATH . $this->folder_foto . $foto)
            ) {
                unlink(FCPATH . $this->folder_foto . $foto);
            }

            $foto = $foto_baru;
        }

        $data = [
            'nama_fasilitas' => $nama,
            'kategori' => $kategori,
            'deskripsi' => $deskripsi,
            'foto' => $foto
        ];

        $this->db
            ->where('id_fasilitas', $id)
            ->update('fasilitas', $data);

        $this->session->set_flashdata(
            'success',
            'Fasilitas berhasil diperbarui.'
        );

        redirect('admin/fasilitas');
    }

    // =========================
    // HAPUS FASILITAS
    // =========================
    public function hapus($id = NULL)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $fasilitas = $this->db
            ->get_where('fasilitas', [
                'id_fasilitas' => $id
            ])
            ->row_array();

        if (!$fasilitas) {
            $this->session->set_flashdata(
                'error',
                'Data fasilitas tidak ditemukan.'
            );

            redirect('admin/fasilitas');
            return;
        }

        $this->db->delete('fasilitas', [
            'id_fasilitas' => $id
        ]);

        if (
            !empty($fasilitas['foto']) &&
            file_exists(FCPATH . $this->folder_foto . $fasilitas['foto'])
        ) {
            unlink(FCPATH . $this->folder_foto . $fasilitas['foto']);
        }

        $this->session->set_flashdata(
            'success',
            'Fasilitas berhasil dihapus.'
        );

        redirect('admin/fasilitas');
    }

    // =========================
    // UPLOAD FOTO
    // =========================
    private function _upload_foto()
    {
        $folder = FCPATH . $this->folder_foto;

        if (!is_dir($folder)) {
            mkdir($folder, 0755, TRUE);
        }

        if (empty($_FILES['foto']['name'])) {
            return NULL;
        }

        $config['upload_path'] = $folder;
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size'] = 3072;
        $config['encrypt_name'] = TRUE;

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('foto')) {
            $this->session->set_flashdata(
                'error',
                strip_tags($this->upload->display_errors('', ''))
            );

            return FALSE;
        }

        $hasil = $this->upload->data();

        return $hasil['file_name'];
    }
}

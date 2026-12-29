<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Story extends CI_Controller
{
    private $folder = 'assets/uploads/story/';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form', 'text']);

        if (!$this->session->userdata('islog')) {
            redirect('auth');
        }

        if (!is_dir(FCPATH . $this->folder)) {
            mkdir(FCPATH . $this->folder, 0777, true);
        }
    }

    public function index()
    {
        $data['judul'] = 'Kelola Story (24 Jam)';
        $data['story_list'] = $this->db
            ->order_by('created_at', 'DESC')
            ->get('story')
            ->result_array();

        $this->load->view('admin/story/index', $data);
    }

    public function tambah()
    {
        if ($this->input->method() !== 'post') {
            $data['judul'] = 'Tambah Story';
            $data['aksi'] = 'tambah';
            $data['story'] = null;
            $this->load->view('admin/story/form', $data);
            return;
        }

        $judul = trim((string) $this->input->post('judul', TRUE));
        $caption = trim((string) $this->input->post('caption', TRUE));
        $status = $this->input->post('status', TRUE) === 'Nonaktif' ? 'Nonaktif' : 'Aktif';

        if ($judul === '') {
            $this->session->set_flashdata('error', 'Judul story wajib diisi.');
            redirect('admin/story/tambah');
            return;
        }

        $upload = $this->_upload_media(true);
        if (!$upload['ok']) {
            $this->session->set_flashdata('error', $upload['error']);
            redirect('admin/story/tambah');
            return;
        }

        $now = date('Y-m-d H:i:s');
        $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $this->db->insert('story', [
            'judul' => $judul,
            'caption' => $caption !== '' ? $caption : NULL,
            'media' => $upload['file'],
            'tipe_media' => $upload['tipe'],
            'status' => $status,
            'created_at' => $now,
            'expires_at' => $expires,
        ]);

        $this->session->set_flashdata('success', 'Story berhasil dipublikasikan dan akan tampil selama 24 jam.');
        redirect('admin/story');
    }

    public function edit($id)
    {
        $row = $this->db->get_where('story', ['id_story' => (int) $id])->row_array();
        if (!$row) {
            show_404();
            return;
        }

        if ($this->input->method() !== 'post') {
            $data['judul'] = 'Edit Story';
            $data['aksi'] = 'edit/' . (int) $id;
            $data['story'] = $row;
            $this->load->view('admin/story/form', $data);
            return;
        }

        $judul = trim((string) $this->input->post('judul', TRUE));
        $caption = trim((string) $this->input->post('caption', TRUE));
        $status = $this->input->post('status', TRUE) === 'Nonaktif' ? 'Nonaktif' : 'Aktif';

        if ($judul === '') {
            $this->session->set_flashdata('error', 'Judul story wajib diisi.');
            redirect('admin/story/edit/' . (int) $id);
            return;
        }

        $update = [
            'judul' => $judul,
            'caption' => $caption !== '' ? $caption : NULL,
            'status' => $status,
        ];

        if (!empty($_FILES['media']['name'])) {
            $upload = $this->_upload_media(false);
            if (!$upload['ok']) {
                $this->session->set_flashdata('error', $upload['error']);
                redirect('admin/story/edit/' . (int) $id);
                return;
            }
            if (!empty($row['media']) && is_file(FCPATH . $this->folder . $row['media'])) {
                @unlink(FCPATH . $this->folder . $row['media']);
            }
            $update['media'] = $upload['file'];
            $update['tipe_media'] = $upload['tipe'];
        }

        if ($this->input->post('reset_24jam')) {
            $update['expires_at'] = date('Y-m-d H:i:s', strtotime('+24 hours'));
        }

        $this->db->where('id_story', (int) $id)->update('story', $update);
        $this->session->set_flashdata('success', 'Story berhasil diperbarui.');
        redirect('admin/story');
    }

    public function perpanjang($id)
    {
        $row = $this->db->get_where('story', ['id_story' => (int) $id])->row_array();
        if (!$row) {
            show_404();
            return;
        }

        $this->db->where('id_story', (int) $id)->update('story', [
            'status' => 'Aktif',
            'created_at' => date('Y-m-d H:i:s'),
            'expires_at' => date('Y-m-d H:i:s', strtotime('+24 hours')),
        ]);

        $this->session->set_flashdata('success', 'Story berhasil diperpanjang 24 jam ke depan.');
        redirect('admin/story');
    }

    public function hapus($id)
    {
        $row = $this->db->get_where('story', ['id_story' => (int) $id])->row_array();
        if ($row) {
            if (!empty($row['media']) && is_file(FCPATH . $this->folder . $row['media'])) {
                @unlink(FCPATH . $this->folder . $row['media']);
            }
            $this->db->delete('story', ['id_story' => (int) $id]);
            $this->session->set_flashdata('success', 'Story berhasil dihapus.');
        }
        redirect('admin/story');
    }

    private function _upload_media($required)
    {
        if (empty($_FILES['media']['name'])) {
            if ($required) {
                return ['ok' => false, 'error' => 'File gambar atau video story wajib dipilih.'];
            }
            return ['ok' => true, 'file' => null, 'tipe' => null];
        }

        $config = [
            'upload_path' => FCPATH . $this->folder,
            'allowed_types' => 'jpg|jpeg|png|webp|mp4',
            'max_size' => 15360,
            'encrypt_name' => TRUE,
        ];

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('media')) {
            return ['ok' => false, 'error' => strip_tags($this->upload->display_errors('', ''))];
        }

        $data = $this->upload->data();
        $ext = strtolower(ltrim((string) $data['file_ext'], '.'));
        $tipe = ($ext === 'mp4') ? 'video' : 'image';

        return ['ok' => true, 'file' => $data['file_name'], 'tipe' => $tipe];
    }
}

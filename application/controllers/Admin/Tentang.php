
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tentang extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('islog') == FALSE) {
            redirect('beranda');
        }

        if ($this->session->userdata('role') != 'admin') {
            redirect('beranda');
        }

        $this->load->helper(['url', 'form']);
        $this->load->library('upload');
    }

    private function get_profil()
    {
        $profil = $this->db
            ->order_by('id_profil', 'ASC')
            ->limit(1)
            ->get('profil_perusahaan')
            ->row_array();

        if (!$profil) {
            $this->db->insert('profil_perusahaan', [
                'nama_perusahaan' => 'PT Citra Abadi Bermartabat'
            ]);

            $profil = $this->db
                ->order_by('id_profil', 'ASC')
                ->limit(1)
                ->get('profil_perusahaan')
                ->row_array();
        }

        return $profil;
    }

    private function set_alert($pesan, $jenis = 'success')
    {
        $warna = $jenis == 'success' ? 'green' : 'red';

        $this->session->set_flashdata('alert', '
            <div class="alert alert-' . $warna . '">
                ' . html_escape($pesan) . '
            </div>
        ');
    }

    public function index()
    {
        $data = [
            'judul' => 'Tentang Kami',
            'profil' => $this->get_profil()
        ];

        $this->load->view('admin/tentang/tentang', $data);
    }

    public function profil()
    {
        $data = [
            'judul' => 'Profil Perusahaan',
            'profil' => $this->get_profil()
        ];

        $this->load->view('admin/tentang/profil', $data);
    }

    public function visi_misi()
    {
        $data = [
            'judul' => 'Visi & Misi',
            'profil' => $this->get_profil()
        ];

        $this->load->view('admin/tentang/visi_misi', $data);
    }

    public function update_tentang()
    {
        $profil = $this->get_profil();

        $data = [
            'deskripsi' => $this->input->post('deskripsi', TRUE),
            'sejarah' => $this->input->post('sejarah', TRUE)
        ];

        $this->db
            ->where('id_profil', $profil['id_profil'])
            ->update('profil_perusahaan', $data);

        $this->set_alert('Informasi Tentang Kami berhasil disimpan.');
        redirect('admin/tentang');
    }

    public function update_profil()
    {
        $profil = $this->get_profil();

        $data = [
            'nama_perusahaan' => $this->input->post('nama_perusahaan', TRUE),
            'nama_singkat' => $this->input->post('nama_singkat', TRUE),
            'slogan' => $this->input->post('slogan', TRUE),
            'nomor_telepon' => $this->input->post('nomor_telepon', TRUE),
            'email' => $this->input->post('email', TRUE),
            'alamat' => $this->input->post('alamat', TRUE)
        ];

        if (!empty($_FILES['logo']['name'])) {
            $folder = FCPATH . 'assets/uploads/profil/';

            if (!is_dir($folder)) {
                mkdir($folder, 0755, TRUE);
            }

            $config = [
                'upload_path' => $folder,
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size' => 2048,
                'encrypt_name' => TRUE
            ];

            $this->upload->initialize($config);

            if (!$this->upload->do_upload('logo')) {
                $this->set_alert(
                    strip_tags($this->upload->display_errors('', '')),
                    'error'
                );

                redirect('admin/tentang/profil');
                return;
            }

            $upload = $this->upload->data();
            $data['logo'] = 'assets/uploads/profil/' . $upload['file_name'];

            // Hapus file logo lama jika sebelumnya tersimpan di folder upload profil.
            $logoLama = $profil['logo'] ?? '';

            if (
                !empty($logoLama) &&
                strpos($logoLama, 'assets/uploads/profil/') === 0
            ) {
                $pathLama = FCPATH . $logoLama;

                if (is_file($pathLama)) {
                    unlink($pathLama);
                }
            }
        }

        $this->db
            ->where('id_profil', $profil['id_profil'])
            ->update('profil_perusahaan', $data);

        $this->set_alert('Profil perusahaan berhasil disimpan.');
        redirect('admin/tentang/profil');
    }

    public function update_visi_misi()
    {
        $profil = $this->get_profil();

        $data = [
            'visi' => $this->input->post('visi', TRUE),
            'misi' => $this->input->post('misi', TRUE)
        ];

        $this->db
            ->where('id_profil', $profil['id_profil'])
            ->update('profil_perusahaan', $data);

        $this->set_alert('Visi dan misi perusahaan berhasil disimpan.');
        redirect('admin/tentang/visi_misi');
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->helper(['url', 'text']);
    }

    private function data_layout()
    {
        return [
            'header' => $this->db
                ->get('website_header')
                ->row_array(),

            'navigasi' => $this->db
                ->where('is_active', 1)
                ->order_by('urutan', 'ASC')
                ->get('website_navigasi')
                ->result_array(),

            'footer' => $this->db
                ->get('website_footer')
                ->row_array()
        ];
    }

    public function index()
    {
        $data = $this->data_layout();

        // Ambil semua kategori
        $data['kategori'] = $this->db
            ->order_by('nama_kategori', 'ASC')
            ->get('kategori')
            ->result_array();

        // Filter kategori
        $kategoriAktif = (int) $this->input->get('kategori');
        $data['kategori_aktif'] = $kategoriAktif;

        // Pencarian produk
        $keyword = trim((string) $this->input->get('q', TRUE));
        $data['keyword'] = $keyword;

        // Query produk dan kategori
        $this->db->select('produk.*, kategori.nama_kategori, kategori.slogan');
        $this->db->from('produk');
        $this->db->join(
            'kategori',
            'kategori.id_kategori = produk.id_kategori',
            'left'
        );

        if ($kategoriAktif > 0) {
            $this->db->where('produk.id_kategori', $kategoriAktif);
        }

        if ($keyword !== '') {
            $this->db->group_start();
            $this->db->like('produk.nama_produk', $keyword);
            $this->db->or_like('produk.deskripsi_singkat', $keyword);
            $this->db->or_like('kategori.nama_kategori', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('produk.produk_unggulan', 'DESC');
        $this->db->order_by('produk.id_produk', 'DESC');

        $data['produk'] = $this->db
            ->get()
            ->result_array();

        $data['banner_slides'] = $this->db
            ->where('halaman', 'produk')
            ->where('is_active', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('id_gambar', 'ASC')
            ->get('website_gambar')
            ->result_array();

        // Tampilkan halaman
        $this->load->view('public/layout/header', $data);
        $this->load->view('public/layout/page_slider', $data);
        $this->load->view('public/produk/produk', $data);
        $this->load->view('public/layout/footer', $data);
    }

    public function detail($slug)
    {
        $data = $this->data_layout();

        // Cari produk berdasarkan slug.
        // Jika slug kosong dan URL menggunakan ID, cari berdasarkan ID.
        $this->db->select('produk.*, kategori.nama_kategori, kategori.slogan, kategori.deskripsi AS deskripsi_kategori');
        $this->db->from('produk');
        $this->db->join(
            'kategori',
            'kategori.id_kategori = produk.id_kategori',
            'left'
        );

        if (ctype_digit((string) $slug)) {
            $this->db->where('produk.id_produk', (int) $slug);
        } else {
            $this->db->where('produk.slug', $slug);
        }

        $data['produk'] = $this->db->get()->row_array();

        if (empty($data['produk'])) {
            show_404();
            return;
        }

        // Produk lain dalam kategori yang sama
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join(
            'kategori',
            'kategori.id_kategori = produk.id_kategori',
            'left'
        );
        $this->db->where(
            'produk.id_kategori',
            $data['produk']['id_kategori']
        );
        $this->db->where(
            'produk.id_produk !=',
            $data['produk']['id_produk']
        );
        $this->db->order_by('produk.produk_unggulan', 'DESC');
        $this->db->order_by('produk.id_produk', 'DESC');
        $this->db->limit(4);

        $data['produk_lain'] = $this->db
            ->get()
            ->result_array();

        $this->load->view('public/layout/header', $data);
        $this->load->view('public/produk/detail', $data);
        $this->load->view('public/layout/footer', $data);
    }
}

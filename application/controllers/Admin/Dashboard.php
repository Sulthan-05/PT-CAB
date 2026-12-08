
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('islog')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data = [
            'judul' => 'Dashboard'
        ];

        $this->load->view('admin/dashboard', $data);
    }
}

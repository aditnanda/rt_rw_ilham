<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->model('m_siswa');
        $this->load->model('m_pengunjung');
        $this->load->library('pagination');
        $this->m_pengunjung->count_visitor();
    }

    function index(){
        $jum = $this->m_siswa->siswa(); // total rows

        $seg    = $this->uri->segment(3);
        $offset = is_numeric($seg) ? (int) $seg : 0;
        if ($offset < 0) $offset = 0;

        $limit = 8;
        $config['base_url']    = base_url('siswa/index/');
        $config['total_rows']  = $jum->num_rows();
        $config['per_page']    = $limit;
        $config['uri_segment'] = 3;

        // styling
        $config['full_tag_open']  = '<div class="pagging text-center"><nav><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav></div>';
        $config['num_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']  = '</span></li>';
        $config['cur_tag_open']   = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']  = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']  = '<li class="page-item"><span class="page-link">';
        $config['next_tag_close'] = '</span></li>';
        $config['prev_tag_open']  = '<li class="page-item"><span class="page-link">';
        $config['prev_tag_close'] = '</span></li>';
        $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['first_tag_close']= '</span></li>';
        $config['last_tag_open']  = '<li class="page-item"><span class="page-link">';
        $config['last_tag_close'] = '</span></li>';
        $config['first_link']     = 'Awal';
        $config['last_link']      = 'Akhir';
        $config['next_link']      = 'Next >>';
        $config['prev_link']      = '<< Prev';

        $this->pagination->initialize($config);

        $rows = $this->m_siswa->siswa_perpage($offset, $limit)->result();

        // NORMALISASI: default siswa_status = 'WNI' jika null
        foreach ($rows as $r) {
            if (!property_exists($r, 'siswa_status') || $r->siswa_status === null || $r->siswa_status === '') {
                $r->siswa_status = 'WNI';
            }
        }

        $x['page'] = $this->pagination->create_links();
        $x['data'] = $rows;

        $this->load->view('depan/v_siswa', $x);
    }
}

<?php
class Mengulang extends CI_Controller{
	function __construct(){
		parent::__construct();
		if($this->session->userdata('masuk') !=TRUE){
            $url=base_url('administrator');
            redirect($url);
        };
        $this->load->model('m_siswa');
		$this->load->model('m_pengguna');
		$this->load->model('m_kelas');
		$this->load->model('m_nilai');
		$this->load->library('upload');
	}


	function index(){
		$x['siswa']=$this->m_siswa->get_all_siswa();
		$x['data']=$this->m_nilai->get_all_nilai();
		$this->load->view('admin/v_mengulang',$x);
	}
}
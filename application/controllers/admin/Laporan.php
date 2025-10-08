<?php
class Laporan extends CI_Controller{
	function __construct(){
		parent::__construct();
		if($this->session->userdata('masuk') !=TRUE){
            $url=base_url('administrator');
            redirect($url);
        };
		$this->load->model('m_siswa');
		$this->load->model('m_nilai');
		$this->load->model('m_pengguna');
		$this->load->model('m_guru');
		$this->load->library('upload');
	}


	function siswa(){
		$x['data']=$this->m_siswa->get_all_siswa();
		$this->load->view('admin/v_laporan_siswa',$x);
	}

	function guru(){
		$x['data']=$this->m_guru->get_all_guru();
		$this->load->view('admin/v_laporan_guru',$x);
	}

	function pegawai(){
		$x['data']=$this->m_pengguna->get_all_pengguna();
		$this->load->view('admin/v_laporan_pegawai',$x);
	}

	function nilai(){
		$x['data']=$this->m_nilai->get_all_nilai();
		$this->load->view('admin/v_laporan_nilai',$x);
	}
	


}
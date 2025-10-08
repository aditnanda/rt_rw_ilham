<?php
class Nilai extends CI_Controller{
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
		$this->load->view('admin/v_nilai',$x);
	}
	
	function simpan_nilai(){
		$nilai_siswa_id=strip_tags($this->input->post('nilai_siswa_id'));

		$siswa = $this->m_siswa->get_siswa($nilai_siswa_id)->row();
		$nilai_nis=$siswa->siswa_nis;
		$nilai_nama_siswa=$siswa->siswa_nama;
		$nilai_kelas=$siswa->kelas_nama;
		$nilai_tp=strip_tags($this->input->post('nilai_tp'));
		$nilai_mata_pelajaran=strip_tags($this->input->post('nilai_mata_pelajaran'));
		$nilai_tugas=strip_tags($this->input->post('nilai_tugas'));
		$nilai_uts=strip_tags($this->input->post('nilai_uts'));
		$nilai_uas=strip_tags($this->input->post('nilai_uas'));
		$nilai_keterangan=strip_tags($this->input->post('nilai_keterangan'));


		$this->m_nilai->simpan_nilai($nilai_siswa_id,$nilai_nis,$nilai_nama_siswa
			,$nilai_kelas,$nilai_tp,$nilai_mata_pelajaran,$nilai_tugas,$nilai_uts,$nilai_uas,$nilai_keterangan
		);
		echo $this->session->set_flashdata('msg','success');
		redirect('admin/nilai');
					
	            
				
	}
	
	function update_nilai(){
				
	            
		$kode=$this->input->post('kode');
		$nilai_siswa_id=strip_tags($this->input->post('nilai_siswa_id'));

		$siswa = $this->m_siswa->get_siswa($nilai_siswa_id)->row();
		$nilai_nis=$siswa->siswa_nis;
		$nilai_nama_siswa=$siswa->siswa_nama;
		$nilai_kelas=$siswa->kelas_nama;
		$nilai_tp=strip_tags($this->input->post('nilai_tp'));
		$nilai_mata_pelajaran=strip_tags($this->input->post('nilai_mata_pelajaran'));
		$nilai_tugas=strip_tags($this->input->post('nilai_tugas'));
		$nilai_uts=strip_tags($this->input->post('nilai_uts'));
		$nilai_uas=strip_tags($this->input->post('nilai_uas'));
		$nilai_keterangan=strip_tags($this->input->post('nilai_keterangan'));


		$this->m_nilai->update_nilai($kode,$nilai_siswa_id,$nilai_nis,$nilai_nama_siswa
		,$nilai_kelas,$nilai_tp,$nilai_mata_pelajaran,$nilai_tugas,$nilai_uts,$nilai_uas,$nilai_keterangan
	);		echo $this->session->set_flashdata('msg','info');
		redirect('admin/nilai');
	                    
	             

	}

	function hapus_nilai(){
		$kode=$this->input->post('kode');

		$this->m_nilai->hapus_nilai($kode);
		echo $this->session->set_flashdata('msg','success-hapus');
		redirect('admin/nilai');
	}

}
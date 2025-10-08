<?php
class Absensi extends CI_Controller{
	function __construct(){
		parent::__construct();
		if($this->session->userdata('masuk') !=TRUE){
            $url=base_url('administrator');
            redirect($url);
        };
		$this->load->model('m_absensi');
		$this->load->model('m_siswa');
        $this->load->model('m_guru');
		$this->load->model('m_pengguna');
		$this->load->model('m_kelas');
		// $this->load->library('upload');
	}


	function index(){
		$x['data']=$this->m_absensi->get_all_absensi();
        $x['kelas']=$this->m_kelas->get_all_kelas();
		$x['guru']=$this->m_guru->get_all_guru();
		$x['siswa']=$this->m_siswa->get_all_siswa();
		$this->load->view('admin/v_absensi',$x);
	}
	
	function simpan_absensi(){
        $nis=strip_tags($this->input->post('xnis'));
		$menit=strip_tags($this->input->post('xmenit'));
		$pelajaran=strip_tags($this->input->post('xpelajaran'));
        $absensi=strip_tags($this->input->post('xabsensi'));
        $tanggal=date('Y-m-d H:i:s');

        $this->m_absensi->simpan_absensi($nis,$menit,$pelajaran,$absensi,$tanggal);
        echo $this->session->set_flashdata('msg','success');
        redirect('admin/absensi');
	}
	
	// function update_guru(){
				
	//             $config['upload_path'] = './assets/images/'; //path folder
	//             $config['allowed_types'] = 'gif|jpg|png|jpeg|bmp'; //type yang dapat diakses bisa anda sesuaikan
	//             $config['encrypt_name'] = TRUE; //nama yang terupload nantinya

	//             $this->upload->initialize($config);
	//             if(!empty($_FILES['filefoto']['name']))
	//             {
	//                 if ($this->upload->do_upload('filefoto'))
	//                 {
	//                         $gbr = $this->upload->data();
	//                         //Compress Image
	//                         $config['image_library']='gd2';
	//                         $config['source_image']='./assets/images/'.$gbr['file_name'];
	//                         $config['create_thumb']= FALSE;
	//                         $config['maintain_ratio']= FALSE;
	//                         $config['quality']= '60%';
	//                         $config['width']= 300;
	//                         $config['height']= 300;
	//                         $config['new_image']= './assets/images/'.$gbr['file_name'];
	//                         $this->load->library('image_lib', $config);
	//                         $this->image_lib->resize();
	//                         $gambar=$this->input->post('gambar');
	// 						$path='./assets/images/'.$gambar;
	// 						unlink($path);

	//                         $photo=$gbr['file_name'];
	//                         $kode=$this->input->post('kode');
	// 						$nip=strip_tags($this->input->post('xnip'));
	// 						$nama=strip_tags($this->input->post('xnama'));
	// 						$jenkel=strip_tags($this->input->post('xjenkel'));
	// 						$tmp_lahir=strip_tags($this->input->post('xtmp_lahir'));
	// 						$tgl_lahir=strip_tags($this->input->post('xtgl_lahir'));
	// 						$mapel=strip_tags($this->input->post('xmapel'));

	// 						$this->m_guru->update_guru($kode,$nip,$nama,$jenkel,$tmp_lahir,$tgl_lahir,$mapel,$photo);
	// 						echo $this->session->set_flashdata('msg','info');
	// 						redirect('admin/guru');
	                    
	//                 }else{
	//                     echo $this->session->set_flashdata('msg','warning');
	//                     redirect('admin/guru');
	//                 }
	                
	//             }else{
	// 						$kode=$this->input->post('kode');
	// 						$nip=strip_tags($this->input->post('xnip'));
	// 						$nama=strip_tags($this->input->post('xnama'));
	// 						$jenkel=strip_tags($this->input->post('xjenkel'));
	// 						$tmp_lahir=strip_tags($this->input->post('xtmp_lahir'));
	// 						$tgl_lahir=strip_tags($this->input->post('xtgl_lahir'));
	// 						$mapel=strip_tags($this->input->post('xmapel'));
	// 						$this->m_guru->update_guru_tanpa_img($kode,$nip,$nama,$jenkel,$tmp_lahir,$tgl_lahir,$mapel);
	// 						echo $this->session->set_flashdata('msg','info');
	// 						redirect('admin/guru');
	//             } 

	// }

	function hapus_absensi(){
		$kode=$this->input->post('kode');
		
		$this->m_absensi->hapus_absensi($kode);
		echo $this->session->set_flashdata('msg','success-hapus');
		redirect('admin/absensi');
	}

}
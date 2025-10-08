<?php
class Pembayaran extends CI_Controller{
	function __construct(){
		parent::__construct();
		if($this->session->userdata('masuk') !=TRUE){
            $url=base_url('administrator');
            redirect($url);
        };
		$this->load->model('m_pembayaran');
		
		// $this->load->library('upload');
	}


	function index(){
		$x['data']=$this->m_pembayaran->get_all_pembayaran();
		$this->load->view('admin/v_sistempembayaran',$x);
	}
	
	function simpan_pembayaran(){
        $nis_siswa=strip_tags($this->input->post('xnis_siswa'));
		$nama_siswa=strip_tags($this->input->post('xnama_siswa'));
		$kelas_jurusan1=strip_tags($this->input->post('xkelas_jurusan1'));
        $status_pembayaran=strip_tags($this->input->post('xstatus_pembayaran'));
        
		$this->m_pembayaran->simpan_pembayaran($nis_siswa,$nama_siswa,$kelas_jurusan1,$status_pembayaran);
        echo $this->session->set_flashdata('msg','success');
        redirect('admin/pembayaran');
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

	function hapus_pembayaran(){
		$kode=$this->input->post('kode');
		
		$this->m_pembayaran->hapus_pembayaran($kode);
		echo $this->session->set_flashdata('msg','success-hapus');
		redirect('admin/pembayaran');
	}

}
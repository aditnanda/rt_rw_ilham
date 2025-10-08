<?php 
class M_Historysiswa extends CI_Model{

	function get_all_historysiswa(){
        $hsl=$this->db->query(
            "SELECT * FROM tb_historysiswa
            "
        );
        

		return $hsl;
	}

	// function get_guru($id){
	// 	$hsl=$this->db->query("SELECT tbl_guru.* FROM tbl_guru WHERE guru_id='$id'");
	// 	return $hsl;
	// }

	function simpan_historysiswa($nis_siswa,$nama_siswa,$kelas_jurusan1,$kelas_jurusan2,$tpelajaran,$mata_pelajaran,$status){
		$hsl=$this->db->query("INSERT INTO tb_historysiswa (nis_siswa,nama_siswa,kelas_jurusan1,kelas_jurusan2,tpelajaran,mata_pelajaran,status) 
		VALUES ('$nis_siswa','$nama_siswa','$kelas_jurusan1','$kelas_jurusan2','$tpelajaran','$mata_pelajaran','$status')");
		return $hsl;
	}
	// function simpan_guru_tanpa_img($nip,$nama,$jenkel,$tmp_lahir,$tgl_lahir,$mapel){
	// 	$hsl=$this->db->query("INSERT INTO tbl_guru (guru_nip,guru_nama,guru_jenkel,guru_tmp_lahir,guru_tgl_lahir,guru_mapel) VALUES ('$nip','$nama','$jenkel','$tmp_lahir','$tgl_lahir','$mapel')");
	// 	return $hsl;
	// }

	// function update_guru($kode,$nip,$nama,$jenkel,$tmp_lahir,$tgl_lahir,$mapel,$photo){
	// 	$hsl=$this->db->query("UPDATE tbl_guru SET guru_nip='$nip',guru_nama='$nama',guru_jenkel='$jenkel',guru_tmp_lahir='$tmp_lahir',guru_tgl_lahir='$tgl_lahir',guru_mapel='$mapel',guru_photo='$photo' WHERE guru_id='$kode'");
	// 	return $hsl;
	// }
	// function update_guru_tanpa_img($kode,$nip,$nama,$jenkel,$tmp_lahir,$tgl_lahir,$mapel){
	// 	$hsl=$this->db->query("UPDATE tbl_guru SET guru_nip='$nip',guru_nama='$nama',guru_jenkel='$jenkel',guru_tmp_lahir='$tmp_lahir',guru_tgl_lahir='$tgl_lahir',guru_mapel='$mapel' WHERE guru_id='$kode'");
	// 	return $hsl;
	// }
	function hapus_historysiswa($kode){
		$hsl=$this->db->query("DELETE FROM tb_historysiswa WHERE id='$kode'");
		return $hsl;
	}

	// //front-end
	// function guru(){
	// 	$hsl=$this->db->query("SELECT * FROM tbl_guru");
	// 	return $hsl;
	// }
	// function guru_perpage($offset,$limit){
	// 	$hsl=$this->db->query("SELECT * FROM tbl_guru limit $offset,$limit");
	// 	return $hsl;
	// }

}
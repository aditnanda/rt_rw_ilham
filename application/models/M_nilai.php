<?php 
class M_nilai extends CI_Model{

	function get_all_nilai(){
		$hsl=$this->db->query("SELECT tbl_nilai.*,siswa_nama FROM tbl_nilai JOIN tbl_siswa ON nilai_siswa_id=siswa_id");
		return $hsl;
	}

	function simpan_nilai($nilai_siswa_id,$nilai_nis,$nilai_nama_siswa
	,$nilai_kelas,$nilai_tp,$nilai_mata_pelajaran,$nilai_tugas,$nilai_uts,$nilai_uas,$nilai_keterangan){
		$hsl=$this->db->query("INSERT INTO tbl_nilai (nilai_siswa_id,nilai_nis,nilai_nama_siswa
		,nilai_kelas,nilai_tp,nilai_mata_pelajaran,nilai_tugas,nilai_uts,nilai_uas,nilai_keterangan) VALUES ('$nilai_siswa_id','$nilai_nis','$nilai_nama_siswa
			','$nilai_kelas','$nilai_tp','$nilai_mata_pelajaran','$nilai_tugas','$nilai_uts','$nilai_uas','$nilai_keterangan')");
		return $hsl;
	}

	function update_nilai($kode,$nilai_siswa_id,$nilai_nis,$nilai_nama_siswa
	,$nilai_kelas,$nilai_tp,$nilai_mata_pelajaran,$nilai_tugas,$nilai_uts,$nilai_uas,$nilai_keterangan){
		$hsl=$this->db->query("UPDATE tbl_nilai SET nilai_siswa_id='$nilai_siswa_id',nilai_nis='$nilai_nis',nilai_nama_siswa='$nilai_nama_siswa',nilai_kelas='$nilai_kelas',nilai_tp='$nilai_tp',nilai_mata_pelajaran='$nilai_mata_pelajaran',nilai_tugas='$nilai_tugas',nilai_uts='$nilai_uts',nilai_uas='$nilai_uas',nilai_keterangan='$nilai_keterangan' WHERE nilai_id='$kode'");
		return $hsl;
	}

	function hapus_nilai($kode){
		$hsl=$this->db->query("DELETE FROM tbl_nilai WHERE nilai_id='$kode'");
		return $hsl;
	}

	function nilai(){
		$hsl=$this->db->query("SELECT tbl_nilai.*,siswa_nama FROM tbl_nilai JOIN tbl_kelas ON nilai_siswa_id=siswa_id");
		return $hsl;
	}
	function nilai_perpage($offset,$limit){
		$hsl=$this->db->query("SELECT tbl_nilai.*,siswa_nama FROM tbl_nilai JOIN tbl_kelas ON nilai_siswa_id=siswa_id limit $offset,$limit");
		return $hsl;
	}

}
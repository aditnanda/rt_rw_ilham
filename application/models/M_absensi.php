<?php 
class M_Absensi extends CI_Model{

	function get_all_absensi(){
        $hsl=$this->db->query(
            "SELECT tbl_absensi.*,siswa_nama, siswa_kelas_id, siswa_nama_guru
            FROM tbl_absensi 
            JOIN tbl_siswa ON tbl_siswa.siswa_nis=tbl_absensi.siswa_nis 
            LEFT JOIN tbl_kelas ON tbl_kelas.kelas_id=tbl_siswa.siswa_kelas_id
            LEFT JOIN tbl_guru ON tbl_guru.guru_id=tbl_siswa.siswa_guru_id"
        );
        

		return $hsl;
	}

	// function get_guru($id){
	// 	$hsl=$this->db->query("SELECT tbl_guru.* FROM tbl_guru WHERE guru_id='$id'");
	// 	return $hsl;
	// }

	function simpan_absensi($nis,$menit,$pelajaran,$absensi,$tanggal){
		$hsl=$this->db->query("INSERT INTO tbl_absensi (siswa_nis,menit,pelajaran,absensi,tanggal) VALUES ('$nis','$menit','$pelajaran','$absensi','$tanggal')");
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
	function hapus_absensi($kode){
		$hsl=$this->db->query("DELETE FROM tbl_absensi WHERE id_absensi='$kode'");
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
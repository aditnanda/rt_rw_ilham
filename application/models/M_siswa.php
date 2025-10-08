<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_siswa extends CI_Model {

    function get_all_siswa(){
        return $this->db->order_by('siswa_nama','asc')->get('tbl_siswa');
    }

    function simpan_siswa($nama, $jenkel, $status, $photo){
        $data = [
            'siswa_nama'   => $nama,
            'siswa_jenkel' => $jenkel,        // 'L' / 'P'
            'siswa_status' => $status,        // 'WNI' / 'WNA'
            'siswa_photo'  => $photo,
        ];
        return $this->db->insert('tbl_siswa', $data);
    }

    function simpan_siswa_tanpa_img($nama, $jenkel, $status){
        $data = [
            'siswa_nama'   => $nama,
            'siswa_jenkel' => $jenkel,
            'siswa_status' => $status,
        ];
        return $this->db->insert('tbl_siswa', $data);
    }

    function update_siswa($id, $nama, $jenkel, $status, $photo){
        $data = [
            'siswa_nama'   => $nama,
            'siswa_jenkel' => $jenkel,
            'siswa_status' => $status,
            'siswa_photo'  => $photo,
        ];
        return $this->db->where('siswa_id', $id)->update('tbl_siswa', $data);
    }

    function update_siswa_tanpa_img($id, $nama, $jenkel, $status){
        $data = [
            'siswa_nama'   => $nama,
            'siswa_jenkel' => $jenkel,
            'siswa_status' => $status,
        ];
        return $this->db->where('siswa_id', $id)->update('tbl_siswa', $data);
    }

    function hapus_siswa($id){
        return $this->db->delete('tbl_siswa', ['siswa_id' => $id]);
    }

    // Untuk listing publik (pagination)
    function siswa(){
        return $this->db->get('tbl_siswa');
    }

    function siswa_perpage($offset, $limit){
        return $this->db->order_by('siswa_nama','asc')->limit($limit, $offset)->get('tbl_siswa');
    }
}

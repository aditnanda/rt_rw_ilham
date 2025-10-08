<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller{
    function __construct(){
        parent::__construct();
        if ($this->session->userdata('masuk') != TRUE) {
            redirect(base_url('administrator'));
        }
        $this->load->model('m_siswa');
        $this->load->library('upload');
        $this->load->library('image_lib');
    }

    function index(){
        $x['data'] = $this->m_siswa->get_all_siswa();
        $this->load->view('admin/v_siswa', $x);
    }

    /** simpan: HANYA nama, jenkel, siswa_status (+ optional photo) */
    function simpan_siswa(){
        $nama   = (string) $this->input->post('xnama', true);
        $jenkel = (string) $this->input->post('xjenkel', true);    // 'L' / 'P'
        $status = (string) ($this->input->post('siswa_status', true) ?: 'WNI'); // 'WNI' / 'WNA'

        // Upload config
        $config = [
            'upload_path'   => './assets/images/',
            'allowed_types' => 'gif|jpg|png|jpeg|bmp',
            'encrypt_name'  => TRUE,
        ];
        $this->upload->initialize($config);

        if (!empty($_FILES['filefoto']['name'])) {
            if ($this->upload->do_upload('filefoto')) {
                $gbr = $this->upload->data();
                // Resize
                $img = [
                    'image_library'  => 'gd2',
                    'source_image'   => './assets/images/'.$gbr['file_name'],
                    'create_thumb'   => FALSE,
                    'maintain_ratio' => FALSE,
                    'quality'        => '60%',
                    'width'          => 300,
                    'height'         => 300,
                    'new_image'      => './assets/images/'.$gbr['file_name'],
                ];
                $this->image_lib->initialize($img);
                $this->image_lib->resize();
                $this->image_lib->clear();

                $photo = $gbr['file_name'];
                $this->m_siswa->simpan_siswa($nama, $jenkel, $status, $photo);
                $this->session->set_flashdata('msg', 'success');
            } else {
                $this->session->set_flashdata('msg', 'warning');
            }
        } else {
            // Tanpa gambar
            $this->m_siswa->simpan_siswa_tanpa_img($nama, $jenkel, $status);
            $this->session->set_flashdata('msg', 'success');
        }

        redirect('admin/siswa');
    }

    /** update: HANYA nama, jenkel, siswa_status (+ optional photo) */
    function update_siswa(){
        $kode   = (int) ($this->input->post('kode') ?? 0);
        $nama   = (string) $this->input->post('xnama', true);
        $jenkel = (string) $this->input->post('xjenkel', true);
        $status = (string) ($this->input->post('siswa_status', true) ?: 'WNI');

        // Upload config
        $config = [
            'upload_path'   => './assets/images/',
            'allowed_types' => 'gif|jpg|png|jpeg|bmp',
            'encrypt_name'  => TRUE,
        ];
        $this->upload->initialize($config);

        if (!empty($_FILES['filefoto']['name'])) {
            if ($this->upload->do_upload('filefoto')) {
                $gbr = $this->upload->data();

                // Resize
                $img = [
                    'image_library'  => 'gd2',
                    'source_image'   => './assets/images/'.$gbr['file_name'],
                    'create_thumb'   => FALSE,
                    'maintain_ratio' => FALSE,
                    'quality'        => '60%',
                    'width'          => 300,
                    'height'         => 300,
                    'new_image'      => './assets/images/'.$gbr['file_name'],
                ];
                $this->image_lib->initialize($img);
                $this->image_lib->resize();
                $this->image_lib->clear();

                // Hapus foto lama
                $gambar_lama = $this->input->post('gambar');
                if (!empty($gambar_lama)) {
                    $path = './assets/images/'.$gambar_lama;
                    if (is_file($path) && file_exists($path)) {
                        @unlink($path);
                    }
                }

                $photo = $gbr['file_name'];
                $this->m_siswa->update_siswa($kode, $nama, $jenkel, $status, $photo);
                $this->session->set_flashdata('msg', 'info');
            } else {
                $this->session->set_flashdata('msg', 'warning');
            }
        } else {
            // Tanpa ganti foto
            $this->m_siswa->update_siswa_tanpa_img($kode, $nama, $jenkel, $status);
            $this->session->set_flashdata('msg', 'info');
        }

        redirect('admin/siswa');
    }

    function hapus_siswa(){
        $kode   = (int) ($this->input->post('kode') ?? 0);
        $gambar = $this->input->post('gambar');

        if (!empty($gambar)) {
            $path = './assets/images/'.$gambar;
            if (is_file($path) && file_exists($path)) {
                @unlink($path);
            }
        }

        $this->m_siswa->hapus_siswa($kode);
        $this->session->set_flashdata('msg', 'success-hapus');
        redirect('admin/siswa');
    }
}

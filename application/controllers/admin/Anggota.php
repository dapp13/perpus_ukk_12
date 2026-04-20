<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anggota extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Anggota_model');
    }

    // Tampilkan semua anggota
    public function index() {
        $data['anggota'] = $this->Anggota_model->getAll();
        $this->load->view('admin/anggota', $data);
    }

    // Form tambah anggota
    public function tambah() {
        $this->load->view('admin/anggota_tambah');
    }

    // Simpan anggota baru
   public function simpan()
{
   $data = [
    'nama_anggota' => $this->input->post('nama_anggota'),
    'alamat'       => $this->input->post('alamat'),
    'telp'         => $this->input->post('telp'),
    'kelas'        => $this->input->post('kelas'),
    'jurusan'      => $this->input->post('jurusan')
];

$this->db->insert('anggota', $data);

    // ambil data terakhir yang baru diinput
    $data['id_anggota'] = $this->db->insert_id();

    echo json_encode($data);
}

    // Form edit anggota
    public function edit($id) {
        $data['anggota'] = $this->Anggota_model->getById($id);
        $this->load->view('admin/anggota_edit', $data);
    }

    // Update anggota
    public function update($id) {
        $data = [
            'nama_anggota' => $this->input->post('nama_anggota'),
            'alamat'       => $this->input->post('alamat'),
            'telp'         => $this->input->post('telp')
        ];
        $this->Anggota_model->update($id, $data);
        redirect('admin/anggota');
    }

    // Hapus anggota
    public function hapus($id) {
        $this->Anggota_model->delete($id);
        redirect('admin/anggota');
    }


    public function cetak_kartu($id)
{
    $data['anggota'] = $this->db
        ->get_where('anggota', ['id_anggota' => $id])
        ->row();

    $this->load->view('admin/kartu_anggota', $data);
}
}

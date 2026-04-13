<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku extends CI_Controller {

  public function index(){
    $data['buku'] = $this->db->get('buku')->result();
    $this->load->view('admin/buku', $data);
  }

  public function tambah(){
    $this->load->view('admin/buku_tambah');
  }

  public function simpan(){
   $data = [
    'nama_buku' => $this->input->post('nama_buku'),
    'tahun_terbit' => $this->input->post('tahun_terbit'),
    'penerbit' => $this->input->post('penerbit'),
    'stok' => $this->input->post('stok')
];


    $this->db->insert('buku', $data);
    redirect('admin/buku');
  }

  // 🔥 INI YANG KURANG
  public function hapus($id){
    $this->db->where('id_buku', $id);
    $this->db->delete('buku');
    redirect('admin/buku');
  }

  public function edit($id){
  $data['buku'] = $this->db
    ->get_where('buku', ['id_buku' => $id])
    ->row();

  $this->load->view('admin/buku_edit', $data);
}

public function update(){
  $id = $this->input->post('id_buku');

  $data = [
    'nama_buku' => $this->input->post('nama_buku'),
    'tahun_terbit' => $this->input->post('tahun_terbit'),
    'penerbit' => $this->input->post('penerbit'),
    'stok' => $this->input->post('stok')
];

$this->db->where('id_buku', $id);
$this->db->update('buku', $data);

  redirect('admin/buku');
}

}

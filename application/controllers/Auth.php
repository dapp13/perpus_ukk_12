<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

  public function index(){
    $this->load->view('login');
  }

  public function proses_login(){
    $username = $this->input->post('username');
    $password = md5($this->input->post('password'));

    // cek admin
    $admin = $this->db->get_where('admin',[
      'username'=>$username,
      'password'=>$password
    ])->row();

    if($admin){
      $this->session->set_userdata('role','admin');
      redirect('admin');
    }

    // cek siswa
    $siswa = $this->db->get_where('anggota',[
      'username'=>$username,
      'password'=>$password
    ])->row();

    if($siswa){
      $this->session->set_userdata('role','siswa');
      $this->session->set_userdata('id_anggota',$siswa->id_anggota);
      redirect('siswa');
    }

    echo "Login gagal";
  }

  public function logout(){
    $this->session->sess_destroy();
    redirect('login');
  }

  public function register(){
  $this->load->view('register');
}

public function proses_register(){
  $data = [
    'nis'          => $this->input->post('nis'),
    'nama_anggota' => $this->input->post('nama'),
    'kelas'        => $this->input->post('kelas'),
    'jurusan'      => $this->input->post('jurusan'),
    'alamat'       => $this->input->post('alamat'), // ✅ tambahan
    'telp'         => $this->input->post('no_telp'), // ✅ samakan dengan field DB
    'username'     => $this->input->post('username'),
    'password'     => md5($this->input->post('password'))
  ];

  $this->db->insert('anggota', $data);
  redirect('login');
}
}

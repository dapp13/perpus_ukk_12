<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

  // =========================
  // HALAMAN LOGIN
  // =========================
  public function index(){
    $this->load->view('login');
  }

  // =========================
  // PROSES LOGIN
  // =========================
  public function proses_login(){

    $username = $this->input->post('username');
    $password = md5($this->input->post('password'));

    // ================= ADMIN =================
    $admin = $this->db->get_where('admin',[
      'username'=>$username,
      'password'=>$password
    ])->row();

    if($admin){
      $this->session->set_userdata([
        'role' => 'admin',
        'id_admin' => $admin->id_admin,
        'nama' => $admin->nama_admin
      ]);

      redirect('admin');
    }

    // ================= SISWA / ANGGOTA =================
    $siswa = $this->db->get_where('anggota',[
      'username'=>$username,
      'password'=>$password
    ])->row();

    if($siswa){
      $this->session->set_userdata([
        'role' => 'siswa',
        'id_anggota' => $siswa->id_anggota,
        'nama' => $siswa->nama_anggota
      ]);

      redirect('siswa');
    }

    // ================= GAGAL LOGIN =================
    $this->session->set_flashdata('error', 'Username atau password salah!');
    redirect('login');
  }

  // =========================
  // LOGOUT
  // =========================
  public function logout(){
    $this->session->sess_destroy();
    redirect('login');
  }

  // =========================
  // REGISTER FORM
  // =========================
  public function register(){
    $this->load->view('register');
  }

  // =========================
  // PROSES REGISTER
  // =========================
  public function proses_register(){

    $data = [
      'nis'          => $this->input->post('nis'),
      'nama_anggota' => $this->input->post('nama'),
      'kelas'        => $this->input->post('kelas'),
      'jurusan'      => $this->input->post('jurusan'),
      'alamat'       => $this->input->post('alamat'),
      'telp'         => $this->input->post('no_telp'),
      'username'     => $this->input->post('username'),
      'password'     => md5($this->input->post('password'))
    ];

    $this->db->insert('anggota', $data);

    $this->session->set_flashdata('success', 'Registrasi berhasil, silakan login!');
    redirect('login');
  }
}
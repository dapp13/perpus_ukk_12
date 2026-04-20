<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
    }

    // =========================
    // LOGIN FORM
    // =========================
    public function index()
    {
        $this->load->view('login');
    }

    // =========================
    // BUAT ADMIN (SEKALI SAJA)
    // =========================
    public function create_admin()
    {
        // cek jika sudah ada
        $cek = $this->db->get_where('admin', [
            'username' => 'admin'
        ])->row();

        if ($cek) {
            echo "Admin sudah ada!";
            return;
        }

        $data = [
            'username'   => 'admin',
            'password'   => password_hash('admin123', PASSWORD_BCRYPT),
            'nama_admin' => 'Administrator'
        ];

        $this->db->insert('admin', $data);

        echo "Admin berhasil dibuat!";
    }

    // =========================
    // PROSES LOGIN
    // =========================
    public function proses_login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // ================= ADMIN =================
        $admin = $this->db->get_where('admin', [
            'username' => $username
        ])->row();

        if ($admin && password_verify($password, $admin->password)) {

            $this->session->set_userdata([
                'role'     => 'admin',
                'id_admin' => $admin->id_admin,
                'nama'     => $admin->nama_admin
            ]);

            redirect('admin/dashboard');
            return;
        }

        // ================= SISWA =================
        $siswa = $this->db->get_where('anggota', [
            'username' => $username
        ])->row();

        if ($siswa && password_verify($password, $siswa->password)) {

            $this->session->set_userdata([
                'role'        => 'siswa',
                'id_anggota'  => $siswa->id_anggota,
                'nama'        => $siswa->nama_anggota,
                'username'    => $siswa->username
            ]);

            redirect('siswa');
            return;
        }

        // ================= GAGAL =================
        $this->session->set_flashdata('error', 'Username atau password salah!');
        redirect('login');
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }

    // =========================
    // FORM REGISTER
    // =========================
    public function register()
    {
        $this->load->view('register');
    }

    // =========================
    // PROSES REGISTER
    // =========================
    public function proses_register()
    {
        // cek username sudah ada
        $cek = $this->db->get_where('anggota', [
            'username' => $this->input->post('username')
        ])->row();

        if ($cek) {
            echo "<script>alert('Username sudah digunakan!');window.history.back();</script>";
            return;
        }

        $data = [
            'nis'          => $this->input->post('nis'),
            'nama_anggota' => $this->input->post('nama'),
            'kelas'        => $this->input->post('kelas'),
            'jurusan'      => $this->input->post('jurusan'),
            'alamat'       => $this->input->post('alamat'),
            'telp'         => $this->input->post('no_telp'),
            'username'     => $this->input->post('username'),
            'password'     => password_hash($this->input->post('password'), PASSWORD_BCRYPT)
        ];

        $this->db->insert('anggota', $data);

        $this->session->set_flashdata('success', 'Registrasi berhasil, silakan login!');
        redirect('login');
    }
}
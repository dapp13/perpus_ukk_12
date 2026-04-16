<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');

        // cek login
        if (!$this->session->userdata('id_anggota')) {
            redirect('auth');
        }
    }

    // =========================
    // DASHBOARD
    // =========================
    public function index()
    {
        $id = $this->session->userdata('id_anggota');

        // ambil data anggota login
        $data['anggota'] = $this->db->get_where('anggota', [
            'id_anggota' => $id
        ])->row();

        // total buku
        $data['total_buku'] = $this->db->count_all('buku');

        // data kategori buku
        $this->db->select('kategori, COUNT(*) as jumlah');
        $this->db->group_by('kategori');
        $data['buku_kategori'] = $this->db->get('buku')->result();

        $this->load->view('siswa/dashboard', $data);
    }

    // =========================
    // DAFTAR BUKU
    // =========================
    public function daftar_buku()
    {
        $keyword = $this->input->get('cari');

        $this->db->from('buku');

        if ($keyword) {
            $this->db->group_start();
            $this->db->like('nama_buku', $keyword);
            $this->db->or_like('penerbit', $keyword);
            $this->db->group_end();
        }

        $data['buku'] = $this->db->get()->result();

        $this->load->view('siswa/daftar_buku', $data);
    }

    // =========================
    // PINJAM BUKU
    // =========================
    public function pinjam()
    {
        $data['buku'] = $this->db->get('buku')->result();
        $this->load->view('siswa/pinjam_buku', $data);
    }

    public function proses_pinjam()
    {
        $id_buku = $this->input->post('id_buku');
        $id_anggota = $this->session->userdata('id_anggota');

        $buku = $this->db->get_where('buku', [
            'id_buku' => $id_buku
        ])->row();

        if (!$buku) {
            show_error("Buku tidak ditemukan!");
        }

        if ($buku->stok <= 0) {
            echo "Stok habis!";
            return;
        }

        $tanggal_pinjam = $this->input->post('tanggal_pinjam');
        $tanggal_kembali = date('Y-m-d', strtotime($tanggal_pinjam . ' +7 days'));

        $data = [
            'id_anggota'      => $id_anggota,
            'id_buku'         => $id_buku,
            'tanggal_pinjam'  => $tanggal_pinjam,
            'tanggal_kembali' => $tanggal_kembali,
            'status'          => 'dipinjam',
            'denda'           => 0
        ];

        $this->db->insert('transaksi', $data);

        // kurangi stok
        $this->db->set('stok', 'stok-1', FALSE);
        $this->db->where('id_buku', $id_buku);
        $this->db->update('buku');

        redirect('siswa/riwayat');
    }

    // =========================
    // RIWAYAT
    // =========================
    public function riwayat()
    {
        $id = $this->session->userdata('id_anggota');

        $this->db->select('transaksi.*, buku.nama_buku');
        $this->db->from('transaksi');
        $this->db->join('buku', 'buku.id_buku = transaksi.id_buku');
        $this->db->where('transaksi.id_anggota', $id);

        $data['riwayat'] = $this->db->get()->result();

        $this->load->view('siswa/riwayat', $data);
    }

    // =========================
    // DETAIL BUKU
    // =========================
    public function detail($id)
    {
        $data['buku'] = $this->db->get_where('buku', [
            'id_buku' => $id
        ])->row();

        if (!$data['buku']) {
            show_404();
        }

        $this->load->view('siswa/detail', $data);
    }

    // =========================
    // CETAK KARTU
    // =========================
    public function cetak_kartu()
    {
        $id = $this->session->userdata('id_anggota');

        $data['anggota'] = $this->db->get_where('anggota', [
            'id_anggota' => $id
        ])->row();

        if (!$data['anggota']) {
            show_error("Data anggota tidak ditemukan!");
        }

        $this->load->view('siswa/cetak_kartu', $data);
    }
}
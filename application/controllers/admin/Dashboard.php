<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

  public function __construct(){
    parent::__construct();
    if($this->session->userdata('role') != 'admin'){
      redirect('index.php/login');
    }
    $this->load->database();
  }

  public function index()
  {
    // 🔢 STATISTIK
    $data['total_anggota'] = $this->db->count_all('anggota');
    $data['total_buku'] = $this->db->count_all('buku');
    $data['total_transaksi'] = $this->db->count_all('transaksi');
    $data['total_petugas'] = 1;

    // 🔥 DATA ANGGOTA TERBARU
    $this->db->order_by('id_anggota', 'DESC');
    $this->db->limit(5);
    $data['anggota'] = $this->db->get('anggota')->result();

    // 🔥 USER ONLINE
    $data['online'] = $this->db->get('online_user')->result();

    // ===============================
    // 🔥 TAMBAHAN DASHBOARD PRO
    // ===============================

    // 📚 buku dipinjam
    $this->db->where('status', 'dipinjam');
    $data['buku_dipinjam'] = $this->db->count_all_results('transaksi');

    // 📚 jumlah buku per judul
$this->db->select('nama_buku, stok');
$data['buku_per_judul'] = $this->db->get('buku')->result();

    // 📚 buku tersedia (total stok)
    $this->db->select_sum('stok');
    $stok = $this->db->get('buku')->row();
    $data['buku_tersedia'] = $stok->stok ? $stok->stok : 0;

    // 🔄 peminjaman per bulan
    $this->db->select('MONTH(tanggal_pinjam) as bulan, COUNT(*) as jumlah');
    $this->db->group_by('MONTH(tanggal_pinjam)');
    $data['peminjaman_bulan'] = $this->db->get('transaksi')->result();

    // 📊 kategori buku (pakai penerbit biar aman)
    $this->db->select('penerbit as kategori, COUNT(*) as jumlah');
    $this->db->group_by('penerbit');
    $data['kategori_buku'] = $this->db->get('buku')->result();

    // ===============================
    // 🔍 FILTER BULAN (RANKING)
    // ===============================
    $bulan = $this->input->get('bulan');

    $this->db->select('buku.nama_buku, COUNT(transaksi.id_buku) as total');
    $this->db->from('transaksi');
    $this->db->join('buku', 'buku.id_buku = transaksi.id_buku');

    if($bulan){
        $this->db->where('DATE_FORMAT(transaksi.tanggal_pinjam,"%Y-%m") =', $bulan);
    }

    $this->db->group_by('transaksi.id_buku');
    $this->db->order_by('total','DESC');
    $this->db->limit(5);

    $result = $this->db->get()->result();

    // 🔥 FIX ERROR
    $data['ranking'] = $result ? $result : [];
    $data['label_buku'] = !empty($result) ? array_column($result,'nama_buku') : [];
    $data['jumlah_pinjam'] = !empty($result) ? array_column($result,'total') : [];

    // LOAD VIEW
    $this->load->view('admin/dashboard', $data);
  }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database(); // load sekali saja
    }

    public function index()
    {
        $this->load->view('siswa/dashboard');
    }

    public function daftar_buku()
{
    $keyword = $this->input->get('cari');

    if($keyword){
        $this->db->like('nama_buku', $keyword);
        $this->db->or_like('penerbit', $keyword);
    }

    $data['buku'] = $this->db->get('buku')->result();
    $this->load->view('siswa/daftar_buku', $data);
}

    public function pinjam()
    {
        $data['buku'] = $this->db->get('buku')->result();
        $this->load->view('siswa/pinjam_buku', $data);
    }

    // 🔥 PROSES PINJAM + CEK & KURANGI STOK
  public function proses_pinjam()
{
    $id_buku = $this->input->post('id_buku');
    $id_anggota = $this->session->userdata('id_anggota');

    if(!$id_anggota){
        echo "Silakan login dulu!";
        return;
    }

    $buku = $this->db->get_where('buku', ['id_buku' => $id_buku])->row();

    if (!$buku || $buku->stok <= 0) {
        echo "Stok habis atau buku tidak ditemukan!";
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

    public function pengembalian()
    {
        $data['peminjaman'] = $this->db
            ->get_where('transaksi', ['status' => 'Dipinjam'])
            ->result();

        $this->load->view('siswa/pengembalian_buku', $data);
    }

    public function detail($id){
    $data['buku'] = $this->db
        ->get_where('buku', ['id_buku' => $id])
        ->row();

    $this->load->view('siswa/detail', $data);
}

       public function riwayat()
{
    $keyword = $this->input->get('cari');

    $this->db->select('transaksi.*, buku.nama_buku');
    $this->db->from('transaksi');
    $this->db->join('buku', 'buku.id_buku = transaksi.id_buku');

    if($keyword){
        $this->db->like('buku.nama_buku', $keyword);
    }

    $this->db->where('id_anggota', $this->session->userdata('id_anggota'));

    $data['riwayat'] = $this->db->get()->result();

    $this->load->view('siswa/riwayat', $data);
}

    
}

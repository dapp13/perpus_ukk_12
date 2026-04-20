<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // =========================
    // DATA PEMINJAMAN
    // =========================
    public function peminjaman()
    {
        $this->db->select('transaksi.*, anggota.nama_anggota, buku.nama_buku');
        $this->db->from('transaksi');
        $this->db->join('anggota', 'anggota.id_anggota = transaksi.id_anggota');
        $this->db->join('buku', 'buku.id_buku = transaksi.id_buku');

        $data['transaksi'] = $this->db->get()->result();

        $this->load->view('admin/transaksi', $data);
    }

    // =========================
    // SETUJUI
    // =========================
    public function setujui($id)
    {
        $trx = $this->db->get_where('transaksi', [
            'id_transaksi' => $id
        ])->row();

        $this->db->where('id_transaksi', $id);
        $this->db->update('transaksi', ['status' => 'dipinjam']);

        // kurangi stok
        $this->db->set('stok', 'stok-1', FALSE);
        $this->db->where('id_buku', $trx->id_buku);
        $this->db->update('buku');

        redirect('admin/peminjaman');
    }

    // =========================
    // TOLAK (INI YANG BENER)
    // =========================
    public function tolak($id)
    {
        $this->db->where('id_transaksi', $id);
        $this->db->update('transaksi', ['status' => 'ditolak']);

        redirect('admin/peminjaman');
    }
}
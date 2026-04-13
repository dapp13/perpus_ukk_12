<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function index()
    {
        $tgl_awal  = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');
        $nama      = $this->input->get('nama');

        $this->db->select('transaksi.*, anggota.nama_anggota, buku.nama_buku');
        $this->db->from('transaksi');
        $this->db->join('anggota', 'anggota.id_anggota = transaksi.id_anggota');
        $this->db->join('buku', 'buku.id_buku = transaksi.id_buku');

        // 🔥 FILTER TANGGAL
        if($tgl_awal && $tgl_akhir){
            $this->db->where('tanggal_pinjam >=', $tgl_awal);
            $this->db->where('tanggal_pinjam <=', $tgl_akhir);
        }

        // 🔥 FILTER NAMA
        if($nama){
            $this->db->like('anggota.nama_anggota', $nama);
        }

        $data['laporan'] = $this->db->get()->result();

        // 🔥 HITUNG TOTAL BUKU KELUAR
        $data['total_buku'] = count($data['laporan']);

        $this->load->view('admin/laporan', $data);
    }

    // 🔥 DETAIL PER SISWA
    public function detail_siswa($id)
    {
        $this->db->select('transaksi.*, buku.nama_buku');
        $this->db->from('transaksi');
        $this->db->join('buku', 'buku.id_buku = transaksi.id_buku');
        $this->db->where('id_anggota', $id);

        $data['detail'] = $this->db->get()->result();

        $this->load->view('admin/laporan_detail', $data);
    }
}
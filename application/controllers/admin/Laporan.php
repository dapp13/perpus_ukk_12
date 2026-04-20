<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function index()
    {
        // 🔥 Ambil input
        $jenis            = $this->input->get('jenis');
        $tgl_awal         = $this->input->get('tgl_awal');
        $tgl_akhir        = $this->input->get('tgl_akhir');
        $nama             = $this->input->get('nama');

        $bulan            = $this->input->get('bulan');
        $tahun_bulanan    = $this->input->get('tahun_bulanan');
        $tahun_tahunan    = $this->input->get('tahun_tahunan');

        // 🔥 Query utama
        $this->db->select('transaksi.*, anggota.nama_anggota, buku.nama_buku');
        $this->db->from('transaksi');
        $this->db->join('anggota', 'anggota.id_anggota = transaksi.id_anggota');
        $this->db->join('buku', 'buku.id_buku = transaksi.id_buku');

        // ===============================
        // 🔥 FILTER UTAMA
        // ===============================

        // HARIAN
        if($jenis == 'harian' && !empty($tgl_awal)){
            $this->db->where('DATE(transaksi.tanggal_pinjam)', $tgl_awal);
        }

        // BULANAN
        elseif($jenis == 'bulanan' && !empty($bulan) && !empty($tahun_bulanan)){
            $this->db->where('MONTH(transaksi.tanggal_pinjam)', (int)$bulan);
            $this->db->where('YEAR(transaksi.tanggal_pinjam)', (int)$tahun_bulanan);
        }

        // TAHUNAN
        elseif($jenis == 'tahunan' && !empty($tahun_tahunan)){
            $this->db->where('YEAR(transaksi.tanggal_pinjam)', (int)$tahun_tahunan);
        }

        // ===============================
        // 🔍 FILTER TAMBAHAN
        // ===============================

        if(empty($jenis) && !empty($tgl_awal) && !empty($tgl_akhir)){
            $this->db->where('transaksi.tanggal_pinjam >=', $tgl_awal);
            $this->db->where('transaksi.tanggal_pinjam <=', $tgl_akhir);
        }

        if(!empty($nama)){
            $this->db->like('anggota.nama_anggota', $nama);
        }

        // 🔥 Eksekusi
        $data['laporan'] = $this->db->get()->result();
        $data['total_buku'] = count($data['laporan']);

        $this->load->view('admin/laporan', $data);
    }

}
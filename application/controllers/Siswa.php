<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');

        // 🔒 cek login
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

        $data['anggota'] = $this->db->get_where('anggota', [
            'id_anggota' => $id
        ])->row();

        $data['total_buku'] = $this->db->count_all('buku');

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
    // FORM PINJAM
    // =========================
    public function pinjam()
    {
        $data['buku'] = $this->db->get('buku')->result();
        $this->load->view('siswa/pinjam_buku', $data);
    }

    // =========================
    // PROSES PINJAM
    // =========================
    public function proses_pinjam()
    {
        $id_buku = $this->input->post('id_buku');
        $id_anggota = $this->session->userdata('id_anggota');

        // 🔍 cek buku
        $buku = $this->db->get_where('buku', [
            'id_buku' => $id_buku
        ])->row();

        if (!$buku) {
            show_error("Buku tidak ditemukan!");
        }

        // ❌ stok habis
        if ($buku->stok <= 0) {
            $this->session->set_flashdata('pesan', 'Stok buku habis!');
            redirect('siswa/pinjam');
        }

        // ❌ tidak boleh pinjam buku yang sama
        $cek = $this->db->get_where('transaksi', [
            'id_buku' => $id_buku,
            'id_anggota' => $id_anggota,
            'status !=' => 'dikembalikan'
        ])->row();

        if ($cek) {
            $this->session->set_flashdata('pesan', 'Kamu sudah meminjam / mengajukan buku ini!');
            redirect('siswa/pinjam');
        }

        $tanggal_pinjam = $this->input->post('tanggal_pinjam');
        $tanggal_kembali = date('Y-m-d', strtotime($tanggal_pinjam . ' +7 days'));

        // ✅ simpan dengan status MENUNGGU
        $data = [
            'id_anggota'      => $id_anggota,
            'id_buku'         => $id_buku,
            'tanggal_pinjam'  => $tanggal_pinjam,
            'tanggal_kembali' => $tanggal_kembali,
            'status'          => 'menunggu',
            'denda'           => 0
        ];

        $this->db->insert('transaksi', $data);

        // 🔔 notifikasi
        $this->session->set_flashdata('pesan', 'Pengajuan berhasil! Tunggu verifikasi admin');

        // 🔁 redirect aman
        redirect('siswa/riwayat');
    }

    // =========================
    // RIWAYAT
    // =========================
    public function riwayat()
    {
        $id = $this->session->userdata('id_anggota');
        $keyword = $this->input->get('cari');

        $this->db->select('transaksi.*, buku.nama_buku');
        $this->db->from('transaksi');
        $this->db->join('buku', 'buku.id_buku = transaksi.id_buku');
        $this->db->where('transaksi.id_anggota', $id);

        if ($keyword) {
            $this->db->like('buku.nama_buku', $keyword);
        }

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
// PROFIL
// =========================
public function profil()
{
    $id = $this->session->userdata('id_anggota');

    $data['anggota'] = $this->db->get_where('anggota', [
        'id_anggota' => $id
    ])->row();

    $this->load->view('siswa/profil', $data);
}



// =========================
// UPDATE PROFIL
// =========================
public function update_profil()
{
    $id = $this->session->userdata('id_anggota');

    $data = [
        'nama_anggota' => $this->input->post('nama_anggota'),
        'kelas'        => $this->input->post('kelas'),
        'jurusan'      => $this->input->post('jurusan')
    ];

    $this->db->where('id_anggota', $id);
    $this->db->update('anggota', $data);

    $this->session->set_flashdata('pesan', 'Profil berhasil diupdate');

    redirect('siswa/profil');
}

// =========================
// CETAK KARTU ANGGOTA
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


public function pinjam_ajax()
{
    $id_buku = $this->input->post('id_buku');
    $id_anggota = $this->session->userdata('id_anggota');

    $buku = $this->db->get_where('buku', [
        'id_buku' => $id_buku
    ])->row();

    if (!$buku) {
        echo json_encode(['status'=>'error','msg'=>'Buku tidak ditemukan']);
        return;
    }

    if ($buku->stok <= 0) {
        echo json_encode(['status'=>'error','msg'=>'Stok habis']);
        return;
    }

    $cek = $this->db->get_where('transaksi', [
        'id_buku'=>$id_buku,
        'id_anggota'=>$id_anggota,
        'status !='=>'dikembalikan'
    ])->row();

    if ($cek) {
        echo json_encode(['status'=>'error','msg'=>'Sudah dipinjam']);
        return;
    }

    $this->db->insert('transaksi', [
        'id_anggota'=>$id_anggota,
        'id_buku'=>$id_buku,
        'tanggal_pinjam'=>date('Y-m-d'),
        'tanggal_kembali'=>date('Y-m-d', strtotime('+7 days')),
        'status'=>'menunggu',
        'denda'=>0
    ]);

    echo json_encode(['status'=>'success']);
}


}
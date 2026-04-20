<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    public function index(){
        $this->db->select('transaksi.*, anggota.nama_anggota, buku.nama_buku');
        $this->db->from('transaksi');
        $this->db->join('anggota', 'anggota.id_anggota = transaksi.id_anggota');
        $this->db->join('buku', 'buku.id_buku = transaksi.id_buku');
        $this->db->order_by('id_transaksi', 'DESC');

        $data['transaksi'] = $this->db->get()->result();

        $this->load->view('admin/transaksi', $data);
    }

    public function tambah(){
        $data['anggota'] = $this->db->get('anggota')->result();
        $data['buku']    = $this->db->get('buku')->result();
        $this->load->view('admin/transaksi_tambah', $data);
    }

   public function simpan(){
    $id_buku    = $this->input->post('id_buku');
    $id_anggota = $this->input->post('id_anggota');

    // 🔥 HANDLE INPUT MANUAL ANGGOTA
    if(!is_numeric($id_anggota)){
        $this->db->insert('anggota', [
            'nama_anggota' => $id_anggota
        ]);
        $id_anggota = $this->db->insert_id();
    }

    // 🔥 HANDLE INPUT MANUAL BUKU
    if(!is_numeric($id_buku)){
        $this->db->insert('buku', [
            'nama_buku' => $id_buku,
            'stok' => 1
        ]);
        $id_buku = $this->db->insert_id();
    }

    // 🔥 CEK STOK
    $buku = $this->db->get_where('buku', ['id_buku'=>$id_buku])->row();

    if(!$buku || $buku->stok <= 0){
        echo "Stok buku habis!";
        return;
    }

    $tanggal_pinjam  = $this->input->post('tanggal_pinjam');
    $tanggal_kembali = date('Y-m-d', strtotime($tanggal_pinjam . ' +7 days'));

    $data = [
        'id_anggota'      => $id_anggota,
        'id_buku'         => $id_buku,
        'tanggal_pinjam'  => $tanggal_pinjam,
        'tanggal_kembali' => $tanggal_kembali,
        'status'          => 'dipinjam',
        'denda'           => 0
    ];

    // 🔥 KURANGI STOK
    $this->db->set('stok', 'stok-1', FALSE);
    $this->db->where('id_buku', $id_buku);
    $this->db->update('buku');

    $this->db->insert('transaksi', $data);

    redirect('admin/transaksi');
}

    public function kembali($id){
        $trx = $this->db->get_where('transaksi', ['id_transaksi' => $id])->row();

        if($trx){

            // 🔥 TAMBAH STOK
            $this->db->set('stok', 'stok+1', FALSE);
            $this->db->where('id_buku', $trx->id_buku);
            $this->db->update('buku');

            $tanggal_kembali_real = date('Y-m-d');

            // 🔥 HITUNG DENDA (Rp2000/hari)
            $batas_kembali = strtotime($trx->tanggal_kembali);
            $kembali_real  = strtotime($tanggal_kembali_real);

            $telat_hari = ceil(($kembali_real - $batas_kembali) / (60*60*24));

            $denda = 0;
            if($telat_hari > 0){
                $denda = $telat_hari * 2000; // 🔥 sesuai request kamu
            }

            // UPDATE
            $this->db->where('id_transaksi', $id);
            $this->db->update('transaksi', [
                'status'          => 'dikembalikan',
                'tanggal_kembali' => $tanggal_kembali_real,
                'denda'           => $denda
            ]);
        }

        redirect('admin/transaksi');
    }

    public function hapus($id){
        $this->db->delete('transaksi', ['id_transaksi'=>$id]);
        redirect('admin/transaksi');
    }

    public function detail($id){
        $this->db->select('
            transaksi.*,
            anggota.nis,
            anggota.nama_anggota,
            anggota.kelas,
            anggota.jurusan,
            buku.id_buku as kode_buku,
            buku.nama_buku as judul_buku,
            buku.penerbit
        ');
        $this->db->from('transaksi');
        $this->db->join('anggota', 'anggota.id_anggota = transaksi.id_anggota');
        $this->db->join('buku', 'buku.id_buku = transaksi.id_buku');
        $this->db->where('transaksi.id_transaksi', $id);

        $data['transaksi'] = $this->db->get()->row();
        $this->load->view('admin/transaksi_detail', $data);
    }

    public function edit($id){
    $data['transaksi'] = $this->db->get_where('transaksi', [
        'id_transaksi' => $id
    ])->row();

    $data['anggota'] = $this->db->get('anggota')->result();
    $data['buku']    = $this->db->get('buku')->result();

    $this->load->view('admin/transaksi_edit', $data);
}

public function update($id){
    $id_buku    = $this->input->post('id_buku');
    $id_anggota = $this->input->post('id_anggota');

    // 🔥 HANDLE INPUT MANUAL
    if(!is_numeric($id_anggota)){
        $this->db->insert('anggota', [
            'nama_anggota' => $id_anggota
        ]);
        $id_anggota = $this->db->insert_id();
    }

    if(!is_numeric($id_buku)){
        $this->db->insert('buku', [
            'nama_buku' => $id_buku,
            'stok' => 1
        ]);
        $id_buku = $this->db->insert_id();
    }

    $data = [
        'id_anggota'      => $id_anggota,
        'id_buku'         => $id_buku,
        'tanggal_pinjam'  => $this->input->post('tanggal_pinjam'),
        'tanggal_kembali' => $this->input->post('tanggal_kembali')
    ];

    $this->db->where('id_transaksi', $id);
    $this->db->update('transaksi', $data);

    redirect('admin/transaksi');
}


public function setujui($id)
{
    $trx = $this->db->get_where('transaksi', [
        'id_transaksi' => $id
    ])->row();

    if (!$trx) show_404();

    $this->db->where('id_transaksi', $id);
    $this->db->update('transaksi', ['status' => 'dipinjam']);

    $this->db->set('stok', 'stok-1', FALSE);
    $this->db->where('id_buku', $trx->id_buku);
    $this->db->update('buku');

    redirect('admin/transaksi');
}

public function tolak($id)
{
    $this->db->where('id_transaksi', $id);
    $this->db->update('transaksi', ['status' => 'ditolak']);

    redirect('admin/transaksi');
}

}
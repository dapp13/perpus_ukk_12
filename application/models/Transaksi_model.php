<?php
class Transaksi_model extends CI_Model {

    public function pinjam()
    {
        $data = [
            'id_buku' => $this->input->post('id_buku'),
            'nama_siswa' => $this->input->post('nama_siswa'),
            'tanggal_pinjam' => date('Y-m-d'),
            'status' => 'Dipinjam'
        ];
        $this->db->insert('transaksi', $data);
    }

    public function list_peminjaman()
    {
        return $this->db->get_where('transaksi', ['status' => 'Dipinjam'])->result();
    }

    public function kembalikan($id)
    {
        $this->db->where('id', $id);
        $this->db->update('transaksi', ['status' => 'Dikembalikan', 'tanggal_kembali' => date('Y-m-d')]);
    }
}
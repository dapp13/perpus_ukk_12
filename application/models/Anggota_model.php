<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anggota_model extends CI_Model {

    public function getAll() {
        return $this->db->get('anggota')->result();
    }

    public function getById($id) {
        return $this->db->get_where('anggota', ['id_anggota'=>$id])->row();
    }

    public function insert($data) {
        $this->db->insert('anggota', $data);
    }

    public function update($id, $data) {
        $this->db->where('id_anggota', $id);
        $this->db->update('anggota', $data);
    }

    public function delete($id) {
        $this->db->delete('anggota', ['id_anggota'=>$id]);
    }
}

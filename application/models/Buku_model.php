<?php
class Buku_model extends CI_Model {

    public function get_all()
    {
        return $this->db->get('buku')->result();
    }
}
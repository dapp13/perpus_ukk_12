<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing extends CI_Controller {

    public function index()
    {
        $this->load->database();

        $data['buku'] = $this->db->get('buku')->result();

        $this->load->view('landing/index', $data);
    }
}
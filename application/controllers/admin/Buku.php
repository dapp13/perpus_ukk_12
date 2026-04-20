<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
    }

    // ===============================
    // 📚 LIST DATA
    // ===============================
    public function index(){
        $data['buku'] = $this->db->get('buku')->result();
        $this->load->view('admin/buku', $data);
    }

    // ===============================
    // ➕ FORM TAMBAH
    // ===============================
    public function tambah(){
        $this->load->view('admin/buku_tambah');
    }

    // ===============================
    // 💾 SIMPAN + UPLOAD COVER
    // ===============================
    public function simpan()
    {
        $config['upload_path']   = FCPATH . 'uploads/cover/';
        $config['allowed_types'] = '*'; // 🔥 biar gak error CI
        $config['max_size']      = 2048;
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload');
        $this->upload->initialize($config);

        $cover = null;

        if (!empty($_FILES['cover']['name'])) {

            if (!$this->upload->do_upload('cover')) {

                echo "<h3 style='color:red'>UPLOAD ERROR:</h3>";
                echo $this->upload->display_errors();
                exit;

            } else {

                $file = $this->upload->data();

                // 🔥 FIX EXTENSION (hapus titik)
                $ext = str_replace('.', '', strtolower($file['file_ext']));

                // 🔒 VALIDASI EXTENSION
                $allowed_ext = ['jpg','jpeg','png','webp'];

                if (!in_array($ext, $allowed_ext)) {
                    unlink($file['full_path']);
                    die("Format file tidak didukung!");
                }

                // 🔒 VALIDASI MIME (lebih aman)
                $allowed_mime = ['image/jpeg','image/png','image/webp'];

                if (!in_array($file['file_type'], $allowed_mime)) {
                    unlink($file['full_path']);
                    die("File bukan gambar valid!");
                }

                $cover = $file['file_name'];
            }
        }

        $data = [
            'nama_buku'    => $this->input->post('nama_buku'),
            'genre'        => $this->input->post('genre'),
            'tahun_terbit' => $this->input->post('tahun_terbit'),
            'penerbit'     => $this->input->post('penerbit'),
            'stok'         => $this->input->post('stok'),
            'cover'        => $cover
        ];

        $this->db->insert('buku', $data);

        redirect('admin/buku');
    }

    // ===============================
    // ❌ HAPUS + DELETE FILE
    // ===============================
    public function hapus($id){

        $buku = $this->db->get_where('buku', ['id_buku' => $id])->row();

        if($buku && $buku->cover){
            $path = FCPATH . 'uploads/cover/' . $buku->cover;

            if(file_exists($path)){
                unlink($path);
            }
        }

        $this->db->delete('buku', ['id_buku'=>$id]);

        redirect('admin/buku');
    }

    // ===============================
    // ✏️ EDIT
    // ===============================
    public function edit($id){
        $data['buku'] = $this->db->get_where('buku', ['id_buku'=>$id])->row();
        $this->load->view('admin/buku_edit', $data);
    }

    // ===============================
    // 🔄 UPDATE + GANTI COVER
    // ===============================
    public function update()
    {
        $id = $this->input->post('id_buku');
        $buku = $this->db->get_where('buku', ['id_buku'=>$id])->row();

        $config['upload_path']   = FCPATH . 'uploads/cover/';
        $config['allowed_types'] = '*';
        $config['max_size']      = 2048;
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload');
        $this->upload->initialize($config);

        $cover = $buku->cover;

        if (!empty($_FILES['cover']['name'])) {

            if ($this->upload->do_upload('cover')) {

                $file = $this->upload->data();

                // 🔥 FIX EXTENSION
                $ext = str_replace('.', '', strtolower($file['file_ext']));

                $allowed_ext = ['jpg','jpeg','png','webp'];

                if (!in_array($ext, $allowed_ext)) {
                    unlink($file['full_path']);
                    die("Format file tidak didukung!");
                }

                $allowed_mime = ['image/jpeg','image/png','image/webp'];

                if (!in_array($file['file_type'], $allowed_mime)) {
                    unlink($file['full_path']);
                    die("File bukan gambar valid!");
                }

                // 🔥 hapus cover lama
                if($buku->cover){
                    $old = FCPATH . 'uploads/cover/'.$buku->cover;
                    if(file_exists($old)){
                        unlink($old);
                    }
                }

                $cover = $file['file_name'];

            } else {
                echo "<h3 style='color:red'>UPLOAD ERROR:</h3>";
                echo $this->upload->display_errors();
                exit;
            }
        }

        $data = [
            'nama_buku'    => $this->input->post('nama_buku'),
            'genre'        => $this->input->post('genre'),
            'tahun_terbit' => $this->input->post('tahun_terbit'),
            'penerbit'     => $this->input->post('penerbit'),
            'stok'         => $this->input->post('stok'),
            'cover'        => $cover
        ];

        $this->db->update('buku', $data, ['id_buku'=>$id]);

        redirect('admin/buku');
    }
}
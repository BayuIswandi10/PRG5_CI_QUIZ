<?php
    defined('BASEPATH') OR exit('No direct script access allowed');
    
    class Login_model extends CI_Model{
        private $_table = "jenis_buku";
        private $_table1 = "buku";

        public function getAll(){
            return $this->db->get($this->_table)->result();
        }

        public function getAllBuku(){
            return $this->db->get($this->_table1)->result();
        }

        // public function getByUsernamePassword(){
        //     $post1 = $this->input->post();
        //     $username = $post1["username"];
        //     $password = $post1["pass"];
        //     $array = array('username' => $username, 'password' => $password);
        //     $query = $this->db->get_where($this->_table,$array);
        //     return $query->row();
        // }


        //jenis buku
        public function saveJenisBuku(){
            $post = $this->input->post();
            $this->kode_jenis = $post['kode_jenis'];
            $this->deskripsi_jenis = $post['deskripsi_jenis'];
            
            return $this->db->insert($this->_table, $this);
        }

        public function get_user_data($user_id){
            $query = $this->db->get_where('jenis_buku', array('kode_jenis' => $user_id));
            return $query->row_array();
        }

        public function update_user($user_id, $user_data) {
            // Update an existing user in the 'users' table
            $this->db->where('kode_jenis', $user_id);
            $this->db->update('jenis_buku', $user_data);
        }
    
        public function delete_user($user_id) {
            // Delete a user from the 'users' table
            $this->db->where('kode_jenis', $user_id);
            $this->db->delete('jenis_buku');
        }



        //buku
        public function saveBuku(){
            $post1 = $this->input->post1();
            $this->kode_buku = $post1['kode_buku'];
            $this->kode_jenis = $post1['kode_jenis'];
            $this->judul_buku = $post1['judul_buku'];
            $this->pengarang = $post1['pengarang'];
            $this->penerbit = $post1['penerbit'];
            $this->tahun_terbit = $post1['tahun_terbit'];
            $this->jumlah_buku = $post1['jumlah_buku'];
            
            return $this->db->insert($this->_table1, $this);
        }

        public function get_buku_data($buku_id){
            $query = $this->db->get_where('buku', array('kode_buku' => $buku_id));
            return $query->row_array();
        }

        public function update_buku($buku_id, $buku_data) {

            $this->db->where('kode_buku', $buku_id);
            $this->db->update('buku', $buku_data);
        }

        public function delete_buku($buku_id) {

            $this->db->where('kode_buku', $buku_id);
            $this->db->delete('buku');
        }
    }
?>
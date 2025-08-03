<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_input extends CI_Controller{

    public function __construct(){
        parent::__construct();
        $this->load->model("login_model");
        //loading sesstion library
        $this->load->library('session');
    }

    public function index(){
        $data['jenis_buku'] = $this->login_model->getAllBuku();
        $this->load->view('buku_input');
    }

    public function tambahBuku(){
        $buku = $this->login_model;
        $result = $buku->saveBuku();
        if($result > 0) $this->sukses();
        else $this->gagal();
    }

    function sukses(){
        redirect(site_url('buku_lihat'));
    }
    function gagal(){
        echo "<script>alert('input data gagal)</script>";
    }

}

?>


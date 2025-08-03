<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class JenisBuku_input extends CI_Controller{

    public function __construct(){
        parent::__construct();
        $this->load->model("login_model");
        //loading sesstion library
        $this->load->library('session');
    }

    public function index(){
        $this->load->view('jenisBuku_input');
    }

    public function tambah(){
        $user = $this->login_model;
        $result = $user->saveJenisBuku();
        if($result > 0) $this->sukses();
        else $this->gagal();
    }

    function sukses(){
        redirect(site_url('jenisBuku_lihat'));
    }
    function gagal(){
        echo "<script>alert('input data gagal)</script>";
    }

}

?>


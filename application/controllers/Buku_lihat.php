<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_lihat extends CI_Controller{

    public function __construct(){
        parent::__construct();
        $this->load->model("login_model");
        //loading sesstion library
        $this->load->library('session');
    }

    public function index(){
        $data["buku"] = $this->login_model->getAllBuku();
        $this->load->view('buku_lihat',$data);
    }

}

?>


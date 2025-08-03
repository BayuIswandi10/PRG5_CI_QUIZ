<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class JenisBuku_lihat extends CI_Controller{

    public function __construct(){
        parent::__construct();
        $this->load->model("login_model");
        //loading sesstion library
        $this->load->library('session');
    }

    public function index(){
        $data["jenis_buku"] = $this->login_model->getAll();
        $this->load->view('jenisBuku_lihat',$data);
    }

}

?>


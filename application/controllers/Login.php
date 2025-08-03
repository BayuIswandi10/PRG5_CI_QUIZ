<?php
    defined('BASEPATH') OR exit('No direct script access allowed');
    
    class Login extends CI_Controller{
        public function index(){
            $this->load->view('login');
        }
        
        public function __construct()
        {
            parent::__construct();
            $this->load->model("login_model");
        }

        public function ceklogin()
        {
            $post = $this->input->post();
            if(isset($post["username"]) && isset($post["pass"]))
            {
                //cek user
                $user = $this->login_model;
                $data = $user->getByUsernamePassword();
                
                if($data != null)
                {
                    $username = $data->username;
                    $name = $data->nama;
                    $role = $data->role;
                    $password = $data->password;

                    $newdata = array(
                        'user_username' => $username,
                        'user_name' => $name,
                        'user_role' => $role,
                    );
                    $this->session->set_userdata($newdata);

                    if($role == "Admin"){
                        redirect(site_url('dashboard'));
                    }
                    else if($role == "Dosen"){
                        echo "<script>alert('Hallo Dosen ?');</script>";
                    }
                } else {
                    echo "<script>alert('User atau Password tidak terdaftar !');</script>";
                    $this->load->view("login");
                }
            } else {
                $this->load->view("login");
            }
        }
    }
?>
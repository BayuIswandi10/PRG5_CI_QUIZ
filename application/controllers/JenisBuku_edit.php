<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class JenisBuku_edit extends CI_Controller {

    public function index(){
        $this->load->view('jenisBuku_edit');
    }

    public function __construct() {
        parent::__construct();
        $this->load->model("login_model");

        $this->load->library('session');
    }

    public function edit($user_id){
        $data['user_data'] = $this->login_model->get_user_data($user_id);

        $this->load->view('jenisBuku_edit', $data);
    }

    public function update($user_id){
            // Check if the form is submitted
            if ($this->input->post()) {
            // Get the form data
            $user_data = array(
                'deskripsi_jenis' => $this->input->post('deskripsi_jenis')
            );
    
            // Load the database library
            $this->load->database();
    
            // Use the Query Builder class to update the user's information
            $this->db->where('kode_jenis', $user_id);
            $this->db->update('jenis_buku', $user_data);
    
            // Check if the update was successful
            if ($this->db->affected_rows() > 0) {
                // Redirect to a success page or back to the user list
                redirect('jenisBuku_lihat'); // You should replace 'user_lihat' with the actual URL to your user view page
            } else {
                $data['user_data'] = $this->login_model->get_user_data($user_id);
                $this->load->view('jenisBuku_edit', $data);
            }
        }   
    }

    public function delete($user_id) {
        // Load the user data based on $user_id from a model (e.g., UserModel)
        $user_data = $this->login_model->get_user_data($user_id);
    
        if ($user_data) {
            // Call a method in your model to delete the user
            $this->login_model->delete_user($user_id);
    
            // Redirect to the user list or a success page after deletion
            redirect('jenisBuku_lihat'); // Replace 'user_list' with the actual URL of your user list page
        } else {
            // Handle the case where the user does not exist
            show_error('User not found', 404);
        }
    }
    

}    
?>
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Form_validation $form_validation
 */
class Profile extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $data['title'] = 'Profil Saya';
        $data['user'] = $this->db->get_where('users', ['id' => $this->session->userdata('user_id')])->row_array();
        if (!$data['user']) {
            $this->session->sess_destroy();
            redirect('auth');
        }
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('profile/index', $data);
        $this->load->view('templates/footer');
    }

    public function update()
    {
        if ($this->input->method() !== 'post') {
            redirect('profile');
        }

        $this->form_validation->set_rules('name', 'Nama Lengkap', 'required|trim');
        if ($this->input->post('password')) {
            $this->form_validation->set_rules('password', 'Password Baru', 'min_length[6]');
        }

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('profile');
        }

        $id = $this->session->userdata('user_id');
        $update = ['name' => $this->input->post('name', TRUE)];
        if ($this->input->post('password')) {
            $update['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
        }
        $this->db->update('users', $update, ['id' => $id]);
        $this->session->set_userdata('name', $update['name']);
        $this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
        redirect('profile');
    }
}

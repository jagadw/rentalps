<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Form_validation $form_validation
 */
class Auth extends CI_Controller
{
    public function index()
    {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Login - Joyverse';
            $this->load->view('auth/login', $data);
        } else {
            $this->_login();
        }
    }

    private function _login()
    {
        $email = $this->input->post('email', TRUE);
        $password = $this->input->post('password');

        $user = $this->db->select('users.*, roles.role_name')
            ->from('users')
            ->join('roles', 'users.role_id = roles.id')
            ->where('users.email', $email)
            ->get()->row_array();

        if ($user) {
            if ($user['is_active'] == 1) {
                if (password_verify($password, $user['password'])) {
                    $this->session->set_userdata([
                        'user_id'   => $user['id'],
                        'name'      => $user['name'],
                        'email'     => $user['email'],
                        'role_id'   => $user['role_id'],
                        'role_name' => $user['role_name']
                    ]);
                    redirect('dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Password salah!');
                    redirect('auth');
                }
            } else {
                $this->session->set_flashdata('error', 'Akun ini sedang dinonaktifkan.');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('error', 'Email tidak terdaftar!');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}

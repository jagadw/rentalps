<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Form_validation $form_validation
 * @property Rbac_model $Rbac_model
 */
class Users extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $data['title'] = 'Manajemen User';
        $data['users'] = $this->Rbac_model->get_users_with_role();
        $data['roles'] = $this->Rbac_model->get_all_roles();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('users/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        if ($this->input->method() !== 'post') {
            redirect('users');
        }

        $this->form_validation->set_rules('name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('role_id', 'Role', 'required|integer');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('users');
        }

        $role_id = (int)$this->input->post('role_id');
        if (!$this->Rbac_model->get_role_by_id($role_id)) {
            $this->session->set_flashdata('error', 'Role tidak valid.');
            redirect('users');
        }

        $this->db->insert('users', [
            'name'      => $this->input->post('name', TRUE),
            'email'     => $this->input->post('email', TRUE),
            'password'  => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'role_id'   => $role_id,
            'is_active' => $this->input->post('is_active') ? 1 : 0
        ]);
        $this->session->set_flashdata('success', 'Akun pengguna berhasil ditambahkan.');
        redirect('users');
    }

    public function update($id = NULL)
    {
        if ($this->input->method() !== 'post' || !$id) {
            redirect('users');
        }

        $user = $this->db->get_where('users', ['id' => (int)$id])->row_array();
        if (!$user) {
            $this->session->set_flashdata('error', 'Pengguna tidak ditemukan.');
            redirect('users');
        }

        $this->form_validation->set_rules('name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('role_id', 'Role', 'required|integer');
        if ($this->input->post('password')) {
            $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
        }

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('users');
        }

        $email = $this->input->post('email', TRUE);
        $dup = $this->db->where('email', $email)->where('id !=', (int)$id)->count_all_results('users');
        if ($dup > 0) {
            $this->session->set_flashdata('error', 'Email sudah digunakan oleh pengguna lain.');
            redirect('users');
        }

        $role_id = (int)$this->input->post('role_id');
        if (!$this->Rbac_model->get_role_by_id($role_id)) {
            $this->session->set_flashdata('error', 'Role tidak valid.');
            redirect('users');
        }

        $update = [
            'name'      => $this->input->post('name', TRUE),
            'email'     => $email,
            'role_id'   => $role_id,
            'is_active' => ((int)$id === (int)$this->session->userdata('user_id')) ? 1 : ($this->input->post('is_active') ? 1 : 0)
        ];
        if ($this->input->post('password')) {
            $update['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
        }

        $this->db->update('users', $update, ['id' => (int)$id]);
        $this->session->set_flashdata('success', 'Data pengguna berhasil diperbarui.');
        redirect('users');
    }

    public function delete($id = NULL)
    {
        if ($this->input->method() !== 'post' || !$id) {
            redirect('users');
        }

        if ((int)$id === (int)$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
            redirect('users');
        }

        $user = $this->db->get_where('users', ['id' => (int)$id])->row_array();
        if (!$user) {
            $this->session->set_flashdata('error', 'Pengguna tidak ditemukan.');
            redirect('users');
        }

        $used = $this->db->where('user_id', (int)$id)->count_all_results('rentals');
        if ($used > 0) {
            $this->session->set_flashdata('error', 'Pengguna tidak dapat dihapus karena memiliki riwayat transaksi.');
            redirect('users');
        }

        $this->db->delete('users', ['id' => (int)$id]);
        $this->session->set_flashdata('success', 'Pengguna berhasil dihapus.');
        redirect('users');
    }

    public function toggle_status($id = NULL)
    {
        if ($this->input->method() !== 'post' || !$id) {
            redirect('users');
        }

        if ((int)$id === (int)$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Tidak dapat menonaktifkan akun yang sedang digunakan.');
            redirect('users');
        }

        $user = $this->db->get_where('users', ['id' => (int)$id])->row_array();
        if ($user) {
            $new_status = $user['is_active'] ? 0 : 1;
            $this->db->update('users', ['is_active' => $new_status], ['id' => (int)$id]);
        }
        redirect('users');
    }
}

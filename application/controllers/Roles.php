<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Form_validation $form_validation
 * @property Rbac_model $Rbac_model
 */
class Roles extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $data['title'] = 'Manajemen Role & RBAC';
        $data['roles'] = $this->Rbac_model->get_all_roles();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('roles/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        if ($this->input->method() !== 'post') {
            redirect('roles');
        }

        $this->form_validation->set_rules('role_name', 'Nama Role', 'required|trim');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('roles');
        }

        $this->db->insert('roles', [
            'role_name'   => $this->input->post('role_name', TRUE),
            'description' => $this->input->post('description', TRUE)
        ]);
        $this->session->set_flashdata('success', 'Role berhasil ditambahkan.');
        redirect('roles');
    }

    public function update($id = NULL)
    {
        if ($this->input->method() !== 'post' || !$id) {
            redirect('roles');
        }

        $role = $this->Rbac_model->get_role_by_id((int)$id);
        if (!$role) {
            $this->session->set_flashdata('error', 'Role tidak ditemukan.');
            redirect('roles');
        }

        $this->form_validation->set_rules('role_name', 'Nama Role', 'required|trim');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('roles');
        }

        $this->db->update('roles', [
            'role_name'   => $this->input->post('role_name', TRUE),
            'description' => $this->input->post('description', TRUE)
        ], ['id' => (int)$id]);

        $this->session->set_flashdata('success', 'Role berhasil diperbarui.');
        redirect('roles');
    }

    public function delete($id = NULL)
    {
        if ($this->input->method() !== 'post' || !$id) {
            redirect('roles');
        }

        if ((int)$id === 1) {
            $this->session->set_flashdata('error', 'Role Administrator tidak dapat dihapus.');
            redirect('roles');
        }

        $role = $this->Rbac_model->get_role_by_id((int)$id);
        if (!$role) {
            $this->session->set_flashdata('error', 'Role tidak ditemukan.');
            redirect('roles');
        }

        $used = $this->db->where('role_id', (int)$id)->count_all_results('users');
        if ($used > 0) {
            $this->session->set_flashdata('error', 'Role tidak dapat dihapus karena masih digunakan oleh user.');
            redirect('roles');
        }

        $this->db->delete('roles', ['id' => (int)$id]);
        $this->session->set_flashdata('success', 'Role berhasil dihapus.');
        redirect('roles');
    }

    public function access($role_id = NULL)
    {
        if (!$role_id) {
            redirect('roles');
        }

        $role = $this->Rbac_model->get_role_by_id((int)$role_id);
        if (!$role) {
            $this->session->set_flashdata('error', 'Role tidak ditemukan.');
            redirect('roles');
        }

        $data['title'] = 'Matriks Hak Akses Menu';
        $data['role'] = $role;
        $data['menus'] = $this->Rbac_model->get_all_menus();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('roles/access', $data);
        $this->load->view('templates/footer');
    }

    public function change_access()
    {
        if ($this->input->method() !== 'post') {
            redirect('roles');
        }

        $role_id = (int)$this->input->post('role_id');
        if (!$role_id || !$this->Rbac_model->get_role_by_id($role_id)) {
            $this->session->set_flashdata('error', 'Role tidak valid.');
            redirect('roles');
        }

        $menu_ids = $this->input->post('menu_ids');
        if (!is_array($menu_ids)) {
            $menu_ids = [];
        }

        $this->db->trans_start();
        $this->db->delete('role_access_menu', ['role_id' => $role_id]);
        foreach ($menu_ids as $m_id) {
            $this->db->insert('role_access_menu', [
                'role_id' => $role_id,
                'menu_id' => (int)$m_id
            ]);
        }
        $this->db->trans_complete();

        $this->session->set_flashdata('success', 'Matriks hak akses berhasil diperbarui.');
        redirect('roles/access/' . $role_id);
    }
}

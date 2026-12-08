<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 */
class Rbac_model extends CI_Model
{
    public function get_all_roles()
    {
        return $this->db->get('roles')->result_array();
    }

    public function get_role_by_id($id)
    {
        return $this->db->get_where('roles', ['id' => $id])->row_array();
    }

    public function get_all_menus()
    {
        $this->db->order_by('sort_order', 'ASC');
        return $this->db->get('menus')->result_array();
    }

    public function get_users_with_role()
    {
        $this->db->select('users.*, roles.role_name');
        $this->db->from('users');
        $this->db->join('roles', 'users.role_id = roles.id');
        $this->db->order_by('users.id', 'ASC');
        return $this->db->get()->result_array();
    }
}

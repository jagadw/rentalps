<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function is_logged_in()
{
    /** @var object $ci */
    $ci = get_instance();
    if (!$ci->session->userdata('user_id')) {
        redirect('auth');
    }
}

function check_access()
{
    /** @var object $ci */
    $ci = get_instance();
    is_logged_in();

    $role_id = $ci->session->userdata('role_id');
    $segment = strtolower($ci->uri->segment(1) ?: 'dashboard');

    $menu = $ci->db->get_where('menus', ['url' => $segment, 'is_active' => 1])->row_array();
    if (!$menu) {
        redirect('blocked');
    }

    $access = $ci->db->get_where('role_access_menu', [
        'role_id' => $role_id,
        'menu_id' => $menu['id']
    ])->row_array();

    if (!$access) {
        redirect('blocked');
    }
}

function get_user_menus()
{
    /** @var object $ci */
    $ci = get_instance();
    $role_id = $ci->session->userdata('role_id');
    $ci->db->select('menus.*');
    $ci->db->from('menus');
    $ci->db->join('role_access_menu', 'menus.id = role_access_menu.menu_id');
    $ci->db->where('role_access_menu.role_id', $role_id);
    $ci->db->where('menus.is_active', 1);
    $ci->db->order_by('menus.sort_order', 'ASC');
    return $ci->db->get()->result_array();
}

function check_role_menu($role_id, $menu_id)
{
    /** @var object $ci */
    $ci = get_instance();
    $res = $ci->db->get_where('role_access_menu', [
        'role_id' => $role_id,
        'menu_id' => $menu_id
    ]);
    return $res->num_rows() > 0 ? 'checked="checked"' : '';
}

function format_rupiah($angka)
{
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

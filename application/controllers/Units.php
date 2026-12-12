<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Form_validation $form_validation
 */
class Units extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $data['title'] = 'Master Unit PlayStation';
        $data['units'] = $this->db->get('ps_units')->result_array();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('units/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        if ($this->input->method() !== 'post') {
            redirect('units');
        }

        $this->form_validation->set_rules('kode_unit', 'Kode Unit', 'required|trim|is_unique[ps_units.kode_unit]');
        $this->form_validation->set_rules('nama_unit', 'Nama Unit', 'required|trim');
        $this->form_validation->set_rules('tipe_konsol', 'Tipe Konsol', 'required|in_list[PS3,PS4,PS5]');
        $this->form_validation->set_rules('nomor_tv', 'Nomor TV', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[Tersedia,Disewa,Maintenance]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('units');
        }

        $this->db->insert('ps_units', [
            'kode_unit'   => $this->input->post('kode_unit', TRUE),
            'nama_unit'   => $this->input->post('nama_unit', TRUE),
            'tipe_konsol' => $this->input->post('tipe_konsol', TRUE),
            'nomor_tv'    => $this->input->post('nomor_tv', TRUE),
            'status'      => $this->input->post('status', TRUE),
            'keterangan'  => $this->input->post('keterangan', TRUE)
        ]);
        $this->session->set_flashdata('success', 'Unit PS berhasil ditambahkan.');
        redirect('units');
    }

    public function update($id = NULL)
    {
        if ($this->input->method() !== 'post' || !$id) {
            redirect('units');
        }

        $unit = $this->db->get_where('ps_units', ['id' => (int)$id])->row_array();
        if (!$unit) {
            $this->session->set_flashdata('error', 'Unit PS tidak ditemukan.');
            redirect('units');
        }

        $this->form_validation->set_rules('kode_unit', 'Kode Unit', 'required|trim');
        $this->form_validation->set_rules('nama_unit', 'Nama Unit', 'required|trim');
        $this->form_validation->set_rules('tipe_konsol', 'Tipe Konsol', 'required|in_list[PS3,PS4,PS5]');
        $this->form_validation->set_rules('nomor_tv', 'Nomor TV', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[Tersedia,Disewa,Maintenance]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('units');
        }

        $kode_unit = $this->input->post('kode_unit', TRUE);
        $dup = $this->db->where('kode_unit', $kode_unit)->where('id !=', (int)$id)->count_all_results('ps_units');
        if ($dup > 0) {
            $this->session->set_flashdata('error', 'Kode Unit sudah digunakan.');
            redirect('units');
        }

        $this->db->update('ps_units', [
            'kode_unit'   => $kode_unit,
            'nama_unit'   => $this->input->post('nama_unit', TRUE),
            'tipe_konsol' => $this->input->post('tipe_konsol', TRUE),
            'nomor_tv'    => $this->input->post('nomor_tv', TRUE),
            'status'      => $this->input->post('status', TRUE),
            'keterangan'  => $this->input->post('keterangan', TRUE)
        ], ['id' => (int)$id]);

        $this->session->set_flashdata('success', 'Unit PS berhasil diperbarui.');
        redirect('units');
    }

    public function delete($id = NULL)
    {
        if ($this->input->method() !== 'post' || !$id) {
            redirect('units');
        }

        $unit = $this->db->get_where('ps_units', ['id' => (int)$id])->row_array();
        if (!$unit) {
            $this->session->set_flashdata('error', 'Unit PS tidak ditemukan.');
            redirect('units');
        }

        $used = $this->db->where('unit_id', (int)$id)->count_all_results('rentals');
        if ($unit['status'] === 'Disewa' || $used > 0) {
            $this->session->set_flashdata('error', 'Unit PS tidak dapat dihapus karena sedang disewa atau memiliki riwayat transaksi.');
            redirect('units');
        }

        $this->db->delete('ps_units', ['id' => (int)$id]);
        $this->session->set_flashdata('success', 'Unit PS dihapus.');
        redirect('units');
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Form_validation $form_validation
 */
class Packages extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $data['title'] = 'Paket & Tarif Sewa';
        $data['packages'] = $this->db->get('rental_packages')->result_array();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('packages/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        if ($this->input->method() !== 'post') {
            redirect('packages');
        }

        $this->form_validation->set_rules('nama_paket', 'Nama Paket', 'required|trim');
        $this->form_validation->set_rules('tipe_konsol', 'Tipe Konsol', 'required|in_list[PS3,PS4,PS5,Semua]');
        $this->form_validation->set_rules('durasi_jam', 'Durasi (Jam)', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('denda_per_jam', 'Denda per Jam', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('packages');
        }

        $this->db->insert('rental_packages', [
            'nama_paket'    => $this->input->post('nama_paket', TRUE),
            'tipe_konsol'   => $this->input->post('tipe_konsol', TRUE),
            'durasi_jam'    => (int)$this->input->post('durasi_jam'),
            'harga'         => (float)$this->input->post('harga'),
            'denda_per_jam' => (float)$this->input->post('denda_per_jam'),
            'is_active'     => 1
        ]);
        $this->session->set_flashdata('success', 'Paket tarif berhasil ditambahkan.');
        redirect('packages');
    }

    public function update($id = NULL)
    {
        if ($this->input->method() !== 'post' || !$id) {
            redirect('packages');
        }

        $pkg = $this->db->get_where('rental_packages', ['id' => (int)$id])->row_array();
        if (!$pkg) {
            $this->session->set_flashdata('error', 'Paket tidak ditemukan.');
            redirect('packages');
        }

        $this->form_validation->set_rules('nama_paket', 'Nama Paket', 'required|trim');
        $this->form_validation->set_rules('tipe_konsol', 'Tipe Konsol', 'required|in_list[PS3,PS4,PS5,Semua]');
        $this->form_validation->set_rules('durasi_jam', 'Durasi (Jam)', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('denda_per_jam', 'Denda per Jam', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('packages');
        }

        $this->db->update('rental_packages', [
            'nama_paket'    => $this->input->post('nama_paket', TRUE),
            'tipe_konsol'   => $this->input->post('tipe_konsol', TRUE),
            'durasi_jam'    => (int)$this->input->post('durasi_jam'),
            'harga'         => (float)$this->input->post('harga'),
            'denda_per_jam' => (float)$this->input->post('denda_per_jam'),
            'is_active'     => $this->input->post('is_active') ? 1 : 0
        ], ['id' => (int)$id]);

        $this->session->set_flashdata('success', 'Paket tarif berhasil diperbarui.');
        redirect('packages');
    }

    public function delete($id = NULL)
    {
        if (!$id) {
            redirect('packages');
        }

        $pkg = $this->db->get_where('rental_packages', ['id' => (int)$id])->row_array();
        if (!$pkg) {
            $this->session->set_flashdata('error', 'Paket tidak ditemukan.');
            redirect('packages');
        }

        $used = $this->db->where('package_id', (int)$id)->count_all_results('rentals');
        if ($used > 0) {
            $this->session->set_flashdata('error', 'Paket tidak dapat dihapus karena memiliki riwayat transaksi.');
            redirect('packages');
        }

        $this->db->delete('rental_packages', ['id' => (int)$id]);
        $this->session->set_flashdata('success', 'Paket tarif berhasil dihapus.');
        redirect('packages');
    }
}

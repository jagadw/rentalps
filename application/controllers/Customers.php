<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Form_validation $form_validation
 */
class Customers extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        check_access();
    }

    public function index()
    {
        $data['title'] = 'Data Pelanggan';
        $data['customers'] = $this->db->order_by('id', 'DESC')->get('customers')->result_array();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('customers/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        if ($this->input->method() !== 'post') {
            redirect('customers');
        }

        $this->form_validation->set_rules('nama_pelanggan', 'Nama Pelanggan', 'required|trim');
        $this->form_validation->set_rules('no_hp', 'No. HP', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('customers');
        }

        $this->db->insert('customers', [
            'nama_pelanggan' => $this->input->post('nama_pelanggan', TRUE),
            'no_hp'          => $this->input->post('no_hp', TRUE),
            'alamat'         => $this->input->post('alamat', TRUE),
            'nik_jaminan'    => $this->input->post('nik_jaminan', TRUE)
        ]);
        $this->session->set_flashdata('success', 'Pelanggan berhasil didaftarkan.');
        redirect('customers');
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Form_validation $form_validation
 * @property Rental_model $Rental_model
 */
class Rentals extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        check_access();
        $this->load->model('Rental_model');
    }

    public function index()
    {
        $data['title'] = 'Transaksi Penyewaan PS';
        $data['rentals'] = $this->Rental_model->get_all_rentals();
        $data['customers'] = $this->db->get('customers')->result_array();
        $data['units'] = $this->db->get_where('ps_units', ['status' => 'Tersedia'])->result_array();
        $data['packages'] = $this->db->get_where('rental_packages', ['is_active' => 1])->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('rentals/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        if ($this->input->method() !== 'post') {
            redirect('rentals');
        }

        $this->form_validation->set_rules('customer_id', 'Pelanggan', 'required|integer');
        $this->form_validation->set_rules('unit_id', 'Unit PS', 'required|integer');
        $this->form_validation->set_rules('package_id', 'Paket Tarif', 'required|integer');
        $this->form_validation->set_rules('metode_bayar', 'Metode Bayar', 'required|in_list[Tunai,QRIS,Transfer]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('rentals');
        }

        $customer_id = (int)$this->input->post('customer_id');
        $unit_id = (int)$this->input->post('unit_id');
        $package_id = (int)$this->input->post('package_id');

        $customer = $this->db->get_where('customers', ['id' => $customer_id])->row_array();
        $unit = $this->db->get_where('ps_units', ['id' => $unit_id, 'status' => 'Tersedia'])->row_array();
        $pkg = $this->db->get_where('rental_packages', ['id' => $package_id, 'is_active' => 1])->row_array();

        if (!$customer || !$unit || !$pkg) {
            $this->session->set_flashdata('error', 'Pelanggan, unit PS tersedia, atau paket tidak valid.');
            redirect('rentals');
        }

        $now = date('Y-m-d H:i:s');
        $estimasi = date('Y-m-d H:i:s', strtotime("+{$pkg['durasi_jam']} hours"));
        $kode = $this->Rental_model->generate_kode_transaksi();

        $this->db->trans_start();
        $this->db->insert('rentals', [
            'kode_transaksi'         => $kode,
            'user_id'                => $this->session->userdata('user_id'),
            'customer_id'            => $customer_id,
            'unit_id'                => $unit_id,
            'package_id'             => $package_id,
            'waktu_mulai'            => $now,
            'waktu_selesai_estimasi' => $estimasi,
            'durasi_paket_jam'       => $pkg['durasi_jam'],
            'total_harga_paket'      => $pkg['harga'],
            'total_bayar'            => $pkg['harga'],
            'metode_bayar'           => $this->input->post('metode_bayar', TRUE),
            'status_sewa'            => 'Berjalan',
            'catatan'                => $this->input->post('catatan', TRUE)
        ]);

        $this->db->update('ps_units', ['status' => 'Disewa'], ['id' => $unit_id]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal menyimpan transaksi sewa.');
            redirect('rentals');
        }

        $this->session->set_flashdata('success', "Transaksi {$kode} berhasil dicatat.");
        redirect('rentals');
    }

    public function checkout($id = NULL)
    {
        if (!$id) {
            redirect('rentals');
        }

        $rental = $this->db->get_where('rentals', ['id' => (int)$id])->row_array();
        if (!$rental || $rental['status_sewa'] !== 'Berjalan') {
            $this->session->set_flashdata('error', 'Transaksi tidak ditemukan atau sudah selesai.');
            redirect('rentals');
        }

        $pkg = $this->db->get_where('rental_packages', ['id' => $rental['package_id']])->row_array();
        $denda_per_jam = $pkg ? (float)$pkg['denda_per_jam'] : 0.0;
        $now = time();
        $est = strtotime($rental['waktu_selesai_estimasi']);
        $extra_jam = ($now > $est) ? (int)ceil(($now - $est) / 3600) : 0;
        $total_denda = $extra_jam * $denda_per_jam;
        $total_bayar = (float)$rental['total_harga_paket'] + $total_denda;

        $this->db->trans_start();
        $this->db->update('rentals', [
            'waktu_kembali_aktual' => date('Y-m-d H:i:s', $now),
            'extra_jam'            => $extra_jam,
            'total_denda'          => $total_denda,
            'total_bayar'          => $total_bayar,
            'status_sewa'          => 'Selesai'
        ], ['id' => (int)$id]);

        $this->db->update('ps_units', ['status' => 'Tersedia'], ['id' => $rental['unit_id']]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal memproses check-out.');
            redirect('rentals');
        }

        $this->session->set_flashdata('success', "Check-out selesai. Total bayar: " . format_rupiah($total_bayar));
        redirect('rentals');
    }

    public function extend($id = NULL)
    {
        if ($this->input->method() !== 'post' || !$id) {
            redirect('rentals');
        }

        $this->form_validation->set_rules('tambah_jam', 'Tambah Durasi', 'required|integer|greater_than[0]|less_than_equal_to[24]');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' ')));
            redirect('rentals');
        }

        $rental = $this->db->get_where('rentals', ['id' => (int)$id])->row_array();
        if (!$rental || $rental['status_sewa'] !== 'Berjalan') {
            $this->session->set_flashdata('error', 'Transaksi tidak ditemukan atau sudah selesai.');
            redirect('rentals');
        }

        $tambah_jam = (int)$this->input->post('tambah_jam');
        $pkg = $this->db->get_where('rental_packages', ['id' => $rental['package_id']])->row_array();
        $tarif_per_jam = $pkg ? (float)$pkg['denda_per_jam'] : 0.0;
        if ($tarif_per_jam <= 0 && $pkg && (int)$pkg['durasi_jam'] > 0) {
            $tarif_per_jam = (float)$pkg['harga'] / (int)$pkg['durasi_jam'];
        }

        $biaya_tambahan = $tambah_jam * $tarif_per_jam;
        $estimasi_baru = date('Y-m-d H:i:s', strtotime($rental['waktu_selesai_estimasi'] . " +{$tambah_jam} hours"));
        $durasi_baru = (int)$rental['durasi_paket_jam'] + $tambah_jam;
        $harga_paket_baru = (float)$rental['total_harga_paket'] + $biaya_tambahan;
        $total_bayar_baru = (float)$rental['total_bayar'] + $biaya_tambahan;

        $catatan_lama = trim((string)($rental['catatan'] ?? ''));
        $catatan_tambahan = "+{$tambah_jam} jam";
        $catatan_baru = $catatan_lama !== '' ? "{$catatan_lama}; {$catatan_tambahan}" : $catatan_tambahan;

        $this->db->update('rentals', [
            'waktu_selesai_estimasi' => $estimasi_baru,
            'durasi_paket_jam'       => $durasi_baru,
            'total_harga_paket'      => $harga_paket_baru,
            'total_bayar'            => $total_bayar_baru,
            'catatan'                => $catatan_baru
        ], ['id' => (int)$id]);

        $this->session->set_flashdata('success', "Durasi {$rental['kode_transaksi']} ditambah {$tambah_jam} jam (" . format_rupiah($biaya_tambahan) . ").");
        redirect('rentals');
    }
}

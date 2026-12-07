<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input $input
 * @property Rental_model $Rental_model
 */
class Reports extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        check_access();
        $this->load->model('Rental_model');
    }

    private function _valid_date($date, $default)
    {
        return (is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) ? $date : $default;
    }

    public function index()
    {
        $start = $this->_valid_date($this->input->get('start_date', TRUE), date('Y-m-01'));
        $end = $this->_valid_date($this->input->get('end_date', TRUE), date('Y-m-d'));

        $data['title'] = 'Laporan Keuangan UMKM';
        $data['start_date'] = $start;
        $data['end_date'] = $end;
        $data['rentals'] = $this->Rental_model->get_all_rentals(null, $start, $end);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('reports/index', $data);
        $this->load->view('templates/footer');
    }

    public function export_csv()
    {
        $start = $this->_valid_date($this->input->get('start_date', TRUE), date('Y-m-01'));
        $end = $this->_valid_date($this->input->get('end_date', TRUE), date('Y-m-d'));
        $rows = $this->Rental_model->get_all_rentals(null, $start, $end);

        header('Content-Type: text/csv; charset=utf-8');
        header("Content-Disposition: attachment; filename=laporan_rental_ps_{$start}_{$end}.csv");
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Kode Transaksi', 'Tanggal', 'Pelanggan', 'Unit PS', 'Paket', 'Metode', 'Total Paket', 'Denda', 'Total Bayar', 'Status']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['kode_transaksi'], $r['waktu_mulai'], $r['nama_pelanggan'], $r['kode_unit'], $r['nama_paket'], $r['metode_bayar'], $r['total_harga_paket'], $r['total_denda'], $r['total_bayar'], $r['status_sewa']]);
        }
        fclose($out);
        exit;
    }
}

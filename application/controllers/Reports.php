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

        $data['title'] = 'Laporan Keuangan';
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
        fputcsv($out, ['Kode Transaksi', 'Tanggal', 'Pelanggan', 'Unit PS', 'Paket', 'Metode', 'Total Paket', 'Total Bayar', 'Status']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $this->_csv_safe($r['kode_transaksi']),
                $this->_csv_safe($r['waktu_mulai']),
                $this->_csv_safe($r['nama_pelanggan']),
                $this->_csv_safe($r['kode_unit']),
                $this->_csv_safe($r['nama_paket']),
                $this->_csv_safe($r['metode_bayar']),
                $r['total_harga_paket'],
                $r['total_bayar'],
                $this->_csv_safe($r['status_sewa'])
            ]);
        }
        fclose($out);
        exit;
    }

    private function _csv_safe($value)
    {
        $str = (string)$value;
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $str;
        }
        return $str;
    }
}

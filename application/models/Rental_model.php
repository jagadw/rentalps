<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 */
class Rental_model extends CI_Model
{
    public function get_dashboard_kpi()
    {
        $today = date('Y-m-d');
        $month = date('Y-m');

        $rev_today_row = $this->db->select_sum('total_bayar')
            ->where('DATE(waktu_mulai)', $today)
            ->where('status_sewa !=', 'Dibatalkan')
            ->get('rentals')->row();
        $rev_today = $rev_today_row ? (float)($rev_today_row->total_bayar ?? 0) : 0;

        $rev_month_row = $this->db->select_sum('total_bayar')
            ->like('waktu_mulai', $month, 'after')
            ->where('status_sewa !=', 'Dibatalkan')
            ->get('rentals')->row();
        $rev_month = $rev_month_row ? (float)($rev_month_row->total_bayar ?? 0) : 0;

        $active_rentals = $this->db->where('status_sewa', 'Berjalan')->count_all_results('rentals');
        $available_units = $this->db->where('status', 'Tersedia')->count_all_results('ps_units');
        $total_units = $this->db->count_all('ps_units');

        return [
            'rev_today' => $rev_today,
            'rev_month' => $rev_month,
            'active_rentals' => $active_rentals,
            'available_units' => $available_units,
            'total_units' => $total_units
        ];
    }

    public function get_revenue_chart_7days()
    {
        $sql = "SELECT DATE(waktu_mulai) AS tgl, SUM(total_bayar) AS total
                FROM rentals
                WHERE status_sewa != 'Dibatalkan'
                  AND waktu_mulai >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                GROUP BY DATE(waktu_mulai)
                ORDER BY tgl ASC";
        return $this->db->query($sql)->result_array();
    }

    public function get_console_utilization()
    {
        $sql = "SELECT u.tipe_konsol, COUNT(r.id) AS jumlah_sewa, COALESCE(SUM(r.total_bayar),0) AS pendapatan
                FROM ps_units u
                LEFT JOIN rentals r ON u.id = r.unit_id AND r.status_sewa != 'Dibatalkan'
                GROUP BY u.tipe_konsol";
        return $this->db->query($sql)->result_array();
    }

    public function get_all_rentals($status = null, $start_date = null, $end_date = null)
    {
        $this->db->select('rentals.*, customers.nama_pelanggan, customers.no_hp, ps_units.kode_unit, ps_units.nama_unit, ps_units.tipe_konsol, rental_packages.nama_paket, rental_packages.harga AS harga_paket, rental_packages.durasi_jam AS durasi_paket, users.name AS kasir_name');
        $this->db->from('rentals');
        $this->db->join('customers', 'rentals.customer_id = customers.id');
        $this->db->join('ps_units', 'rentals.unit_id = ps_units.id');
        $this->db->join('rental_packages', 'rentals.package_id = rental_packages.id');
        $this->db->join('users', 'rentals.user_id = users.id');
        if ($status) {
            $this->db->where('rentals.status_sewa', $status);
        }
        if ($start_date && $end_date) {
            $this->db->where('DATE(rentals.waktu_mulai) >=', $start_date);
            $this->db->where('DATE(rentals.waktu_mulai) <=', $end_date);
        }
        $this->db->order_by('rentals.id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function generate_kode_transaksi()
    {
        $prefix = 'TRX-' . date('Y-m-d') . '-';
        $row = $this->db->select('kode_transaksi')
            ->like('kode_transaksi', $prefix, 'after')
            ->order_by('kode_transaksi', 'DESC')
            ->limit(1)
            ->get('rentals')
            ->row_array();

        $next = 1;
        if ($row && isset($row['kode_transaksi'])) {
            $parts = explode('-', $row['kode_transaksi']);
            $last_num = (int)end($parts);
            if ($last_num > 0) {
                $next = $last_num + 1;
            }
        }

        return $prefix . str_pad((string)$next, 4, '0', STR_PAD_LEFT);
    }
}

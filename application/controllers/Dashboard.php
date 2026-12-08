<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Rental_model $Rental_model
 */
class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        check_access();
        $this->load->model('Rental_model');
    }

    public function index()
    {
        $data['title'] = 'Dashboard Analitik';
        $data['kpi'] = $this->Rental_model->get_dashboard_kpi();
        $data['chart_rev'] = $this->Rental_model->get_revenue_chart_7days();
        $data['console_util'] = $this->Rental_model->get_console_utilization();
        $data['active_list'] = $this->Rental_model->get_all_rentals('Berjalan');

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}

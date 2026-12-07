<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Output $output
 */
class Blocked extends CI_Controller
{
    public function index()
    {
        $this->output->set_status_header(403);
        $data['title'] = '403 Akses Ditolak';
        $this->load->view('auth/blocked', $data);
    }
}

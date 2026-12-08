<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$packages = $this->db
			->where('is_active', 1)
			->order_by('harga', 'ASC')
			->get('rental_packages')
			->result_array();

		$data['packages'] = [];
		foreach ($packages as $package) {
			if (!isset($data['packages'][$package['tipe_konsol']])) {
				$data['packages'][$package['tipe_konsol']] = $package;
			}
		}

		$data['title'] = 'Joyverse — Waktunya Main';
		$this->load->view('landing', $data);
	}
}

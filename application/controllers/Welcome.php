<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{

	public function index()
	{
		$data['produk'] = $this->Model_produk->tampil_data()->result();
		$tittle['judul'] = 'Rumah Kue';
		$this->load->View('templates_user/header', $tittle);
		$this->load->View('templates_user/sidebar');
		$this->load->view('dashboard', $data);
		$this->load->View('templates_user/footer');
	}

	public function search()
	{
		$tittle['judul'] = 'Rumah Kue';
		$keyword = $this->input->post('keyword');
		$data['produk'] = $this->Model_produk->get_keyword($keyword);
		$this->load->View('templates_user/header', $tittle);
		$this->load->View('templates_user/sidebar');
		$this->load->view('dashboard', $data);
		$this->load->View('templates_user/footer');
	}
}

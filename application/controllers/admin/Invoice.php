<?php

class Invoice extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		if ($this->session->userdata('role_id') != 1) {
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
      Harap Login Terlebih Dahulu!
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>');
			redirect('Auth/login');
		}
	}
	public function index()
	{
		$tittle['judul'] = 'Invoice';
		$data['invoice'] = $this->Model_invoice->tampil_data_admin();
		$this->load->view('templates_admin/header', $tittle);
		$this->load->view('templates_admin/sidebar');
		$this->load->view('admin/invoice', $data);
		$this->load->view('templates_admin/footer');
	}

	public function detail($id_invoice)
	{
		$tittle['judul'] = 'Detail Invoice';
		$data['invoice'] = $this->Model_invoice->get_invoice($id_invoice);
		$data['pesanan'] = $this->Model_invoice->get_pesanan($id_invoice);
		$this->load->view('templates_admin/header', $tittle);
		$this->load->view('templates_admin/sidebar');
		$this->load->view('admin/detail_invoice', $data);
		$this->load->view('templates_admin/footer');
	}

	public function delete_item($id)
	{
		$where = array(
			'id' => $id
		);

		$this->Model_invoice->deleteItem($where, 'tb_invoice');
		redirect('admin/Invoice');
	}
}

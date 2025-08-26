<?php

class Invoice_user extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		if ($this->session->userdata('role_id') != 2) {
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
		$tittle['judul'] = 'Pesananmu';
		$data['invoice'] = $this->Model_invoice->tampil_data();
		$this->load->view('templates_user/header', $tittle);
		$this->load->view('templates_user/sidebar');
		$this->load->view('invoice_user', $data);
		$this->load->view('templates_user/footer');
	}

	public function detail($id_invoice)
	{
		$tittle['judul'] = 'Detail Pesanan';
		$data['invoice'] = $this->Model_invoice->get_invoice($id_invoice);
		$data['pesanan'] = $this->Model_invoice->get_pesanan($id_invoice);
		$this->load->view('templates_user/header', $tittle);
		$this->load->view('templates_user/sidebar');
		$this->load->view('detail_invoice_user', $data);
		$this->load->view('templates_user/footer');
	}

	public function delete_item($id)
	{
		$where = array(
			'id' => $id
		);

		$this->Model_invoice->deleteItem($where, 'tb_invoice');
		redirect('Invoice_user');
	}
}

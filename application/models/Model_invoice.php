<?php

class Model_invoice extends CI_Model
{
	public function index()
	{
		$user_id = $this->session->userdata('id');
		if (!$user_id) {
			die('Session user_id tidak ditemukan. Pastikan Anda sudah login.');
		}
		date_default_timezone_set('Asia/Jakarta');
		$nama = $this->input->post('nama');
		$alamat = $this->input->post('alamat');
		$pengiriman = $this->input->post('pengiriman');
		$notelp = $this->input->post('notelp');
		$pembayaran = $this->input->post('pembayaran');

		$invoice = array(
			'user_id' => $user_id,
			'nama' => $nama,
			'alamat' => $alamat,
			'tgl_pesan' => date('Y-m-d H:i:s'),
			'batas_bayar' => date('Y-m-d H:i:s', mktime(date('H'), date('i'), date('s'), date('m'), date('d') + 2, date('Y'))),
			'no_telp' => $notelp,
			'pengiriman' => $pengiriman,
			'pembayaran' => $pembayaran,
			'batas_kirim' => date('Y-m-d H:i:s', mktime(date('H'), date('i'), date('s'), date('m'), date('d') + 4, date('Y'))),
		);
		$this->db->insert('tb_invoice', $invoice);
		$id_invoice = $this->db->insert_id();

		foreach ($this->cart->contents() as $item) {
			$data = [
				'id_invoice' => $id_invoice,
				'id_brg' => $item['id'],
				'nama_brg' => $item['name'],
				'jumlah' => $item['qty'],
				'harga' => $item['price']
			];

			$this->db->insert('tb_pesanan', $data);
		}

		return TRUE;
	}

	public function tampil_data()
	{
		$user_id = $this->session->userdata('id');
		$this->db->where('user_id', $user_id);
		$result = $this->db->get('tb_invoice');
		if ($result->num_rows() >= 0) {
			return $result->result();
		} else {
			return FALSE;
		}
	}

	public function tampil_data_admin()
	{
		return $this->db->get('tb_invoice')->result(); // Tanpa where
	}

	public function deleteItem($table_name, $where)
	{
		return $this->db->delete($where, $table_name);
	}

	public function get_invoice($id_invoice)
	{
		$hasil = $this->db->where('id', $id_invoice)->limit(1)->get('tb_invoice');
		if ($hasil->num_rows() > 0) {
			return $hasil->row();
		} else {
			return false;
		}
	}
	public function get_pesanan($id_invoice)
	{
		$hasil = $this->db->where('id_invoice', $id_invoice)->get('tb_pesanan');
		if ($hasil->num_rows() > 0) {
			return $hasil->result();
		} else {
			return false;
		}
	}
}

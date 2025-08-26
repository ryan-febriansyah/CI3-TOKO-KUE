<?php
class Dataproduk extends CI_Controller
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
		$data['produk'] = $this->Model_produk->tampil_data()->result();
		$data['judul'] = 'Data Produk Page';
		$this->load->view('templates_admin/header', $data);
		$this->load->view('templates_admin/sidebar');
		$this->load->view('admin/data_produk', $data);
		$this->load->view('templates_admin/footer');
	}

	public function tambahproduk()
	{
		$nama_brg = $this->input->post('nama_brg');
		$harga = $this->input->post('harga');
		$stok = $this->input->post('stok');
		$gambar = $_FILES['gambar']['name'];
		if ($gambar = '') {
		} else {
			$config['upload_path'] = './uploads';
			$config['allowed_types'] = 'jpg';

			$this->load->library('upload', $config);
			if (!$this->upload->do_upload('gambar')) {
				echo "Gagal Melakukan Upload Gambar";
			} else {
				$gambar = $this->upload->data('file_name');
			}
		}

		$data = array(
			'nama_brg' => $nama_brg,
			'harga' => $harga,
			'stok' => $stok,
			'gambar' => $gambar
		);

		$this->Model_produk->tambah_produk('tb_barang', $data);
		redirect('admin/Dataproduk/index');
	}

	public function edit($id_brg)
	{
		$data['judul'] = 'EDIT PAGE';
		$where = array('id_brg' => $id_brg);
		$data['produk'] = $this->Model_produk->edit_produk($where, 'tb_barang')->result();
		$this->load->view('templates_admin/header', $data);
		$this->load->view('templates_admin/sidebar');
		$this->load->view('admin/edit_produk', $data);
		$this->load->view('templates_admin/footer');
	}

	public function update()
	{
		$id_brg = $_POST['id_brg'];
		$nama_brg = $_POST['nama_brg'];
		$harga = $_POST['harga'];
		$stok = $_POST['stok'];

		$data = array(
			'nama_brg' => $nama_brg,
			'harga' => $harga,
			'stok' => $stok
		);

		$where = array(
			'id_brg' => $id_brg
		);

		$this->Model_produk->update_data($where, $data, 'tb_barang');
		redirect('admin/Dataproduk');
	}

	public function hapus($id_brg)
	{
		$where = array(
			'id_brg' => $id_brg
		);

		$this->Model_produk->hapus_produk($where, 'tb_barang');
		redirect('admin/Dataproduk');
	}

	public function cari()
	{
		$tittle['judul'] = 'Rumah Kue';
		$keyword = $this->input->post('keyword');
		$data['produk'] = $this->Model_produk->get_keyword($keyword);
		$this->load->View('templates_admin/header', $tittle);
		$this->load->View('templates_admin/sidebar');
		$this->load->view('admin/data_produk', $data);
		$this->load->View('templates_admin/footer');
	}
}

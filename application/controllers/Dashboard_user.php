<?php

class Dashboard_user extends CI_Controller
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
  public function tambah_keranjang($id)
  {
    $produk = $this->Model_produk->find($id);
    $data = array(
      'id'      => $produk->id_brg,
      'qty'     => 1,
      'price'   => $produk->harga,
      'name'    => $produk->nama_brg
    );

    $this->cart->insert($data);
    redirect('Welcome');
  }

  public function detail_keranjang()
  {
    $tittle['judul'] = 'Keranjang Page';
    $this->load->View('templates_user/header', $tittle);
    $this->load->View('templates_user/sidebar');
    $this->load->view('keranjang');
    $this->load->View('templates_user/footer');
  }

  public function hapus_keranjang()
  {
    $this->cart->destroy();
    redirect('Welcome/detail_keranjang');
  }

  public function hapus_item($rowid)
  {
    $removed = array(
      'rowid' => $rowid,
      'qty' => 0
    );

    $this->cart->update($removed);
    redirect('Dashboard_user/detail_keranjang');
  }

  public function pembayaran()
  {
    $tittle['judul'] = 'Pesanan';
    $this->form_validation->set_rules('nama', 'Nama', 'required|min_length[3]', ['required' => 'Nama harus diisi', 'min_length' => 'Nama Terlalu Pendek']);
    $this->form_validation->set_rules('notelp', 'No Telepon', 'required|numeric|min_length[3]', ['required' => 'No Telepon harus diisi', 'min_length' => 'No Telepon Terlalu Pendek', 'numeric' => 'Huruf tidak berlaku']);
    $this->form_validation->set_rules('alamat', 'Alamat', 'required|min_length[3]', ['required' => 'Alamat harus diisi', 'min_length' => 'ALamat Terlalu Pendek']);
    if ($this->form_validation->run() == false) {
      $this->load->View('templates_user/header', $tittle);
      $this->load->View('templates_user/sidebar');
      $this->load->view('pembayaran');
      $this->load->View('templates_user/footer');
    } else {
      $is_proses = $this->Model_invoice->index();
      if ($is_proses) {
        $this->cart->destroy();
        $this->load->View('templates_user/header', $tittle);
        $this->load->View('templates_user/sidebar');
        $this->load->view('pesanan');
        $this->load->View('templates_user/footer');
      } else {
        echo "Pesanan Gagal diproses";
      }
    }
  }

  // public function proses_pesanan()
  // {
  //   $tittle['judul'] = 'Pembayaran';
  //   $is_proses = $this->Model_invoice->index();
  //   if ($is_proses) {
  //     $this->cart->destroy();
  //     $this->load->View('templates_user/header', $tittle);
  //     $this->load->View('templates_user/sidebar');
  //     $this->load->view('pesanan');
  //     $this->load->View('templates_user/footer');
  //   } else {
  //     echo "Pesanan Gagal diproses";
  //   }
  // }
}

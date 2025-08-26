<?php

class Auth extends CI_Controller
{
	public function login()
	{
		$tittle['judul'] = 'Login Page';
		$this->form_validation->set_rules('username', 'Username', 'required', ['required' => 'Masukan Username Anda']);
		$this->form_validation->set_rules('password', 'Password', 'required', ['required' => 'Masukan Password Anda']);
		if ($this->form_validation->run() == false) {
			$this->load->view('templates_user/header', $tittle);
			$this->load->view('form_login');
			$this->load->view('templates_user/footer');
		} else {
			$auth = $this->Model_auth->cekLogin();
			if ($auth == FALSE) {
				$this->session->set_flashdata('pesan', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        Username/Password Mungkin Salah atau Belum Diregistrasi!
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>');
				redirect('Auth/login');
			} else {
				$this->session->set_userdata('username', $auth->username);
				$this->session->set_userdata('role_id', $auth->role_id);
				$this->session->set_userdata('id', $auth->id);
				switch ($auth->role_id) {
					case 1:
						redirect('admin/Dataproduk');
						break;
					case 2:
						redirect('Welcome');
						break;
					default:
						break;
				}
			}
		}
	}

	public function registrasi()
	{
		$tittle['judul'] = 'Registrasi';
		$this->form_validation->set_rules('nama', 'Nama', 'required|trim|min_length[3]', ['required' => 'Nama Harus Diisi', 'min_length' => 'Nama Terlalu Pendek']);
		$this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[3]', ['required' => 'Username Harus Diisi', 'min_length' => 'username Terlalu Pendek']);
		$this->form_validation->set_rules('password1', 'Password', 'required|matches[password2]', ['required' => 'Password Wajib Diisi', 'matches' => 'Password Tidak Sama']);
		$this->form_validation->set_rules('password2', 'Password', 'required|matches[password1]', ['required' => 'Password Wajib Diisi', 'matches' => 'Password Tidak Sama']);
		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates_user/header', $tittle);
			$this->load->view('registrasi');
			$this->load->view('templates_user/footer');
		} else {
			$data = array(
				'id' => '',
				'nama' => $this->input->post('nama'), //Mengambil input nama
				'username' => $this->input->post('username'), //Mengambil input username
				'password' => $this->input->post('password1'), //Mengambil input password
				'role_id' => 2
			);
			$this->db->insert('tb_user', $data);
			redirect('Auth/login');
		}
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('Auth/login');
	}
}

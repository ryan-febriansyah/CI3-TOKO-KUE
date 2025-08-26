<?php
class Model_produk extends CI_Model
{
	public function tampil_data()
	{
		return $this->db->get('tb_barang');
	}

	public function tambah_produk($data, $table)
	{
		$this->db->insert($data, $table);
	}

	public function update_data($where, $data, $table)
	{
		$this->db->where($where);
		$this->db->update($table, $data);
	}


	public function edit_produk($where, $table_name)
	{
		return $this->db->get_where($table_name, $where);
	}

	public function hapus_produk($table_name, $where)
	{
		return $this->db->delete($where, $table_name);
	}

	public function find($id)
	{
		$result = $this->db->where('id_brg', $id)
			->limit(1)
			->get('tb_barang');
		if ($result->num_rows() > 0) {
			return $result->row();
		} else {
			return array();
		}
	}

	public function get_keyword($keyword)
	{
		$this->db->select('*');
		$this->db->from('tb_barang');
		$this->db->like('nama_brg', $keyword);
		return $this->db->get()->result();
	}
}

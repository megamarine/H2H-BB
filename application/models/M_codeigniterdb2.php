<?php

class M_codeigniterdb2 extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
		$this->db2 = $this->load->database('singkronasi', true);
	}

	function query($query)
	{
		return $this->db2->query($query);
	}

	function get($table)
	{
		return $this->db2->get($table);
	}

	function get_where($table, $where)
	{
		return $this->db2->get_where($table, $where);
	}

	function get_where_in($table, $kolom, $data)
	{
		$this->db2->select('*');
		$this->db2->where_in($kolom, $data);
		return $this->db2->get($table);
	}

	function insert($table, $data)
	{
		$this->db2->insert($table, $data);
		if ($this->db2->affected_rows() > 0) {
			// return $this->db2->insert_id();
			return true;
		} else {
			return false;
		}
	}

	function insert_get_id($table, $data)
	{
		$this->db2->insert($table, $data);
		if ($this->db2->affected_rows() > 0) {
			return $this->db2->insert_id();
			// return true;
		} else {
			return false;
		}
	}

	function update($table, $data, $where)
	{
		$this->db2->update($table, $data, $where);
		if ($this->db2->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	function update_batch($table, $data, $title)
	{
		$this->db2->update_batch($table, $data, $title);
		if ($this->db2->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	function delete($table, $where)
	{
		$this->db2->delete($table, $where);
		if ($this->db2->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	function delete_in($table, $where, $in)
	{
		$this->db2->where_in($where, $in);
		$this->db2->delete($table);
		if ($this->db2->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	function insert_batch($table, $data)
	{
		$this->db2->insert_batch($table, $data);
		if ($this->db2->affected_rows() > 0) {
			// return $this->db2->insert_id();
			return true;
		} else {
			return false;
		}
	}
}

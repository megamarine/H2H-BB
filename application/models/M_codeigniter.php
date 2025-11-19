<?php

class M_codeigniter extends CI_Model
{

	function query($query)
	{
		return $this->db->query($query);
	}

	function get($table)
	{
		return $this->db->get($table);
	}

	function get_where($table, $where)
	{
		return $this->db->get_where($table, $where);
	}

	function get_where_in($table, $kolom, $data)
	{
		$this->db->select('*');
		$this->db->where_in($kolom, $data);
		return $this->db->get($table);
	}

	function insert($table, $data)
	{
		$this->db->insert($table, $data);
		if ($this->db->affected_rows() > 0) {
			// return $this->db->insert_id();
			return true;
		} else {
			return false;
		}
	}

	function insert_get_id($table, $data)
	{
		$this->db->insert($table, $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
			// return true;
		} else {
			return false;
		}
	}

	function update($table, $data, $where)
	{
		$this->db->update($table, $data, $where);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	function update_batch($table, $data, $title)
	{
		$this->db->update_batch($table, $data, $title);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	function delete($table, $where)
	{
		$this->db->delete($table, $where);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	function delete_in($table, $where, $in)
	{
		$this->db->where_in($where, $in);
		$this->db->delete($table);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	function insert_batch($table, $data)
	{
		$this->db->insert_batch($table, $data);
		if ($this->db->affected_rows() > 0) {
			// return $this->db->insert_id();
			return true;
		} else {
			return false;
		}
	}
}

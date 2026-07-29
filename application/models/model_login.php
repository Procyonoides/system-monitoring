<?php
class model_login extends ci_model{
	function cek_username_pass($username,$password){
		$this->db->where('username', $username);
		$this->db->where('password', $password);
		return $this->db->get('users');
	}

	function update_session($username, $session){
        $this->db->where('username', $username);
        $this->db->set('session', $session);
        return $this->db->update('users');
    }

	public function get_session($username)
	{
		$this->db->select('session');
		$this->db->from('users');
		$this->db->where('username', $username);
		$query = $this->db->get();
		return $query->row() ? $query->row()->session : null;
	}
}
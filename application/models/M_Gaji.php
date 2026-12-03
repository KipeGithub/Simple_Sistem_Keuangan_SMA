<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Gaji extends CI_Model {

	function getAllData(){
		$this->datatables->select("g.id, g.name, g.sex, g.nip, g.number, COALESCE(SUM(CAST(gj.jam AS DECIMAL(15,2)) * gj.nominal), 0) AS total_diterima");
		$this->datatables->from('guru g');
		$this->datatables->join('gaji gj', 'gj.id_guru = g.id', 'left');
		$this->datatables->group_by('g.id');
		$this->datatables->add_column('view','<center><a href="javascript:void(0)" onclick="Detail($1)" class="btn btn-info btn-xs"><i class="fa fa-history"></i> Riwayat Gaji</a></center>','id');
		return $this->datatables->generate();
	}
}

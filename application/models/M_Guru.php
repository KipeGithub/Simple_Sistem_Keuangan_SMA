<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Guru extends CI_Model {

	function getAllData(){
		$isAdmin = ((int)$this->session->userdata('role') === 1);
		$this->datatables->select('id, name, sex, nip, bidang, alamat, number, status');
		$this->datatables->from('guru');
		if ($isAdmin) {
			$this->datatables->add_column(
				'view',
				'<center>' .
				'<a href="javascript:void(0)" onclick="Ubah($1)" class="btn btn-warning btn-xs" title="Edit Guru"><i class="fa fa-pencil"></i> Ubah</a> ' .
				'<a href="javascript:void(0)" onclick="Hapus($1)" class="btn btn-danger btn-xs" title="Hapus Guru"><i class="fa fa-trash"></i> Hapus</a>' .
				'</center>',
				'id'
			);
		} else {
			$this->datatables->add_column('view', '<center><span class="text-muted" style="font-size:11px;">Read-Only</span></center>', 'id');
		}
		return $this->datatables->generate();
	}
}

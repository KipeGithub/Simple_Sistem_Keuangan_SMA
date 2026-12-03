<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Kelas extends CI_Model {

	function getAllData(){
		$isAdmin = ((int)$this->session->userdata('role') === 1);
		$this->datatables->select('id, nama, wali, keterangan');
		$this->datatables->from('kelas');
		if ($isAdmin) {
			$this->datatables->add_column(
				'view',
				'<center>' .
				'<a href="javascript:void(0)" onclick="Detail($1)" class="btn btn-info btn-xs" title="Lihat Daftar Siswa"><i class="fa fa-eye"></i> Detail</a> ' .
				'<a href="javascript:void(0)" onclick="Ubah($1)" class="btn btn-warning btn-xs" title="Edit Kelas"><i class="fa fa-pencil"></i> Ubah</a> ' .
				'<a href="javascript:void(0)" onclick="Hapus($1)" class="btn btn-danger btn-xs" title="Hapus Kelas"><i class="fa fa-trash"></i> Hapus</a>' .
				'</center>',
				'id'
			);
		} else {
			$this->datatables->add_column(
				'view',
				'<center><a href="javascript:void(0)" onclick="Detail($1)" class="btn btn-info btn-xs"><i class="fa fa-eye"></i> Lihat Siswa</a></center>',
				'id'
			);
		}
		return $this->datatables->generate();
	}
}

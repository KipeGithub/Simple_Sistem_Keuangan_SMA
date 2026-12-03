<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Pengeluaran extends CI_Model {

	function getAllData(){
		$this->datatables->select("id, DATE_FORMAT(tanggal,'%d-%m-%Y') AS Tgl, jenis, keterangan, nominal");
		$this->datatables->from('pengeluaran');
		return $this->datatables->generate();
	}

	function getDetailData($detail =''){
		$this->datatables->select("id, DATE_FORMAT(tanggal,'%d-%m-%Y - %H:%i:%s WIB') AS Tgl, nominal, jenis, keterangan");
		$this->datatables->from('pengeluaran');
		if (!empty($detail)) {
			$this->datatables->where('sekarang', $detail);
		}
		return $this->datatables->generate();
	}
}

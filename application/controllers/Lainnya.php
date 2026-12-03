<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lainnya extends CI_Controller {

	private $parents = 'Lainnya';
	private $icon	 = 'fa fa-money';
	var $table 		 = 'lainnya';

	function __construct(){
		parent::__construct();

		is_login();
		if ((int) $this->session->userdata('role') === 4) {
			redirect('School_finance/portal');
			return;
		}
		get_breadcrumb();
		$this->load->model('M_'.$this->parents,'mod');
		$this->load->model('M_School_Finance');
		$this->load->library('form_validation');
		$this->load->library('Datatables');
	}

	private function _require_write_access() {
		if (!in_array((int)$this->session->userdata('role'), [1, 2])) {
			http_response_code(403);
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'status'  => FALSE,
				'message' => 'Akses Ditolak: Hanya Bendahara atau Admin TU yang dapat mengubah data kas masuk lainnya.'
			]));
			exit;
		}
	}

	public function index(){
		$this->breadcrumb->append_crumb('Kas Masuk', 'School_finance/tagihan');
		$this->breadcrumb->append_crumb('Kas Masuk Lainnya', $this->parents);

		$totalRow = $this->db->select_sum('nominal')->get($this->table)->row();
		$data['title']        = 'Kas Masuk Lainnya | SMK DUMMY KIPE';
		$data['judul']        = 'Kas Masuk Lainnya';
		$data['icon']         = $this->icon;
		$data['total_masuk']  = (float)($totalRow ? $totalRow->nominal : 0);
		$data['can_edit']     = in_array((int)$this->session->userdata('role'), [1, 2]);

		$this->template->views('Backend/'.$this->parents.'/v_'.$this->parents, $data);
	}

	function getData(){
		header('Content-Type:application/json');
		echo $this->mod->getAllData();
	}

	function getDetail(){
		header('Content-Type:application/json');
		$id = $this->input->post('tgl');
		echo $this->mod->getDetailData($id);
	}

	function Detail(){
		$this->breadcrumb->append_crumb('Kas Masuk', 'School_finance/tagihan');
		$this->breadcrumb->append_crumb($this->parents, base_url('Lainnya'));
		$this->breadcrumb->append_crumb('Detail Pemasukan Lainnya', $this->parents);

		$data['title']	= 'Detail Pemasukan Lainnya | SMK DUMMY KIPE';
		$data['judul']	= 'Detail Pemasukan Lainnya';
		$data['icon']	= $this->icon;
		$this->template->views('Backend/'.$this->parents.'/v_Detail', $data);
	}

	public function edit($id){
		$data = $this->db->get_where($this->table, ['id' => (int)$id])->row();
		$this->output->set_content_type('application/json')->set_output(json_encode($data));
	}

	private function _resolve_accounts($jenis) {
		if ($jenis === 'Dana BOS') {
			return [
				'cash_code'   => '1-1202',
				'credit_code' => '4-2101',
				'credit_note' => 'Pendapatan Dana BOS Reguler Pemerintah',
				'fund_source' => 'BOS',
			];
		}
		return [
			'cash_code'   => '1-1101',
			'credit_code' => '4-3101',
			'credit_note' => 'Pendapatan Kas Masuk Lainnya / Non-BOS',
			'fund_source' => 'YAYASAN_SPP',
		];
	}

	function Simpan(){
		$this->_require_write_access();

		$id         = (int)$this->input->post('id');
		$total      = (float) preg_replace('/[^0-9.]/', '', (string)$this->input->post('nominal', TRUE));
		$jenis      = filter_string($this->input->post('jenis', TRUE));
		$keterangan = filter_string($this->input->post('keterangan', TRUE));
		$createdBy  = $this->session->userdata('name') ?: 'Bendahara Sekolah';

		if ($total <= 0 || empty($jenis) || empty($keterangan)) {
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'status'  => FALSE,
				'message' => 'Nominal harus lebih dari 0, serta Jenis dan Keterangan wajib diisi.'
			]));
			return;
		}

		$newAcc = $this->_resolve_accounts($jenis);

		if ($id > 0) {
			$old = $this->db->get_where($this->table, ['id' => $id])->row_array();
			if (!$old) {
				$this->output->set_content_type('application/json')->set_output(json_encode(['status' => FALSE, 'message' => 'Data tidak ditemukan.']));
				return;
			}
			$oldNominal = (float) $old['nominal'];
			$oldAcc     = $this->_resolve_accounts($old['jenis']);

			// Balik saldo lama lalu tambahkan saldo baru
			$this->M_School_Finance->adjust_cash_balance($oldAcc['cash_code'], -$oldNominal);
			$this->M_School_Finance->adjust_cash_balance($newAcc['cash_code'], $total);

			$this->db->where('id', $id)->update($this->table, [
				'nominal'    => $total,
				'jenis'      => $jenis,
				'keterangan' => $keterangan,
			]);

			$diff = $total - $oldNominal;
			if ($diff != 0) {
				$this->M_General->update_kas('kas_masuk', $diff);
			}

			$txDate = !empty($old['time']) ? $old['time'] : waktu();
			$this->M_School_Finance->sync_journal(
				'KAS_MASUK_LAINNYA',
				$id,
				'JUR-KML-' . date('Ymd', strtotime($txDate)) . '-' . str_pad($id, 3, '0', STR_PAD_LEFT),
				$txDate,
				$newAcc['fund_source'],
				"{$jenis}: {$keterangan}",
				$total,
				$newAcc['cash_code'],
				'Penerimaan Kas Masuk Lainnya',
				$newAcc['credit_code'],
				$newAcc['credit_note'],
				$createdBy
			);
		} else {
			$txDate = waktu();
			$insert = [
				'nominal'    => $total,
				'sekarang'   => sekarang(),
				'time'       => $txDate,
				'jenis'      => $jenis,
				'keterangan' => $keterangan,
			];
			$this->db->insert($this->table, $insert);
			$newId = $this->db->insert_id();

			$this->M_School_Finance->adjust_cash_balance($newAcc['cash_code'], $total);
			$this->M_General->update_kas('kas_masuk', $total);

			$this->M_School_Finance->sync_journal(
				'KAS_MASUK_LAINNYA',
				$newId,
				'JUR-KML-' . date('Ymd') . '-' . str_pad($newId, 3, '0', STR_PAD_LEFT),
				$txDate,
				$newAcc['fund_source'],
				"{$jenis}: {$keterangan}",
				$total,
				$newAcc['cash_code'],
				'Penerimaan Kas Masuk Lainnya',
				$newAcc['credit_code'],
				$newAcc['credit_note'],
				$createdBy
			);
		}

		$totalRow = $this->db->select_sum('nominal')->get($this->table)->row();
		$data = [
			'status'      => TRUE,
			'total_masuk' => rupiah((float)($totalRow ? $totalRow->nominal : 0)),
		];
		$this->output->set_content_type('application/json')->set_output(json_encode($data));
	}

	public function Hapus($id){
		$this->_require_write_access();

		$id   = (int)$id;
		$item = $this->db->get_where($this->table, ['id' => $id])->row_array();
		if ($item) {
			$nominal = (float) $item['nominal'];
			$acc     = $this->_resolve_accounts($item['jenis']);

			$this->db->where('id', $id)->delete($this->table);
			$this->M_School_Finance->adjust_cash_balance($acc['cash_code'], -$nominal);
			$this->M_School_Finance->delete_journal_by_ref('KAS_MASUK_LAINNYA', $id);
			$this->M_General->update_kas('kas_masuk', -$nominal);

			$totalRow = $this->db->select_sum('nominal')->get($this->table)->row();
			$data = [
				'status'      => TRUE,
				'total_masuk' => rupiah((float)($totalRow ? $totalRow->nominal : 0)),
			];
		} else {
			$data = ['status' => FALSE, 'message' => 'Data tidak ditemukan.'];
		}
		$this->output->set_content_type('application/json')->set_output(json_encode($data));
	}
}

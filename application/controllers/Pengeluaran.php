<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran extends CI_Controller {

	private $parents = 'Pengeluaran';
	private $icon	 = 'fa fa-cart-plus';
	var $table 		 = 'pengeluaran';

	function __construct(){
		parent::__construct();

		is_login();
		if ((int)$this->session->userdata('role') === 4) {
			redirect('School_finance/portal');
			return;
		}
		get_breadcrumb();
		$this->load->model('M_'.$this->parents,'mod');
		$this->load->model('M_School_Finance');
		$this->load->library('form_validation');
		$this->load->library('Datatables');
	}

	private function _require_bendahara() {
		if ((int)$this->session->userdata('role') !== 2) {
			http_response_code(403);
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'status'  => FALSE,
				'message' => 'Akses Ditolak: Hanya Bendahara yang berwenang mengelola Pengeluaran Operasional.'
			]));
			exit;
		}
	}

	public function index(){
		$this->breadcrumb->append_crumb('Kas Keluar', 'Pengeluaran');
		$this->breadcrumb->append_crumb('Pengeluaran Operasional', $this->parents);

		$totalRow = $this->db->select_sum('nominal')->get($this->table)->row();
		$data['title']         = 'Pengeluaran Operasional Sekolah | SMK DUMMY KIPE';
		$data['judul']         = 'Pengeluaran Operasional Sekolah';
		$data['icon']          = $this->icon;
		$data['total_keluar']  = (float)($totalRow ? $totalRow->nominal : 0);
		$data['can_edit']      = ((int)$this->session->userdata('role') === 2);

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
		$this->breadcrumb->append_crumb('Kas Keluar', base_url('Pengeluaran'));
		$this->breadcrumb->append_crumb('Pengeluaran Operasional', base_url('Pengeluaran'));
		$this->breadcrumb->append_crumb('Detail Pengeluaran', $this->parents);

		$data['title']	= 'Detail Pengeluaran Operasional | SMK DUMMY KIPE';
		$data['judul']	= 'Detail Pengeluaran Operasional';
		$data['icon']	= $this->icon;
		$this->template->views('Backend/'.$this->parents.'/v_Detail', $data);
	}

	public function edit($id){
		$data = $this->db->get_where($this->table, ['id' => (int)$id])->row();
		$this->output->set_content_type('application/json')->set_output(json_encode($data));
	}

	private function _resolve_expense_coa($jenis) {
		if ($jenis === 'Belanja Aset (Inventaris)') {
			return ['code' => '5-1201', 'note' => 'Beban Pemeliharaan Sarpras & Inventaris'];
		}
		return ['code' => '5-1501', 'note' => 'Beban Administrasi & Operasional Sekolah'];
	}

	function Simpan(){
		$this->_require_bendahara();

		$id         = (int)$this->input->post('id');
		$total      = (float)preg_replace('/[^0-9.]/', '', (string)$this->input->post('nominal', TRUE));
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

		$coa = $this->_resolve_expense_coa($jenis);

		if ($id > 0) {
			$old = $this->db->get_where($this->table, ['id' => $id])->row_array();
			if (!$old) {
				$this->output->set_content_type('application/json')->set_output(json_encode(['status' => FALSE, 'message' => 'Data tidak ditemukan.']));
				return;
			}
			$oldNominal = (float)$old['nominal'];
			$diff = $total - $oldNominal;

			$this->db->where('id', $id)->update($this->table, [
				'nominal'    => $total,
				'jenis'      => $jenis,
				'keterangan' => $keterangan,
			]);

			if ($diff != 0) {
				$this->M_School_Finance->adjust_cash_balance('1-1101', -$diff);
				$this->M_General->update_kas('kas_keluar', $diff);
			}

			$txDate = !empty($old['time']) ? $old['time'] : waktu();
			$this->M_School_Finance->sync_journal(
				'PENGELUARAN_OPS',
				$id,
				'JUR-OPS-' . date('Ymd', strtotime($txDate)) . '-' . str_pad($id, 3, '0', STR_PAD_LEFT),
				$txDate,
				'YAYASAN_SPP',
				"Pengeluaran {$jenis}: {$keterangan}",
				$total,
				$coa['code'],
				$coa['note'],
				'1-1101',
				'Kas Tunai Bendahara',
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

			$this->M_School_Finance->adjust_cash_balance('1-1101', -$total);
			$this->M_General->update_kas('kas_keluar', $total);

			$this->M_School_Finance->sync_journal(
				'PENGELUARAN_OPS',
				$newId,
				'JUR-OPS-' . date('Ymd') . '-' . str_pad($newId, 3, '0', STR_PAD_LEFT),
				$txDate,
				'YAYASAN_SPP',
				"Pengeluaran {$jenis}: {$keterangan}",
				$total,
				$coa['code'],
				$coa['note'],
				'1-1101',
				'Kas Tunai Bendahara',
				$createdBy
			);
		}

		$totalRow = $this->db->select_sum('nominal')->get($this->table)->row();
		$this->output->set_content_type('application/json')->set_output(json_encode([
			'status'       => TRUE,
			'total_keluar' => rupiah((float)($totalRow ? $totalRow->nominal : 0)),
		]));
	}

	public function Hapus($id){
		$this->_require_bendahara();

		$id   = (int)$id;
		$item = $this->db->get_where($this->table, ['id' => $id])->row_array();
		if ($item) {
			$nominal = (float)$item['nominal'];
			$this->db->where('id', $id)->delete($this->table);
			$this->M_School_Finance->adjust_cash_balance('1-1101', $nominal);
			$this->M_School_Finance->delete_journal_by_ref('PENGELUARAN_OPS', $id);
			$this->M_General->update_kas('kas_keluar', -$nominal);

			$totalRow = $this->db->select_sum('nominal')->get($this->table)->row();
			$data = [
				'status'       => TRUE,
				'total_keluar' => rupiah((float)($totalRow ? $totalRow->nominal : 0)),
			];
		} else {
			$data = ['status' => FALSE, 'message' => 'Data tidak ditemukan.'];
		}
		$this->output->set_content_type('application/json')->set_output(json_encode($data));
	}
}

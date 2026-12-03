<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gaji extends CI_Controller {

	private $parents = 'Gaji';
	private $icon	 = 'fa fa-calculator';
	var $table 		 = 'gaji';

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

	private function _require_bendahara_json() {
		if ((int)$this->session->userdata('role') !== 2) {
			http_response_code(403);
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'status'  => FALSE,
				'message' => 'Akses Ditolak: Hanya Bendahara yang berwenang memproses pembayaran gaji guru.'
			]));
			exit;
		}
	}

	function index(){
		$this->breadcrumb->append_crumb('Kas Keluar', 'Gaji');
		$this->breadcrumb->append_crumb('Gaji & Honor Guru', $this->parents);

		$tarifRow = $this->db->get_where('pembayaran', ['id' => 6])->row_array();
		$data['title']      = 'Gaji & Honor Guru | SMK DUMMY KIPE';
		$data['judul']      = 'Pembayaran Gaji & Honor Guru';
		$data['icon']       = $this->icon;
		$data['tarif_jam']  = $tarifRow ? (float)$tarifRow['nominal'] : 40000.00;
		$data['can_pay']    = ((int)$this->session->userdata('role') === 2);

		$this->template->views('Backend/'.$this->parents.'/v_'.$this->parents, $data);
	}

	function getData(){
		header('Content-Type:application/json');
		echo $this->mod->getAllData();
	}

	function getGaji(){
		header('Content-Type:application/json');
		$n = $this->db->get_where('pembayaran', ['id' => 6])->row_array();
		echo json_encode($n ? (float)$n['nominal'] : 40000.00);
	}

	function Detail($id){
		$this->load->helper('data');
		$id = (int)$id;

		$this->breadcrumb->append_crumb('Kas Keluar', base_url('Gaji'));
		$this->breadcrumb->append_crumb('Gaji & Honor Guru', base_url('Gaji'));
		$this->breadcrumb->append_crumb('Riwayat Gaji Guru', $this->parents);

		$data['title']   = 'Riwayat Pembayaran Gaji Guru | SMK DUMMY KIPE';
		$data['judul']   = 'Riwayat Pembayaran Gaji & Honor Guru';
		$data['icon']    = $this->icon;
		$data['guru_id'] = $id;
		$data['isi']     = $this->M_General->getByID('gaji', 'id_guru', $id, 'DESC')->result();
		$data['can_pay'] = ((int)$this->session->userdata('role') === 2);

		$this->template->views('Backend/'.$this->parents.'/v_Detail', $data);
	}

	function Simpan(){
		$this->_require_bendahara_json();

		$id_gur  = (int)$this->input->post('guru');
		$bln     = filter_string($this->input->post('bulan', TRUE));
		$jam     = (int)preg_replace('/[^0-9]/', '', (string)$this->input->post('jam', TRUE));
		$nominal = (float)preg_replace('/[^0-9.]/', '', (string)$this->input->post('gaji', TRUE));
		if ($nominal <= 0) {
			$n = $this->db->get_where('pembayaran', ['id' => 6])->row_array();
			$nominal = $n ? (float)$n['nominal'] : 40000.00;
		}
		$total = $jam * $nominal;

		if ($id_gur <= 0 || empty($bln) || $jam <= 0) {
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'status'  => FALSE,
				'message' => 'Mohon pilih Guru, Bulan Periode, dan isi Jumlah Jam Mengajar dengan benar.'
			]));
			return;
		}

		$cek = $this->db->get_where('gaji', ['id_guru' => $id_gur, 'periode' => $bln])->num_rows();
		if ($cek > 0) {
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'status'  => FALSE,
				'message' => 'Pembayaran gaji untuk guru dan periode ' . $bln . ' sudah pernah dicatat!'
			]));
			return;
		}

		$guru = $this->db->get_where('guru', ['id' => $id_gur])->row_array();
		$guruName = $guru ? $guru['name'] : 'Guru #' . $id_gur;
		$txDate = waktu();

		$insert = array(
			'id_guru' => $id_gur,
			'periode' => $bln,
			'time'    => $txDate,
			'jam'     => (string)$jam,
			'nominal' => $nominal
		);
		$this->db->insert($this->table, $insert);
		$gajiId = $this->db->insert_id();

		// Potong saldo Bank Operasional SPP & Yayasan (1-1201) + Jurnal Double-Entry
		$this->M_School_Finance->adjust_cash_balance('1-1201', -$total);
		$this->M_General->update_kas('kas_keluar', $total);
		$this->M_School_Finance->sync_journal(
			'GAJI_GURU',
			$gajiId,
			'JUR-GAJI-' . date('Ymd') . '-' . str_pad($gajiId, 3, '0', STR_PAD_LEFT),
			$txDate,
			'YAYASAN_SPP',
			"Pembayaran Honor Guru {$guruName} ({$bln}, {$jam} Jam)",
			$total,
			'5-1301',
			'Beban Honor & Gaji Guru',
			'1-1201',
			'Bank Giro Operasional SPP & Yayasan',
			$this->session->userdata('name') ?: 'Bendahara Sekolah'
		);

		$this->output->set_content_type('application/json')->set_output(json_encode([
			'status'  => TRUE,
			'message' => "Pembayaran gaji {$guruName} ({$bln}) sebesar " . rupiah($total) . " berhasil dicatat & dijurnal."
		]));
	}

	function Hapus($id){
		if ((int)$this->session->userdata('role') !== 2) {
			http_response_code(403);
			show_error('Akses Ditolak: Hanya Bendahara yang dapat membatalkan/menghapus catatan gaji.', 403, 'Akses Terbatas');
			return;
		}
		$id = (int)$id;
		$row = $this->db->get_where($this->table, ['id' => $id])->row_array();
		if ($row) {
			$total = ((float)$row['jam']) * ((float)$row['nominal']);
			$guruId = (int)$row['id_guru'];

			$this->db->where('id', $id)->delete($this->table);
			$this->M_School_Finance->adjust_cash_balance('1-1201', $total);
			$this->M_School_Finance->delete_journal_by_ref('GAJI_GURU', $id);
			$this->M_General->update_kas('kas_keluar', -$total);

			$this->session->set_flashdata('success', 'Catatan pembayaran gaji periode ' . htmlspecialchars($row['periode']) . ' berhasil dihapus & saldo bank dikembalikan.');
			redirect('Gaji/Detail/' . $guruId);
			return;
		}
		redirect('Gaji');
	}
}

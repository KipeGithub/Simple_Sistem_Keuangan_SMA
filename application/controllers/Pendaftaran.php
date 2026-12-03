<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendaftaran extends CI_Controller {

	private $parents = 'Pendaftaran';
	private $icon	 = 'fa fa-file-text-o';
	var $table 		 = 'temp';

	function __construct(){
		parent::__construct();

		is_login();
		if ((int)$this->session->userdata('role') === 4) {
			redirect('School_finance/portal');
			return;
		}
		get_breadcrumb();
		$this->load->model('M_School_Finance');
		$this->load->library('form_validation');
		$this->load->library('Datatables');
	}

	private function _require_staff_write($allowedRoles = [1, 2]) {
		if (!in_array((int)$this->session->userdata('role'), $allowedRoles)) {
			http_response_code(403);
			show_error('Akses Ditolak: Anda tidak memiliki izin untuk melakukan aksi ini pada modul Pendaftaran.', 403, 'Akses Terbatas');
			exit;
		}
	}

	public function index(){
		$this->load->helper('data');

		$this->breadcrumb->append_crumb('Kas Masuk', 'School_finance/tagihan');
		$this->breadcrumb->append_crumb('Uang Pendaftaran', $this->parents);

		$tarifRow = $this->db->get_where('pembayaran', ['id' => 5])->row_array();
		$data['title']    = 'Uang Pendaftaran (PPDB) | SMK DUMMY KIPE';
		$data['judul']    = 'Uang Pendaftaran Siswa Baru (PPDB)';
		$data['icon']     = $this->icon;
		$data['isi']      = $this->db->select('id, name, nis, alamat, sex, wali, bayar, tempat, tanggal')->order_by('id', 'DESC')->get('temp')->result();
		$data['riwayat']  = $this->db->order_by('tanggal', 'DESC')->order_by('id', 'DESC')->get('pendaftaran')->result();
		$data['bayar']    = ['nominal' => $tarifRow ? (float)$tarifRow['nominal'] : 200000.00];
		$data['classes']  = $this->db->order_by('nama', 'ASC')->get('kelas')->result();
		$data['majors']   = $this->db->order_by('code', 'ASC')->get('jurusan')->result();
		$data['role']     = (int)$this->session->userdata('role');

		$this->template->views('Backend/'.$this->parents.'/v_'.$this->parents, $data);
	}

	function Simpan(){
		$this->_require_staff_write([1, 2]);

		$insert = array(
			'name'    => filter_string($this->input->post('nama', TRUE)),
			'sex'     => filter_string($this->input->post('gender', TRUE)) ?: 'Pria',
			'nis'     => filter_string($this->input->post('nis', TRUE)),
			'tempat'  => filter_string($this->input->post('tempat', TRUE)),
			'tanggal' => $this->input->post('tanggal', TRUE) ?: '2009-01-01',
			'alamat'  => filter_string($this->input->post('alamat', TRUE)),
			'wali'    => filter_string($this->input->post('wali', TRUE)),
			'status'  => 'Non-Aktif',
			'kelas'   => 0,
			'bayar'   => 0
		);

		$this->M_General->insert($this->table, $insert);
		$this->session->set_flashdata('success', 'Calon siswa baru "' . htmlspecialchars($insert['name']) . '" berhasil didaftarkan!');
		redirect('Pendaftaran');
	}

	function Ubah(){
		$this->_require_staff_write([1, 2]);

		$id = (int)$this->input->post('id');
		$update = array(
			'name'    => filter_string($this->input->post('nama', TRUE)),
			'sex'     => filter_string($this->input->post('gender', TRUE)) ?: 'Pria',
			'nis'     => filter_string($this->input->post('nis', TRUE)),
			'tempat'  => filter_string($this->input->post('tempat', TRUE)),
			'tanggal' => $this->input->post('tanggal', TRUE) ?: '2009-01-01',
			'alamat'  => filter_string($this->input->post('alamat', TRUE)),
			'wali'    => filter_string($this->input->post('wali', TRUE))
		);

		$this->M_General->update($this->table, $update, 'id', $id);
		$this->session->set_flashdata('success', 'Data pendaftar "' . htmlspecialchars($update['name']) . '" berhasil diperbarui!');
		redirect('Pendaftaran');
	}

	function Bayar(){
		$this->_require_staff_write([1, 2]);

		$id  = (int)$this->input->post('id');
		$har = (float)$this->input->post('harga');
		$nam = filter_string($this->input->post('nama', TRUE));

		$calon = $this->db->get_where('temp', ['id' => $id])->row_array();
		if (!$calon) {
			$this->session->set_flashdata('error', 'Data calon siswa tidak ditemukan.');
			redirect('Pendaftaran');
			return;
		}
		if ((int)$calon['bayar'] === 1) {
			$this->session->set_flashdata('error', 'Uang pendaftaran untuk calon siswa ini sudah lunas.');
			redirect('Pendaftaran');
			return;
		}
		if ($har <= 0) $har = 200000.00;
		$txDate = waktu();

		$this->db->where('id', $id)->update('temp', array('bayar' => '1'));
		$this->db->insert('pendaftaran', array(
			'siswa'   => $nam ?: $calon['name'],
			'nominal' => $har,
			'time'    => $txDate,
		));
		$pendId = $this->db->insert_id();

		// Sinkronkan saldo Kas Tunai (1-1101) & Jurnal Double-Entry ISAK 35
		$this->M_School_Finance->adjust_cash_balance('1-1101', $har);
		$this->M_General->update_kas('kas_masuk', $har);
		$this->M_School_Finance->sync_journal(
			'PENDAFTARAN',
			$pendId,
			'JUR-PPDB-' . date('Ymd') . '-' . str_pad($pendId, 3, '0', STR_PAD_LEFT),
			$txDate,
			'YAYASAN_SPP',
			'Penerimaan Uang Pendaftaran a.n ' . ($nam ?: $calon['name']),
			$har,
			'1-1101',
			'Kas Tunai Bendahara',
			'4-1301',
			'Pendapatan Pendaftaran / PPDB',
			$this->session->userdata('name') ?: 'Bendahara Sekolah'
		);

		$this->session->set_flashdata('success', 'Pembayaran Uang Pendaftaran a.n ' . htmlspecialchars($nam ?: $calon['name']) . ' (' . rupiah($har) . ') berhasil dicatat & dijurnal!');
		redirect('Pendaftaran');
	}

	function Kelas(){
		$this->_require_staff_write([1, 2]);

		$id    = (int)$this->input->post('id');
		$kelas = (int)$this->input->post('kelas');
		$major = filter_string($this->input->post('major_code', TRUE)) ?: 'RPL';

		if ($kelas <= 0) {
			$this->session->set_flashdata('error', 'Silakan pilih kelas tujuan terlebih dahulu.');
			redirect('Pendaftaran');
			return;
		}

		$calon = $this->db->get_where('temp', ['id' => $id])->row_array();
		if (!$calon) {
			$this->session->set_flashdata('error', 'Data calon siswa tidak ditemukan.');
			redirect('Pendaftaran');
			return;
		}

		$insert = array(
			'name'               => $calon['name'],
			'sex'                => $calon['sex'] ?: 'Pria',
			'nis'                => $calon['nis'],
			'nisn'               => null,
			'major_code'         => $major,
			'status'             => 'Aktif',
			'kelas'              => $kelas,
			'tempat'             => $calon['tempat'],
			'tanggal'            => $calon['tanggal'] ?: '2009-01-01',
			'alamat'             => $calon['alamat'],
			'wali'               => $calon['wali'],
			'scholarship_status' => 'REGULER',
			'discount_percent'   => 0.00,
		);
		$this->M_General->insert('siswa', $insert);
		$this->M_General->delete($this->table, 'id', $id);

		$this->session->set_flashdata('success', 'Siswa baru "' . htmlspecialchars($calon['name']) . '" resmi diterima & masuk ke Data Siswa!');
		redirect('Pendaftaran');
	}

	function Hapus(){
		$this->_require_staff_write([1, 2]);

		$id = (int)$this->input->post('id');
		$this->M_General->delete('temp', 'id', $id);
		$this->session->set_flashdata('success', 'Data calon siswa berhasil dihapus.');
		redirect('Pendaftaran');
	}
}

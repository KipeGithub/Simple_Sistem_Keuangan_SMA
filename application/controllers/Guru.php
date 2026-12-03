<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru extends CI_Controller {

	private $parents = 'Guru';
	private $icon	 = 'fa fa-graduation-cap';
	var $table 		 = 'guru';

	function __construct(){
		parent::__construct();

		is_login();
		if ((int)$this->session->userdata('role') === 4) {
			redirect('School_finance/portal');
			return;
		}
		get_breadcrumb();
		$this->load->model('M_'.$this->parents,'mod');
		$this->load->library('form_validation');
		$this->load->library('Datatables');
	}

	private function _require_admin() {
		if ((int)$this->session->userdata('role') !== 1) {
			http_response_code(403);
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'status'  => FALSE,
				'message' => 'Akses Ditolak: Hanya Admin TU yang dapat mengelola Data Guru.'
			]));
			exit;
		}
	}

	public function index(){
		$this->breadcrumb->append_crumb('Data Master', 'School_finance/siswa');
		$this->breadcrumb->append_crumb('Data Guru', $this->parents);

		$data['title']    = 'Data Guru & Pendidik | SMK DUMMY KIPE';
		$data['judul']    = 'Data Guru & Pendidik';
		$data['icon']     = $this->icon;
		$data['can_edit'] = ((int)$this->session->userdata('role') === 1);

		$this->template->views('Backend/'.$this->parents.'/v_'.$this->parents, $data);
	}

	function getData(){
		header('Content-Type:application/json');
		echo $this->mod->getAllData();
	}

	public function edit($id){
		$data = $this->db->get_where($this->table, ['id' => (int)$id])->row();
		$this->output->set_content_type('application/json')->set_output(json_encode($data));
	}

	function Simpan(){
		$this->_require_admin();

		$insert = array(
			'name'   => filter_string($this->input->post('nama', TRUE)),
			'sex'    => filter_string($this->input->post('gender', TRUE)) ?: 'Pria',
			'nip'    => filter_string($this->input->post('nip', TRUE)),
			'bidang' => filter_string($this->input->post('bidang', TRUE)),
			'alamat' => filter_string($this->input->post('alamat', TRUE)),
			'status' => filter_string($this->input->post('status', TRUE)) ?: 'Aktif',
			'number' => filter_string($this->input->post('telepon', TRUE))
		);

		$this->M_General->insert($this->table, $insert);
		$this->output->set_content_type('application/json')->set_output(json_encode(['status' => TRUE]));
	}

	function Ubah(){
		$this->_require_admin();

		$id = (int)$this->input->post('id');
		$old = $this->db->get_where($this->table, ['id' => $id])->row_array();
		$newName = filter_string($this->input->post('nama', TRUE));

		$update = array(
			'name'   => $newName,
			'sex'    => filter_string($this->input->post('gender', TRUE)) ?: ($old['sex'] ?? 'Pria'),
			'nip'    => filter_string($this->input->post('nip', TRUE)),
			'bidang' => filter_string($this->input->post('bidang', TRUE)),
			'alamat' => filter_string($this->input->post('alamat', TRUE)),
			'status' => filter_string($this->input->post('status', TRUE)) ?: 'Aktif',
			'number' => filter_string($this->input->post('telepon', TRUE))
		);
		$this->M_General->update($this->table, $update, 'id', $id);

		// Sinkronkan nama wali kelas jika guru ini menjadi wali kelas
		if ($old && $old['name'] !== $newName) {
			$this->db->where('wali', $old['name'])->update('kelas', ['wali' => $newName]);
		}

		$this->output->set_content_type('application/json')->set_output(json_encode(['status' => TRUE]));
	}

	function Hapus($id){
		$this->_require_admin();

		$id = (int)$id;
		$guru = $this->db->get_where($this->table, ['id' => $id])->row_array();
		if (!$guru) {
			$this->output->set_content_type('application/json')->set_output(json_encode(['status' => FALSE, 'message' => 'Data guru tidak ditemukan.']));
			return;
		}
		$hasGaji = $this->db->where('id_guru', $id)->count_all_results('gaji');
		if ($hasGaji > 0) {
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'status'  => FALSE,
				'message' => 'Guru ini tidak dapat dihapus karena sudah memiliki riwayat pembayaran gaji/honor (integritas audit). Ubah status menjadi Cuti atau Berhenti.'
			]));
			return;
		}
		$isWali = $this->db->where('wali', $guru['name'])->count_all_results('kelas');
		if ($isWali > 0) {
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'status'  => FALSE,
				'message' => 'Guru ini masih tercatat sebagai Wali Kelas. Ganti Wali Kelas terlebih dahulu di menu Data Kelas.'
			]));
			return;
		}

		$this->db->where('id', $id)->delete($this->table);
		$this->output->set_content_type('application/json')->set_output(json_encode(['status' => TRUE]));
	}
}

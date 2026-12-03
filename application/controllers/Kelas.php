<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas extends CI_Controller {

	private $parents = 'Kelas';
	private $icon	 = 'fa fa-institution';
	var $table 		 = 'kelas';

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
				'message' => 'Akses Ditolak: Hanya Admin TU yang dapat mengelola Data Kelas.'
			]));
			exit;
		}
	}

	public function index(){
		$this->breadcrumb->append_crumb('Data Master', 'School_finance/siswa');
		$this->breadcrumb->append_crumb('Data Kelas', $this->parents);

		$data['title']    = 'Data Kelas | SMK DUMMY KIPE';
		$data['judul']    = 'Data Kelas / Rombongan Belajar';
		$data['icon']     = $this->icon;
		$data['guru']     = $this->db->select('name, nip')->order_by('name', 'ASC')->get('guru')->result();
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

	function Pindah(){
		if ((int)$this->session->userdata('role') !== 1) {
			http_response_code(403);
			show_error('Akses Ditolak: Hanya Admin TU yang dapat memindahkan kelas siswa.', 403, 'Akses Terbatas');
			return;
		}
		$siswa = $this->input->post('id');
		$kelas = (int)$this->input->post('kelas');

		$ar = array();
		if (!empty($siswa) && $kelas > 0) {
			foreach ($siswa as $key) {
				$ar[] = array(
					'kelas' => $kelas,
					'id'    => (int)$key
				);
			}
			$this->db->update_batch('siswa', $ar, 'id');
			$this->session->set_flashdata('success', count($ar) . ' siswa berhasil dipindahkan ke kelas baru.');
		}
		redirect($this->uri->segment(1), 'refresh');
	}

	function Detail($id){
		$this->load->helper('data');
		$id = (int)$id;

		$this->breadcrumb->append_crumb('Data Master', 'School_finance/siswa');
		$this->breadcrumb->append_crumb('Data Kelas', base_url('Kelas'));
		$this->breadcrumb->append_crumb('Detail Kelas', $this->parents);

		$data['title']    = 'Detail Kelas ' . get_kelas($id) . ' | SMK DUMMY KIPE';
		$data['judul']    = 'Daftar Siswa Kelas ' . get_kelas($id);
		$data['icon']     = $this->icon;
		$data['kelas_id'] = $id;
		$data['siswa']    = $this->db->select('id, name, nis, sex')->where('kelas', $id)->get('siswa')->result();
		$data['can_edit'] = ((int)$this->session->userdata('role') === 1);

		$this->template->views('Backend/'.$this->parents.'/v_Detail', $data);
	}

	function Simpan(){
		$this->_require_admin();

		$nama = filter_string($this->input->post('nama', TRUE));
		$insert = array(
			'nama'       => $nama,
			'wali'       => filter_string($this->input->post('wali', TRUE)),
			'keterangan' => filter_string($this->input->post('keterangan', TRUE))
		);

		$this->M_General->insert($this->table, $insert);
		$this->output->set_content_type('application/json')->set_output(json_encode(['status' => TRUE]));
	}

	function Ubah(){
		$this->_require_admin();

		$nama = filter_string($this->input->post('nama', TRUE));
		$update = array(
			'nama'       => $nama,
			'wali'       => filter_string($this->input->post('wali', TRUE)),
			'keterangan' => filter_string($this->input->post('keterangan', TRUE))
		);
		$this->M_General->update($this->table, $update, 'id', (int)$this->input->post('id'));
		$this->output->set_content_type('application/json')->set_output(json_encode(['status' => TRUE]));
	}

	function Hapus($id){
		$this->_require_admin();

		$id = (int)$id;
		$used = $this->db->where('kelas', $id)->count_all_results('siswa');
		if ($used > 0) {
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'status'  => FALSE,
				'message' => "Kelas tidak dapat dihapus karena masih memiliki $used siswa aktif. Pindahkan siswa terlebih dahulu melalui tombol Detail."
			]));
			return;
		}
		$this->db->where('id', $id)->delete($this->table);
		$this->output->set_content_type('application/json')->set_output(json_encode(['status' => TRUE]));
	}
}

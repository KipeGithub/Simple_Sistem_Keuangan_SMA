<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

    function get_kelas($id){
        $ci =& get_instance();
        $q = $ci->db->get_where('kelas', ['id' => (int)$id])->row_array();
        return $q['nama'] ?? '-';
    }

    function get_nama($id){
        $ci =& get_instance();
        $q = $ci->db->get_where('temp', ['id' => (int)$id])->row_array();
        return $q['name'] ?? '-';
    }

    function get_siswa($id){
        $ci =& get_instance();
        $q = $ci->db->get_where('siswa', ['id' => (int)$id])->row_array();
        return $q['name'] ?? '-';
    }

    function get_guru($id){
        $ci =& get_instance();
        $q = $ci->db->get_where('guru', ['id' => (int)$id])->row_array();
        return $q['name'] ?? '-';
    }

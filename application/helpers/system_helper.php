<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

    function is_login(){
        $CI = get_instance();

        if (empty($CI->session->userdata('id'))){
            redirect('Auth/logout','refresh');
        }
    }

    function activate_menu($controller){
        $CI = get_instance();

        $class = $CI->router->fetch_class();
        return ($class == $controller) ? 'active':'';
    }

    function rupiah($angka){
        $val = is_numeric($angka) ? (float)$angka : 0.0;
        $prefix = ($val < 0) ? '-Rp ' : 'Rp ';
        $num = number_format(abs($val), 0, ',', '.');
        return $prefix . $num;
    }

    function terbilang_rupiah($angka){
        $angka = abs((int)round((float)$angka));
        $bilangan = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
        if ($angka < 12) {
            return $bilangan[$angka];
        } elseif ($angka < 20) {
            return terbilang_rupiah($angka - 10) . ' Belas';
        } elseif ($angka < 100) {
            return trim(terbilang_rupiah(intdiv($angka, 10)) . ' Puluh ' . terbilang_rupiah($angka % 10));
        } elseif ($angka < 200) {
            return trim('Seratus ' . terbilang_rupiah($angka - 100));
        } elseif ($angka < 1000) {
            return trim(terbilang_rupiah(intdiv($angka, 100)) . ' Ratus ' . terbilang_rupiah($angka % 100));
        } elseif ($angka < 2000) {
            return trim('Seribu ' . terbilang_rupiah($angka - 1000));
        } elseif ($angka < 1000000) {
            return trim(terbilang_rupiah(intdiv($angka, 1000)) . ' Ribu ' . terbilang_rupiah($angka % 1000));
        } elseif ($angka < 1000000000) {
            return trim(terbilang_rupiah(intdiv($angka, 1000000)) . ' Juta ' . terbilang_rupiah($angka % 1000000));
        } elseif ($angka < 1000000000000) {
            return trim(terbilang_rupiah(intdiv($angka, 1000000000)) . ' Miliar ' . terbilang_rupiah($angka % 1000000000));
        }
        return (string)$angka;
    }

    function get_breadcrumb(){
        $ci =& get_instance();
        $config['divider'] = '<span> &raquo; </span>';
        return $ci->breadcrumb->initialize($config);
    }

    function alert(){
        $ci =& get_instance();
        $success = $ci->session->flashdata('success');
        $error   = $ci->session->flashdata('error');
        if ($success != "") {
            $msg = json_encode(strip_tags((string)$success));
            return '<script>window.addEventListener("load", function(){ Swal.fire({title: "Berhasil!", text: '.$msg.', type: "success"}); });</script>';
        } elseif ($error != "") {
            $msg = json_encode(strip_tags((string)$error));
            return '<script>window.addEventListener("load", function(){ Swal.fire({title: "Peringatan!", text: '.$msg.', type: "error"}); });</script>';
        }
        return "";
    }

    function filter_string($data){
        return trim(strip_tags((string)($data ?? '')));
    }

    function waktu(){
        date_default_timezone_set('Asia/Jakarta');
        return date("Y-m-d");
    }

    function sekarang(){
        date_default_timezone_set('Asia/Jakarta');
        return date("ymd");
    }

    function tanggal($tgl, $bul){
        if (empty($tgl) || strlen((string)$tgl) < 10) return '-';
        return substr($tgl, 8, 2).' '.$bul((int)substr($tgl, 5, 2)).' '.substr($tgl, 0, 4);
    }

    function jam($tgl){
        if (empty($tgl) || strlen((string)$tgl) < 16) return '00:00';
        return substr($tgl, 11, 5);
    }

    function hari($tgl, $har){
        date_default_timezone_set('Asia/Jakarta');
        return $har(date('N', strtotime($tgl)));
    }

    function bulan($bln){
        $map = [
            1 => "Januari", 2 => "Februari", 3 => "Maret", 4 => "April",
            5 => "Mei", 6 => "Juni", 7 => "Juli", 8 => "Agustus",
            9 => "September", 10 => "Oktober", 11 => "November", 12 => "Desember"
        ];
        return $map[(int)$bln] ?? '-';
    }

    function bln($bln){
        $map = [
            1 => "Jan", 2 => "Feb", 3 => "Mar", 4 => "Apr",
            5 => "Mei", 6 => "Jun", 7 => "Jul", 8 => "Agu",
            9 => "Sep", 10 => "Okt", 11 => "Nov", 12 => "Des"
        ];
        return $map[(int)$bln] ?? '-';
    }

    function gethari($hari){
        $seminggu = array("Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu");
        return $seminggu[(int)$hari % 7] ?? '';
    }

    function _gethari($hari){
        $seminggu = array("Min","Sen","Sel","Rab","Kam","Jum","Sab");
        return $seminggu[(int)$hari % 7] ?? '';
    }

    function activity_log($item, $aksi){
        $CI =& get_instance();
        $param['item'] = $item;
        $param['aksi'] = $aksi;
        $CI->M_General->save_log($param);
    }

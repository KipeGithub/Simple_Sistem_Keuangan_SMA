<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Akuntansi Keuangan Sekolah ISAK 35 & Administrasi SMA/SMK
 * SMK DUMMY KIPE
 */
class M_School_Finance extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // ==========================================
    // HELPER: SINKRONISASI JURNAL DOUBLE-ENTRY
    // ==========================================
    public function sync_journal($referenceType, $referenceId, $entryNumber, $date, $fundSource, $description, $amount, $debitCode, $debitNote, $creditCode, $creditNote, $createdBy = 'Bendahara Sekolah') {
        $amount = (float) $amount;
        if ($amount <= 0) return null;

        // Hapus jurnal lama jika referensi sama (untuk kasus Edit/Update)
        $this->delete_journal_by_ref($referenceType, $referenceId);

        $this->db->insert('jurnal_umum', [
            'entry_number'     => $entryNumber,
            'transaction_date' => $date,
            'reference_type'   => $referenceType,
            'reference_id'     => (int) $referenceId,
            'fund_source'      => $fundSource,
            'description'      => $description,
            'total_amount'     => $amount,
            'created_by'       => $createdBy,
            'created_at'       => date('Y-m-d H:i:s'),
        ]);
        $journalId = $this->db->insert_id();

        $this->db->insert('jurnal_detail', [
            'journal_id'   => $journalId,
            'account_code' => $debitCode,
            'debit'        => $amount,
            'credit'       => 0.00,
            'note'         => $debitNote,
        ]);
        $this->db->insert('jurnal_detail', [
            'journal_id'   => $journalId,
            'account_code' => $creditCode,
            'debit'        => 0.00,
            'credit'       => $amount,
            'note'         => $creditNote,
        ]);

        return $journalId;
    }

    public function delete_journal_by_ref($referenceType, $referenceId) {
        $existing = $this->db->get_where('jurnal_umum', [
            'reference_type' => $referenceType,
            'reference_id'   => (int) $referenceId,
        ])->result_array();

        foreach ($existing as $j) {
            $this->db->where('journal_id', $j['id'])->delete('jurnal_detail');
            $this->db->where('id', $j['id'])->delete('jurnal_umum');
        }
    }

    public function adjust_cash_balance($accountCode, $delta) {
        $delta = (float) $delta;
        if ($delta == 0.0) return;
        $this->db->query("UPDATE rekening_kas SET balance = balance + ?, updated_at = NOW() WHERE code = ?", [$delta, $accountCode]);
    }

    // ==========================================
    // 1. DASBOR EKSEKUTIF KEUANGAN SEKOLAH
    // ==========================================
    public function get_dashboard_summary() {
        $curMonth = (int) date('n');
        $curYear  = (int) date('Y');

        // Total Penerimaan SPP & Biaya Sekolah Bulan Ini
        $this->db->select_sum('amount');
        $this->db->where('MONTH(payment_date)', $curMonth);
        $this->db->where('YEAR(payment_date)', $curYear);
        $sppBulanIni = (float) ($this->db->get('pembayaran_sekolah')->row()->amount ?: 0.00);

        // Total Pengeluaran Sekolah (Realisasi BOS + Gaji/Honor Guru + Pengeluaran Operasional)
        $belanjaBos = (float) ($this->db->select_sum('realized_amount')->get('rkas_anggaran')->row()->realized_amount ?: 0.00);
        $gajiRow = $this->db->query("SELECT COALESCE(SUM(CAST(jam AS DECIMAL(15,2)) * nominal), 0) AS total_gaji FROM gaji")->row();
        $totalGaji = (float) ($gajiRow ? $gajiRow->total_gaji : 0.00);
        $totalOps  = (float) ($this->db->select_sum('nominal')->get('pengeluaran')->row()->nominal ?: 0.00);
        $totalPengeluaran = $belanjaBos + $totalGaji + $totalOps;

        // Pagu RKAS & Sisa Pagu
        $totalPagu = (float) ($this->db->select_sum('allocated_amount')->get('rkas_anggaran')->row()->allocated_amount ?: 0.00);
        $sisaPagu  = (float) ($this->db->select_sum('remaining_amount')->get('rkas_anggaran')->row()->remaining_amount ?: 0.00);

        // Total Tunggakan Siswa Aktif
        $totalTagihanTunggakan = (float) ($this->db->select_sum('net_amount')->where_in('status', ['UNPAID', 'PARTIAL'])->get('tagihan_siswa')->row()->net_amount ?: 0.00);
        $totalTerbayarTunggakan = (float) ($this->db->select_sum('paid_amount')->where_in('status', ['UNPAID', 'PARTIAL'])->get('tagihan_siswa')->row()->paid_amount ?: 0.00);
        $totalTunggakan = $totalTagihanTunggakan - $totalTerbayarTunggakan;

        // Total Titipan Tabungan Siswa
        $totalTabungan = (float) ($this->db->select_sum('balance')->where('status', 'AKTIF')->get('tabungan_siswa')->row()->balance ?: 0.00);

        // Saldo Rekening Kas & Bank
        $rekeningKas = $this->db->order_by('code', 'ASC')->get('rekening_kas')->result_array();

        // 5 Pembayaran Terkini
        $this->db->select('p.*, s.name as student_name, s.nis, s.major_code, t.title as bill_title');
        $this->db->from('pembayaran_sekolah p');
        $this->db->join('siswa s', 's.id = p.student_id');
        $this->db->join('tagihan_siswa t', 't.id = p.bill_id');
        $this->db->order_by('p.payment_date', 'DESC');
        $this->db->order_by('p.id', 'DESC');
        $this->db->limit(5);
        $recentPayments = $this->db->get()->result_array();

        return [
            'spp_bulan_ini'     => $sppBulanIni,
            'belanja_bos'       => $totalPengeluaran,
            'total_pengeluaran' => $totalPengeluaran,
            'realisasi_bos'     => $belanjaBos,
            'total_gaji'        => $totalGaji,
            'total_ops'         => $totalOps,
            'total_pagu'        => $totalPagu,
            'sisa_pagu'         => $sisaPagu,
            'total_tunggakan'   => $totalTunggakan,
            'total_tabungan'    => $totalTabungan,
            'rekening_kas'      => $rekeningKas,
            'recent_payments'   => $recentPayments,
        ];
    }

    // ==========================================
    // 2. DATA SISWA & JURUSAN SMK
    // ==========================================
    public function get_students($filter = []) {
        $this->db->select('s.*, j.name as major_name, k.nama as class_name');
        $this->db->from('siswa s');
        $this->db->join('jurusan j', 'j.code = s.major_code', 'left');
        $this->db->join('kelas k', 'k.id = s.kelas', 'left');

        if (!empty($filter['major_code'])) {
            $this->db->where('s.major_code', $filter['major_code']);
        }
        if (!empty($filter['kelas'])) {
            $this->db->where('s.kelas', $filter['kelas']);
        }
        if (!empty($filter['search'])) {
            $this->db->group_start();
            $this->db->like('s.name', $filter['search']);
            $this->db->or_like('s.nis', $filter['search']);
            $this->db->or_like('s.nisn', $filter['search']);
            $this->db->or_like('s.parent_email', $filter['search']);
            $this->db->group_end();
        }

        $this->db->order_by('s.name', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_student_by_id($id) {
        $this->db->select('s.*, j.name as major_name, k.nama as class_name');
        $this->db->from('siswa s');
        $this->db->join('jurusan j', 'j.code = s.major_code', 'left');
        $this->db->join('kelas k', 'k.id = s.kelas', 'left');
        $this->db->where('s.id', (int)$id);
        return $this->db->get()->row_array();
    }

    // ==========================================
    // 3. TAGIHAN SPP & GENERATOR MASSAL
    // ==========================================
    public function get_bills($filter = []) {
        $this->db->select('t.*, s.name as student_name, s.nis, s.nisn, s.major_code, k.nama as class_name, (SELECT p.id FROM pembayaran_sekolah p WHERE p.bill_id = t.id ORDER BY p.id DESC LIMIT 1) as last_payment_id', FALSE);
        $this->db->from('tagihan_siswa t');
        $this->db->join('siswa s', 's.id = t.student_id');
        $this->db->join('kelas k', 'k.id = s.kelas', 'left');

        if (!empty($filter['status'])) {
            $this->db->where('t.status', $filter['status']);
        }
        if (!empty($filter['bill_type'])) {
            $this->db->where('t.bill_type', $filter['bill_type']);
        }
        if (!empty($filter['student_id'])) {
            $this->db->where('t.student_id', (int)$filter['student_id']);
        }
        if (!empty($filter['major_code'])) {
            $this->db->where('s.major_code', $filter['major_code']);
        }

        $this->db->order_by('t.due_date', 'DESC');
        $this->db->order_by('t.id', 'DESC');
        return $this->db->get()->result_array();
    }

    /**
     * Generator Tagihan SPP Bulanan Massal
     */
    public function generate_spp_massal($academicYear, $month, $year, $majorCode = null, $kelas = null) {
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $monthName = $monthNames[(int)$month] ?? "Bulan $month";

        $this->db->select('s.*, j.monthly_spp');
        $this->db->from('siswa s');
        $this->db->join('jurusan j', 'j.code = s.major_code', 'left');
        $this->db->where('s.status', 'Aktif');

        if (!empty($majorCode)) {
            $this->db->where('s.major_code', $majorCode);
        }
        if (!empty($kelas)) {
            $this->db->where('s.kelas', (int)$kelas);
        }

        $students = $this->db->get()->result_array();
        $generatedCount = 0;

        foreach ($students as $stu) {
            $exists = $this->db->get_where('tagihan_siswa', [
                'student_id' => $stu['id'],
                'bill_type'  => 'SPP',
                'month'      => (int)$month,
                'year'       => (int)$year,
            ])->row();

            if (!$exists) {
                $baseAmount = (float)($stu['monthly_spp'] ?: 350000.00);
                $discountPercent = (float) $stu['discount_percent'];
                $discountAmount = ($baseAmount * $discountPercent) / 100;
                $netAmount = $baseAmount - $discountAmount;

                $billNumber = 'SPP-' . $year . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($stu['id'], 4, '0', STR_PAD_LEFT);
                $dueDate = date('Y-m-10', strtotime("$year-$month-01"));

                $billTitle = "SPP Bulan $monthName $year";
                if ($discountPercent > 0) {
                    $billTitle .= " (Potongan {$discountPercent}%)";
                }

                $this->db->insert('tagihan_siswa', [
                    'bill_number'     => $billNumber,
                    'student_id'      => $stu['id'],
                    'academic_year'   => $academicYear,
                    'bill_type'       => 'SPP',
                    'month'           => (int)$month,
                    'year'            => (int)$year,
                    'title'           => $billTitle,
                    'amount'          => $baseAmount,
                    'discount_amount' => $discountAmount,
                    'net_amount'      => $netAmount,
                    'paid_amount'     => 0.00,
                    'status'          => 'UNPAID',
                    'due_date'        => $dueDate,
                    'created_at'      => date('Y-m-d H:i:s'),
                    'updated_at'      => date('Y-m-d H:i:s'),
                ]);
                $generatedCount++;
            }
        }

        return $generatedCount;
    }

    /**
     * Proses Pembayaran Tagihan & Pembuatan Kuitansi + Jurnal Otomatis Double-Entry
     */
    public function bayar_tagihan($billId, $payAmount, $cashAccountCode, $paymentMethod, $receivedBy, $note = '') {
        $bill = $this->db->get_where('tagihan_siswa', ['id' => (int)$billId])->row_array();
        if (!$bill) {
            return ['status' => false, 'message' => 'Tagihan tidak ditemukan.'];
        }

        $sisaTagihan = (float)$bill['net_amount'] - (float)$bill['paid_amount'];
        if ($sisaTagihan <= 0) {
            return ['status' => false, 'message' => 'Tagihan ini sudah berstatus LUNAS.'];
        }
        if ($payAmount <= 0) {
            return ['status' => false, 'message' => 'Nominal pembayaran harus lebih dari Rp 0.'];
        }
        if ($payAmount > $sisaTagihan) {
            $payAmount = $sisaTagihan;
        }

        $newPaidAmount = (float)$bill['paid_amount'] + $payAmount;
        $newStatus = ($newPaidAmount >= (float)$bill['net_amount']) ? 'PAID' : 'PARTIAL';

        // 1. Update status tagihan
        $this->db->where('id', (int)$billId)->update('tagihan_siswa', [
            'paid_amount' => $newPaidAmount,
            'status'      => $newStatus,
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        // 2. Catat pembayaran & nomor kuitansi
        $receiptNumber = 'KWT/SMK/' . date('Y/m/') . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
        $this->db->insert('pembayaran_sekolah', [
            'receipt_number'    => $receiptNumber,
            'bill_id'           => (int)$billId,
            'student_id'        => (int)$bill['student_id'],
            'cash_account_code' => $cashAccountCode,
            'payment_date'      => date('Y-m-d'),
            'amount'            => $payAmount,
            'payment_method'    => $paymentMethod,
            'note'              => $note ?: "Pembayaran {$bill['title']}",
            'received_by'       => $receivedBy,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);
        $paymentId = $this->db->insert_id();

        // 3. Tambah saldo rekening kas/bank yang dipilih
        $this->adjust_cash_balance($cashAccountCode, $payAmount);

        // 4. Catat ke rekap kas umum bawaan (laporan)
        $this->M_General->update_kas('kas_masuk', $payAmount);

        // 5. JURNAL OTOMATIS DOUBLE-ENTRY BERIMBANG
        $kreditAccount = ($bill['bill_type'] === 'PRAKTIK_SMK') ? '4-1201' : '4-1101';
        $kreditLabel   = ($bill['bill_type'] === 'PRAKTIK_SMK') ? 'Pendapatan Biaya Praktik Kejuruan' : 'Pendapatan SPP Bulanan Siswa';

        $student = $this->db->get_where('siswa', ['id' => $bill['student_id']])->row_array();
        $stuName = $student ? $student['name'] : 'Siswa';
        $entryNumber = 'JUR-' . date('Ymd') . '-' . str_pad($paymentId, 4, '0', STR_PAD_LEFT);
        $journalDesc = "Penerimaan {$bill['title']} a.n {$stuName} (Kuitansi: $receiptNumber)";

        $this->sync_journal(
            'PEMBAYARAN_SPP',
            $paymentId,
            $entryNumber,
            date('Y-m-d'),
            'YAYASAN_SPP',
            $journalDesc,
            $payAmount,
            $cashAccountCode,
            'Penerimaan Kas/Bank dari Siswa',
            $kreditAccount,
            $kreditLabel,
            $receivedBy
        );

        return [
            'status'         => true,
            'payment_id'     => $paymentId,
            'receipt_number' => $receiptNumber,
            'message'        => 'Pembayaran berhasil dicatat, saldo kas bertambah, dan jurnal akuntansi otomatis terbentuk.',
        ];
    }

    public function get_payment_receipt($paymentId) {
        $this->db->select('p.*, t.title as bill_title, t.net_amount as total_bill, s.name as student_name, s.nis, s.nisn, s.wali, s.parent_email, s.user_id as student_user_id, s.major_code, j.name as major_name, k.nama as class_name, rk.name as bank_account_name');
        $this->db->from('pembayaran_sekolah p');
        $this->db->join('tagihan_siswa t', 't.id = p.bill_id');
        $this->db->join('siswa s', 's.id = p.student_id');
        $this->db->join('jurusan j', 'j.code = s.major_code', 'left');
        $this->db->join('kelas k', 'k.id = s.kelas', 'left');
        $this->db->join('rekening_kas rk', 'rk.code = p.cash_account_code', 'left');
        $this->db->where('p.id', (int)$paymentId);
        return $this->db->get()->row_array();
    }

    // ==========================================
    // 4. TABUNGAN SISWA (LIABILITAS TITIPAN ISAK 35)
    // ==========================================
    public function get_savings_accounts() {
        $this->db->select('ts.*, s.name as student_name, s.nis, s.major_code, k.nama as class_name');
        $this->db->from('tabungan_siswa ts');
        $this->db->join('siswa s', 's.id = ts.student_id');
        $this->db->join('kelas k', 'k.id = s.kelas', 'left');
        $this->db->order_by('s.name', 'ASC');
        return $this->db->get()->result_array();
    }

    public function transaksi_tabungan($studentId, $type, $amount, $cashAccountCode, $createdBy, $description = '') {
        $amount = (float) $amount;
        if ($amount <= 0) {
            return ['status' => false, 'message' => 'Nominal transaksi tabungan harus lebih dari Rp 0.'];
        }
        $student = $this->db->get_where('siswa', ['id' => (int)$studentId])->row_array();
        if (!$student) {
            return ['status' => false, 'message' => 'Data siswa tidak ditemukan.'];
        }

        $tabungan = $this->db->get_where('tabungan_siswa', ['student_id' => (int)$studentId])->row_array();
        if (!$tabungan) {
            $accNumber = 'TAB-SMK-' . date('Y') . '-' . str_pad($studentId, 4, '0', STR_PAD_LEFT);
            $this->db->insert('tabungan_siswa', [
                'student_id'     => (int)$studentId,
                'account_number' => $accNumber,
                'balance'        => 0.00,
                'status'         => 'AKTIF',
                'opened_at'      => date('Y-m-d'),
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ]);
            $tabungan = $this->db->get_where('tabungan_siswa', ['student_id' => (int)$studentId])->row_array();
        }

        $currentBalance = (float) $tabungan['balance'];

        if ($type === 'TARIK' && $amount > $currentBalance) {
            return ['status' => false, 'message' => 'Saldo tabungan (' . rupiah($currentBalance) . ') tidak mencukupi untuk melakukan penarikan sebesar ' . rupiah($amount) . '!'];
        }

        $newBalance = ($type === 'SETOR') ? ($currentBalance + $amount) : ($currentBalance - $amount);
        $this->db->where('id', $tabungan['id'])->update('tabungan_siswa', [
            'balance'    => $newBalance,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Catat mutasi
        $receiptNumber = ($type === 'SETOR' ? 'SETOR-TAB-' : 'TARIK-TAB-') . date('Ymd') . '-' . mt_rand(100, 999);
        $this->db->insert('tabungan_mutasi', [
            'savings_id'        => $tabungan['id'],
            'receipt_number'    => $receiptNumber,
            'transaction_type'  => $type,
            'amount'            => $amount,
            'balance_after'     => $newBalance,
            'cash_account_code' => $cashAccountCode,
            'description'       => $description ?: ($type === 'SETOR' ? 'Setoran Tabungan Siswa' : 'Penarikan Tabungan Siswa'),
            'transaction_date'  => date('Y-m-d H:i:s'),
            'created_by'        => $createdBy,
        ]);
        $mutasiId = $this->db->insert_id();

        // Update saldo rekening kas
        if ($type === 'SETOR') {
            $this->adjust_cash_balance($cashAccountCode, $amount);
            $this->M_General->update_kas('kas_masuk', $amount);
        } else {
            $this->adjust_cash_balance($cashAccountCode, -$amount);
            $this->M_General->update_kas('kas_keluar', $amount);
        }

        // JURNAL ISAK 35 (TABUNGAN = TITIPAN / LIABILITAS, BUKAN PENDAPATAN)
        $entryNumber = 'JUR-TAB-' . date('Ymd') . '-' . $mutasiId;
        $journalDesc = ($type === 'SETOR' ? 'Setoran Tabungan' : 'Penarikan Tabungan') . " a.n " . ($student['name'] ?? 'Siswa');

        if ($type === 'SETOR') {
            $this->sync_journal('TABUNGAN_SISWA', $mutasiId, $entryNumber, date('Y-m-d'), 'TABUNGAN_SISWA', $journalDesc, $amount, $cashAccountCode, 'Kas Bertambah dari Titipan Siswa', '2-1201', 'Liabilitas Titipan Tabungan Siswa Bertambah', $createdBy);
        } else {
            $this->sync_journal('TABUNGAN_SISWA', $mutasiId, $entryNumber, date('Y-m-d'), 'TABUNGAN_SISWA', $journalDesc, $amount, '2-1201', 'Liabilitas Titipan Tabungan Siswa Berkurang', $cashAccountCode, 'Kas Berkurang untuk Penarikan Siswa', $createdBy);
        }

        return ['status' => true, 'receipt_number' => $receiptNumber, 'balance' => $newBalance, 'message' => 'Transaksi tabungan (' . $type . ' ' . rupiah($amount) . ') berhasil dicatat dan dijurnal.'];
    }

    public function get_savings_mutations($studentId) {
        $tabungan = $this->db->get_where('tabungan_siswa', ['student_id' => (int)$studentId])->row_array();
        if (!$tabungan) return [];

        $this->db->where('savings_id', $tabungan['id']);
        $this->db->order_by('transaction_date', 'DESC');
        $this->db->order_by('id', 'DESC');
        return $this->db->get('tabungan_mutasi')->result_array();
    }

    // ==========================================
    // 5. ANGGARAN RKAS (8 SNP) & BELANJA BOS
    // ==========================================
    public function get_rkas_budgets($fiscalYear = '2026/2027') {
        $this->db->where('fiscal_year', $fiscalYear);
        $this->db->order_by('snp_code', 'ASC');
        return $this->db->get('rkas_anggaran')->result_array();
    }

    public function belanja_rkas($budgetId, $cashAccountCode, $amount, $recipient, $description, $createdBy) {
        $budget = $this->db->get_where('rkas_anggaran', ['id' => (int)$budgetId])->row_array();
        if (!$budget) {
            return ['status' => false, 'message' => 'Mata anggaran RKAS tidak ditemukan!'];
        }
        if ($amount > $budget['remaining_amount']) {
            return ['status' => false, 'message' => 'Realisasi belanja melebihi sisa pagu anggaran (' . rupiah($budget['remaining_amount']) . ')!'];
        }

        $kas = $this->db->get_where('rekening_kas', ['code' => $cashAccountCode])->row_array();
        if (!$kas || $kas['balance'] < $amount) {
            return ['status' => false, 'message' => 'Saldo rekening penampung tidak mencukupi untuk pembayaran belanja ini!'];
        }

        $newRealized  = (float)$budget['realized_amount'] + (float)$amount;
        $newRemaining = (float)$budget['allocated_amount'] - $newRealized;
        $this->db->where('id', (int)$budgetId)->update('rkas_anggaran', [
            'realized_amount'  => $newRealized,
            'remaining_amount' => $newRemaining,
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        $expenseNumber = 'SPJ-BOS/' . date('Y/m/') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $this->db->insert('rkas_belanja', [
            'expense_number'    => $expenseNumber,
            'budget_id'         => (int)$budgetId,
            'cash_account_code' => $cashAccountCode,
            'expense_date'      => date('Y-m-d'),
            'amount'            => $amount,
            'recipient'         => $recipient,
            'description'       => $description,
            'created_by'        => $createdBy,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);
        $expenseId = $this->db->insert_id();

        $this->adjust_cash_balance($cashAccountCode, -$amount);
        $this->M_General->update_kas('kas_keluar', $amount);

        $expenseAccountCode = '5-1101';
        if (strpos($budget['snp_code'], 'SNP-06') !== false) {
            $expenseAccountCode = '5-1201';
        } elseif (strpos($budget['snp_code'], 'SNP-05') !== false) {
            $expenseAccountCode = '5-1301';
        }

        $entryNumber = 'JUR-BOS-' . date('Ymd') . '-' . $expenseId;
        $this->sync_journal(
            'BELANJA_BOS',
            $expenseId,
            $entryNumber,
            date('Y-m-d'),
            'BOS',
            "Belanja SPJ BOS: {$budget['activity_name']} (Penerima: $recipient)",
            $amount,
            $expenseAccountCode,
            'Beban Realisasi Belanja RKAS',
            $cashAccountCode,
            'Pengeluaran Rekening Dana BOS',
            $createdBy
        );

        return ['status' => true, 'expense_number' => $expenseNumber, 'message' => 'Belanja RKAS & SPJ Dana BOS berhasil dibukukan.'];
    }

    public function get_rkas_expenses() {
        $this->db->select('b.*, a.activity_name, a.snp_name, rk.name as bank_name');
        $this->db->from('rkas_belanja b');
        $this->db->join('rkas_anggaran a', 'a.id = b.budget_id');
        $this->db->join('rekening_kas rk', 'rk.code = b.cash_account_code', 'left');
        $this->db->order_by('b.expense_date', 'DESC');
        return $this->db->get()->result_array();
    }

    // ==========================================
    // 6. LAPORAN KEUANGAN NONLABA ISAK 35
    // ==========================================
    public function get_neraca_isak35() {
        $rowKas = $this->db->get_where('rekening_kas', ['code' => '1-1101'])->row();
        $rowSpp = $this->db->get_where('rekening_kas', ['code' => '1-1201'])->row();
        $rowBos = $this->db->get_where('rekening_kas', ['code' => '1-1202'])->row();

        $kasTunai = (float) ($rowKas ? $rowKas->balance : 0.00);
        $bankSpp  = (float) ($rowSpp ? $rowSpp->balance : 0.00);
        $bankBos  = (float) ($rowBos ? $rowBos->balance : 0.00);

        // Piutang SPP (Tagihan UNPAID & PARTIAL)
        $tagihan  = (float) ($this->db->select_sum('net_amount')->where_in('status', ['UNPAID', 'PARTIAL'])->get('tagihan_siswa')->row()->net_amount ?: 0.00);
        $terbayar = (float) ($this->db->select_sum('paid_amount')->where_in('status', ['UNPAID', 'PARTIAL'])->get('tagihan_siswa')->row()->paid_amount ?: 0.00);
        $piutangSpp = $tagihan - $terbayar;

        $totalAsetLancar = $kasTunai + $bankSpp + $bankBos + $piutangSpp;

        // ASET TETAP (Peralatan Lab & Sarpras SMK)
        $asetTetapVal = 100000000.00;
        $totalAset = $totalAsetLancar + $asetTetapVal;

        // LIABILITAS (Titipan Tabungan Siswa - ISAK 35)
        $titipanTabungan = (float) ($this->db->select_sum('balance')->get('tabungan_siswa')->row()->balance ?: 0.00);
        $utangBiaya = 0.00;
        $totalLiabilitas = $titipanTabungan + $utangBiaya;

        // ASET NETO (ISAK 35: Dengan Pembatasan BOS vs Tanpa Pembatasan Yayasan)
        $asetNetoBos = $bankBos;
        $asetNetoYayasan = $totalAset - $totalLiabilitas - $asetNetoBos;
        $totalAsetNeto = $asetNetoYayasan + $asetNetoBos;

        $totalLiabilitasDanAsetNeto = $totalLiabilitas + $totalAsetNeto;

        return [
            // Struktur nested (digunakan v_Laporan_Isak.php)
            'aset_lancar' => [
                'kas_tunai'   => $kasTunai,
                'bank_spp'    => $bankSpp,
                'bank_bos'    => $bankBos,
                'piutang_spp' => $piutangSpp,
                'total'       => $totalAsetLancar,
            ],
            'aset_tetap_detail' => [
                'peralatan_lab' => $asetTetapVal,
                'total'         => $asetTetapVal,
            ],
            'liabilitas' => [
                'titipan_tabungan' => $titipanTabungan,
                'utang_biaya'      => $utangBiaya,
                'total'            => $totalLiabilitas,
            ],
            'aset_neto' => [
                'tanpa_pembatasan'  => $asetNetoYayasan,
                'dengan_pembatasan' => $asetNetoBos,
                'total'             => $totalAsetNeto,
            ],
            'total_liabilitas_neto' => $totalLiabilitasDanAsetNeto,

            // Struktur flat (backward compatibility untuk v_Neraca.php)
            'kas_tunai'         => $kasTunai,
            'bank_spp'          => $bankSpp,
            'bank_bos'          => $bankBos,
            'piutang_spp'       => $piutangSpp,
            'total_lancar'      => $totalAsetLancar,
            'aset_tetap'        => $asetTetapVal,
            'total_aset'        => $totalAset,
            'tabungan_siswa'    => $titipanTabungan,
            'utang_biaya'       => $utangBiaya,
            'total_liabilitas'  => $totalLiabilitas,
            'aset_neto_yayasan' => $asetNetoYayasan,
            'aset_neto_bos'     => $asetNetoBos,
            'total_aset_neto'   => $totalAsetNeto,
            'total_pasiva'      => $totalLiabilitasDanAsetNeto,
        ];
    }

    public function get_aktivitas_isak35() {
        // PENDAPATAN SEKOLAH
        $pendSpp = (float) ($this->db->select_sum('amount')->get('pembayaran_sekolah')->row()->amount ?: 0.00);
        $pendPendaftaran = (float) ($this->db->select_sum('nominal')->get('pendaftaran')->row()->nominal ?: 0.00);

        $bosLainnya = (float) ($this->db->select_sum('nominal')->where('jenis', 'Dana BOS')->get('lainnya')->row()->nominal ?: 0.00);
        $rkasAlloc  = (float) ($this->db->select_sum('allocated_amount')->get('rkas_anggaran')->row()->allocated_amount ?: 0.00);
        $pendBos    = ($bosLainnya > 0) ? $bosLainnya : $rkasAlloc;

        $pendLainnyaNonBos = (float) ($this->db->select_sum('nominal')->where('jenis !=', 'Dana BOS')->get('lainnya')->row()->nominal ?: 0.00);

        $totalPendapatan = $pendSpp + $pendPendaftaran + $pendLainnyaNonBos + $pendBos;

        // BEBAN OPERASIONAL & PENGELUARAN
        $bebanBos = (float) ($this->db->select_sum('realized_amount')->get('rkas_anggaran')->row()->realized_amount ?: 0.00);
        $gajiRow = $this->db->query("SELECT COALESCE(SUM(CAST(jam AS DECIMAL(15,2)) * nominal), 0) AS total_gaji FROM gaji")->row();
        $bebanHonor = (float) ($gajiRow ? $gajiRow->total_gaji : 0.00);
        $bebanLainnya = (float) ($this->db->select_sum('nominal')->get('pengeluaran')->row()->nominal ?: 0.00);

        $totalBeban = $bebanBos + $bebanHonor + $bebanLainnya;
        $surplusDefisit = $totalPendapatan - $totalBeban;

        return [
            'pendapatan_spp'         => $pendSpp,
            'pendapatan_pendaftaran' => $pendPendaftaran,
            'pendapatan_lainnya'     => $pendLainnyaNonBos,
            'pendapatan_bos'         => $pendBos,
            'total_pendapatan'       => $totalPendapatan,
            'beban_bos'              => $bebanBos,
            'beban_honor'            => $bebanHonor,
            'beban_lainnya'          => $bebanLainnya,
            'total_beban'            => $totalBeban,
            'surplus_defisit'        => $surplusDefisit,
        ];
    }

    public function get_bku($fundSource = 'SEMUA') {
        $this->db->select('j.*, jd.account_code, jd.debit, jd.credit, jd.note as detail_note, ca.name as account_name');
        $this->db->from('jurnal_umum j');
        $this->db->join('jurnal_detail jd', 'jd.journal_id = j.id');
        $this->db->join('coa_akun ca', 'ca.code = jd.account_code', 'left');

        if ($fundSource === 'DANA_BOS' || $fundSource === 'BOS') {
            $this->db->where('j.fund_source', 'BOS');
        } elseif ($fundSource === 'YAYASAN_SPP') {
            $this->db->where('j.fund_source', 'YAYASAN_SPP');
        } elseif ($fundSource === 'TABUNGAN_SISWA') {
            $this->db->where('j.fund_source', 'TABUNGAN_SISWA');
        }

        $this->db->order_by('j.transaction_date', 'DESC');
        $this->db->order_by('j.id', 'DESC');
        $this->db->order_by('jd.id', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_arrears() {
        $this->db->select('t.*, s.name as student_name, s.nis, s.nisn, s.wali, s.parent_email, s.major_code, j.name as major_name, k.nama as class_name');
        $this->db->from('tagihan_siswa t');
        $this->db->join('siswa s', 's.id = t.student_id');
        $this->db->join('jurusan j', 'j.code = s.major_code', 'left');
        $this->db->join('kelas k', 'k.id = s.kelas', 'left');
        $this->db->where_in('t.status', ['UNPAID', 'PARTIAL']);
        $this->db->order_by('t.due_date', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_journals() {
        $journals = $this->db->order_by('transaction_date', 'DESC')->order_by('id', 'DESC')->get('jurnal_umum')->result_array();
        foreach ($journals as &$j) {
            $this->db->select('jd.*, ca.name as account_name');
            $this->db->from('jurnal_detail jd');
            $this->db->join('coa_akun ca', 'ca.code = jd.account_code', 'left');
            $this->db->where('jd.journal_id', $j['id']);
            $this->db->order_by('jd.id', 'ASC');
            $j['details'] = $this->db->get()->result_array();
        }
        return $journals;
    }
}

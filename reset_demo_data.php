<?php
/**
 * Script Reset & Seed Data Demo Bersih (2 Dummy per Entitas)
 * Sistem Informasi Keuangan & Akuntansi Sekolah - SMK DUMMY KIPE
 *
 * Jalankan: php reset_demo_data.php
 */

date_default_timezone_set('Asia/Jakarta');

$host = getenv('DB_HOSTNAME') ?: 'localhost';
$user = getenv('DB_USERNAME') ?: 'root';
$pass = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '';
$db   = getenv('DB_DATABASE') ?: 'si_keuangan';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
    die("Koneksi database gagal: " . $mysqli->connect_error . "\n");
}
$mysqli->set_charset('utf8mb4');

echo "==============================================================\n";
echo " RESET & SEED DATABASE DEMO BERSIH (2 DATA DUMMY PER ENTITAS)\n";
echo "==============================================================\n";

$mysqli->query("SET FOREIGN_KEY_CHECKS = 0");

// 1. Bersihkan seluruh tabel transaksi & master (kecuali coa_akun & pembayaran yang kita atur rapi)
$truncateTables = [
    'catering', 'snack', 'spp', 'ujian', 'tanggal',
    'jurnal_detail', 'jurnal_umum',
    'tabungan_mutasi', 'tabungan_siswa',
    'pembayaran_sekolah', 'tagihan_siswa',
    'rkas_belanja', 'rkas_anggaran',
    'pendaftaran', 'temp',
    'lainnya', 'pengeluaran', 'gaji',
    'laporan', 'siswa', 'kelas', 'guru', 'jurusan',
    'rekening_kas', 'tahun_ajaran', 'users'
];

foreach ($truncateTables as $tbl) {
    if ($mysqli->query("TRUNCATE TABLE `$tbl`")) {
        echo "  [CLEAN] Tabel `$tbl` dibersihkan.\n";
    } else {
        echo "  [WARN]  Gagal truncate `$tbl`: " . $mysqli->error . "\n";
    }
}

$mysqli->query("SET FOREIGN_KEY_CHECKS = 1");

// Helper execute prepared query
function exec_sql($mysqli, $sql, $types = '', $params = []) {
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        die("SQL Prepare Error: " . $mysqli->error . "\nQuery: $sql\n");
    }
    if ($types && $params) {
        $stmt->bind_param($types, ...$params);
    }
    if (!$stmt->execute()) {
        die("SQL Execute Error: " . $stmt->error . "\nQuery: $sql\n");
    }
    $id = $mysqli->insert_id;
    $stmt->close();
    return $id;
}

// Pastikan COA Akun lengkap
$coaDefaults = [
    ['1-1101', 'Kas Tunai Bendahara', 'ASET', 'DEBIT'],
    ['1-1201', 'Bank Operasional SPP & Yayasan', 'ASET', 'DEBIT'],
    ['1-1202', 'Bank Penampung Dana BOS Reguler', 'ASET', 'DEBIT'],
    ['1-1301', 'Piutang SPP & Biaya Sekolah Siswa', 'ASET', 'DEBIT'],
    ['1-1501', 'Peralatan & Laboratorium Komputer SMK', 'ASET', 'DEBIT'],
    ['2-1101', 'Utang Operasional & Belanja Barang', 'LIABILITAS', 'KREDIT'],
    ['2-1201', 'Liabilitas Titipan Tabungan Siswa', 'LIABILITAS', 'KREDIT'],
    ['3-1101', 'Aset Neto Tanpa Pembatasan (Yayasan/SPP)', 'ASET_NETO', 'KREDIT'],
    ['3-1201', 'Aset Neto Dengan Pembatasan (Dana BOS Pemerintah)', 'ASET_NETO', 'KREDIT'],
    ['4-1101', 'Pendapatan SPP Bulanan Siswa', 'PENDAPATAN', 'KREDIT'],
    ['4-1201', 'Pendapatan Biaya Praktik Kejuruan SMK', 'PENDAPATAN', 'KREDIT'],
    ['4-1301', 'Pendapatan Pendaftaran / Uang Pangkal', 'PENDAPATAN', 'KREDIT'],
    ['4-2101', 'Pendapatan Dana BOS Reguler Pemerintah', 'PENDAPATAN', 'KREDIT'],
    ['4-3101', 'Pendapatan Kas Masuk Lainnya / Non-BOS', 'PENDAPATAN', 'KREDIT'],
    ['5-1101', 'Beban Praktik Kejuruan & Workshop SMK', 'BEBAN', 'DEBIT'],
    ['5-1201', 'Beban Pemeliharaan Sarpras & Komputer', 'BEBAN', 'DEBIT'],
    ['5-1301', 'Beban Honor & Gaji Pendidik / Tenaga Kependidikan', 'BEBAN', 'DEBIT'],
    ['5-1401', 'Beban Kegiatan Pembelajaran & Ekstrakurikuler', 'BEBAN', 'DEBIT'],
    ['5-1501', 'Beban Administrasi Bank & Operasional Kantor', 'BEBAN', 'DEBIT'],
];
foreach ($coaDefaults as $coa) {
    exec_sql(
        $mysqli,
        "INSERT IGNORE INTO coa_akun (code, name, category, normal_balance, is_active) VALUES (?, ?, ?, ?, 1)",
        "ssss",
        $coa
    );
}

// 2. Tahun Ajaran (2 records)
exec_sql($mysqli, "INSERT INTO tahun_ajaran (id, year, semester, is_active, created_at) VALUES (1, '2026/2027', 'Ganjil', 1, NOW()), (2, '2026/2027', 'Genap', 0, NOW())");
echo "  [SEED]  tahun_ajaran: 2 data.\n";

// 3. Jurusan (2 records)
exec_sql($mysqli, "INSERT INTO jurusan (id, code, name, head_teacher, monthly_spp, practice_fee, description, created_at) VALUES
(1, 'RPL', 'Rekayasa Perangkat Lunak', 'Bpk. Budi Santoso, S.Pd', 350000.00, 150000.00, 'Kompetensi Keahlian Pemrograman Web, Mobile, dan Basis Data', NOW()),
(2, 'AKL', 'Akuntansi dan Keuangan Lembaga', 'Ibu Ratna Dewi, S.E', 300000.00, 100000.00, 'Kompetensi Keahlian Pembukuan, Komputer Akuntansi, dan Perpajakan', NOW())");
echo "  [SEED]  jurusan: 2 data (RPL, AKL).\n";

// 4. Users (4 Peran Resmi: 1 Admin TU, 1 Bendahara, 1 Kepala Sekolah, 2 Wali Murid)
$pwdHash = password_hash('password', PASSWORD_DEFAULT);
$usersData = [
    [101, 'admin@smkn1akuntansi.sch.id', $pwdHash, 'local', null, 'Bpk. Bambang Irawan, S.Kom', 1, '1', 'user.png'],
    [102, 'bendahara@smkn1akuntansi.sch.id', $pwdHash, 'local', null, 'Ibu Siti Rahmawati, S.E', 2, '1', 'user.png'],
    [103, 'kepsek@smkn1akuntansi.sch.id', $pwdHash, 'local', null, 'Drs. H. Ahmad Fauzi, M.Pd', 3, '1', 'user.png'],
    [104, 'wali.rizky@gmail.com', $pwdHash, 'local', 'wali.rizky@gmail.com', 'Bpk. Hendra Pratama', 4, '1', 'user.png'],
    [105, 'wali.aulia@gmail.com', $pwdHash, 'local', 'wali.aulia@gmail.com', 'Ibu Dewi Lestari', 4, '1', 'user.png'],
];
foreach ($usersData as $u) {
    exec_sql(
        $mysqli,
        "INSERT INTO users (id, email, password, auth_provider, parent_email, name, role, active, gambar, created_on) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
        "isssssiss",
        $u
    );
}
echo "  [SEED]  users: 5 akun (Admin TU, Bendahara, Kepala Sekolah, 2 Wali Murid; password: 'password').\n";

// 5. Guru (2 Dummy Guru sekaligus Wali Kelas)
exec_sql($mysqli, "INSERT INTO guru (id, name, sex, nip, bidang, alamat, status, number) VALUES
(1, 'Bpk. Budi Santoso, S.Pd', 'Pria', '198203152008011', 'Pemrograman Web (RPL)', 'Jl. Merdeka Raya No. 15, Jakarta', 'Aktif', '0812-3456-7801'),
(2, 'Ibu Ratna Dewi, S.E', 'Wanita', '198507222010012', 'Akuntansi Lembaga (AKL)', 'Jl. Pendidikan Baru No. 28, Jakarta', 'Aktif', '0813-9876-5402')");
echo "  [SEED]  guru: 2 data (Guru A: Bpk. Budi Santoso, S.Pd | Guru B: Ibu Ratna Dewi, S.E).\n";

// 6. Kelas (2 Dummy Kelas dengan 2 Wali Kelas)
exec_sql($mysqli, "INSERT INTO kelas (id, nama, wali, keterangan) VALUES
(1, 'X RPL 1', 'Bpk. Budi Santoso, S.Pd', 'Rombel Rekayasa Perangkat Lunak'),
(2, 'X AKL 1', 'Ibu Ratna Dewi, S.E', 'Rombel Akuntansi & Keuangan Lembaga')");
echo "  [SEED]  kelas: 2 data (X RPL 1, X AKL 1).\n";

// 7. Siswa (2 Dummy Siswa terhubung ke 2 Wali Murid)
exec_sql($mysqli, "INSERT INTO siswa (id, name, nis, nisn, major_code, sex, status, wali, parent_email, scholarship_status, discount_percent, user_id, tempat, tanggal, alamat, kelas) VALUES
(1, 'Muhammad Rizky Pratama', '20260001', '0081234501', 'RPL', 'Pria', 'Aktif', 'Bpk. Hendra Pratama', 'wali.rizky@gmail.com', 'REGULER', 0.00, 104, 'Jakarta', '2009-05-14', 'Jl. Pendidikan Kejuruan No. 12, Jakarta', 1),
(2, 'Aulia Salsabila Putri', '20260002', '0081234502', 'AKL', 'Wanita', 'Aktif', 'Ibu Dewi Lestari', 'wali.aulia@gmail.com', 'KIP_SEKOLAH', 50.00, 105, 'Bogor', '2009-08-20', 'Jl. Melati Indah No. 08, Jakarta', 2)");
echo "  [SEED]  siswa: 2 data (Siswa A: Muhammad Rizky Pratama | Siswa B: Aulia Salsabila Putri).\n";

// 8. Rekening Kas (3 Akun Terpisah ISAK 35 - Saldo dihitung akurat dari saldo awal + seluruh mutasi demo)
// Kas Tunai (1-1101): Awal 5.000.000 + SPP Tunai 350.000 + Tabungan Neto 550.000 + Pendaftaran 400.000 + Sewa Kantin 1.500.000 - Pengeluaran Ops 1.200.000 = 6.600.000
// Bank SPP (1-1201): Awal 25.000.000 + SPP Transfer 150.000 - Gaji Guru 3.400.000 = 21.750.000
// Bank BOS (1-1202): BOS Masuk 25.000.000 - Belanja BOS 8.000.000 = 17.000.000
exec_sql($mysqli, "INSERT INTO rekening_kas (id, code, name, bank_name, account_number, fund_type, balance, description, created_at, updated_at) VALUES
(1, '1-1101', 'Kas Tunai Bendahara Sekolah', 'KAS TUNAI', '-', 'TUNAI', 6600000.00, 'Penerimaan harian tunai SPP, Pendaftaran, Kas Lainnya, dan Titipan Tabungan', NOW(), NOW()),
(2, '1-1201', 'Bank Giro Operasional SPP & Yayasan', 'Bank BNI', '0234-5678-901', 'SPP_YAYASAN', 21750000.00, 'Rekening operasional SPP transfer dan pembayaran gaji/honor guru', NOW(), NOW()),
(3, '1-1202', 'Bank Rekening Khusus Dana BOS', 'Bank BJB', '1002-3344-556', 'DANA_BOS', 17000000.00, 'Rekening penyaluran resmi Dana BOS Reguler Kemendikbudristek', NOW(), NOW())");
echo "  [SEED]  rekening_kas: 3 rekening terpisah (Kas Tunai Rp 6.600.000 | Bank SPP Rp 21.750.000 | Bank BOS Rp 17.000.000).\n";

// 9. Tagihan Siswa (2 tagihan per siswa: 1 PAID, 1 UNPAID)
exec_sql($mysqli, "INSERT INTO tagihan_siswa (id, bill_number, student_id, academic_year, bill_type, month, year, title, amount, discount_amount, net_amount, paid_amount, status, due_date, created_at, updated_at) VALUES
(1, 'SPP-202611-0001', 1, '2026/2027', 'SPP', 11, 2026, 'SPP Bulan November 2026', 350000.00, 0.00, 350000.00, 350000.00, 'PAID', '2026-11-10', '2026-11-01 08:00:00', '2026-12-01 09:00:00'),
(2, 'SPP-202612-0001', 1, '2026/2027', 'SPP', 12, 2026, 'SPP Bulan Desember 2026', 350000.00, 0.00, 350000.00, 0.00, 'UNPAID', '2026-12-10', '2026-12-01 08:00:00', '2026-12-01 08:00:00'),
(3, 'SPP-202611-0002', 2, '2026/2027', 'SPP', 11, 2026, 'SPP Bulan November 2026 (Potongan KIP 50%)', 300000.00, 150000.00, 150000.00, 150000.00, 'PAID', '2026-11-10', '2026-11-01 08:00:00', '2026-12-02 10:15:00'),
(4, 'SPP-202612-0002', 2, '2026/2027', 'SPP', 12, 2026, 'SPP Bulan Desember 2026 (Potongan KIP 50%)', 300000.00, 150000.00, 150000.00, 0.00, 'UNPAID', '2026-12-10', '2026-12-01 08:00:00', '2026-12-01 08:00:00')");
echo "  [SEED]  tagihan_siswa: 4 data (2 per siswa: 1 Lunas, 1 Belum Lunas).\n";

// 10. Pembayaran Sekolah (2 Kuitansi Pembayaran SPP di bulan berjalan Desember 2026)
exec_sql($mysqli, "INSERT INTO pembayaran_sekolah (id, receipt_number, bill_id, student_id, cash_account_code, payment_date, amount, payment_method, note, received_by, created_at) VALUES
(1, 'KWT/SMK/2026/12/00001', 1, 1, '1-1101', '2026-12-01', 350000.00, 'TUNAI', 'Pembayaran SPP Bulan November 2026 Lunas', 'Ibu Siti Rahmawati, S.E', '2026-12-01 09:00:00'),
(2, 'KWT/SMK/2026/12/00002', 3, 2, '1-1201', '2026-12-02', 150000.00, 'TRANSFER_BANK', 'Pembayaran SPP Bulan November 2026 (KIP 50%)', 'Ibu Siti Rahmawati, S.E', '2026-12-02 10:15:00')");
echo "  [SEED]  pembayaran_sekolah: 2 data (Total SPP Bulan Ini: Rp 500.000).\n";

// 11. Tabungan Siswa (2 Rekening) & Mutasi (2 transaksi per siswa)
exec_sql($mysqli, "INSERT INTO tabungan_siswa (id, student_id, account_number, balance, status, opened_at, created_at, updated_at) VALUES
(1, 1, 'TAB-SMK-2026-0001', 250000.00, 'AKTIF', '2026-11-10', '2026-11-10 09:00:00', '2026-12-01 11:00:00'),
(2, 2, 'TAB-SMK-2026-0002', 300000.00, 'AKTIF', '2026-11-12', '2026-11-12 09:30:00', '2026-12-02 11:30:00')");

exec_sql($mysqli, "INSERT INTO tabungan_mutasi (id, savings_id, receipt_number, transaction_type, amount, balance_after, cash_account_code, description, transaction_date, created_by) VALUES
(1, 1, 'SETOR-TAB-20261110-001', 'SETOR', 300000.00, 300000.00, '1-1101', 'Setoran awal tabungan siswa', '2026-11-10 09:00:00', 'Ibu Siti Rahmawati, S.E'),
(2, 1, 'TARIK-TAB-20261201-002', 'TARIK', 50000.00, 250000.00, '1-1101', 'Penarikan untuk pembelian alat praktik', '2026-12-01 11:00:00', 'Ibu Siti Rahmawati, S.E'),
(3, 2, 'SETOR-TAB-20261112-003', 'SETOR', 200000.00, 200000.00, '1-1101', 'Setoran awal tabungan siswa', '2026-11-12 09:30:00', 'Ibu Siti Rahmawati, S.E'),
(4, 2, 'SETOR-TAB-20261202-004', 'SETOR', 100000.00, 300000.00, '1-1101', 'Setoran tabungan mingguan siswa', '2026-12-02 11:30:00', 'Ibu Siti Rahmawati, S.E')");
echo "  [SEED]  tabungan_siswa (2 rekening) & tabungan_mutasi (2 transaksi per siswa).\n";

// 12. Pendaftaran PPDB (2 Calon Siswa di temp + 2 Riwayat Pembayaran Pendaftaran)
exec_sql($mysqli, "INSERT INTO temp (id, name, nis, tempat, tanggal, alamat, wali, sex, status, kelas, bayar) VALUES
(1, 'Fajar Nugroho', '20260003', 'Bekasi', '2009-03-18', 'Jl. Harapan Jaya No. 05, Bekasi', 'Bpk. Agus Nugroho', 'Pria', 'Non-Aktif', 0, 0),
(2, 'Nadia Putri Ramadhani', '20260004', 'Depok', '2009-09-25', 'Jl. Margonda Raya No. 42, Depok', 'Ibu Rina Kusuma', 'Wanita', 'Non-Aktif', 0, 1)");

exec_sql($mysqli, "INSERT INTO pendaftaran (id, nominal, time, siswa, tanggal) VALUES
(1, 200000.00, '2026-11-01', 'Muhammad Rizky Pratama', '2026-11-01 10:00:00'),
(2, 200000.00, '2026-12-01', 'Nadia Putri Ramadhani', '2026-12-01 10:30:00')");
echo "  [SEED]  temp (2 calon siswa PPDB) & pendaftaran (2 riwayat bayar pendaftaran).\n";

// 13. Kas Masuk Lainnya (2 Data Bersih)
exec_sql($mysqli, "INSERT INTO lainnya (id, sekarang, time, jenis, keterangan, nominal, tanggal) VALUES
(1, '261115', '2026-11-15', 'Dana BOS', 'Pencairan Dana BOS Reguler Tahap II TA 2026/2027', 25000000.00, '2026-11-15 10:00:00'),
(2, '261201', '2026-12-01', 'Sewa Kantin/Koperasi', 'Penerimaan Sewa Kantin Sekolah Bulan Desember 2026', 1500000.00, '2026-12-01 13:00:00')");
echo "  [SEED]  lainnya: 2 data (Dana BOS Rp 25.000.000 | Sewa Kantin Rp 1.500.000).\n";

// 14. Gaji & Honor Guru (2 Record per Guru: Oktober & November 2026 -> Desember belum dibayar agar siap demo)
exec_sql($mysqli, "INSERT INTO gaji (id, id_guru, periode, jam, nominal, time, tanggal) VALUES
(1, 1, 'Oktober-2026', '20', 40000.00, '2026-10-28', '2026-10-28 14:00:00'),
(2, 1, 'November-2026', '25', 40000.00, '2026-11-28', '2026-11-28 14:00:00'),
(3, 2, 'Oktober-2026', '20', 40000.00, '2026-10-28', '2026-10-28 14:15:00'),
(4, 2, 'November-2026', '20', 40000.00, '2026-11-28', '2026-11-28 14:15:00')");
echo "  [SEED]  gaji: 4 data (2 periode per guru: Oktober & November 2026, total Rp 3.400.000).\n";

// 15. Pengeluaran Operasional (2 Data Bersih)
exec_sql($mysqli, "INSERT INTO pengeluaran (id, nominal, sekarang, time, jenis, keterangan, tanggal) VALUES
(1, 450000.00, '261120', '2026-11-20', 'ATK', 'Pembelian Kertas HVS, Spidol, dan Tinta Printer TU', '2026-11-20 11:00:00'),
(2, 750000.00, '261201', '2026-12-01', 'Operasional', 'Pembayaran Tagihan Listrik PLN & Internet Fiber Sekolah', '2026-12-01 14:30:00')");
echo "  [SEED]  pengeluaran: 2 data (ATK Rp 450.000 | Listrik & Internet Rp 750.000).\n";

// 16. RKAS Anggaran (2 Mata Anggaran SNP Bersih)
exec_sql($mysqli, "INSERT INTO rkas_anggaran (id, fiscal_year, snp_code, snp_name, activity_code, activity_name, fund_source, allocated_amount, realized_amount, remaining_amount, status, created_at, updated_at) VALUES
(1, '2026/2027', 'SNP-03', 'Standar Proses', 'RKAS-03-01', 'Pengadaan Bahan Praktik Lab RPL & Komputer', 'BOS_REGULER', 15000000.00, 5000000.00, 10000000.00, 'DISETUJUI', NOW(), NOW()),
(2, '2026/2027', 'SNP-06', 'Standar Sarana & Prasarana', 'RKAS-06-01', 'Pemeliharaan Ruang Kelas & Jaringan Internet', 'BOS_REGULER', 10000000.00, 3000000.00, 7000000.00, 'DISETUJUI', NOW(), NOW())");
echo "  [SEED]  rkas_anggaran: 2 data (Total Pagu Rp 25.000.000 | Realisasi Rp 8.000.000 | Sisa Rp 17.000.000).\n";

// 17. Jurnal Umum & Jurnal Detail (Double-Entry Berimbang 100% untuk SEMUA transaksi di atas)
function add_journal($mysqli, $entryNo, $date, $refType, $refId, $fundSource, $desc, $amount, $debitCode, $debitNote, $creditCode, $creditNote) {
    $jId = exec_sql(
        $mysqli,
        "INSERT INTO jurnal_umum (entry_number, transaction_date, reference_type, reference_id, fund_source, description, total_amount, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'Ibu Siti Rahmawati, S.E', NOW())",
        "sssissd",
        [$entryNo, $date, $refType, $refId, $fundSource, $desc, $amount]
    );
    exec_sql(
        $mysqli,
        "INSERT INTO jurnal_detail (journal_id, account_code, debit, credit, note) VALUES (?, ?, ?, 0.00, ?)",
        "isds",
        [$jId, $debitCode, $amount, $debitNote]
    );
    exec_sql(
        $mysqli,
        "INSERT INTO jurnal_detail (journal_id, account_code, debit, credit, note) VALUES (?, ?, 0.00, ?, ?)",
        "isds",
        [$jId, $creditCode, $amount, $creditNote]
    );
}

// Gaji Oktober 2026 (2 guru)
add_journal($mysqli, 'JUR-20261028-001', '2026-10-28', 'GAJI_GURU', 1, 'YAYASAN_SPP', 'Pembayaran Honor Guru Bpk. Budi Santoso, S.Pd (Oktober-2026, 20 Jam)', 800000, '5-1301', 'Beban Honor & Gaji Guru', '1-1201', 'Bank Giro Operasional SPP & Yayasan');
add_journal($mysqli, 'JUR-20261028-002', '2026-10-28', 'GAJI_GURU', 3, 'YAYASAN_SPP', 'Pembayaran Honor Guru Ibu Ratna Dewi, S.E (Oktober-2026, 20 Jam)', 800000, '5-1301', 'Beban Honor & Gaji Guru', '1-1201', 'Bank Giro Operasional SPP & Yayasan');

// Pendaftaran Siswa 1
add_journal($mysqli, 'JUR-20261101-001', '2026-11-01', 'PENDAFTARAN', 1, 'YAYASAN_SPP', 'Penerimaan Uang Pendaftaran a.n Muhammad Rizky Pratama', 200000, '1-1101', 'Kas Tunai Bendahara', '4-1301', 'Pendapatan Pendaftaran / PPDB');

// Tabungan Setoran Awal (2 siswa)
add_journal($mysqli, 'JUR-20261110-001', '2026-11-10', 'TABUNGAN_SISWA', 1, 'TABUNGAN_SISWA', 'Setoran Tabungan a.n Muhammad Rizky Pratama', 300000, '1-1101', 'Kas Tunai Bendahara', '2-1201', 'Liabilitas Titipan Tabungan Siswa');
add_journal($mysqli, 'JUR-20261112-001', '2026-11-12', 'TABUNGAN_SISWA', 3, 'TABUNGAN_SISWA', 'Setoran Tabungan a.n Aulia Salsabila Putri', 200000, '1-1101', 'Kas Tunai Bendahara', '2-1201', 'Liabilitas Titipan Tabungan Siswa');

// Dana BOS Masuk (Kas Masuk Lainnya #1)
add_journal($mysqli, 'JUR-20261115-001', '2026-11-15', 'KAS_MASUK_LAINNYA', 1, 'BOS', 'Pencairan Dana BOS Reguler Tahap II TA 2026/2027', 25000000, '1-1202', 'Bank Penampung Dana BOS Reguler', '4-2101', 'Pendapatan Dana BOS Reguler Pemerintah');

// Realisasi Belanja BOS (2 RKAS)
add_journal($mysqli, 'JUR-20261118-001', '2026-11-18', 'BELANJA_BOS', 1, 'BOS', 'Realisasi Belanja BOS: Pengadaan Bahan Praktik Lab RPL & Komputer', 5000000, '5-1101', 'Beban Praktik Kejuruan & Workshop SMK', '1-1202', 'Bank Penampung Dana BOS Reguler');
add_journal($mysqli, 'JUR-20261125-001', '2026-11-25', 'BELANJA_BOS', 2, 'BOS', 'Realisasi Belanja BOS: Pemeliharaan Ruang Kelas & Jaringan Internet', 3000000, '5-1201', 'Beban Pemeliharaan Sarpras & Komputer', '1-1202', 'Bank Penampung Dana BOS Reguler');

// Pengeluaran Operasional #1
add_journal($mysqli, 'JUR-20261120-001', '2026-11-20', 'PENGELUARAN_OPS', 1, 'YAYASAN_SPP', 'Pengeluaran ATK: Pembelian Kertas HVS, Spidol, dan Tinta Printer TU', 450000, '5-1501', 'Beban Administrasi & Operasional Kantor', '1-1101', 'Kas Tunai Bendahara');

// Gaji November 2026 (2 guru)
add_journal($mysqli, 'JUR-20261128-001', '2026-11-28', 'GAJI_GURU', 2, 'YAYASAN_SPP', 'Pembayaran Honor Guru Bpk. Budi Santoso, S.Pd (November-2026, 25 Jam)', 1000000, '5-1301', 'Beban Honor & Gaji Guru', '1-1201', 'Bank Giro Operasional SPP & Yayasan');
add_journal($mysqli, 'JUR-20261128-002', '2026-11-28', 'GAJI_GURU', 4, 'YAYASAN_SPP', 'Pembayaran Honor Guru Ibu Ratna Dewi, S.E (November-2026, 20 Jam)', 800000, '5-1301', 'Beban Honor & Gaji Guru', '1-1201', 'Bank Giro Operasional SPP & Yayasan');

// Transaksi Desember 2026
add_journal($mysqli, 'JUR-20261201-001', '2026-12-01', 'PEMBAYARAN_SPP', 1, 'YAYASAN_SPP', 'Penerimaan SPP Bulan November 2026 a.n Muhammad Rizky Pratama (KWT/SMK/2026/12/00001)', 350000, '1-1101', 'Kas Tunai Bendahara', '4-1101', 'Pendapatan SPP Bulanan Siswa');
add_journal($mysqli, 'JUR-20261201-002', '2026-12-01', 'PENDAFTARAN', 2, 'YAYASAN_SPP', 'Penerimaan Uang Pendaftaran a.n Nadia Putri Ramadhani', 200000, '1-1101', 'Kas Tunai Bendahara', '4-1301', 'Pendapatan Pendaftaran / PPDB');
add_journal($mysqli, 'JUR-20261201-003', '2026-12-01', 'TABUNGAN_SISWA', 2, 'TABUNGAN_SISWA', 'Penarikan Tabungan a.n Muhammad Rizky Pratama', 50000, '2-1201', 'Liabilitas Titipan Tabungan Siswa Berkurang', '1-1101', 'Kas Tunai Bendahara');
add_journal($mysqli, 'JUR-20261201-004', '2026-12-01', 'KAS_MASUK_LAINNYA', 2, 'YAYASAN_SPP', 'Sewa Kantin/Koperasi: Penerimaan Sewa Kantin Sekolah Bulan Desember 2026', 1500000, '1-1101', 'Kas Tunai Bendahara', '4-3101', 'Pendapatan Kas Masuk Lainnya / Non-BOS');
add_journal($mysqli, 'JUR-20261201-005', '2026-12-01', 'PENGELUARAN_OPS', 2, 'YAYASAN_SPP', 'Pengeluaran Operasional: Pembayaran Tagihan Listrik PLN & Internet Fiber Sekolah', 750000, '5-1501', 'Beban Administrasi & Operasional Kantor', '1-1101', 'Kas Tunai Bendahara');
add_journal($mysqli, 'JUR-20261202-001', '2026-12-02', 'PEMBAYARAN_SPP', 2, 'YAYASAN_SPP', 'Penerimaan SPP Bulan November 2026 a.n Aulia Salsabila Putri (KWT/SMK/2026/12/00002)', 150000, '1-1201', 'Bank Giro Operasional SPP & Yayasan', '4-1101', 'Pendapatan SPP Bulanan Siswa');
add_journal($mysqli, 'JUR-20261202-002', '2026-12-02', 'TABUNGAN_SISWA', 4, 'TABUNGAN_SISWA', 'Setoran Tabungan a.n Aulia Salsabila Putri', 100000, '1-1101', 'Kas Tunai Bendahara', '2-1201', 'Liabilitas Titipan Tabungan Siswa');

echo "  [SEED]  jurnal_umum & jurnal_detail: 18 entri jurnal Double-Entry berimbang (SUM Debit == SUM Kredit).\n";

// 18. Laporan Kas Harian (tabel legacy laporan - 1 baris hari ini agar update_kas() berjalan mulus)
$today = date('Y-m-d');
exec_sql($mysqli, "INSERT INTO laporan (saldo_awal, kas_masuk, kas_keluar, tanggal) VALUES ('45350000', '0', '0', ?)", "s", [$today]);
echo "  [SEED]  laporan: 1 baris rekap harian aktif ($today).\n";

// Verifikasi keseimbangan Jurnal Double-Entry
$bal = $mysqli->query("SELECT SUM(debit) AS d, SUM(credit) AS k FROM jurnal_detail")->fetch_assoc();
echo "\n==============================================================\n";
echo " VERIFIKASI INTEGRITAS DOUBLE-ENTRY:\n";
echo "   Total Debit  : Rp " . number_format($bal['d'], 0, ',', '.') . "\n";
echo "   Total Kredit : Rp " . number_format($bal['k'], 0, ',', '.') . "\n";
echo "   Selisih      : Rp " . number_format(abs($bal['d'] - $bal['k']), 0, ',', '.') . (($bal['d'] == $bal['k']) ? " [SEIMBANG!]\n" : " [TIDAK SEIMBANG!]\n");
echo "==============================================================\n";
echo "SELESAI! Database siap digunakan untuk demo.\n";

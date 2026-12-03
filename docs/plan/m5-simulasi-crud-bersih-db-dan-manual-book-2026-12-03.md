# Milestone 5: Simulasi Full CRUD, Perbaikan Bug UI/Backend, Pembersihan Database 2-Dummy, dan Manual Book A4 PDF

- **Tanggal:** 03 Desember 2026
- **Proyek:** Sistem Informasi Keuangan & Akuntansi Sekolah — **SMK DUMMY KIPE** (`Simple_Akuntansi_Sekolah`)
- **Status:** Selesai & Terverifikasi 100% Siap Demo

---

## 1. Ringkasan Eksekutif
Seluruh fitur CRUD, modal interaktif, sinkronisasi pembukuan Double-Entry ISAK 35, kontrol hak akses 4 peran (RBAC & Anti-IDOR), dan tata letak antarmuka telah diaudit, diperbaiki, dan diuji end-to-end. Database juga telah dibersihkan menjadi tepat **2 data dummy rapi per entitas** lengkap dengan skrip reset instan (`reset_demo_data.php`), serta disusun **Buku Panduan Pengguna (Manual Book) Format A4 PDF (25 halaman, 24 tangkapan layar asli)**.

---

## 2. Daftar Perbaikan Utama (Backend, Modal, UI & Akuntansi)

### A. Akar Masalah Kritis yang Ditemukan & Diselesaikan
1. **UTF-8 BOM pada `application/config/database.php`**:
   - 3 byte BOM (`\xEF\xBB\xBF`) menempel pada setiap respons JSON sehingga mematahkan `JSON.parse()` di seluruh modal AJAX/DataTables (`Lainnya`, `Kelas`, `Guru`, `Gaji`, `Pengeluaran`). BOM dibersihkan menyeluruh.
2. **Halaman `School_finance/laporan_isak` (Rekap ISAK 35 — 4 Tab)**:
   - Diperbaiki ketidakcocokan *array key* antara `M_School_Finance::get_neraca_isak35()` dan view `v_Laporan_Isak.php` (kini menyediakan struktur *nested* dan *flat* lengkap).
   - Diperbaiki rumus beban honor guru pada `get_aktivitas_isak35()` agar menghitung `SUM(jam * nominal)` dan menggabungkan 4 sumber pendapatan (SPP, PPDB, Kas Lainnya Non-BOS, Dana BOS).
   - Ditambahkan filter sumber dana pada Tab 3 (BKU) serta diperbaiki Tab 4 (Jurnal Double-Entry) dari tabel *colspan* rusak menjadi DataTables datar dengan banner verifikasi `Status: SEIMBANG (DIFF = Rp 0)`.
3. **Halaman `Lainnya` (Kas Masuk Lainnya)**:
   - Dihapus inisialisasi ganda DataTables (`class="tabel"` + `#list-data`).
   - Diperbaiki tombol Hapus dari sintaks lama SweetAlert1 ke SweetAlert2 `.then()`.
   - Ditambahkan sinkronisasi otomatis ke `rekening_kas` (`1-1202` Bank BOS untuk Dana BOS; `1-1101` Kas Tunai untuk Non-BOS) dan `jurnal_umum` pada setiap Create, Edit, dan Delete, plus RBAC *write-guard* (`Admin TU` & `Bendahara`).
4. **Halaman `Pendaftaran` (PPDB)**:
   - Diperbaiki modal **Ubah Calon Siswa** yang sebelumnya mati (`#ubah-data` tidak ada) menjadi `#modal-ubah-pendaftar` yang berfungsi penuh.
   - Diperbaiki `<form>` bersarang, ditambahkan pilihan Jurusan saat klik **Masukkan Kelas**, ditambahkan sinkronisasi pembayaran PPDB ke `rekening_kas (1-1101)` & `jurnal_umum (4-1301)`, serta ditambahkan tabel Riwayat Penerimaan Pendaftaran.
5. **Halaman `Pengeluaran` & `Gaji`**:
   - `Pengeluaran` dirombak ke daftar nota individual DataTables lengkap dengan Tambah/Edit/Hapus dan sinkronisasi saldo `1-1101` + `jurnal_umum`.
   - `Gaji` diperbaiki pemanggilan method `GetGaji` → `getGaji`, perlindungan SQLi, sinkronisasi `1-1201` + `jurnal_umum`, serta tombol Hapus riwayat gaji yang membalik saldo kas & jurnal secara otomatis.
6. **Master Data (`Siswa`, `Kelas`, `Guru`, `Pengguna`) & SPP/Kuitansi**:
   - Ditambahkan modal Edit & Hapus penuh pada `Siswa`, tombol Hapus dengan guard integritas pada `Kelas` & `Guru`, perbaikan gender dropdown edit `Guru`, perbaikan `Tagihan Manual` & tombol `Kuitansi` langsung di `v_Tagihan.php`, fungsi `terbilang_rupiah()` di `v_Kuitansi.php`, serta Riwayat Mutasi Tabungan di `v_Portal_Wali.php`.
7. **Perbaikan UI Global & Keamanan**:
   - Diperbaiki pseudo-element AdminLTE `.box-header:before/.box-header:after` agar tombol header tidak terdorong keluar layar, ditambahkan `white-space: nowrap` pada angka/tombol aksi, ditambahkan proteksi Role 4 dan Anti-IDOR pada `kuitansi()`, serta tombol Demo Cepat 1-Klik untuk semua 5 akun di halaman Login.

---

## 3. Hasil Pengujian End-to-End & Audit Keamanan

| Jenis Pengujian | Cakupan | Hasil |
| :--- | :--- | :---: |
| PHP Syntax Lint (`php -l`) | Seluruh 35 file PHP yang diubah | **35 / 35 PASS (0 Error)** |
| Live HTTP E2E CRUD + RBAC + IDOR (`test_full_crud_e2e.php`) | Create/Edit/Delete di Siswa, Kelas, Guru, Pengguna, Tagihan SPP, Bayar & Kuitansi, Tabungan Setor/Tarik, PPDB, Kas Lainnya, Gaji, Pengeluaran; uji 403 Kepala Sekolah & Bendahara; uji Anti-IDOR Wali Murid | **76 / 76 PASS (0 Fail)** |
| Live Headless Chrome Modal & UI QA (`verify_and_capture.mjs`) | Login 5 akun, navigasi seluruh halaman & 4 tab ISAK, buka-tutup 21 modal interaktif | **21 / 21 Modal PASS, 0 Console Error, 0 Unexpected Alert** |
| Integritas Jurnal Double-Entry | `SUM(debit)` vs `SUM(credit)` pada `jurnal_detail` | **Rp 40.650.000 == Rp 40.650.000 (DIFF = Rp 0)** |
| Keseimbangan Neraca ISAK 35 | Total Aset vs (Liabilitas + Aset Neto) | **Rp 145.850.000 == Rp 145.850.000 (SEIMBANG)** |

---

## 4. Pembersihan Database (2 Data Dummy Bersih Per Entitas)
Skrip reset otomatis tersimpan di `reset_demo_data.php`. Menjalankan `C:\xampp_phpversi_8.2.12\php\php.exe reset_demo_data.php` akan memulihkan seluruh tabel ke kondisi demo bersih:
- **Jurusan (2):** RPL, AKL
- **Guru / Wali Kelas (2):** Bpk. Budi Santoso, S.Pd (Guru A) & Ibu Ratna Dewi, S.E (Guru B)
- **Kelas (2):** X RPL 1 & X AKL 1
- **Siswa & Wali Murid (2):** Muhammad Rizky Pratama (Reguler, `wali.rizky@gmail.com`) & Aulia Salsabila Putri (KIP Diskon 50%, `wali.aulia@gmail.com`)
- **Tagihan SPP (2 per siswa):** Nov 2026 (LUNAS) & Des 2026 (BELUM LUNAS)
- **Tabungan Siswa (2 rekening, 2 mutasi/siswa):** Rizky Rp 250.000 & Aulia Rp 300.000 (Total Liabilitas Rp 550.000)
- **PPDB (2 calon siswa):** Fajar Nugroho (Belum Bayar) & Nadia Putri Ramadhani (Lunas, siap Masukkan Kelas)
- **Kas Masuk Lainnya (2):** Dana BOS Rp 25.000.000 & Sewa Kantin Rp 1.500.000
- **Gaji Guru (2 periode/guru):** Okt & Nov 2026 (Des 2026 siap didemokan)
- **Pengeluaran Operasional (2):** ATK Rp 450.000 & Listrik/Internet Rp 750.000
- **RKAS (2 program):** SNP-03 & SNP-06

---

## 5. Deliverable Manual Book A4 PDF
- **Lokasi File:** `docs/Manual_Book_Sistem_Keuangan_SMK_DUMMY_KIPE.pdf`
- **Spesifikasi:** 25 halaman A4 potret siap cetak, 24 tangkapan layar resolusi tinggi, daftar isi bernomor halaman akurat, diagram alur keterkaitan fitur (SVG), kamus istilah bahasa awam, matriks RBAC 4 peran, tabel peta dampak fitur, panduan per peran, daftar lengkap data dummy, dan Cheat Sheet Skenario Demo 10 Menit.


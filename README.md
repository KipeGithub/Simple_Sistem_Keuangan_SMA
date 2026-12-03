# Sistem Informasi Keuangan & Pembukuan Akuntansi SMA/SMK (SMK DUMMY KIPE)

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://www.php.net/)
[![CodeIgniter](https://img.shields.io/badge/Framework-CodeIgniter%203-red.svg)](https://codeigniter.com/)
[![Database](https://img.shields.io/badge/Database-MySQL-orange.svg)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Portfolio](https://img.shields.io/badge/Portfolio-Kipe-informational.svg)](https://kipe-portfolio.vercel.app/)

Sistem Informasi Manajemen Keuangan dan Pembukuan Akuntansi Sekolah Menengah Atas / Kejuruan (**SMK DUMMY KIPE**). Dibangun berbasis web menggunakan **PHP 8.2+** dan **CodeIgniter 3**, mengadopsi standar tata kelola keuangan sekolah dan prinsip akuntansi entitas nonlaba (**ISAK 35**) dengan pencatatan **Double-Entry Bookkeeping** otomatis pada seluruh modul kas masuk dan kas keluar.

---

## 🔑 Akun Demo (Default Credentials)

Seluruh akun demo menggunakan kata sandi seragam **`password`** (tersedia juga tombol 1-klik di halaman Login):

| Peran Pengguna | Nama Pengguna | Email Login | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- | :--- |
| **Admin TU** | Bpk. Bambang Irawan, S.Kom | `admin@smkn1akuntansi.sch.id` | `password` | Full CRUD Data Master (Siswa, Kelas, Guru), Manajemen Pengguna, Pendaftaran, Terbitkan SPP |
| **Bendahara** | Ibu Siti Rahmawati, S.E | `bendahara@smkn1akuntansi.sch.id` | `password` | Full CRUD Transaksi Kas Masuk (Bayar SPP, Tabungan, Pendaftaran, Kas Lainnya) & Kas Keluar (Gaji, Operasional) |
| **Kepala Sekolah** | Drs. H. Ahmad Fauzi, M.Pd | `kepsek@smkn1akuntansi.sch.id` | `password` | Monitoring Dasbor Eksekutif, Rekap ISAK 35, BKU, Rekap Tunggakan (Read-Only) |
| **Wali Murid A** | Bpk. Hendra Pratama | `wali.rizky@gmail.com` | `password` | Portal Mandiri anak: **Muhammad Rizky Pratama** (X RPL 1, Reguler) |
| **Wali Murid B** | Ibu Dewi Lestari | `wali.aulia@gmail.com` | `password` | Portal Mandiri anak: **Aulia Salsabila Putri** (X AKL 1, KIP Diskon 50%) |

---

## 🚀 Fitur Utama & Keterkaitan Akuntansi Otomatis

* **Dasbor Eksekutif Keuangan**: Ringkasan realtime Penerimaan SPP Bulan Ini, Total Pengeluaran Sekolah, Sisa Pagu RKAS, Total Tunggakan Siswa, Saldo 3 Rekening Kas/Bank terpisah (`1-1101`, `1-1201`, `1-1202`), serta Pembayaran Terkini.
* **Data Master**: Data Siswa (Full CRUD + KIP/Beasiswa), Data Kelas (Full CRUD + Pindah Kelas), Data Guru (Full CRUD), dan Manajemen Pengguna (khusus Admin TU).
* **Kas Masuk**:
  * **Pembayaran SPP Siswa**: Generator SPP massal 1-klik, Tagihan Manual, Pembayaran (Tunai/Transfer/QRIS), dan Cetak Kuitansi Resmi ber-Kop Surat + Terbilang.
  * **Tabungan Siswa**: Setor & Tarik tabungan dicatat sebagai *Liabilitas Titipan* (`2-1201`) sesuai ISAK 35.
  * **Uang Pendaftaran (PPDB)**: Pendaftaran calon siswa, pembayaran PPDB otomatis dijurnal, lalu penempatan ke kelas aktif.
  * **Kas Masuk Lainnya**: Full CRUD pemasukan non-SPP (Dana BOS otomatis ke Bank BOS `1-1202`, lainnya ke Kas Tunai `1-1101`).
* **Kas Keluar**:
  * **Gaji & Honor Guru**: Perhitungan otomatis `Jam × Tarif/Jam`, memotong Bank SPP (`1-1201`), dijurnal ke Beban Honor (`5-1301`), lengkap dengan pembatalan/hapus di halaman riwayat.
  * **Pengeluaran Operasional**: Full CRUD belanja operasional/ATK/sarpras, memotong Kas Tunai (`1-1101`), dijurnal otomatis.
* **Laporan Keuangan**:
  * **Rekap ISAK 35 (4 Tab)**: Posisi Keuangan (Neraca), Laporan Aktivitas (Surplus/Defisit), Buku Kas Umum (BKU), dan Jurnal Double-Entry (`SUM(Debit) == SUM(Kredit)`).
  * **Rekap Kas Masuk & Keluar (BKU)**: Filter per sumber dana (Semua, Dana BOS, Yayasan/SPP, Tabungan).
  * **Rekap Tunggakan Siswa**: Daftar siswa belum lunas untuk tindak lanjut penagihan.

---

## 💻 Instalasi Lokal (Device Baru) & Reset Data Demo

1. Buat database baru bernama `si_keuangan` di MySQL/phpMyAdmin.
2. **Import file SQL terbaru** `si_keuangan.sql` ke dalam database `si_keuangan` melalui phpMyAdmin (sudah berisi struktur tabel lengkap ISAK 35, 5 akun demo ber-password `password`, serta 2 data dummy bersih per entitas dengan jurnal seimbang).
3. *(Opsional)* Jika setelah latihan demo ingin mengembalikan database ke kondisi bersih 2 dummy per entitas tanpa import ulang, jalankan:
   ```bash
   php reset_demo_data.php
   ```
4. Akses aplikasi di browser: `http://localhost/Simple_Akuntansi_Sekolah`

---

## 📖 Buku Panduan (Manual Book)

Manual Book lengkap format PDF A4 beserta screenshot seluruh halaman dan skenario demo tersedia di:
`docs/Manual_Book_Sistem_Keuangan_SMK_DUMMY_KIPE.pdf`

---

## 📄 Lisensi & Kontributor

Dikembangkan oleh **Kipe** &bull; Portfolio: [https://kipe-portfolio.vercel.app/](https://kipe-portfolio.vercel.app/)
© 2026 Kipe Portfolio. All rights reserved.

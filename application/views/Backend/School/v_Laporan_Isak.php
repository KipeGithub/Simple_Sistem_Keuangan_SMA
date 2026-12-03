<style>
  .isak-tabs .nav-tabs > li > a {
    font-weight: 700;
    border-radius: 6px 6px 0 0;
    padding: 11px 16px;
    font-size: 13px;
  }
  .isak-tabs .nav-tabs > li.active > a,
  .isak-tabs .nav-tabs > li.active > a:hover,
  .isak-tabs .nav-tabs > li.active > a:focus {
    background-color: #ffffff;
    border-top: 3px solid #0F294A;
  }
  .isak-summary-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
  }
  .isak-metric {
    flex: 1 1 200px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px 15px;
  }
  .isak-metric small {
    display: block;
    color: #64748b;
    font-size: 11px;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.4px;
  }
  .isak-metric strong {
    display: block;
    font-size: 17px;
    margin-top: 4px;
  }
  @media print {
    .main-sidebar, .main-header, .main-footer, .nav-tabs, .no-print, .dataTables_filter, .dataTables_length, .dataTables_paginate {
      display: none !important;
    }
    .content-wrapper { margin-left: 0 !important; background: #fff !important; }
  }
</style>

<div class="row">
  <div class="col-xs-12">
    <div class="nav-tabs-custom isak-tabs" style="border-radius: 8px; box-shadow: 0 2px 12px rgba(0,0,0,0.06);">
      <ul class="nav nav-tabs" style="background-color: #f1f5f9; border-radius: 8px 8px 0 0; padding: 8px 12px 0 12px;">
        <li class="<?= ($tab === 'neraca') ? 'active' : '' ?>">
          <a href="#tab_neraca" data-toggle="tab" style="color: #0F294A;">
            <i class="fa fa-balance-scale text-primary"></i> 1. Posisi Keuangan (Neraca)
          </a>
        </li>
        <li class="<?= ($tab === 'aktivitas') ? 'active' : '' ?>">
          <a href="#tab_aktivitas" data-toggle="tab" style="color: #0D6E52;">
            <i class="fa fa-line-chart text-success"></i> 2. Laporan Aktivitas (Surplus/Defisit)
          </a>
        </li>
        <li class="<?= ($tab === 'bku') ? 'active' : '' ?>">
          <a href="#tab_bku" data-toggle="tab" style="color: #0284c7;">
            <i class="fa fa-table text-info"></i> 3. Buku Kas Umum (BKU)
          </a>
        </li>
        <li class="<?= ($tab === 'jurnal') ? 'active' : '' ?>">
          <a href="#tab_jurnal" data-toggle="tab" style="color: #6d28d9;">
            <i class="fa fa-list-alt" style="color: #6d28d9;"></i> 4. Jurnal Double-Entry
          </a>
        </li>
      </ul>

      <div class="tab-content" style="padding: 24px 20px; border-radius: 0 0 8px 8px;">

        <!-- ========================================== -->
        <!-- TAB 1: POSISI KEUANGAN (NERACA ISAK 35)   -->
        <!-- ========================================== -->
        <div class="tab-pane <?= ($tab === 'neraca') ? 'active' : '' ?>" id="tab_neraca">
          <div class="row" style="margin-bottom: 18px;">
            <div class="col-sm-8">
              <h3 style="margin: 0; font-weight: 800; color: #0F294A;">LAPORAN POSISI KEUANGAN (NERACA)</h3>
              <p class="text-muted" style="margin: 4px 0 0 0; font-size: 13px;">
                Standar Akuntansi Keuangan Entitas Nonlaba (ISAK 35) &bull; SMK DUMMY KIPE &bull; Per <?= date('d') . ' ' . bulan((int)date('n')) . ' ' . date('Y') ?>
              </p>
            </div>
            <div class="col-sm-4 text-right no-print">
              <button onclick="window.print()" class="btn btn-default btn-sm"><i class="fa fa-print"></i> Cetak Neraca</button>
            </div>
          </div>

          <div class="isak-summary-strip">
            <div class="isak-metric" style="border-left: 4px solid #0F294A;">
              <small>Total Aset Lancar</small>
              <strong style="color: #0F294A;"><?= rupiah($neraca['aset_lancar']['total']) ?></strong>
            </div>
            <div class="isak-metric" style="border-left: 4px solid #0284c7;">
              <small>Total Aset Keseluruhan</small>
              <strong style="color: #0284c7;"><?= rupiah($neraca['total_aset']) ?></strong>
            </div>
            <div class="isak-metric" style="border-left: 4px solid #d97706;">
              <small>Liabilitas (Titipan Tabungan)</small>
              <strong style="color: #d97706;"><?= rupiah($neraca['liabilitas']['total']) ?></strong>
            </div>
            <div class="isak-metric" style="border-left: 4px solid #0D6E52;">
              <small>Total Aset Neto (ISAK 35)</small>
              <strong style="color: #0D6E52;"><?= rupiah($neraca['aset_neto']['total']) ?></strong>
            </div>
          </div>

          <div class="row">
            <!-- SISI KIRI: ASET -->
            <div class="col-md-6">
              <div class="panel panel-default" style="border-radius: 6px; border-color: #cbd5e1; overflow: hidden;">
                <div class="panel-heading" style="background: #0F294A; color: #fff; font-weight: 700; padding: 12px 15px;">
                  <i class="fa fa-folder-open"></i> ASET (AKTIVA)
                </div>
                <table class="table table-striped table-bordered" style="margin-bottom: 0;">
                  <tbody>
                    <tr style="background: #f1f5f9;"><th colspan="2" style="color: #0F294A;">ASET LANCAR</th></tr>
                    <tr>
                      <td>&bull; Kas Tunai Bendahara Sekolah (<code>1-1101</code>)</td>
                      <td class="text-right" style="font-weight: 600;"><?= rupiah($neraca['aset_lancar']['kas_tunai']) ?></td>
                    </tr>
                    <tr>
                      <td>&bull; Bank Giro Operasional SPP &amp; Yayasan (<code>1-1201</code>)</td>
                      <td class="text-right" style="font-weight: 600;"><?= rupiah($neraca['aset_lancar']['bank_spp']) ?></td>
                    </tr>
                    <tr>
                      <td>&bull; Bank Khusus Rekening Dana BOS (<code>1-1202</code>)</td>
                      <td class="text-right" style="font-weight: 600;"><?= rupiah($neraca['aset_lancar']['bank_bos']) ?></td>
                    </tr>
                    <tr>
                      <td>&bull; Piutang SPP &amp; Biaya Sekolah Siswa (<code>1-1301</code>)</td>
                      <td class="text-right" style="color: #dc2626; font-weight: 600;"><?= rupiah($neraca['aset_lancar']['piutang_spp']) ?></td>
                    </tr>
                    <tr style="background: #e2e8f0; font-weight: 700;">
                      <td>TOTAL ASET LANCAR</td>
                      <td class="text-right"><?= rupiah($neraca['aset_lancar']['total']) ?></td>
                    </tr>
                    <tr style="background: #f1f5f9;"><th colspan="2" style="color: #0F294A;">ASET TETAP (SARPRAS &amp; LAB KEJURUAN)</th></tr>
                    <tr>
                      <td>&bull; Peralatan &amp; Laboratorium Komputer SMK (<code>1-1501</code>)</td>
                      <td class="text-right" style="font-weight: 600;"><?= rupiah($neraca['aset_tetap_detail']['total']) ?></td>
                    </tr>
                    <tr style="background: #0F294A; color: #fff; font-weight: 800; font-size: 14px;">
                      <td>TOTAL ASET</td>
                      <td class="text-right"><?= rupiah($neraca['total_aset']) ?></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- SISI KANAN: LIABILITAS & ASET NETO -->
            <div class="col-md-6">
              <div class="panel panel-default" style="border-radius: 6px; border-color: #cbd5e1; overflow: hidden;">
                <div class="panel-heading" style="background: #0D6E52; color: #fff; font-weight: 700; padding: 12px 15px;">
                  <i class="fa fa-tags"></i> LIABILITAS &amp; ASET NETO (EKUITAS ISAK 35)
                </div>
                <table class="table table-striped table-bordered" style="margin-bottom: 0;">
                  <tbody>
                    <tr style="background: #f1f5f9;"><th colspan="2" style="color: #0D6E52;">LIABILITAS JANGKA PENDEK (TITIPAN)</th></tr>
                    <tr>
                      <td>&bull; Titipan Tabungan Siswa (<code>2-1201</code>)</td>
                      <td class="text-right" style="color: #d97706; font-weight: 600;"><?= rupiah($neraca['liabilitas']['titipan_tabungan']) ?></td>
                    </tr>
                    <tr style="background: #e2e8f0; font-weight: 700;">
                      <td>TOTAL LIABILITAS</td>
                      <td class="text-right"><?= rupiah($neraca['liabilitas']['total']) ?></td>
                    </tr>
                    <tr style="background: #f1f5f9;"><th colspan="2" style="color: #0D6E52;">ASET NETO (STANDAR ISAK 35)</th></tr>
                    <tr>
                      <td>&bull; Aset Neto Tanpa Pembatasan — Yayasan/SPP (<code>3-1101</code>)</td>
                      <td class="text-right" style="font-weight: 600;"><?= rupiah($neraca['aset_neto']['tanpa_pembatasan']) ?></td>
                    </tr>
                    <tr>
                      <td>&bull; Aset Neto Dengan Pembatasan — Dana BOS (<code>3-1201</code>)</td>
                      <td class="text-right" style="font-weight: 600;"><?= rupiah($neraca['aset_neto']['dengan_pembatasan']) ?></td>
                    </tr>
                    <tr style="background: #e2e8f0; font-weight: 700;">
                      <td>TOTAL ASET NETO</td>
                      <td class="text-right"><?= rupiah($neraca['aset_neto']['total']) ?></td>
                    </tr>
                    <tr style="background: #0D6E52; color: #fff; font-weight: 800; font-size: 14px;">
                      <td>TOTAL LIABILITAS &amp; ASET NETO</td>
                      <td class="text-right"><?= rupiah($neraca['total_liabilitas_neto']) ?></td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <?php $isBalanced = (abs($neraca['total_aset'] - $neraca['total_liabilitas_neto']) < 0.01); ?>
              <div class="alert <?= $isBalanced ? 'alert-success' : 'alert-danger' ?>" style="border-radius: 6px; font-size: 12.5px; margin-bottom: 0;">
                <i class="fa <?= $isBalanced ? 'fa-check-circle' : 'fa-exclamation-triangle' ?>"></i>
                <strong>Keseimbangan Neraca <?= $isBalanced ? 'Terverifikasi (SEIMBANG)' : 'Tidak Seimbang' ?>:</strong>
                Total Aset (<strong><?= rupiah($neraca['total_aset']) ?></strong>) = Total Liabilitas &amp; Aset Neto (<strong><?= rupiah($neraca['total_liabilitas_neto']) ?></strong>).
              </div>
            </div>
          </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 2: LAPORAN AKTIVITAS (SURPLUS/DEFISIT) -->
        <!-- ========================================== -->
        <div class="tab-pane <?= ($tab === 'aktivitas') ? 'active' : '' ?>" id="tab_aktivitas">
          <div class="row" style="margin-bottom: 18px;">
            <div class="col-sm-8">
              <h3 style="margin: 0; font-weight: 800; color: #0D6E52;">LAPORAN AKTIVITAS (SURPLUS / DEFISIT)</h3>
              <p class="text-muted" style="margin: 4px 0 0 0; font-size: 13px;">
                Pendapatan vs Beban Operasional Sekolah &bull; SMK DUMMY KIPE &bull; Tahun Ajaran 2026/2027
              </p>
            </div>
            <div class="col-sm-4 text-right no-print">
              <button onclick="window.print()" class="btn btn-default btn-sm"><i class="fa fa-print"></i> Cetak Laporan Aktivitas</button>
            </div>
          </div>

          <div class="isak-summary-strip">
            <div class="isak-metric" style="border-left: 4px solid #0D6E52;">
              <small>Total Pendapatan Sekolah</small>
              <strong style="color: #0D6E52;"><?= rupiah($aktivitas['total_pendapatan']) ?></strong>
            </div>
            <div class="isak-metric" style="border-left: 4px solid #dc2626;">
              <small>Total Beban &amp; Pengeluaran</small>
              <strong style="color: #dc2626;"><?= rupiah($aktivitas['total_beban']) ?></strong>
            </div>
            <div class="isak-metric" style="border-left: 4px solid #0F294A;">
              <small>Surplus / (Defisit) Berjalan</small>
              <strong style="color: <?= ($aktivitas['surplus_defisit'] >= 0) ? '#059669' : '#dc2626' ?>;"><?= rupiah($aktivitas['surplus_defisit']) ?></strong>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <tbody>
                <tr style="background: #0F294A; color: #fff; font-weight: 700;">
                  <th colspan="2">I. PENDAPATAN SEKOLAH (SUMBER DANA)</th>
                </tr>
                <tr>
                  <td>1. Pendapatan Pembayaran SPP &amp; Biaya Praktik Siswa (<code>4-1101</code>)</td>
                  <td class="text-right" style="width: 240px; font-weight: 600; color: #0D6E52;"><?= rupiah($aktivitas['pendapatan_spp']) ?></td>
                </tr>
                <tr>
                  <td>2. Pendapatan Uang Pendaftaran Siswa Baru / PPDB (<code>4-1301</code>)</td>
                  <td class="text-right" style="font-weight: 600; color: #0D6E52;"><?= rupiah($aktivitas['pendapatan_pendaftaran']) ?></td>
                </tr>
                <tr>
                  <td>3. Pendapatan Kas Masuk Lainnya / Non-BOS (<code>4-3101</code>)</td>
                  <td class="text-right" style="font-weight: 600; color: #0D6E52;"><?= rupiah($aktivitas['pendapatan_lainnya']) ?></td>
                </tr>
                <tr>
                  <td>4. Pendapatan Dana Bantuan Operasional Sekolah / BOS (<code>4-2101</code>)</td>
                  <td class="text-right" style="font-weight: 600; color: #0D6E52;"><?= rupiah($aktivitas['pendapatan_bos']) ?></td>
                </tr>
                <tr style="background: #e2e8f0; font-weight: 800;">
                  <td>TOTAL PENDAPATAN OPERASIONAL SEKOLAH</td>
                  <td class="text-right" style="color: #0F294A; font-size: 14.5px;"><?= rupiah($aktivitas['total_pendapatan']) ?></td>
                </tr>

                <tr style="background: #991b1b; color: #fff; font-weight: 700;">
                  <th colspan="2">II. BEBAN OPERASIONAL &amp; REALISASI BELANJA</th>
                </tr>
                <tr>
                  <td>1. Realisasi Belanja Dana BOS (Program RKAS SNP) (<code>5-1101</code> / <code>5-1201</code>)</td>
                  <td class="text-right text-danger" style="font-weight: 600;"><?= rupiah($aktivitas['beban_bos']) ?></td>
                </tr>
                <tr>
                  <td>2. Beban Gaji &amp; Honorarium Pendidik / Guru (<code>5-1301</code>)</td>
                  <td class="text-right text-danger" style="font-weight: 600;"><?= rupiah($aktivitas['beban_honor']) ?></td>
                </tr>
                <tr>
                  <td>3. Pengeluaran Operasional, ATK &amp; Utilitas Sekolah (<code>5-1501</code>)</td>
                  <td class="text-right text-danger" style="font-weight: 600;"><?= rupiah($aktivitas['beban_lainnya']) ?></td>
                </tr>
                <tr style="background: #fee2e2; font-weight: 800;">
                  <td>TOTAL BEBAN PENGELUARAN SEKOLAH</td>
                  <td class="text-right text-danger" style="font-size: 14.5px;"><?= rupiah($aktivitas['total_beban']) ?></td>
                </tr>

                <tr style="background: #ecfdf5; font-size: 15.5px; font-weight: 800;">
                  <td style="color: #065f46;">SURPLUS / (DEFISIT) TAHUN BERJALAN</td>
                  <td class="text-right" style="color: <?= ($aktivitas['surplus_defisit'] >= 0) ? '#059669' : '#dc2626' ?>;">
                    <?= rupiah($aktivitas['surplus_defisit']) ?>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <p class="text-muted" style="font-size: 12px; margin-top: 6px;">
            <i class="fa fa-info-circle"></i> Catatan ISAK 35: Transaksi <strong>Tabungan Siswa</strong> tidak dihitung sebagai Pendapatan/Beban karena merupakan <em>Liabilitas Titipan</em> (dicatat di Neraca).
          </p>
        </div>

        <!-- ========================================== -->
        <!-- TAB 3: BUKU KAS UMUM (BKU)                 -->
        <!-- ========================================== -->
        <div class="tab-pane <?= ($tab === 'bku') ? 'active' : '' ?>" id="tab_bku">
          <div class="row" style="margin-bottom: 16px;">
            <div class="col-sm-7">
              <h3 style="margin: 0; font-weight: 800; color: #0284c7;">BUKU KAS UMUM (BKU) SEKOLAH</h3>
              <p class="text-muted" style="margin: 4px 0 0 0; font-size: 13px;">
                Catatan Kronologis Seluruh Mutasi Kas &amp; Pembukuan Sekolah &bull; SMK DUMMY KIPE
              </p>
            </div>
            <div class="col-sm-5 text-right no-print">
              <form method="GET" action="<?= base_url('School_finance/laporan_isak') ?>" class="form-inline" style="display: inline-block; margin-right: 6px;">
                <input type="hidden" name="tab" value="bku">
                <select name="fund_source" class="form-control input-sm" onchange="this.form.submit()">
                  <option value="SEMUA" <?= ($fundSource === 'SEMUA') ? 'selected' : '' ?>>Semua Sumber Dana</option>
                  <option value="BOS" <?= ($fundSource === 'BOS' || $fundSource === 'DANA_BOS') ? 'selected' : '' ?>>Khusus Dana BOS</option>
                  <option value="YAYASAN_SPP" <?= ($fundSource === 'YAYASAN_SPP') ? 'selected' : '' ?>>Yayasan / SPP / Ops</option>
                  <option value="TABUNGAN_SISWA" <?= ($fundSource === 'TABUNGAN_SISWA') ? 'selected' : '' ?>>Tabungan Siswa</option>
                </select>
              </form>
              <button onclick="window.print()" class="btn btn-default btn-sm"><i class="fa fa-print"></i> Cetak BKU</button>
            </div>
          </div>

          <?php
            $bkuTotalDebit  = 0;
            $bkuTotalCredit = 0;
            foreach ($bku as $r) {
              $bkuTotalDebit  += (float)$r['debit'];
              $bkuTotalCredit += (float)$r['credit'];
            }
          ?>

          <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover tabel" style="width: 100%;">
              <thead style="background: #0F294A; color: #fff; font-size: 12px;">
                <tr>
                  <th width="36" class="text-center">No</th>
                  <th width="88">Tanggal</th>
                  <th width="135">No. Bukti</th>
                  <th width="105">Sumber Dana</th>
                  <th>Uraian Transaksi &amp; Nama Akun</th>
                  <th width="75">Akun</th>
                  <th width="125" class="text-right">Debit (Rp)</th>
                  <th width="125" class="text-right">Kredit (Rp)</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1; foreach ($bku as $row): ?>
                <tr>
                  <td class="text-center"><?= $no++ ?></td>
                  <td><?= date('d/m/Y', strtotime($row['transaction_date'])) ?></td>
                  <td><code><?= htmlspecialchars($row['entry_number']) ?></code></td>
                  <td>
                    <?php if ($row['fund_source'] === 'BOS'): ?>
                      <span class="label label-warning">DANA BOS</span>
                    <?php elseif ($row['fund_source'] === 'TABUNGAN_SISWA'): ?>
                      <span class="label label-info">TABUNGAN</span>
                    <?php else: ?>
                      <span class="label label-success">YAYASAN / SPP</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <strong><?= htmlspecialchars($row['description']) ?></strong><br>
                    <small class="text-muted"><?= htmlspecialchars($row['account_name'] ?: $row['detail_note']) ?></small>
                  </td>
                  <td><code><?= htmlspecialchars($row['account_code']) ?></code></td>
                  <td class="text-right" style="color: #0D6E52; font-weight: 600;"><?= ((float)$row['debit'] > 0) ? rupiah($row['debit']) : '-' ?></td>
                  <td class="text-right" style="color: #dc2626; font-weight: 600;"><?= ((float)$row['credit'] > 0) ? rupiah($row['credit']) : '-' ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
              <tfoot style="background: #f1f5f9; font-weight: 700;">
                <tr>
                  <th colspan="6" class="text-right">TOTAL MUTASI BKU (SEIMBANG):</th>
                  <th class="text-right" style="color: #0D6E52;"><?= rupiah($bkuTotalDebit) ?></th>
                  <th class="text-right" style="color: #dc2626;"><?= rupiah($bkuTotalCredit) ?></th>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 4: JURNAL DOUBLE-ENTRY                 -->
        <!-- ========================================== -->
        <div class="tab-pane <?= ($tab === 'jurnal') ? 'active' : '' ?>" id="tab_jurnal">
          <div class="row" style="margin-bottom: 16px;">
            <div class="col-sm-8">
              <h3 style="margin: 0; font-weight: 800; color: #6d28d9;">BUKU JURNAL UMUM (DOUBLE-ENTRY)</h3>
              <p class="text-muted" style="margin: 4px 0 0 0; font-size: 13px;">
                Integritas Pembukuan Berimbang: <code>SUM(Debit) == SUM(Kredit)</code> &bull; Setiap transaksi otomatis membentuk pasangan akun Debit &amp; Kredit.
              </p>
            </div>
            <div class="col-sm-4 text-right no-print">
              <button onclick="window.print()" class="btn btn-default btn-sm"><i class="fa fa-print"></i> Cetak Jurnal</button>
            </div>
          </div>

          <?php
            $jurTotalDebit  = 0;
            $jurTotalCredit = 0;
            $flatJournalRows = [];
            foreach ($journals as $j) {
              foreach ($j['details'] as $d) {
                $jurTotalDebit  += (float)$d['debit'];
                $jurTotalCredit += (float)$d['credit'];
                $flatJournalRows[] = [
                  'transaction_date' => $j['transaction_date'],
                  'entry_number'     => $j['entry_number'],
                  'fund_source'      => $j['fund_source'],
                  'description'      => $j['description'],
                  'account_code'     => $d['account_code'],
                  'account_name'     => $d['account_name'] ?: ('Akun ' . $d['account_code']),
                  'debit'            => (float)$d['debit'],
                  'credit'           => (float)$d['credit'],
                ];
              }
            }
            $jurBalanced = (abs($jurTotalDebit - $jurTotalCredit) < 0.01);
          ?>

          <div class="alert <?= $jurBalanced ? 'alert-success' : 'alert-danger' ?>" style="border-radius: 6px; padding: 10px 15px; font-size: 13px; margin-bottom: 16px;">
            <i class="fa <?= $jurBalanced ? 'fa-check-circle' : 'fa-exclamation-triangle' ?>"></i>
            <strong>Audit Integritas Jurnal:</strong>
            Total Debit = <strong><?= rupiah($jurTotalDebit) ?></strong> &nbsp;|&nbsp;
            Total Kredit = <strong><?= rupiah($jurTotalCredit) ?></strong> &nbsp;|&nbsp;
            Status: <span class="label <?= $jurBalanced ? 'label-success' : 'label-danger' ?>"><?= $jurBalanced ? 'SEIMBANG (DIFF = Rp 0)' : 'TIDAK SEIMBANG' ?></span>
          </div>

          <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover tabel" style="width: 100%;">
              <thead style="background: #1e1b4b; color: #fff; font-size: 12px;">
                <tr>
                  <th width="36" class="text-center">No</th>
                  <th width="88">Tanggal</th>
                  <th width="135">No. Jurnal</th>
                  <th>Uraian Transaksi &amp; Posisi Akun</th>
                  <th width="75">Ref COA</th>
                  <th width="125" class="text-right">Debit (Rp)</th>
                  <th width="125" class="text-right">Kredit (Rp)</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1; foreach ($flatJournalRows as $fr): ?>
                <tr>
                  <td class="text-center"><?= $no++ ?></td>
                  <td><?= date('d/m/Y', strtotime($fr['transaction_date'])) ?></td>
                  <td>
                    <code><?= htmlspecialchars($fr['entry_number']) ?></code><br>
                    <span class="label label-default" style="font-size: 9px; margin-top: 2px;"><?= htmlspecialchars($fr['fund_source']) ?></span>
                  </td>
                  <td>
                    <div style="<?= ($fr['credit'] > 0) ? 'padding-left: 22px;' : '' ?>">
                      <strong style="color: <?= ($fr['debit'] > 0) ? '#0F294A' : '#475569' ?>;">
                        <?= ($fr['credit'] > 0) ? '↳ ' : '' ?><?= htmlspecialchars($fr['account_name']) ?>
                      </strong><br>
                      <small class="text-muted"><?= htmlspecialchars($fr['description']) ?></small>
                    </div>
                  </td>
                  <td><code><?= htmlspecialchars($fr['account_code']) ?></code></td>
                  <td class="text-right" style="color: #0D6E52; font-weight: 700;"><?= ($fr['debit'] > 0) ? rupiah($fr['debit']) : '-' ?></td>
                  <td class="text-right" style="color: #dc2626; font-weight: 700;"><?= ($fr['credit'] > 0) ? rupiah($fr['credit']) : '-' ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
              <tfoot style="background: #f1f5f9; font-weight: 800;">
                <tr>
                  <th colspan="5" class="text-right">TOTAL JURNAL DOUBLE-ENTRY:</th>
                  <th class="text-right" style="color: #0D6E52;"><?= rupiah($jurTotalDebit) ?></th>
                  <th class="text-right" style="color: #dc2626;"><?= rupiah($jurTotalCredit) ?></th>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

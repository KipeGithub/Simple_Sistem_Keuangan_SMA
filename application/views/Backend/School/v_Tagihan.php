<div class="row">
  <div class="col-xs-12">
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible" style="border-radius: 6px;">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <i class="fa fa-check-circle"></i> <?= $this->session->flashdata('success'); ?>
      </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger alert-dismissible" style="border-radius: 6px;">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <i class="fa fa-times-circle"></i> <?= $this->session->flashdata('error'); ?>
      </div>
    <?php endif; ?>

    <div class="box box-primary" style="border-top-color: #0F294A; border-radius: 8px;">
      <div class="box-header with-border" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <h3 class="box-title" style="font-weight: 700; color: #0F294A;"><i class="fa fa-money"></i> Tagihan SPP &amp; Biaya Praktik Kejuruan Siswa</h3>
        <div class="box-tools" style="position: static;">
          <?php if (in_array((int)$this->session->userdata('role'), [1, 2])): ?>
          <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modal-tambah-tagihan" style="background-color: #0F294A; border-color: #0F294A; border-radius: 6px; margin-right: 4px;">
            <i class="fa fa-plus"></i> Tagihan Manual
          </button>
          <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#modal-generate-spp" style="background-color: #0D6E52; border-color: #0D6E52; border-radius: 6px;">
            <i class="fa fa-magic"></i> Terbitkan SPP Massal (1-Klik)
          </button>
          <?php endif; ?>
        </div>
      </div>
      <div class="box-body">
        <!-- Filter Form -->
        <form method="GET" action="<?= base_url('School_finance/tagihan') ?>" class="row" style="margin-bottom: 18px;">
          <div class="col-md-3">
            <label style="font-size: 12px;">Status Pembayaran:</label>
            <select name="status" class="form-control input-sm">
              <option value="">-- Semua Status --</option>
              <option value="UNPAID" <?= ($filter['status'] === 'UNPAID') ? 'selected' : '' ?>>Belum Lunas</option>
              <option value="PARTIAL" <?= ($filter['status'] === 'PARTIAL') ? 'selected' : '' ?>>Sebagian</option>
              <option value="PAID" <?= ($filter['status'] === 'PAID') ? 'selected' : '' ?>>Lunas</option>
            </select>
          </div>
          <div class="col-md-3">
            <label style="font-size: 12px;">Jenis Biaya:</label>
            <select name="bill_type" class="form-control input-sm">
              <option value="">-- Semua Biaya --</option>
              <option value="SPP" <?= ($filter['bill_type'] === 'SPP') ? 'selected' : '' ?>>SPP Bulanan</option>
              <option value="PRAKTIK_SMK" <?= ($filter['bill_type'] === 'PRAKTIK_SMK') ? 'selected' : '' ?>>Praktik Kejuruan SMK</option>
              <option value="PENDAFTARAN" <?= ($filter['bill_type'] === 'PENDAFTARAN') ? 'selected' : '' ?>>Pendaftaran / Pangkal</option>
            </select>
          </div>
          <div class="col-md-3">
            <label style="font-size: 12px;">Jurusan:</label>
            <select name="major_code" class="form-control input-sm">
              <option value="">-- Semua Jurusan --</option>
              <?php foreach ($majors as $m): ?>
                <option value="<?= $m['code'] ?>" <?= ($filter['major_code'] === $m['code']) ? 'selected' : '' ?>><?= $m['code'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3" style="margin-top: 23px;">
            <button type="submit" class="btn btn-sm btn-default btn-block"><i class="fa fa-filter"></i> Saring Data</button>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-bordered table-striped table-hover tabel" style="width: 100%;">
            <thead style="background: #0F294A; color: #fff; font-size: 12px;">
              <tr>
                <th width="36" class="text-center">No</th>
                <th>No. Tagihan</th>
                <th>Nama Siswa &amp; Rombel</th>
                <th>Uraian Tagihan</th>
                <th>Jatuh Tempo</th>
                <th class="text-right">Nominal Bersih</th>
                <th class="text-right">Terbayar</th>
                <th class="text-center">Status</th>
                <th width="135" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($bills as $b): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><code><?= htmlspecialchars($b['bill_number']) ?></code></td>
                <td>
                  <strong style="color: #0F294A;"><?= htmlspecialchars($b['student_name']) ?></strong><br>
                  <small><?= htmlspecialchars($b['major_code']) ?> - <?= htmlspecialchars($b['class_name'] ?: 'Kelas -') ?></small>
                </td>
                <td>
                  <strong><?= htmlspecialchars($b['title']) ?></strong><br>
                  <small class="text-muted"><?= htmlspecialchars($b['academic_year']) ?></small>
                </td>
                <td><?= date('d/m/Y', strtotime($b['due_date'])) ?></td>
                <td class="text-right" style="font-weight: 700; color: #0F294A;"><?= rupiah($b['net_amount']) ?></td>
                <td class="text-right" style="color: #0D6E52; font-weight: 600;"><?= rupiah($b['paid_amount']) ?></td>
                <td class="text-center">
                  <?php if ($b['status'] === 'PAID'): ?>
                    <span class="label label-success" style="background-color: #0D6E52;">LUNAS</span>
                  <?php elseif ($b['status'] === 'PARTIAL'): ?>
                    <span class="label label-warning">SEBAGIAN</span>
                  <?php else: ?>
                    <span class="label label-danger">BELUM LUNAS</span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <?php if ($b['status'] !== 'PAID'): ?>
                    <?php if ((int)$this->session->userdata('role') === 2): ?>
                      <a href="<?= base_url('School_finance/bayar/' . $b['id']) ?>" class="btn btn-xs btn-primary" style="background: #0F294A; border-color: #0F294A;">
                        <i class="fa fa-credit-card"></i> Bayar
                      </a>
                    <?php endif; ?>
                    <?php if ($b['status'] === 'UNPAID' && in_array((int)$this->session->userdata('role'), [1, 2])): ?>
                      <button type="button" class="btn btn-xs btn-danger" onclick="hapusTagihan(<?= (int)$b['id'] ?>, '<?= htmlspecialchars(addslashes($b['title']), ENT_QUOTES, 'UTF-8') ?>')" title="Hapus Tagihan">
                        <i class="fa fa-trash"></i>
                      </button>
                    <?php elseif ((int)$this->session->userdata('role') !== 2): ?>
                      <span class="text-muted" style="font-size: 11px;"><i class="fa fa-clock-o"></i> Menunggu</span>
                    <?php endif; ?>
                  <?php else: ?>
                    <?php if (!empty($b['last_payment_id'])): ?>
                      <a href="<?= base_url('School_finance/kuitansi/' . $b['last_payment_id']) ?>" target="_blank" class="btn btn-xs btn-success" style="background: #0D6E52; border-color: #0D6E52;">
                        <i class="fa fa-print"></i> Kuitansi
                      </a>
                    <?php else: ?>
                      <span class="text-success"><i class="fa fa-check-circle"></i> Lunas</span>
                    <?php endif; ?>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Terbitkan SPP Massal -->
<div class="modal fade" id="modal-generate-spp" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 10px;">
      <div class="modal-header" style="background: #0D6E52; color: #fff; border-radius: 9px 9px 0 0;">
        <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
        <h4 class="modal-title"><i class="fa fa-magic"></i> Generator Tagihan SPP Bulanan Massal</h4>
      </div>
      <form action="<?= base_url('School_finance/generate_spp') ?>" method="POST">
        <div class="modal-body">
          <p class="text-muted" style="font-size: 13px;">
            Fitur ini secara otomatis menerbitkan tagihan SPP untuk seluruh siswa aktif sesuai tarif SPP Jurusan SMK dan otomatis memperhitungkan potongan beasiswa/KIP masing-masing siswa.
          </p>
          <div class="form-group">
            <label>Tahun Ajaran <span class="text-danger">*</span></label>
            <input type="text" name="academic_year" class="form-control" value="2026/2027" required>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Bulan SPP <span class="text-danger">*</span></label>
              <select name="month" class="form-control" required>
                <?php
                  $months = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                  ];
                  foreach ($months as $num => $mName):
                ?>
                  <option value="<?= $num ?>" <?= ($num == (int)date('n')) ? 'selected' : '' ?>><?= $mName ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label>Tahun Kalender <span class="text-danger">*</span></label>
              <input type="number" name="year" class="form-control" value="<?= date('Y') ?>" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Saring Jurusan (Opsional)</label>
              <select name="major_code" class="form-control">
                <option value="">-- Semua Jurusan --</option>
                <?php foreach ($majors as $m): ?>
                  <option value="<?= $m['code'] ?>"><?= $m['code'] ?> - <?= htmlspecialchars($m['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label>Saring Kelas (Opsional)</label>
              <select name="kelas" class="form-control">
                <option value="">-- Semua Kelas --</option>
                <?php foreach ($classes as $c): ?>
                  <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nama']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="background: #f8fafc; border-radius: 0 0 9px 9px;">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success" style="background: #0D6E52; border-color: #0D6E52;"><i class="fa fa-bolt"></i> Terbitkan Tagihan Sekarang</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Tambah Tagihan Manual -->
<div class="modal fade" id="modal-tambah-tagihan" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 10px;">
      <div class="modal-header" style="background: #0F294A; color: #fff; border-radius: 9px 9px 0 0;">
        <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
        <h4 class="modal-title"><i class="fa fa-plus-circle"></i> Buat Tagihan Siswa Manual</h4>
      </div>
      <form action="<?= base_url('School_finance/tambah_tagihan') ?>" method="POST">
        <div class="modal-body">
          <div class="form-group">
            <label>Pilih Siswa <span class="text-danger">*</span></label>
            <select name="student_id" class="form-control" required>
              <option value="">-- Pilih Siswa --</option>
              <?php foreach ($students as $stu): ?>
                <option value="<?= $stu['id'] ?>"><?= htmlspecialchars($stu['name']) ?> (NIS: <?= $stu['nis'] ?> - <?= $stu['major_code'] ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Jenis Biaya <span class="text-danger">*</span></label>
              <select name="bill_type" class="form-control" required>
                <option value="PRAKTIK_SMK">Biaya Praktik Kejuruan SMK</option>
                <option value="SPP">SPP Bulanan</option>
                <option value="LAINNYA">Biaya Pendidikan Lainnya</option>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label>Tahun Ajaran <span class="text-danger">*</span></label>
              <input type="text" name="academic_year" class="form-control" value="2026/2027" required>
            </div>
          </div>
          <div class="form-group">
            <label>Uraian / Nama Tagihan <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" required placeholder="Contoh: Biaya Praktik Lab Komputer Semester Ganjil">
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Nominal Tagihan (Rp) <span class="text-danger">*</span></label>
              <input type="number" name="amount" class="form-control" required min="1000" step="1000" placeholder="150000">
            </div>
            <div class="col-md-6 form-group">
              <label>Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
              <input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+10 days')) ?>" required>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="background: #f8fafc; border-radius: 0 0 9px 9px;">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary" style="background: #0F294A; border-color: #0F294A;"><i class="fa fa-save"></i> Simpan Tagihan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function hapusTagihan(id, title) {
    Swal.fire({
      title: "Hapus Tagihan Ini?",
      text: "Tagihan \"" + title + "\" yang belum dibayar akan dihapus permanen.",
      type: "warning",
      showCancelButton: true,
      confirmButtonColor: "#dc2626",
      confirmButtonText: "Ya, Hapus!",
      cancelButtonText: "Batal"
    }).then(function(result) {
      if (result.value) {
        window.location.href = "<?= base_url('School_finance/hapus_tagihan/') ?>" + id;
      }
    });
  }
</script>

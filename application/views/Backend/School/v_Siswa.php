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
      <div class="box-header with-border" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
        <h3 class="box-title" style="font-weight: 700; color: #0F294A;"><i class="fa fa-users"></i> Data Induk Siswa &amp; Kompetensi Keahlian SMK</h3>
        <div class="box-tools" style="position: static;">
          <?php if ((int)$this->session->userdata('role') === 1): ?>
          <button type="button" class="btn btn-sm btn-primary" onclick="bukaModalTambahSiswa()" style="background-color: #0F294A; border-color: #0F294A; border-radius: 6px;">
            <i class="fa fa-user-plus"></i> Tambah Siswa Baru
          </button>
          <?php endif; ?>
        </div>
      </div>
      <div class="box-body">
        <!-- Filter Form -->
        <form method="GET" action="<?= base_url('School_finance/siswa') ?>" class="row" style="margin-bottom: 18px;">
          <div class="col-md-3">
            <label style="font-size: 12px;">Jurusan SMK:</label>
            <select name="major_code" class="form-control input-sm">
              <option value="">-- Semua Jurusan --</option>
              <?php foreach ($majors as $m): ?>
                <option value="<?= $m['code'] ?>" <?= ($filter['major_code'] == $m['code']) ? 'selected' : '' ?>>
                  <?= $m['code'] ?> - <?= htmlspecialchars($m['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label style="font-size: 12px;">Kelas / Tingkat:</label>
            <select name="kelas" class="form-control input-sm">
              <option value="">-- Semua Kelas --</option>
              <?php foreach ($classes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= ($filter['kelas'] == $c['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($c['nama']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label style="font-size: 12px;">Pencarian (Nama / NIS / NISN / Email):</label>
            <input type="text" name="search" class="form-control input-sm" value="<?= htmlspecialchars($filter['search'] ?? '') ?>" placeholder="Ketik kata kunci...">
          </div>
          <div class="col-md-2" style="margin-top: 23px;">
            <button type="submit" class="btn btn-sm btn-default btn-block"><i class="fa fa-filter"></i> Saring Data</button>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-bordered table-striped table-hover tabel" style="width: 100%;">
            <thead style="background: #0F294A; color: #fff; font-size: 12px;">
              <tr>
                <th width="36" class="text-center">No</th>
                <th>NIS / NISN</th>
                <th>Nama Lengkap</th>
                <th>Jurusan &amp; Kelas</th>
                <th>Orang Tua / Wali &amp; Email</th>
                <th>Status Beasiswa / KIP</th>
                <th width="145" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($students as $s): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td>
                  <strong><?= htmlspecialchars($s['nis']) ?></strong><br>
                  <small class="text-muted">NISN: <?= htmlspecialchars($s['nisn'] ?: '-') ?></small>
                </td>
                <td>
                  <strong style="color: #0F294A;"><?= htmlspecialchars($s['name']) ?></strong><br>
                  <small><?= htmlspecialchars($s['sex']) ?> | <?= htmlspecialchars($s['tempat']) ?>, <?= htmlspecialchars($s['tanggal']) ?></small>
                </td>
                <td>
                  <span class="label label-primary" style="background: #0F294A;"><?= htmlspecialchars($s['major_code']) ?></span>
                  <span class="label label-default"><?= htmlspecialchars($s['class_name'] ?: 'Kelas ' . $s['kelas']) ?></span>
                </td>
                <td>
                  <strong><?= htmlspecialchars($s['wali']) ?></strong><br>
                  <small class="text-info"><i class="fa fa-envelope-o"></i> <?= htmlspecialchars($s['parent_email'] ?: '-') ?></small>
                </td>
                <td>
                  <?php if ($s['scholarship_status'] === 'KIP_SEKOLAH'): ?>
                    <span class="label label-warning">KIP Sekolah (Diskon <?= (float)$s['discount_percent'] ?>%)</span>
                  <?php elseif ($s['scholarship_status'] === 'PRESTASI'): ?>
                    <span class="label label-success">Prestasi (Diskon <?= (float)$s['discount_percent'] ?>%)</span>
                  <?php elseif ($s['scholarship_status'] === 'YATIM_PIATU'): ?>
                    <span class="label label-info">Yatim/Piatu (Diskon <?= (float)$s['discount_percent'] ?>%)</span>
                  <?php else: ?>
                    <span class="label label-default">Reguler</span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <a href="<?= base_url('School_finance/buku_tabungan/' . $s['id']) ?>" class="btn btn-xs btn-info" title="Buku Tabungan"><i class="fa fa-book"></i></a>
                  <a href="<?= base_url('School_finance/tagihan?student_id=' . $s['id']) ?>" class="btn btn-xs btn-success" title="Tagihan SPP"><i class="fa fa-money"></i></a>
                  <?php if ((int)$this->session->userdata('role') === 1): ?>
                    <button type="button" class="btn btn-xs btn-warning" onclick='editSiswa(<?= htmlspecialchars(json_encode($s), ENT_QUOTES, "UTF-8") ?>)' title="Edit Data Siswa"><i class="fa fa-edit"></i></button>
                    <button type="button" class="btn btn-xs btn-danger" onclick="hapusSiswa(<?= (int)$s['id'] ?>, '<?= htmlspecialchars(addslashes($s['name']), ENT_QUOTES, 'UTF-8') ?>')" title="Hapus Siswa"><i class="fa fa-trash"></i></button>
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

<!-- Modal Tambah / Edit Siswa -->
<div class="modal fade" id="modal-siswa" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="border-radius: 10px;">
      <div class="modal-header" style="background: #0F294A; color: #fff; border-radius: 9px 9px 0 0;">
        <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
        <h4 class="modal-title" id="modal-siswa-title"><i class="fa fa-user-plus"></i> Tambah Data Siswa SMK Baru</h4>
      </div>
      <form id="form-siswa" action="<?= base_url('School_finance/simpan_siswa') ?>" method="POST">
        <input type="hidden" name="id" id="siswa_id" value="">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Nama Lengkap Siswa <span class="text-danger">*</span></label>
              <input type="text" name="name" id="siswa_name" class="form-control" required placeholder="Contoh: Muhammad Rizky Pratama">
            </div>
            <div class="col-md-3 form-group">
              <label>NIS <span class="text-danger">*</span></label>
              <input type="text" name="nis" id="siswa_nis" class="form-control" required placeholder="20260005">
            </div>
            <div class="col-md-3 form-group">
              <label>NISN Kemendikbud</label>
              <input type="text" name="nisn" id="siswa_nisn" class="form-control" placeholder="0081234505">
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 form-group">
              <label>Jurusan SMK <span class="text-danger">*</span></label>
              <select name="major_code" id="siswa_major_code" class="form-control" required>
                <?php foreach ($majors as $m): ?>
                  <option value="<?= $m['code'] ?>"><?= $m['code'] ?> - <?= htmlspecialchars($m['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label>Rombel / Kelas <span class="text-danger">*</span></label>
              <select name="kelas" id="siswa_kelas" class="form-control" required>
                <?php foreach ($classes as $c): ?>
                  <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nama']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label>Jenis Kelamin</label>
              <select name="sex" id="siswa_sex" class="form-control">
                <option value="Pria">Pria</option>
                <option value="Wanita">Wanita</option>
              </select>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Nama Orang Tua / Wali <span class="text-danger">*</span></label>
              <input type="text" name="wali" id="siswa_wali" class="form-control" required placeholder="Nama Ayah/Ibu/Wali">
            </div>
            <div class="col-md-6 form-group">
              <label>Email Wali Murid (Untuk Login Portal Wali)</label>
              <input type="email" name="parent_email" id="siswa_parent_email" class="form-control" placeholder="wali.siswa@gmail.com">
            </div>
          </div>
          <div class="row">
            <div class="col-md-5 form-group">
              <label>Status Beasiswa / KIP</label>
              <select name="scholarship_status" id="siswa_scholarship_status" class="form-control">
                <option value="REGULER">Reguler (Biaya Penuh)</option>
                <option value="KIP_SEKOLAH">KIP Sekolah (Bantuan Kemendikbud)</option>
                <option value="PRESTASI">Beasiswa Prestasi</option>
                <option value="YATIM_PIATU">Keringanan Yatim / Piatu</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label>Persentase Potongan SPP (%)</label>
              <input type="number" name="discount_percent" id="siswa_discount_percent" class="form-control" value="0" min="0" max="100" step="5">
            </div>
            <div class="col-md-3 form-group">
              <label>Status Siswa</label>
              <select name="status" id="siswa_status" class="form-control">
                <option value="Aktif">Aktif</option>
                <option value="Cuti">Cuti</option>
                <option value="Berhenti">Berhenti</option>
              </select>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Tempat Lahir</label>
              <input type="text" name="tempat" id="siswa_tempat" class="form-control" placeholder="Jakarta">
            </div>
            <div class="col-md-6 form-group">
              <label>Tanggal Lahir</label>
              <input type="date" name="tanggal" id="siswa_tanggal" class="form-control" value="2009-01-01">
            </div>
          </div>
          <div class="form-group">
            <label>Alamat Tempat Tinggal</label>
            <textarea name="alamat" id="siswa_alamat" class="form-control" rows="2" placeholder="Alamat domisili lengkap..."></textarea>
          </div>
        </div>
        <div class="modal-footer" style="background: #f8fafc; border-radius: 0 0 9px 9px;">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary" style="background: #0F294A; border-color: #0F294A;"><i class="fa fa-save"></i> Simpan Data Siswa</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function bukaModalTambahSiswa() {
    $('#form-siswa')[0].reset();
    $('#siswa_id').val('');
    $('#siswa_status').val('Aktif');
    $('#siswa_discount_percent').val('0');
    $('#modal-siswa-title').html('<i class="fa fa-user-plus"></i> Tambah Data Siswa SMK Baru');
    $('#modal-siswa').modal('show');
  }

  function editSiswa(s) {
    $('#siswa_id').val(s.id);
    $('#siswa_name').val(s.name);
    $('#siswa_nis').val(s.nis);
    $('#siswa_nisn').val(s.nisn || '');
    $('#siswa_major_code').val(s.major_code);
    $('#siswa_kelas').val(s.kelas);
    $('#siswa_sex').val(s.sex || 'Pria');
    $('#siswa_wali').val(s.wali || '');
    $('#siswa_parent_email').val(s.parent_email || '');
    $('#siswa_scholarship_status').val(s.scholarship_status || 'REGULER');
    $('#siswa_discount_percent').val(parseFloat(s.discount_percent) || 0);
    $('#siswa_status').val(s.status || 'Aktif');
    $('#siswa_tempat').val(s.tempat || '');
    $('#siswa_tanggal').val(s.tanggal || '2009-01-01');
    $('#siswa_alamat').val(s.alamat || '');
    $('#modal-siswa-title').html('<i class="fa fa-edit"></i> Edit Data Siswa: ' + s.name);
    $('#modal-siswa').modal('show');
  }

  function hapusSiswa(id, name) {
    Swal.fire({
      title: "Hapus Data Siswa?",
      text: "Apakah Anda yakin ingin menghapus siswa \"" + name + "\"?",
      type: "warning",
      showCancelButton: true,
      confirmButtonColor: "#dc2626",
      confirmButtonText: "Ya, Hapus!",
      cancelButtonText: "Batal"
    }).then(function(result) {
      if (result.value) {
        window.location.href = "<?= base_url('School_finance/hapus_siswa/') ?>" + id;
      }
    });
  }
</script>

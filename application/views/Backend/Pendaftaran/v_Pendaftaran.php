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

    <!-- TABEL 1: CALON SISWA PENDAFTAR -->
    <div class="box box-primary" style="border-top-color: #0F294A; border-radius: 8px;">
      <div class="box-header with-border" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
        <h3 class="box-title" style="font-weight: 700; color: #0F294A;">
          <i class="fa fa-user-plus"></i> Daftar Calon Siswa Baru (PPDB) &bull; Tarif Pendaftaran: <span class="text-success"><?= rupiah($bayar['nominal']) ?></span>
        </h3>
        <?php if (in_array((int)$role, [1, 2])): ?>
        <div class="box-tools" style="position: static;">
          <button type="button" data-toggle="modal" data-target="#modal-tambah" class="btn btn-primary btn-sm" style="background-color: #0F294A; border-color: #0F294A; border-radius: 5px;">
            <i class="fa fa-plus-circle"></i> Tambah Calon Siswa
          </button>
        </div>
        <?php endif; ?>
      </div>
      <div class="box-body">
        <div class="alert alert-info" style="font-size: 12.5px; border-radius: 6px; padding: 10px 14px; margin-bottom: 16px;">
          <i class="fa fa-info-circle"></i> <strong>Alur Pendaftaran PPDB:</strong> (1) Tambah calon siswa &rarr; (2) Klik <strong>Bayar</strong> untuk mencatat uang pendaftaran ke Kas Tunai &amp; Jurnal Otomatis &rarr; (3) Klik <strong>Masukkan Kelas</strong> untuk memindahkan calon siswa menjadi Siswa Aktif di menu <em>Data Siswa</em>.
        </div>
        <div class="table-responsive">
          <table class="table tabel table-bordered table-striped table-hover" style="width: 100%;">
            <thead style="background: #0F294A; color: #fff; font-size: 12.5px;">
              <tr>
                <th style="width: 36px;" class="text-center">No</th>
                <th>Nama Pendaftar</th>
                <th>NIS</th>
                <th>JK</th>
                <th>Nama Wali</th>
                <th>Alamat</th>
                <th class="text-center">Status Bayar</th>
                <th width="205" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($isi as $r): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td>
                  <strong style="color: #0F294A;"><?= htmlspecialchars($r->name) ?></strong><br>
                  <small class="text-muted"><?= htmlspecialchars($r->tempat) ?>, <?= htmlspecialchars($r->tanggal) ?></small>
                </td>
                <td><code><?= htmlspecialchars($r->nis) ?></code></td>
                <td><?= htmlspecialchars($r->sex) ?></td>
                <td><?= htmlspecialchars($r->wali) ?></td>
                <td><?= htmlspecialchars($r->alamat) ?></td>
                <td class="text-center">
                  <?php if ((int)$r->bayar === 0): ?>
                    <span class="label label-danger">Belum Bayar</span>
                  <?php else: ?>
                    <span class="label label-success" style="background-color: #0D6E52;">Lunas Pendaftaran</span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <?php if (in_array((int)$role, [1, 2])): ?>
                    <button type="button" class="btn btn-warning btn-xs" onclick='bukaModalUbah(<?= htmlspecialchars(json_encode($r), ENT_QUOTES, "UTF-8") ?>)' title="Edit Data"><i class="fa fa-pencil"></i> Ubah</button>
                    <?php if ((int)$r->bayar === 0): ?>
                      <button type="button" class="btn btn-success btn-xs" data-toggle="modal" data-target="#bayar-data<?= (int)$r->id ?>" title="Konfirmasi Pembayaran"><i class="fa fa-money"></i> Bayar</button>
                    <?php else: ?>
                      <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#kelas-data<?= (int)$r->id ?>" title="Masukkan ke Kelas Aktif"><i class="fa fa-building"></i> Kelas</button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#hapus-data<?= (int)$r->id ?>" title="Hapus Data"><i class="fa fa-trash-o"></i></button>
                  <?php else: ?>
                    <span class="text-muted" style="font-size: 11px;">Read-Only</span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- TABEL 2: RIWAYAT PEMBAYARAN UANG PENDAFTARAN -->
    <div class="box box-success" style="border-top-color: #0D6E52; border-radius: 8px;">
      <div class="box-header with-border">
        <h3 class="box-title" style="font-weight: 700; color: #0D6E52;"><i class="fa fa-history"></i> Riwayat Penerimaan Uang Pendaftaran Tercatat</h3>
      </div>
      <div class="box-body">
        <div class="table-responsive">
          <table class="table tabel table-bordered table-striped table-hover" style="width: 100%;">
            <thead style="background: #0D6E52; color: #fff; font-size: 12.5px;">
              <tr>
                <th style="width: 36px;" class="text-center">No</th>
                <th>Tanggal Pembayaran</th>
                <th>Nama Siswa / Pendaftar</th>
                <th class="text-right">Nominal Diterima</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($riwayat as $rw): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= date('d/m/Y', strtotime($rw->time ?: $rw->tanggal)) ?></td>
                <td><strong><?= htmlspecialchars($rw->siswa) ?></strong></td>
                <td class="text-right" style="color: #0D6E52; font-weight: 700;"><?= rupiah($rw->nominal) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah Calon Siswa -->
<div class="modal fade" id="modal-tambah" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 8px;">
      <div class="modal-header" style="background: #0F294A; color: #fff; border-radius: 8px 8px 0 0;">
        <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
        <h4 class="modal-title"><i class="fa fa-user-plus"></i> Form Pendaftaran Calon Siswa Baru</h4>
      </div>
      <?= form_open('Pendaftaran/Simpan', 'role="form"') ?>
      <div class="modal-body">
        <div class="form-group">
          <label>Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" required placeholder="Nama Lengkap Calon Siswa" autocomplete="off" name="nama" class="form-control">
        </div>
        <div class="row">
          <div class="col-md-6 form-group">
            <label>NIS Calon Siswa <span class="text-danger">*</span></label>
            <input type="text" onkeypress="return Angka(event)" required placeholder="Contoh: 20260005" autocomplete="off" name="nis" class="form-control">
          </div>
          <div class="col-md-6 form-group">
            <label>Jenis Kelamin <span class="text-danger">*</span></label>
            <select name="gender" required class="form-control">
              <option value="Pria">Pria</option>
              <option value="Wanita">Wanita</option>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 form-group">
            <label>Tempat Lahir <span class="text-danger">*</span></label>
            <input type="text" required placeholder="Contoh: Jakarta" autocomplete="off" name="tempat" class="form-control">
          </div>
          <div class="col-md-6 form-group">
            <label>Tanggal Lahir <span class="text-danger">*</span></label>
            <input type="date" required name="tanggal" value="2009-01-01" class="form-control">
          </div>
        </div>
        <div class="form-group">
          <label>Nama Orang Tua / Wali <span class="text-danger">*</span></label>
          <input type="text" required placeholder="Nama Wali Murid" autocomplete="off" name="wali" class="form-control">
        </div>
        <div class="form-group">
          <label>Alamat Lengkap <span class="text-danger">*</span></label>
          <input type="text" required placeholder="Alamat Domisili" autocomplete="off" name="alamat" class="form-control">
        </div>
      </div>
      <div class="modal-footer" style="background: #f8fafc; border-radius: 0 0 8px 8px;">
        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary" style="background: #0F294A; border-color: #0F294A;"><i class="fa fa-save"></i> Simpan Pendaftar</button>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>

<!-- Modal Ubah Calon Siswa (Perbaikan Modal Mati) -->
<div class="modal fade" id="modal-ubah-pendaftar" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 8px;">
      <div class="modal-header" style="background: #d97706; color: #fff; border-radius: 8px 8px 0 0;">
        <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
        <h4 class="modal-title"><i class="fa fa-pencil"></i> Edit Data Calon Siswa</h4>
      </div>
      <?= form_open('Pendaftaran/Ubah', 'role="form"') ?>
      <div class="modal-body">
        <input type="hidden" name="id" id="edit_pend_id">
        <div class="form-group">
          <label>Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" required id="edit_pend_nama" name="nama" class="form-control">
        </div>
        <div class="row">
          <div class="col-md-6 form-group">
            <label>NIS <span class="text-danger">*</span></label>
            <input type="text" onkeypress="return Angka(event)" required id="edit_pend_nis" name="nis" class="form-control">
          </div>
          <div class="col-md-6 form-group">
            <label>Jenis Kelamin <span class="text-danger">*</span></label>
            <select name="gender" id="edit_pend_gender" required class="form-control">
              <option value="Pria">Pria</option>
              <option value="Wanita">Wanita</option>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 form-group">
            <label>Tempat Lahir <span class="text-danger">*</span></label>
            <input type="text" required id="edit_pend_tempat" name="tempat" class="form-control">
          </div>
          <div class="col-md-6 form-group">
            <label>Tanggal Lahir <span class="text-danger">*</span></label>
            <input type="date" required id="edit_pend_tanggal" name="tanggal" class="form-control">
          </div>
        </div>
        <div class="form-group">
          <label>Nama Orang Tua / Wali <span class="text-danger">*</span></label>
          <input type="text" required id="edit_pend_wali" name="wali" class="form-control">
        </div>
        <div class="form-group">
          <label>Alamat Lengkap <span class="text-danger">*</span></label>
          <input type="text" required id="edit_pend_alamat" name="alamat" class="form-control">
        </div>
      </div>
      <div class="modal-footer" style="background: #f8fafc; border-radius: 0 0 8px 8px;">
        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-warning"><i class="fa fa-save"></i> Perbarui Data</button>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>

<!-- Modal Aksi Per Calon Siswa (Hapus, Bayar, Masukkan Kelas) -->
<?php foreach ($isi as $e): ?>
<div class="modal fade" id="hapus-data<?= (int)$e->id ?>" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content" style="border-radius: 8px;">
      <?= form_open('Pendaftaran/Hapus') ?>
      <div class="modal-header" style="background: #dc2626; color: #fff; border-radius: 8px 8px 0 0;">
        <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
        <h4 class="modal-title"><i class="fa fa-trash-o"></i> Hapus Calon Siswa</h4>
      </div>
      <div class="modal-body">
        <input type="hidden" value="<?= (int)$e->id ?>" name="id">
        <p>Apakah Anda yakin ingin menghapus pendaftar <strong><?= htmlspecialchars($e->name) ?></strong>?</p>
      </div>
      <div class="modal-footer" style="background: #f8fafc; border-radius: 0 0 8px 8px;">
        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash-o"></i> Hapus</button>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>

<div class="modal fade" id="kelas-data<?= (int)$e->id ?>" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 8px;">
      <?= form_open('Pendaftaran/Kelas') ?>
      <div class="modal-header" style="background: #0284c7; color: #fff; border-radius: 8px 8px 0 0;">
        <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
        <h4 class="modal-title"><i class="fa fa-building"></i> Penempatan Kelas Siswa Baru</h4>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" value="<?= (int)$e->id ?>">
        <p>Masukkan calon siswa <strong><?= htmlspecialchars($e->name) ?></strong> (NIS: <code><?= htmlspecialchars($e->nis) ?></code>) ke kelas aktif:</p>
        <div class="form-group">
          <label>Kompetensi Keahlian / Jurusan <span class="text-danger">*</span></label>
          <select name="major_code" class="form-control" required>
            <?php foreach ($majors as $mj): ?>
              <option value="<?= htmlspecialchars($mj->code) ?>"><?= htmlspecialchars($mj->code . ' - ' . $mj->name) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Pilih Kelas / Rombel <span class="text-danger">*</span></label>
          <select name="kelas" class="form-control" required>
            <option value="">-- Pilih Kelas --</option>
            <?php foreach ($classes as $key): ?>
              <option value="<?= (int)$key->id ?>"><?= htmlspecialchars($key->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer" style="background: #f8fafc; border-radius: 0 0 8px 8px;">
        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-info"><i class="fa fa-check"></i> Masukkan ke Data Siswa</button>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>

<div class="modal fade" id="bayar-data<?= (int)$e->id ?>" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 8px;">
      <?= form_open('Pendaftaran/Bayar') ?>
      <div class="modal-header" style="background: #0D6E52; color: #fff; border-radius: 8px 8px 0 0;">
        <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
        <h4 class="modal-title"><i class="fa fa-money"></i> Konfirmasi Pembayaran Uang Pendaftaran</h4>
      </div>
      <div class="modal-body">
        <input type="hidden" value="<?= (int)$e->id ?>" name="id">
        <input type="hidden" value="<?= htmlspecialchars($e->name) ?>" name="nama">
        <input type="hidden" value="<?= (float)$bayar['nominal'] ?>" name="harga">
        <p style="font-size: 14px;">
          Konfirmasi penerimaan uang pendaftaran untuk calon siswa:<br>
          <strong><?= htmlspecialchars($e->name) ?></strong> (NIS: <code><?= htmlspecialchars($e->nis) ?></code>)
        </p>
        <div class="well text-center" style="margin-bottom: 0; background: #ecfdf5; border-color: #a7f3d0;">
          <small class="text-muted">NOMINAL PEMBAYARAN PENDAFTARAN</small>
          <h3 style="margin: 4px 0 0; color: #0D6E52; font-weight: 800;"><?= rupiah($bayar['nominal']) ?></h3>
        </div>
      </div>
      <div class="modal-footer" style="background: #f8fafc; border-radius: 0 0 8px 8px;">
        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-success" style="background: #0D6E52; border-color: #0D6E52;"><i class="fa fa-check-circle"></i> Konfirmasi Lunas &amp; Jurnal</button>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>
<?php endforeach; ?>

<script>
  function bukaModalUbah(r) {
    $('#edit_pend_id').val(r.id);
    $('#edit_pend_nama').val(r.name);
    $('#edit_pend_nis').val(r.nis);
    $('#edit_pend_gender').val(r.sex || 'Pria');
    $('#edit_pend_tempat').val(r.tempat || '');
    $('#edit_pend_tanggal').val(r.tanggal || '2009-01-01');
    $('#edit_pend_wali').val(r.wali || '');
    $('#edit_pend_alamat').val(r.alamat || '');
    $('#modal-ubah-pendaftar').modal('show');
  }
</script>

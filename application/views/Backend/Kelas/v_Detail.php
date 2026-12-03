<div class="row">
  <div class="col-xs-12">
    <?= form_open('Kelas/Pindah') ?>
    <div class="box box-primary" style="border-top-color: #0F294A; border-radius: 8px;">
      <div class="box-header with-border" style="display: flex; justify-content: space-between; align-items: center;">
        <h3 class="box-title" style="font-weight: 700; color: #0F294A;"><i class="fa fa-users"></i> <?= htmlspecialchars($judul) ?></h3>
        <a href="<?= base_url('Kelas') ?>" class="btn btn-default btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data Kelas</a>
      </div>
      <div class="box-body">
        <div class="table-responsive">
          <table class="tabel table table-bordered table-striped table-hover" style="width: 100%;">
            <thead style="background: #0F294A; color: #fff; font-size: 12.5px;">
              <tr>
                <th style="width: 36px;" class="text-center">#</th>
                <th>Nama Siswa</th>
                <th>NIS</th>
                <th>Jenis Kelamin</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($siswa as $key): ?>
              <tr>
                <td class="text-center">
                  <?php if (!empty($can_edit)): ?>
                    <input class="form-check" type="checkbox" name="id[]" value="<?= (int)$key->id ?>">
                  <?php else: ?>
                    &bull;
                  <?php endif; ?>
                </td>
                <td><strong><?= htmlspecialchars($key->name) ?></strong></td>
                <td><code><?= htmlspecialchars($key->nis) ?></code></td>
                <td><?= htmlspecialchars($key->sex) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <?php if (!empty($can_edit)): ?>
        <?php $kls = $this->db->select('id, nama')->where('id !=', (int)$kelas_id)->get('kelas')->result(); ?>
        <div class="row" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #e2e8f0;">
          <div class="col-sm-4">
            <label style="font-size: 12px;">Pindahkan Siswa Terpilih ke Kelas:</label>
            <select name="kelas" class="form-control input-sm" required>
              <option value="">-- Pilih Kelas Tujuan --</option>
              <?php foreach ($kls as $key): ?>
                <option value="<?= (int)$key->id ?>"><?= htmlspecialchars($key->nama) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-sm-3" style="margin-top: 23px;">
            <button type="submit" class="btn btn-primary btn-sm" style="background: #0F294A; border-color: #0F294A;">
              <i class="fa fa-exchange"></i> Pindahkan Kelas
            </button>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <?= form_close() ?>
  </div>
</div>

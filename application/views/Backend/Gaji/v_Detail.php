<div class="row">
  <div class="col-xs-12">
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible" style="border-radius: 6px;">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <i class="fa fa-check-circle"></i> <?= $this->session->flashdata('success'); ?>
      </div>
    <?php endif; ?>

    <div class="box box-primary" style="border-top-color: #0F294A; border-radius: 8px;">
      <div class="box-header with-border" style="display: flex; justify-content: space-between; align-items: center;">
        <h3 class="box-title" style="font-weight: 700; color: #0F294A;">
          <i class="fa fa-user"></i> Riwayat Gaji Guru: <strong><?= htmlspecialchars(get_guru($guru_id)) ?></strong>
        </h3>
        <a href="<?= base_url('Gaji') ?>" class="btn btn-default btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Daftar Gaji</a>
      </div>
      <div class="box-body">
        <div class="table-responsive">
          <table class="table tabel table-bordered table-striped table-hover" style="width: 100%;">
            <thead style="background: #0F294A; color: #fff; font-size: 12.5px;">
              <tr>
                <th style="width: 36px;" class="text-center">No</th>
                <th>Tanggal Penerimaan</th>
                <th>Periode</th>
                <th>Jumlah Jam</th>
                <th class="text-right">Tarif / Jam</th>
                <th class="text-right">Total Gaji</th>
                <?php if (!empty($can_pay)): ?>
                <th width="90" class="text-center">Aksi</th>
                <?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($isi as $v): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= tanggal($v->tanggal, 'bln') . ' - ' . jam($v->tanggal) . ' WIB' ?></td>
                <td><span class="label label-primary" style="background: #0F294A;"><?= htmlspecialchars($v->periode) ?></span></td>
                <td><?= (int)$v->jam . ' Jam' ?></td>
                <td class="text-right"><?= rupiah($v->nominal) ?></td>
                <td class="text-right" style="color: #dc2626; font-weight: 700;"><?= rupiah((float)$v->jam * (float)$v->nominal) ?></td>
                <?php if (!empty($can_pay)): ?>
                <td class="text-center">
                  <button type="button" class="btn btn-xs btn-danger" onclick="hapusGaji(<?= (int)$v->id ?>, '<?= htmlspecialchars(addslashes($v->periode), ENT_QUOTES, 'UTF-8') ?>')" title="Batalkan &amp; Hapus Pembayaran Gaji">
                    <i class="fa fa-trash"></i> Hapus
                  </button>
                </td>
                <?php endif; ?>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function hapusGaji(id, periode) {
    Swal.fire({
      title: 'Batalkan Pembayaran Gaji?',
      text: 'Catatan gaji periode "' + periode + '" akan dihapus, saldo Bank SPP dikembalikan, dan jurnal terkait dibatalkan.',
      type: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc2626',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then(function(result){
      if (result.value) {
        window.location.href = "<?= base_url('Gaji/Hapus/') ?>" + id;
      }
    });
  }
</script>

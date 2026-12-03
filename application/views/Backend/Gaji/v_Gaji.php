<script type="text/javascript">
  function TotalGaji(){
    var gaji = parseFloat($('#gaji').val()) || 0;
    var jam  = parseFloat($('#jam').val()) || 0;
    var sum  = gaji * jam;
    $('#jumlah').val('Rp ' + Math.round(sum).toLocaleString('id-ID'));
  }
</script>

<div class="row">
  <div class="col-xs-12">
    <div class="box box-primary" style="border-top-color: #0F294A; border-radius: 8px;">
      <div class="box-header with-border" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <h3 class="box-title" style="font-weight: 700; color: #0F294A;">
          <i class="fa fa-calculator"></i> Pembayaran Gaji &amp; Honor Guru &bull; Tarif: <span class="text-success"><?= rupiah($tarif_jam ?? 40000) ?>/Jam</span>
        </h3>
        <?php if (!empty($can_pay)): ?>
        <div class="box-tools" style="position: static;">
          <button type="button" onclick="Tambah()" class="btn btn-primary btn-sm" style="background-color: #0F294A; border-color: #0F294A; border-radius: 5px;">
            <i class="fa fa-plus-circle"></i> Input Pembayaran Gaji Guru
          </button>
        </div>
        <?php endif; ?>
      </div>
      <div class="box-body">
        <div class="alert alert-info" style="font-size: 12.5px; border-radius: 6px; padding: 10px 14px; margin-bottom: 16px;">
          <i class="fa fa-info-circle"></i> Pembayaran honor guru dihitung otomatis (<strong>Jam Mengajar &times; Tarif/Jam</strong>), memotong saldo <strong>Bank Giro Operasional SPP &amp; Yayasan (1-1201)</strong>, dan langsung membentuk Jurnal Beban Honor (<code>5-1301</code>) di Rekap ISAK 35 &amp; BKU.
        </div>
        <div class="table-responsive">
          <table id="list-data" class="table table-bordered table-striped table-hover" style="width: 100%;">
            <thead style="background: #0F294A; color: #fff; font-size: 12.5px;">
              <tr>
                <th style="width: 36px;" class="text-center">No</th>
                <th>Nama Guru</th>
                <th>NIP</th>
                <th>JK</th>
                <th>No. HP</th>
                <th class="text-right">Total Honor Diterima</th>
                <th width="130" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Pembayaran Gaji -->
<div class="modal fade" id="modal-form" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 8px;">
      <div class="modal-header" style="background-color: #0F294A; color: #fff; border-radius: 8px 8px 0 0;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" style="font-weight: 700;"></h4>
      </div>
      <?= form_open('', 'role="form" id="form"') ?>
      <div class="modal-body">
        <input type="hidden" id="gaji" name="gaji" value="<?= (float)($tarif_jam ?? 40000) ?>">
        <div class="form-group">
          <label class="control-label">Nama Guru <span class="text-danger">*</span></label>
          <?php $kls = $this->db->select('id, name, nip')->order_by('name', 'ASC')->get('guru')->result(); ?>
          <select name="guru" required class="form-control">
            <option value="">-- Pilih Guru --</option>
            <?php foreach ($kls as $key): ?>
              <option value="<?= (int)$key->id ?>"><?= htmlspecialchars($key->name . ' (NIP: ' . $key->nip . ')') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="control-label">Periode Bulan Gaji <span class="text-danger">*</span></label>
          <?php
            $t = date('Y');
            $b = array('Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
            $curBulan = bulan((int)date('n')) . '-' . $t;
          ?>
          <select name="bulan" required class="form-control">
            <option value="">-- Pilih Periode --</option>
            <?php foreach ($b as $i): $val = $i . '-' . $t; ?>
              <option value="<?= $val ?>" <?= ($val === $curBulan) ? 'selected' : '' ?>><?= $val ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row">
          <div class="col-md-6 form-group">
            <label class="control-label">Jumlah Jam Mengajar <span class="text-danger">*</span></label>
            <input type="number" required min="1" max="200" id="jam" oninput="TotalGaji()" placeholder="Contoh: 20" autocomplete="off" name="jam" class="form-control">
          </div>
          <div class="col-md-6 form-group">
            <label class="control-label">Total Gaji Dibayarkan</label>
            <input type="text" readonly id="jumlah" placeholder="Rp 0" class="form-control" style="font-weight: 700; color: #0D6E52; background: #ecfdf5;">
          </div>
        </div>
      </div>
      <div class="modal-footer" style="background: #f8fafc; border-radius: 0 0 8px 8px;">
        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
        <button type="submit" id="simpan" class="btn btn-primary" style="background-color: #0F294A; border-color: #0F294A;"><i class="fa fa-check"></i> Bayar &amp; Jurnal Gaji</button>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>

<script type="text/javascript">
  var table;
  $(document).ready(function(){
    $.fn.dataTableExt.oApi.fnPagingInfo = function(oSettings){
      return {
        "iStart": oSettings._iDisplayStart,
        "iEnd": oSettings.fnDisplayEnd(),
        "iLength": oSettings._iDisplayLength,
        "iTotal": oSettings.fnRecordsTotal(),
        "iFilteredTotal": oSettings.fnRecordsDisplay(),
        "iPage": Math.ceil(oSettings._iDisplayStart / oSettings._iDisplayLength),
        "iTotalPages": Math.ceil(oSettings.fnRecordsDisplay() / oSettings._iDisplayLength)
      };
    };

    table = $("#list-data").DataTable({
      oLanguage: {
        sSearch       :"<i class='fa fa-search fa-fw'></i> Cari: ",
        sLengthMenu   :"Tampilkan _MENU_ data",
        sInfo         :"Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
        sInfoFiltered :"(disaring dari _MAX_ total data)",
        sZeroRecords  :"Data tidak ditemukan",
        sEmptyTable   :"Belum ada data guru.",
        sInfoEmpty    :"Menampilkan 0 sampai 0 data",
        sProcessing   :"Sedang memproses...",
        oPaginate: { sPrevious :"Sebelumnya", sNext :"Selanjutnya", sFirst :"Pertama", sLast :"Terakhir" }
      },
      processing: true,
      serverSide: true,
      autoWidth: false,
      ajax: { "url": "<?= base_url('Gaji/getData') ?>", "type": "POST" },
      columns: [
        { "data": "id", "orderable": false, "searchable": false, "className": "text-center" },
        { "data": "name" },
        { "data": "nip" },
        { "data": "sex" },
        { "data": "number" },
        {
          "data": "total_diterima",
          "className": "text-right",
          "render": function(data) {
            var num = parseFloat(data) || 0;
            return '<strong style="color: #dc2626;">Rp ' + Math.round(num).toLocaleString('id-ID') + '</strong>';
          }
        },
        { "data": "view", "orderable": false, "searchable": false, "className": "text-center" }
      ],
      order: [[1, 'asc']],
      rowCallback: function(row, data, iDisplayIndex) {
        var info = this.fnPagingInfo();
        var index = info.iPage * info.iLength + (iDisplayIndex + 1);
        $('td:eq(0)', row).html(index);
      }
    });

    $('#form').validate({
      errorElement: 'div',
      errorClass: 'help-block',
      highlight: function (e) { $(e).closest('.form-group').addClass('has-error'); },
      success: function (e) { $(e).closest('.form-group').removeClass('has-error'); $(e).remove(); },
      submitHandler: function () {
        $('#simpan').html('<i class="fa fa-spinner fa-spin"></i> Memproses...').attr('disabled', true);
        $.ajax({
          url: '<?= base_url('Gaji/Simpan') ?>',
          type: "POST",
          data: $('#form').serialize(),
          dataType: "JSON",
          success: function(data){
            $('#simpan').html('<i class="fa fa-check"></i> Bayar &amp; Jurnal Gaji').attr('disabled', false);
            if (data.status) {
              $('#modal-form').modal('hide');
              reload();
              Swal.fire('Berhasil!', data.message || 'Pembayaran gaji berhasil dicatat.', 'success');
            } else {
              Swal.fire('Peringatan!', data.message || 'Pembayaran gaji periode ini sudah dilakukan.', 'warning');
            }
          },
          error: function(jqXHR){
            var msg = (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Terjadi kesalahan pada sistem.';
            $('#simpan').html('<i class="fa fa-check"></i> Bayar &amp; Jurnal Gaji').attr('disabled', false);
            Swal.fire('Gagal!', msg, 'error');
          }
        });
      }
    });
  });

  function reload(){ table.ajax.reload(null, false); }
  function Detail(id){ document.location.href = "<?= base_url('Gaji/Detail/') ?>" + id; }

  function Tambah(){
    $('#form')[0].reset();
    $('#jumlah').val('');
    $('.form-group').removeClass('has-error');
    $('.help-block').remove();
    $('.modal-title').html('<i class="fa fa-money"></i> Form Pembayaran Gaji &amp; Honor Guru');
    $('#modal-form').modal('show');
    $.ajax({
      url: "<?= base_url('Gaji/getGaji') ?>",
      type: "GET",
      dataType: "JSON",
      success: function(data){
        if (data) $('#gaji').val(data);
      }
    });
  }
</script>

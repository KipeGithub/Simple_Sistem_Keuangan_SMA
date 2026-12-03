<div class="row">
  <div class="col-xs-12">
    <div class="box box-primary" style="border-top-color: #0F294A; border-radius: 8px;">
      <div class="box-header with-border" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <div>
          <h3 class="box-title" style="font-weight: 700; color: #0F294A;">
            <i class="fa fa-money"></i> Data Kas Masuk Lainnya (Di Luar SPP)
          </h3>
          <span class="label label-success" style="margin-left: 10px; font-size: 12px; background-color: #0D6E52;">
            Total Tercatat: <span id="badge-total-masuk"><?= rupiah($total_masuk ?? 0) ?></span>
          </span>
        </div>
        <?php if (!empty($can_edit)): ?>
        <div class="box-tools" style="position: static;">
          <button type="button" onclick="Tambah()" class="btn btn-primary btn-sm" style="background-color: #0F294A; border-color: #0F294A; border-radius: 5px;">
            <i class="fa fa-plus-circle"></i> Tambah Pemasukan Baru
          </button>
        </div>
        <?php endif; ?>
      </div>
      <div class="box-body">
        <div class="alert alert-info" style="font-size: 12.5px; border-radius: 6px; padding: 10px 14px; margin-bottom: 16px;">
          <i class="fa fa-info-circle"></i> Setiap pemasukan <strong>Dana BOS</strong> otomatis masuk ke <em>Bank Rekening Khusus Dana BOS (1-1202)</em>, sedangkan pemasukan lainnya (Sewa Kantin, Donasi, dll.) otomatis masuk ke <em>Kas Tunai Bendahara (1-1101)</em> dan langsung tercatat di BKU, Jurnal Double-Entry, serta Rekap ISAK 35.
        </div>
        <div class="table-responsive">
          <table id="list-data" class="table table-bordered table-striped table-hover" style="width: 100%;">
            <thead style="background: #0F294A; color: #fff; font-size: 12.5px;">
              <tr>
                <th style="width: 40px;" class="text-center">No</th>
                <th style="width: 105px;">Tanggal</th>
                <th style="width: 160px;">Jenis Pemasukan</th>
                <th>Keterangan / Uraian</th>
                <th style="width: 165px;" class="text-right">Nominal Pemasukan</th>
                <th style="width: 135px;" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah / Edit -->
<div class="modal fade" id="modal-form" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 8px;">
      <div class="modal-header" style="background-color: #0F294A; color: #ffffff; border-radius: 8px 8px 0 0;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.9;">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" style="font-weight: 700;"></h4>
      </div>
      <?= form_open('', 'role="form" id="form"') ?>
      <div class="modal-body">
        <input type="hidden" name="id" value="">
        <div class="form-group">
          <label class="control-label">Nominal Pemasukan (Rp) <span class="text-danger">*</span></label>
          <input type="number" required min="1" step="1000" placeholder="Contoh: 1500000" autocomplete="off" name="nominal" class="form-control" style="border-radius: 6px;">
        </div>
        <div class="form-group">
          <label class="control-label">Jenis Pemasukan <span class="text-danger">*</span></label>
          <select name="jenis" required class="form-control" style="border-radius: 6px;">
            <option value="">-- Pilih Jenis Pemasukan --</option>
            <option value="Dana BOS">Dana BOS</option>
            <option value="Dana BOP">Dana BOP</option>
            <option value="Sewa Kantin/Koperasi">Sewa Kantin / Koperasi</option>
            <option value="Sumbangan / Donasi">Sumbangan / Donasi</option>
            <option value="Sewa Aula / Gedung">Sewa Aula / Gedung</option>
            <option value="Penjualan Produk Praktik SMK">Penjualan Produk Praktik SMK</option>
            <option value="Lainnya">Lainnya</option>
          </select>
        </div>
        <div class="form-group">
          <label class="control-label">Keterangan / Uraian <span class="text-danger">*</span></label>
          <textarea required placeholder="Rincian sumber atau peruntukan penerimaan kas..." autocomplete="off" name="keterangan" rows="3" class="form-control" style="border-radius: 6px;"></textarea>
        </div>
      </div>
      <div class="modal-footer" style="background: #f8fafc; border-radius: 0 0 8px 8px;">
        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
        <button type="submit" id="simpan" class="btn btn-primary" style="background-color: #0F294A; border-color: #0F294A;">
          <i class="fa fa-save"></i> Simpan Data
        </button>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>

<script type="text/javascript">
  var canEdit = <?= !empty($can_edit) ? 'true' : 'false' ?>;
  var label;
  var table;

  function escapeHtml(str) {
    return String(str || '').replace(/[&<>"']/g, function(m) {
      return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[m];
    });
  }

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
        sEmptyTable   :"Data kas masuk lainnya masih kosong.",
        sInfoEmpty    :"Menampilkan 0 sampai 0 data",
        sProcessing   :"Sedang memproses...",
        oPaginate: {
          sPrevious :"Sebelumnya",
          sNext     :"Selanjutnya",
          sFirst    :"Pertama",
          sLast     :"Terakhir"
        }
      },
      processing: true,
      serverSide: true,
      autoWidth: false,
      ajax: {
        "url": "<?= base_url('Lainnya/getData') ?>",
        "type": "POST"
      },
      columns: [
        { "data": "id", "orderable": false, "searchable": false, "className": "text-center" },
        { "data": "Tgl" },
        {
          "data": "jenis",
          "render": function(data) {
            var cls = (data === 'Dana BOS') ? 'label-warning' : 'label-info';
            return '<span class="label ' + cls + '" style="font-size: 11px;">' + escapeHtml(data || 'Lainnya') + '</span>';
          }
        },
        {
          "data": "keterangan",
          "render": function(data) {
            return data ? '<strong>' + escapeHtml(data) + '</strong>' : '<em class="text-muted">-</em>';
          }
        },
        {
          "data": "nominal",
          "className": "text-right",
          "render": function(data) {
            var num = parseFloat(data) || 0;
            return '<strong style="color: #0D6E52; font-size: 13.5px;">Rp ' + Math.round(num).toLocaleString('id-ID') + '</strong>';
          }
        },
        {
          "data": "id",
          "orderable": false,
          "searchable": false,
          "className": "text-center",
          "render": function(data) {
            if (!canEdit) {
              return '<span class="text-muted" style="font-size:11px;">Read-Only</span>';
            }
            return '<button type="button" class="btn btn-xs btn-warning" onclick="Edit(' + data + ')" title="Edit Data" style="margin-right: 4px;"><i class="fa fa-edit"></i> Edit</button>' +
                   '<button type="button" class="btn btn-xs btn-danger" onclick="Hapus(' + data + ')" title="Hapus Data"><i class="fa fa-trash"></i> Hapus</button>';
          }
        }
      ],
      order: [[0, 'desc']],
      rowCallback: function(row, data, iDisplayIndex) {
        var info = this.fnPagingInfo();
        var index = info.iPage * info.iLength + (iDisplayIndex + 1);
        $('td:eq(0)', row).html(index);
      }
    });

    $('#form').validate({
      errorElement: 'div',
      errorClass: 'help-block',
      focusInvalid: false,
      highlight: function (e) {
        $(e).closest('.form-group').addClass('has-error');
      },
      success: function (e) {
        $(e).closest('.form-group').removeClass('has-error');
        $(e).remove();
      },
      submitHandler: function () {
        $('#simpan').html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...').attr('disabled', true);
        var formData = new FormData($('#form')[0]);
        $.ajax({
          url: '<?= base_url('Lainnya/Simpan') ?>',
          type: "POST",
          data: formData,
          contentType: false,
          processData: false,
          dataType: "JSON",
          success: function (data) {
            if (data.status) {
              $('#modal-form').modal('hide');
              ReloadTable();
              if (data.total_masuk) $('#badge-total-masuk').text(data.total_masuk);
              Swal.fire("Berhasil!", "Data kas masuk lainnya berhasil disimpan & dijurnal.", "success");
            } else {
              Swal.fire("Peringatan!", data.message || "Gagal menyimpan data.", "warning");
            }
            $('#simpan').html('<i class="fa fa-save"></i> Simpan Data').attr('disabled', false);
          },
          error: function (jqXHR) {
            var msg = (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : "Terjadi kesalahan pada sistem.";
            Swal.fire("Gagal!", msg, "error");
            $('#simpan').html('<i class="fa fa-save"></i> Simpan Data').attr('disabled', false);
          }
        });
      }
    });
  });

  function ReloadTable(){
    table.ajax.reload(null, false);
  }

  function Tambah(){
    label = 'simpan';
    $('#form')[0].reset();
    $('.form-group').removeClass('has-error');
    $('.help-block').remove();
    $('[name="id"]').val('');
    $('.modal-title').html('<i class="fa fa-plus-circle"></i> Tambah Data Pemasukan Kas Lainnya');
    $('#modal-form').modal('show');
  }

  function Edit(id){
    label = 'ubah';
    $('#form')[0].reset();
    $('.form-group').removeClass('has-error');
    $('.help-block').remove();

    $.ajax({
      url: "<?= base_url('Lainnya/edit/') ?>" + id,
      type: "GET",
      dataType: "JSON",
      success: function(data){
        if (!data) {
          Swal.fire("Error!", "Data tidak ditemukan.", "error");
          return;
        }
        $('[name="id"]').val(data.id);
        $('[name="nominal"]').val(Math.round(parseFloat(data.nominal) || 0));
        $('[name="jenis"]').val(data.jenis);
        $('[name="keterangan"]').val(data.keterangan);
        $('.modal-title').html('<i class="fa fa-edit"></i> Edit Data Pemasukan Kas Lainnya');
        $('#modal-form').modal('show');
      },
      error: function (){
        Swal.fire("Error!", "Gagal mengambil data dari server.", "error");
      }
    });
  }

  function Hapus(id){
    Swal.fire({
      title: "Hapus Pemasukan Kas Ini?",
      text: "Data yang dihapus akan otomatis menyesuaikan saldo kas & menghapus jurnal terkait!",
      type: "warning",
      showCancelButton: true,
      confirmButtonColor: "#dc2626",
      confirmButtonText: "Ya, Hapus!",
      cancelButtonText: "Batal"
    }).then(function(result){
      if (result.value) {
        $.ajax({
          url: "<?= base_url('Lainnya/Hapus/') ?>" + id,
          type: "POST",
          dataType: "JSON",
          success: function(data){
            if (data.status) {
              ReloadTable();
              if (data.total_masuk) $('#badge-total-masuk').text(data.total_masuk);
              Swal.fire("Terhapus!", "Data berhasil dihapus dan saldo kas disesuaikan.", "success");
            } else {
              Swal.fire("Gagal!", data.message || "Gagal menghapus data.", "error");
            }
          },
          error: function (jqXHR){
            var msg = (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : "Terjadi kesalahan saat menghapus data.";
            Swal.fire("Gagal!", msg, "error");
          }
        });
      }
    });
  }
</script>

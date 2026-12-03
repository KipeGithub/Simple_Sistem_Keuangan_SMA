<div class="row">
  <div class="col-xs-12">
    <div class="box box-danger" style="border-top-color: #dc2626; border-radius: 8px;">
      <div class="box-header with-border" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <div>
          <h3 class="box-title" style="font-weight: 700; color: #0F294A;">
            <i class="fa fa-cart-plus text-red"></i> Data Pengeluaran Operasional Sekolah
          </h3>
          <span class="label label-danger" style="margin-left: 10px; font-size: 12px;">
            Total Pengeluaran: <span id="badge-total-keluar"><?= rupiah($total_keluar ?? 0) ?></span>
          </span>
        </div>
        <?php if (!empty($can_edit)): ?>
        <div class="box-tools" style="position: static;">
          <button type="button" onclick="Tambah()" class="btn btn-danger btn-sm" style="border-radius: 5px;">
            <i class="fa fa-plus-circle"></i> Catat Pengeluaran Baru
          </button>
        </div>
        <?php endif; ?>
      </div>
      <div class="box-body">
        <div class="alert alert-warning" style="font-size: 12.5px; border-radius: 6px; padding: 10px 14px; margin-bottom: 16px;">
          <i class="fa fa-info-circle"></i> Setiap pengeluaran operasional (ATK, Listrik/Internet, Inventaris) otomatis memotong saldo <strong>Kas Tunai Bendahara (1-1101)</strong>, memperbarui Dasbor, serta tercatat otomatis di BKU, Jurnal Double-Entry, dan Laporan Aktivitas ISAK 35.
        </div>
        <div class="table-responsive">
          <table id="list-data" class="table table-bordered table-striped table-hover" style="width: 100%;">
            <thead style="background: #0F294A; color: #fff; font-size: 12.5px;">
              <tr>
                <th style="width: 40px;" class="text-center">No</th>
                <th style="width: 105px;">Tanggal</th>
                <th style="width: 170px;">Jenis Pengeluaran</th>
                <th>Keterangan / Uraian Belanja</th>
                <th style="width: 165px;" class="text-right">Nominal Keluar</th>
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

<!-- Modal Tambah / Edit Pengeluaran -->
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
          <label class="control-label">Nominal Pengeluaran (Rp) <span class="text-danger">*</span></label>
          <input type="number" required min="1" step="1000" placeholder="Contoh: 250000" autocomplete="off" name="nominal" class="form-control" style="border-radius: 6px;">
        </div>
        <div class="form-group">
          <label class="control-label">Jenis Pengeluaran <span class="text-danger">*</span></label>
          <select name="jenis" required class="form-control" style="border-radius: 6px;">
            <option value="">-- Pilih Jenis Pengeluaran --</option>
            <option value="ATK">ATK (Alat Tulis Kantor)</option>
            <option value="Operasional">Operasional (Listrik / Air / Internet)</option>
            <option value="Belanja Aset (Inventaris)">Belanja Aset (Inventaris &amp; Sarpras)</option>
            <option value="Kegiatan Sekolah">Kegiatan Sekolah / Ekstrakurikuler</option>
            <option value="Lainnya">Lainnya</option>
          </select>
        </div>
        <div class="form-group">
          <label class="control-label">Keterangan / Uraian <span class="text-danger">*</span></label>
          <textarea required placeholder="Rincian kebutuhan atau bukti nota pengeluaran..." autocomplete="off" name="keterangan" rows="3" class="form-control" style="border-radius: 6px;"></textarea>
        </div>
      </div>
      <div class="modal-footer" style="background: #f8fafc; border-radius: 0 0 8px 8px;">
        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
        <button type="submit" id="simpan" class="btn btn-primary" style="background-color: #0F294A; border-color: #0F294A;">
          <i class="fa fa-save"></i> Simpan Pengeluaran
        </button>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>

<script type="text/javascript">
  var canEdit = <?= !empty($can_edit) ? 'true' : 'false' ?>;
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
        sEmptyTable   :"Belum ada data pengeluaran operasional.",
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
        "url": "<?= base_url('Pengeluaran/getData') ?>",
        "type": "POST"
      },
      columns: [
        { "data": "id", "orderable": false, "searchable": false, "className": "text-center" },
        { "data": "Tgl" },
        {
          "data": "jenis",
          "render": function(data) {
            return '<span class="label label-warning" style="font-size: 11px;">' + escapeHtml(data || 'Operasional') + '</span>';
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
            return '<strong style="color: #dc2626; font-size: 13.5px;">Rp ' + Math.round(num).toLocaleString('id-ID') + '</strong>';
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
      highlight: function (e) { $(e).closest('.form-group').addClass('has-error'); },
      success: function (e) { $(e).closest('.form-group').removeClass('has-error'); $(e).remove(); },
      submitHandler: function () {
        $('#simpan').html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...').attr('disabled', true);
        $.ajax({
          url: '<?= base_url('Pengeluaran/Simpan') ?>',
          type: "POST",
          data: $('#form').serialize(),
          dataType: "JSON",
          success: function (data) {
            if (data.status) {
              $('#modal-form').modal('hide');
              ReloadTable();
              if (data.total_keluar) $('#badge-total-keluar').text(data.total_keluar);
              Swal.fire("Berhasil!", "Data pengeluaran operasional berhasil disimpan & dijurnal.", "success");
            } else {
              Swal.fire("Peringatan!", data.message || "Gagal menyimpan data.", "warning");
            }
            $('#simpan').html('<i class="fa fa-save"></i> Simpan Pengeluaran').attr('disabled', false);
          },
          error: function (jqXHR) {
            var msg = (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : "Terjadi kesalahan pada sistem.";
            Swal.fire("Gagal!", msg, "error");
            $('#simpan').html('<i class="fa fa-save"></i> Simpan Pengeluaran').attr('disabled', false);
          }
        });
      }
    });
  });

  function ReloadTable(){
    table.ajax.reload(null, false);
  }

  function Tambah(){
    $('#form')[0].reset();
    $('.form-group').removeClass('has-error');
    $('.help-block').remove();
    $('[name="id"]').val('');
    $('.modal-title').html('<i class="fa fa-plus-circle"></i> Catat Pengeluaran Operasional Baru');
    $('#modal-form').modal('show');
  }

  function Edit(id){
    $('#form')[0].reset();
    $('.form-group').removeClass('has-error');
    $('.help-block').remove();

    $.ajax({
      url: "<?= base_url('Pengeluaran/edit/') ?>" + id,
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
        $('.modal-title').html('<i class="fa fa-edit"></i> Edit Pengeluaran Operasional');
        $('#modal-form').modal('show');
      },
      error: function (){
        Swal.fire("Error!", "Gagal mengambil data dari server.", "error");
      }
    });
  }

  function Hapus(id){
    Swal.fire({
      title: "Hapus Pengeluaran Ini?",
      text: "Saldo Kas Tunai Bendahara akan otomatis dikembalikan dan jurnal terkait dihapus!",
      type: "warning",
      showCancelButton: true,
      confirmButtonColor: "#dc2626",
      confirmButtonText: "Ya, Hapus!",
      cancelButtonText: "Batal"
    }).then(function(result){
      if (result.value) {
        $.ajax({
          url: "<?= base_url('Pengeluaran/Hapus/') ?>" + id,
          type: "POST",
          dataType: "JSON",
          success: function(data){
            if (data.status) {
              ReloadTable();
              if (data.total_keluar) $('#badge-total-keluar').text(data.total_keluar);
              Swal.fire("Terhapus!", "Data pengeluaran berhasil dihapus & saldo kas dikembalikan.", "success");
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

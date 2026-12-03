<div class="row">
  <div class="col-xs-12">
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible" style="border-radius: 6px;">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <i class="fa fa-check-circle"></i> <?= $this->session->flashdata('success'); ?>
      </div>
    <?php endif; ?>

    <div class="box box-primary" style="border-top-color: #0F294A; border-radius: 8px;">
      <div class="box-header with-border" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
        <h3 class="box-title" style="font-weight: 700; color: #0F294A;"><i class="fa fa-institution"></i> Daftar Kelas &amp; Wali Kelas</h3>
        <?php if (!empty($can_edit)): ?>
        <div class="box-tools" style="position: static;">
          <button type="button" onclick="Tambah()" class="btn btn-primary btn-sm" style="background-color: #0F294A; border-color: #0F294A; border-radius: 5px;">
            <i class="fa fa-plus-circle"></i> Tambah Kelas Baru
          </button>
        </div>
        <?php endif; ?>
      </div>
      <div class="box-body">
        <div class="table-responsive">
          <table id="list-data" class="table table-bordered table-striped table-hover" style="width: 100%;">
            <thead style="background: #0F294A; color: #fff; font-size: 12.5px;">
              <tr>
                <th style="width: 40px;" class="text-center">No</th>
                <th>Nama Kelas</th>
                <th>Wali Kelas</th>
                <th>Keterangan</th>
                <th width="190" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah / Edit Kelas -->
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
        <input type="hidden" name="id" value="">
        <div class="form-group">
          <label class="control-label">Nama Kelas <span class="text-danger">*</span></label>
          <input type="text" required placeholder="Contoh: X RPL 1" autocomplete="off" name="nama" class="form-control">
        </div>
        <div class="form-group">
          <label class="control-label">Wali Kelas <span class="text-danger">*</span></label>
          <select name="wali" required class="form-control">
            <option value="">-- Pilih Wali Kelas --</option>
            <?php foreach ($guru as $r): ?>
              <option value="<?= htmlspecialchars($r->name) ?>"><?= htmlspecialchars($r->name . ' (NIP: ' . $r->nip . ')') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="control-label">Keterangan</label>
          <input type="text" placeholder="Contoh: Rombel Rekayasa Perangkat Lunak" autocomplete="off" name="keterangan" class="form-control">
        </div>
      </div>
      <div class="modal-footer" style="background: #f8fafc; border-radius: 0 0 8px 8px;">
        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
        <button type="submit" id="simpan" class="btn btn-primary" style="background-color: #0F294A; border-color: #0F294A;"><i class="fa fa-save"></i> Simpan</button>
      </div>
      <?= form_close() ?>
    </div>
  </div>
</div>

<script type="text/javascript">
  var label;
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
        sEmptyTable   :"Belum ada data kelas.",
        sInfoEmpty    :"Menampilkan 0 sampai 0 data",
        sProcessing   :"Sedang memproses...",
        oPaginate: { sPrevious :"Sebelumnya", sNext :"Selanjutnya", sFirst :"Pertama", sLast :"Terakhir" }
      },
      processing: true,
      serverSide: true,
      autoWidth: false,
      ajax: { "url": "<?= base_url('Kelas/getData') ?>", "type": "POST" },
      columns: [
        { "data": "id", "orderable": false, "searchable": false, "className": "text-center" },
        { "data": "nama" },
        { "data": "wali" },
        { "data": "keterangan" },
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
        $('#simpan').html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...').attr('disabled', true);
        var url = (label === 'simpan') ? '<?= base_url('Kelas/Simpan') ?>' : '<?= base_url('Kelas/Ubah') ?>';
        var method = (label === 'simpan') ? 'ditambahkan' : 'diperbarui';
        $.ajax({
          url: url,
          type: "POST",
          data: $('#form').serialize(),
          dataType: "JSON",
          success: function(data){
            if (data.status) {
              $('#modal-form').modal('hide');
              reload();
              Swal.fire('Berhasil!', 'Data kelas berhasil ' + method + '.', 'success');
            } else {
              Swal.fire('Peringatan!', data.message || 'Gagal menyimpan data.', 'warning');
            }
            $('#simpan').html('<i class="fa fa-save"></i> Simpan').attr('disabled', false);
          },
          error: function(jqXHR){
            var msg = (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Terjadi kesalahan sistem.';
            Swal.fire('Gagal!', msg, 'error');
            $('#simpan').html('<i class="fa fa-save"></i> Simpan').attr('disabled', false);
          }
        });
      }
    });
  });

  function reload(){ table.ajax.reload(null, false); }
  function Detail(id){ document.location.href = "<?= base_url('Kelas/Detail/') ?>" + id; }

  function Tambah(){
    label = 'simpan';
    $('#form')[0].reset();
    $('[name="id"]').val('');
    $('.form-group').removeClass('has-error');
    $('.help-block').remove();
    $('.modal-title').html('<i class="fa fa-plus-circle"></i> Tambah Data Kelas Baru');
    $('#modal-form').modal('show');
  }

  function Ubah(id){
    label = 'ubah';
    $('#form')[0].reset();
    $('.form-group').removeClass('has-error');
    $('.help-block').remove();
    $.ajax({
      url: "<?= base_url('Kelas/edit/') ?>" + id,
      type: "GET",
      dataType: "JSON",
      success: function(data){
        if (!data) return;
        $('[name="id"]').val(data.id);
        $('[name="nama"]').val(data.nama);
        $('[name="keterangan"]').val(data.keterangan);
        $('[name="wali"]').val(data.wali);
        $('.modal-title').html('<i class="fa fa-edit"></i> Edit Data Kelas');
        $('#modal-form').modal('show');
      },
      error: function(){ Swal.fire('Error!', 'Data tidak dapat diambil.', 'error'); }
    });
  }

  function Hapus(id){
    Swal.fire({
      title: 'Hapus Kelas Ini?',
      text: 'Data kelas akan dihapus permanen jika sudah tidak memiliki siswa aktif.',
      type: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc2626',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then(function(result){
      if (result.value) {
        $.ajax({
          url: "<?= base_url('Kelas/Hapus/') ?>" + id,
          type: "POST",
          dataType: "JSON",
          success: function(data){
            if (data.status) {
              reload();
              Swal.fire('Terhapus!', 'Data kelas berhasil dihapus.', 'success');
            } else {
              Swal.fire('Tidak Dapat Dihapus', data.message || 'Kelas masih digunakan.', 'warning');
            }
          },
          error: function(jqXHR){
            var msg = (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Gagal menghapus kelas.';
            Swal.fire('Gagal!', msg, 'error');
          }
        });
      }
    });
  }
</script>

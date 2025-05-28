<!-- start page title -->
<style>
  /* Ukuran tombol lebih kecil dan jarak antar tombol pas */
  .btn-group .btn {
    margin-right: 8px;
    font-size: 12px;
    padding: 4px 10px;
  }

  /* Margin atas dan bawah tombol supaya tidak mepet */
  .btn-group {
    margin-top: 12px;
    margin-bottom: 15px;
  }

  /* Padding atas container supaya tombol tidak menempel ke atas */
  .page-title-box {
    padding-top: 15px;
  }
</style>

<div class="row">
  <div class="col-12">
    <div class="page-title-box d-flex justify-content-between align-items-center">
      <!-- Tombol -->
      <div>
        <div class="btn-group">
          <button type="button" class="btn btn-success btn-sm" onclick="loadForm('investasi')">
            <i class="fe-plus-square"></i> Tambah PR Investasi
          </button>
          <button type="button" class="btn btn-info btn-sm" onclick="loadForm('non-investasi')">
            <i class="fe-plus-square"></i> Tambah PR Non-Investasi
          </button>
          <button type="button" class="btn btn-primary btn-sm" onclick="reload_table()">
            <i class="fe-refresh-cw"></i> Reload
          </button>
        </div>
      </div>
      <!-- Breadcrumb -->
      <div>
        <ol class="breadcrumb m-0">
          <li class="breadcrumb-item"><a href="javascript:void(0);"><?= $m ?></a></li>
          <li class="breadcrumb-item active"><?= $ml ?></li>
        </ol>
      </div>
    </div>
  </div>
</div>

<!-- end page title -->

<div class="row">
  <div class="col-sm-12">
    <div class="card card-border">
      <div class="card-header border-primary pb-0">
        <!-- Bisa isi header card jika perlu -->
      </div>
      <div class="card-body table-responsive">
        <table id="table_non_investasi" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
          <thead>
            <tr>
              <th>No</th>
              <th>Aksi</th>
              <th>Detail</th>
              <th>Lokasi</th>
              <th>Alamat</th>
              <th>Tanggal Pengiriman</th>
              <th>Order</th>
              <th>PR Number</th>
              <th>Document Date</th>
              <th>Recepient</th>
              <th>Requisitioner</th>
              <th>Pemohon</th>
              <th>Jabatan Pemohon</th>
              <th>Penyetuju</th>
              <th>Jabatan Penyetuju</th>
            </tr>
          </thead>

          <tbody>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Container: akan diisi via AJAX -->
<div id="modal_content"></div>
<?php //$this->load->view('admin/pengaju/purchase_request/form_non_investasi.php') 
?>
<?php $this->load->view('templates/includes/footer') ?>

<script type="text/javascript">
  var save_method;
  var table;
  var base_url = '<?= base_url(); ?>';

  $(document).ready(function() {
    table = $('#table_non_investasi').DataTable({
      "processing": true,
      "serverSide": true,
      "order": [],
      "ajax": {
        "url": base_url + "Purchase_request/ajax_list",
        "type": "POST"
      },
      "columnDefs": [{
        "targets": [0, 1, 2],
        "orderable": false
      }]
    });

    $('.datepicker').datepicker({
      autoclose: true,
      format: "yyyy-mm-dd",
      todayHighlight: true,
      orientation: "auto",
      locale: "id",
    });
  });

  function loadForm(jenis) {
    $.ajax({
      url: base_url + 'purchase_request/create/' + jenis,
      type: "GET",
      success: function(response) {
        $('#modal_content').html(response);
        if (jenis === 'investasi') {
          $('#modal_form_investasi').modal('show');
        } else {
          $('#modal_form_non_investasi').modal('show');
        }
      },
      error: function(xhr, status, error) {
        alert('Gagal memuat form ' + jenis + ': ' + error);
      }
    });
  }

  function reload_table() {
    table.ajax.reload(null, false);
  }

  function save_non_investasi() {
    $('#btnSaveNonInvestasi').text('saving...').attr('disabled', true);
    let url = (save_method == 'add') ?
      base_url + "Purchase_request/insert" :
      // base_url + "Purchase_request/update";

      let formId = (save_method == 'add') ? '#form_non_investasi' : '#form_non_investasi';
    var formData = new FormData($(formId)[0]);

    $.ajax({
      url: url,
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: "JSON",
      success: function(data) {
        if (data.status) {
          $('.modal').modal('hide');
          reload_table();
          $.toast({
            text: data.message || "Data berhasil disimpan",
            heading: 'Success',
            icon: 'success',
            showHideTransition: 'fade',
            hideAfter: 3000,
            position: 'bottom-right',
          });
        } else {
          for (var i = 0; i < data.inputerror.length; i++) {
            $('[name="' + data.inputerror[i] + '"]').parent().addClass('has-error');
            $('[name="' + data.inputerror[i] + '"]').next().text(data.error_string[i]);
          }
        }
        $('#btnSaveNonInvestasi').html('<i class="fe-save"></i> Save').attr('disabled', false);
      },
      error: function() {
        alert('Terjadi kesalahan saat menyimpan data.');
        $('#btnSaveNonInvestasi').text('Save').attr('disabled', false);
      }
    });
  }

  function deletedata(id) {
    Swal.fire({
      title: 'Apa kamu yakin?',
      text: "Data tidak dapat dikembalikan setelah dihapus!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: base_url + "Purchase_request/delete",
          type: "POST",
          data: {
            id: id
          },
          dataType: "JSON",
          success: function(respone) {
            if (respone.status) {
              reload_table();
              $.toast({
                text: "Data berhasil dihapus",
                heading: 'Success',
                icon: 'success',
                hideAfter: 3000,
                position: 'bottom-right',
              });
            } else {
              $.toast({
                text: "Gagal menghapus data",
                heading: 'Error',
                icon: 'error',
              });
            }
          }
        });
      }
    });
  }

  function update(id_encrypted) {
    save_method = 'update';
    $('#form_non_investasi')[0].reset();
    $('.form-group').removeClass('has-error');
    $('.help-block').empty();

    $.ajax({
      url: base_url + "Purchase_request/get_by_id/" + id_encrypted,
      type: "GET",
      dataType: "JSON",
      success: function(data) {
        $('[name="id_pengajuan_pembelian_non_investasi"]').val(data.id_pengajuan_pembelian_non_investasi);
        $('[name="document_date"]').val(data.document_date);
        $('[name="delivery_date"]').val(data.delivery_date);
        $('[name="order_text"]').val(data.order);
        $('[name="location"]').val(data.location);
        $('[name="address"]').val(data.address);
        $('[name="pemohon_nama"]').val(data.pemohon);
        $('[name="pemohon_jabatan"]').val(data.jabatan_pemohon);
        $('[name="penyetuju_nama"]').val(data.penyetuju);
        $('[name="penyetuju_jabatan"]').val(data.jabatan_penyetuju);
        $('[name="recepient"]').val(data.recepient);
        $('[name="requisitioner"]').val(data.requisitioner);
        $('[name="opsional"]').val(data.opsional);
        $('[name="nama_barang"]').val(data.nama_barang);
        $('[name="deskripsi"]').val(data.deskripsi);

        $('#modal_form_non_investasi').modal('show');
        $('.modal-title').text('Edit Purchase Request');
      },
      error: function() {
        alert('Gagal mengambil data.');
      }
    });
  }
</script>
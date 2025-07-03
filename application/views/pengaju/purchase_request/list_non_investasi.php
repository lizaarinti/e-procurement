<!-- start page title -->
<style>
  .btn-group .btn {
    margin-right: 8px;
    font-size: 12px;
    padding: 4px 10px;
  }

  .btn-group {
    margin-top: 12px;
    margin-bottom: 15px;
  }

  .page-title-box {
    padding-top: 15px;
  }
</style>

<?php
$role       = $this->App->aplikasi()['role_id'];
$active_tab = (in_array($role, [4, 6, 7])) ? 'investasi' : 'non-investasi'; // default aktif tergantung role
?>

<div class="row">
  <div class="col-12">
    <div class="page-title-box d-flex justify-content-between align-items-center">

      <!-- Tombol -->
      <div>
        <?php if (! in_array($role, [4, 6, 7])): ?>
          <div class="btn-group">
            <button type="button" class="btn btn-success btn-sm" onclick="add('investasi')">
              <i class="fe-plus-square"></i> Tambah PR Investasi
            </button>
            <button type="button" class="btn btn-info btn-sm" onclick="add('non_investasi')">
              <i class="fe-plus-square"></i> Tambah PR Non-Investasi
            </button>
            <button type="button" class="btn btn-primary btn-sm" onclick="reload_table()">
              <i class="fe-refresh-cw"></i> Reload
            </button>
          </div>
        <?php endif; ?>
      </div>

      <!-- Breadcrumb -->
      <div>
        <ol class="breadcrumb m-0">
          <li class="breadcrumb-item"><a href="javascript:void(0);"><?php echo $m ?></a></li>
          <li class="breadcrumb-item active"><?php echo $ml ?></li>
        </ol>
      </div>

    </div>
  </div>
</div>

<div class="row">
  <div class="col-lg-12">
    <div class="card card-border">
      <div class="card-body">
        <h4 class="header-title mb-3">Pengajuan Pembelian</h4>

        <!-- Tab Navigasi -->
        <ul class="nav nav-tabs nav-bordered" role="tablist">
          <?php if (in_array($role, [3, 1])): ?>
            <li class="nav-item">
              <a class="nav-link <?php echo ($active_tab == 'non-investasi') ? 'active' : '' ?>" id="home-tab-b1" data-toggle="tab" href="#non-investasi-b1" role="tab" aria-controls="non-investasi-b1" aria-selected="<?php echo ($active_tab == 'non-investasi') ? 'true' : 'false' ?>">
                <span class="d-block d-sm-none"><i class="fa fa-home"></i></span>
                <span class="d-none d-sm-block">Non Investasi</span>
              </a>
            </li>
          <?php endif; ?>

          <?php if (in_array($role, [7, 6, 4, 3, 1])): ?>
            <li class="nav-item">
              <a class="nav-link <?php echo ($active_tab == 'investasi') ? 'active' : '' ?>" id="investasi-tab-b1" data-toggle="tab" href="#investasi-b1" role="tab" aria-controls="investasi-b1" aria-selected="<?php echo ($active_tab == 'investasi') ? 'true' : 'false' ?>">
                <span class="d-block d-sm-none"><i class="fa fa-user"></i></span>
                <span class="d-none d-sm-block">Investasi</span>
              </a>
            </li>
          <?php endif; ?>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
          <?php if (in_array($role, [3, 1])): ?>
            <div class="tab-pane <?php echo ($active_tab == 'non-investasi') ? 'show active' : '' ?>" id="non-investasi-b1" role="tabpanel" aria-labelledby="home-tab-b1">
              <div class="card-body table-responsive">
                <table id="table_non_investasi" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Aksi</th>
                      <th>Detail</th>
                      <th>Status</th>
                      <th>Lokasi</th>
                      <th>Alamat</th>
                      <th>Tanggal Pengiriman</th>
                      <th>No Order</th>
                      <th>Order Text</th>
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
                  <tbody></tbody>
                </table>
              </div>
            </div>
          <?php endif; ?>

          <?php if (in_array($role, [7, 6, 4, 3, 1])): ?>
            <div class="tab-pane <?php echo ($active_tab == 'investasi') ? 'show active' : '' ?>" id="investasi-b1" role="tabpanel" aria-labelledby="investasi-tab-b1">
              <div class="card-body table-responsive">
                <table id="table_investasi" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                  <thead>

                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>
</div>


<?php $this->load->view('/pengaju/purchase_request/form_investasi.php'); ?>
<?php $this->load->view('/pengaju/purchase_request/form_non_investasi.php'); ?>
<?php $this->load->view('pengaju/purchase_request/detail_non_investasi'); ?>
<?php $this->load->view('pengaju/purchase_request/detail_investasi'); ?>
<?php $this->load->view('/pengaju/purchase_request/form_keekonomian'); ?>

<!-- Generate Public Tender Modal -->
<div class="modal fade" id="generateTenderModal" tabindex="-1" role="dialog" aria-labelledby="generateTenderModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="generateTenderModalLabel">
          <i class="fa fa-bullhorn"></i> Generate Public Tender
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info">
          <i class="fa fa-info-circle"></i>
          <strong>Konfirmasi Generate Public Tender</strong>
        </div>
        <p>Apakah Anda yakin ingin generate <strong>Public Tender</strong> dari PR Investasi ini?</p>
        <div class="row">
          <div class="col-md-12">
            <div class="alert alert-warning">
              <h6><i class="fa fa-exclamation-triangle"></i> Informasi Penting:</h6>
              <ul class="mb-0">
                <li>Public tender akan otomatis dibuat dan dipublikasi</li>
                <li>Deadline submission: <strong>30 hari</strong> dari sekarang</li>
                <li>Deadline evaluation: <strong>37 hari</strong> dari sekarang</li>
                <li>Tender akan langsung tersedia untuk vendor</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
          <i class="fa fa-times"></i> Batal
        </button>
        <button type="button" class="btn btn-success" id="confirmGenerateTender">
          <i class="fa fa-bullhorn"></i> Generate Public Tender
        </button>
      </div>
    </div>
  </div>
</div>

</div>
</div>
<?php $this->load->view('templates/includes/footer') ?>
<?php $this->load->view('pengaju/purchase_request/list_investasi'); ?>
<script type="text/javascript">
  var $type;

  var save_method;
  var table;
  var base_url = '<?php echo base_url(); ?>';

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
        "targets": [0, 1, 2, 3],
        "orderable": false
      }],
      "drawCallback": function(settings) {
        // DataTables redraw completed
      }
    });

    $('.datepicker').datepicker({
      autoclose: true,
      format: "yyyy-mm-dd",
      todayHighlight: true,
      orientation: "auto",
      locale: "id",
    });
  });

  function add($type) {
    save_method = 'add';
    if ($type == 'investasi') {
      $('#form_investasi')[0].reset(); // reset form on modals
      $('.form-group').removeClass('has-error'); // clear error class
      $('.help-block').empty(); // clear error string
      $('#modal_form_investasi').modal('show');
    } else {
      $('#form_non_investasi')[0].reset(); // reset form on modals
      $('.form-group').removeClass('has-error'); // clear error class
      $('.help-block').empty(); // clear error string
      $('#modal_form_non_investasi').modal('show');
    }
  }


  // ga kepake lagi
  function loadForm(jenis) {
    save_method = 'add'; // Tambah baris ini
    $.ajax({
      url: base_url + 'purchase_request/create/' + jenis,
      type: "GET",
      success: function(response) {
        console.log(response);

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
    try {
      if (typeof table !== 'undefined' && table) {
        table.ajax.reload(null, false);
      }
    } catch (e) {}

    try {
      if (typeof table_investasi !== 'undefined' && table_investasi) {
        table_investasi.ajax.reload(null, false);
      }
    } catch (e) {}

    try {
      if (typeof table_list_investasi !== 'undefined' && table_list_investasi) {
        table_list_investasi.ajax.reload(null, false);
      }
    } catch (e) {}
  }

  function save_non_investasi() {
    $('#btnSaveNonInvestasi').text('saving...').attr('disabled', true);

    let url = (save_method == 'add') ?
      base_url + "Purchase_request/insert" :
      base_url + "Purchase_request/update/" + $('[name="id_pengajuan_pembelian_non_investasi"]').val();

    let formId = '#form_non_investasi';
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
          $("#berkas_memo").val(null);
          $("#berkas_memo").val(null);
          $("#berkas_memo_name").html('Choose file...');
          reload_table();
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: data.message || "Data berhasil disimpan",
            showConfirmButton: false,
            timer: 2000
          }).then(() => {
            $('.modal').modal('hide');
            reload_table();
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
      if (result.value) {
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

  function addItem() {
    let row = `
      <tr>
        <td><input type="text" name="item[]" class="form-control"></td>
        <td><input type="text" name="material_number[]" class="form-control"></td>
        <td><textarea name="description[]" class="form-control" rows="3"></textarea></td>
        <td><input type="number" name="qty[]" class="form-control"></td>
        <td><input type="text" name="unit[]" class="form-control"></td>
        <td><input type="number" name="price[]" class="form-control"></td>
        <td>
          <select name="currency[]" class="form-control">
            <option value="IDR">Rupiah</option>
            <option value="USD">USD</option>
          </select>
        </td>
        <td><input type="text" name="note[]" class="form-control"></td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Hapus</button></td>
      </tr>`;
    document.querySelector('#tabel_items tbody').insertAdjacentHTML('beforeend', row);
  }

  function removeRow(btn) {
    btn.closest('tr').remove();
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
        // Data utama
        $('[name="id_pengajuan_pembelian_non_investasi"]').val(data.id_pengajuan_pembelian_non_investasi);
        $('[name="id_pengajuan_pembelian_non_investasi"]').val(data.id_pengajuan_pembelian_non_investasi);
        $('[name="pr_number"]').val(data.pr_number);
        $('[name="jenis_pengadaan"]').val(data.jenis_pengadaan);
        $('[name="document_date"]').val(data.document_date);
        $('[name="delivery_date"]').val(data.delivery_date);
        $('[name="no_order"]').val(data.no_order);
        $('[name="order_text"]').val(data.order_text);
        $('[name="location"]').val(data.location);
        $('[name="address"]').val(data.address);
        $('[name="pemohon_nama"]').val(data.pemohon);
        $('[name="jabatan_pemohon"]').val(data.jabatan_pemohon);
        $('[name="penyetuju_nama"]').val(data.penyetuju);
        $('[name="jabatan_penyetuju"]').val(data.jabatan_penyetuju);
        $('[name="recepient"]').val(data.recepient);
        $('[name="requisitioner"]').val(data.requisitioner);
        $('#berkas_memo_name').html(data.memo);
        $('#berkas_memo_investasi_name').html(data.memo);

        // --- Render Item ---
        let itemsBody = document.querySelector('#tabel_items tbody');
        itemsBody.innerHTML = ''; // clear existing

        data.items.forEach(item => {
          let row = `
            <tr>
              <td><input type="text" name="item[]" class="form-control" value="${item.item}"></td>
              <td><input type="text" name="material_number[]" class="form-control" value="${item.material_number}"></td>
              <td><textarea name="description[]" class="form-control" rows="3">${item.description}</textarea></td>
              <td><input type="number" name="qty[]" class="form-control" value="${item.qty}"></td>
              <td><input type="text" name="unit[]" class="form-control" value="${item.unit}"></td>
              <td><input type="number" name="price[]" class="form-control" value="${item.price}"></td>
              <td>
                <select name="currency[]" class="form-control" >
                  <option value="IDR" ${item.currency == 'IDR' ? 'selected' : ''}>Rupiah</option>
                  <option value="USD" ${item.currency == 'USD' ? 'selected' : ''}>USD</option>
                </select>
              </td>
              <td><input type="text" name="note[]" class="form-control" value="${item.note}"></td>
              <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Hapus</button></td>
            </tr>
          `;
          itemsBody.insertAdjacentHTML('beforeend', row);
        });

        // --- Render Rekanan ---
        let vendorList = document.getElementById("vendor_list");
        vendorList.innerHTML = ''; // clear existing

        data.rekanan.forEach(rekan => {
          const wrapper = document.createElement("div");
          wrapper.className = "input-group mb-2";
          wrapper.innerHTML = `
            <input type="text" name="nameRekanan[]" class="form-control" value="${rekan.name}">
            <div class="input-group-append">
              <button class="btn btn-danger btn-sm" type="button" onclick="removeRekanan(this)">
                <i class="fe-trash-2"></i>
              </button>
            </div>
          `;
          vendorList.appendChild(wrapper);
        });

        $('#modal_form_non_investasi').modal('show');
        $('.modal-title').text('Edit Purchase Request');
      },
      error: function() {
        alert('Gagal mengambil data.');
      }
    });
  }


  function addRekanan() {
    const vendorList = document.getElementById("vendor_list");

    const wrapper = document.createElement("div");
    wrapper.className = "input-group mb-2";

    wrapper.innerHTML = `
      <input type="text" name="nameRekanan[]" class="form-control" placeholder="Vendor lainnya">
      <div class="input-group-append">
        <button class="btn btn-danger btn-sm" type="button" onclick="removeRekanan(this)">
          <i class="fe-trash-2"></i>
        </button>
      </div>
    `;

    vendorList.appendChild(wrapper);
  }

  function removeRekanan(button) {
    const inputGroup = button.closest('.input-group');
    if (inputGroup) {
      inputGroup.remove();
    }
  }

  // FUNGSI BARU UNTUK MENAMPILKAN MODAL APPROVAL
  function show_approval_modal(id_encrypted) {
    // Mengisi nilai hidden input di dalam modal dengan ID pengajuan yang dienkripsi
    $('#id_pengajuan_approval').val(id_encrypted);
    // Menampilkan modal approval
    $('#modal_approval').modal('show');
    $type = "non_investasi"
  }

  // FUNGSI BARU UNTUK SUBMIT STATUS APPROVAL KE CONTROLLER
  function submit_approval_status() {
    $url = $type == "investasi" ? 'Purchase_request_investasi/update_status' : 'Purchase_request/update_status'

    let id_pengajuan_encrypted = $('#id_pengajuan_approval').val(); // Ambil ID dari hidden input
    let status_val = $('#approval_status option:selected').val();
    let status_text = $('#approval_status option:selected').val();
    let catatan_approval = $('#catatan_approval').val();

    Swal.fire({
      title: 'Anda yakin?',
      text: "Anda akan mengubah status pengajuan menjadi '" + status_text + "'. Tindakan ini tidak dapat diubah dengan mudah.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6', // Warna tombol konfirmasi
      cancelButtonColor: '#d33', // Warna tombol batal
      confirmButtonText: 'Ya, ubah status!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.value) { // 'isConfirmed' untuk versi SweetAlert2 yang lebih baru, 'value' untuk versi lama
        // Jika pengguna mengkonfirmasi, kirim request AJAX
        $.ajax({
          url: base_url + $url, // URL ke controller
          type: "POST",
          data: {
            id_pengajuan: id_pengajuan_encrypted, // Nama parameter sesuai controller
            status: status_val, // Nama parameter sesuai controller
            catatan_approval: catatan_approval // Nama parameter sesuai controller
          },
          dataType: "JSON",
          success: function(response) {
            if (response.status) {
              $('#modal_approval').modal('hide'); // Sembunyikan modal approval
              reload_table(); // Muat ulang DataTables untuk menampilkan status terbaru
              Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: response.message || "Status pengajuan berhasil diperbarui.",
                showConfirmButton: false, // Tidak perlu tombol OK, otomatis hilang
                timer: 2000 // Notifikasi hilang setelah 2 detik
              });
            } else {
              // Jika ada pesan error spesifik dari controller
              Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: response.message || "Gagal memperbarui status pengajuan.",
              });
            }
          },
          error: function(jqXHR, textStatus, errorThrown) {
            // Error pada request AJAX itu sendiri
            $('#modal_approval').modal('hide'); // Sembunyikan modal jika terjadi error AJAX
            Swal.fire({
              icon: 'error',
              title: 'Error Tidak Diketahui!',
              text: "Terjadi kesalahan pada server atau koneksi. Silakan coba lagi. Pesan: " + errorThrown,
            });
            console.error("AJAX Error:", textStatus, errorThrown, jqXHR.responseText);
          }
        });
      }
    });
  }


  $('#berkas_memo').on('change', function() {
    //Untuk Munculkan nama File
    var fileName = $(this).val();
    $(this).next('#berkas_memo_name').html(fileName);
  });
  // Pastikan fungsi reload_table() sudah ada dan berfungsi
  // function reload_table() {
  //    table.ajax.reload(null, false); // false = pagination tidak reset
  // }

  //

  function show_detail(id_encrypted) {
    $.ajax({
      url: '<?php echo base_url("purchase_request/get_by_id/") ?>' + id_encrypted,
      type: 'GET',
      dataType: 'json',
      success: function(data) {
        $('#detail_pr_number').text(data.pr_number);
        $('#detail_document_date').text(data.document_date);
        $('#detail_delivery_date').text(data.delivery_date);
        $('#detail_pemohon').text(data.pemohon);
        $('#detail_jabatan_pemohon').text(data.jabatan_pemohon);
        $('#detail_penyetuju').text(data.penyetuju);

        // Detail item
        let item_html = '';
        $.each(data.items, function(i, item) {
          item_html += `<tr>
                  <td>${i+1}</td>
                  <td>${item.item}</td>
                  <td>${item.material_number}</td>
                  <td>${item.description}</td>
                  <td>${item.qty}</td>
                  <td>${item.unit}</td>
                  <td>${item.price}</td>
                  <td>${item.currency}</td>
              </tr>`;
        });
        $('#detail_item_list').html(item_html);

        //
        // Detail rekanan
        let rekanan_html = '';
        $.each(data.rekanan, function(i, r) {
          rekanan_html += `<li class="list-group-item">${r.name}</li>`;
        });
        $('#detail_rekanan_list').html(rekanan_html);

        $('#modal_detail').modal('show');
      },
      error: function(xhr) {
        alert('Gagal memuat detail: ' + xhr.statusText);
      }
    });
  }


  // Function untuk update non-investasi dari button table
  function update_data(id) {
    $.ajax({
      url: base_url + 'purchase_request/get_by_id/' + id,
      type: 'GET',
      dataType: 'json',
      success: function(data) {
        if (data) {
          // Populate form with existing data
          $('#id_pengajuan_pembelian_non_investasi').val(data.id_pengajuan_pembelian_non_investasi);
          $('#pr_number').val(data.pr_number);
          $('#document_date').val(data.document_date);
          $('#delivery_date').val(data.delivery_date);
          $('#pemohon').val(data.pemohon);
          $('#jabatan_pemohon').val(data.jabatan_pemohon);
          $('#penyetuju').val(data.penyetuju);
          $('#jabatan_penyetuju').val(data.jabatan_penyetuju);
          $('#location').val(data.location);
          $('#address').val(data.address);
          $('#no_order').val(data.no_order);
          $('#order_text').val(data.order_text);
          $('#recepient').val(data.recepient);
          $('#requisitioner').val(data.requisitioner);
          
          // Set modal title and show
          $('.modal-title').text('Edit Purchase Request Non-Investasi');
          save_method = 'update';
          $('#modal_form_non_investasi').modal('show');
        }
      },
      error: function(xhr) {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: 'Gagal memuat data: ' + xhr.statusText
        });
      }
    });
  }

  // Function untuk delete non-investasi
  function deletedata(id) {
    Swal.fire({
      title: 'Konfirmasi Hapus',
      text: 'Apakah Anda yakin ingin menghapus data ini?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: base_url + 'purchase_request/delete',
          type: 'POST',
          data: { id: id },
          dataType: 'json',
          success: function(response) {
            if (response.status) {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data berhasil dihapus',
                showConfirmButton: false,
                timer: 2000
              }).then(() => {
                // Reload table
                if (typeof table !== 'undefined' && table) {
                  table.ajax.reload(null, false);
                }
              });
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Gagal menghapus data'
              });
            }
          },
          error: function(xhr) {
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'Terjadi kesalahan: ' + xhr.statusText
            });
          }
        });
      }
    });
  }

  // Function untuk update investasi
  function update_investasi(id) {
    alert('Update investasi function called with id: ' + id);
    $.ajax({
      url: base_url + 'purchase_request_investasi/get_by_id/' + id,
      type: 'GET',
      dataType: 'json',
      success: function(data) {
        if (data) {
          // Populate form with existing data
          $('#id_pengajuan_pembelian_investasi').val(data.id_pengajuan_pembelian_investasi);
          $('#pr_number').val(data.pr_number);
          $('#document_date').val(data.document_date);
          $('#delivery_date').val(data.delivery_date);
          $('#pemohon').val(data.pemohon);
          $('#jabatan_pemohon').val(data.jabatan_pemohon);
          $('#penyetuju').val(data.penyetuju);
          $('#jabatan_penyetuju').val(data.jabatan_penyetuju);
          $('#perusahaan').val(data.perusahaan);
          $('#direktur').val(data.direktur);
          $('#nik').val(data.nik);
          $('#investasi').val(data.investasi);
          $('#klasifikasi').val(data.id_klasifikasi);
          $('#sifat').val(data.sifat);
          $('#nilai_investasi').val(data.nilai_investasi);
          $('#wilayah_operasi').val(data.wilayah_operasi);
          $('#unit_bisnis').val(data.unit_bisnis);
          $('#tahun_anggaran').val(data.tahun_anggaran);
          $('#equity').val(data.equity);
          $('#kurs').val(data.kurs);
          $('#interest_rate').val(data.interest_rate);
          $('#usia_ekonomis').val(data.usia_ekonomis);
          $('#company_tax').val(data.company_tax);
          $('#waktu_pengerjaan').val(data.waktu_pengerjaan);
          $('#bagian').val(data.bagian);
          $('#mata_anggaran').val(data.mata_anggaran);
          $('#jenis_pengadaan').val(data.jenis_pengadaan);
          $('#justifikasi').val(data.justifikasi);
          $('#pajak').val(data.pajak);
          $('#unit_layanan').val(data.unit_layanan);
          
          // Set modal title and show
          $('.modal-title').text('Edit Purchase Request Investasi');
          save_method = 'update';
          $('#modal_form_investasi').modal('show');
        }
      },
      error: function(xhr) {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: 'Gagal memuat data: ' + xhr.statusText
        });
      }
    });
  }

  // Function untuk delete investasi
  function deletedatainvestasi(id) {
    alert('Delete investasi function called with id: ' + id);
    Swal.fire({
      title: 'Konfirmasi Hapus',
      text: 'Apakah Anda yakin ingin menghapus data investasi ini?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: base_url + 'purchase_request_investasi/delete',
          type: 'POST',
          data: { id: id },
          dataType: 'json',
          success: function(response) {
            if (response.status) {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data berhasil dihapus',
                showConfirmButton: false,
                timer: 2000
              }).then(() => {
                // Reload table
                if (typeof table_investasi !== 'undefined' && table_investasi) {
                  table_investasi.ajax.reload(null, false);
                }
              });
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Gagal menghapus data'
              });
            }
          },
          error: function(xhr) {
            Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'Terjadi kesalahan: ' + xhr.statusText
            });
          }
        });
      }
    });
  }
</script>
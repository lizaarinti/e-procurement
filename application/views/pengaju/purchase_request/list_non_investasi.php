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
        <?php if (! in_array($role, [1, 4, 6, 7])): ?>
          <div class="btn-group">
            <button type="button" class="btn btn-success btn-sm" onclick="showServiceTypeSelection()">
              <i class="fe-plus-square"></i> Tambah PR Investasi
            </button>
            <button type="button" class="btn btn-info btn-sm" onclick="showServiceTypeSelectionNonInvestasi()">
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

<!-- Modal Pilih Vendor -->
<div class="modal fade" id="modalPilihVendor" tabindex="-1" role="dialog" aria-labelledby="modalPilihVendorLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header badge-primary">
        <h5 class="modal-title text-white" id="modalPilihVendorLabel">
          <i class="fas fa-user-tie"></i> <span id="modal_vendor_title">Pilih Vendor & Input Harga</span>
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formPilihVendor">
          <input type="hidden" id="pr_id_for_vendor" name="pr_id">
          
          <!-- Info PR -->
          <div class="alert alert-info">
            <h6><i class="fas fa-info-circle"></i> Informasi Purchase Request</h6>
            <div class="row">
              <div class="col-md-6">
                <strong>PR Number:</strong> <span id="vendor_pr_number">-</span>
              </div>
              <div class="col-md-6">
                <strong>Delivery Date:</strong> <span id="vendor_delivery_date">-</span>
              </div>
            </div>
            <div class="row mt-2">
              <div class="col-md-6">
                <strong>Description:</strong> <span id="vendor_recepient">-</span>
              </div>
              <div class="col-md-6">
                <strong>Jenis Pengadaan:</strong> <span id="vendor_jenis_pengadaan">-</span>
              </div>
            </div>
          </div>

          <!-- Pilih Vendor -->
          <div class="form-group">
            <label for="selectedVendor"><i class="fas fa-user-tie"></i> Pilih Vendor <span class="text-danger">*</span></label>
            <select class="form-control" id="selectedVendor" name="vendor_id" required>
              <option value="">-- Pilih Vendor --</option>
            </select>
            <small class="form-text text-muted">Pilih vendor yang akan mengerjakan purchase request ini</small>
          </div>

          <!-- Info Vendor -->
          <div id="vendorInfo" class="alert alert-secondary" style="display: none;">
            <h6><i class="fas fa-building"></i> Informasi Vendor</h6>
            <div class="row">
              <div class="col-md-6">
                <strong>Nama:</strong> <span id="vendor_name">-</span>
              </div>
              <div class="col-md-6">
                <strong>Email:</strong> <span id="vendor_email">-</span>
              </div>
            </div>
            <div class="row mt-2">
              <div class="col-md-6">
                <strong>Telepon:</strong> <span id="vendor_phone">-</span>
              </div>
              <div class="col-md-6">
                <strong>Status:</strong> <span id="vendor_status">-</span>
              </div>
            </div>
          </div>

          <!-- PR Items Info (Untuk Barang) -->
          <div class="form-group" id="pr_items_section">
            <label><i class="fas fa-list"></i> Item yang Diminta</label>
            <div class="table-responsive">
              <table class="table table-sm table-bordered" id="pr_items_table">
                <thead class="thead-light">
                  <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Unit</th>
                    <th>Harga</th>
                    <th>Total</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Items will be populated by JavaScript -->
                </tbody>
              </table>
            </div>
          </div>

          <!-- Input Harga Manual (Untuk Barang) -->
          <div class="form-group" id="manual_price_section">
            <label for="manualPrice"><i class="fas fa-money-bill"></i> Harga Total <span class="text-danger">*</span></label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Rp</span>
              </div>
              <input type="number" class="form-control" id="manualPrice" name="manual_price" min="1" step="0.01">
              <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="button" id="resetPriceBtn" onclick="resetToDefaultPrice()">
                  <i class="fas fa-undo"></i> Reset
                </button>
              </div>
            </div>
            <small class="form-text text-muted">Harga diambil dari total item PR. Anda dapat mengubahnya jika diperlukan.</small>
          </div>

          <!-- Currency (Untuk Barang) -->
          <div class="form-group" id="currency_section">
            <label for="currency"><i class="fas fa-dollar-sign"></i> Mata Uang</label>
            <select class="form-control" id="currency" name="currency">
              <option value="IDR" selected>IDR (Rupiah)</option>
              <option value="USD">USD (Dollar)</option>
            </select>
          </div>

          <!-- Informasi untuk Konsultasi/Konstruksi -->
          <div class="alert alert-info" id="service_info_section" style="display: none;">
            <h6><i class="fas fa-info-circle"></i> Informasi Pengadaan Jasa</h6>
            <p class="mb-1">Untuk pengadaan <strong>jasa konsultasi</strong> dan <strong>jasa konstruksi</strong>:</p>
            <ul class="mb-2">
              <li><strong>Pilih vendor</strong> yang sesuai untuk pengadaan jasa</li>
              <li><strong>Upload dokumen SPK</strong> yang sudah disiapkan</li>
              <li><strong>SPK langsung dikirim ke vendor</strong> - proses selesai</li>
              <li>Vendor akan mengerjakan sesuai SPK (tidak ada PO)</li>
            </ul>
            <div class="alert alert-success mb-0">
              <small><i class="fas fa-check-circle"></i> <strong>Catatan:</strong> Berbeda dengan pengadaan barang, untuk jasa tidak ada PO. Proses selesai setelah SPK diupload dan dikirim ke vendor.</small>
            </div>
          </div>

          <!-- Upload SPK Section (Untuk Konsultasi/Konstruksi) -->
          <div class="form-group" id="spk_upload_section" style="display: none;">
            <label for="spk_file"><i class="fas fa-file-contract"></i> Upload Dokumen SPK <span class="text-danger">*</span></label>
            <div class="custom-file">
              <input type="file" class="custom-file-input" id="spk_file" name="spk_file" accept=".pdf,.doc,.docx">
              <label class="custom-file-label" for="spk_file">Pilih file SPK...</label>
            </div>
            <small class="form-text text-muted">
              <i class="fas fa-info-circle"></i> Format yang diizinkan: PDF, DOC, DOCX (Maksimal 10MB)
            </small>
            <div class="mt-2" id="spk_file_preview" style="display: none;">
              <div class="alert alert-success mb-0">
                <i class="fas fa-check-circle"></i> File dipilih: <span id="spk_file_name"></span>
              </div>
            </div>
          </div>

          <!-- Catatan -->
          <div class="form-group">
            <label for="vendorNotes"><i class="fas fa-sticky-note"></i> Catatan</label>
            <textarea class="form-control" id="vendorNotes" name="notes" rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
          </div>

        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
          <i class="fas fa-times"></i> Batal
        </button>
        <button type="button" class="btn btn-success" id="btnGeneratePO">
          <i class="fas fa-shopping-cart"></i> <span id="btn_action_text">Generate PO</span>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Service Type Selection Modal for Investasi -->
<div id="serviceTypeModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="serviceTypeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="serviceTypeModalLabel">
          <i class="fe-layers"></i> Pilih Jenis Pengadaan
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-12">
            <p class="text-muted mb-3">Silakan pilih jenis pengadaan untuk Purchase Request Investasi:</p>
            
            <div class="service-type-options">
              <div class="card border-primary service-type-card" onclick="selectServiceType('jasa_konsultasi')" style="cursor: pointer; margin-bottom: 15px;">
                <div class="card-body text-center">
                  <i class="fe-users text-primary" style="font-size: 2rem;"></i>
                  <h5 class="card-title mt-2 text-primary">Jasa Konsultasi</h5>
                  <p class="card-text text-muted">Pengadaan jasa konsultasi seperti perencanaan, supervisi, dan konsultansi teknis</p>
                </div>
              </div>
              
              <div class="card border-warning service-type-card" onclick="selectServiceType('jasa_konstruksi')" style="cursor: pointer; margin-bottom: 15px;">
                <div class="card-body text-center">
                  <i class="fe-settings text-warning" style="font-size: 2rem;"></i>
                  <h5 class="card-title mt-2 text-warning">Jasa Konstruksi</h5>
                  <p class="card-text text-muted">Pengadaan jasa konstruksi seperti pembangunan, renovasi, dan pekerjaan sipil</p>
                </div>
              </div>
              
              <div class="card border-info service-type-card" onclick="selectServiceType('barang')" style="cursor: pointer;">
                <div class="card-body text-center">
                  <i class="fe-package text-info" style="font-size: 2rem;"></i>
                  <h5 class="card-title mt-2 text-info">Barang</h5>
                  <p class="card-text text-muted">Pengadaan barang seperti peralatan, mesin, dan inventaris</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
          <i class="fe-x"></i> Batal
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Service Type Selection Modal for Non-Investasi -->
<div id="serviceTypeModalNonInvestasi" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="serviceTypeModalNonInvestasiLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="serviceTypeModalNonInvestasiLabel">
          <i class="fe-layers"></i> Pilih Jenis Pengadaan
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-12">
            <p class="text-muted mb-3">Silakan pilih jenis pengadaan untuk Purchase Request Non-Investasi:</p>
            
            <div class="service-type-options">
              <div class="card border-primary service-type-card" onclick="selectServiceTypeNonInvestasi('jasa_konsultasi')" style="cursor: pointer; margin-bottom: 15px;">
                <div class="card-body text-center">
                  <i class="fe-users text-primary" style="font-size: 2rem;"></i>
                  <h5 class="card-title mt-2 text-primary">Jasa Konsultasi</h5>
                  <p class="card-text text-muted">Pengadaan jasa konsultasi seperti perencanaan, supervisi, dan konsultansi teknis</p>
                </div>
              </div>
              
              <div class="card border-warning service-type-card" onclick="selectServiceTypeNonInvestasi('jasa_konstruksi')" style="cursor: pointer; margin-bottom: 15px;">
                <div class="card-body text-center">
                  <i class="fe-settings text-warning" style="font-size: 2rem;"></i>
                  <h5 class="card-title mt-2 text-warning">Jasa Konstruksi</h5>
                  <p class="card-text text-muted">Pengadaan jasa konstruksi seperti pembangunan, renovasi, dan pekerjaan sipil</p>
                </div>
              </div>
              
              <div class="card border-info service-type-card" onclick="selectServiceTypeNonInvestasi('barang')" style="cursor: pointer;">
                <div class="card-body text-center">
                  <i class="fe-package text-info" style="font-size: 2rem;"></i>
                  <h5 class="card-title mt-2 text-info">Barang</h5>
                  <p class="card-text text-muted">Pengadaan barang seperti peralatan, mesin, dan inventaris</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
          <i class="fe-x"></i> Batal
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Old modal removed - now using enhanced modal from list_investasi.php -->

</div>
</div>
<?php $this->load->view('templates/includes/footer') ?>
<?php $this->load->view('pengaju/purchase_request/list_investasi'); ?>
<script type="text/javascript">
  // Global variables - Define base_url first to ensure availability
  var base_url = '<?php echo base_url(); ?>';
  console.log('Base URL initialized:', base_url);
  
  // Utility function to safely get base_url
  function getBaseUrl() {
    if (typeof base_url === 'undefined' || !base_url) {
      console.error('base_url is not defined, using fallback');
      return '<?php echo base_url(); ?>';
    }
    return base_url;
  }
  
  var $type;
  var save_method;
  var table;

  // Custom CSS for aligning action buttons
  $('<style>')
    .prop('type', 'text/css')
    .html(`
      #table_non_investasi td:nth-child(2) {
        vertical-align: middle !important;
        white-space: nowrap !important;
      }
      #table_non_investasi .btn,
      #table_non_investasi .btn-xs,
      #table_non_investasi .btn-sm {
        margin: 0 2px !important;
        vertical-align: middle !important;
        display: inline-block !important;
        height: auto !important;
        line-height: normal !important;
      }
      #table_non_investasi .btn i {
        vertical-align: middle !important;
      }
    `)
    .appendTo('head');

  $(document).ready(function() {
    console.log('=== Document Ready ===');
    console.log('jQuery version:', $.fn.jquery);
    console.log('Select2 available:', typeof $.fn.select2 !== 'undefined');
    console.log('base_url:', base_url);
    console.log('Modal element exists:', $('#modal_form_non_investasi').length > 0);
    console.log('Pemohon dropdown exists:', $('#pemohon_nama').length > 0);
    console.log('Penyetuju dropdown exists:', $('#penyetuju_nama').length > 0);
    
    table = $('#table_non_investasi').DataTable({
      "processing": true,
      "serverSide": true,
      "order": [[10, "desc"]], // Mengurutkan berdasarkan Document Date (kolom ke-10) secara descending
      "ajax": {
        "url": base_url + "Purchase_request/ajax_list",
        "type": "POST"
      },
      "columnDefs": [{
        "targets": [0, 1, 2, 3],
        "orderable": false
      }, {
        "targets": [1, 2], // Aksi (column 1) and Detail (column 2) columns
        "className": "align-middle"
      }],
      "drawCallback": function(settings) {
        // Reinitialize tooltips for new content
        $('[data-toggle="tooltip"]').tooltip();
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

  function add($type, serviceType = null) {
    save_method = 'add';
    if ($type == 'investasi') {
      $('#form_investasi')[0].reset(); // reset form on modals
      $('.form-group').removeClass('has-error'); // clear error class
      $('.help-block').empty(); // clear error string
      
      // Auto-generate PR number for investasi when modal opens
      loadNextPRNumberInvestasi();
      
      // Show the modal first
      $('#modal_form_investasi').modal('show');
      
      // Set the service type if provided (with delay to ensure modal is fully loaded)
      if (serviceType) {
        // Use a longer delay and ensure the field exists before setting
        setTimeout(function() {
          if ($('#jenis_pengadaan1').length > 0) {
            $('#jenis_pengadaan1').val(serviceType);
            // Force trigger the change event
            $('#jenis_pengadaan1').trigger('change');
            console.log('Service type set to:', serviceType);
            
            // Additional trigger to ensure field visibility
            if (typeof handleJenisPengadaanChangeInvestasi === 'function') {
              handleJenisPengadaanChangeInvestasi();
              console.log('Manually triggered handleJenisPengadaanChangeInvestasi');
            }
          } else {
            console.error('jenis_pengadaan1 element not found');
          }
        }, 1000);
      }
    } else {
      console.log('=== Opening Non-Investasi Modal ===');
      console.log('Service type:', serviceType);
      
      $('#form_non_investasi')[0].reset(); // reset form on modals
      $('.form-group').removeClass('has-error'); // clear error class
      $('.help-block').empty(); // clear error string
      
      // Auto-generate PR number when modal opens
      loadNextPRNumber();
      
      // Auto-generate Order number when modal opens
      loadNextOrderNumber();
      
      // Show the modal first
      console.log('Showing modal #modal_form_non_investasi');
      $('#modal_form_non_investasi').modal('show');
      
      // Simple form - no complex initialization needed
      console.log('=== Simple text inputs - no special initialization required ===');
      
      // Set the service type if provided (with delay to ensure modal is fully loaded)
      if (serviceType) {
        setTimeout(function() {
          if ($('#jenis_pengadaan').length > 0) {
            $('#jenis_pengadaan').val(serviceType);
            // Force trigger the change event
            $('#jenis_pengadaan').trigger('change');
            console.log('Non-investasi service type set to:', serviceType);
            
            // Additional trigger to ensure field visibility
            if (typeof handleJenisPengadaanChange === 'function') {
              handleJenisPengadaanChange();
              console.log('Manually triggered handleJenisPengadaanChange for non-investasi');
            }
          } else {
            console.error('jenis_pengadaan element not found in non-investasi form');
          }
        }, 2000);
      }
    }
  }

  // Function to load auto-generated PR number
  function loadNextPRNumber() {
    // Show loading placeholder
    $('#pr_number').attr('placeholder', 'Generating PR Number...');
    
    $.ajax({
      url: base_url + 'Purchase_request/get_next_pr_number',
      type: 'GET',
      dataType: 'json',
      success: function(response) {
        if (response && response.pr_number) {
          $('#pr_number').val(response.pr_number);
          $('#pr_number').attr('placeholder', 'PR Number auto-generated');
        } else {
          $('#pr_number').attr('placeholder', 'Error generating PR Number');
          console.error('Invalid response:', response);
        }
      },
      error: function(xhr, status, error) {
        $('#pr_number').attr('placeholder', 'Error generating PR Number');
        console.error('Error loading PR number:', error);
      }
    });
  }

  // Function to load auto-generated Order number
  function loadNextOrderNumber() {
    // Show loading placeholder
    $('[name="no_order"]').attr('placeholder', 'Generating Order Number...');
    
    $.ajax({
      url: base_url + 'Purchase_request/get_next_order_number',
      type: 'GET',
      dataType: 'json',
      success: function(response) {
        if (response && response.order_number) {
          $('[name="no_order"]').val(response.order_number);
          $('[name="no_order"]').attr('placeholder', 'Order Number auto-generated');
        } else {
          $('[name="no_order"]').attr('placeholder', 'Error generating Order Number');
          console.error('Invalid response:', response);
        }
      },
      error: function(xhr, status, error) {
        $('[name="no_order"]').attr('placeholder', 'Error: ' + error);
        console.error('AJAX error:', status, error);
      }
    });
  }

  // Function to load auto-generated PR number for Investasi
  function loadNextPRNumberInvestasi() {
    // Show loading placeholder
    $('#pr_number1').attr('placeholder', 'Generating PR Number...');
    
    $.ajax({
      url: base_url + 'Purchase_request_investasi/get_next_pr_number_investasi',
      type: 'GET',
      dataType: 'json',
      success: function(response) {
        if (response && response.pr_number) {
          $('#pr_number1').val(response.pr_number);
          $('#pr_number1').attr('placeholder', 'PR Number auto-generated');
        } else {
          $('#pr_number1').attr('placeholder', 'Error generating PR Number');
          console.error('Invalid response:', response);
        }
      },
      error: function(xhr, status, error) {
        $('#pr_number1').attr('placeholder', 'Error generating PR Number');
        console.error('Error loading PR number investasi:', error);
      }
    });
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
        $('[name="pr_number"]').val(data.pr_number).attr('readonly', true); // Keep readonly in edit mode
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

        // Display content based on jenis_pengadaan
        let content_html = '';
        
        if (data.jenis_pengadaan === 'jasa_konsultasi') {
          // Content for Jasa Konsultasi
          let dokumen_konsultasi = '';
          if (data.dokumen_tor_konsultasi) {
            dokumen_konsultasi += `<p><strong>TOR (Terms of Reference):</strong> <a href="${data.dokumen_tor_konsultasi}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fe-file-text"></i> Download TOR</a></p>`;
          }
          if (data.dokumen_kak_konsultasi) {
            dokumen_konsultasi += `<p><strong>KAK (Kerangka Acuan Kerja):</strong> <a href="${data.dokumen_kak_konsultasi}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fe-file-text"></i> Download KAK</a></p>`;
          }
          if (data.dokumen_pendukung_konsultasi) {
            dokumen_konsultasi += `<p><strong>Dokumen Pendukung:</strong> <a href="${data.dokumen_pendukung_konsultasi}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fe-file-text"></i> Download</a></p>`;
          }

          content_html = `
            <h5 class="mb-2 mt-4"><i class="fe-briefcase"></i> Detail Jasa Konsultasi</h5>
            <div class="card border-light shadow-sm mb-3">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <p><strong>Jenis Pengadaan:</strong> <span class="badge badge-info">Jasa Konsultasi</span></p>
                    <p><strong>Nama Jasa:</strong> ${data.nama_barang || '-'}</p>
                    <p><strong>Order Text:</strong> ${data.order_text || '-'}</p>
                  </div>
                  <div class="col-md-6">
                    <p><strong>Lokasi:</strong> ${data.location || '-'}</p>
                    <p><strong>Alamat:</strong> ${data.address || '-'}</p>
                    <p><strong>Recipient:</strong> ${data.recepient || '-'}</p>
                  </div>
                </div>
                <div class="row">
                  <div class="col-12">
                    <p><strong>Deskripsi Jasa:</strong></p>
                    <div class="border p-2 bg-light">${data.deskripsi || '-'}</div>
                  </div>
                </div>
                ${dokumen_konsultasi ? `
                <div class="row mt-3">
                  <div class="col-12">
                    <h6><i class="fe-file-text"></i> Dokumen Terkait:</h6>
                    ${dokumen_konsultasi}
                  </div>
                </div>` : ''}
              </div>
            </div>`;
            
        } else if (data.jenis_pengadaan === 'jasa_konstruksi' || data.jenis_pengadaan === 'jasa_kontruksi') {
          // Content for Jasa Konstruksi
          let dokumen_konstruksi = '';
          if (data.dokumen_tor_konstruksi) {
            dokumen_konstruksi += `<p><strong>TOR Konstruksi:</strong> <a href="${data.dokumen_tor_konstruksi}" target="_blank" class="btn btn-sm btn-outline-warning"><i class="fe-file-text"></i> Download TOR</a></p>`;
          }
          if (data.dokumen_gambar_teknis_konstruksi) {
            dokumen_konstruksi += `<p><strong>Gambar Teknis:</strong> <a href="${data.dokumen_gambar_teknis_konstruksi}" target="_blank" class="btn btn-sm btn-outline-warning"><i class="fe-image"></i> Download Gambar</a></p>`;
          }
          if (data.dokumen_rab_konstruksi) {
            dokumen_konstruksi += `<p><strong>RAB (Rencana Anggaran Biaya):</strong> <a href="${data.dokumen_rab_konstruksi}" target="_blank" class="btn btn-sm btn-outline-warning"><i class="fe-calculator"></i> Download RAB</a></p>`;
          }
          if (data.dokumen_pendukung_konstruksi) {
            dokumen_konstruksi += `<p><strong>Dokumen Pendukung:</strong> <a href="${data.dokumen_pendukung_konstruksi}" target="_blank" class="btn btn-sm btn-outline-warning"><i class="fe-file-text"></i> Download</a></p>`;
          }

          content_html = `
            <h5 class="mb-2 mt-4"><i class="fe-tool"></i> Detail Jasa Konstruksi</h5>
            <div class="card border-light shadow-sm mb-3">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <p><strong>Jenis Pengadaan:</strong> <span class="badge badge-warning">Jasa Konstruksi</span></p>
                    <p><strong>Nama Pekerjaan:</strong> ${data.nama_barang || '-'}</p>
                    <p><strong>Order Text:</strong> ${data.order_text || '-'}</p>
                  </div>
                  <div class="col-md-6">
                    <p><strong>Lokasi Proyek:</strong> ${data.location || '-'}</p>
                    <p><strong>Alamat:</strong> ${data.address || '-'}</p>
                    <p><strong>Recipient:</strong> ${data.recepient || '-'}</p>
                  </div>
                </div>
                <div class="row">
                  <div class="col-12">
                    <p><strong>Spesifikasi Pekerjaan:</strong></p>
                    <div class="border p-2 bg-light">${data.deskripsi || '-'}</div>
                  </div>
                </div>
                ${dokumen_konstruksi ? `
                <div class="row mt-3">
                  <div class="col-12">
                    <h6><i class="fe-file-text"></i> Dokumen Teknis:</h6>
                    ${dokumen_konstruksi}
                  </div>
                </div>` : ''}
              </div>
            </div>`;
            
        } else {
          // Default content for Barang
          content_html = `
            <h5 class="mb-2 mt-4"><i class="fe-package"></i> Daftar Barang</h5>
            <div class="table-responsive">
              <table class="table table-sm table-hover table-striped table-bordered">
                <thead class="bg-primary text-white">
                  <tr>
                    <th>No</th>
                    <th>Item</th>
                    <th>Material</th>
                    <th>Deskripsi</th>
                    <th>Qty</th>
                    <th>Unit</th>
                    <th>Harga</th>
                    <th>Mata Uang</th>
                  </tr>
                </thead>
                <tbody id="detail_item_list"></tbody>
              </table>
            </div>`;
        }
        
        $('#detail_content_area').html(content_html);
        
        // If it's barang, populate the items table
        if (!data.jenis_pengadaan || data.jenis_pengadaan === 'barang') {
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
        }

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

  // Function untuk admin approve non-investasi
  function admin_approve(id) {
    console.log('Admin approve called with ID: ' + id);
    Swal.fire({
      title: 'Konfirmasi Approve',
      text: 'Apakah Anda yakin ingin menyetujui Purchase Request ini?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#28a745',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, Setujui!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.value || result.isConfirmed) { // Support both old and new SweetAlert2 versions
        console.log('Sending AJAX request to: ' + base_url + 'purchase_request/admin_approve');
        $.ajax({
          url: base_url + 'purchase_request/admin_approve',
          type: 'POST',
          data: { id: id },
          dataType: 'json',
          success: function(response) {
            if (response.status) {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: response.message || 'Purchase Request berhasil disetujui',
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
                text: response.message || 'Gagal melakukan approve'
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

  // Function untuk pilih vendor setelah PR disetujui
  function pilih_vendor(id) {
    console.log('=== Pilih Vendor Function Called ===');
    console.log('PR ID:', id);
    
    // Debug: Check if base_url exists
    if (typeof base_url === 'undefined') {
      console.error('base_url is not defined!');
      alert('base_url is not defined. Please check the page configuration.');
      return;
    }
    console.log('base_url:', base_url);
    
    // Debug: Check if modal exists
    if ($('#modalPilihVendor').length === 0) {
      console.error('Modal #modalPilihVendor not found!');
      alert('Modal not found. Please check the page structure.');
      return;
    }
    
    // Debug: Check if functions exist
    if (typeof resetModalState !== 'function') {
      console.error('resetModalState function not found!');
      alert('resetModalState function not found. Please check the JavaScript.');
      return;
    }
    
    // Debug: Check if Swal exists
    if (typeof Swal === 'undefined') {
      console.error('SweetAlert2 (Swal) is not loaded!');
      alert('SweetAlert2 is not loaded. Please check the page includes.');
      return;
    }
    
    // Reset modal state first
    resetModalState();
    
    // Store the encrypted ID for later use
    $('#pr_id_for_vendor').val(id);
    
    // Test: Try to show modal directly first
    console.log('Testing modal show...');
    
    try {
      $('#modalPilihVendor').modal('show');
      console.log('Modal show successful');
      
      // If modal shows successfully, proceed with AJAX
      setTimeout(function() {
        // Show loading state
        showModalLoading();
        
        // Load PR data
        console.log('Making AJAX call to:', getBaseUrl() + 'purchase_request/get_by_id/' + id);
        loadPRData(id);
      }, 500);
      
    } catch (error) {
      console.error('Error showing modal:', error);
      alert('Error showing modal: ' + error.message);
    }
  }
  
  // Separate function for loading PR data
  function loadPRData(id) {
    $.ajax({
      url: getBaseUrl() + 'purchase_request/get_by_id/' + id,
      type: 'GET',
      dataType: 'json',
      timeout: 15000, // Add timeout
      success: function(data) {
        console.log('AJAX success, data received:', data);
        hideModalLoading();
        if (data) {
          // Fill PR info in modal
          $('#vendor_pr_number').text(data.pr_number || '-');
          $('#vendor_delivery_date').text(data.delivery_date || '-');
          $('#vendor_recepient').text(data.recepient || '-');
          
          // Display jenis pengadaan
          let jenisPengadaan = data.jenis_pengadaan || '-';
          if (jenisPengadaan === 'jasa_konsultasi') {
            jenisPengadaan = 'Jasa Konsultasi';
          } else if (jenisPengadaan === 'jasa_kontruksi') {
            jenisPengadaan = 'Jasa Konstruksi';
          } else if (jenisPengadaan === 'barang') {
            jenisPengadaan = 'Barang';
          }
          $('#vendor_jenis_pengadaan').text(jenisPengadaan);
          
          // Configure modal based on procurement type
          configureModalForProcurementType(data.jenis_pengadaan);
          
          // Populate items table and calculate total
          let totalHarga = 0;
          let itemsTableBody = $('#pr_items_table tbody');
          itemsTableBody.empty();
          
          if (data.items && data.items.length > 0) {
            data.items.forEach(function(item) {
              let itemPrice = parseFloat(item.price) || 0;
              let itemQty = parseFloat(item.qty) || 0;
              let itemTotal = itemPrice * itemQty;
              totalHarga += itemTotal;
              
              // Format currency - ensure valid currency code
              let currency = 'IDR';
              if (item.currency && item.currency.length === 3 && /^[A-Z]{3}$/.test(item.currency)) {
                currency = item.currency;
              }
              
              let priceFormatted = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: currency,
                minimumFractionDigits: 0
              }).format(itemPrice);
              
              let totalFormatted = new Intl.NumberFormat('id-ID', {
                style: 'currency', 
                currency: currency,
                minimumFractionDigits: 0
              }).format(itemTotal);
              
              itemsTableBody.append(`
                <tr>
                  <td>${item.item || '-'}</td>
                  <td>${itemQty}</td>
                  <td>${item.unit || '-'}</td>
                  <td>${priceFormatted}</td>
                  <td>${totalFormatted}</td>
                </tr>
              `);
            });
            
            // Add total row
            let grandTotalFormatted = new Intl.NumberFormat('id-ID', {
              style: 'currency',
              currency: 'IDR',
              minimumFractionDigits: 0
            }).format(totalHarga);
            
            itemsTableBody.append(`
              <tr class="table-info font-weight-bold">
                <td colspan="4" class="text-right">TOTAL:</td>
                <td>${grandTotalFormatted}</td>
              </tr>
            `);
          } else {
            itemsTableBody.append(`
              <tr>
                <td colspan="5" class="text-center text-muted">Tidak ada item yang terdaftar</td>
              </tr>
            `);
          }
          
          // Set default price from PR items (only for goods procurement)
          let currentJenisPengadaan = data.jenis_pengadaan || '';
          if (currentJenisPengadaan === 'barang' || currentJenisPengadaan === '') {
            if (totalHarga > 0) {
              $('#manualPrice').val(totalHarga);
              $('#manualPrice').attr('data-default-price', totalHarga); // Store default price for reset
              console.log('Default price set from PR items: ' + totalHarga);
            } else {
              $('#manualPrice').val('');
              $('#manualPrice').attr('data-default-price', ''); // No default price
              console.log('No price found in PR items, manual input required');
            }
          } else {
            // For services, don't set price
            $('#manualPrice').val('');
            $('#manualPrice').attr('data-default-price', '');
            console.log('Service procurement - price not required');
          }
          
          // Load vendor list with PR ID for filtering
          loadVendorList(id);
          
          // Show modal
          $('#modalPilihVendor').modal('show');
        } else {
          console.error('No data received from server');
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Data PR tidak ditemukan atau tidak valid'
          });
        }
      },
      error: function(xhr, status, error) {
        hideModalLoading();
        console.error('Error loading PR data:', error);
        console.error('XHR:', xhr);
        console.error('Status:', status);
        console.error('Error text:', error);
        
        let errorMessage = 'Gagal memuat data PR: ';
        if (xhr.responseJSON && xhr.responseJSON.error) {
          errorMessage += xhr.responseJSON.error;
        } else if (xhr.responseText) {
          errorMessage += xhr.responseText;
        } else {
          errorMessage += (error || xhr.statusText || 'Koneksi bermasalah');
        }
        
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: errorMessage
        });
      }
    });
  }

  // Function untuk load daftar vendor
  function loadVendorList(pr_id) {
    console.log('Loading vendor list from: ' + base_url + 'purchase_request/get_vendor_list');
    console.log('PR ID for filtering: ' + pr_id);
    
    // Check if vendor select exists
    if ($('#selectedVendor').length === 0) {
      console.error('Vendor select #selectedVendor not found!');
      return;
    }
    
    // Show loading in vendor select
    $('#selectedVendor').empty().append('<option value="">Memuat vendor...</option>').prop('disabled', true);
    
    $.ajax({
      url: base_url + 'purchase_request/get_vendor_list',
      type: 'GET',
      data: { pr_id: pr_id },
      dataType: 'json',
      timeout: 10000,
      success: function(response) {
        // Re-enable vendor select
        $('#selectedVendor').prop('disabled', false);
        console.log('Vendor response:', response);
        console.log('Response type:', typeof response);
        
        let vendorSelect = $('#selectedVendor');
        vendorSelect.empty();
        vendorSelect.append('<option value="">-- Pilih Vendor --</option>');
        
        if (response && response.error) {
          console.error('Server error:', response.error);
          vendorSelect.append('<option value="">Error: ' + response.error + '</option>');
          return;
        }
        
        if (response && response.length > 0) {
          console.log('Found ' + response.length + ' approved vendors matching procurement type');
          
          $.each(response, function(index, vendor) {
            console.log('Adding vendor: ' + vendor.nama_vendor + ' (ID: ' + vendor.id_vendor + ')');
            console.log('  - Business Category: ' + vendor.business_category);
            console.log('  - Jenis Pengadaan Filter: ' + vendor.jenis_pengadaan_filter);
            
            vendorSelect.append(
              '<option value="' + vendor.user_id + '" data-vendor="' + JSON.stringify(vendor).replace(/"/g, '&quot;') + '">' + 
              vendor.nama_vendor + ' (' + vendor.email + ')' +
              '</option>'
            );
          });
        } else {
          vendorSelect.append('<option value="">Tidak ada vendor yang sesuai dengan jenis pengadaan</option>');
          console.log('No approved vendors found matching procurement type');
        }
      },
      error: function(xhr, status, error) {
        console.error('AJAX Error:', status, error);
        console.error('Response:', xhr.responseText);
        
        // Re-enable vendor select and show error
        $('#selectedVendor').prop('disabled', false);
        $('#selectedVendor').empty().append('<option value="">Error: Gagal memuat vendor</option>');
        
        let errorMessage = 'Gagal memuat daftar vendor';
        if (status === 'timeout') {
          errorMessage = 'Timeout - koneksi terlalu lambat';
        } else if (xhr.status === 404) {
          errorMessage = 'Endpoint tidak ditemukan';
        } else if (xhr.status === 500) {
          errorMessage = 'Error server internal';
        }
        
        Swal.fire({
          icon: 'error',
          title: 'Error Loading Vendors',
          text: errorMessage,
          footer: 'Status: ' + status + (error ? ' - ' + error : '')
        });
      }
    });
  }

  // Event handler untuk vendor selection change
  $(document).on('change', '#selectedVendor', function() {
    let selectedOption = $(this).find('option:selected');
    if (selectedOption.val()) {
      let vendorData = JSON.parse(selectedOption.attr('data-vendor').replace(/&quot;/g, '"'));
      
      // Show vendor info
      $('#vendor_name').text(vendorData.nama_vendor || '-');
      $('#vendor_email').text(vendorData.email || '-');
      $('#vendor_phone').text(vendorData.phone || '-');
      $('#vendor_status').text(vendorData.status || '-');
      $('#vendorInfo').show();
    } else {
      $('#vendorInfo').hide();
    }
  });

  // Event handler untuk Generate PO button
  $(document).on('click', '#btnGeneratePO', function() {
    let form = $('#formPilihVendor');
    
    // Basic validation - vendor selection is always required
    if (!$('#selectedVendor').val()) {
      Swal.fire({
        icon: 'warning',
        title: 'Perhatian!',
        text: 'Silakan pilih vendor terlebih dahulu'
      });
      return;
    }
    
    // Get current procurement type from modal
    let isServiceProcurement = $('#service_info_section').is(':visible');
    
    // Price validation only for goods procurement
    if (!isServiceProcurement) {
      if (!$('#manualPrice').val() || parseFloat($('#manualPrice').val()) <= 0) {
        Swal.fire({
          icon: 'warning',
          title: 'Perhatian!',
          text: 'Silakan masukkan harga yang valid'
        });
        return;
      }
    } else {
      // SPK file validation for service procurement
      if (!$('#spk_file').val()) {
        Swal.fire({
          icon: 'warning',
          title: 'Perhatian!',
          text: 'Silakan pilih file SPK terlebih dahulu'
        });
        return;
      }
      
      // Validate file size (10MB max)
      let fileInput = document.getElementById('spk_file');
      if (fileInput.files.length > 0) {
        let fileSize = fileInput.files[0].size;
        let maxSize = 10 * 1024 * 1024; // 10MB in bytes
        
        if (fileSize > maxSize) {
          Swal.fire({
            icon: 'warning',
            title: 'File Terlalu Besar!',
            text: 'Ukuran file SPK tidak boleh lebih dari 10MB'
          });
          return;
        }
      }
    }
    
    // Different confirmation messages based on procurement type
    let confirmTitle = isServiceProcurement ? 'Konfirmasi Upload SPK' : 'Konfirmasi Generate PO';
    let confirmText = isServiceProcurement 
      ? 'Apakah Anda yakin ingin mengupload SPK dan mengirimnya ke vendor? Proses akan selesai setelah SPK terkirim (tidak ada PO).'
      : 'Apakah Anda yakin ingin membuat Purchase Order dengan vendor ini?';
    let confirmButtonText = isServiceProcurement ? 'Ya, Upload & Kirim SPK!' : 'Ya, Generate PO!';
    
    // Confirm before processing
    Swal.fire({
      title: confirmTitle,
      text: confirmText,
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#28a745',
      cancelButtonColor: '#d33',
      confirmButtonText: confirmButtonText,
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.value || result.isConfirmed) {
        if (isServiceProcurement) {
          uploadSPKAndSelectVendor();
        } else {
          generatePOFromVendor();
        }
      }
    });
  });

  // Function untuk generate PO
  function generatePOFromVendor() {
    let formData = {
      pr_id: $('#pr_id_for_vendor').val(),
      vendor_id: $('#selectedVendor').val(),
      manual_price: $('#manualPrice').val(),
      currency: $('#currency').val(),
      notes: $('#vendorNotes').val()
    };
    
    // Debug: Log data yang akan dikirim
    console.log('Sending data to generate PO:', formData);
    console.log('PR ID value:', formData.pr_id);
    console.log('Vendor ID value:', formData.vendor_id);
    console.log('Manual price value:', formData.manual_price);
    console.log('Currency value:', formData.currency);
    console.log('Notes value:', formData.notes);
    
    $('#btnGeneratePO').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
    
    $.ajax({
      url: getBaseUrl() + 'purchase_request/generate_po_from_vendor',
      type: 'POST',
      data: formData,
      dataType: 'json',
      success: function(response) {
        $('#btnGeneratePO').prop('disabled', false).html('<i class="fas fa-shopping-cart"></i> Generate PO');
        
        if (response.status) {
          $('#modalPilihVendor').modal('hide');
          
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: response.message || 'Purchase Order berhasil dibuat',
            showConfirmButton: false,
            timer: 3000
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
            text: response.message || 'Gagal membuat Purchase Order'
          });
        }
      },
      error: function(xhr) {
        $('#btnGeneratePO').prop('disabled', false).html('<i class="fas fa-shopping-cart"></i> Generate PO');
        
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: 'Terjadi kesalahan: ' + xhr.statusText
        });
      }
    });
  }

  // Function untuk upload SPK dan select vendor untuk jasa konsultasi/konstruksi
  function uploadSPKAndSelectVendor() {
    // Create FormData for file upload
    let formData = new FormData();
    formData.append('pr_id', $('#pr_id_for_vendor').val());
    formData.append('vendor_id', $('#selectedVendor').val());
    formData.append('notes', $('#vendorNotes').val());
    formData.append('type', 'service_vendor_selection');
    
    // Add SPK file
    let spkFile = document.getElementById('spk_file').files[0];
    if (spkFile) {
      formData.append('spk_file', spkFile);
    }
    
    // Debug: Log data yang akan dikirim
    console.log('Uploading SPK and selecting vendor for service');
    console.log('PR ID value:', $('#pr_id_for_vendor').val());
    console.log('Vendor ID value:', $('#selectedVendor').val());
    console.log('Notes value:', $('#vendorNotes').val());
    console.log('SPK File:', spkFile ? spkFile.name : 'No file');
    
    $('#btnGeneratePO').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Uploading...');
    
    $.ajax({
      url: getBaseUrl() + 'purchase_request/upload_spk_and_select_vendor',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      success: function(response) {
        $('#btnGeneratePO').prop('disabled', false).html('<i class="fas fa-cloud-upload-alt"></i> Upload SPK & Pilih Vendor');
        
        if (response.status) {
          $('#modalPilihVendor').modal('hide');
          
          Swal.fire({
            icon: 'success',
            title: 'Proses Selesai!',
            text: response.message || 'SPK berhasil diupload dan dikirim ke vendor. Pengadaan jasa selesai.',
            showConfirmButton: true,
            confirmButtonText: 'OK',
            timer: 5000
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
            text: response.message || 'Gagal mengupload SPK atau memilih vendor'
          });
        }
      },
      error: function(xhr) {
        $('#btnGeneratePO').prop('disabled', false).html('<i class="fas fa-cloud-upload-alt"></i> Upload SPK & Pilih Vendor');
        
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: 'Terjadi kesalahan: ' + xhr.statusText
        });
      }
    });
  }

  // Function untuk reset harga ke default dari PR items
  function resetToDefaultPrice() {
    let defaultPrice = $('#manualPrice').attr('data-default-price');
    if (defaultPrice && defaultPrice !== '') {
      $('#manualPrice').val(defaultPrice);
      console.log('Price reset to default: ' + defaultPrice);
    } else {
      $('#manualPrice').val('');
      console.log('No default price available, cleared price field');
    }
  }

  // Helper functions untuk modal state management
  function resetModalState() {
    console.log('Resetting modal state...');
    
    // Reset form with safety check
    if ($('#formPilihVendor').length > 0) {
      try {
        $('#formPilihVendor')[0].reset();
        console.log('Form reset successful');
      } catch (error) {
        console.error('Error resetting form:', error);
        // Fallback: manually reset form elements
        $('#formPilihVendor input[type="text"], #formPilihVendor input[type="number"], #formPilihVendor textarea').val('');
        $('#formPilihVendor select').prop('selectedIndex', 0);
      }
    } else {
      console.error('Form #formPilihVendor not found!');
    }
    
    // Reset hidden field
    if ($('#pr_id_for_vendor').length > 0) {
      $('#pr_id_for_vendor').val('');
    }
    
    // Reset vendor selection
    if ($('#selectedVendor').length > 0) {
      $('#selectedVendor').empty().append('<option value="">-- Pilih Vendor --</option>');
    }
    
    // Reset vendor info
    if ($('#vendorInfo').length > 0) {
      $('#vendorInfo').hide();
    }
    
    // Reset PR info
    $('#vendor_pr_number, #vendor_delivery_date, #vendor_recepient, #vendor_jenis_pengadaan').text('-');
    
    // Reset items table
    if ($('#pr_items_table tbody').length > 0) {
      $('#pr_items_table tbody').empty();
    }
    
    console.log('Modal state reset completed');
    
    // Reset price
    $('#manualPrice').val('').attr('data-default-price', '');
    
    // Reset button state
    $('#btnGeneratePO').prop('disabled', false);
    
    // Reset modal configuration to default (goods procurement)
    $('#modal_vendor_title').text('Pilih Vendor & Input Harga');
    $('#pr_items_section').show();
    $('#manual_price_section').show();
    $('#currency_section').show();
    $('#service_info_section').hide();
    $('#spk_upload_section').hide();
    $('#btn_action_text').html('<i class="fas fa-shopping-cart"></i> Generate PO');
    $('#manualPrice').attr('required', true);
    $('#spk_file').removeAttr('required');
    
    // Reset file input
    $('#spk_file').val('');
    $('.custom-file-label').text('Pilih file SPK...');
    $('#spk_file_preview').hide();
    
    console.log('Modal state reset');
  }

  // Function to configure modal based on procurement type
  function configureModalForProcurementType(jenisPengadaan) {
    console.log('Configuring modal for procurement type:', jenisPengadaan);
    
    if (jenisPengadaan === 'jasa_konsultasi' || jenisPengadaan === 'jasa_kontruksi' || jenisPengadaan === 'jasa_konstruksi') {
      // For consultation and construction services
      
      // Update modal title
      $('#modal_vendor_title').text('Upload SPK & Pilih Vendor');
      
      // Hide price-related sections
      $('#pr_items_section').hide();
      $('#manual_price_section').hide();
      $('#currency_section').hide();
      
      // Show service info section and SPK upload section
      $('#service_info_section').show();
      $('#spk_upload_section').show();
      
      // Update button text
      $('#btn_action_text').html('<i class="fas fa-cloud-upload-alt"></i> Upload SPK & Pilih Vendor');
      
      // Remove required attribute from price field and add required for SPK file
      $('#manualPrice').removeAttr('required');
      $('#spk_file').attr('required', true);
      
      console.log('Modal configured for service procurement (consultation/construction)');
      
    } else {
      // For goods procurement (default)
      
      // Update modal title
      $('#modal_vendor_title').text('Pilih Vendor & Input Harga');
      
      // Show price-related sections
      $('#pr_items_section').show();
      $('#manual_price_section').show();
      $('#currency_section').show();
      
      // Hide service info section and SPK upload section
      $('#service_info_section').hide();
      $('#spk_upload_section').hide();
      
      // Update button text
      $('#btn_action_text').html('<i class="fas fa-shopping-cart"></i> Generate PO');
      
      // Add required attribute to price field and remove required from SPK file
      $('#manualPrice').attr('required', true);
      $('#spk_file').removeAttr('required');
      
      console.log('Modal configured for goods procurement');
    }
  }

  function showModalLoading() {
    let loadingHtml = '<div id="modal-loading" class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><br><small class="text-muted">Memuat data...</small></div>';
    $('#modalPilihVendor .modal-body').prepend(loadingHtml);
    $('#modalPilihVendor .modal-footer button').prop('disabled', true);
  }

  function hideModalLoading() {
    $('#modal-loading').remove();
    $('#modalPilihVendor .modal-footer button').prop('disabled', false);
  }

  // Modal event handlers
  $('#modalPilihVendor').on('hidden.bs.modal', function() {
    // Reset modal state when closed
    resetModalState();
    console.log('Modal closed and reset');
  });

  // Prevent multiple modal instances
  $('#modalPilihVendor').on('show.bs.modal', function(e) {
    // Close any other modals first
    $('.modal').not(this).modal('hide');
  });

  // Fix modal backdrop issues
  $('#modalPilihVendor').on('shown.bs.modal', function () {
    $('body').addClass('modal-open');
    console.log('Modal vendor selection opened successfully');
  });

  // Ensure proper cleanup
  $('#modalPilihVendor').on('hide.bs.modal', function () {
    console.log('Modal vendor selection closing');
  });

  // Handle SPK file input change
  $(document).on('change', '#spk_file', function() {
    let fileInput = this;
    let fileName = fileInput.files.length > 0 ? fileInput.files[0].name : '';
    
    if (fileName) {
      // Update file label
      $(this).next('.custom-file-label').text(fileName);
      
      // Show file preview
      $('#spk_file_name').text(fileName);
      $('#spk_file_preview').show();
      
      console.log('SPK file selected:', fileName);
    } else {
      // Reset file label
      $(this).next('.custom-file-label').text('Pilih file SPK...');
      $('#spk_file_preview').hide();
    }
  });

  // Simple form initialization - no more dropdown complexity
  function initSimpleForm() {
    console.log('=== Form initialized with simple text inputs ===');
    console.log('No API calls needed - user can input names and positions manually');
  }


  // Handle Jenis Pengadaan change to show/hide specific fields
  function handleJenisPengadaanChange() {
    var jenisPengadaan = $('#jenis_pengadaan').val();
    
    // Hide all procurement-specific fields first
    $('.procurement-fields').hide();
    
    // Remove required attributes from all procurement fields
    $('.procurement-fields input, .procurement-fields textarea, .procurement-fields select').each(function() {
      $(this).removeAttr('required');
    });
    
    // Show and set required attributes based on selected procurement type
    if (jenisPengadaan === 'barang') {
      $('.barang-fields').show();
      $('.barang-only').show(); // Show Daftar Barang table
      // Set required fields for Barang
      $('textarea[name="spesifikasi_teknis"]').attr('required', true);
      $('input[name="garansi"]').attr('required', true);
      
    } else if (jenisPengadaan === 'jasa_konsultasi') {
      $('.jasa-konsultasi-fields').show();
      $('.barang-only').hide(); // Hide Daftar Barang table for consulting
      // Set required fields for Jasa Konsultasi
      $('input[name="nama_pekerjaan_konsultasi"]').attr('required', true);
      $('input[name="lokasi_konsultasi"]').attr('required', true);
      $('textarea[name="lingkup_pekerjaan_konsultasi"]').attr('required', true);
      $('input[name="estimasi_biaya_konsultasi"]').attr('required', true);
      $('input[name="durasi_konsultasi"]').attr('required', true);
      $('textarea[name="justifikasi_kebutuhan_konsultasi"]').attr('required', true);
      
    } else if (jenisPengadaan === 'jasa_kontruksi') {
      $('.jasa-konstruksi-fields').show();
      $('.barang-only').hide(); // Hide Daftar Barang table for construction
      // Set required fields for Jasa Konstruksi
      $('input[name="nama_pekerjaan_konstruksi"]').attr('required', true);
      $('input[name="lokasi_konstruksi"]').attr('required', true);
      $('textarea[name="lingkup_pekerjaan_konstruksi"]').attr('required', true);
      $('input[name="estimasi_biaya_konstruksi"]').attr('required', true);
      $('input[name="durasi_konstruksi"]').attr('required', true);
      $('textarea[name="justifikasi_kebutuhan_konstruksi"]').attr('required', true);
    } else {
      // If no procurement type selected, hide Daftar Barang table
      $('.barang-only').hide();
    }
  }

  // Bind event handler to jenis_pengadaan dropdown
  $(document).on('change', '#jenis_pengadaan', handleJenisPengadaanChange);

  // Initialize modal when shown - simplified version
  $('#modal_form_non_investasi').on('shown.bs.modal', function() {
    console.log('=== Modal shown.bs.modal event triggered ===');
    
    // Initialize simple form
    initSimpleForm();
    
    // Reset and handle initial procurement type selection
    setTimeout(function() {
      console.log('Calling handleJenisPengadaanChange...');
      handleJenisPengadaanChange();
    }, 100);
  });

  // Handle custom file input to show selected file name
  $(document).on('change', '.custom-file-input', function() {
    var fileName = $(this).val().split('\\').pop();
    $(this).next('.custom-file-label').html(fileName);
  });

  // Handle berkas_memo file input specifically
  $(document).on('change', '#berkas_memo', function() {
    var fileName = $(this).val().split('\\').pop();
    $('#berkas_memo_name').html(fileName);
  });

  // Service Type Selection Functions for Investasi
  function showServiceTypeSelection() {
    $('#serviceTypeModal').modal('show');
  }

  function selectServiceType(serviceType) {
    $('#serviceTypeModal').modal('hide');
    
    // Map service type to match form values (handle typo in form)
    var mappedServiceType = serviceType;
    if (serviceType === 'jasa_konstruksi') {
      mappedServiceType = 'jasa_kontruksi'; // Form has typo, use form's spelling
    }
    
    // Wait for modal to close before opening the form
    setTimeout(function() {
      // Call the original add function with the service type
      add('investasi', mappedServiceType);
    }, 300);
  }

  // Service Type Selection Functions for Non-Investasi
  function showServiceTypeSelectionNonInvestasi() {
    $('#serviceTypeModalNonInvestasi').modal('show');
  }

  function selectServiceTypeNonInvestasi(serviceType) {
    $('#serviceTypeModalNonInvestasi').modal('hide');
    
    // Map service type to match form values (handle typo in form)
    var mappedServiceType = serviceType;
    if (serviceType === 'jasa_konstruksi') {
      mappedServiceType = 'jasa_kontruksi'; // Form has typo, use form's spelling
    }
    
    // Wait for modal to close before opening the form
    setTimeout(function() {
      // Call the original add function with the service type
      add('non_investasi', mappedServiceType);
    }, 300);
  }

  // Add CSS for service type card hover effects
  $(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    $('<style>')
      .prop('type', 'text/css')
      .html(`
        .service-type-card:hover {
          transform: translateY(-2px);
          box-shadow: 0 4px 8px rgba(0,0,0,0.1);
          transition: all 0.3s ease;
        }
        .service-type-card {
          transition: all 0.3s ease;
        }
        .service-type-card:hover .card-body {
          background-color: #f8f9fa;
        }
      `)
      .appendTo('head');
  });
</script>
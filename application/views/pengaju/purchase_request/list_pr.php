<!-- Header Breadcrumb dan Tombol Create -->
<div class="row">
  <div class="col-12">
    <div class="page-title-box">
      <div class="page-title-right">
        <ol class="breadcrumb m-0">
          <li class="breadcrumb-item">
            <a href="javascript:void(0);">Purchase</a>
          </li>
          <li class="breadcrumb-item active">Purchase Request</li>
        </ol>
      </div>
      <?= $TombolCreate ?>
    </div>
  </div>
</div>

<!-- Tabel -->
<div class="row">
  <div class="col-sm-12">
    <div class="card card-border">
      <div class="card-header border-primary pb-0"></div>
      <div class="card-body table-responsive">
        <table id="table" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse:collapse;border-spacing:0;width:100%;">
          <thead>
            <tr>
              <th width="2%">No</th>
              <th class="text-center" width="8%">Action</th>
              <th>Nomor PR</th>
              <th>Tanggal</th>
              <th>Unit</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <!-- Data akan dimasukkan lewat backend -->
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Pilih Jenis Pengajuan -->
<div class="modal fade" id="modalPilihJenis" tabindex="-1" role="dialog" aria-labelledby="modalPilihJenisLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalPilihJenisLabel">Pilih Jenis Pengajuan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <p>Silakan pilih jenis pengajuan:</p>
        <button type="button" class="btn btn-success m-2" onclick="loadForm('investasi')">Investasi</button>
        <button type="button" class="btn btn-info m-2" onclick="loadForm('non-investasi')">Non-Investasi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Container: akan diisi via AJAX -->
<div id="modal_content"></div>

<!-- JS: load modal content via AJAX -->
<script>
  // Simpan data PR sementara di array
  let prList = [];

  // Fungsi untuk simpan data dari form non-investasi
  function save_non_investasi() {
    const nama = $('#nama_pengadaan').val();
    const jenis = $('#jenis_barang').val();
    const jumlah = parseInt($('#jumlah').val());
    const harga = parseInt($('#harga_satuan').val());
    const deskripsi = $('#deskripsi').val();

    // Validasi input
    if (!nama || !jenis || !jumlah || !harga) {
      alert('Harap lengkapi semua kolom yang wajib diisi!');
      return;
    }

    // Buat data PR baru
    const nomorPR = 'PR-' + new Date().getTime(); // contoh auto-generate nomor PR
    const tanggal = new Date().toISOString().split('T')[0]; // format: yyyy-mm-dd
    const unit = 'Unit A'; // contoh statis
    const status = 'Draft';

    const data = {
      nomor: prList.length + 1,
      nomorPR,
      tanggal,
      unit,
      nama,
      jenis,
      jumlah,
      harga,
      total: jumlah * harga,
      status,
      deskripsi
    };

    // Masukkan ke array & update tabel
    prList.push(data);
    updateTablePR();

    // Tutup modal & reset form
    $('#modal_form_non_investasi').modal('hide');
    $('#form_non_investasi')[0].reset();
  }

  // Tampilkan semua data di tabel
  function updateTablePR() {
    const tbody = $('#table tbody');
    tbody.empty(); // kosongkan isian lama

    prList.forEach(pr => {
      tbody.append(`
        <tr>
          <td>${pr.nomor}</td>
          <td class="text-center">
            <button class="btn btn-sm btn-info" onclick="alert('Detail PR: ${pr.nomorPR}')">
              <i class="fe-eye"></i>
            </button>
            <button class="btn btn-sm btn-danger" onclick="deletePR(${pr.nomor})">
              <i class="fe-trash"></i>
            </button>
          </td>
          <td>${pr.nomorPR}</td>
          <td>${pr.tanggal}</td>
          <td>${pr.unit}</td>
          <td><span class="badge badge-secondary">${pr.status}</span></td>
        </tr>
      `);
    });
  }

  // Hapus data berdasarkan nomor urut
  function deletePR(nomor) {
    prList = prList.filter(p => p.nomor !== nomor);
    prList.forEach((p, i) => p.nomor = i + 1); // reset nomor urut
    updateTablePR();
  }

  // Format ke rupiah (opsional kalau mau tampil harga di tabel)
  function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  }

  // Fungsi load form modal (sudah kamu punya)
  function loadForm(jenis) {
    $.ajax({
      url: "<?= base_url() ?>purchase_request/create/" + jenis,
      type: 'GET',
      dataType: 'html',
      success: function(data) {
        $('#modal_content').html(data);
        $('#modal_form_' + jenis.replace('-', '_')).modal('show');
      },
      error: function() {
        alert('Gagal memuat form ' + jenis);
      }
    });

    $('#modalPilihJenis').modal('hide');
  }
</script>


<?php $this->load->view('templates/includes/footer') ?>
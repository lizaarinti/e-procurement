<div class="page-content">
  <div class="container-fluid">

    <!-- Title + Button -->
    <div class="row mb-3 align-items-center">
      <div class="col-md-6">
        <h4 class="page-title"><?= $title ?></h4>
      </div>
    </div>

    <!-- Searchbar + Button Create -->
    <div class="row mb-3 align-items-center">
      <div class="col-md-4">
        <form action="<?= base_url('purchase_request') ?>" method="get">
          <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Cari PR..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
            <div class="input-group-append">
              <button class="btn btn-secondary" type="submit"><i class="mdi mdi-magnify"></i></button>
            </div>
          </div>
        </form>
      </div>
      <div class="col-md-6 text-md-right ml-auto">
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#pilihKategoriModal">
          <i class="mdi mdi-plus"></i> <?= $create ?>
        </button>
      </div>
    </div>

    <!-- Table -->
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover mb-0">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Pengaju</th>
                <th>Kategori</th>
                <th>Tanggal Pengajuan</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (isset($purchase_requests) && !empty($purchase_requests)) : ?>
                <?php foreach ($purchase_requests as $key => $pr) : ?>
                  <tr>
                    <td><?= $key + 1 ?></td>
                    <td><?= $pr['nomor_pr'] ?></td>
                    <td><?= $pr['judul_pr'] ?></td>
                    <td><?= date('d/m/Y', strtotime($pr['tanggal'])) ?></td>
                    <td>
                      <span class="badge badge-<?= $pr['status'] == 'Approved' ? 'success' : 'warning' ?>">
                        <?= $pr['status'] ?>
                      </span>
                    </td>
                    <td>
                      <a href="<?= base_url('purchase_request/detail/' . $pr['id']) ?>" class="btn btn-sm btn-info">
                        <i class="mdi mdi-eye"></i>
                      </a>
                      <a href="<?= base_url('purchase_request/delete/' . $pr['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus?')">
                        <i class="mdi mdi-delete"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else : ?>
                <tr>
                  <td colspan="6" class="text-center">Belum ada data Purchase Request</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <?php if (isset($pagination)) : ?>
          <div class="mt-3">
            <?= $pagination ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div> <!-- container-fluid -->
</div> <!-- page-content -->

<!-- Modal Pilih Kategori -->
<div class="modal fade" id="pilihKategoriModal" tabindex="-1" role="dialog" aria-labelledby="pilihKategoriModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="pilihKategoriModalLabel">Pilih Kategori PR</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <p>Silakan pilih kategori form PR yang ingin diajukan:</p>
        <!-- Tombol Investasi di atas -->
        <div class="mb-2">
          <button id="btnInvestasi" class="btn btn-primary btn-block">Investasi</button>
        </div>
        <!-- Tombol Non-Investasi di bawah -->
        <div>
          <button id="btnNonInvestasi" class="btn btn-success btn-block">Non-Investasi</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Muat jQuery dari CDN terlebih dahulu -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Skrip lain yang bergantung pada jQuery -->
<script>
  $(document).ready(function() {
    $('#btnInvestasi').click(function() {
      window.location.href = "<?= base_url('purchase_request/create?kategori=investasi') ?>";
    });

    $('#btnNonInvestasi').click(function() {
      window.location.href = "<?= base_url('purchase_request/create?kategori=non-investasi') ?>";
    });
  });
</script>





<!-- Link ke Bootstrap CSS -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

<!-- Link ke jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<!-- Link ke Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
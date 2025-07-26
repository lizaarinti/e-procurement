<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex justify-content-between align-items-center">
            <h4 class="mb-0 font-size-18">SPK - Surat Perintah Kerja</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);"><?php echo $m ?></a></li>
                    <li class="breadcrumb-item active"><?php echo $ml ?></li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">
                    <i class="fas fa-file-contract"></i> Daftar SPK yang Diterima
                </h4>

                <?php if (empty($spk_list)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Belum ada SPK</strong><br>
                        Anda belum menerima Surat Perintah Kerja untuk pengadaan jasa.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                            <thead class="thead-dark">
                                <tr>
                                    <th>No</th>
                                    <th>PR Number</th>
                                    <th>Jenis Pengadaan</th>
                                    <th>Tanggal</th>
                                    <th>Pemohon</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($spk_list as $index => $spk): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td>
                                            <strong><?php echo $spk->pr_number; ?></strong><br>
                                            <small class="text-muted"><?php echo date('d M Y', strtotime($spk->document_date)); ?></small>
                                        </td>
                                        <td>
                                            <?php 
                                                $jenis_display = '';
                                                switch($spk->jenis_pengadaan) {
                                                    case 'jasa_konsultasi':
                                                        $jenis_display = '<span class="badge badge-info">Jasa Konsultasi</span>';
                                                        break;
                                                    case 'jasa_kontruksi':
                                                    case 'jasa_konstruksi':
                                                        $jenis_display = '<span class="badge badge-warning">Jasa Konstruksi</span>';
                                                        break;
                                                    default:
                                                        $jenis_display = '<span class="badge badge-secondary">' . ucfirst($spk->jenis_pengadaan) . '</span>';
                                                }
                                                echo $jenis_display;
                                                
                                                // Add Work Order indicator if it's a work order
                                                if (isset($spk->document_type) && $spk->document_type === 'work_order') {
                                                    echo '<br><small class="badge badge-success mt-1">Work Order</small>';
                                                }
                                            ?>
                                        </td>
                                        <td>
                                            <strong>Dokumen:</strong> <?php echo date('d M Y', strtotime($spk->document_date)); ?><br>
                                            <strong>Delivery:</strong> <?php echo date('d M Y', strtotime($spk->delivery_date)); ?>
                                        </td>
                                        <td>
                                            <strong><?php echo $spk->pemohon; ?></strong><br>
                                            <small class="text-muted"><?php echo $spk->jabatan_pemohon; ?></small>
                                        </td>
                                        <td>
                                            <strong><?php echo $spk->location; ?></strong><br>
                                            <small class="text-muted"><?php echo $spk->address; ?></small>
                                        </td>
                                        <td>
                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle"></i> Selesai
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <?php 
                                                    // Handle different ID fields for SPK vs Work Order
                                                    $item_id = isset($spk->id_pengajuan_pembelian_non_investasi) 
                                                              ? $spk->id_pengajuan_pembelian_non_investasi 
                                                              : $spk->pr_number; // For Work Order, use pr_number (WO-XX)
                                                    
                                                    $detail_function = (isset($spk->document_type) && $spk->document_type === 'work_order') 
                                                                     ? 'viewWorkOrderDetails' 
                                                                     : 'viewSPKDetails';
                                                ?>
                                                <button type="button" class="btn btn-sm btn-info" onclick="<?php echo $detail_function; ?>('<?php echo $item_id; ?>')">
                                                    <i class="fas fa-eye"></i> Detail
                                                </button>
                                                <a href="<?php echo base_url('vendors/download_spk/' . $item_id); ?>" 
                                                   class="btn btn-sm btn-success" target="_blank">
                                                    <i class="fas fa-download"></i> 
                                                    <?php echo (isset($spk->document_type) && $spk->document_type === 'work_order') ? 'Download WO' : 'Download SPK'; ?>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail SPK -->
<div class="modal fade" id="modalDetailSPK" tabindex="-1" role="dialog" aria-labelledby="modalDetailSPKLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="modalDetailSPKLabel">
                    <i class="fas fa-file-contract"></i> Detail SPK
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modalDetailSPKBody">
                <!-- Content will be loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<script>
function viewSPKDetails(prId) {
    $('#modalDetailSPKBody').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
    $('#modalDetailSPK').modal('show');
    
    // Find SPK data from the table
    <?php if (!empty($spk_list)): ?>
        var spkData = <?php echo json_encode($spk_list); ?>;
        var selectedSPK = spkData.find(function(spk) {
            // Handle both traditional SPK and Work Order IDs
            if (spk.id_pengajuan_pembelian_non_investasi) {
                return spk.id_pengajuan_pembelian_non_investasi === prId;
            } else {
                return spk.pr_number === prId;
            }
        });
        
        if (selectedSPK) {
            var detailHtml = `
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-info-circle"></i> Informasi Dasar</h6>
                        <table class="table table-sm">
                            <tr><td><strong>PR Number:</strong></td><td>${selectedSPK.pr_number}</td></tr>
                            <tr><td><strong>Jenis Pengadaan:</strong></td><td>${selectedSPK.jenis_pengadaan}</td></tr>
                            <tr><td><strong>Tanggal Dokumen:</strong></td><td>${selectedSPK.document_date}</td></tr>
                            <tr><td><strong>Tanggal Delivery:</strong></td><td>${selectedSPK.delivery_date}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-user"></i> Informasi Pemohon</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Nama:</strong></td><td>${selectedSPK.pemohon}</td></tr>
                            <tr><td><strong>Jabatan:</strong></td><td>${selectedSPK.jabatan_pemohon}</td></tr>
                            <tr><td><strong>Penerima:</strong></td><td>${selectedSPK.recepient}</td></tr>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <h6><i class="fas fa-map-marker-alt"></i> Lokasi Pekerjaan</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Lokasi:</strong></td><td>${selectedSPK.location}</td></tr>
                            <tr><td><strong>Alamat:</strong></td><td>${selectedSPK.address}</td></tr>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <h6><i class="fas fa-sticky-note"></i> Catatan</h6>
                        <div class="alert alert-secondary">
                            ${selectedSPK.catatan}
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> 
                            <strong>SPK siap didownload dan dikerjakan</strong><br>
                            Silakan download dokumen SPK untuk memulai pekerjaan sesuai dengan ketentuan yang berlaku.
                        </div>
                    </div>
                </div>
            `;
            
            $('#modalDetailSPKBody').html(detailHtml);
        }
    <?php endif; ?>
}

function viewWorkOrderDetails(woId) {
    $('#modalDetailSPKBody').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
    $('#modalDetailSPK').modal('show');
    
    // Find Work Order data from the table
    <?php if (!empty($spk_list)): ?>
        var spkData = <?php echo json_encode($spk_list); ?>;
        var selectedWO = spkData.find(function(spk) {
            return spk.pr_number === woId && spk.document_type === 'work_order';
        });
        
        if (selectedWO) {
            var detailHtml = `
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-briefcase"></i> Informasi Work Order</h6>
                        <table class="table table-sm">
                            <tr><td><strong>WO Number:</strong></td><td>${selectedWO.pr_number}</td></tr>
                            <tr><td><strong>Jenis:</strong></td><td><span class="badge badge-success">Work Order</span></td></tr>
                            <tr><td><strong>Tanggal Upload:</strong></td><td>${selectedWO.document_date}</td></tr>
                            <tr><td><strong>Deadline:</strong></td><td>${selectedWO.delivery_date}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-user"></i> Informasi Project</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Project Title:</strong></td><td>${selectedWO.project_title}</td></tr>
                            <tr><td><strong>Pemohon:</strong></td><td>${selectedWO.pemohon}</td></tr>
                            <tr><td><strong>Vendor:</strong></td><td>${selectedWO.recepient}</td></tr>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <h6><i class="fas fa-map-marker-alt"></i> Lokasi Pekerjaan</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Lokasi:</strong></td><td>${selectedWO.location}</td></tr>
                            <tr><td><strong>Alamat:</strong></td><td>${selectedWO.address}</td></tr>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <h6><i class="fas fa-file-alt"></i> Deskripsi Work Order</h6>
                        <div class="alert alert-info">
                            ${selectedWO.catatan}
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Work Order siap dikerjakan</strong><br>
                            Silakan download dokumen Work Order dan mulai mengerjakan sesuai dengan spesifikasi yang telah ditentukan dalam tender.
                        </div>
                    </div>
                </div>
            `;
            
            $('#modalDetailSPKBody').html(detailHtml);
        }
    <?php endif; ?>
}
</script>
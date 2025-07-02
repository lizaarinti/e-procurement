<!-- File: application/views/admin/Quotation/js_quotation.php -->
<!-- Separate JavaScript file untuk modularitas -->

<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#table').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": base_url + "quotation/ajax_list",
            "type": "POST",
            "data": function(data) {
                // Add filter parameters
                data.status = $('#filter_status').val();
                data.vendor = $('#search_vendor').val();
            },
            "error": function(xhr, error, code) {
                console.log('DataTables error:', error);
                show_toast('error', 'Gagal memuat data: ' + error);
            }
        },
        "columns": [
            { "data": 0, "orderable": false, "searchable": false }, // No
            { "data": 1, "orderable": false, "searchable": false }, // Aksi
            { "data": 2, "orderable": true }, // Status
            { "data": 3, "orderable": true }, // No Quotation
            { "data": 4, "orderable": false }, // No RFQ
            { "data": 5, "orderable": true }, // Vendor
            { "data": 6, "orderable": true }, // Tanggal Kirim
            { "data": 7, "orderable": true } // Total Harga
        ],
        "order": [[6, 'desc']], // Order by tanggal kirim descending
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
        "responsive": true,
        "autoWidth": false,
        "language": {
            "processing": '<div class="d-flex justify-content-center"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>',
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Tidak ada data quotation yang ditemukan",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ quotation",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 quotation",
            "infoFiltered": "(difilter dari _MAX_ total quotation)",
            "search": "Cari:",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            },
            "emptyTable": "Belum ada data quotation",
            "loadingRecords": "Memuat data...",
            "searchPlaceholder": "Cari quotation..."
        },
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
        "drawCallback": function(settings) {
            // Reinitialize tooltips after table redraw
            $('[data-toggle="tooltip"]').tooltip();
            
            // Update row numbers
            var api = this.api();
            var start = api.page.info().start;
            api.column(0, {page: 'current'}).nodes().each(function(cell, i) {
                cell.innerHTML = start + i + 1;
            });
        }
    });

    // Event handlers
    $('#reload').click(function() {
        table.ajax.reload(null, false);
        show_toast('info', 'Data berhasil di-refresh');
    });

    $('#btn-filter').click(function() {
        table.ajax.reload();
        show_toast('info', 'Filter diterapkan');
    });

    $('#reset').click(function() {
        $('#filter_status').val('').trigger('change');
        $('#search_vendor').val('');
        table.ajax.reload();
        show_toast('info', 'Filter direset');
    });

    // Initialize Select2
    $('.select2').select2({
        width: '100%',
        placeholder: 'Pilih status...',
        allowClear: true
    });

    // Auto-refresh indicator
    var refreshInterval;
    function startAutoRefresh() {
        refreshInterval = setInterval(function() {
            table.ajax.reload(null, false);
        }, 300000); // 5 minutes
    }
    
    startAutoRefresh();

    // Stop auto-refresh when user is interacting
    $(document).on('click keypress', function() {
        clearInterval(refreshInterval);
        setTimeout(startAutoRefresh, 60000); // Restart after 1 minute of inactivity
    });
});

/**
 * View quotation detail in modal
 */
function view_detail(id_quotation) {
    if (!id_quotation) {
        show_toast('error', 'ID Quotation tidak valid');
        return;
    }

    $('#quotation_detail_body').html(`
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <p class="mt-2">Memuat detail quotation...</p>
        </div>
    `);
    
    $('#modal_quotation_detail .modal-title').text('Detail Quotation #' + id_quotation);
    $('#modal_quotation_detail').modal('show');
    
    $.ajax({
        url: base_url + 'quotation/detail/' + id_quotation,
        type: 'GET',
        dataType: 'json',
        timeout: 30000,
        success: function(response) {
            if (response && response.quotation) {
                var html = build_quotation_detail_html(response);
                $('#quotation_detail_body').html(html);
                
                // Update modal title
                $('#modal_quotation_detail .modal-title').text('Detail Quotation - ' + (response.quotation.quotation_number || 'QUO-' + id_quotation));
            } else {
                $('#quotation_detail_body').html(`
                    <div class="alert alert-warning">
                        <i class="fe-alert-triangle"></i>
                        Data quotation tidak ditemukan atau tidak dapat dimuat
                    </div>
                `);
            }
        },
        error: function(xhr, status, error) {
            var errorMsg = 'Terjadi kesalahan saat memuat data';
            
            if (xhr.status === 404) {
                errorMsg = 'Data quotation tidak ditemukan';
            } else if (xhr.status === 403) {
                errorMsg = 'Anda tidak memiliki akses untuk melihat data ini';
            } else if (status === 'timeout') {
                errorMsg = 'Timeout - Permintaan memakan waktu terlalu lama';
            }
            
            $('#quotation_detail_body').html(`
                <div class="alert alert-danger">
                    <i class="fe-alert-circle"></i>
                    ${errorMsg}
                    <br><small>Status: ${xhr.status} - ${error}</small>
                </div>
            `);
            
            show_toast('error', errorMsg);
        }
    });
}

/**
 * Build comprehensive HTML for quotation detail
 */
function build_quotation_detail_html(data) {
    var quotation = data.quotation;
    var items = data.quotation_items || [];
    var tender = data.tender_info;
    
    var html = `
        <div class="container-fluid">
            <!-- Header Info -->
            <div class="row mb-3">
                <div class="col-md-8">
                    <h5 class="text-primary mb-1">${quotation.quotation_number || 'QUO-' + quotation.id_quotation}</h5>
                    <p class="text-muted mb-0">${quotation.tender_title || 'No Title'}</p>
                </div>
                <div class="col-md-4 text-right">
                    ${get_status_badge(quotation.submission_status)}
                    ${quotation.is_winner ? '<span class="badge badge-success badge-lg ml-2">PEMENANG</span>' : ''}
                </div>
            </div>

            <!-- Main Content -->
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fe-file-text"></i> Informasi Quotation</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless">
                                <tr><td class="font-weight-bold" width="40%">No. Quotation:</td><td>${quotation.quotation_number || 'QUO-' + quotation.id_quotation}</td></tr>
                                <tr><td class="font-weight-bold">Status:</td><td>${get_status_badge(quotation.submission_status)}</td></tr>
                                <tr><td class="font-weight-bold">Tanggal Dibuat:</td><td>${format_date(quotation.created_at)}</td></tr>
                                <tr><td class="font-weight-bold">Tanggal Submit:</td><td>${quotation.submitted_at ? format_date(quotation.submitted_at) : '<span class="text-muted">Belum disubmit</span>'}</td></tr>
                                <tr><td class="font-weight-bold">Total Harga:</td><td><span class="h5 text-success">Rp ${number_format(quotation.total_price || 0)}</span></td></tr>
                            </table>
                        </div>
                    </div>

                    <!-- Evaluation Results -->
                    ${build_evaluation_section(quotation)}
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fe-users"></i> Informasi Vendor</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless">
                                <tr><td class="font-weight-bold" width="40%">Perusahaan:</td><td>${quotation.company_name || '-'}</td></tr>
                                <tr><td class="font-weight-bold">Contact Person:</td><td>${quotation.contact_person || '-'}</td></tr>
                                <tr><td class="font-weight-bold">Email:</td><td>${quotation.email ? '<a href="mailto:' + quotation.email + '">' + quotation.email + '</a>' : '-'}</td></tr>
                                <tr><td class="font-weight-bold">Telepon:</td><td>${quotation.phone ? '<a href="tel:' + quotation.phone + '">' + quotation.phone + '</a>' : '-'}</td></tr>
                                <tr><td class="font-weight-bold">Alamat:</td><td>${quotation.address || '-'}</td></tr>
                            </table>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fe-clipboard"></i> Informasi Tender/RFQ</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless">
                                <tr><td class="font-weight-bold" width="40%">No. Tender:</td><td>${quotation.tender_number || '-'}</td></tr>
                                <tr><td class="font-weight-bold">Judul:</td><td>${quotation.tender_title || '-'}</td></tr>
                                <tr><td class="font-weight-bold">Jenis:</td><td>${quotation.jenis_pengadaan || '-'}</td></tr>
                                <tr><td class="font-weight-bold">Deadline:</td><td>${quotation.submission_deadline ? format_date(quotation.submission_deadline) : '-'}</td></tr>
                                <tr><td class="font-weight-bold">Budget Estimasi:</td><td>${quotation.estimated_budget ? 'Rp ' + number_format(quotation.estimated_budget) : '-'}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items/Details Section -->
            ${build_items_section(items)}

            <!-- Action Buttons -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="d-flex justify-content-between">
                        <div>
                            <!-- Left side actions -->
                        </div>
                        <div>
                            ${build_action_buttons(quotation)}
                        </div>
                    </div>
                </div>
            </div>
        </div>`;
    
    return html;
}

/**
 * Build evaluation section
 */
function build_evaluation_section(quotation) {
    if (!quotation.technical_score && !quotation.financial_score) {
        return `
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fe-star"></i> Status Evaluasi</h6>
                </div>
                <div class="card-body text-center">
                    <div class="text-muted">
                        <i class="fe-clock fa-2x mb-2"></i>
                        <p>Belum dievaluasi</p>
                    </div>
                </div>
            </div>`;
    }

    return `
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fe-star"></i> Hasil Evaluasi</h6>
            </div>
            <div class="card-body">
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="border rounded p-2">
                            <h4 class="text-info mb-1">${quotation.technical_score || 0}</h4>
                            <small class="text-muted">Teknis</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-2">
                            <h4 class="text-warning mb-1">${quotation.financial_score || 0}</h4>
                            <small class="text-muted">Finansial</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-2 ${quotation.total_score >= 80 ? 'bg-success text-white' : quotation.total_score >= 60 ? 'bg-warning' : 'bg-danger text-white'}">
                            <h4 class="mb-1">${quotation.total_score || 0}</h4>
                            <small>Total</small>
                        </div>
                    </div>
                </div>
                ${quotation.evaluation_notes ? `
                    <div class="mt-3">
                        <strong>Catatan Evaluasi:</strong>
                        <p class="mt-1 text-muted">${quotation.evaluation_notes}</p>
                    </div>
                ` : ''}
                ${quotation.evaluated_at ? `
                    <small class="text-muted">Dievaluasi pada: ${format_date(quotation.evaluated_at)}</small>
                ` : ''}
            </div>
        </div>`;
}

/**
 * Build items section
 */
function build_items_section(items) {
    if (!items || items.length === 0) {
        return `
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fe-list"></i> Detail Item Quotation</h6>
                        </div>
                        <div class="card-body text-center text-muted">
                            <i class="fe-package fa-2x mb-2"></i>
                            <p>Detail item tidak tersedia</p>
                        </div>
                    </div>
                </div>
            </div>`;
    }

    var itemsHtml = `
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fe-list"></i> Detail Item Quotation</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="40%">Nama Item</th>
                                        <th width="15%">Qty</th>
                                        <th width="20%">Harga Satuan</th>
                                        <th width="20%">Total</th>
                                    </tr>
                                </thead>
                                <tbody>`;

    var grandTotal = 0;
    items.forEach(function(item, index) {
        var total = (item.quantity || 0) * (item.unit_price || 0);
        grandTotal += total;
        
        itemsHtml += `
            <tr>
                <td>${index + 1}</td>
                <td>
                    <strong>${item.item_name || 'N/A'}</strong>
                    ${item.description ? '<br><small class="text-muted">' + item.description + '</small>' : ''}
                </td>
                <td>${item.quantity || 0} ${item.unit || 'pcs'}</td>
                <td>Rp ${number_format(item.unit_price || 0)}</td>
                <td><strong>Rp ${number_format(total)}</strong></td>
            </tr>`;
    });

    itemsHtml += `
                                </tbody>
                                <tfoot class="thead-light">
                                    <tr>
                                        <th colspan="4" class="text-right">Grand Total:</th>
                                        <th>Rp ${number_format(grandTotal)}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;

    return itemsHtml;
}

/**
 * Build action buttons
 */
function build_action_buttons(quotation) {
    var buttons = '<div class="btn-group">';
    
    // Evaluate button
    if (!quotation.technical_score || !quotation.financial_score) {
        buttons += `
            <button type="button" class="btn btn-warning" onclick="evaluate_quotation(${quotation.id_quotation})" data-toggle="tooltip" title="Evaluasi Quotation">
                <i class="fe-edit-2"></i> Evaluasi
            </button>`;
    }
    
    // Set winner button
    if (quotation.technical_score && quotation.financial_score && !quotation.is_winner) {
        buttons += `
            <button type="button" class="btn btn-success" onclick="set_winner(${quotation.id_quotation})" data-toggle="tooltip" title="Tetapkan sebagai Pemenang">
                <i class="fe-award"></i> Set Winner
            </button>`;
    }
    
    // Print/Export button
    buttons += `
        <button type="button" class="btn btn-info" onclick="print_quotation(${quotation.id_quotation})" data-toggle="tooltip" title="Print Detail">
            <i class="fe-printer"></i> Print
        </button>`;
    
    // More actions dropdown
    buttons += `
        <div class="btn-group">
            <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fe-more-horizontal"></i>
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="#" onclick="download_quotation(${quotation.id_quotation})">
                    <i class="fe-download"></i> Download PDF
                </a>
                <a class="dropdown-item" href="#" onclick="send_notification(${quotation.id_quotation})">
                    <i class="fe-mail"></i> Kirim Notifikasi
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="#" onclick="reject_quotation(${quotation.id_quotation})">
                    <i class="fe-x-circle"></i> Tolak Quotation
                </a>
            </div>
        </div>`;
    
    buttons += '</div>';
    return buttons;
}

/**
 * Evaluate quotation function
 */
function evaluate_quotation(id_quotation) {
    $('#modal_quotation_detail').modal('hide');
    
    var modal_html = `
        <div class="modal fade" id="modal_evaluate" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title"><i class="fe-star"></i> Evaluasi Quotation</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <form id="form_evaluate">
                        <div class="modal-body">
                            <input type="hidden" name="id_quotation" value="${id_quotation}">
                            
                            <div class="alert alert-info">
                                <i class="fe-info"></i>
                                <strong>Panduan Evaluasi:</strong><br>
                                • Skor Teknis: Penilaian kualitas proposal, spesifikasi, dan kemampuan teknis<br>
                                • Skor Finansial: Penilaian kompetitif harga dan value for money<br>
                                • Total Skor = (Teknis × 70%) + (Finansial × 30%)
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Skor Teknis (0-100) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control form-control-lg" name="technical_score" min="0" max="100" step="0.1" required>
                                        <small class="text-muted">Bobot: 70% dari total skor</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Skor Finansial (0-100) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control form-control-lg" name="financial_score" min="0" max="100" step="0.1" required>
                                        <small class="text-muted">Bobot: 30% dari total skor</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="font-weight-bold">Catatan Evaluasi</label>
                                <textarea class="form-control" name="evaluation_notes" rows="4" placeholder="Masukkan catatan detail evaluasi, kelebihan, kekurangan, dan rekomendasi..."></textarea>
                            </div>
                            
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Preview Total Skor</h6>
                                    <div class="row text-center">
                                        <div class="col-4">
                                            <div id="preview_technical">-</div>
                                            <small>Teknis (70%)</small>
                                        </div>
                                        <div class="col-4">
                                            <div id="preview_financial">-</div>
                                            <small>Finansial (30%)</small>
                                        </div>
                                        <div class="col-4">
                                            <div id="preview_total" class="h4 text-primary">-</div>
                                            <small>Total Skor</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <i class="fe-x"></i> Batal
                            </button>
                            <button type="submit" class="btn btn-warning">
                                <i class="fe-save"></i> Simpan Evaluasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>`;
    
    $('#modal_evaluate').remove();
    $('body').append(modal_html);
    $('#modal_evaluate').modal('show');
    
    // Calculate preview score on input change
    $('#modal_evaluate input[name="technical_score"], #modal_evaluate input[name="financial_score"]').on('input', function() {
        var technical = parseFloat($('input[name="technical_score"]').val()) || 0;
        var financial = parseFloat($('input[name="financial_score"]').val()) || 0;
        var total = (technical * 0.7) + (financial * 0.3);
        
        $('#preview_technical').text(technical.toFixed(1));
        $('#preview_financial').text(financial.toFixed(1));
        $('#preview_total').text(total.toFixed(1));
        
        // Color coding for total score
        $('#preview_total').removeClass('text-primary text-success text-warning text-danger');
        if (total >= 80) {
            $('#preview_total').addClass('text-success');
        } else if (total >= 60) {
            $('#preview_total').addClass('text-warning');
        } else if (total > 0) {
            $('#preview_total').addClass('text-danger');
        } else {
            $('#preview_total').addClass('text-primary');
        }
    });
    
    // Handle form submission
    $('#form_evaluate').submit(function(e) {
        e.preventDefault();
        
        var btn = $(this).find('button[type="submit"]');
        var originalText = btn.html();
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');
        
        $.ajax({
            url: base_url + 'quotation/evaluate',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#modal_evaluate').modal('hide');
                    show_toast('success', response.message);
                    $('#table').DataTable().ajax.reload(null, false);
                } else {
                    show_toast('error', response.message);
                }
            },
            error: function(xhr, status, error) {
                show_toast('error', 'Terjadi kesalahan: ' + error);
            },
            complete: function() {
                btn.prop('disabled', false).html(originalText);
            }
        });
    });
}

/**
 * Set quotation as winner
 */
function set_winner(id_quotation) {
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Apakah Anda yakin ingin menetapkan quotation ini sebagai pemenang?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fe-check"></i> Ya, Tetapkan',
        cancelButtonText: '<i class="fe-x"></i> Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: base_url + 'quotation/set_winner',
                type: 'POST',
                data: { id_quotation: id_quotation },
                dataType: 'json',
                beforeSend: function() {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang menetapkan pemenang',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        $('#table').DataTable().ajax.reload(null, false);
                        $('#modal_quotation_detail').modal('hide');
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan: ' + error
                    });
                }
            });
        }
    });
}

/**
 * Additional action functions
 */
function print_quotation(id_quotation) {
    window.open(base_url + 'quotation/print/' + id_quotation, '_blank');
}

function download_quotation(id_quotation) {
    window.location.href = base_url + 'quotation/download_pdf/' + id_quotation;
}

function send_notification(id_quotation) {
    // Implementation for sending notification
    show_toast('info', 'Fitur kirim notifikasi akan segera tersedia');
}

function reject_quotation(id_quotation) {
    Swal.fire({
        title: 'Tolak Quotation',
        input: 'textarea',
        inputLabel: 'Alasan penolakan',
        inputPlaceholder: 'Masukkan alasan penolakan quotation...',
        inputAttributes: {
            'aria-label': 'Alasan penolakan'
        },
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Tolak',
        cancelButtonText: 'Batal',
        inputValidator: (value) => {
            if (!value) {
                return 'Alasan penolakan harus diisi!'
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Implementation for rejecting quotation
            show_toast('info', 'Fitur tolak quotation akan segera tersedia');
        }
    });
}

/**
 * Utility functions
 */
function get_status_badge(status) {
    switch (status) {
        case 'draft':
            return '<span class="badge badge-secondary"><i class="fe-edit-3"></i> Draft</span>';
        case 'submitted':
            return '<span class="badge badge-primary"><i class="fe-send"></i> Submitted</span>';
        case 'evaluated':
            return '<span class="badge badge-info"><i class="fe-star"></i> Evaluated</span>';
        case 'winner':
            return '<span class="badge badge-success"><i class="fe-award"></i> Winner</span>';
        case 'rejected':
            return '<span class="badge badge-danger"><i class="fe-x-circle"></i> Rejected</span>';
        default:
            return '<span class="badge badge-light">Unknown</span>';
    }
}

function format_date(date_string) {
    if (!date_string) return '-';
    var date = new Date(date_string);
    var options = { 
        year: 'numeric', 
        month: '2-digit', 
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    };
    return date.toLocaleDateString('id-ID', options);
}

function number_format(number) {
    return new Intl.NumberFormat('id-ID').format(number);
}

function show_toast(type, message) {
    // Using SweetAlert2 for better UX
    if (typeof Swal !== 'undefined') {
        var icon = type === 'success' ? 'success' : type === 'error' ? 'error' : 'info';
        
        Swal.fire({
            icon: icon,
            title: type === 'success' ? 'Berhasil!' : type === 'error' ? 'Error!' : 'Info',
            text: message,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    } else {
        // Fallback to simple alert
        alert((type === 'success' ? 'Sukses: ' : type === 'error' ? 'Error: ' : 'Info: ') + message);
    }
}
</script>
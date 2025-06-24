/**
 * VENDOR MODULE - COMPLETE IMPLEMENTATION
 * File: assets/js/vendor-module.js
 * 
 * Dependencies: jQuery, SweetAlert2, DataTables
 * Complete dengan view vendor modal
 */

// Global DataTable variable
var table;

// Vendor Module dengan SweetAlert dan View Modal
var VendorModule = (function () {
    'use strict';

    var currentVendorId = null;
    var currentVendorData = null;
    var baseUrl = window.APP_BASE_URL || '';
    var config = {
        debug: true,
        endpoints: {
            ajax_list: 'daftar_vendor/ajax_list',
            get_by_id: 'daftar_vendor/get_by_id/',
            get_documents: 'daftar_vendor/get_vendor_documents/',
            approve: 'daftar_vendor/approve_vendor/',
            reject: 'daftar_vendor/reject_vendor/'
        }
    };

    // Initialize module
    function init(options) {
        if (options) {
            $.extend(config, options);
        }
        
        log('VendorModule initialized with config:', config);
        initDataTable();
        bindEvents();
    }

    // Initialize DataTable
    function initDataTable() {
        try {
            if ($.fn.DataTable.isDataTable('#table')) {
                $('#table').DataTable().destroy();
            }

            table = $('#table').DataTable({
                "processing": true,
                "serverSide": true,
                "order": [],
                "ajax": {
                    "url": baseUrl + config.endpoints.ajax_list,
                    "type": "POST",
                    "data": function(data) {
                        data.status = $('#filter_status').val();
                        log('DataTable request:', data);
                    },
                    "error": function(xhr, error, thrown) {
                        console.error('DataTable Error:', xhr.responseText);
                        showAlert('Error loading data: ' + error, 'error');
                    },
                    "dataSrc": function(json) {
                        log('DataTable response:', json);
                        if (json.error) {
                            showAlert('Server Error: ' + json.error, 'error');
                            return [];
                        }
                        return json.data;
                    }
                },
                "columnDefs": [
                    { "targets": [0, 1], "orderable": false }
                ],
                "language": {
                    "processing": "Memuat data...",
                    "search": "Cari:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                    "infoFiltered": "(disaring dari _MAX_ total data)",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir", 
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    },
                    "emptyTable": "Tidak ada data vendor",
                    "zeroRecords": "Tidak ada data yang cocok"
                }
            });

            log('DataTable initialized successfully');
            
        } catch (error) {
            console.error('Error initializing DataTable:', error);
        }
    }

    // Bind events
    function bindEvents() {
        // Filter dan reload events
        $('#btn-filter').off('click').on('click', function() {
            log('Filter clicked');
            table.ajax.reload();
        });

        $('#reset').off('click').on('click', function() {
            log('Reset clicked');
            $('#filter_status').val('');
            table.ajax.reload();
        });

        $('#reload').off('click').on('click', function() {
            log('Reload clicked');
            table.ajax.reload();
        });

        // Modal view vendor events
        $('#docs-tab').off('shown.bs.tab').on('shown.bs.tab', function() {
            log('Documents tab shown');
            loadDocuments();
        });

        // Action buttons di modal
        $('#btnApproveModal').off('click').on('click', function() {
            if (currentVendorId && currentVendorData) {
                showApproveConfirmation(currentVendorId, currentVendorData.company_name);
            }
        });

        $('#btnRejectModal').off('click').on('click', function() {
            if (currentVendorId && currentVendorData) {
                showRejectConfirmation(currentVendorId, currentVendorData.company_name);
            }
        });

        log('Events bound successfully');
    }

    // View vendor - show modal dengan detail
    function viewVendor(id) {
        currentVendorId = id;
        log('Loading vendor:', id);
        
        // Show modal loading
        $('#modalViewVendor').modal('show');
        showModalLoading(true);
        
        // Load vendor data
        loadVendorData(id)
            .done(function(response) {
                log('Vendor data response:', response);
                if (response.status === 'success') {
                    currentVendorData = response.data;
                    populateModal(response.data);
                    setupActionButtons(response.data);
                    
                    // Reset to first tab
                    $('#info-tab').tab('show');
                    showModalLoading(false);
                } else {
                    showModalLoading(false);
                    showAlert('Error: ' + (response.message || 'Gagal memuat data vendor'), 'error');
                }
            })
            .fail(function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                showModalLoading(false);
                showAlert('Gagal memuat data vendor: ' + error, 'error');
            });
    }

    // Load vendor data
    function loadVendorData(id) {
        return $.ajax({
            url: baseUrl + config.endpoints.get_by_id + id,
            type: "GET",
            dataType: "JSON"
        });
    }

    // Populate modal dengan data vendor
    function populateModal(data) {
        $('#dtl_company_name').text(data.company_name || '-');
        $('#dtl_email').text(data.email || '-');
        $('#dtl_contact_person').text(data.contact_person || '-');
        $('#dtl_phone').text(data.phone || '-');
        $('#dtl_address').text(data.address || '-');
        $('#dtl_npwp').text(data.npwp || '-');
        $('#dtl_business_license').text(data.business_license || '-');
        $('#dtl_website').text(data.website || '-');
        $('#dtl_business_category').text(data.business_category || '-');
        $('#dtl_created_at').text(data.created_at ? formatDate(data.created_at) : '-');

        // Status badge
        var statusBadge = getStatusBadge(data.registration_status);
        $('#dtl_status').html(statusBadge);

        log('Modal populated with vendor data');
    }

    // Setup action buttons based on status
    function setupActionButtons(data) {
        var approveBtn = $('#btnApproveModal');
        var rejectBtn = $('#btnRejectModal');
        
        // Hide buttons by default
        approveBtn.hide();
        rejectBtn.hide();
        
        // Show buttons only for pending status
        if (data.registration_status === 'pending') {
            approveBtn.show();
            rejectBtn.show();
        }

        log('Action buttons setup for status:', data.registration_status);
    }

    // Load documents for vendor
    function loadDocuments() {
        if (!currentVendorId) {
            log('No current vendor ID for loading documents');
            return;
        }
        
        $('#docs-loading').show();
        $('#docs-container').html('');
        
        $.ajax({
            url: baseUrl + config.endpoints.get_documents + currentVendorId,
            type: "GET",
            dataType: "JSON"
        })
        .done(function(response) {
            $('#docs-loading').hide();
            log('Documents response:', response);
            
            if (response.status === 'success') {
                displayDocuments(response.data);
                updateDocumentCount(response.data.length);
            } else {
                $('#docs-container').html(
                    '<div class="alert alert-warning">' +
                    '<i class="fas fa-exclamation-triangle"></i> ' +
                    (response.message || 'Gagal memuat dokumen') +
                    '</div>'
                );
            }
        })
        .fail(function(xhr, status, error) {
            $('#docs-loading').hide();
            console.error('Documents load error:', xhr.responseText);
            $('#docs-container').html(
                '<div class="alert alert-danger">' +
                '<i class="fas fa-exclamation-circle"></i> ' +
                'Gagal memuat dokumen: ' + error +
                '</div>'
            );
        });
    }

    // Display documents
    function displayDocuments(documents) {
        if (!documents || documents.length === 0) {
            $('#docs-container').html(
                '<div class="alert alert-info">' +
                '<i class="fas fa-info-circle"></i> ' +
                'Vendor belum mengupload dokumen apapun.' +
                '</div>'
            );
            return;
        }

        var html = '<div class="row">';
        
        documents.forEach(function(doc) {
            var fileIcon = getFileIcon(doc.file_path);
            var fileSize = formatFileSize(doc.file_size);
            var uploadDate = formatDate(doc.uploaded_at);
            
            html += 
                '<div class="col-md-6 mb-3">' +
                    '<div class="card">' +
                        '<div class="card-body">' +
                            '<div class="d-flex align-items-center">' +
                                '<div class="file-icon mr-3">' +
                                    '<i class="' + fileIcon + ' fa-2x"></i>' +
                                '</div>' +
                                '<div class="file-info flex-grow-1">' +
                                    '<h6 class="card-title mb-1">' + getDocumentTypeLabel(doc.document_type) + '</h6>' +
                                    '<p class="card-text small text-muted mb-1">' + (doc.document_name || 'Tanpa nama') + '</p>' +
                                    '<div class="file-meta">' +
                                        '<small class="text-muted">' +
                                            '<i class="fas fa-calendar"></i> ' + uploadDate + ' | ' +
                                            '<i class="fas fa-file"></i> ' + fileSize +
                                        '</small>' +
                                    '</div>' +
                                '</div>' +
                                '<div class="file-actions">' +
                                    '<a href="' + baseUrl + doc.file_path + '" target="_blank" class="btn btn-sm btn-outline-primary" title="Lihat Dokumen">' +
                                        '<i class="fas fa-eye"></i>' +
                                    '</a>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                '</div>';
        });
        
        html += '</div>';
        $('#docs-container').html(html);
        
        log('Documents displayed:', documents.length);
    }

    // Update document count badge
    function updateDocumentCount(count) {
        $('#docs-count-badge').text(count || 0);
    }

    // Show/hide modal loading
    function showModalLoading(show) {
        if (show) {
            $('#modal-loading').show();
            $('#modal-content').hide();
        } else {
            $('#modal-loading').hide();
            $('#modal-content').show();
        }
    }

    // Show approve confirmation dengan SweetAlert
    function showApproveConfirmation(vendorId, companyName) {
        log('Showing approve confirmation for vendor:', vendorId, companyName);
        
        // Jika nama kosong, fetch data dulu
        if (!companyName || companyName === '-' || companyName === 'N/A') {
            fetchVendorName(vendorId, function(name) {
                showApproveConfirmationWithName(vendorId, name);
            });
            return;
        }
        
        showApproveConfirmationWithName(vendorId, companyName);
    }

    function showApproveConfirmationWithName(vendorId, companyName) {
        Swal.fire({
            title: 'Konfirmasi Approve',
            html: `
                <div class="text-left">
                    <p><strong>Anda akan menyetujui vendor:</strong></p>
                    <div style="background: #e8f5e8; padding: 15px; border-radius: 8px; margin: 15px 0; border-left: 4px solid #28a745;">
                        <h5 class="text-success mb-0">
                            <i class="fas fa-building"></i> ${companyName}
                        </h5>
                    </div>
                    <p class="text-muted"><small>Vendor yang disetujui akan dapat mengikuti tender dan proses pengadaan.</small></p>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-check"></i> Ya, Setujui!',
            cancelButtonText: '<i class="fas fa-times"></i> Batal',
            showLoaderOnConfirm: true,
            preConfirm: function () {
                return approveVendor(vendorId);
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                // Close view modal if open
                $('#modalViewVendor').modal('hide');
            }
        });
    }

    // Show reject confirmation dengan SweetAlert
    function showRejectConfirmation(vendorId, companyName) {
        log('Showing reject confirmation for vendor:', vendorId, companyName);
        
        // Jika nama kosong, fetch data dulu
        if (!companyName || companyName === '-' || companyName === 'N/A') {
            fetchVendorName(vendorId, function(name) {
                showRejectConfirmationWithName(vendorId, name);
            });
            return;
        }
        
        showRejectConfirmationWithName(vendorId, companyName);
    }

    function showRejectConfirmationWithName(vendorId, companyName) {
        Swal.fire({
            title: 'Konfirmasi Reject',
            html: `
                <div class="text-left">
                    <p><strong>Anda akan menolak vendor:</strong></p>
                    <div style="background: #f8e6e6; padding: 15px; border-radius: 8px; margin: 15px 0; border-left: 4px solid #dc3545;">
                        <h5 class="text-danger mb-0">
                            <i class="fas fa-building"></i> ${companyName}
                        </h5>
                    </div>
                    <div class="form-group mt-3">
                        <label for="rejection-reason"><strong>Alasan Penolakan:</strong></label>
                        <textarea id="rejection-reason" class="form-control" rows="3" 
                                  placeholder="Masukkan alasan penolakan (wajib diisi)..."></textarea>
                    </div>
                    <p class="text-muted mt-2"><small>Vendor yang ditolak tidak akan dapat mengikuti tender.</small></p>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-ban"></i> Ya, Tolak!',
            cancelButtonText: '<i class="fas fa-times"></i> Batal',
            showLoaderOnConfirm: true,
            preConfirm: function () {
                const reason = document.getElementById('rejection-reason').value.trim();
                if (!reason) {
                    Swal.showValidationMessage('Alasan penolakan wajib diisi!');
                    return false;
                }
                if (reason.length < 10) {
                    Swal.showValidationMessage('Alasan penolakan minimal 10 karakter!');
                    return false;
                }
                return rejectVendor(vendorId, reason);
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                // Close view modal if open
                $('#modalViewVendor').modal('hide');
            }
        });
    }

    // Fetch vendor name untuk konfirmasi
    function fetchVendorName(vendorId, callback) {
        $.ajax({
            url: baseUrl + config.endpoints.get_by_id + vendorId,
            type: "GET",
            dataType: "JSON",
            success: function (response) {
                const name = response.data && response.data.company_name ? 
                           response.data.company_name : 'Vendor ini';
                callback(name);
            },
            error: function () {
                callback('Vendor ini');
            }
        });
    }

    // Approve vendor
    function approveVendor(vendorId) {
        log('Approving vendor:', vendorId);
        
        return $.ajax({
            url: baseUrl + config.endpoints.approve + vendorId,
            type: "POST",
            dataType: "JSON"
        }).done(function(response) {
            log('Approve response:', response);
            
            if (response.status === 'success' || response.status === true) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message || 'Vendor berhasil diapprove',
                    timer: 2000,
                    showConfirmButton: false
                });
                
                // Reload table
                reloadTable();
            } else {
                throw new Error(response.message || 'Gagal approve vendor');
            }
        }).fail(function(xhr, status, error) {
            console.error('Approve error:', xhr.responseText);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Gagal approve vendor: ' + error
            });
            throw error;
        });
    }

    // Reject vendor  
    function rejectVendor(vendorId, reason) {
        log('Rejecting vendor:', vendorId, 'with reason:', reason);
        
        return $.ajax({
            url: baseUrl + config.endpoints.reject + vendorId,
            type: "POST",
            dataType: "JSON",
            data: { rejection_reason: reason }
        }).done(function(response) {
            log('Reject response:', response);
            
            if (response.status === 'success' || response.status === true) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message || 'Vendor berhasil ditolak',
                    timer: 2000,
                    showConfirmButton: false
                });
                
                // Reload table
                reloadTable();
            } else {
                throw new Error(response.message || 'Gagal reject vendor');
            }
        }).fail(function(xhr, status, error) {
            console.error('Reject error:', xhr.responseText);
            Swal.fire({
                icon: 'error', 
                title: 'Error!',
                text: 'Gagal reject vendor: ' + error
            });
            throw error;
        });
    }

    // Reload table
    function reloadTable() {
        if (table && table.ajax) {
            table.ajax.reload();
            log('Table reloaded');
        }
    }

    // Utility functions
    function getStatusBadge(status) {
        var badges = {
            'pending': '<span class="badge badge-warning">Pending</span>',
            'active': '<span class="badge badge-success">Active</span>',
            'rejected': '<span class="badge badge-danger">Rejected</span>',
            'suspended': '<span class="badge badge-secondary">Suspended</span>'
        };
        return badges[status] || '<span class="badge badge-info">' + status + '</span>';
    }

    function getDocumentTypeLabel(type) {
        var labels = {
            'siup': 'SIUP',
            'npwp': 'NPWP',
            'akta': 'Akta Perusahaan',
            'portfolio': 'Portfolio',
            'sertifikat': 'Sertifikat',
            'lainnya': 'Dokumen Lainnya'
        };
        return labels[type] || type.toUpperCase();
    }

    function getFileIcon(filePath) {
        var ext = filePath.split('.').pop().toLowerCase();
        switch(ext) {
            case 'pdf': return 'fas fa-file-pdf text-danger';
            case 'doc':
            case 'docx': return 'fas fa-file-word text-primary';
            case 'jpg':
            case 'jpeg':
            case 'png': return 'fas fa-file-image text-success';
            case 'xls':
            case 'xlsx': return 'fas fa-file-excel text-success';
            default: return 'fas fa-file text-secondary';
        }
    }

    function formatFileSize(bytes) {
        if (!bytes) return '0 B';
        var k = 1024;
        var sizes = ['B', 'KB', 'MB', 'GB'];
        var i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
    }

    function formatDate(dateString) {
        if (!dateString) return '-';
        var date = new Date(dateString);
        return date.toLocaleDateString('id-ID') + ' ' + date.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'});
    }

    function showAlert(message, type) {
        const icons = {
            'success': 'success',
            'error': 'error', 
            'warning': 'warning',
            'info': 'info'
        };
        
        Swal.fire({
            icon: icons[type] || 'info',
            title: type === 'error' ? 'Error!' : 'Info',
            text: message,
            timer: 3000,
            showConfirmButton: false
        });
    }

    function log() {
        if (config.debug && console && console.log) {
            console.log.apply(console, ['[VendorModule]'].concat(Array.prototype.slice.call(arguments)));
        }
    }

    // Debug function
    function debug() {
        console.log('=== VENDOR MODULE DEBUG ===');
        console.log('currentVendorId:', currentVendorId);
        console.log('currentVendorData:', currentVendorData);
        console.log('baseUrl:', baseUrl);
        console.log('config:', config);
        console.log('Table initialized:', table !== undefined);
        console.log('Modal visible:', $('#modalViewVendor').is(':visible'));
    }

    // Public API
    return {
        init: init,
        viewVendor: viewVendor,
        showApproveConfirmation: showApproveConfirmation,
        showRejectConfirmation: showRejectConfirmation,
        approveVendor: approveVendor,
        rejectVendor: rejectVendor,
        reloadTable: reloadTable,
        debug: debug,
        getCurrentVendorId: function() { return currentVendorId; },
        getCurrentVendorData: function() { return currentVendorData; }
    };
})();

// Global functions untuk DataTable actions
function view_vendor(id) {
    console.log('Global view_vendor called with id:', id);
    VendorModule.viewVendor(id);
}

function approve_vendor(id) {
    console.log('Global approve_vendor called with id:', id);
    VendorModule.showApproveConfirmation(id);
}

function reject_vendor(id) {
    console.log('Global reject_vendor called with id:', id);
    VendorModule.showRejectConfirmation(id);
}

// Auto-initialize when document ready
$(document).ready(function() {
    // Check dependencies
    if (typeof Swal === 'undefined') {
        console.error('SweetAlert2 not loaded! Please include SweetAlert2 library.');
        alert('SweetAlert2 library tidak ditemukan!\nSilakan include SweetAlert2 di template.');
        return;
    }
    
    if (typeof $ === 'undefined') {
        console.error('jQuery not loaded! Please include jQuery library.');
        return;
    }
    
    // Initialize VendorModule
    if (window.APP_BASE_URL) {
        VendorModule.init();
        console.log('VendorModule initialized with SweetAlert2 and View Modal');
    } else {
        console.warn('APP_BASE_URL not defined. VendorModule initialization skipped.');
    }
});

// Expose for debugging
window.VendorModule = VendorModule;
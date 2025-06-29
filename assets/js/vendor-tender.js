/**
 * VENDOR TENDER MODULE - JavaScript Implementation
 * File: assets/js/vendor-tender.js
 * 
 * Dependencies: jQuery, DataTables, SweetAlert2
 * Handles vendor tender list functionality
 */

// Global variables
var VendorTenderTable;
var baseUrl = window.APP_BASE_URL || '';

// Vendor Tender Module
var VendorTender = (function () {
    'use strict';

    var config = {
        debug: true,
        autoReload: true,
        reloadInterval: 300000, // 5 minutes
        endpoints: {
            ajax_list: 'vendor_tender/ajax_list',
            detail: 'vendor_tender/detail/',
            submit_quotation: 'vendor_quotation/create/',
            edit_quotation: 'vendor_quotation/edit/'
        }
    };

    // Initialize module
    function init(options) {
        if (options) {
            $.extend(config, options);
        }
        
        log('VendorTender module initializing...');
        
        initDataTable();
        bindEvents();
        
        if (config.autoReload) {
            setupAutoReload();
        }
        
        log('VendorTender module initialized successfully!');
    }

    // Initialize DataTable
    function initDataTable() {
        try {
            if ($.fn.DataTable.isDataTable('#table')) {
                $('#table').DataTable().destroy();
            }

            VendorTenderTable = $('#table').DataTable({
                "processing": true,
                "serverSide": true,
                "order": [],
                "ajax": {
                    "url": baseUrl + config.endpoints.ajax_list,
                    "type": "POST",
                    "data": function(d) {
                        // Add filter parameters
                        d.filter_category = $('#filter_category').val();
                        d.filter_deadline = $('#filter_deadline').val();
                        d.filter_status = $('#filter_status').val();
                        
                        log('DataTable request data:', d);
                        return d;
                    },
                    "error": function(xhr, status, error) {
                        console.error('DataTable AJAX Error:', error);
                        console.error('Response:', xhr.responseText);
                        
                        showAlert('error', 'Error loading data', 'Terjadi kesalahan saat memuat data tender. Silakan refresh halaman.');
                    }
                },
                "columns": [
                    {"data": 0, "orderable": false, "width": "50px"},    // No
                    {"data": 1, "orderable": false, "width": "250px"},   // Tender Info
                    {"data": 2, "orderable": true, "width": "150px"},    // Kategori
                    {"data": 3, "orderable": false, "width": "150px"},   // Budget
                    {"data": 4, "orderable": true, "width": "150px"},    // Deadline
                    {"data": 5, "orderable": false, "width": "150px"},   // Status
                    {"data": 6, "orderable": true, "width": "100px"},    // Tgl Publish
                    {"data": 7, "orderable": false, "width": "120px"}    // Aksi
                ],
                "order": [[4, "asc"]], // Order by deadline
                "pageLength": 25,
                "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
                "responsive": true,
                "language": {
                    "processing": '<div class="d-flex justify-content-center"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>',
                    "emptyTable": '<div class="text-center py-4"><i class="fas fa-inbox fa-3x text-muted mb-3"></i><br><h5>Tidak ada tender tersedia</h5><p class="text-muted">Tidak ada tender yang sesuai dengan kategori bisnis Anda saat ini.</p></div>',
                    "zeroRecords": '<div class="text-center py-4"><i class="fas fa-search fa-3x text-muted mb-3"></i><br><h5>Tidak ada hasil</h5><p class="text-muted">Tidak ada tender yang sesuai dengan filter yang dipilih.</p></div>',
                    "loadingRecords": "Sedang memuat data tender...",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ tender",
                    "infoEmpty": "Menampilkan 0 sampai 0 dari 0 tender",
                    "infoFiltered": "(difilter dari _MAX_ total tender)",
                    "lengthMenu": "Tampilkan _MENU_ tender per halaman",
                    "search": "Cari:",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                },
                "drawCallback": function(settings) {
                    var api = this.api();
                    var recordsTotal = settings.json ? settings.json.recordsTotal : 0;
                    var recordsFiltered = settings.json ? settings.json.recordsFiltered : 0;
                    
                    log('DataTable drawn:', {
                        total: recordsTotal,
                        filtered: recordsFiltered,
                        displayed: api.rows().count()
                    });
                    
                    // Initialize tooltips untuk action buttons
                    $('[data-toggle="tooltip"]').tooltip();
                    
                    // Initialize action buttons
                    initActionButtons();
                },
                "initComplete": function(settings, json) {
                    log('DataTable initialization complete');
                    updateStatistics();
                }
            });

        } catch (error) {
            console.error('Error initializing DataTable:', error);
            showAlert('error', 'Initialization Error', 'Gagal menginisialisasi tabel data.');
        }
    }

    // Bind event handlers
    function bindEvents() {
        // Filter button
        $('#btn-filter').off('click').on('click', function() {
            log('Applying filters...');
            applyFilters();
        });

        // Reset button
        $('#btn-reset').off('click').on('click', function() {
            log('Resetting filters...');
            resetFilters();
        });

        // Filter on enter key
        $('#filter_category, #filter_deadline, #filter_status').off('keypress').on('keypress', function(e) {
            if (e.which === 13) { // Enter key
                applyFilters();
            }
        });

        // Auto apply filter on change (with debounce)
        var filterTimeout;
        $('#filter_category, #filter_deadline, #filter_status').off('change').on('change', function() {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(function() {
                applyFilters();
            }, 500);
        });
    }

    // Initialize action buttons
    function initActionButtons() {
        // View detail buttons
        $('.btn-view-detail').off('click').on('click', function() {
            var tenderId = $(this).data('tender-id');
            viewTenderDetail(tenderId);
        });

        // Submit quotation buttons
        $('.btn-submit-quotation').off('click').on('click', function() {
            var tenderId = $(this).data('tender-id');
            var tenderTitle = $(this).data('tender-title') || 'tender ini';
            submitQuotation(tenderId, tenderTitle);
        });

        // Edit quotation buttons
        $('.btn-edit-quotation').off('click').on('click', function() {
            var quotationId = $(this).data('quotation-id');
            editQuotation(quotationId);
        });
    }

    // Apply filters
    function applyFilters() {
        log('Filters applied:', {
            category: $('#filter_category').val(),
            deadline: $('#filter_deadline').val(),
            status: $('#filter_status').val()
        });
        
        VendorTenderTable.ajax.reload();
        updateStatistics();
    }

    // Reset all filters
    function resetFilters() {
        $('#filter_category').val('').trigger('change');
        $('#filter_deadline').val('').trigger('change');
        $('#filter_status').val('').trigger('change');
        
        VendorTenderTable.ajax.reload();
        updateStatistics();
        
        log('All filters reset');
    }

    // Action Functions
    function viewTenderDetail(tenderId) {
        log('Viewing tender detail:', tenderId);
        
        if (!tenderId) {
            showAlert('error', 'Error', 'ID tender tidak valid.');
            return;
        }
        
        // Show loading
        showLoading();
        
        // Redirect to detail page
        window.location.href = baseUrl + config.endpoints.detail + tenderId;
    }

    function submitQuotation(tenderId, tenderTitle) {
        log('Submit quotation for tender:', tenderId);
        
        if (!tenderId) {
            showAlert('error', 'Error', 'ID tender tidak valid.');
            return;
        }
        
        Swal.fire({
            title: 'Submit Quotation',
            html: `Anda akan membuat quotation untuk:<br><strong>${tenderTitle}</strong>`,
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-paper-plane"></i> Ya, Lanjutkan',
            cancelButtonText: '<i class="fas fa-times"></i> Batal',
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-success mr-2',
                cancelButton: 'btn btn-secondary'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                showLoading();
                window.location.href = baseUrl + config.endpoints.submit_quotation + tenderId;
            }
        });
    }

    function editQuotation(quotationId) {
        log('Edit quotation:', quotationId);
        
        if (!quotationId) {
            showAlert('error', 'Error', 'ID quotation tidak valid.');
            return;
        }
        
        showLoading();
        window.location.href = baseUrl + config.endpoints.edit_quotation + quotationId;
    }

    // Auto reload functionality
    function setupAutoReload() {
        setInterval(function() {
            if (VendorTenderTable) {
                log('Auto reloading tender data...');
                VendorTenderTable.ajax.reload(null, false); // false = keep current page
            }
        }, config.reloadInterval);
        
        log('Auto reload setup complete (interval: ' + (config.reloadInterval / 1000) + 's)');
    }

    // Update statistics (optional - if you have real-time stats)
    function updateStatistics() {
        // This could make an AJAX call to get updated statistics
        // For now, we'll just log that it would update
        log('Statistics would be updated here');
    }

    // Utility Functions
    function showAlert(type, title, message) {
        var iconMap = {
            'success': 'success',
            'error': 'error',
            'warning': 'warning',
            'info': 'info'
        };
        
        Swal.fire({
            icon: iconMap[type] || 'info',
            title: title,
            text: message,
            confirmButtonText: 'OK',
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-primary'
            }
        });
    }

    function showLoading(message = 'Sedang memproses...') {
        Swal.fire({
            title: message,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }

    function hideLoading() {
        Swal.close();
    }

    function log(message, data = null) {
        if (config.debug) {
            if (data) {
                console.log('🎯 VendorTender:', message, data);
            } else {
                console.log('🎯 VendorTender:', message);
            }
        }
    }

    // Public API
    return {
        init: init,
        reload: function() {
            if (VendorTenderTable) {
                VendorTenderTable.ajax.reload();
            }
        },
        applyFilters: applyFilters,
        resetFilters: resetFilters,
        viewDetail: viewTenderDetail,
        submitQuotation: submitQuotation,
        editQuotation: editQuotation
    };
})();

// Global functions for backward compatibility
function view_tender_detail(id_tender) {
    VendorTender.viewDetail(id_tender);
}

function submit_quotation(id_tender, tender_title) {
    VendorTender.submitQuotation(id_tender, tender_title);
}

function edit_quotation(id_quotation) {
    VendorTender.editQuotation(id_quotation);
}

function reload_table() {
    VendorTender.reload();
}

// Auto-initialize when document ready
$(document).ready(function() {
    console.log('🚀 Initializing Vendor Tender Module...');
    
    // Check dependencies
    if (typeof $ === 'undefined') {
        console.error('❌ jQuery is required for VendorTender module');
        return;
    }
    
    if (typeof $.fn.DataTable === 'undefined') {
        console.error('❌ DataTables is required for VendorTender module');
        return;
    }
    
    if (typeof Swal === 'undefined') {
        console.warn('⚠️ SweetAlert2 is recommended for better UX');
    }
    
    // Initialize the module
    VendorTender.init({
        debug: true,
        autoReload: true
    });
    
    console.log('✅ Vendor Tender Module initialized successfully!');
});
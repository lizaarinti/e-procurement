// =====================================================
// FILE: assets/js/vendor-module.js (UPDATE)
// =====================================================

var VendorModule = (function () {
    'use strict';

    // Private variables
    var table;
    var currentVendorId = null;
    var currentVendorData = null; // Store current vendor data
    var baseUrl = window.APP_BASE_URL || '';

    // Private methods
    function initDataTable() {
        table = $('#table').DataTable({
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": baseUrl + "daftar_vendor/ajax_list",
                "type": "POST"
            },
            "columnDefs": [
                { "targets": [0, 1], "orderable": false }
            ],
            "language": {
                "processing": "Memuat data...",
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ data per halaman"
            }
        });
    }

    function bindEvents() {
        $('#reload').on('click', function () {
            table.ajax.reload();
        });

        $('#btn-filter').on('click', function () {
            table.ajax.reload();
        });

        $('#reset').on('click', function () {
            $('#filter_status').val('').trigger('change');
            table.ajax.reload();
        });

        $('#btnApproveModal').on('click', function () {
            if (currentVendorId) {
                // SIMPLE: Langsung ambil dari modal yang sudah loaded
                var vendorName = $('#dtl_company_name').text() || 'vendor ini';
                console.log('Approve vendor:', vendorName);
                showApproveConfirmation(currentVendorId, vendorName);
            }
        });

        $('#btnRejectModal').on('click', function () {
            if (currentVendorId) {
                // SIMPLE: Langsung ambil dari modal yang sudah loaded  
                var vendorName = $('#dtl_company_name').text() || 'vendor ini';
                console.log('Reject vendor:', vendorName);
                showRejectConfirmation(currentVendorId, vendorName);
            }
        });
    }


    function loadVendorData(id) {
        return $.ajax({
            url: baseUrl + "daftar_vendor/get_by_id/" + id,
            type: "GET",
            dataType: "JSON"
        });
    }

    function populateModal(data) {
        $('#dtl_company_name').text(data.company_name || '-');
        $('#dtl_email').text(data.email || '-');
        $('#dtl_contact_person').text(data.contact_person || '-');
        $('#dtl_phone').text(data.phone || '-');
        $('#dtl_address').text(data.address || '-');
        $('#dtl_npwp').text(data.npwp || '-');
        $('#dtl_business_license').text(data.business_license || '-');
        $('#dtl_website').text(data.website || '-');
        $('#dtl_created_at').text(data.created_at ? new Date(data.created_at).toLocaleDateString('id-ID') : '-');

        // Format business category
        var businessCategory = data.business_category || '-';
        if (businessCategory !== '-') {
            businessCategory = businessCategory.replace(/,/g, ', ');
            businessCategory = businessCategory.replace('barang', 'Barang');
            businessCategory = businessCategory.replace('jasa_konsultasi', 'Jasa Konsultasi');
            businessCategory = businessCategory.replace('jasa_kontruksi', 'Jasa Konstruksi');
        }
        $('#dtl_business_category').text(businessCategory);

        // Format status
        var statusHtml = '';
        switch (data.registration_status) {
            case 'pending':
                statusHtml = '<span class="badge badge-warning">Pending</span>';
                break;
            case 'active':
                statusHtml = '<span class="badge badge-success">Active</span>';
                break;
            case 'rejected':
                statusHtml = '<span class="badge badge-danger">Rejected</span>';
                break;
            case 'suspended':
                statusHtml = '<span class="badge badge-dark">Suspended</span>';
                break;
            default:
                statusHtml = '<span class="badge badge-info">New</span>';
        }
        $('#dtl_status').html(statusHtml);

        // Manage button visibility based on vendor status
        // Tunggu sebentar untuk memastikan modal sudah ter-render
        setTimeout(function() {
            var approveBtn = $('#btnApproveModal');
            var rejectBtn = $('#btnRejectModal');
            var modalElement = $('#modalViewVendor');
            
            console.log('Current vendor status:', data.registration_status);
            console.log('Found approve button:', approveBtn.length);
            console.log('Found reject button:', rejectBtn.length);

            // Reset semua tombol ke default visible dulu
            approveBtn.show().removeClass('d-none').removeClass('vendor-hidden');
            rejectBtn.show().removeClass('d-none').removeClass('vendor-hidden');
            
            // Remove previous status classes
            modalElement.removeClass('vendor-status-active vendor-status-rejected vendor-status-pending vendor-status-suspended');

            // Show/Hide buttons based on status
            switch (data.registration_status) {
                case 'active':
                    // Jika sudah active, sembunyikan tombol Approve
                    approveBtn.hide().addClass('d-none vendor-hidden').attr('style', 'display: none !important');
                    modalElement.addClass('vendor-status-active');
                    console.log('Status active: hiding approve button');
                    break;
                case 'rejected':
                    // Jika sudah rejected, sembunyikan tombol Reject
                    rejectBtn.hide().addClass('d-none vendor-hidden').attr('style', 'display: none !important');
                    modalElement.addClass('vendor-status-rejected');
                    console.log('Status rejected: hiding reject button');
                    break;
                case 'suspended':
                    // Jika suspended, tampilkan kedua tombol
                    modalElement.addClass('vendor-status-suspended');
                    console.log('Status suspended: showing both buttons');
                    break;
                case 'pending':
                default:
                    // Jika pending atau status lain, tampilkan kedua tombol
                    modalElement.addClass('vendor-status-pending');
                    console.log('Status pending/default: showing both buttons');
                    break;
            }

            console.log('After update - Approve visible:', approveBtn.is(':visible'));
            console.log('After update - Reject visible:', rejectBtn.is(':visible'));
            
            // Double check dengan force hide jika masih muncul
            if (data.registration_status === 'active' && approveBtn.is(':visible')) {
                console.warn('Approve button still visible, forcing hide...');
                approveBtn[0].style.display = 'none';
                approveBtn.remove(); // Extreme measure
            }
            
            if (data.registration_status === 'rejected' && rejectBtn.is(':visible')) {
                console.warn('Reject button still visible, forcing hide...');
                rejectBtn[0].style.display = 'none';
                rejectBtn.remove(); // Extreme measure
            }
            
        }, 300); // Delay 300ms untuk memastikan modal sudah siap
    }

    function showApproveConfirmation(id, vendorName) {
        // Jika nama vendor kosong, fetch ulang
        if (!vendorName || vendorName === 'vendor ini' || vendorName === '-') {
            console.log('Vendor name empty, fetching fresh data...');

            $.ajax({
                url: baseUrl + "daftar_vendor/get_by_id/" + id,
                type: "GET",
                dataType: "JSON",
                success: function (data) {
                    console.log('Fresh vendor data:', data);
                    showApproveConfirmationWithName(id, data.company_name || 'vendor ini');
                },
                error: function () {
                    console.log('Failed to fetch vendor data');
                    showApproveConfirmationWithName(id, 'vendor ini');
                }
            });
            return; // Exit
        }

        // Jika nama vendor ada, langsung show
        showApproveConfirmationWithName(id, vendorName);
    }

    function showApproveConfirmationWithName(id, companyName) {
        console.log('Showing approve confirmation for:', companyName);

        Swal.fire({
            title: 'Konfirmasi Approve',
            html: `<div class="text-left">
                 <p><strong>Anda akan menyetujui vendor:</strong></p>
                 <div style="background: #e8f5e8; padding: 15px; border-radius: 8px; margin: 15px 0; border-left: 4px solid #28a745;">
                   <h5 class="text-success mb-0">
                     <i class="fe-building"></i> ${companyName}
                   </h5>
                 </div>
                 <p class="text-muted"><small>Vendor yang disetujui akan dapat mengikuti tender dan proses pengadaan.</small></p>
               </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fe-check"></i> Ya, Setujui!',
            cancelButtonText: '<i class="fe-x"></i> Batal',
            showLoaderOnConfirm: true,
            preConfirm: function () {
                return approveVendorAjax(id);
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                $('#modalViewVendor').modal('hide');
            }
        });
    }

    function showRejectConfirmation(id, vendorName) {
        // Jika nama vendor kosong, fetch ulang
        if (!vendorName || vendorName === 'vendor ini' || vendorName === '-') {
            console.log('Vendor name empty, fetching fresh data...');

            $.ajax({
                url: baseUrl + "daftar_vendor/get_by_id/" + id,
                type: "GET",
                dataType: "JSON",
                success: function (data) {
                    console.log('Fresh vendor data:', data);
                    showRejectConfirmationWithName(id, data.company_name || 'vendor ini');
                },
                error: function () {
                    console.log('Failed to fetch vendor data');
                    showRejectConfirmationWithName(id, 'vendor ini');
                }
            });
            return; // Exit
        }

        // Jika nama vendor ada, langsung show
        showRejectConfirmationWithName(id, vendorName);
    }

    function showRejectConfirmationWithName(id, companyName) {
        console.log('Showing reject confirmation for:', companyName);

        Swal.fire({
            title: 'Konfirmasi Reject',
            html: `<div class="text-left">
                     <p><strong>Anda akan menolak vendor:</strong></p>
                     <div style="background: #f8e6e6; padding: 15px; border-radius: 8px; margin: 15px 0; border-left: 4px solid #dc3545;">
                       <h5 class="text-danger mb-0">
                         <i class="fe-building"></i> ${companyName}
                       </h5>
                     </div>
                     <div class="form-group mt-3">
                       <label for="rejection-reason"><strong>Alasan Penolakan:</strong></label>
                       <textarea id="rejection-reason" class="form-control" rows="3" 
                                 placeholder="Masukkan alasan penolakan (wajib diisi)..."></textarea>
                     </div>
                     <p class="text-muted mt-2"><small>Vendor yang ditolak tidak akan dapat mengikuti tender.</small></p>
                   </div>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fe-x-circle"></i> Ya, Tolak!',
            cancelButtonText: '<i class="fe-arrow-left"></i> Batal',
            customClass: {
                popup: 'swal-custom-popup',
                title: 'swal-custom-title',
                content: 'swal-custom-content'
            },
            showLoaderOnConfirm: true,
            preConfirm: function () {
                var reason = document.getElementById('rejection-reason').value.trim();
                if (!reason) {
                    Swal.showValidationMessage('Alasan penolakan harus diisi!');
                    return false;
                }
                if (reason.length < 10) {
                    Swal.showValidationMessage('Alasan penolakan minimal 10 karakter!');
                    return false;
                }
                return rejectVendorAjax(id, reason);
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                $('#modalViewVendor').modal('hide');
            }
        });
    }

    function approveVendorAjax(id) {
        return $.ajax({
            url: baseUrl + "daftar_vendor/approve/" + id,
            type: "POST",
            dataType: "JSON"
        }).then(function (response) {
            if (response.status) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Vendor berhasil disetujui',
                    icon: 'success',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
                table.ajax.reload();
                return response;
            } else {
                throw new Error(response.message || 'Gagal approve vendor');
            }
        }).catch(function (error) {
            Swal.fire({
                title: 'Error!',
                text: error.message || 'Terjadi kesalahan saat approve vendor',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            throw error;
        });
    }

    function rejectVendorAjax(id, reason) {
        return $.ajax({
            url: baseUrl + "daftar_vendor/reject/" + id,
            type: "POST",
            data: { rejection_reason: reason },
            dataType: "JSON"
        }).then(function (response) {
            if (response.status) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Vendor berhasil ditolak',
                    icon: 'success',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
                table.ajax.reload();
                return response;
            } else {
                throw new Error(response.message || 'Gagal reject vendor');
            }
        }).catch(function (error) {
            Swal.fire({
                title: 'Error!',
                text: error.message || 'Terjadi kesalahan saat reject vendor',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            throw error;
        });
    }

    // Legacy approve/reject functions (untuk compatibility)
    function approveVendor(id) {
        showApproveConfirmation(id);
    }

    function rejectVendor(id) {
        showRejectConfirmation(id);
    }

    // Public API
    return {
        init: function (options) {
            if (options && options.baseUrl) {
                baseUrl = options.baseUrl;
            }

            $(document).ready(function () {
                initDataTable();
                bindEvents();
                console.log('VendorModule initialized with SweetAlert confirmations');
            });
        },

        viewVendor: function (id) {
            currentVendorId = id;
            currentVendorData = null; // Reset data

            console.log('=== VIEW VENDOR ===');
            console.log('Loading vendor ID:', id);

            loadVendorData(id)
                .done(function (data) {
                    console.log('Vendor data loaded:', data);
                    currentVendorData = data; // Store vendor data
                    console.log('Stored vendor data:', currentVendorData);

                    populateModal(data);
                    $('#modalViewVendor').modal('show');

                    // Double check setelah populate
                    setTimeout(function () {
                        console.log('After populate - Modal element:', $('#dtl_company_name').text());
                    }, 100);
                })
                .fail(function () {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Gagal memuat data vendor',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                });
        },

        approveVendor: approveVendor,
        rejectVendor: rejectVendor,

        reloadTable: function () {
            if (table) {
                table.ajax.reload();
            }
        },

        // Debug methods
        debug: function () {
            console.log('=== VENDOR MODULE DEBUG ===');
            console.log('currentVendorId:', currentVendorId);
            console.log('currentVendorData:', currentVendorData);
            console.log('Modal company name:', $('#dtl_company_name').text());
            console.log('Modal title:', $('.modal-title').text());
            console.log('Modal visible:', $('#modalViewVendor').is(':visible'));
        },

        // Manual test functions
        testApprove: function (name) {
            showApproveConfirmation(currentVendorId || 5, name || 'Test Vendor');
        },

        testReject: function (name) {
            showRejectConfirmation(currentVendorId || 5, name || 'Test Vendor');
        },

        // Force button visibility (untuk debugging)
        forceButtonVisibility: function(approveVisible, rejectVisible) {
            var approveBtn = $('#btnApproveModal');
            var rejectBtn = $('#btnRejectModal');
            
            if (approveVisible) {
                approveBtn.show().removeClass('d-none').css('display', 'inline-block');
            } else {
                approveBtn.hide().addClass('d-none').css('display', 'none');
            }
            
            if (rejectVisible) {
                rejectBtn.show().removeClass('d-none').css('display', 'inline-block');
            } else {
                rejectBtn.hide().addClass('d-none').css('display', 'none');
            }
            
            console.log('Forced button visibility - Approve:', approveVisible, 'Reject:', rejectVisible);
        }
    };
})();

// Global functions untuk backward compatibility
function view_vendor(id) {
    VendorModule.viewVendor(id);
}

function approve_vendor(id) {
    VendorModule.approveVendor(id);
}

function reject_vendor(id) {
    VendorModule.rejectVendor(id);
}
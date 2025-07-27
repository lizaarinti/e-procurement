<style>
/* Signature Animation Styles */
.signature-processing {
    position: relative;
    overflow: hidden;
}

.signature-processing::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    animation: signature-shimmer 1.5s infinite;
}

@keyframes signature-shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* Pen writing animation */
.pen-animation {
    width: 60px;
    height: 60px;
    margin: 0 auto 20px;
    position: relative;
}

.pen-icon {
    font-size: 30px;
    color: #007bff;
    position: absolute;
    animation: pen-write 2s ease-in-out infinite;
}

@keyframes pen-write {
    0%, 100% { 
        transform: translate(0, 0) rotate(-45deg);
    }
    25% { 
        transform: translate(10px, 10px) rotate(-40deg);
    }
    50% { 
        transform: translate(20px, 5px) rotate(-50deg);
    }
    75% { 
        transform: translate(30px, 15px) rotate(-45deg);
    }
}

/* Paper line animation */
.signature-line {
    width: 100%;
    height: 2px;
    background: #dee2e6;
    position: relative;
    overflow: hidden;
    margin-top: 10px;
}

.signature-line::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, #007bff, transparent);
    animation: line-draw 3s ease-in-out infinite;
}

@keyframes line-draw {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* Success stamp animation */
.stamp-animation {
    width: 100px;
    height: 100px;
    margin: 20px auto;
    position: relative;
    opacity: 0;
    transform: scale(3) rotate(15deg);
    animation: stamp-appear 0.5s ease-out forwards;
}

@keyframes stamp-appear {
    0% {
        opacity: 0;
        transform: scale(3) rotate(15deg);
    }
    50% {
        opacity: 1;
        transform: scale(1.2) rotate(-5deg);
    }
    100% {
        opacity: 1;
        transform: scale(1) rotate(0deg);
    }
}

/* Signature complete checkmark */
.signature-checkmark {
    width: 80px;
    height: 80px;
    margin: 0 auto;
}

.signature-checkmark circle {
    stroke-dasharray: 166;
    stroke-dashoffset: 166;
    stroke-width: 3;
    stroke: #28a745;
    fill: none;
    animation: circle-draw 0.6s ease-in-out forwards;
}

.signature-checkmark path {
    transform-origin: 50% 50%;
    stroke-dasharray: 48;
    stroke-dashoffset: 48;
    stroke-width: 3;
    stroke: #28a745;
    fill: none;
    animation: checkmark-draw 0.3s 0.6s ease-in-out forwards;
}

@keyframes circle-draw {
    to { stroke-dashoffset: 0; }
}

@keyframes checkmark-draw {
    to { stroke-dashoffset: 0; }
}

/* Enhanced button animation */
.btn-signature-submit {
    transition: all 0.3s ease;
}

.btn-signature-submit:disabled {
    animation: button-pulse 1.5s ease-in-out infinite;
}

@keyframes button-pulse {
    0%, 100% { 
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7);
    }
    50% { 
        transform: scale(1.05);
        box-shadow: 0 0 0 10px rgba(0, 123, 255, 0);
    }
}

/* Additional animations for error and warning states */
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
    20%, 40%, 60%, 80% { transform: translateX(10px); }
}

@keyframes bounce {
    0%, 100% { 
        transform: translateY(0);
    }
    50% { 
        transform: translateY(-20px);
    }
}

/* Document animation */
.document-animation {
    animation: document-float 3s ease-in-out infinite;
}

@keyframes document-float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-10px) rotate(2deg); }
}
</style>

<script type="text/javascript">
    var $type;
    var save_method; //for save method string
    var table_investasi;
    var table_list_investasi;

    $(document).ready(function() {
        $.ajax({
            url: '<?php echo base_url("Klasifikasi/get_klasifikasi_dropdown") ?>',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var select = $('#klasifikasi');
                    select.empty().append('<option value="">-- Pilih Klasifikasi --</option>');
                    $.each(response.data, function(i, item) {
                        select.append($('<option>', {
                            value: item.id_klasifikasi,
                            text: item.nm_klasifikasi
                        }));
                    });
                } else {
                    alert('Gagal load data klasifikasi');
                }
            },
            error: function() {
                alert('Error saat request data klasifikasi');
            }
        });
    });


    $(document).ready(function() {
        $.ajax({
            url: base_url + "Purchase_request_investasi/ajax_list",
            type: "POST",
            data: {
                draw: 1,
                start: 0,
                length: 1
            }, // dummy untuk ambil kolom
            dataType: "json",
            success: function(response) {
                let columns = response.columns;

                // Render table header
                let thead = '<tr>';
                columns.forEach(col => {
                    thead += `<th>${col}</th>`;
                });
                thead += '</tr>';
                $('#table_investasi thead').html(thead);

                // Inisialisasi DataTable dengan kolom dinamis
                table_investasi = $('#table_investasi').DataTable({
                    destroy: true, // jaga-jaga kalau dipanggil ulang
                    processing: true,
                    serverSide: true,
                    order: [[5, "desc"]], // Mengurutkan berdasarkan PR Number (index 5) secara descending untuk data terbaru
                    ajax: {
                        url: base_url + "Purchase_request_investasi/ajax_list",
                        type: "POST",
                        error: function(xhr, status, error) {
                            console.error('DataTables AJAX Error:', {
                                status: status,
                                error: error,
                                responseText: xhr.responseText,
                                url: base_url + "Purchase_request_investasi/ajax_list"
                            });
                        }
                    },
                    columns: columns.map((_, index) => ({
                        data: index
                    })), // semua pakai `data: null` karena server-side array
                    columnDefs: [{
                        targets: 0,
                        orderable: false
                    }, {
                        // Center align action columns (Aksi, TTD FSNBD, TTD TOR, Detail, Generate Tender)
                        targets: [1, 2, 3, 4], 
                        className: "text-center"
                    }],
                    drawCallback: function(settings) {
                        // Reinitialize tooltips for new content
                        $('[data-toggle="tooltip"]').tooltip();
                    }
                });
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


    function save_investasi() {
        $('#btnSaveInvestasi').text('saving...').attr('disabled', true);

        let url = (save_method == 'add') ?
            base_url + "Purchase_request_investasi/insert" :
            base_url + "Purchase_request_investasi/update";

        let formId = '#form_investasi';
        var formData = new FormData($(formId)[0]);

        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "JSON",
            success: function(data) {
                console.log('Response:', data); // Tambah ini untuk debug

                if (data.status) {
                    $('.modal').modal('hide');
                    $("#file_fsnbd").val(null);
                    $("#file_fsnbd_name").html('Choose file...');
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
                    console.log('Validation errors:', data); // Debug validation

                    // Tampilkan pesan error yang lebih informatif
                    if (data.message) {
                        alert('Error: ' + data.message);
                    }

                    if (data.inputerror && data.error_string) {
                        for (var i = 0; i < data.inputerror.length; i++) {
                            $('[name="' + data.inputerror[i] + '"]').parent().addClass('has-error');
                            $('[name="' + data.inputerror[i] + '"]').next().text(data.error_string[i]);
                        }
                    }
                }
                $('#btnSaveInvestasi').html('<i class="fe-save"></i> Save').attr('disabled', false);
            },
            error: function(xhr, status, error) {
                // Debug lebih detail
                console.log('AJAX Error Details:', {
                    status: status,
                    error: error,
                    statusCode: xhr.status,
                    responseText: xhr.responseText,
                    readyState: xhr.readyState
                });

                alert('Error Details:\nStatus: ' + status + '\nError: ' + error + '\nStatus Code: ' + xhr.status + '\nResponse: ' + xhr.responseText);
                $('#btnSaveInvestasi').text('Save').attr('disabled', false);
            }
        });
    }

    $('#file_fsnbd').on('change', function() {
        //Untuk Munculkan nama File
        var fileName = $(this).val();
        $(this).next('#file_fsnbd_name').html(fileName);
    });

    function update_investasi(id_encrypted) {
        console.log('update_investasi called with ID:', id_encrypted);
        alert('Update investasi clicked with ID: ' + id_encrypted);
        
        save_method = 'update';
        $('#form_investasi')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        console.log('Making AJAX request to:', base_url + "Purchase_request_investasi/get_by_id/" + id_encrypted);
        
        $.ajax({
            url: base_url + "Purchase_request_investasi/get_by_id/" + id_encrypted,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                console.log('AJAX Success - Data received:', data);
                console.log('PR Number from server:', data.pr_number);
                alert('Data received: ' + JSON.stringify(data).substring(0, 100) + '...');
                
                // Data utama
                $('[name="id_pengajuan_pembelian_investasi"]').val(data.id_pengajuan_pembelian_investasi);
                
                // Debug: check if PR Number field exists
                console.log('PR Number field exists:', $('[name="pr_number"]').length);
                console.log('Jenis Pengadaan field exists:', $('[name="jenis_pengadaan"]').length);
                
                $('[name="pr_number"]').val(data.pr_number).attr('readonly', true); // Keep readonly in edit mode
                $('[name="jenis_pengadaan"]').val(data.jenis_pengadaan);
                
                // Debug: check if values are set
                console.log('PR Number field value after set:', $('[name="pr_number"]').val());
                console.log('Jenis Pengadaan field value after set:', $('[name="jenis_pengadaan"]').val());
                $('[name="perusahaan"]').val(data.perusahaan);
                $('[name="unit_bisnis"]').val(data.unit_bisnis);
                $('[name="direktur"]').val(data.direktur);
                $('[name="nik"]').val(data.nik);
                $('[name="investasi"]').val(data.investasi);
                $('[name="nilai_investasi"]').val(data.nilai_investasi);
                $('[name="pajak"]').val(data.pajak);
                $('[name="equity"]').val(data.equity);
                $('[name="kurs"]').val(data.kurs);
                $('[name="interest_rate"]').val(data.interest_rate);
                $('[name="usia_ekonomis"]').val(data.usia_ekonomis);
                $('[name="company_tax"]').val(data.company_tax);
                $('[name="klasifikasi"]').val(data.id_klasifikasi);
                $('[name="sifat"]').val(data.sifat);
                $('[name="jumlah_unit"]').val(data.jumlah_unit);
                $('[name="waktu_pengerjaan"]').val(data.waktu_pengerjaan);
                $('[name="bagian"]').val(data.bagian);
                $('[name="unit_layanan"]').val(data.unit_layanan);
                $('[name="mata_anggaran"]').val(data.mata_anggaran);
                $('[name="tahun_anggaran"]').val(data.tahun_anggaran);
                $('[name="wilayah_operasi"]').val(data.wilayah_operasi);
                $('[name="justifikasi"]').val(data.justifikasi);

                // Tampilkan nama file yang sudah diupload sebelumnya jika ada
                if (data.file_fsnbd) {
                    $('#file_fsnbd_name').text(data.file_fsnbd);
                }


                $('#modal_form_investasi').modal('show');
                $('.modal-title').text('Edit Purchase Request');
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', {
                    status: status,
                    error: error,
                    responseText: xhr.responseText,
                    url: base_url + "Purchase_request_investasi/get_by_id/" + id_encrypted
                });
                alert('Gagal mengambil data. Error: ' + error + '\nStatus: ' + status);
            }
        });
    }

    function deletedatainvestasi(id) {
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
                    url: base_url + "Purchase_request_investasi/delete",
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

    function submit_approval_status_investasi(id_encrypted) {
        // Mengisi nilai hidden input di dalam modal dengan ID pengajuan yang dienkripsi
        $('#id_pengajuan_approval').val(id_encrypted);
        // Menampilkan modal approval
        $('#modal_approval').modal('show');
        $type = "investasi"
    }

    function show_keekonomian_modal(id_encrypted) {
        $('[name="id_pengajuan_pembelian_investasi"]').val(id_encrypted);
        $('[name="id_pengajuan_pembelian_investasi_keekonomian"]').val(id_encrypted);
        
        // Auto-fill PR Number and Jenis Pengadaan
        $.ajax({
            url: base_url + "Purchase_request_investasi/get_pr_data",
            type: "POST",
            data: {
                id_pengajuan_pembelian_investasi: id_encrypted
            },
            dataType: "json",
            success: function(response) {
                if (response.status) {
                    // Auto-fill the PR Number field
                    $('input[name="pr_number"]').val(response.data.pr_number);
                    
                    // Auto-fill the Jenis Pengadaan dropdown (display)
                    $('#jenis_pengadaan_display').val(response.data.jenis_pengadaan);
                    
                    // Auto-fill the hidden field for form submission
                    $('#jenis_pengadaan_hidden').val(response.data.jenis_pengadaan);
                    
                    // Hide/show Tambah Data Purchase Request section based on procurement type
                    if (response.data.jenis_pengadaan === 'barang') {
                        $('.barang-only-investasi').show();
                    } else {
                        $('.barang-only-investasi').hide();
                    }
                    
                    console.log('PR data auto-filled:', response.data);
                } else {
                    console.log('Failed to get PR data:', response.message);
                }
            },
            error: function(xhr, status, error) {
                console.log('Error getting PR data:', error);
            }
        });

        $('#modal_form_keekonomian').modal('show');
        
        // Initialize validation when modal is shown
        initKeekonomianValidation();

        // Destroy existing table jika ada
        if ($.fn.DataTable.isDataTable('#list_pr_investasi')) {
            $('#list_pr_investasi').DataTable().destroy();
        }

        // Remove existing event handlers to prevent multiple bindings
        $('#modal_form_keekonomian').off('shown.bs.modal.keekonomian');

        // Inisialisasi DataTable dan load order number setelah modal terbuka
        $('#modal_form_keekonomian').on('shown.bs.modal.keekonomian', function() {
            console.log('Modal keekonomian fully shown, loading order number...');
            // Load next order number when modal is fully shown
            loadNextOrderNumberKeekonomian();
            // Destroy table again to ensure fresh data
            if ($.fn.DataTable.isDataTable('#list_pr_investasi')) {
                $('#list_pr_investasi').DataTable().destroy();
            }
            
            table_list_investasi = $('#list_pr_investasi').DataTable({
                "processing": true,
                "serverSide": true,
                "order": [[5, "desc"]], // Mengurutkan berdasarkan PR Number (index 5) secara descending untuk data terbaru
                "destroy": true,
                "ajax": {
                    "url": base_url + "Purchase_request_investasi/ajax_list_investasi/" + id_encrypted,
                    "type": "POST",
                    "error": function(xhr, error, code) {
                        console.log('DataTable AJAX error:', error);
                        console.log('XHR:', xhr);
                    }
                },
                "columnDefs": [{
                    "targets": [0, 1, 2], // No, Aksi, Detail tidak bisa diurutkan
                    "orderable": false
                }],
                "drawCallback": function(settings) {
                    console.log('DataTable draw completed for keekonomian modal');
                }
            });

            console.log('DataTable modal keekonomian diinisialisasi untuk ID: ' + id_encrypted);
        });
    }

    // Function to load next order number for keekonomian
    function loadNextOrderNumberKeekonomian() {
        console.log('Loading next order number for keekonomian...');
        $.ajax({
            url: '<?= site_url('Purchase_request/get_next_order_number') ?>',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log('Order number response:', response);
                if (response.status) {
                    $('#no_order_keekonomian').val(response.order_number);
                    console.log('Order number set to:', response.order_number);
                } else {
                    console.log('Failed to get order number:', response.message);
                    $('#no_order_keekonomian').val('ORD-ERROR');
                }
            },
            error: function(xhr, status, error) {
                console.log('AJAX error loading order number:', error);
                $('#no_order_keekonomian').val('ORD-ERROR');
            }
        });
    }

    // Function untuk validasi real-time modal keekonomian
    function initKeekonomianValidation() {
        // Reset validation state saat modal dibuka
        $('#submit_keekonomian_status').prop('disabled', true);
        
        // Array field yang wajib diisi
        const requiredFields = [
            { id: 'npv', label: 'NPV' },
            { id: 'irr', label: 'IRR' },
            { id: 'pp', label: 'PP' },
            { id: 'pi', label: 'PI' },
            { id: 'file_spesifikasi', label: 'File Spesifikasi', type: 'file' },
            { id: 'file_additional', label: 'File Additional', type: 'file' }
        ];
        
        // Function untuk check validasi
        function validateKeekonomianForm() {
            const missingFields = [];
            let isValid = true;
            
            requiredFields.forEach(function(field) {
                const element = $('#' + field.id);
                let isEmpty = false;
                
                if (field.type === 'file') {
                    // Untuk file input, check apakah ada file yang dipilih
                    isEmpty = !element[0].files || element[0].files.length === 0;
                } else {
                    // Untuk text input
                    isEmpty = !element.val() || element.val().trim() === '';
                }
                
                if (isEmpty) {
                    missingFields.push(field.label);
                    isValid = false;
                    element.removeClass('is-valid').addClass('is-invalid');
                } else {
                    element.removeClass('is-invalid').addClass('is-valid');
                }
            });
            
            // Update UI berdasarkan validasi
            if (isValid) {
                $('#submit_keekonomian_status').prop('disabled', false);
            } else {
                $('#submit_keekonomian_status').prop('disabled', true);
            }
            
            return isValid;
        }
        
        // Event listeners untuk real-time validation
        requiredFields.forEach(function(field) {
            const element = $('#' + field.id);
            
            if (field.type === 'file') {
                // File input events
                element.on('change', function() {
                    validateKeekonomianForm();
                    
                    // Update file label
                    const fileName = this.files && this.files.length > 0 ? this.files[0].name : 'Choose file...';
                    $(this).next('.custom-file-label').text(fileName);
                });
            } else {
                // Text input events
                element.on('input keyup change', function() {
                    validateKeekonomianForm();
                });
            }
        });
        
        // Initial validation check
        validateKeekonomianForm();
    }

    // PERBAIKAN 3: Tambahkan event handler untuk cleanup saat modal ditutup
    $('#modal_form_keekonomian').on('hidden.bs.modal', function() {
        // Destroy DataTable saat modal ditutup untuk cleanup
        if ($.fn.DataTable.isDataTable('#list_pr_investasi')) {
            $('#list_pr_investasi').DataTable().destroy();
        }
        
        // Remove event handlers
        $('#modal_form_keekonomian').off('shown.bs.modal.keekonomian');
        
        // Reset validation state dan cleanup
        $('#form_keekonomian')[0].reset();
        
        // Reset form investasi PR tapi preserve no_order_keekonomian value
        var preserveOrderNumber = $('#no_order_keekonomian').val();
        $('#form_investasi_pr')[0].reset();
        if (preserveOrderNumber && preserveOrderNumber !== 'Auto-generated') {
            $('#no_order_keekonomian').val(preserveOrderNumber);
        }
        
        $('#form_keekonomian .form-control').removeClass('is-valid is-invalid');
        $('#submit_keekonomian_status').prop('disabled', true);
        $('.custom-file-label').text('Choose file...');
        table_list_investasi = null; // Reset variabel
    });


    function debug_table_status() {
        console.log('=== DEBUG TABLE STATUS ===');
        console.log('table:', typeof table !== 'undefined' ? 'OK' : 'UNDEFINED');
        console.log('table_investasi:', typeof table_investasi !== 'undefined' ? 'OK' : 'UNDEFINED');
        console.log('table_list_investasi:', typeof table_list_investasi !== 'undefined' ? 'OK' : 'UNDEFINED');
        console.log('Modal keekonomian terbuka:', $('#modal_form_keekonomian').hasClass('show'));
    }

    $('#file_fs').on('change', function() {
        //Untuk Munculkan nama File
        var fileName = $(this).val();
        $(this).next('#file_fs_name').html(fileName);
    });

    $('#file_spesifikasi').on('change', function() {
        //Untuk Munculkan nama File
        var fileName = $(this).val();
        $(this).next('#file_spesifikasi_name').html(fileName);
    });

    $('#file_additional').on('change', function() {
        //Untuk Munculkan nama File
        var fileName = $(this).val();
        $(this).next('#file_additional_name').html(fileName);
    });


    function submit_keekonomian_status() {
        $('#submit_keekonomian_status').text('Saving...').attr('disabled', true);

        let formId = '#form_keekonomian';
        let formData1 = new FormData($(formId)[0]);
        
        // Debug: Log form data
        console.log('Form data being sent:');
        for (let [key, value] of formData1.entries()) {
            console.log(key + ': ' + value);
        }

        $.ajax({
            url: base_url + "purchase_request_investasi/insert_keekonomian",
            type: "POST",
            data: formData1,
            contentType: false,
            processData: false,
            dataType: "JSON",
            success: function(data) {
                if (data.status) {
                    $('.modal').modal('hide');

                    // Reset form
                    $(formId)[0].reset();
                    $(formId + ' .custom-file-label').html('Choose file...');

                    // Reload table atau data list
                    reload_table();
                    $('#submit_keekonomian_status').text('Submit').attr('disabled', false);
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message || "Data berhasil disimpan",
                        showConfirmButton: false,
                        timer: 2000
                    });
                } else {
                    // Handle validasi server-side jika ada inputerror
                    if (data.inputerror && data.inputerror.length) {
                        for (var i = 0; i < data.inputerror.length; i++) {
                            let inputName = data.inputerror[i];
                            $('[name="' + inputName + '"]').addClass('is-invalid');
                            $('[name="' + inputName + '"]').siblings('.help-block').text(data.error_string[i]);
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.message || 'Terjadi kesalahan saat menyimpan data.'
                        });
                    }
                }

                $btn.text('Submit').attr('disabled', false);
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Terjadi kesalahan saat menghubungi server.'
                });
                $btn.text('Submit').attr('disabled', false);
            }
        });
    }

    function show_signature_form(id, type, target = 'excel') {
        $('#id_pengajuan_ttd').val(id);
        $('#signature_type').val(type);
        $('#signature_target').val(target);
        
        // Update modal title based on signature target
        if (target === 'pdf') {
            $('#approvalModalLabel').text('Proses Tanda Tangan PDF');
        } else {
            $('#approvalModalLabel').text('Proses Tanda Tangan Excel');
        }
        
        $('#modal_signature').modal('show');
    }

    $(document).ready(function() {
        $('#inputTtdTeks').on('input', function() {
            $('#previewTeks').text($(this).val());
        });

        // Canvas Goresan
        let canvas = document.getElementById("canvasTtd");
        let ctx = canvas.getContext("2d");
        let drawing = false;

        canvas.addEventListener("mousedown", function(e) {
            drawing = true;
            ctx.beginPath();
            ctx.moveTo(e.offsetX, e.offsetY);
        });

        canvas.addEventListener("mousemove", function(e) {
            if (drawing) {
                ctx.lineTo(e.offsetX, e.offsetY);
                ctx.stroke();
            }
        });

        canvas.addEventListener("mouseup", function(e) {
            drawing = false;
        });

        $('#clearCanvas').click(function() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        });

    });

    function isCanvasBlank(canvas) {
        const blank = document.createElement('canvas');
        blank.width = canvas.width;
        blank.height = canvas.height;

        return canvas.toDataURL() === blank.toDataURL();
    }


    $('#file_tanda_tangan').on('change', function() {
        var fileName = $(this).val();
        $(this).next('#file_tanda_tangan_name').html(fileName);
    });

    function submit_signature_form() {
        const formId = '#form_signature';
        const formData = new FormData($(formId)[0]);
        const signatureType = $('#signature_target').val();
        const buttonText = signatureType === 'pdf' ? 'Menandatangani PDF...' : 'Menandatangani Excel...';
        
        // Add animation classes and disable button
        $('#submit_signature_form')
            .html('<i class="fas fa-pen-fancy fa-spin"></i> ' + buttonText)
            .attr('disabled', true)
            .addClass('signature-processing btn-signature-submit');
        
        // Disable all form inputs
        $('#modal_signature input, #modal_signature textarea, #modal_signature button').prop('disabled', true);

        // cek apakah canvas kosong
        const canvas = document.getElementById('canvasTtd');
        if (canvas && !isCanvasBlank(canvas)) {
            const canvasImage = canvas.toDataURL();
            formData.append("ttd_canvas", canvasImage);
        }

        // Show processing animation
        Swal.fire({
            title: 'Proses Tanda Tangan',
            html: `
                <div class="text-center">
                    <div class="pen-animation">
                        <i class="fas fa-pen-nib pen-icon"></i>
                    </div>
                    <h5 class="mb-3">Sedang memproses tanda tangan digital...</h5>
                    <div class="signature-line"></div>
                    <div class="progress mt-3" style="height: 25px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" 
                             role="progressbar" style="width: 0%;" id="signature-progress">
                            <span class="progress-text">0%</span>
                        </div>
                    </div>
                    <p class="mt-3 text-muted" id="signature-status">Mempersiapkan dokumen...</p>
                </div>
            `,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                // Animate progress with status updates
                let progress = 0;
                const statusMessages = [
                    'Mempersiapkan dokumen...',
                    'Mengenkripsi tanda tangan...',
                    'Menerapkan tanda tangan digital...',
                    'Memverifikasi keaslian...',
                    'Menyimpan dokumen...'
                ];
                let messageIndex = 0;
                
                const progressInterval = setInterval(() => {
                    progress += Math.random() * 20;
                    if (progress > 90) progress = 90;
                    
                    $('#signature-progress').css('width', progress + '%');
                    $('.progress-text').text(Math.round(progress) + '%');
                    
                    // Update status message
                    if (progress > messageIndex * 20 && messageIndex < statusMessages.length) {
                        $('#signature-status').fadeOut(200, function() {
                            $(this).text(statusMessages[messageIndex]).fadeIn(200);
                        });
                        messageIndex++;
                    }
                }, 800);

                // Store interval ID to clear later
                Swal.getPopup().progressInterval = progressInterval;
            }
        });

        $.ajax({
            url: base_url + "Purchase_request_investasi/submit_tanda_tangan",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "JSON",
            timeout: 60000, // Tambahkan timeout 60 detik
            success: function(data) {
                // Clear progress interval
                if (Swal.getPopup() && Swal.getPopup().progressInterval) {
                    clearInterval(Swal.getPopup().progressInterval);
                }

                // Complete progress bar
                $('#signature-progress').css('width', '100%');
                $('.progress-text').text('100%');
                $('#signature-status').text('Selesai!');

                setTimeout(() => {
                    if (data.status) {
                        // Reset form
                        $("#id_pengajuan_ttd").val(null);
                        $("#signature_type").val(null);
                        $("#inputTtdTeks").val(null);
                        $("#previewTeks").text(null);

                        // Clear canvas
                        let canvas = document.getElementById("canvasTtd");
                        let ctx = canvas.getContext("2d");
                        ctx.clearRect(0, 0, canvas.width, canvas.height);

                        // Reset file input
                        $("#file_tanda_tangan").val(null);
                        $("#file_tanda_tangan_name").html('Choose file...');

                        $('#modal_signature').modal('hide');
                        
                        // Re-enable form elements
                        $('#submit_signature_form')
                            .html('Submit')
                            .attr('disabled', false)
                            .removeClass('signature-processing');
                        $('#modal_signature input, #modal_signature textarea, #modal_signature button').prop('disabled', false);

                        // Enhanced success message with details
                        let successMessage = data.message || "Berhasil Tanda Tangan";
                        let detailInfo = '';
                        
                        if (data.details) {
                            if (data.details.tor_required && data.details.tor_signature) {
                                detailInfo = '<br><small>✅ Excel signature: Berhasil<br>✅ TOR PDF signature: Berhasil</small>';
                            } else if (data.details.excel_signature && !data.details.tor_required) {
                                detailInfo = '<br><small>✅ Excel signature: Berhasil</small>';
                            }
                        }

                        // Show success animation
                        Swal.fire({
                            html: `
                                <div class="text-center">
                                    <div class="stamp-animation">
                                        <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CiAgPGNpcmNsZSBjeD0iNTAiIGN5PSI1MCIgcj0iNDUiIHN0cm9rZT0iIzI4YTc0NSIgc3Ryb2tlLXdpZHRoPSI0IiBmaWxsPSJub25lIi8+CiAgPHBhdGggZD0iTTMwIDUwTDQ1IDY1TDcwIDM1IiBzdHJva2U9IiMyOGE3NDUiIHN0cm9rZS13aWR0aD0iNiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+CiAgPHRleHQgeD0iNTAiIHk9Ijg1IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTIiIGZpbGw9IiMyOGE3NDUiPkFQUFJPVkVEPC90ZXh0Pgo8L3N2Zz4=" 
                                            alt="Approved" style="width: 100px; height: 100px;">
                                    </div>
                                    <h3 class="mt-3">Tanda Tangan Berhasil!</h3>
                                    <p class="mb-0">${successMessage}</p>
                                    ${detailInfo}
                                </div>
                            `,
                            showConfirmButton: true,
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#28a745',
                            timer: 4000,
                            timerProgressBar: true,
                            didOpen: () => {
                                // Add confetti effect
                                if (typeof confetti === 'function') {
                                    confetti({
                                        particleCount: 100,
                                        spread: 70,
                                        origin: { y: 0.6 }
                                    });
                                }
                            }
                        }).then(() => {
                            reload_table();
                        });
                } else {
                    // Enhanced error handling with details
                    let errorMessage = data.message || 'Terjadi kesalahan saat menyimpan data.';
                    let errorDetails = '';
                    
                    if (data.details) {
                        if (data.details.excel_signature === true && data.details.tor_signature === false) {
                            errorDetails = '<br><small>✅ Excel signature: Berhasil<br>❌ TOR PDF signature: Gagal<br>🔄 Action: Signature dibatalkan</small>';
                        } else if (data.details.excel_signature === false) {
                            errorDetails = '<br><small>❌ Excel signature: Gagal</small>';
                        }
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        html: `
                            <div class="text-center">
                                <div style="font-size: 60px; color: #dc3545; margin-bottom: 20px;">
                                    <i class="fas fa-times-circle" style="animation: shake 0.5s ease-in-out;"></i>
                                </div>
                                <p>${errorMessage}</p>
                                ${errorDetails}
                            </div>
                        `,
                        confirmButtonText: 'Coba Lagi',
                        confirmButtonColor: '#dc3545'
                    });
                    
                    // Re-enable form elements
                    $('#submit_signature_form')
                        .html('Submit')
                        .attr('disabled', false)
                        .removeClass('signature-processing');
                    $('#modal_signature input, #modal_signature textarea, #modal_signature button').prop('disabled', false);
                }
                }, 1000);
            },
            error: function(xhr, status, error) {
                // Clear progress interval
                if (Swal.getPopup() && Swal.getPopup().progressInterval) {
                    clearInterval(Swal.getPopup().progressInterval);
                }

                console.log('AJAX Error Details:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    error: error
                });

                let errorMessage = 'Terjadi kesalahan saat menghubungi server.';

                // Handle different error types
                if (status === 'timeout') {
                    errorMessage = 'Proses menyimpan tanda tangan memakan waktu lebih lama dari biasanya. Silakan cek kembali apakah data sudah tersimpan.';
                } else if (xhr.status === 500) {
                    errorMessage = 'Terjadi kesalahan pada server. Data mungkin telah tersimpan, silakan refresh halaman.';
                } else if (xhr.status === 0) {
                    errorMessage = 'Koneksi terputus. Silakan cek koneksi internet Anda.';
                }

                Swal.fire({
                    html: `
                        <div class="text-center">
                            <div style="font-size: 60px; color: #ffc107; margin-bottom: 20px;">
                                <i class="fas fa-exclamation-triangle" style="animation: bounce 1s infinite;"></i>
                            </div>
                            <h4>Koneksi Bermasalah</h4>
                            <p>${errorMessage}</p>
                        </div>
                    `,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ffc107',
                    showCancelButton: true,
                    cancelButtonText: 'Refresh Halaman',
                    cancelButtonColor: '#6c757d'
                }).then((result) => {
                    if (!result.isConfirmed) {
                        location.reload();
                    }
                });

                // Re-enable form elements
                $('#submit_signature_form')
                    .html('Submit')
                    .attr('disabled', false)
                    .removeClass('signature-processing');
                $('#modal_signature input, #modal_signature textarea, #modal_signature button').prop('disabled', false);
            }
        });
    }

    var isLoadingDetail = false;
    
    function show_detail_investasi(id_encrypted) {
        if (isLoadingDetail) {
            return;
        }
        
        isLoadingDetail = true;
        $('#modal_detail_investasi').modal('show');
        
        // Wait a bit for modal to fully load
        setTimeout(function() {
            $.ajax({
                url: '<?php echo base_url("purchase_request_investasi/get_by_id/") ?>' + id_encrypted,
                type: 'GET',
                dataType: 'json',
                cache: false, // Prevent caching
                success: function(data) {

                $('#detail_pr_numbers').text(data.pr_number);
                $('#detail_document_date').text(data.document_date);
                $('#detail_delivery_date').text(data.delivery_date);
                $('#detail_pemohon').text(data.pemohon);
                $('#detail_jabatan_pemohon').text(data.jabatan_pemohon);
                $('#detail_penyetuju').text(data.penyetuju);

                $('#detail_perusahaan').text(data.perusahaan);
                $('#detail_direktur').text(data.direktur);
                $('#detail_nik').text(data.nik);
                $('#detail_investasi').text(data.investasi);
                $('#detail_sifat').text(data.sifat);
                $('#detail_nilai_investasi').text(data.nilai_investasi);
                $('#detail_wilayah_operasi').text(data.wilayah_operasi);
                $('#detail_unit_bisnis').text(data.unit_bisnis);
                $('#detail_tahun_anggaran').text(data.tahun_anggaran);
                $('#detail_file_fs').html(`
                    <a href="${base_url}uploads/investasi/${data.file_fsnbd}"
                    class=""
                    target="_blank">
                        Download File FS
                    </a>
                `);
                $('#detail_equity').text(data.equity);
                $('#detail_kurs').text(data.kurs);
                $('#detail_interest_rate').text(data.interest_rate);
                $('#detail_usia_ekonomis').text(data.usia_ekonomis);
                $('#detail_company_tax').text(data.company_tax);
                $('#detail_waktu_pengerjaan').text(data.waktu_pengerjaan);
                $('#detail_bagian').text(data.bagian);
                $('#detail_mata_anggaran').text(data.mata_anggaran);
                $('#detail_jenis_pengadaan').text(data.jenis_pengadaan);
                $('#detail_status').text(data.status);

                // Kalau ini ingin ditampilkan, kamu perlu pisahkan jika "justifikasi", "pajak", "unit layanan" ada datanya
                $('#detail_justifikasi').text(data.justifikasi);
                $('#detail_pajak').text(data.pajak);
                $('#detail_unit_layanan').text(data.unit_layanan);


                // Keekonomian
                $('#detail_npv').text(data.npv);
                $('#detail_irr').text(data.irr);
                $('#detail_pp').text(data.pp);
                $('#detail_pi').text(data.pi);
                $('#detail_file_additional').html(`<a href="${base_url}uploads/keekonomian/${data.file_additional}" target="_blank">Download File Additional</a>`);
                $('#detail_file_pr').html(`<a href="${base_url}uploads/keekonomian/${data.file_pr}" target="_blank">Download File PR</a>`);
                $('#detail_file_spesifikasi').html(`<a href="${base_url}uploads/keekonomian/${data.file_spesifikasi}" target="_blank">Download File Spesifikasi</a>`);

                // Non-Investasi
                $('#non_investasi_pr_number').text(data.non_investasi_pr_number);
                $('#non_investasi_jenis_pengadaan').text(data.non_investasi_jenis_pengadaan);
                $('#non_investasi_document_date').text(data.non_investasi_document_date);
                $('#non_investasi_delivery_date').text(data.non_investasi_delivery_date);
                $('#non_investasi_recepient').text(data.non_investasi_recepient);
                $('#non_investasi_requisitioner').text(data.non_investasi_requisitioner);
                $('#non_investasi_no_order').text(data.non_investasi_no_order);
                $('#non_investasi_order_text').text(data.non_investasi_order_text);
                $('#non_investasi_location').text(data.non_investasi_location);
                $('#non_investasi_address').text(data.non_investasi_address);
                $('#non_investasi_pemohon').text(data.non_investasi_pemohon);
                $('#non_investasi_penyetuju').text(data.non_investasi_penyetuju);
                $('#non_investasi_jabatan_pemohon').text(data.non_investasi_jabatan_pemohon);
                $('#non_investasi_jabatan_penyetuju').text(data.non_investasi_jabatan_penyetuju);

                // Handle item table display based on procurement type
                $('#table_detail_investasi_items tbody').empty();
                
                // Only show items table for "barang" procurement type
                if (data.jenis_pengadaan === 'barang') {
                    $('#table_detail_investasi_items').closest('table').show(); // Show the table
                    if (data.items && data.items.length > 0) {
                        data.items.forEach(function(item) {
                            $('#table_detail_investasi_items tbody').append(`
                                <tr>
                                    <td>${item.item || '-'}</td>
                                    <td>${item.material_number || '-'}</td>
                                    <td>${item.description || '-'}</td>
                                    <td>${item.qty || 0}</td>
                                    <td>${item.unit || 0}</td>
                                    <td>${item.price || '-'}</td>
                                    <td>${item.currency || '-'}</td>
                                    <td>${item.note || '-'}</td>
                                </tr>
                            `);
                        });
                    } else {
                        $('#table_detail_investasi_items tbody').append('<tr><td colspan="8" class="text-center">Tidak ada item</td></tr>');
                    }
                } else {
                    // Hide items table for consulting and construction services
                    $('#table_detail_investasi_items').closest('table').hide();
                }

                $('#detail_investasi_rekanan').empty();
                if (data.rekanan && data.rekanan.length > 0) {
                    data.rekanan.forEach(function(rek) {
                        $('#detail_investasi_rekanan').append(`
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                ${rek.name || '-'}
                            </li>
                        `);
                    });
                } else {
                    $('#detail_investasi_rekanan').append(`
                        <li class="list-group-item text-muted text-center">Tidak ada rekanan</li>
                    `);
                }

                // Show procurement type specific details
                $('#detail_procurement_specific').empty();
                console.log('Jenis pengadaan:', data.jenis_pengadaan);
                if (data.jenis_pengadaan === 'jasa_konsultasi') {
                    var consultationHtml = `
                            <div class="card border-info">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0">Detail Jasa Konsultasi</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Nama Pekerjaan:</strong><br>
                                            <span class="text-muted">${data.nama_pekerjaan_konsultasi || '-'}</span>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Lokasi:</strong><br>
                                            <span class="text-muted">${data.lokasi_konsultasi || '-'}</span>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-12">
                                            <strong>Lingkup Pekerjaan:</strong><br>
                                            <span class="text-muted">${data.lingkup_pekerjaan_konsultasi || '-'}</span>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-6">
                                            <strong>Estimasi Biaya:</strong><br>
                                            <span class="text-muted">Rp ${data.estimasi_biaya_konsultasi ? parseInt(data.estimasi_biaya_konsultasi).toLocaleString('id-ID') : '-'}</span>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Durasi:</strong><br>
                                            <span class="text-muted">${data.durasi_konsultasi || '-'} ${data.satuan_durasi_konsultasi || 'hari'}</span>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-12">
                                            <strong>Justifikasi Kebutuhan:</strong><br>
                                            <span class="text-muted">${data.justifikasi_kebutuhan_konsultasi || '-'}</span>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-6">
                                            <strong>Dokumen TOR:</strong><br>
                                            ${data.dokumen_tor_konsultasi ? 
                                                `<a href="${base_url}uploads/procurement/${data.dokumen_tor_konsultasi}" target="_blank" class="btn btn-sm btn-primary">
                                                    <i class="fe-download"></i> Download TOR
                                                </a>` : 
                                                '<span class="text-muted">Tidak ada file</span>'
                                            }
                                            ${data.dokumen_tor_konsultasi_signed ? 
                                                `<br><span class="badge badge-success mt-1">
                                                    <i class="fe-check-circle"></i> Dokumen sudah ditandatangani
                                                </span>
                                                <br><a href="${base_url}uploads/procurement/${data.dokumen_tor_konsultasi_signed}" target="_blank" class="btn btn-sm btn-success mt-1">
                                                    <i class="fe-download"></i> Download TOR Signed
                                                </a>` : 
                                                (data.dokumen_tor_konsultasi ? '<br><span class="badge badge-warning mt-1"><i class="fe-clock"></i> Belum ditandatangani</span>' : '')
                                            }
                                            ${data.tor_signature_date ? 
                                                `<br><small class="text-muted">Ditandatangani: ${data.tor_signature_date}</small>` : 
                                                ''
                                            }
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        $('#detail_procurement_specific').html(consultationHtml);
                        $('#detail_procurement_specific').show().css({
                            'display': 'block !important',
                            'visibility': 'visible',
                            'opacity': '1',
                            'position': 'static',
                            'width': 'auto',
                            'height': 'auto'
                        });
                        
                        // Also ensure parent elements are visible
                        $('#detail_procurement_specific').parents().show();
                        
                        // Scroll to the element
                        $('#detail_procurement_specific')[0].scrollIntoView({behavior: 'smooth'});
                } else if (data.jenis_pengadaan === 'jasa_konstruksi' || data.jenis_pengadaan === 'jasa_kontruksi') {
                    console.log('Menampilkan detail jasa konstruksi');
                    console.log('Data konstruksi:', {
                        nama_pekerjaan: data.nama_pekerjaan_konstruksi,
                        lokasi: data.lokasi_konstruksi,
                        dokumen_tor: data.dokumen_tor_konstruksi
                    });
                    $('#detail_procurement_specific').html(`
                        <div class="card border-warning">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="mb-0">Detail Jasa Konstruksi</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Nama Pekerjaan:</strong><br>
                                        <span class="text-muted">${data.nama_pekerjaan_konstruksi || '-'}</span>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Lokasi:</strong><br>
                                        <span class="text-muted">${data.lokasi_konstruksi || '-'}</span>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <strong>Lingkup Pekerjaan:</strong><br>
                                        <span class="text-muted">${data.lingkup_pekerjaan_konstruksi || '-'}</span>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <strong>Estimasi Biaya:</strong><br>
                                        <span class="text-muted">Rp ${data.estimasi_biaya_konstruksi ? parseInt(data.estimasi_biaya_konstruksi).toLocaleString('id-ID') : '-'}</span>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Durasi:</strong><br>
                                        <span class="text-muted">${data.durasi_konstruksi || '-'} ${data.satuan_durasi_konstruksi || 'hari'}</span>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <strong>Justifikasi Kebutuhan:</strong><br>
                                        <span class="text-muted">${data.justifikasi_kebutuhan_konstruksi || '-'}</span>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <strong>Dokumen TOR:</strong><br>
                                        ${data.dokumen_tor_konstruksi ? 
                                            `<a href="${base_url}uploads/procurement/${data.dokumen_tor_konstruksi}" target="_blank" class="btn btn-sm btn-primary">
                                                <i class="fe-download"></i> Download TOR
                                            </a>` : 
                                            '<span class="text-muted">Tidak ada file</span>'
                                        }
                                        ${data.dokumen_tor_konstruksi_signed ? 
                                            `<br><span class="badge badge-success mt-1">
                                                <i class="fe-check-circle"></i> Dokumen sudah ditandatangani
                                            </span>
                                            <br><a href="${base_url}uploads/procurement/${data.dokumen_tor_konstruksi_signed}" target="_blank" class="btn btn-sm btn-success mt-1">
                                                <i class="fe-download"></i> Download TOR Signed
                                            </a>` : 
                                            (data.dokumen_tor_konstruksi ? '<br><span class="badge badge-warning mt-1"><i class="fe-clock"></i> Belum ditandatangani</span>' : '')
                                        }
                                        ${data.construction_tor_signature_date ? 
                                            `<br><small class="text-muted">Ditandatangani: ${data.construction_tor_signature_date}</small>` : 
                                            ''
                                        }
                                    </div>
                                </div>
                            </div>
                        </div>
                    `);
                    $('#detail_procurement_specific').show().css({
                        'display': 'block !important',
                        'visibility': 'visible',
                        'opacity': '1',
                        'position': 'static',
                        'width': 'auto',
                        'height': 'auto'
                    });
                    
                    // Also ensure parent elements are visible
                    $('#detail_procurement_specific').parents().show();
                    
                    // Scroll to the element
                    $('#detail_procurement_specific')[0].scrollIntoView({behavior: 'smooth'});
                } else {
                    console.log('Jenis pengadaan tidak dikenali atau kosong:', data.jenis_pengadaan);
                    $('#detail_procurement_specific').html('<div class="alert alert-info">Tidak ada detail khusus untuk jenis pengadaan ini.</div>');
                }
                
                isLoadingDetail = false;
            },
            error: function(xhr) {
                alert('Gagal memuat detail: ' + xhr.statusText);
                isLoadingDetail = false;
            }
        });
        }, 300); // 300ms delay
    }

    function add_pr_investasi() {
        save_method = 'add_upload_peldik';
        $('.card-title').text('Tambah Data Purchase Request').addClass('text-white');
        $('#add_pr_investasi').collapse('show');
    }

    function cancel_input_pr_investment() {
        $('#add_pr_investasi').collapse('hide');
    }

    function simpan_data_form_investasi_pr() {
        $('#btnSateInvestasiPR').text('saving...').attr('disabled', true);
        let formId = '#form_investasi_pr';
        var formData = new FormData($(formId)[0]);
        formData.append('type_investasi', 'investasi');
        formData.append('id_pengajuan_pembelian_investasi_keekonomian', $('[name="id_pengajuan_pembelian_investasi_keekonomian"]').val());

        $.ajax({
            url: base_url + "purchase_request/insert",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "JSON",
            success: function(data) {
                if (data.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message || "Data berhasil disimpan",
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        $('.modal_form_non_investasi').modal('hide');
                        $('#add_pr_investasi').collapse('hide');
                        $("#berkas_memo_investasi").val(null);
                        $("#berkas_memo_investasi_name").html('Choose file...');
                        $('#btnSateInvestasiPR').html('<i class="fe-save"></i> Save').attr('disabled', false);
                        
                        // Force reload table_list_investasi specifically
                        if (typeof table_list_investasi !== 'undefined' && table_list_investasi) {
                            console.log('Reloading table_list_investasi after data save');
                            table_list_investasi.ajax.reload(null, false);
                        }
                        reload_table();
                    });
                } else {
                    for (var i = 0; i < data.inputerror.length; i++) {
                        $('[name="' + data.inputerror[i] + '"]').parent().addClass('has-error');
                        $('[name="' + data.inputerror[i] + '"]').next().text(data.error_string[i]);
                    }
                    $('#btnSateInvestasiPR').html('<i class="fe-save"></i> Save').attr('disabled', false);
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat menyimpan data.');
                $('#btnSateInvestasiPR').html('<i class="fe-save"></i> Save').attr('disabled', false);
            }
        });
    }

    $('#berkas_memo_investasi').on('change', function() {
        //Untuk Munculkan nama File
        var fileName = $(this).val();
        $(this).next('#berkas_memo_investasi_name').html(fileName);
    });

    function show_approval_direktur($id) {
        $('#modal_approval_direktur').modal('show')
        $('[name="id_pengajuan_pembelian_investasi"]').val($id);
    }

    function handleApprovalChange() {
        const status = document.getElementById('approval_status_direktur').value;
        const pelimpahanSection = document.getElementById('section_pelimpahan');
        const catatanSection = document.getElementById('section_catatan');
        const uploadSection = document.getElementById('section_upload_file');

        if (status === 'disetujui') {
            pelimpahanSection.style.display = 'block';
            catatanSection.style.display = 'none';
            uploadSection.style.display = 'none'; // hide upload by default
        } else if (status === 'ditolak') {
            pelimpahanSection.style.display = 'none';
            catatanSection.style.display = 'block';
            uploadSection.style.display = 'none';
        } else {
            pelimpahanSection.style.display = 'none';
            catatanSection.style.display = 'none';
            uploadSection.style.display = 'none';
        }
    }

    function handlePelimpahanChange() {
        const pelimpahan = document.getElementById('pelimpahan').value;
        const uploadSection = document.getElementById('section_upload_file');

        if (pelimpahan === 'unit') {
            uploadSection.style.display = 'block';
        } else {
            uploadSection.style.display = 'none';
        }
    }

    function submit_approval_status_direktur() {
        let formId = '#form_approval_direktur';
        var formData = new FormData($(formId)[0]);

        $.ajax({
            url: base_url + "purchase_request_investasi/pelimpahan_wewenang",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "JSON",
            success: function(data) {
                if (data.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message || "Data berhasil disimpan",
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        $('.modal').modal('hide');
                        $(formId)[0].reset();
                        $(formId).find('input[type="file"]').val('');
                        $('#pelimpahan_group').hide();
                        $('#alasan_group').hide();
                        $('#upload_file_group').hide();
                        reload_table();
                    });
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat menyimpan data.');
                $('#btnSaveInvestasi').text('Save').attr('disabled', false);
            }
        });
    }

    // Global variable to store current PR ID
    var currentPrInvestasiId = null;

    // Function to show the modal instead of confirm()
    function showGenerateTenderModal(idEncrypted) {
        currentPrInvestasiId = idEncrypted;
        $('#generateTenderModal').modal('show');
    }

    // Legacy function for backward compatibility (if still called somewhere)
    function generateTenderFromInvestasi(idEncrypted) {
        showGenerateTenderModal(idEncrypted);
    }

    // Modal confirmation handler
    $(document).ready(function() {
        // Enable/disable button based on checkbox
        $('#agreeTerms').change(function() {
            $('#confirmGenerateTender').prop('disabled', !this.checked);
        });

        $('#confirmGenerateTender').click(function() {
            if (currentPrInvestasiId) {
                var $button = $(this);
                $button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Generating...');
                
                $.ajax({
                    url: base_url + 'Purchase_request_investasi/generate_tender_from_investasi',
                    type: 'POST',
                    data: {
                        id_pengajuan_pembelian_investasi: currentPrInvestasiId
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#generateTenderModal').modal('hide');
                        
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Public Tender Berhasil Dibuat!',
                                html: '<p>' + response.message + '</p>' +
                                      '<div class="alert alert-info mt-3">' +
                                      '<strong>Tender Number:</strong> ' + response.tender_number + '<br>' +
                                      '<strong>Submission Deadline:</strong> ' + response.submission_deadline +
                                      '</div>',
                                showConfirmButton: true,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                // Reload table to show updated status
                                if (typeof table_investasi !== 'undefined' && table_investasi) {
                                    table_investasi.ajax.reload(null, false);
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message || 'Terjadi kesalahan saat generate tender'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#generateTenderModal').modal('hide');
                        Swal.fire({
                            icon: 'error',
                            title: 'Kesalahan Sistem!',
                            text: 'Terjadi kesalahan saat menghubungi server: ' + error
                        });
                    },
                    complete: function() {
                        $button.prop('disabled', false).html('<i class="fa fa-bullhorn "></i> Generate Public Tender');
                        currentPrInvestasiId = null;
                    }
                });
            }
        });

        // Reset modal when closed
        $('#generateTenderModal').on('hidden.bs.modal', function() {
            currentPrInvestasiId = null;
            $('#confirmGenerateTender').html('<i class="fa fa-bullhorn"></i> Generate Public Tender');
            $('#agreeTerms').prop('checked', false);
            $('#confirmGenerateTender').prop('disabled', true);
        });
    });

    // Initialize Select2 for Pegawai dropdowns in Investasi Form
    function initSelect2PegawaiInvestasi() {
        // COMMENTED OUT - Changed to text input
        /*
        // Initialize Select2 for Pemohon Investasi
        $('.select2-pemohon-investasi').select2({
            dropdownParent: $('#modal_form_keekonomian'),
            placeholder: 'Ketik nama atau NIK pegawai...',
            allowClear: true,
            minimumInputLength: 0,
            ajax: {
                url: base_url + 'Pegawai/get_pegawai_like',
                type: 'POST',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        searchTermPegawai: params.term || ''
                    };
                },
                processResults: function(data) {
                    console.log('Pegawai API Response (Investasi):', data); // Debug log
                    if (data && Array.isArray(data)) {
                        return {
                            results: data
                        };
                    } else {
                        console.error('Invalid data format from Pegawai API:', data);
                        return {
                            results: []
                        };
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error (Investasi):', status, error, xhr.responseText);
                },
                cache: true
            }
        });

        // Initialize Select2 for Penyetuju Investasi
        $('.select2-penyetuju-investasi').select2({
            dropdownParent: $('#modal_form_keekonomian'),
            placeholder: 'Ketik nama atau NIK pegawai...',
            allowClear: true,
            minimumInputLength: 0,
            ajax: {
                url: base_url + 'Pegawai/get_pegawai_like',
                type: 'POST',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        searchTermPegawai: params.term || ''
                    };
                },
                processResults: function(data) {
                    console.log('Pegawai API Response (Investasi):', data); // Debug log
                    if (data && Array.isArray(data)) {
                        return {
                            results: data
                        };
                    } else {
                        console.error('Invalid data format from Pegawai API:', data);
                        return {
                            results: []
                        };
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error (Investasi):', status, error, xhr.responseText);
                },
                cache: true
            }
        });

        // Handle Pemohon selection change
        $('#pemohon_nama_investasi').on('select2:select', function(e) {
            var selectedData = e.params.data;
            var nik = selectedData.id;
            
            // Get pegawai details to fill jabatan
            $.ajax({
                url: base_url + 'Pegawai/get_pegawai',
                type: 'POST',
                data: { nik: nik },
                dataType: 'json',
                success: function(response) {
                    if (response && response.fungsi) {
                        $('#jabatan_pemohon_investasi').val(response.fungsi);
                    } else {
                        $('#jabatan_pemohon_investasi').val('');
                    }
                },
                error: function() {
                    $('#jabatan_pemohon_investasi').val('');
                }
            });
        });

        // Handle Penyetuju selection change
        $('#penyetuju_nama_investasi').on('select2:select', function(e) {
            var selectedData = e.params.data;
            var nik = selectedData.id;
            
            // Get pegawai details to fill jabatan
            $.ajax({
                url: base_url + 'Pegawai/get_pegawai',
                type: 'POST',
                data: { nik: nik },
                dataType: 'json',
                success: function(response) {
                    if (response && response.fungsi) {
                        $('#jabatan_penyetuju_investasi').val(response.fungsi);
                    } else {
                        $('#jabatan_penyetuju_investasi').val('');
                    }
                },
                error: function() {
                    $('#jabatan_penyetuju_investasi').val('');
                }
            });
        });

        // Clear jabatan when selection is cleared
        $('#pemohon_nama_investasi').on('select2:clear', function() {
            $('#jabatan_pemohon_investasi').val('');
        });

        $('#penyetuju_nama_investasi').on('select2:clear', function() {
            $('#jabatan_penyetuju_investasi').val('');
        });
        */
    }

    // COMMENTED OUT - No longer needed for text inputs
    /*
    // Initialize Select2 when keekonomian modal is shown
    $('#modal_form_keekonomian').on('shown.bs.modal', function() {
        initSelect2PegawaiInvestasi();
    });

    // Destroy Select2 when modal is hidden to prevent memory leaks
    $('#modal_form_keekonomian').on('hidden.bs.modal', function() {
        $('.select2-pemohon-investasi').select2('destroy');
        $('.select2-penyetuju-investasi').select2('destroy');
    });
    */

    // Handle Jenis Pengadaan change to show/hide specific fields for investment form
    function handleJenisPengadaanChangeInvestasi() {
        var jenisPengadaan = $('#jenis_pengadaan1').val();
        
        // Hide all procurement-specific fields first
        $('.procurement-fields-investasi').hide();
        
        // Remove required attributes from all procurement fields
        $('.procurement-fields-investasi input, .procurement-fields-investasi textarea, .procurement-fields-investasi select').each(function() {
            $(this).removeAttr('required');
        });
        
        // Show and set required attributes based on selected procurement type
        if (jenisPengadaan === 'barang') {
            // For Barang, just show the default form (Daftar Barang table)
            $('.barang-only-investasi').show(); // Show Daftar Barang table
            // No additional fields needed for Barang in investment form
            
        } else if (jenisPengadaan === 'jasa_konsultasi') {
            $('.jasa-konsultasi-fields-investasi').show();
            $('.barang-only-investasi').hide(); // Hide Daftar Barang table for consulting
            // Set required fields for Jasa Konsultasi
            $('input[name="nama_pekerjaan_konsultasi"]').attr('required', true);
            $('input[name="lokasi_konsultasi"]').attr('required', true);
            $('textarea[name="lingkup_pekerjaan_konsultasi"]').attr('required', true);
            $('input[name="estimasi_biaya_konsultasi"]').attr('required', true);
            $('input[name="durasi_konsultasi"]').attr('required', true);
            $('textarea[name="justifikasi_kebutuhan_konsultasi"]').attr('required', true);
            $('input[name="dokumen_tor_konsultasi"]').attr('required', true);
            
        } else if (jenisPengadaan === 'jasa_kontruksi') {
            $('.jasa-konstruksi-fields-investasi').show();
            $('.barang-only-investasi').hide(); // Hide Daftar Barang table for construction
            // Set required fields for Jasa Konstruksi
            $('input[name="nama_pekerjaan_konstruksi"]').attr('required', true);
            $('input[name="lokasi_konstruksi"]').attr('required', true);
            $('textarea[name="lingkup_pekerjaan_konstruksi"]').attr('required', true);
            $('input[name="estimasi_biaya_konstruksi"]').attr('required', true);
            $('input[name="durasi_konstruksi"]').attr('required', true);
            $('textarea[name="justifikasi_kebutuhan_konstruksi"]').attr('required', true);
            $('input[name="dokumen_teknis_konstruksi"]').attr('required', true);
        } else {
            // If no procurement type selected, hide Daftar Barang table
            $('.barang-only-investasi').hide();
        }
    }

    // Bind event handler to jenis_pengadaan dropdown for investment form
    $(document).on('change', '#jenis_pengadaan1', handleJenisPengadaanChangeInvestasi);

    // Initialize procurement type fields when investment modal is shown
    $('#modal_form_investasi').on('shown.bs.modal', function() {
        // Reset and handle initial procurement type selection
        setTimeout(function() {
            handleJenisPengadaanChangeInvestasi();
        }, 100);
    });

    // Handle custom file input to show selected file name for investment form
    $(document).on('change', '.custom-file-input', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });

    // Handle specific file inputs for investment form
    $(document).on('change', '#file_fsnbd', function() {
        var fileName = $(this).val().split('\\').pop();
        $('#file_fsnbd_name').html(fileName);
    });

    $(document).on('change', '#file_spesifikasi', function() {
        var fileName = $(this).val().split('\\').pop();
        $('#file_spesifikasi_name').html(fileName);
    });

    $(document).on('change', '#file_additional', function() {
        var fileName = $(this).val().split('\\').pop();
        $('#file_additional_name').html(fileName);
    });

    $(document).on('change', '#file_tanda_tangan', function() {
        var fileName = $(this).val().split('\\').pop();
        $('#file_tanda_tangan_name').html(fileName);
    });

    $(document).on('change', '#dokumen_tor_konsultasi', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });

    $(document).on('change', '#dokumen_teknis_konstruksi', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });

    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Function to reload tables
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
</script>

<!-- Enhanced Generate Public Tender Modal with Terms & Conditions -->
<div class="modal fade" id="generateTenderModal" tabindex="-1" role="dialog" aria-labelledby="generateTenderModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background: #0D4D8B; color: white;">
        <h5 class="modal-title text-white" id="generateTenderModalLabel">
          <i class="fa fa-bullhorn"></i> Generate Public Tender
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- Confirmation Section -->
        <div class="alert alert-info mb-4">
          <i class="fa fa-info-circle"></i>
          <strong>Konfirmasi Generate Public Tender</strong>
        </div>
        <p class="mb-3">Apakah Anda yakin ingin generate <strong>Public Tender</strong> dari PR Investasi ini?</p>
        
        <!-- Important Information -->
        <div class="alert alert-warning mb-4">
          <h6><i class="fa fa-exclamation-triangle"></i> Informasi Penting:</h6>
          <ul class="mb-0">
            <li>Public tender akan otomatis dibuat dan dipublikasi</li>
            <li>Deadline submission: <strong>30 hari</strong> dari sekarang</li>
            <li>Deadline evaluation: <strong>37 hari</strong> dari sekarang</li>
            <li>Tender akan langsung tersedia untuk vendor</li>
            <li class="text-danger"><strong>Vendor wajib menyiapkan: Technical Proposal, Financial Proposal, Company Profile, dan Supporting Documents</strong></li>
          </ul>
        </div>

        <!-- Terms and Conditions Section -->
        <div class="card border-primary">
          <div class="card-header bg-primary text-white">
            <h6 class="mb-0 text-white"><i class="fa fa-file-contract"></i> Syarat dan Ketentuan</h6>
          </div>
          <div class="card-body" style="max-height: 250px; overflow-y: auto;">
            <div class="terms-content">
              <h6 class="text-primary"><i class="fa fa-gavel"></i> 1. Persyaratan Umum</h6>
              <ul class="small">
                <li>Tender yang dibuat akan mengikuti regulasi procurement yang berlaku</li>
                <li>Seluruh vendor yang terdaftar dan terverifikasi dapat mengikuti tender ini</li>
                <li>Proses evaluasi akan dilakukan secara transparan dan objektif</li>
              </ul>

              <h6 class="text-primary"><i class="fa fa-clock"></i> 2. Timeline Tender</h6>
              <ul class="small">
                <li>Periode submission: 30 hari kalender dari publikasi</li>
                <li>Periode evaluasi: 7 hari kerja setelah deadline submission</li>
                <li>Pengumuman pemenang: maksimal 3 hari kerja setelah evaluasi selesai</li>
                <li>Tidak ada perpanjangan deadline kecuali dalam kondisi force majeure</li>
              </ul>

              <h6 class="text-primary"><i class="fa fa-users"></i> 3. Kewajiban Vendor</h6>
              <ul class="small">
                <li>Menyediakan proposal teknis dan finansial yang lengkap</li>
                <li>Memenuhi semua persyaratan teknis yang ditetapkan</li>
                <li>Menyertakan dokumen kualifikasi perusahaan yang valid</li>
                <li>Tidak melakukan praktik kolusi, korupsi, atau nepotisme</li>
                <li><strong>Wajib menyertakan dokumen pendukung berikut:</strong>
                  <ul style="list-style-type: disc; margin-left: 20px;">
                    <li><em>Technical Proposal</em> - Proposal teknis lengkap dengan metodologi</li>
                    <li><em>Financial Proposal</em> - Proposal finansial dengan rincian biaya</li>
                    <li><em>Company Profile</em> - Profil perusahaan terkini</li>
                    <li><em>Supporting Documents</em> - Dokumen pendukung lainnya (sertifikasi, referensi, dll)</li>
                  </ul>
                </li>
              </ul>

              <h6 class="text-primary"><i class="fa fa-balance-scale"></i> 4. Kriteria Evaluasi</h6>
              <ul class="small">
                <li>Proposal teknis: 60% (spesifikasi, metodologi, timeline)</li>
                <li>Proposal finansial: 25% (harga, value for money)</li>
                <li>Kualifikasi perusahaan: 15% (pengalaman, referensi, sertifikasi)</li>
                <li>Evaluasi dilakukan oleh tim ahli yang independen</li>
              </ul>

              <h6 class="text-primary"><i class="fa fa-shield-alt"></i> 5. Kerahasiaan dan Keamanan</h6>
              <ul class="small">
                <li>Seluruh informasi tender bersifat rahasia hingga pengumuman resmi</li>
                <li>Vendor dilarang berbagi informasi tender dengan pihak ketiga</li>
                <li>Pelanggaran kerahasiaan dapat mengakibatkan diskualifikasi</li>
              </ul>

              <h6 class="text-primary"><i class="fa fa-ban"></i> 6. Pembatalan Tender</h6>
              <ul class="small">
                <li>Perusahaan berhak membatalkan tender jika diperlukan</li>
                <li>Pembatalan akan dikomunikasikan kepada semua vendor peserta</li>
                <li>Tidak ada kompensasi untuk vendor jika tender dibatalkan</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Agreement Checkbox -->
        <div class="mt-3">
          <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="agreeTerms">
            <label class="custom-control-label" for="agreeTerms">
              <strong>Saya telah membaca dan menyetujui semua syarat dan ketentuan di atas</strong>
              <span class="text-danger">*</span>
            </label>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
          <i class="fa fa-times"></i> Batal
        </button>
        <button type="button" class="btn btn-success" id="confirmGenerateTender" disabled>
          <i class="fa fa-bullhorn"></i> Generate Public Tender
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Include Detail Investasi Modal -->
<?php $this->load->view('pengaju/purchase_request/detail_investasi'); ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> | E-Procurement System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .registration-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .registration-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .registration-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .form-section {
            padding: 30px;
        }
        .section-title {
            color: #667eea;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .file-upload-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        .file-upload-input {
            position: absolute;
            left: -9999px;
        }
        .file-upload-label {
            display: block;
            padding: 10px 15px;
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .file-upload-label:hover {
            background: #e9ecef;
            border-color: #667eea;
        }
    </style>
</head>
<body>
    <div class="registration-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8">
                    <div class="registration-card">
                        <div class="registration-header">
                            <h2><i class="fas fa-building"></i> Registrasi Vendor</h2>
                            <p class="mb-0">Daftarkan perusahaan Anda untuk mengikuti tender pengadaan</p>
                        </div>
                        
                        <form id="registrationForm" enctype="multipart/form-data">
                            <div class="form-section">
                                <!-- Informasi Perusahaan -->
                                <h4 class="section-title"><i class="fas fa-info-circle"></i> Informasi Perusahaan</h4>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="company_name" class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="company_name" name="company_name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="business_license" class="form-label">Nomor SIUP/NIB</label>
                                        <input type="text" class="form-control" id="business_license" name="business_license">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="npwp" class="form-label">NPWP</label>
                                        <input type="text" class="form-control" id="npwp" name="npwp" placeholder="00.000.000.0-000.000">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="website" class="form-label">Website</label>
                                        <input type="url" class="form-control" id="website" name="website" placeholder="https://www.example.com">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="address" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="company_size" class="form-label">Ukuran Perusahaan</label>
                                        <select class="form-select" id="company_size" name="company_size">
                                            <option value="">Pilih...</option>
                                            <option value="small">Kecil (< 50 karyawan)</option>
                                            <option value="medium">Menengah (50-250 karyawan)</option>
                                            <option value="large">Besar (> 250 karyawan)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="experience_years" class="form-label">Pengalaman (Tahun)</label>
                                        <input type="number" class="form-control" id="experience_years" name="experience_years" min="0">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="business_category" class="form-label">Kategori Bisnis <span class="text-danger">*</span></label>
                                        <div class="mt-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="business_category[]" value="barang" id="cat_barang">
                                                <label class="form-check-label" for="cat_barang">Barang</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="business_category[]" value="jasa_konsultasi" id="cat_jasa_konsultasi">
                                                <label class="form-check-label" for="cat_jasa_konsultasi">Jasa Konsultasi</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="business_category[]" value="jasa_kontruksi" id="cat_jasa_kontruksi">
                                                <label class="form-check-label" for="cat_jasa_kontruksi">Jasa Konstruksi</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="form-section">
                                <!-- Informasi Kontak -->
                                <h4 class="section-title"><i class="fas fa-address-book"></i> Informasi Kontak</h4>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="contact_person" class="form-label">Nama Contact Person <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="contact_person" name="contact_person" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="form-section">
                                <!-- Upload Dokumen -->
                                <h4 class="section-title"><i class="fas fa-file-upload"></i> Upload Dokumen</h4>
                                <p class="text-muted">Upload dokumen pendukung (format: PDF, DOC, DOCX, JPG, PNG. Max: 5MB)</p>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">SIUP/NIB</label>
                                        <div class="file-upload-wrapper">
                                            <input type="file" class="file-upload-input" id="siup_file" name="siup_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                            <label for="siup_file" class="file-upload-label">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <span class="file-upload-text">Pilih file SIUP/NIB</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">NPWP</label>
                                        <div class="file-upload-wrapper">
                                            <input type="file" class="file-upload-input" id="npwp_file" name="npwp_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                            <label for="npwp_file" class="file-upload-label">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <span class="file-upload-text">Pilih file NPWP</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Akta Pendirian</label>
                                        <div class="file-upload-wrapper">
                                            <input type="file" class="file-upload-input" id="akta_file" name="akta_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                            <label for="akta_file" class="file-upload-label">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <span class="file-upload-text">Pilih file Akta Pendirian</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Portfolio/Company Profile</label>
                                        <div class="file-upload-wrapper">
                                            <input type="file" class="file-upload-input" id="portfolio_file" name="portfolio_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                            <label for="portfolio_file" class="file-upload-label">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <span class="file-upload-text">Pilih file Portfolio</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="form-section">
                                <!-- Terms & Conditions -->
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="terms_agreement" name="terms_agreement" required>
                                    <label class="form-check-label" for="terms_agreement">
                                        Saya menyetujui <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">syarat dan ketentuan</a> yang berlaku <span class="text-danger">*</span>
                                    </label>
                                </div>
                                
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary btn-register">
                                        <i class="fas fa-paper-plane"></i> Daftar Sekarang
                                    </button>
                                    <div class="mt-3">
                                        <p class="text-muted">Sudah punya akun? <a href="<?= base_url('auth/login') ?>">Login di sini</a></p>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Terms & Conditions Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Syarat dan Ketentuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Persyaratan Umum</h6>
                    <p>Vendor yang mendaftar harus memiliki legalitas usaha yang sah dan dalam kondisi aktif.</p>
                    
                    <h6>2. Dokumen yang Diperlukan</h6>
                    <ul>
                        <li>SIUP/NIB yang masih berlaku</li>
                        <li>NPWP Badan Usaha</li>
                        <li>Akta Pendirian dan perubahannya</li>
                        <li>Portfolio atau Company Profile</li>
                    </ul>
                    
                    <h6>3. Proses Verifikasi</h6>
                    <p>Setiap vendor yang mendaftar akan melalui proses verifikasi oleh tim procurement. Proses ini dapat memakan waktu 3-7 hari kerja.</p>
                    
                    <h6>4. Kewajiban Vendor</h6>
                    <ul>
                        <li>Memberikan informasi yang akurat dan terkini</li>
                        <li>Mengikuti prosedur tender yang ditetapkan</li>
                        <li>Menjaga kerahasiaan informasi tender</li>
                        <li>Melaksanakan kontrak sesuai kesepakatan</li>
                    </ul>
                    
                    <h6>5. Sanksi</h6>
                    <p>Vendor yang melanggar ketentuan dapat dikenakan sanksi berupa peringatan, blacklist, atau pembatalan kontrak.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-check-circle"></i> Registrasi Berhasil</h5>
                </div>
                <div class="modal-body text-center">
                    <i class="fas fa-check-circle text-success" style="font-size: 64px;"></i>
                    <h4 class="mt-3">Terima Kasih!</h4>
                    <p>Registrasi Anda telah berhasil dikirim. Tim kami akan melakukan verifikasi dalam 3-7 hari kerja.</p>
                    <p>Anda akan mendapat notifikasi melalui email setelah proses verifikasi selesai.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <a href="<?= base_url('auth/login') ?>" class="btn btn-primary">Login Sekarang</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Spinner - DENGAN ID YANG BERBEDA -->
    <div class="modal fade" id="loadingModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 mb-0">Sedang memproses registrasi...</p>
                    <small class="text-muted">Mohon tunggu, jangan tutup halaman ini.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // File upload label update
            $('.file-upload-input').change(function() {
                const fileName = this.files[0] ? this.files[0].name : 'Pilih file';
                $(this).siblings('.file-upload-label').find('.file-upload-text').text(fileName);
            });

            // Password confirmation validation
            $('#confirm_password').on('keyup', function() {
                const password = $('#password').val();
                const confirmPassword = $(this).val();
                
                if (password !== confirmPassword) {
                    $(this).addClass('is-invalid');
                    if (!$(this).siblings('.invalid-feedback').length) {
                        $(this).after('<div class="invalid-feedback">Password tidak sama</div>');
                    }
                } else {
                    $(this).removeClass('is-invalid').addClass('is-valid');
                    $(this).siblings('.invalid-feedback').remove();
                }
            });

            // Form submission
            $('#registrationForm').on('submit', function(e) {
                e.preventDefault();
                
                // Validate business category
                if ($('input[name="business_category[]"]:checked').length === 0) {
                    alert('Pilih minimal satu kategori bisnis');
                    return;
                }

                // Show loading modal
                $('#loadingModal').modal('show');

                // Create FormData object
                const formData = new FormData(this);

                // AJAX request dengan better error handling
                $.ajax({
                    url: '<?= base_url("vendors/process_registration") ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    timeout: 30000, // 30 second timeout
                    success: function(response) {
                        console.log('Server response:', response); // Debug log
                        
                        if (response && response.status === 'success') {
                            // FORCE CLOSE loading modal dengan multiple methods
                            $('#loadingModal').modal('hide');
                            
                            // Wait untuk modal close, then force cleanup
                            setTimeout(function() {
                                // Remove modal completely dari DOM visibility
                                $('#loadingModal').removeClass('show').attr('aria-hidden', 'true');
                                $('.modal-backdrop').remove();
                                $('body').removeClass('modal-open').css('padding-right', '');
                                
                                // Reset form
                                $('#registrationForm')[0].reset();
                                $('.file-upload-text').text('Pilih file');
                                
                                // Update success modal content SEBELUM show
                                if (response.user_id) {
                                    $('#generated-user-id').text(response.user_id);
                                }
                                
                                // Show success modal dengan method yang berbeda
                                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                                successModal.show();
                                
                            }, 300);
                            
                        } else {
                            // Hide loading modal for error case
                            $('#loadingModal').modal('hide');
                            setTimeout(function() {
                                $('.modal-backdrop').remove();
                                $('body').removeClass('modal-open').css('padding-right', '');
                                alert('Error: ' + (response.message || 'Unknown error'));
                            }, 300);
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#loadingModal').modal('hide');
                        
                        console.error('AJAX Error Details:');
                        console.error('Status:', status);
                        console.error('Error:', error);
                        console.error('Response Text:', xhr.responseText);
                        console.error('Status Code:', xhr.status);
                        
                        let errorMessage = 'Terjadi kesalahan sistem.';
                        
                        if (xhr.status === 0) {
                            errorMessage = 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.';
                        } else if (xhr.status === 404) {
                            errorMessage = 'Halaman tidak ditemukan (404). Periksa URL controller.';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Error server (500). Periksa log server untuk detail.';
                        } else if (status === 'timeout') {
                            errorMessage = 'Request timeout. Coba lagi dalam beberapa saat.';
                        } else if (xhr.responseText) {
                            try {
                                const response = JSON.parse(xhr.responseText);
                                errorMessage = response.message || errorMessage;
                            } catch (e) {
                                errorMessage = 'Server response tidak valid: ' + xhr.responseText.substring(0, 100);
                            }
                        }
                        
                        alert('Error: ' + errorMessage);
                    }
                });
            });

            // NPWP formatting
            $('#npwp').on('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.length >= 15) {
                    value = value.substring(0, 15);
                    value = value.replace(/(\d{2})(\d{3})(\d{3})(\d{1})(\d{3})(\d{3})/, '$1.$2.$3.$4-$5.$6');
                }
                this.value = value;
            });

            // Phone number formatting
            $('#phone').on('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.startsWith('0')) {
                    value = '+62' + value.substring(1);
                }
                this.value = value;
            });
        });
    </script>
</body>
</html>

<?php $this->load->view('templates/includes/footer') ?>
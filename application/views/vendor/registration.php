<!DOCTYPE html>
<html lang="en">
<?php $this->load->view('templates/includes/header') ?>

<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row justify-content-center" style="min-height: 100vh; align-items: center; background-color: #f8f9fa;">
                <div class="col-md-10 col-lg-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0"><i class="fe-building mr-2"></i> Registrasi Vendor</h4>
                            <p class="mb-0 mt-1">Daftarkan perusahaan Anda untuk mengikuti tender pengadaan</p>
                        </div>
                        <div class="card-body">
                            <form id="registrationForm" enctype="multipart/form-data">
                                <!-- Informasi Perusahaan -->
                                <div class="mb-4">
                                    <h5 class="text-primary border-bottom pb-2"><i class="fe-info mr-2"></i> Informasi Perusahaan</h5>
                                    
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
                                            <select class="form-control" id="company_size" name="company_size">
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
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" name="business_category[]" value="barang" id="cat_barang">
                                                    <label class="custom-control-label" for="cat_barang">Barang</label>
                                                </div>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" name="business_category[]" value="jasa_konsultasi" id="cat_jasa_konsultasi">
                                                    <label class="custom-control-label" for="cat_jasa_konsultasi">Jasa Konsultasi</label>
                                                </div>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" name="business_category[]" value="jasa_kontruksi" id="cat_jasa_kontruksi">
                                                    <label class="custom-control-label" for="cat_jasa_kontruksi">Jasa Konstruksi</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <hr>
                                
                                <!-- Informasi Kontak -->
                                <div class="mb-4">
                                    <h5 class="text-primary border-bottom pb-2"><i class="fe-users mr-2"></i> Informasi Kontak</h5>
                                    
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
                                
                                <!-- Upload Dokumen -->
                                <div class="mb-4">
                                    <h5 class="text-primary border-bottom pb-2"><i class="fe-file-plus mr-2"></i> Upload Dokumen</h5>
                                    <p class="text-muted">Upload dokumen pendukung (format: PDF, DOC, DOCX, JPG, PNG. Max: 5MB)</p>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">SIUP/NIB</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="siup_file" name="siup_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                <label class="custom-file-label" for="siup_file">Pilih file SIUP/NIB</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">NPWP</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="npwp_file" name="npwp_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                <label class="custom-file-label" for="npwp_file">Pilih file NPWP</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Akta Pendirian</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="akta_file" name="akta_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                <label class="custom-file-label" for="akta_file">Pilih file Akta Pendirian</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Portfolio/Company Profile</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="portfolio_file" name="portfolio_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                <label class="custom-file-label" for="portfolio_file">Pilih file Portfolio</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <hr>
                                
                                <!-- Terms & Conditions -->
                                <div class="mb-4">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="terms_agreement" name="terms_agreement" required>
                                        <label class="custom-control-label" for="terms_agreement">
                                            Saya menyetujui <a href="#" data-toggle="modal" data-target="#termsModal">syarat dan ketentuan</a> yang berlaku <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary btn-lg waves-effect waves-light">
                                        <i class="fe-send mr-2"></i> Daftar Sekarang
                                    </button>
                                    <div class="mt-3">
                                        <p class="text-muted">Sudah punya akun? <a href="<?= base_url('auth/login') ?>">Login di sini</a></p>
                                    </div>
                                </div>
                            </form>
                        </div>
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
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fe-check-circle"></i> Registrasi Berhasil</h5>
                </div>
                <div class="modal-body text-center">
                    <i class="fe-check-circle text-success" style="font-size: 64px;"></i>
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

    <!-- Loading Spinner -->
    <div class="modal fade" id="loadingModal" tabindex="-1" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-3 mb-0">Sedang memproses registrasi...</p>
                    <small class="text-muted">Mohon tunggu, jangan tutup halaman ini.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="<?= base_url('templates/') ?>assets/js/jquery.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="<?= base_url('templates/') ?>assets/js/bootstrap.bundle.min.js"></script>
    <!-- App js -->
    <script src="<?= base_url('templates/') ?>assets/js/app.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // File upload label update
            $('.custom-file-input').change(function() {
                const fileName = this.files[0] ? this.files[0].name : 'Pilih file';
                $(this).siblings('.custom-file-label').text(fileName);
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
                                $('.custom-file-label').text('Pilih file');
                                
                                // Update success modal content SEBELUM show
                                if (response.user_id) {
                                    $('#generated-user-id').text(response.user_id);
                                }
                                
                                // Show success modal
                                $('#successModal').modal('show');
                                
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

<?php $this->load->view('templates/includes/footer') ?>
</body>
</html>
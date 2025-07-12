<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Vendor - Portal Tender Publik</title>
    
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?= base_url('templates/') ?>assets/images/favicon.ico">

    <!-- App css -->
    <link href="<?= base_url('templates/') ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('templates/') ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('templates/') ?>assets/css/app.min.css" rel="stylesheet" type="text/css" />
    
    <!-- FontAwesome for modern icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #0D4D8B;
            --primary-dark: #094069;
            --primary-light: #8FC640;
            --secondary-color: #2D2926;
            --accent-color: #8FC640;
            --success-color: #8FC640;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #2D2926;
            --light-color: #f8fafc;
            --border-radius: 12px;
            --box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --box-shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            background: #0D4D8B;
            min-height: 100vh;
        }

        /* Background Pattern */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="%230D4D8B" opacity="0.1"/><circle cx="80" cy="80" r="1" fill="%230D4D8B" opacity="0.1"/><circle cx="40" cy="60" r="1" fill="%230D4D8B" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
            z-index: 1;
        }

        /* Main Container */
        .registration-container {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }


        /* Header */
        .registration-header {
            background: white;
            color: #2D2926;
            padding: 2rem;
            text-align: center;
            position: relative;
        }

        .registration-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 2rem;
            right: 2rem;
            height: 2px;
            background: #0D4D8B;
        }

        .registration-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="%230D4D8B" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
            pointer-events: none;
        }

        .registration-header .content {
            position: relative;
            z-index: 2;
        }

        .registration-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #2D2926;
        }

        .registration-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 0;
            color: #2D2926;
        }

        /* Progress Steps */
        .progress-steps {
            display: flex;
            justify-content: center;
            margin-top: 1.5rem;
            gap: 1rem;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(45, 41, 38, 0.1);
            border-radius: 20px;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            color: #2D2926;
        }

        .step.active {
            background: rgba(45, 41, 38, 0.2);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            font-weight: 600;
        }

        /* Form Body */
        .registration-body {
            padding: 2rem;
        }


        /* Registration Card */
        .registration-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow-lg);
            overflow: hidden;
            margin: 2rem auto;
            max-width: 900px;
            width: 100%;
        }

        /* Section Headers */
        .section-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid rgba(45, 41, 38, 0.2);
        }

        .section-icon {
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2D2926;
            margin: 0;
        }

        /* Form Controls */
        .form-group-modern {
            margin-bottom: 1.5rem;
        }

        .form-label-modern {
            font-weight: 500;
            color: #2D2926;
            margin-bottom: 0.5rem;
            display: block;
            font-size: 0.875rem;
        }

        .form-control-modern {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            font-weight: 400;
            background-color: white;
            width: 100%;
            font-size: 0.875rem;
        }

        .form-control-modern:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(13, 77, 139, 0.1);
            outline: none;
        }

        .form-control-modern.is-invalid {
            border-color: var(--danger-color);
        }

        .form-control-modern.is-valid {
            border-color: var(--success-color);
        }

        /* Required Field Indicator */
        .required::after {
            content: '*';
            color: var(--danger-color);
            margin-left: 0.25rem;
        }

        /* File Upload */
        .file-upload-modern {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-upload-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-upload-label {
            display: block;
            padding: 0.75rem 1rem;
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            text-align: center;
            background: #f9fafb;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-upload-label:hover {
            border-color: var(--primary-color);
            background: rgba(13, 77, 139, 0.05);
        }

        .file-upload-label.has-file {
            border-color: var(--success-color);
            background: rgba(143, 198, 64, 0.05);
            border-style: solid;
        }

        .file-upload-icon {
            font-size: 1.5rem;
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }

        .file-upload-text {
            font-size: 0.875rem;
            color: var(--secondary-color);
        }

        .file-upload-filename {
            font-weight: 500;
            color: var(--success-color);
        }

        /* Checkboxes */
        .checkbox-modern {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .checkbox-input {
            width: 18px;
            height: 18px;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            background: white;
            cursor: pointer;
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        .checkbox-input:checked {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .checkbox-input.is-invalid {
            border-color: var(--danger-color);
            box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.1);
        }

        .checkbox-label {
            font-size: 0.875rem;
            color: #2D2926;
            cursor: pointer;
            line-height: 1.4;
        }

        /* Buttons */
        .btn-modern {
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            cursor: pointer;
            font-size: 0.875rem;
        }

        .btn-primary-modern {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary-modern:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(13, 77, 139, 0.3);
            color: white;
        }

        .btn-outline-modern {
            background: transparent;
            border: 2px solid #e2e8f0;
            color: var(--secondary-color);
        }

        .btn-outline-modern:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background: rgba(13, 77, 139, 0.05);
        }

        .btn-lg-modern {
            padding: 1rem 2.5rem;
            font-size: 1rem;
        }

        /* Submit Section */
        .submit-section {
            text-align: center;
            padding: 2rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        /* Grid System */
        .grid-modern {
            display: grid;
            gap: 1.5rem;
        }

        .grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .grid-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        /* Modal Enhancements */
        .modal-modern .modal-content {
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow-lg);
            border: none;
        }

        .modal-modern .modal-header {
            background: var(--primary-color);
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .modal-success .modal-header {
            background: var(--success-color);
        }

        .modal-modern .modal-body {
            padding: 2rem;
        }

        /* Loading Animation */
        .loading-spinner {
            display: inline-block;
            width: 24px;
            height: 24px;
            border: 3px solid rgba(13, 77, 139, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary-color);
            animation: spin 1s ease-in-out infinite;
        }
        
        .loading-spinner.large {
            width: 40px;
            height: 40px;
            border-width: 4px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Success Icon Animation */
        .success-icon {
            font-size: 4rem;
            color: var(--success-color);
            animation: bounceIn 0.8s ease;
        }

        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .registration-container {
                padding: 1rem;
            }
            
            .registration-header {
                padding: 1.5rem;
            }
            
            .registration-title {
                font-size: 1.5rem;
            }
            
            .registration-body {
                padding: 1.5rem;
            }
            
            .grid-2,
            .grid-3 {
                grid-template-columns: 1fr;
            }
            
            .progress-steps {
                flex-direction: column;
                align-items: center;
            }
        }

        /* Back to Portal Link */
        .back-link {
            position: fixed;
            top: 2rem;
            left: 2rem;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .back-link:hover {
            background: white;
            color: var(--primary-dark);
            transform: translateY(-1px);
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .back-link {
                position: static;
                display: inline-block;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Back to Portal Link -->
    <a href="<?= base_url('tender') ?>" class="back-link">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Portal
    </a>

    <div class="registration-container">
        <div class="container">
            <div class="registration-card">
                <!-- Header -->
                <div class="registration-header">
                    <div class="content">
                        <h1 class="registration-title">
                            <i class="fas fa-building mr-3"></i>
                            Registrasi Vendor
                        </h1>
                        <p class="registration-subtitle">
                            Bergabunglah dengan ekosistem procurement digital yang transparan dan terpercaya
                        </p>
                        
                        <!-- Progress Steps -->
                        <div class="progress-steps">
                            <div class="step active">
                                <i class="fas fa-user-plus"></i>
                                <span>Registrasi</span>
                            </div>
                            <div class="step">
                                <i class="fas fa-check-circle"></i>
                                <span>Verifikasi</span>
                            </div>
                            <div class="step">
                                <i class="fas fa-handshake"></i>
                                <span>Mulai Tender</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Body -->
                <div class="registration-body">
                    <form id="registrationForm" enctype="multipart/form-data">
                        <!-- Company Information -->
                        <section class="mb-5">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <h3 class="section-title">Informasi Perusahaan</h3>
                            </div>
                            
                            <div class="grid-modern grid-2">
                                <div class="form-group-modern">
                                    <label class="form-label-modern required">Nama Perusahaan</label>
                                    <input type="text" class="form-control-modern" id="company_name" name="company_name" required>
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Nomor SIUP/NIB</label>
                                    <input type="text" class="form-control-modern" id="business_license" name="business_license">
                                </div>
                            </div>
                            
                            <div class="grid-modern grid-2">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">NPWP</label>
                                    <input type="text" class="form-control-modern" id="npwp" name="npwp" placeholder="00.000.000.0-000.000">
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Website</label>
                                    <input type="url" class="form-control-modern" id="website" name="website" placeholder="https://www.example.com">
                                </div>
                            </div>
                            
                            <div class="form-group-modern">
                                <label class="form-label-modern required">Alamat Lengkap</label>
                                <textarea class="form-control-modern" id="address" name="address" rows="3" required></textarea>
                            </div>
                            
                            <div class="grid-modern grid-3">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Ukuran Perusahaan</label>
                                    <select class="form-control-modern" id="company_size" name="company_size">
                                        <option value="">Pilih ukuran...</option>
                                        <option value="small">Kecil (< 50 karyawan)</option>
                                        <option value="medium">Menengah (50-250 karyawan)</option>
                                        <option value="large">Besar (> 250 karyawan)</option>
                                    </select>
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Pengalaman (Tahun)</label>
                                    <input type="number" class="form-control-modern" id="experience_years" name="experience_years" min="0">
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern required">Kategori Bisnis</label>
                                    <div class="mt-2">
                                        <div class="checkbox-modern">
                                            <input type="checkbox" class="checkbox-input" name="business_category[]" value="barang" id="cat_barang">
                                            <label class="checkbox-label" for="cat_barang">Barang</label>
                                        </div>
                                        <div class="checkbox-modern">
                                            <input type="checkbox" class="checkbox-input" name="business_category[]" value="jasa_konsultasi" id="cat_jasa_konsultasi">
                                            <label class="checkbox-label" for="cat_jasa_konsultasi">Jasa Konsultasi</label>
                                        </div>
                                        <div class="checkbox-modern">
                                            <input type="checkbox" class="checkbox-input" name="business_category[]" value="jasa_kontruksi" id="cat_jasa_kontruksi">
                                            <label class="checkbox-label" for="cat_jasa_kontruksi">Jasa Konstruksi</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Contact Information -->
                        <section class="mb-5">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="fas fa-address-book"></i>
                                </div>
                                <h3 class="section-title">Informasi Kontak</h3>
                            </div>
                            
                            <div class="grid-modern grid-2">
                                <div class="form-group-modern">
                                    <label class="form-label-modern required">Nama Contact Person</label>
                                    <input type="text" class="form-control-modern" id="contact_person" name="contact_person" required>
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern required">Nomor Telepon</label>
                                    <input type="tel" class="form-control-modern" id="phone" name="phone" required>
                                </div>
                            </div>
                            
                            <div class="grid-modern grid-2">
                                <div class="form-group-modern">
                                    <label class="form-label-modern required">Email</label>
                                    <input type="email" class="form-control-modern" id="email" name="email" required>
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern required">Password</label>
                                    <input type="password" class="form-control-modern" id="password" name="password" required>
                                </div>
                            </div>
                            
                            <div class="form-group-modern">
                                <label class="form-label-modern required">Konfirmasi Password</label>
                                <input type="password" class="form-control-modern" id="confirm_password" name="confirm_password" required>
                            </div>
                        </section>

                        <!-- Document Upload -->
                        <section class="mb-5">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="fas fa-file-upload"></i>
                                </div>
                                <h3 class="section-title">Upload Dokumen</h3>
                            </div>
                            <p class="text-muted mb-4">Upload dokumen pendukung (format: PDF, DOC, DOCX, JPG, PNG. Max: 5MB)</p>
                            
                            <div class="grid-modern grid-2">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">SIUP/NIB</label>
                                    <div class="file-upload-modern">
                                        <input type="file" class="file-upload-input" id="siup_file" name="siup_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        <label class="file-upload-label" for="siup_file">
                                            <div class="file-upload-icon">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                            </div>
                                            <div class="file-upload-text">
                                                Klik untuk upload SIUP/NIB
                                                <br><small>PDF, DOC, DOCX, JPG, PNG (Max 5MB)</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern">NPWP</label>
                                    <div class="file-upload-modern">
                                        <input type="file" class="file-upload-input" id="npwp_file" name="npwp_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        <label class="file-upload-label" for="npwp_file">
                                            <div class="file-upload-icon">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                            </div>
                                            <div class="file-upload-text">
                                                Klik untuk upload NPWP
                                                <br><small>PDF, DOC, DOCX, JPG, PNG (Max 5MB)</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="grid-modern grid-2">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Akta Pendirian</label>
                                    <div class="file-upload-modern">
                                        <input type="file" class="file-upload-input" id="akta_file" name="akta_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        <label class="file-upload-label" for="akta_file">
                                            <div class="file-upload-icon">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                            </div>
                                            <div class="file-upload-text">
                                                Klik untuk upload Akta Pendirian
                                                <br><small>PDF, DOC, DOCX, JPG, PNG (Max 5MB)</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Portfolio/Company Profile</label>
                                    <div class="file-upload-modern">
                                        <input type="file" class="file-upload-input" id="portfolio_file" name="portfolio_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        <label class="file-upload-label" for="portfolio_file">
                                            <div class="file-upload-icon">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                            </div>
                                            <div class="file-upload-text">
                                                Klik untuk upload Portfolio
                                                <br><small>PDF, DOC, DOCX, JPG, PNG (Max 5MB)</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Terms Agreement -->
                        <section class="mb-4">
                            <div class="checkbox-modern">
                                <input type="checkbox" class="checkbox-input" id="terms_agreement" name="terms_agreement" required>
                                <label class="checkbox-label" for="terms_agreement">
                                    Saya menyetujui <a href="#" data-toggle="modal" data-target="#termsModal" class="text-primary">syarat dan ketentuan</a> yang berlaku <span class="text-danger">*</span>
                                </label>
                            </div>
                        </section>
                    </form>
                </div>

                <!-- Submit Section -->
                <div class="submit-section">
                    <button type="submit" form="registrationForm" class="btn-modern btn-primary-modern btn-lg-modern">
                        <i class="fas fa-paper-plane"></i>
                        Daftar Sekarang
                    </button>
                    <div class="mt-3">
                        <p class="text-muted">
                            Sudah punya akun? 
                            <a href="<?= base_url('auth/login') ?>" class="text-primary font-weight-500">Login di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Terms & Conditions Modal -->
    <div class="modal fade modal-modern" id="termsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-file-contract mr-2"></i>
                        Syarat dan Ketentuan
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h6 class="text-primary"><i class="fas fa-clipboard-check mr-2"></i>1. Persyaratan Umum</h6>
                    <p>Vendor yang mendaftar harus memiliki legalitas usaha yang sah dan dalam kondisi aktif.</p>
                    
                    <h6 class="text-primary"><i class="fas fa-folder-open mr-2"></i>2. Dokumen yang Diperlukan</h6>
                    <ul>
                        <li>SIUP/NIB yang masih berlaku</li>
                        <li>NPWP Badan Usaha</li>
                        <li>Akta Pendirian dan perubahannya</li>
                        <li>Portfolio atau Company Profile</li>
                    </ul>
                    
                    <h6 class="text-primary"><i class="fas fa-user-check mr-2"></i>3. Proses Verifikasi</h6>
                    <p>Setiap vendor yang mendaftar akan melalui proses verifikasi oleh tim procurement. Proses ini dapat memakan waktu 3-7 hari kerja.</p>
                    
                    <h6 class="text-primary"><i class="fas fa-handshake mr-2"></i>4. Kewajiban Vendor</h6>
                    <ul>
                        <li>Memberikan informasi yang akurat dan terkini</li>
                        <li>Mengikuti prosedur tender yang ditetapkan</li>
                        <li>Menjaga kerahasiaan informasi tender</li>
                        <li>Melaksanakan kontrak sesuai kesepakatan</li>
                    </ul>
                    
                    <h6 class="text-primary"><i class="fas fa-exclamation-triangle mr-2"></i>5. Sanksi</h6>
                    <p>Vendor yang melanggar ketentuan dapat dikenakan sanksi berupa peringatan, blacklist, atau pembatalan kontrak.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modern btn-outline-modern" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade modal-modern modal-success" id="successModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-check-circle mr-2"></i>
                        Registrasi Berhasil
                    </h5>
                </div>
                <div class="modal-body text-center">
                    <div class="success-icon mb-3">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h4 class="mb-3">Selamat! Registrasi Berhasil</h4>
                    <p class="mb-3">Registrasi Anda telah berhasil dikirim. Tim kami akan melakukan verifikasi dalam 3-7 hari kerja.</p>
                    <p class="text-muted">Anda akan mendapat notifikasi melalui email setelah proses verifikasi selesai.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <a href="<?= base_url('auth') ?>" class="btn-modern btn-primary-modern">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Login Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Modal -->
    <div class="modal fade modal-modern" id="loadingModal" tabindex="-1" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center py-4">
                    <div class="loading-spinner mb-3"></div>
                    <h5 class="mb-2">Memproses Registrasi</h5>
                    <p class="text-muted mb-0">Mohon tunggu, jangan tutup halaman ini.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Local scripts (fallback) -->
    <script>
        // Test if jQuery loaded from CDN
        if (typeof jQuery === 'undefined') {
            document.write('<script src="<?= base_url("templates/") ?>assets/js/jquery.min.js"><\/script>');
        }
    </script>
    <script>
        // Test if Bootstrap loaded from CDN
        if (typeof bootstrap === 'undefined') {
            document.write('<script src="<?= base_url("templates/") ?>assets/js/bootstrap.bundle.min.js"><\/script>');
        }
    </script>
    
    <!-- App js -->
    <script src="<?= base_url('templates/') ?>assets/js/app.min.js"></script>
    
    <script>
        // Ensure DOM is ready and jQuery is available
        (function() {
            function initializeForm() {
                console.log('Initializing form...');
                
                // Test if jQuery is available
                if (typeof $ === 'undefined' || typeof jQuery === 'undefined') {
                    console.error('jQuery is not loaded!');
                    setTimeout(initializeForm, 100);
                    return;
                }
                
                $(document).ready(function() {
                    console.log('jQuery ready, initializing components...');
                    
                    // File upload handling
                    $('.file-upload-input').on('change', function() {
                        console.log('File upload changed:', this.files[0]);
                        var file = this.files[0];
                        var label = $(this).siblings('.file-upload-label');
                        
                        if (file) {
                            label.addClass('has-file');
                            label.find('.file-upload-text').html(
                                '<div class="file-upload-filename">' + file.name + '</div>' +
                                '<small>File berhasil dipilih</small>'
                            );
                            label.find('.file-upload-icon').html('<i class="fas fa-check-circle"></i>');
                        } else {
                            label.removeClass('has-file');
                            var fieldName = $(this).attr('name').replace('_file', '').toUpperCase();
                            label.find('.file-upload-text').html(
                                'Klik untuk upload ' + fieldName +
                                '<br><small>PDF, DOC, DOCX, JPG, PNG (Max 5MB)</small>'
                            );
                            label.find('.file-upload-icon').html('<i class="fas fa-cloud-upload-alt"></i>');
                        }
                    });

                    // Checkbox styling with click handler
                    $('.checkbox-input').on('change click', function() {
                        console.log('Checkbox changed:', this.checked);
                        var checkmarkSvg = 'url("data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 20 20\' fill=\'white\'><path fill-rule=\'evenodd\' d=\'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z\' clip-rule=\'evenodd\' /></svg>")';
                        
                        if (this.checked) {
                            $(this).css({
                                'background-image': checkmarkSvg,
                                'background-size': '12px',
                                'background-position': 'center',
                                'background-repeat': 'no-repeat'
                            });
                        } else {
                            $(this).css('background-image', 'none');
                        }
                    });

                    // Password confirmation validation
                    $('#confirm_password').on('keyup input', function() {
                        var password = $('#password').val();
                        var confirmPassword = $(this).val();
                        
                        $(this).siblings('.invalid-feedback').remove();
                        
                        if (confirmPassword.length > 0) {
                            if (password !== confirmPassword) {
                                $(this).removeClass('is-valid').addClass('is-invalid');
                                $(this).after('<div class="invalid-feedback" style="display: block; color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">Password tidak sama</div>');
                            } else {
                                $(this).removeClass('is-invalid').addClass('is-valid');
                            }
                        } else {
                            $(this).removeClass('is-invalid is-valid');
                        }
                    });

                    // Form submission
                    $('#registrationForm').on('submit', function(e) {
                        e.preventDefault();
                        console.log('Form submitted');
                        
                        // Validate business category before showing loading
                        if ($('input[name="business_category[]"]:checked').length === 0) {
                            showValidationErrors({
                                status: 'error',
                                message: 'Pilih minimal satu kategori bisnis',
                                errors: {
                                    business_category: 'Pilih minimal satu kategori bisnis'
                                }
                            });
                            return;
                        }

                        // Validate terms agreement before showing loading
                        if (!$('#terms_agreement').is(':checked')) {
                            showValidationErrors({
                                status: 'error',
                                message: 'Anda harus menyetujui syarat dan ketentuan',
                                errors: {
                                    terms_agreement: 'Anda harus menyetujui syarat dan ketentuan'
                                }
                            });
                            return;
                        }

                        // Clear any existing errors before showing loading
                        $('#validationErrors').hide();
                        $('.form-control-modern').removeClass('is-invalid');
                        $('.checkbox-input').removeClass('is-invalid');
                        $('.field-error').remove();

                        // Show loading modal only after all validations pass
                        if (typeof $.fn.modal === 'function') {
                            $('#loadingModal').modal('show');
                        } else {
                            console.log('Bootstrap modal not available, showing alternative loading...');
                            $('body').append('<div id="loading-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center; color: white;"><div><div class="loading-spinner" style="margin: 0 auto 1rem;"></div><p>Memproses registrasi...</p></div></div>');
                        }
                        
                        // Safety net: Force hide loading modal after 30 seconds if still visible
                        setTimeout(function() {
                            if ($('#loadingModal').hasClass('show') || $('#loading-overlay').length > 0) {
                                console.warn('Force hiding loading modal after timeout');
                                hideLoadingModal();
                            }
                        }, 30000);

                        // Create FormData object
                        var formData = new FormData(this);

                        // AJAX request
                        $.ajax({
                            url: '<?= base_url("vendors/process_registration") ?>',
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            dataType: 'json',
                            timeout: 30000,
                            beforeSend: function() {
                                // Ensure loading modal is visible
                                console.log('AJAX request starting...');
                            },
                            success: function(response) {
                                console.log('AJAX Success:', response);
                                
                                if (response && response.status === 'success') {
                                    // Hide loading modal properly
                                    hideLoadingModal();
                                    
                                    // Wait a bit for modal to hide, then show success
                                    setTimeout(function() {
                                        // Reset form and show success
                                        resetFormAndShowSuccess();
                                    }, 600);
                                } else {
                                    // Show validation errors for any error response
                                    showValidationErrors(response);
                                }
                            },
                            complete: function() {
                                // This always runs regardless of success or failure
                                console.log('AJAX request completed');
                            },
                            error: function(xhr, status, error) {
                                console.error('AJAX Error:', xhr, status, error);
                                
                                var errorMessage = 'Terjadi kesalahan sistem.';
                                
                                if (xhr.status === 0) {
                                    errorMessage = 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.';
                                } else if (xhr.status === 404) {
                                    errorMessage = 'Halaman tidak ditemukan (404). Periksa URL controller.';
                                } else if (xhr.status === 500) {
                                    errorMessage = 'Error server (500). Periksa log server untuk detail.';
                                } else if (status === 'timeout') {
                                    errorMessage = 'Request timeout. Coba lagi dalam beberapa saat.';
                                }
                                
                                showValidationErrors({
                                    status: 'error',
                                    message: errorMessage
                                });
                            }
                        });
                    });
                    
                    // Helper function to reset form and show success
                    function resetFormAndShowSuccess() {
                        // Reset form
                        $('#registrationForm')[0].reset();
                        $('.file-upload-label').removeClass('has-file');
                        $('.file-upload-label .file-upload-text').each(function() {
                            var input = $(this).closest('.file-upload-modern').find('input');
                            var fieldName = input.attr('name').replace('_file', '').toUpperCase();
                            $(this).html(
                                'Klik untuk upload ' + fieldName +
                                '<br><small>PDF, DOC, DOCX, JPG, PNG (Max 5MB)</small>'
                            );
                        });
                        $('.file-upload-label .file-upload-icon').html('<i class=\"fas fa-cloud-upload-alt\"></i>');
                        $('.checkbox-input').css('background-image', 'none').prop('checked', false);
                        $('.form-control-modern').removeClass('is-valid is-invalid');
                        $('.invalid-feedback').remove();
                        
                        // Show success modal
                        if (typeof $.fn.modal === 'function') {
                            $('#successModal').modal('show');
                        } else {
                            alert('Registrasi berhasil! Tim kami akan melakukan verifikasi dalam 3-7 hari kerja.');
                            window.location.href = '<?= base_url("auth/login") ?>';
                        }
                    }

                    // NPWP formatting
                    $('#npwp').on('input', function() {
                        var value = this.value.replace(/\D/g, '');
                        if (value.length >= 15) {
                            value = value.substring(0, 15);
                            value = value.replace(/(\d{2})(\d{3})(\d{3})(\d{1})(\d{3})(\d{3})/, '$1.$2.$3.$4-$5.$6');
                        }
                        this.value = value;
                    });

                    // Phone number formatting
                    $('#phone').on('input', function() {
                        var value = this.value.replace(/\D/g, '');
                        if (value.indexOf('0') === 0) {
                            value = '+62' + value.substring(1);
                        }
                        this.value = value;
                    });

                    // Initialize checkbox styling
                    $('.checkbox-input').each(function() {
                        if (this.checked) {
                            var checkmarkSvg = 'url("data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 20 20\' fill=\'white\'><path fill-rule=\'evenodd\' d=\'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z\' clip-rule=\'evenodd\' /></svg>")';
                            $(this).css({
                                'background-image': checkmarkSvg,
                                'background-size': '12px',
                                'background-position': 'center',
                                'background-repeat': 'no-repeat'
                            });
                        }
                    });
                    
                    // Test all functionality
                    console.log('Form initialization complete!');
                    console.log('Found elements:');
                    console.log('- File inputs:', $('.file-upload-input').length);
                    console.log('- Checkboxes:', $('.checkbox-input').length);
                    console.log('- Form:', $('#registrationForm').length);
                });
                
                // Helper function to forcefully hide loading modal
                function hideLoadingModal() {
                    console.log('Hiding loading modal...');
                    
                    if (typeof $.fn.modal === 'function') {
                        $('#loadingModal').modal('hide');
                        
                        // Force hide after a short delay if modal events don't work
                        setTimeout(function() {
                            $('#loadingModal').removeClass('show').hide();
                            $('.modal-backdrop').remove();
                            $('body').removeClass('modal-open').css('padding-right', '');
                        }, 500);
                    } else {
                        $('#loading-overlay').remove();
                    }
                }
                
                // Function to show validation errors
                function showValidationErrors(response) {
                    console.log('Showing validation errors:', response);
                    
                    // Always hide loading modal first
                    hideLoadingModal();
                    
                    // Clear previous errors
                    $('#validationErrors').hide();
                    $('#errorList').empty();
                    $('.form-control-modern').removeClass('is-invalid');
                    $('.field-error').remove();
                    
                    var hasErrors = false;
                    
                    if (response && response.errors) {
                        // Handle validation errors from server
                        if (typeof response.errors === 'object') {
                            $.each(response.errors, function(field, error) {
                                hasErrors = true;
                                
                                // Add to error list
                                $('#errorList').append(
                                    '<li class="error-item">' +
                                    '<i class="fas fa-times-circle"></i>' +
                                    '<span>' + error + '</span>' +
                                    '</li>'
                                );
                                
                                // Highlight field
                                var fieldElement = $('[name="' + field + '"]');
                                if (fieldElement.length > 0) {
                                    fieldElement.addClass('is-invalid');
                                    
                                    // Add field-specific error
                                    if (fieldElement.next('.field-error').length === 0) {
                                        fieldElement.after(
                                            '<div class="field-error">' +
                                            '<i class="fas fa-times-circle"></i>' +
                                            '<span>' + error + '</span>' +
                                            '</div>'
                                        );
                                    }
                                }
                                
                                // Special handling for business_category (checkbox array)
                                if (field === 'business_category') {
                                    $('input[name="business_category[]"]').each(function() {
                                        $(this).addClass('is-invalid');
                                    });
                                }
                                
                                // Special handling for terms_agreement checkbox
                                if (field === 'terms_agreement') {
                                    $('#terms_agreement').addClass('is-invalid');
                                }
                            });
                        } else if (typeof response.errors === 'string') {
                            hasErrors = true;
                            $('#errorList').append(
                                '<li class="error-item">' +
                                '<i class="fas fa-times-circle"></i>' +
                                '<span>' + response.errors + '</span>' +
                                '</li>'
                            );
                        }
                    } else if (response && response.message) {
                        // Handle general error message
                        hasErrors = true;
                        $('#errorList').append(
                            '<li class="error-item">' +
                            '<i class="fas fa-times-circle"></i>' +
                            '<span>' + response.message + '</span>' +
                            '</li>'
                        );
                    } else {
                        // Default error
                        hasErrors = true;
                        $('#errorList').append(
                            '<li class="error-item">' +
                            '<i class="fas fa-times-circle"></i>' +
                            '<span>Terjadi kesalahan yang tidak diketahui</span>' +
                            '</li>'
                        );
                    }
                    
                    if (hasErrors) {
                        // Show errors container
                        $('#validationErrors').fadeIn();
                        
                        // Scroll to errors
                        $('html, body').animate({
                            scrollTop: $('#validationErrors').offset().top - 20
                        }, 500);
                        
                        // Also show error modal if available
                        if (typeof $.fn.modal === 'function') {
                            var errorContent = '';
                            if (response && response.message) {
                                errorContent = '<p class="text-muted">' + response.message + '</p>';
                            }
                            if (response && response.errors) {
                                errorContent += '<div class="text-left mt-3">';
                                errorContent += '<strong>Detail kesalahan:</strong>';
                                errorContent += '<ul class="mt-2">';
                                
                                if (typeof response.errors === 'object') {
                                    $.each(response.errors, function(field, error) {
                                        errorContent += '<li>' + error + '</li>';
                                    });
                                } else {
                                    errorContent += '<li>' + response.errors + '</li>';
                                }
                                
                                errorContent += '</ul>';
                                errorContent += '</div>';
                            }
                            
                            $('#errorContent').html(errorContent);
                            $('#errorModal').modal('show');
                        }
                    }
                }
                
                // Clear errors when user starts typing
                $(document).on('input change', '.form-control-modern', function() {
                    $(this).removeClass('is-invalid');
                    $(this).next('.field-error').remove();
                    
                    // Check if all errors are cleared
                    if ($('.form-control-modern.is-invalid').length === 0) {
                        $('#validationErrors').fadeOut();
                    }
                });
                
                // Clear errors when checkbox is changed
                $(document).on('change', '.checkbox-input', function() {
                    $(this).removeClass('is-invalid');
                    $(this).siblings('.field-error').remove();
                    
                    // Clear business_category error when any checkbox is selected
                    if ($(this).attr('name') === 'business_category[]') {
                        if ($('input[name="business_category[]"]:checked').length > 0) {
                            $('input[name="business_category[]"]').removeClass('is-invalid');
                            $('.field-error').each(function() {
                                if ($(this).find('span').text().includes('kategori bisnis')) {
                                    $(this).remove();
                                }
                            });
                        }
                    }
                    
                    // Clear terms_agreement error when checked
                    if ($(this).attr('id') === 'terms_agreement') {
                        if ($(this).is(':checked')) {
                            $(this).removeClass('is-invalid');
                            $('.field-error').each(function() {
                                if ($(this).find('span').text().includes('syarat dan ketentuan')) {
                                    $(this).remove();
                                }
                            });
                        }
                    }
                });
            }
            
            // Start initialization
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initializeForm);
            } else {
                initializeForm();
            }
        })();
    </script>
</body>
</html>
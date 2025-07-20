<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Upload Notification</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 650px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid #e3e6f0;
        }
        .header {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="25" cy="75" r="1" fill="white" opacity="0.05"/><circle cx="75" cy="25" r="1" fill="white" opacity="0.05"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        }
        .header-content {
            position: relative;
            z-index: 1;
        }
        .header h1 {
            margin: 0 0 10px 0;
            font-size: 28px;
            font-weight: 600;
        }
        .header .icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
        }
        .header p {
            margin: 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .content {
            padding: 40px 30px;
        }
        .spk-info {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-left: 5px solid #17a2b8;
            padding: 25px;
            margin: 25px 0;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .spk-info h3 {
            margin-top: 0;
            color: #17a2b8;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .spk-info h3::before {
            content: "📋";
            font-size: 24px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #e3e6f0;
        }
        .info-label {
            font-weight: 600;
            color: #495057;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        .info-value {
            color: #333;
            font-size: 15px;
            font-weight: 500;
        }
        .file-info {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 2px dashed #ffc107;
            border-radius: 10px;
            padding: 25px;
            margin: 25px 0;
            text-align: center;
        }
        .file-info .file-icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
        }
        .file-info h4 {
            margin: 0 0 10px 0;
            color: #856404;
            font-size: 18px;
        }
        .file-info p {
            margin: 5px 0;
            color: #424242;
        }
        .action-buttons {
            text-align: center;
            margin: 35px 0;
        }
        .btn {
            display: inline-block;
            padding: 14px 28px;
            margin: 8px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            border: none;
            font-size: 15px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,123,255,0.4);
        }
        .btn-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(23,162,184,0.3);
        }
        .btn-warning {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            color: #212529;
            box-shadow: 0 4px 12px rgba(255,193,7,0.3);
        }
        .steps {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin: 25px 0;
        }
        .steps h3 {
            margin-top: 0;
            color: #495057;
            font-size: 18px;
            margin-bottom: 20px;
        }
        .step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 15px;
            padding: 15px;
            background: white;
            border-radius: 8px;
            border-left: 4px solid #17a2b8;
        }
        .step-number {
            background: #17a2b8;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            margin-right: 15px;
            flex-shrink: 0;
        }
        .step-content {
            flex: 1;
        }
        .step-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        .step-desc {
            color: #666;
            font-size: 14px;
        }
        .contact-info {
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
            border: 1px solid #bee5eb;
            border-radius: 10px;
            padding: 25px;
            margin: 25px 0;
        }
        .contact-info h3 {
            margin-top: 0;
            color: #0c5460;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .contact-info h3::before {
            content: "📞";
            font-size: 24px;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 15px;
        }
        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .contact-item .icon {
            background: #0c5460;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        .footer {
            background: linear-gradient(135deg, #343a40 0%, #495057 100%);
            padding: 30px;
            text-align: center;
            color: #ffffff;
        }
        .footer p {
            margin: 8px 0;
            opacity: 0.9;
        }
        .footer .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .highlight-box {
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
            border: 1px solid #bee5eb;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        .highlight-box h4 {
            margin-top: 0;
            color: #0c5460;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .highlight-box h4::before {
            content: "✅";
            font-size: 20px;
        }
        .urgent-notice {
            background: linear-gradient(135deg, #f8d7da 0%, #f1b0b7 100%);
            border: 2px solid #f1b0b7;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .urgent-notice h4 {
            margin-top: 0;
            color: #721c24;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .urgent-notice h4::before {
            content: "⚠️";
            font-size: 24px;
        }
        @media (max-width: 600px) {
            .container {
                margin: 10px;
                border-radius: 8px;
            }
            .header, .content, .footer {
                padding: 20px;
            }
            .info-grid, .contact-grid {
                grid-template-columns: 1fr;
            }
            .btn {
                display: block;
                margin: 10px 0;
            }
            .step {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .step-number {
                margin-right: 0;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <span class="icon">📄</span>
                <h1>SPK Upload Notification</h1>
                <p>Surat Perintah Kerja telah diupload untuk proyek Anda</p>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <p>Kepada Yth. <strong><?= $vendor_name ?></strong>,</p>
            
            <p>Kami dengan senang hati menginformasikan bahwa Surat Perintah Kerja (SPK) untuk proyek <strong><?= $service_type_display ?></strong> telah berhasil diupload ke sistem kami dan telah dikirimkan kepada Anda.</p>

            <!-- SPK Information -->
            <div class="spk-info">
                <h3>Detail Surat Perintah Kerja</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nomor PR</div>
                        <div class="info-value"><?= $pr_number ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Jenis Pengadaan</div>
                        <div class="info-value"><?= $service_type_display ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Upload</div>
                        <div class="info-value"><?= date('d F Y, H:i', strtotime($upload_date)) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Status</div>
                        <div class="info-value"><span style="color: #28a745; font-weight: bold;">SELESAI</span></div>
                    </div>
                </div>
            </div>

            <!-- File Information -->
            <div class="file-info">
                <span class="file-icon">📋</span>
                <h4>Dokumen SPK</h4>
                <p><strong>Nama File:</strong> <?= $spk_filename ?></p>
                <p><strong>Diupload oleh:</strong> <?= $uploaded_by ?></p>
                <?php if (isset($notes) && !empty($notes)): ?>
                <p><strong>Catatan:</strong> <?= nl2br(htmlspecialchars($notes)) ?></p>
                <?php endif; ?>
            </div>

            <!-- Project Information -->
            <div class="spk-info">
                <h3>📊 Informasi Proyek</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Deskripsi Pekerjaan</div>
                        <div class="info-value"><?= $project_description ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Admin Procurement</div>
                        <div class="info-value"><?= $uploaded_by ?></div>
                    </div>
                </div>
            </div>

            <!-- Urgent Notice -->
            <div class="urgent-notice">
                <h4>Pemberitahuan Penting</h4>
                <p><strong>SPK telah diterbitkan dan proyek dapat segera dimulai!</strong></p>
                <p>Tidak diperlukan Purchase Order (PO) untuk jenis pengadaan jasa ini. Anda dapat langsung memulai pekerjaan sesuai dengan ketentuan yang tertera dalam SPK.</p>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="<?= $vendor_portal_url ?>" class="btn btn-primary">
                    🔐 Akses Portal Vendor
                </a>
                <a href="<?= $spk_download_url ?>" class="btn btn-warning">
                    📄 Download SPK
                </a>
                <a href="<?= $spk_list_url ?>" class="btn btn-info">
                    📋 Lihat Daftar SPK
                </a>
            </div>

            <!-- Next Steps -->
            <div class="steps">
                <h3>📋 Langkah Selanjutnya</h3>
                
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <div class="step-title">Download SPK</div>
                        <div class="step-desc">Login ke portal vendor dan download dokumen SPK untuk melihat detail pekerjaan yang harus dilaksanakan.</div>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <div class="step-title">Persiapan Proyek</div>
                        <div class="step-desc">Siapkan tim, resource, dan jadwal pelaksanaan sesuai dengan spesifikasi yang tertera dalam SPK.</div>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <div class="step-title">Konfirmasi Penerimaan</div>
                        <div class="step-desc">Konfirmasi penerimaan SPK melalui portal vendor atau hubungi admin procurement dalam waktu 24 jam.</div>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <div class="step-title">Mulai Pelaksanaan</div>
                        <div class="step-desc">Mulai pelaksanaan pekerjaan sesuai timeline yang disepakati dan laporkan progress secara berkala.</div>
                    </div>
                </div>
            </div>

            <!-- Success Information -->
            <div class="highlight-box">
                <h4>Proses Pengadaan Selesai</h4>
                <p>Proses pengadaan untuk <strong><?= $service_type_display ?></strong> ini telah selesai dengan diterbitkannya SPK. Anda adalah vendor terpilih dan dapat segera memulai pekerjaan.</p>
                <p><strong>Tidak diperlukan proses tender atau PO tambahan</strong> - langsung eksekusi sesuai SPK yang telah diterbitkan.</p>
            </div>

            <!-- Contact Information -->
            <div class="contact-info">
                <h3>Informasi Kontak</h3>
                <p>Jika Anda memiliki pertanyaan mengenai SPK ini atau memerlukan klarifikasi, silakan hubungi tim procurement kami:</p>
                <div class="contact-grid">
                    <div class="contact-item">
                        <div class="icon">✉️</div>
                        <div>
                            <strong>Email:</strong><br>
                            procurement@btm.com
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="icon">📞</div>
                        <div>
                            <strong>Phone:</strong><br>
                            (022) 2789-0000
                        </div>
                    </div>
                </div>
            </div>

            <p>Terima kasih atas kerjasama Anda. Kami berharap proyek ini dapat berjalan dengan lancar dan sukses.</p>
            
            <p>Hormat kami,<br>
            <strong>Tim Procurement</strong><br>
            PT. Bakti Timah Medika</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="logo">🏢 E-Procurement BTM</div>
            <p>Ini adalah notifikasi otomatis dari Sistem E-Procurement.</p>
            <p>Mohon tidak membalas email ini. Untuk dukungan, gunakan sistem kontak di portal vendor.</p>
            <p>&copy; <?= date('Y') ?> PT. Bakti Timah Medika. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
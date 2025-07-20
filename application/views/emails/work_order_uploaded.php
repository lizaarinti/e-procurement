<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work Order Upload Notification</title>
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
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
        .work-order-info {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-left: 5px solid #28a745;
            padding: 25px;
            margin: 25px 0;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .work-order-info h3 {
            margin-top: 0;
            color: #28a745;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .work-order-info h3::before {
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
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            border: 2px dashed #2196f3;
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
            color: #1976d2;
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
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(108,117,125,0.3);
        }
        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(40,167,69,0.3);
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
            border-left: 4px solid #28a745;
        }
        .step-number {
            background: #28a745;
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
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 25px;
            margin: 25px 0;
        }
        .contact-info h3 {
            margin-top: 0;
            color: #856404;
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
            background: #856404;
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
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border: 1px solid #c3e6cb;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        .highlight-box h4 {
            margin-top: 0;
            color: #155724;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .highlight-box h4::before {
            content: "✅";
            font-size: 20px;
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
                <h1>Work Order Upload Notification</h1>
                <p>Your work order has been successfully uploaded</p>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <p>Dear <strong><?= $vendor_name ?></strong>,</p>
            
            <p>We are pleased to inform you that the work order for your project has been successfully uploaded to our system. This work order contains the detailed specifications and requirements for the service you will be providing.</p>

            <!-- Work Order Information -->
            <div class="work-order-info">
                <h3>Work Order Details</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Quotation Number</div>
                        <div class="info-value"><?= $quotation_number ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tender Number</div>
                        <div class="info-value"><?= $tender_number ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Service Type</div>
                        <div class="info-value"><?= ucfirst(str_replace('_', ' ', $service_type)) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Upload Date</div>
                        <div class="info-value"><?= date('d F Y, H:i', strtotime($upload_date)) ?></div>
                    </div>
                </div>
            </div>

            <!-- File Information -->
            <div class="file-info">
                <span class="file-icon">📋</span>
                <h4>Work Order Document</h4>
                <p><strong>File Name:</strong> <?= $file_name ?></p>
                <p><strong>Uploaded by:</strong> <?= $uploaded_by ?></p>
                <?php if (isset($notes) && !empty($notes)): ?>
                <p><strong>Notes:</strong> <?= nl2br(htmlspecialchars($notes)) ?></p>
                <?php endif; ?>
            </div>

            <!-- Project Information -->
            <div class="work-order-info">
                <h3>📊 Project Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Project Title</div>
                        <div class="info-value"><?= $tender_title ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Contract Value</div>
                        <div class="info-value">Rp <?= number_format($contract_value, 0, ',', '.') ?></div>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            <div class="highlight-box">
                <h4>Work Order Successfully Uploaded</h4>
                <p>Your work order has been processed and is now available in your vendor portal. You can download the work order document and begin preparing for project execution according to the specifications provided.</p>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="<?= $vendor_portal_url ?>" class="btn btn-primary">
                    🔐 Access Vendor Portal
                </a>
                <a href="<?= $work_order_download_url ?>" class="btn btn-success">
                    📄 Download Work Order
                </a>
                <a href="<?= $quotation_detail_url ?>" class="btn btn-secondary">
                    👁️ View Quotation Details
                </a>
            </div>

            <!-- Next Steps -->
            <div class="steps">
                <h3>📋 Next Steps for Project Execution</h3>
                
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <div class="step-title">Review Work Order</div>
                        <div class="step-desc">Carefully review all specifications, requirements, and deliverables outlined in the work order document.</div>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <div class="step-title">Confirm Acceptance</div>
                        <div class="step-desc">Log into the vendor portal to formally acknowledge and accept the work order within 48 hours.</div>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <div class="step-title">Project Planning</div>
                        <div class="step-desc">Prepare your project timeline, resource allocation, and implementation plan according to the work order specifications.</div>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <div class="step-title">Begin Execution</div>
                        <div class="step-desc">Start project execution as per the agreed timeline and keep stakeholders updated on progress.</div>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <div class="step-title">Regular Reporting</div>
                        <div class="step-desc">Provide regular progress updates and submit deliverables according to the milestone schedule.</div>
                    </div>
                </div>
            </div>

            <!-- Important Information -->
            <div class="contact-info">
                <h3>Important Information</h3>
                <p><strong>⏰ Response Required:</strong> Please acknowledge receipt of this work order within <strong>48 hours</strong> through the vendor portal.</p>
                <p><strong>📋 Deliverables:</strong> All deliverables must be submitted according to the timeline specified in the work order document.</p>
                <p><strong>💬 Communication:</strong> Use the vendor portal messaging system for all project-related communications.</p>
            </div>

            <!-- Contact Information -->
            <div class="contact-info">
                <h3>Contact Information</h3>
                <p>If you have any questions about this work order or need clarification, please contact our procurement team:</p>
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

            <p>Thank you for your partnership. We look forward to the successful completion of this project.</p>
            
            <p>Best regards,<br>
            <strong>Procurement Team</strong><br>
            PT. Bakti Timah Medika</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="logo">🏢 E-Procurement BTM</div>
            <p>This is an automated notification from the E-Procurement System.</p>
            <p>Please do not reply to this email. For support, use the vendor portal contact system.</p>
            <p>&copy; <?= date('Y') ?> PT. Bakti Timah Medika. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background-color: #007bff;
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px 20px;
        }
        .po-info {
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .po-info h3 {
            margin-top: 0;
            color: #007bff;
        }
        .info-row {
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .info-value {
            color: #333;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .items-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .total-row {
            background-color: #e8f4fd;
            font-weight: bold;
        }
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 0 10px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            text-align: center;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .warning-box {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 4px;
            padding: 15px;
            margin: 20px 0;
        }
        .warning-box h4 {
            margin-top: 0;
            color: #856404;
        }
        @media (max-width: 600px) {
            .container {
                margin: 10px;
                border-radius: 0;
            }
            .info-row {
                flex-direction: column;
            }
            .btn {
                display: block;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🛒 Purchase Order Notification</h1>
            <p>You have received a new Purchase Order</p>
        </div>

        <!-- Content -->
        <div class="content">
            <p>Dear <strong><?= $po->company_name ?></strong>,</p>
            
            <p>We are pleased to inform you that a Purchase Order has been issued for your company. Please review the details below and take the necessary actions.</p>

            <!-- PO Information -->
            <div class="po-info">
                <h3>📋 Purchase Order Details</h3>
                <div class="info-row">
                    <span class="info-label">PO Number:</span>
                    <span class="info-value"><?= $po->po_number ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">PO Date:</span>
                    <span class="info-value"><?= date('d/m/Y', strtotime($po->po_date)) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Delivery Date:</span>
                    <span class="info-value"><?= $po->delivery_date ? date('d/m/Y', strtotime($po->delivery_date)) : 'To be confirmed' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Related Tender:</span>
                    <span class="info-value"><?= $po->tender_title ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Total Amount:</span>
                    <span class="info-value"><strong>Rp <?= number_format($po->grand_total, 0, ',', '.') ?></strong></span>
                </div>
            </div>

            <!-- Order Items -->
            <h3>📦 Order Items</h3>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($po->items as $item): ?>
                    <tr>
                        <td><?= $item->item_name ?></td>
                        <td><?= number_format($item->quantity, 2) ?> <?= $item->unit ?></td>
                        <td>Rp <?= number_format($item->unit_price, 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($item->total_price, 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="total-row">
                        <td colspan="3">Grand Total</td>
                        <td>Rp <?= number_format($po->grand_total, 0, ',', '.') ?></td>
                    </tr>
                </tbody>
            </table>

            <!-- Terms and Conditions -->
            <?php if ($po->payment_terms || $po->delivery_terms): ?>
            <h3>📄 Terms & Conditions</h3>
            <?php if ($po->payment_terms): ?>
            <p><strong>Payment Terms:</strong><br><?= nl2br($po->payment_terms) ?></p>
            <?php endif; ?>
            <?php if ($po->delivery_terms): ?>
            <p><strong>Delivery Terms:</strong><br><?= nl2br($po->delivery_terms) ?></p>
            <?php endif; ?>
            <?php endif; ?>

            <!-- Action Required -->
            <div class="warning-box">
                <h4>⚠️ Action Required</h4>
                <p>Please acknowledge this Purchase Order within <strong>24 hours</strong> by logging into the vendor portal. Failure to acknowledge may result in order cancellation.</p>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="<?= base_url('auth/login') ?>" class="btn btn-primary">
                    🔐 Login to Vendor Portal
                </a>
                <a href="<?= base_url('vendor_po/detail/' . $po->id_po) ?>" class="btn btn-secondary">
                    👁️ View PO Details
                </a>
            </div>

            <!-- Next Steps -->
            <h3>📋 Next Steps</h3>
            <ol>
                <li><strong>Acknowledge the PO</strong> - Confirm receipt and acceptance</li>
                <li><strong>Prepare the items</strong> - Start preparation as per specifications</li>
                <li><strong>Update delivery status</strong> - Provide tracking information</li>
                <li><strong>Submit documents</strong> - Upload invoice and delivery documents</li>
            </ol>

            <!-- Contact Information -->
            <div class="po-info">
                <h3>📞 Contact Information</h3>
                <p>If you have any questions about this Purchase Order, please contact:</p>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">procurement@company.com</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">+62 21 1234 5678</span>
                </div>
            </div>

            <p>Thank you for your continued partnership.</p>
            
            <p>Best regards,<br>
            <strong>E-Procurement Team</strong><br>
            PT. Company Name</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is an automated message from the E-Procurement System.</p>
            <p>Please do not reply to this email. For support, contact our procurement team.</p>
            <p>&copy; <?= date('Y') ?> PT. Company Name. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
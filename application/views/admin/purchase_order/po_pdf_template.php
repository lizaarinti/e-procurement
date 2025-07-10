<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Purchase Order - <?= $po->po_number ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .company-info {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .company-info h1 {
            color: #007bff;
            margin: 0;
            font-size: 24px;
        }
        
        .company-info p {
            margin: 5px 0;
            color: #666;
        }
        
        .po-title {
            text-align: center;
            background-color: #007bff;
            color: white;
            padding: 15px;
            margin: 20px 0;
            font-size: 18px;
            font-weight: bold;
        }
        
        .po-info {
            width: 100%;
            margin-bottom: 30px;
        }
        
        .po-info-left, .po-info-right {
            width: 48%;
            display: inline-block;
            vertical-align: top;
        }
        
        .po-info-right {
            float: right;
        }
        
        .info-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .info-box h3 {
            margin: 0 0 10px 0;
            color: #007bff;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        
        .info-row {
            margin: 8px 0;
        }
        
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        
        .items-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        
        .items-table .text-center {
            text-align: center;
        }
        
        .items-table .text-right {
            text-align: right;
        }
        
        .total-section {
            width: 300px;
            float: right;
            margin-top: 20px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }
        
        .total-row.grand-total {
            border-top: 2px solid #007bff;
            border-bottom: 2px solid #007bff;
            font-weight: bold;
            font-size: 14px;
            color: #007bff;
        }
        
        .terms-section {
            clear: both;
            margin-top: 40px;
            page-break-inside: avoid;
        }
        
        .terms-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin: 10px 0;
        }
        
        .terms-box h4 {
            margin: 0 0 10px 0;
            color: #007bff;
        }
        
        .signature-section {
            margin-top: 50px;
            page-break-inside: avoid;
        }
        
        .signature-box {
            width: 45%;
            display: inline-block;
            text-align: center;
            vertical-align: top;
            margin: 20px 0;
        }
        
        .signature-box.right {
            float: right;
        }
        
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 60px;
            padding-top: 5px;
        }
        
        .footer {
            position: fixed;
            bottom: 20px;
            left: 20px;
            right: 20px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
        
        .page-number {
            position: fixed;
            bottom: 10px;
            right: 20px;
            font-size: 10px;
            color: #666;
        }
        
        @page {
            margin: 80px 50px 100px 50px;
        }
        
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="company-info">
            <h1>PT. Company Name</h1>
            <p>Jl. Company Address No. 123, City, Province 12345</p>
            <p>Tel: +62 21 1234 5678 | Email: info@company.com | Website: www.company.com</p>
        </div>
    </div>

    <!-- PO Title -->
    <div class="po-title">
        PURCHASE ORDER
    </div>

    <!-- PO Information -->
    <div class="po-info">
        <div class="po-info-left">
            <div class="info-box">
                <h3>🛒 Purchase Order Details</h3>
                <div class="info-row">
                    <span class="info-label">PO Number:</span>
                    <span><?= $po->po_number ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">PO Date:</span>
                    <span><?= date('d/m/Y', strtotime($po->po_date)) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Delivery Date:</span>
                    <span><?= $po->delivery_date ? date('d/m/Y', strtotime($po->delivery_date)) : 'To be confirmed' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Related Tender:</span>
                    <span><?= $po->tender_number ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tender Title:</span>
                    <span><?= $po->tender_title ?></span>
                </div>
            </div>
        </div>

        <div class="po-info-right">
            <div class="info-box">
                <h3>🏢 Vendor Information</h3>
                <div class="info-row">
                    <span class="info-label">Company:</span>
                    <span><?= $po->company_name ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Contact Person:</span>
                    <span><?= $po->contact_person ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span><?= $po->phone ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span><?= $po->vendor_email ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Address:</span>
                    <span><?= $po->vendor_address ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div style="clear: both;">
        <h3>📦 Order Items</h3>
        <table class="items-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%">No</th>
                    <th style="width: 30%">Item Name</th>
                    <th style="width: 25%">Description</th>
                    <th class="text-center" style="width: 8%">Qty</th>
                    <th class="text-center" style="width: 8%">Unit</th>
                    <th class="text-right" style="width: 12%">Unit Price</th>
                    <th class="text-right" style="width: 12%">Total Price</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($po->items as $item): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $item->item_name ?></td>
                    <td><?= $item->item_description ?: '-' ?></td>
                    <td class="text-center"><?= number_format($item->quantity, 2) ?></td>
                    <td class="text-center"><?= $item->unit ?></td>
                    <td class="text-right">Rp <?= number_format($item->unit_price, 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($item->total_price, 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Total Section -->
        <div class="total-section">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>Rp <?= number_format($po->total_amount, 0, ',', '.') ?></span>
            </div>
            <?php if ($po->tax_amount > 0): ?>
            <div class="total-row">
                <span>Tax:</span>
                <span>Rp <?= number_format($po->tax_amount, 0, ',', '.') ?></span>
            </div>
            <?php endif; ?>
            <div class="total-row grand-total">
                <span>Grand Total:</span>
                <span>Rp <?= number_format($po->grand_total, 0, ',', '.') ?></span>
            </div>
        </div>
    </div>

    <!-- Terms and Conditions -->
    <div class="terms-section">
        <h3>📋 Terms & Conditions</h3>
        
        <?php if ($po->payment_terms): ?>
        <div class="terms-box">
            <h4>Payment Terms</h4>
            <p><?= nl2br($po->payment_terms) ?></p>
        </div>
        <?php endif; ?>

        <?php if ($po->delivery_terms): ?>
        <div class="terms-box">
            <h4>Delivery Terms</h4>
            <p><?= nl2br($po->delivery_terms) ?></p>
        </div>
        <?php endif; ?>

        <div class="terms-box">
            <h4>General Terms</h4>
            <ul>
                <li>All items must be delivered in good condition and meet the specifications stated.</li>
                <li>Any damage or defects found upon delivery will be the vendor's responsibility.</li>
                <li>Delivery must be made to the specified address and within the agreed timeframe.</li>
                <li>Invoice must be submitted along with delivery documents.</li>
                <li>Payment will be processed according to the agreed payment terms.</li>
                <li>This Purchase Order is legally binding upon acceptance.</li>
            </ul>
        </div>

        <?php if ($po->notes): ?>
        <div class="terms-box">
            <h4>Additional Notes</h4>
            <p><?= nl2br($po->notes) ?></p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-box">
            <p><strong>Vendor</strong></p>
            <p><?= $po->company_name ?></p>
            <div class="signature-line">
                <p>Authorized Signature</p>
            </div>
            <p>Date: ________________</p>
        </div>

        <div class="signature-box right">
            <p><strong>Purchaser</strong></p>
            <p>PT. Company Name</p>
            <div class="signature-line">
                <p><?= $po->created_by_name ?: 'Procurement Department' ?></p>
            </div>
            <p>Date: <?= date('d/m/Y') ?></p>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>This is a computer-generated document. No signature is required.</p>
        <p>For inquiries, please contact our procurement department at procurement@company.com</p>
    </div>

    <!-- Page Number -->
    <div class="page-number">
        Page 1 of 1
    </div>
</body>
</html>
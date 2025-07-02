<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Multi-Item Quotation Submitted</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background-color: #f8f9fa; }
        .footer { padding: 10px; text-align: center; color: #666; font-size: 12px; }
        .info-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .info-table th, .info-table td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        .info-table th { background-color: #e9ecef; }
        .items-table { width: 100%; border-collapse: collapse; margin: 15px 0; font-size: 12px; }
        .items-table th, .items-table td { padding: 6px; text-align: left; border: 1px solid #ddd; }
        .items-table th { background-color: #e9ecef; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Multi-Item Quotation Submitted</h2>
        </div>
        
        <div class="content">
            <p>Dear Procurement Team,</p>
            
            <p>A new multi-item quotation has been submitted for your review.</p>
            
            <table class="info-table">
                <tr>
                    <th>Tender Number:</th>
                    <td><?= $tender->tender_number ?? 'N/A' ?></td>
                </tr>
                <tr>
                    <th>Tender Title:</th>
                    <td><?= $tender->title ?? 'N/A' ?></td>
                </tr>
                <tr>
                    <th>Vendor Company:</th>
                    <td><?= $vendor->company_name ?? 'N/A' ?></td>
                </tr>
                <tr>
                    <th>Contact Person:</th>
                    <td><?= $vendor->contact_person ?? 'N/A' ?></td>
                </tr>
                <tr>
                    <th>Total Items:</th>
                    <td><?= count($items ?? []) ?> items</td>
                </tr>
                <tr>
                    <th>Submitted At:</th>
                    <td><?= date('d/m/Y H:i', strtotime($quotation->submitted_at ?? 'now')) ?></td>
                </tr>
            </table>
            
            <?php if (!empty($items)): ?>
            <h4>Quotation Items:</h4>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Device Type</th>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Qty</th>
                        <th>Monthly Price</th>
                        <th>Period</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= $item->device_type ?? 'N/A' ?></td>
                        <td><?= $item->device_brand ?? 'N/A' ?></td>
                        <td><?= $item->device_model ?? 'N/A' ?></td>
                        <td><?= $item->quantity ?? 0 ?></td>
                        <td>Rp <?= number_format($item->monthly_rental_price ?? 0, 0, ',', '.') ?></td>
                        <td><?= $item->rental_period_months ?? 0 ?> months</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
            
            <p>Please review the quotation in the admin panel.</p>
            
            <p>Best regards,<br>E-Procurement System</p>
        </div>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Quotation Submitted</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background-color: #f8f9fa; }
        .footer { padding: 10px; text-align: center; color: #666; font-size: 12px; }
        .info-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .info-table th, .info-table td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        .info-table th { background-color: #e9ecef; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Quotation Submitted</h2>
        </div>
        
        <div class="content">
            <p>Dear Procurement Team,</p>
            
            <p>A new quotation has been submitted for your review.</p>
            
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
                    <th>Total Price:</th>
                    <td><?= $quotation->currency ?? 'IDR' ?> <?= number_format($quotation->total_price ?? 0, 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <th>Submitted At:</th>
                    <td><?= date('d/m/Y H:i', strtotime($quotation->submitted_at ?? 'now')) ?></td>
                </tr>
            </table>
            
            <p>Please review the quotation in the admin panel.</p>
            
            <p>Best regards,<br>E-Procurement System</p>
        </div>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>
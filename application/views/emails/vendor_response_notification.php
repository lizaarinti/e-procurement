<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Vendor Response - E-Procurement BTM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; }
        .header { background-color: #28a745; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; }
        .info-box { background-color: #d4edda; border-left: 4px solid #28a745; padding: 15px; margin: 20px 0; }
        .action-box { background-color: #f8f9fa; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin: 20px 0; text-align: center; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .button { display: inline-block; background-color: #28a745; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 5px; }
        .button:hover { background-color: #218838; color: white; text-decoration: none; }
        .urgent { background-color: #dc3545; }
        .urgent:hover { background-color: #c82333; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 New Vendor Response Submitted</h1>
            <p>E-Procurement System BTM</p>
        </div>
        
        <div class="content">
            <p>Dear Procurement Team,</p>
            
            <p>A vendor has submitted a new response that requires your review and attention.</p>
            
            <div class="info-box">
                <table width="100%">
                    <tr>
                        <td width="35%"><strong>Vendor:</strong></td>
                        <td><?= $vendor_name ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tender Number:</strong></td>
                        <td><?= $tender_number ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tender Name:</strong></td>
                        <td><?= $tender_name ?></td>
                    </tr>
                    <tr>
                        <td><strong>Round:</strong></td>
                        <td>Round <?= $round_number ?>: <?= $round_title ?></td>
                    </tr>
                    <tr>
                        <td><strong>Submitted:</strong></td>
                        <td><?= date('d F Y H:i') ?> WIB</td>
                    </tr>
                </table>
            </div>
            
            <div class="action-box">
                <h3>📋 Action Required</h3>
                <p>Please review the vendor's response and provide feedback or proceed with the evaluation.</p>
                
                <a href="<?= $negotiation_url ?>" class="button">
                    🔍 Review Response
                </a>
                
                <a href="<?= $vendor_detail_url ?>" class="button">
                    📊 View Negotiation Details
                </a>
            </div>
            
            <div class="info-box">
                <h4>📝 Next Steps:</h4>
                <ul>
                    <li><strong>Review Response:</strong> Check the vendor's revised quotation and terms</li>
                    <li><strong>Evaluate Terms:</strong> Compare with other vendors and requirements</li>
                    <li><strong>Provide Feedback:</strong> Send clarifications or acceptance through the system</li>
                    <li><strong>Update Status:</strong> Progress the negotiation to next round or completion</li>
                </ul>
            </div>
            
            <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0;">
                <h4>⏰ Important Reminder</h4>
                <p>Vendor responses have submission deadlines. Please review and respond promptly to maintain negotiation momentum.</p>
            </div>
            
            <p><strong>Note:</strong> This is an automated notification. All communication with vendors should be conducted through the E-Procurement system to ensure transparency and proper documentation.</p>
            
            <p>Best regards,<br>
            <strong>E-Procurement System</strong><br>
            <?= $company_name ?></p>
        </div>
        
        <div class="footer">
            <p><strong><?= $company_name ?></strong><br>
            Jl. Surya Sumantri No. 61, Bandung<br>
            Telepon: (022) 2789-0000 | Website: www.btm.com</p>
            <p style="font-size: 10px; color: #999;">
                Email ini dikirim secara otomatis oleh sistem E-Procurement BTM.<br>
                Mohon tidak membalas email ini secara langsung. Gunakan sistem E-Procurement untuk berkomunikasi.<br>
                &copy; <?= $current_year ?> <?= $company_name ?>. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
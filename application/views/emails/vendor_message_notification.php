<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Message from Vendor - E-Procurement BTM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; }
        .header { background-color: #17a2b8; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; }
        .info-box { background-color: #d1ecf1; border-left: 4px solid #17a2b8; padding: 15px; margin: 20px 0; }
        .message-box { background-color: #f8f9fa; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin: 20px 0; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .button { display: inline-block; background-color: #17a2b8; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .button:hover { background-color: #138496; color: white; text-decoration: none; }
        .from-vendor { background-color: #e3f2fd; border-left: 4px solid #2196f3; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💬 New Message from Vendor</h1>
            <p>E-Procurement System BTM</p>
        </div>
        
        <div class="content">
            <p>Dear Procurement Team,</p>
            
            <p>You have received a new message from a vendor in the ongoing negotiation.</p>
            
            <div class="info-box">
                <table width="100%">
                    <tr>
                        <td width="35%"><strong>From Vendor:</strong></td>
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
                        <td><strong>Received:</strong></td>
                        <td><?= date('d F Y H:i') ?> WIB</td>
                    </tr>
                </table>
            </div>
            
            <div class="message-box from-vendor">
                <h4>📩 Message Content</h4>
                <div style="background-color: white; padding: 15px; border-radius: 5px; margin-top: 10px;">
                    <h5 style="margin-top: 0; color: #2196f3;"><?= htmlspecialchars($subject) ?></h5>
                    <p style="margin-bottom: 0; line-height: 1.6;">
                        <?= nl2br(htmlspecialchars($message)) ?>
                    </p>
                </div>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="<?= $negotiation_url ?>" class="button">
                    🔍 View in System & Reply
                </a>
            </div>
            
            <div class="info-box">
                <h4>📝 What to do next:</h4>
                <ul>
                    <li><strong>Review Message:</strong> Read the vendor's message carefully</li>
                    <li><strong>Check Context:</strong> Review negotiation history for context</li>
                    <li><strong>Respond Promptly:</strong> Provide timely feedback to maintain momentum</li>
                    <li><strong>Document Everything:</strong> All communication is logged in the system</li>
                </ul>
            </div>
            
            <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0;">
                <h4>⚡ Quick Response</h4>
                <p>Vendors appreciate prompt responses. Consider logging into the system to review and respond to this message promptly.</p>
            </div>
            
            <p><strong>Important:</strong> Please respond to the vendor through the E-Procurement system to maintain proper documentation and transparency.</p>
            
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
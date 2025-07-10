<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Response Review Result - E-Procurement BTM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; }
        .header { background-color: <?= $review_status === 'accepted' ? '#28a745' : '#dc3545' ?>; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; }
        .info-box { background-color: <?= $review_status === 'accepted' ? '#d4edda' : '#f8d7da' ?>; border-left: 4px solid <?= $review_status === 'accepted' ? '#28a745' : '#dc3545' ?>; padding: 15px; margin: 20px 0; }
        .result-box { background-color: #f8f9fa; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin: 20px 0; text-align: center; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .button { display: inline-block; background-color: <?= $review_status === 'accepted' ? '#28a745' : '#dc3545' ?>; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .button:hover { background-color: <?= $review_status === 'accepted' ? '#218838' : '#c82333' ?>; color: white; text-decoration: none; }
        .accepted-badge { background-color: #28a745; color: white; padding: 8px 15px; border-radius: 20px; font-weight: bold; }
        .rejected-badge { background-color: #dc3545; color: white; padding: 8px 15px; border-radius: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><?= $review_status === 'accepted' ? '✅ Response Accepted' : '❌ Response Requires Revision' ?></h1>
            <p>E-Procurement System BTM</p>
        </div>
        
        <div class="content">
            <p>Dear <strong><?= $vendor_name ?></strong>,</p>
            
            <p>Your response submission has been reviewed by our procurement team.</p>
            
            <div class="info-box">
                <table width="100%">
                    <tr>
                        <td width="35%"><strong>Tender Number:</strong></td>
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
                        <td><strong>Review Date:</strong></td>
                        <td><?= date('d F Y H:i') ?> WIB</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            <span class="<?= $review_status === 'accepted' ? 'accepted-badge' : 'rejected-badge' ?>">
                                <?= $review_status === 'accepted' ? 'ACCEPTED' : 'REQUIRES REVISION' ?>
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
            
            <div class="result-box">
                <?php if ($review_status === 'accepted'): ?>
                    <h3 style="color: #28a745;">🎉 Congratulations!</h3>
                    <p>Your response has been <strong>accepted</strong> by our procurement team. This is a significant step forward in the negotiation process.</p>
                <?php else: ?>
                    <h3 style="color: #dc3545;">📝 Revision Required</h3>
                    <p>Your response requires some <strong>revisions</strong> before it can be accepted. Please review the feedback below and submit an updated response.</p>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($review_notes)): ?>
                <div class="info-box">
                    <h4><?= $review_status === 'accepted' ? '💬 Review Comments:' : '📋 Required Changes:' ?></h4>
                    <p style="margin-bottom: 0; line-height: 1.6; background-color: white; padding: 15px; border-radius: 5px;">
                        <?= nl2br(htmlspecialchars($review_notes)) ?>
                    </p>
                </div>
            <?php endif; ?>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="<?= $negotiation_url ?>" class="button">
                    🔍 View in System
                </a>
            </div>
            
            <div class="info-box">
                <h4><?= $review_status === 'accepted' ? '🎯 Next Steps:' : '⚠️ Action Required:' ?></h4>
                <ul>
                    <?php if ($review_status === 'accepted'): ?>
                        <li><strong>Monitor Progress:</strong> Keep track of negotiation developments</li>
                        <li><strong>Prepare for Next Round:</strong> Be ready for potential follow-up requirements</li>
                        <li><strong>Stay Available:</strong> Respond promptly to any additional requests</li>
                        <li><strong>Documentation:</strong> Ensure all required documents are complete</li>
                    <?php else: ?>
                        <li><strong>Review Feedback:</strong> Carefully read the revision requirements above</li>
                        <li><strong>Update Response:</strong> Modify your submission based on the feedback</li>
                        <li><strong>Resubmit:</strong> Submit your revised response through the system</li>
                        <li><strong>Ask Questions:</strong> Contact procurement if clarification is needed</li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <?php if ($review_status === 'rejected'): ?>
                <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0;">
                    <h4>⏰ Deadline Reminder</h4>
                    <p>Please submit your revised response promptly. Late submissions may affect your participation in the negotiation process.</p>
                </div>
            <?php else: ?>
                <div style="background-color: #d1ecf1; border-left: 4px solid #17a2b8; padding: 15px; margin: 20px 0;">
                    <h4>🚀 Great Progress!</h4>
                    <p>Your acceptance brings you closer to a successful negotiation outcome. Continue maintaining this high standard.</p>
                </div>
            <?php endif; ?>
            
            <p><strong>Important:</strong> All communications and updates should be conducted through the E-Procurement system to ensure transparency and proper documentation.</p>
            
            <p>Best regards,<br>
            <strong>Procurement Team</strong><br>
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
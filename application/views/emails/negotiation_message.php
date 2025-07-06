<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Negosiasi - E-Procurement BTM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; }
        .header { background-color: #f59e0b; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; }
        .info-box { background-color: #fffbeb; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px 0; }
        .message-box { background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin: 20px 0; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .button { display: inline-block; background-color: #f59e0b; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .sender-info { background-color: #e5e7eb; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .message-meta { font-size: 12px; color: #6b7280; margin-bottom: 10px; }
        .attachment-list { background-color: #f3f4f6; border-radius: 5px; padding: 15px; margin: 15px 0; }
        .attachment-item { display: flex; align-items: center; margin: 5px 0; }
        .attachment-icon { margin-right: 10px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💬 Pesan Negosiasi</h1>
            <p>E-Procurement System BTM</p>
        </div>
        
        <div class="content">
            <h2>Pesan Baru dalam Negosiasi</h2>
            
            <div class="info-box">
                <table width="100%">
                    <tr>
                        <td><strong>Nomor Tender:</strong></td>
                        <td><?= $tender_number ?></td>
                    </tr>
                    <tr>
                        <td><strong>Judul Tender:</strong></td>
                        <td><?= $tender_title ?></td>
                    </tr>
                    <tr>
                        <td><strong>Nomor Negosiasi:</strong></td>
                        <td><?= $negotiation_number ?></td>
                    </tr>
                    <?php if(isset($round_number) && !empty($round_number)): ?>
                    <tr>
                        <td><strong>Round:</strong></td>
                        <td><?= $round_number ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
            
            <div class="message-box">
                <div class="sender-info">
                    <strong>Dari:</strong> <?= $sender_name ?> (<?= $sender_role ?>)<br>
                    <strong>Kepada:</strong> <?= $recipient_name ?> (<?= $recipient_role ?>)
                </div>
                
                <div class="message-meta">
                    <strong>Tanggal:</strong> <?= date('d F Y H:i', strtotime($message_date)) ?> WIB<br>
                    <strong>Subjek:</strong> <?= $message_subject ?>
                </div>
                
                <div style="border-top: 1px solid #e5e7eb; padding-top: 15px; margin-top: 15px;">
                    <h4>Isi Pesan:</h4>
                    <div style="line-height: 1.6;">
                        <?= nl2br($message_content) ?>
                    </div>
                </div>
                
                <?php if(isset($attachments) && !empty($attachments)): ?>
                <div class="attachment-list">
                    <h4>📎 Lampiran:</h4>
                    <?php foreach($attachments as $attachment): ?>
                    <div class="attachment-item">
                        <span class="attachment-icon">📄</span>
                        <span><?= $attachment['filename'] ?> (<?= $attachment['filesize'] ?>)</span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if(isset($message_type) && $message_type == 'clarification'): ?>
            <div class="info-box">
                <h4>📝 Clarification Request</h4>
                <p>Pesan ini memerlukan clarification dari Anda. Mohon berikan respon yang lengkap dan jelas.</p>
            </div>
            <?php endif; ?>
            
            <?php if(isset($message_type) && $message_type == 'urgent'): ?>
            <div style="background-color: #fee2e2; border-left: 4px solid #ef4444; padding: 15px; margin: 20px 0;">
                <h4>🚨 Pesan Urgent</h4>
                <p>Pesan ini memerlukan perhatian segera. Mohon berikan respon dalam waktu 24 jam.</p>
            </div>
            <?php endif; ?>
            
            <h3>Cara Merespon:</h3>
            <ul>
                <li>Klik tombol "Balas Pesan" di bawah ini</li>
                <li>Login dengan akun yang terdaftar</li>
                <li>Berikan respon yang jelas dan lengkap</li>
                <li>Lampirkan dokumen jika diperlukan</li>
            </ul>
            
            <p style="text-align: center; margin: 30px 0;">
                <a href="<?= $reply_url ?>" class="button">Balas Pesan</a>
            </p>
            
            <div class="info-box">
                <h4>Informasi Kontak:</h4>
                <p><strong>Procurement Officer:</strong> <?= $procurement_officer ?><br>
                <strong>Email:</strong> <?= $procurement_email ?><br>
                <strong>Telepon:</strong> <?= $procurement_phone ?></p>
            </div>
            
            <p><strong>Catatan:</strong></p>
            <ul>
                <li>Semua komunikasi harus melalui sistem E-Procurement</li>
                <li>Hindari komunikasi di luar sistem untuk menjaga transparansi</li>
                <li>Simpan semua pesan sebagai referensi</li>
            </ul>
            
            <?php if(isset($deadline_reminder) && !empty($deadline_reminder)): ?>
            <div style="background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px 0;">
                <h4>⏰ Pengingat Deadline</h4>
                <p><?= $deadline_reminder ?></p>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="footer">
            <p><strong>Bank Tabungan Mandiri</strong><br>
            Jl. Surya Sumantri No. 61, Bandung<br>
            Telepon: (022) 2789-0000 | Website: www.btm.com</p>
            <p style="font-size: 10px; color: #999;">
                Email ini dikirim secara otomatis oleh sistem E-Procurement BTM.<br>
                Mohon tidak membalas email ini secara langsung. Gunakan sistem E-Procurement untuk merespon.
            </p>
        </div>
    </div>
</body>
</html>
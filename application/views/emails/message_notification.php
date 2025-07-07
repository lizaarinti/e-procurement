<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Baru - E-Procurement BTM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; }
        .header { background-color: #0066cc; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; }
        .info-box { background-color: #e3f2fd; border-left: 4px solid #0066cc; padding: 15px; margin: 20px 0; }
        .message-box { background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin: 20px 0; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .button { display: inline-block; background-color: #0066cc; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Pesan Baru dalam Negosiasi</h1>
            <p>E-Procurement System BTM</p>
        </div>
        
        <div class="content">
            <p>Kepada Yth. <strong><?= $vendor_name ?></strong>,</p>
            
            <p>Anda menerima pesan baru dalam negosiasi tender:</p>
            
            <div class="info-box">
                <table width="100%">
                    <tr>
                        <td width="40%"><strong>Nomor Tender:</strong></td>
                        <td><?= $tender_number ?></td>
                    </tr>
                    <tr>
                        <td><strong>Nama Tender:</strong></td>
                        <td><?= $tender_name ?></td>
                    </tr>
                </table>
            </div>
            
            <div class="message-box">
                <h3><?= $subject ?></h3>
                <p style="line-height: 1.6;">
                    <?= nl2br(htmlspecialchars($message)) ?>
                </p>
            </div>
            
            <p><strong>Silakan login ke sistem untuk merespon pesan ini:</strong></p>
            
            <p style="text-align: center; margin: 30px 0;">
                <a href="<?= $negotiation_url ?>" class="button">Lihat Pesan di Sistem</a>
            </p>
            
            <div class="info-box">
                <h4>Catatan Penting:</h4>
                <ul>
                    <li>Semua komunikasi harus melalui sistem E-Procurement</li>
                    <li>Hindari komunikasi di luar sistem untuk menjaga transparansi</li>
                    <li>Mohon respon dalam waktu 24 jam untuk pesan urgent</li>
                </ul>
            </div>
            
            <p>Jika Anda memiliki pertanyaan, silakan hubungi tim procurement melalui sistem.</p>
            
            <p>Terima kasih atas partisipasi Anda.</p>
            
            <p>Hormat kami,<br>
            <strong>Tim Procurement</strong><br>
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
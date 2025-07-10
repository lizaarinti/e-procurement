<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Round Negosiasi Baru - E-Procurement BTM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; }
        .header { background-color: #059669; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; }
        .info-box { background-color: #f0f9ff; border-left: 4px solid #059669; padding: 15px; margin: 20px 0; }
        .alert-box { background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px 0; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .button { display: inline-block; background-color: #059669; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .deadline { color: #dc3545; font-weight: bold; font-size: 16px; }
        .round-number { background-color: #059669; color: white; padding: 8px 16px; border-radius: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Round Negosiasi Baru</h1>
            <p>E-Procurement System BTM</p>
        </div>
        
        <div class="content">
            <div style="text-align: center; margin: 20px 0;">
                <span class="round-number">ROUND <?= $round_number ?></span>
            </div>
            
            <h2>Negosiasi Round Baru Telah Dimulai</h2>
            
            <p>Kepada Yth. <strong><?= $vendor_name ?></strong>,</p>
            
            <p>Round negosiasi baru telah dimulai untuk tender berikut:</p>
            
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
                        <td><strong>Round:</strong></td>
                        <td><?= $round_number ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tipe Round:</strong></td>
                        <td><?= $round_type ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Mulai:</strong></td>
                        <td><?= date('d F Y H:i', strtotime($round_start_date)) ?> WIB</td>
                    </tr>
                    <tr>
                        <td><strong>Batas Waktu Respon:</strong></td>
                        <td><span class="deadline"><?= date('d F Y H:i', strtotime($round_end_date)) ?> WIB</span></td>
                    </tr>
                </table>
            </div>
            
            <?php if(isset($round_description) && !empty($round_description)): ?>
            <div class="info-box">
                <h4>Instruksi untuk Round Ini:</h4>
                <p><?= nl2br($round_description) ?></p>
            </div>
            <?php endif; ?>
            
            <?php if(isset($current_position) && !empty($current_position)): ?>
            <div class="alert-box">
                <h4>Posisi Anda Saat Ini:</h4>
                <p><strong>Ranking:</strong> <?= $current_position ?><br>
                <strong>Harga Terakhir:</strong> Rp <?= number_format($last_price, 0, ',', '.') ?></p>
            </div>
            <?php endif; ?>
            
            <h3>Yang Perlu Anda Lakukan:</h3>
            <ul>
                <li>Review instruksi round dengan cermat</li>
                <li>Persiapkan revisi penawaran jika diperlukan</li>
                <li>Submit respon sebelum batas waktu berakhir</li>
                <li>Upload dokumen pendukung yang diminta</li>
                <li>Gunakan sistem messaging untuk pertanyaan</li>
            </ul>
            
            <?php if(isset($requirements) && !empty($requirements)): ?>
            <div class="info-box">
                <h4>Persyaratan Khusus:</h4>
                <ul>
                    <?php foreach($requirements as $requirement): ?>
                    <li><?= $requirement ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <p style="text-align: center; margin: 30px 0;">
                <a href="<?= $round_url ?>" class="button">Akses Round Negosiasi</a>
            </p>
            
            <div class="alert-box">
                <h4>⚠️ Peringatan Penting:</h4>
                <ul>
                    <li>Respon harus diterima sebelum <strong class="deadline"><?= date('d F Y H:i', strtotime($round_end_date)) ?> WIB</strong></li>
                    <li>Keterlambatan akan mengakibatkan diskualifikasi</li>
                    <li>Pastikan semua dokumen telah terupload dengan benar</li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>Bank Tabungan Mandiri</strong><br>
            Jl. Surya Sumantri No. 61, Bandung<br>
            Telepon: (022) 2789-0000 | Website: www.btm.com</p>
            <p style="font-size: 10px; color: #999;">
                Email ini dikirim secara otomatis oleh sistem E-Procurement BTM.<br>
                Mohon tidak membalas email ini.
            </p>
        </div>
    </div>
</body>
</html>
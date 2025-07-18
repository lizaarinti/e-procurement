<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Negosiasi - E-Procurement BTM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; }
        .header { background-color: #1e3a8a; color: white; padding: 20px; text-align: center; }
        .logo { max-height: 50px; }
        .content { padding: 30px; }
        .info-box { background-color: #f8f9fa; border-left: 4px solid #1e3a8a; padding: 15px; margin: 20px 0; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .button { display: inline-block; background-color: #1e3a8a; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .deadline { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Undangan Negosiasi</h1>
            <p>E-Procurement System BTM</p>
        </div>
        
        <div class="content">
            <h2>Selamat datang di Sesi Negosiasi</h2>
            
            <p>Kepada Yth. <strong><?= $vendor_name ?></strong>,</p>
            
            <p>Kami mengundang Anda untuk berpartisipasi dalam sesi negosiasi untuk tender berikut:</p>
            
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
                        <td><strong>Jenis Pengadaan:</strong></td>
                        <td>
                            <span class="badge" style="background-color: #28a745; color: white; padding: 4px 8px; border-radius: 4px;">
                                <?php 
                                    if (isset($tender_type)) {
                                        if ($tender_type === 'jasa_konsultasi') {
                                            echo 'Jasa Konsultasi';
                                        } elseif ($tender_type === 'jasa_konstruksi' || $tender_type === 'jasa_kontruksi') {
                                            echo 'Jasa Konstruksi';
                                        } else {
                                            echo ucwords(str_replace('_', ' ', $tender_type));
                                        }
                                    } else {
                                        echo 'Barang/Jasa';
                                    }
                                ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Nomor Negosiasi:</strong></td>
                        <td><?= $negotiation_number ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Mulai:</strong></td>
                        <td><?= date('d F Y H:i', strtotime($start_date)) ?> WIB</td>
                    </tr>
                    <tr>
                        <td><strong>Batas Waktu:</strong></td>
                        <td><span class="deadline"><?= date('d F Y H:i', strtotime($end_date)) ?> WIB</span></td>
                    </tr>
                </table>
            </div>
            
            <h3>Instruksi Negosiasi:</h3>
            <ul>
                <li>Negosiasi dilakukan dalam beberapa round</li>
                <li>Setiap round memiliki deadline yang harus dipatuhi</li>
                <li>Anda dapat merevisi penawaran harga dan syarat komersial</li>
                <?php if (isset($tender_type) && ($tender_type === 'jasa_konsultasi')): ?>
                    <li>Pastikan proposal teknis dan metodologi konsultasi telah disiapkan</li>
                    <li>Siapkan rincian tim konsultan dan CV anggota tim</li>
                    <li>Persiapkan jadwal pelaksanaan konsultasi yang realistis</li>
                <?php elseif (isset($tender_type) && ($tender_type === 'jasa_konstruksi' || $tender_type === 'jasa_kontruksi')): ?>
                    <li>Pastikan dokumen teknis dan desain konstruksi telah disiapkan</li>
                    <li>Siapkan RAB (Rencana Anggaran Biaya) yang detail</li>
                    <li>Persiapkan jadwal pelaksanaan konstruksi dan metode pelaksanaan</li>
                    <li>Sertakan dokumen K3 dan sertifikasi perusahaan konstruksi</li>
                <?php else: ?>
                    <li>Pastikan spesifikasi teknis produk sesuai kebutuhan</li>
                    <li>Siapkan dokumen garansi dan dukungan teknis</li>
                <?php endif; ?>
                <li>Komunikasi dilakukan melalui sistem messaging</li>
                <li>Pastikan dokumen pendukung telah disiapkan</li>
            </ul>
            
            <div class="info-box">
                <h4>Informasi Kontak:</h4>
                <p><strong>Procurement Officer:</strong> <?= $procurement_officer ?><br>
                <strong>Email:</strong> <?= $procurement_email ?><br>
                <strong>Telepon:</strong> <?= $procurement_phone ?></p>
            </div>
            
            <p style="text-align: center; margin: 30px 0;">
                <a href="<?= $negotiation_url ?>" class="button">Akses Halaman Negosiasi</a>
            </p>
            
            <p><strong>Catatan Penting:</strong></p>
            <ul>
                <li>Pastikan Anda login dengan akun vendor yang terdaftar</li>
                <li>Simpan email ini sebagai referensi</li>
                <li>Hubungi procurement officer jika ada pertanyaan</li>
            </ul>
        </div>
        
        <div class="footer">
            <p><strong>Bakti Timah Medika</strong><br>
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
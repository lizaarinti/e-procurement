<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Negosiasi Selesai - E-Procurement BTM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; }
        .header { background-color: #dc2626; color: white; padding: 20px; text-align: center; }
        .header.winner { background-color: #059669; }
        .content { padding: 30px; }
        .info-box { background-color: #f3f4f6; border-left: 4px solid #dc2626; padding: 15px; margin: 20px 0; }
        .winner-box { background-color: #d1fae5; border-left: 4px solid #059669; padding: 15px; margin: 20px 0; }
        .summary-box { background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px 0; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .button { display: inline-block; background-color: #dc2626; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .button.winner { background-color: #059669; }
        .results-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .results-table th, .results-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .results-table th { background-color: #f8f9fa; }
        .rank-1 { background-color: #d1fae5; font-weight: bold; }
        .rank-2 { background-color: #fef3c7; }
        .rank-3 { background-color: #fee2e2; }
        .winner-badge { background-color: #059669; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header <?= $is_winner ? 'winner' : '' ?>">
            <h1><?= $is_winner ? '🏆 Selamat! Anda Pemenang' : '📋 Negosiasi Selesai' ?></h1>
            <p>E-Procurement System BTM</p>
        </div>
        
        <div class="content">
            <h2>Negosiasi Telah Selesai</h2>
            
            <p>Kepada Yth. <strong><?= $vendor_name ?></strong>,</p>
            
            <p>Negosiasi untuk tender berikut telah selesai:</p>
            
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
                    <tr>
                        <td><strong>Total Rounds:</strong></td>
                        <td><?= $total_rounds ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Selesai:</strong></td>
                        <td><?= date('d F Y H:i', strtotime($completion_date)) ?> WIB</td>
                    </tr>
                </table>
            </div>
            
            <?php if($is_winner): ?>
            <div class="winner-box">
                <h3>🎉 Selamat!</h3>
                <p><strong>Anda telah terpilih sebagai pemenang negosiasi!</strong></p>
                <p>Penawaran final Anda telah diterima dengan nilai:</p>
                <p style="font-size: 24px; font-weight: bold; color: #059669; text-align: center;">
                    Rp <?= number_format($final_price, 0, ',', '.') ?>
                </p>
            </div>
            <?php endif; ?>
            
            <h3>Hasil Akhir Negosiasi:</h3>
            <table class="results-table">
                <thead>
                    <tr>
                        <th>Ranking</th>
                        <th>Vendor</th>
                        <th>Harga Final</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($final_results as $i => $result): ?>
                    <tr class="<?= $i == 0 ? 'rank-1' : ($i == 1 ? 'rank-2' : ($i == 2 ? 'rank-3' : '')) ?>">
                        <td><?= $i + 1 ?></td>
                        <td>
                            <?= $result->vendor_name ?? $result->company_name ?>
                            <?php if($i == 0): ?>
                            <span class="winner-badge">PEMENANG</span>
                            <?php endif; ?>
                        </td>
                        <td>Rp <?= number_format($result->final_price ?? 0, 0, ',', '.') ?></td>
                        <td><?= $result->status ?? 'Active' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="summary-box">
                <h4>Ringkasan Partisipasi Anda:</h4>
                <table width="100%">
                    <tr>
                        <td><strong>Posisi Akhir:</strong></td>
                        <td><?= $your_final_rank ?></td>
                    </tr>
                    <tr>
                        <td><strong>Harga Awal:</strong></td>
                        <td>Rp <?= number_format($your_initial_price, 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Harga Akhir:</strong></td>
                        <td>Rp <?= number_format($your_final_price, 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Penurunan:</strong></td>
                        <td>Rp <?= number_format($your_price_reduction, 0, ',', '.') ?> (<?= $your_reduction_percentage ?>%)</td>
                    </tr>
                    <tr>
                        <td><strong>Total Respon:</strong></td>
                        <td><?= $your_total_responses ?> kali</td>
                    </tr>
                </table>
            </div>
            
            <?php if($is_winner): ?>
            <h3>Langkah Selanjutnya:</h3>
            <ul>
                <li>Anda akan dihubungi oleh tim procurement untuk proses kontrak</li>
                <li>Siapkan dokumen-dokumen yang diperlukan untuk penandatanganan</li>
                <li>Pastikan ketersediaan barang/jasa sesuai dengan penawaran</li>
                <li>Tunggu Purchase Order (PO) dari BTM</li>
            </ul>
            
            <div class="winner-box">
                <h4>Dokumen yang Perlu Disiapkan:</h4>
                <ul>
                    <li>Surat Penawaran Final</li>
                    <li>Dokumen perusahaan terbaru</li>
                    <li>Jaminan pelaksanaan (jika diperlukan)</li>
                    <li>Dokumen teknis pendukung</li>
                </ul>
            </div>
            <?php else: ?>
            <h3>Terima Kasih atas Partisipasi Anda</h3>
            <p>Meskipun belum berhasil memenangkan negosiasi kali ini, kami menghargai partisipasi dan profesionalisme Anda.</p>
            <ul>
                <li>Tetap pantau tender-tender berikutnya</li>
                <li>Pelajari feedback dari negosiasi ini</li>
                <li>Tingkatkan kompetitivitas penawaran</li>
                <li>Hubungi kami untuk informasi tender mendatang</li>
            </ul>
            <?php endif; ?>
            
            <p style="text-align: center; margin: 30px 0;">
                <a href="<?= $negotiation_detail_url ?>" class="button <?= $is_winner ? 'winner' : '' ?>">
                    Lihat Detail Lengkap
                </a>
            </p>
            
            <div class="info-box">
                <h4>Informasi Kontak:</h4>
                <p><strong>Procurement Officer:</strong> <?= $procurement_officer ?><br>
                <strong>Email:</strong> <?= $procurement_email ?><br>
                <strong>Telepon:</strong> <?= $procurement_phone ?></p>
            </div>
            
            <?php if(isset($evaluation_notes) && !empty($evaluation_notes)): ?>
            <div class="summary-box">
                <h4>Catatan Evaluasi:</h4>
                <p><?= nl2br($evaluation_notes) ?></p>
            </div>
            <?php endif; ?>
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
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respon Negosiasi Diterima - E-Procurement BTM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; }
        .header { background-color: #7c3aed; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; }
        .info-box { background-color: #f3f4f6; border-left: 4px solid #7c3aed; padding: 15px; margin: 20px 0; }
        .success-box { background-color: #d1fae5; border-left: 4px solid #10b981; padding: 15px; margin: 20px 0; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .button { display: inline-block; background-color: #7c3aed; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .price-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .price-table th, .price-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .price-table th { background-color: #f8f9fa; }
        .price-change { font-weight: bold; }
        .price-down { color: #10b981; }
        .price-up { color: #ef4444; }
        .price-same { color: #6b7280; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Respon Negosiasi Diterima</h1>
            <p>E-Procurement System BTM</p>
        </div>
        
        <div class="content">
            <div class="success-box">
                <h3>✅ Respon Berhasil Diterima</h3>
                <p>Respon negosiasi dari vendor telah diterima dan siap untuk direview.</p>
            </div>
            
            <h2>Detail Respon Negosiasi</h2>
            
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
                        <td><strong>Vendor:</strong></td>
                        <td><?= $vendor_name ?></td>
                    </tr>
                    <tr>
                        <td><strong>Round:</strong></td>
                        <td><?= $round_number ?></td>
                    </tr>
                    <tr>
                        <td><strong>Waktu Submit:</strong></td>
                        <td><?= date('d F Y H:i', strtotime($submit_date)) ?> WIB</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td><?= $response_status ?></td>
                    </tr>
                </table>
            </div>
            
            <h3>Perubahan Harga:</h3>
            <table class="price-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Harga Sebelumnya</th>
                        <th>Harga Baru</th>
                        <th>Perubahan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($price_changes as $change): ?>
                    <tr>
                        <td><?= $change['item_name'] ?></td>
                        <td>Rp <?= number_format($change['old_price'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($change['new_price'], 0, ',', '.') ?></td>
                        <td class="price-change <?= $change['change_class'] ?>">
                            <?= $change['change_text'] ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: #f8f9fa; font-weight: bold;">
                        <td>Total</td>
                        <td>Rp <?= number_format($total_old_price, 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($total_new_price, 0, ',', '.') ?></td>
                        <td class="price-change <?= $total_change_class ?>">
                            <?= $total_change_text ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
            
            <?php if(isset($commercial_terms) && !empty($commercial_terms)): ?>
            <h3>Perubahan Syarat Komersial:</h3>
            <div class="info-box">
                <?php foreach($commercial_terms as $term): ?>
                <p><strong><?= $term['term_name'] ?>:</strong> <?= $term['term_value'] ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            
            <?php if(isset($response_notes) && !empty($response_notes)): ?>
            <h3>Catatan Vendor:</h3>
            <div class="info-box">
                <p><?= nl2br($response_notes) ?></p>
            </div>
            <?php endif; ?>
            
            <?php if(isset($documents) && !empty($documents)): ?>
            <h3>Dokumen yang Diupload:</h3>
            <div class="info-box">
                <ul>
                    <?php foreach($documents as $doc): ?>
                    <li><?= $doc['document_name'] ?> (<?= $doc['file_size'] ?>)</li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <h3>Langkah Selanjutnya:</h3>
            <ul>
                <li>Review respon vendor secara menyeluruh</li>
                <li>Evaluasi perubahan harga dan syarat komersial</li>
                <li>Periksa dokumen pendukung yang diupload</li>
                <li>Buat keputusan untuk approve/reject respon</li>
                <li>Lanjutkan ke round berikutnya jika diperlukan</li>
            </ul>
            
            <p style="text-align: center; margin: 30px 0;">
                <a href="<?= $review_url ?>" class="button">Review Respon Negosiasi</a>
            </p>
            
            <div class="info-box">
                <h4>Informasi Tambahan:</h4>
                <p><strong>Procurement Officer:</strong> <?= $procurement_officer ?><br>
                <strong>Target Deadline:</strong> <?= date('d F Y H:i', strtotime($round_end_date)) ?> WIB<br>
                <strong>Sisa Waktu:</strong> <?= $remaining_time ?></p>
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
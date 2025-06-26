ERROR - 2025-06-26 14:42:18 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:42:18 --> Config Class Initialized
INFO - 2025-06-26 14:42:18 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:42:18 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:42:18 --> Utf8 Class Initialized
INFO - 2025-06-26 14:42:18 --> URI Class Initialized
INFO - 2025-06-26 14:42:18 --> Router Class Initialized
INFO - 2025-06-26 14:42:18 --> Output Class Initialized
INFO - 2025-06-26 14:42:18 --> Security Class Initialized
DEBUG - 2025-06-26 14:42:18 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:42:18 --> Input Class Initialized
INFO - 2025-06-26 14:42:18 --> Language Class Initialized
INFO - 2025-06-26 14:42:18 --> Loader Class Initialized
INFO - 2025-06-26 14:42:18 --> Helper loaded: url_helper
INFO - 2025-06-26 14:42:18 --> Helper loaded: form_helper
INFO - 2025-06-26 14:42:18 --> Helper loaded: file_helper
INFO - 2025-06-26 14:42:18 --> Helper loaded: security_helper
INFO - 2025-06-26 14:42:18 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:42:18 --> Helper loaded: date_helper
INFO - 2025-06-26 14:42:18 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:42:18 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:42:18 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:42:18 --> Helper loaded: log_helper
INFO - 2025-06-26 14:42:18 --> Database Driver Class Initialized
INFO - 2025-06-26 14:42:18 --> Email Class Initialized
DEBUG - 2025-06-26 14:42:18 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:42:18 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:42:18 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:42:18 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:42:18 --> Cart Class Initialized
INFO - 2025-06-26 14:42:18 --> Upload Class Initialized
INFO - 2025-06-26 14:42:18 --> Model "M_App" initialized
INFO - 2025-06-26 14:42:18 --> Controller Class Initialized
INFO - 2025-06-26 14:42:18 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:42:18 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:42:18 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:42:18 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:42:18 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:42:18 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:42:18 --> === SUBMIT SIGNATURE DEBUG START ===
INFO - 2025-06-26 14:42:18 --> POST data: {"id_pengajuan_ttd":"SnBLcmk5QnZ6SGF1b1JKckEwZ2N2UT09","signature_type":"vp_finance","ttd_canvas":"BASE64_DATA_5422_CHARS"}
INFO - 2025-06-26 14:42:18 --> User role: VP
INFO - 2025-06-26 14:42:18 --> FILES data: {"file_tanda_tangan":{"name":"","type":"","tmp_name":"","error":4,"size":0}}
INFO - 2025-06-26 14:42:18 --> SIGNATURE TYPE: Canvas drawing detected
INFO - 2025-06-26 14:42:18 --> Saving canvas to: ./uploads/ttd/685cf9dab82d2.png
INFO - 2025-06-26 14:42:18 --> Canvas data size: 4050 bytes
INFO - 2025-06-26 14:42:18 --> Canvas signature saved successfully
INFO - 2025-06-26 14:42:18 --> - File: ./uploads/ttd/685cf9dab82d2.png
INFO - 2025-06-26 14:42:18 --> - Size: 4050 bytes
INFO - 2025-06-26 14:42:18 --> - MIME: image/png
INFO - 2025-06-26 14:42:18 --> - Dimensions: 420x150
INFO - 2025-06-26 14:42:18 --> - Type: image/png
INFO - 2025-06-26 14:42:18 --> Role processing: role=VP, signature_type=vp_finance, final_ttdBy=vp_finance
INFO - 2025-06-26 14:42:18 --> Database insert data: {"id_pengajuan_pembelian_investasi_sig":"TTD_1","id_pengajuan_pembelian_investasi":"BK_18","nm_sig":"vp_finance","is_sig":1,"tanggal_sig":"2025-06-26 14:42:18","sig_by":"vp_finance","nm_file_sig":"685cf9dab82d2.png","tipe_sig":"goresan"}
INFO - 2025-06-26 14:42:18 --> Inserting signature to database...
INFO - 2025-06-26 14:42:18 --> DATABASE INSERT SUCCESS: Signature saved to database
INFO - 2025-06-26 14:42:18 --> Insert ID: 1
INFO - 2025-06-26 14:42:18 --> Last query: INSERT INTO `pengajuan_pembelian_investasi_sig` (`id_pengajuan_pembelian_investasi_sig`, `id_pengajuan_pembelian_investasi`, `nm_sig`, `is_sig`, `tanggal_sig`, `sig_by`, `nm_file_sig`, `tipe_sig`) VALUES ('TTD_1', 'BK_18', 'vp_finance', 1, '2025-06-26 14:42:18', 'vp_finance', '685cf9dab82d2.png', 'goresan')
INFO - 2025-06-26 14:42:18 --> Starting Excel processing...
INFO - 2025-06-26 14:42:18 --> === COMPREHENSIVE SIGNATURE DEBUG START ===
INFO - 2025-06-26 14:42:18 --> Input parameters: fileName=685cf9dab82d2.png, id=BK_18, sig_by=vp_finance
INFO - 2025-06-26 14:42:18 --> STEP 1 PASSED: Role validation OK
INFO - 2025-06-26 14:42:18 --> STEP 2 PASSED: Pengajuan data found: {"id_pengajuan_pembelian_investasi":"BK_18","perusahaan":"Testing Perusahaan","direktur":"testing direktur","nik":"14073778292","investasi":"Danantara","id_klasifikasi":"7","sifat":"1","nilai_investasi":"100000","wilayah_operasi":"Testing Wilayah Operasi","unit_bisnis":"Testing Unit Bisnis","justifikasi":"Justifikasi Usulan Investasi","pajak":"2","unit_layanan":"Testing Unit Layanan","tahun_anggaran":"2025","file_fsnbd":"fsnbd_20250626_143558.xlsx","equity":"2","kurs":"20000","interest_rate":"2.00","usia_ekonomis":"2","company_tax":"2","jumlah_unit":"200","waktu_pengerjaan":"2 bulan","bagian":"Testing Bagian","mata_anggaran":"Testing Mata Anggaran","pr_number":"PR Number 17","jenis_pengadaan":"jasa_kontruksi","status":"disetujui","total_pengajuan":null,"catatan":"-","is_approve_admin":null,"is_approve_cpi":null,"is_approve_direktur":null,"authority_coverage":null,"catatan_approval_direktur":null,"id_keekonomian":"KK_18","npv":"testing","irr":"testing","pp":"testing","pi":"testing","file_fs":"","file_pr":"","file_spesifikasi":"file_spesifikasi_20250626_144117.pdf","file_additional":"file_additional_20250626_144117.pdf","id_pengajuan_pembelian_non_investasi":"BK_39","non_investasi_status":"disetujui","non_investasi_location":"PT. BAKTI TIMAH MEDIKA","non_investasi_address":"Jl. Jend. Sudirman 51 B Pangkalpinang","non_investasi_jenis_pengadaan":"jasa_konsultasi","non_investasi_delivery_date":"2025-06-26","non_investasi_no_order":"0000233","non_investasi_order_text":"testing","non_investasi_pr_number":"10","non_investasi_document_date":"2025-06-26","non_investasi_recepient":"TESTING","non_investasi_requisitioner":"Linda","non_investasi_pemohon":"Bahari","non_investasi_jabatan_pemohon":"Manajer IT","non_investasi_penyetuju":"Linda","non_investasi_jabatan_penyetuju":"Manaejer"}
INFO - 2025-06-26 14:42:18 --> STEP 3 PASSED: PhpSpreadsheet loaded successfully from third_party/vendor
INFO - 2025-06-26 14:42:18 --> STEP 4: Checking Excel file at: ./uploads/investasi/fsnbd_20250626_143558.xlsx
INFO - 2025-06-26 14:42:18 --> STEP 4 PASSED: Excel file exists, size: 2114748 bytes, permissions: 0644
INFO - 2025-06-26 14:42:18 --> STEP 5: Checking signature file at: ./uploads/ttd/685cf9dab82d2.png
INFO - 2025-06-26 14:42:18 --> STEP 5 PASSED: Signature file exists
INFO - 2025-06-26 14:42:18 --> - Size: 4050 bytes
INFO - 2025-06-26 14:42:18 --> - MIME type: image/png
INFO - 2025-06-26 14:42:18 --> - Image dimensions: {"0":420,"1":150,"2":3,"3":"width=\"420\" height=\"150\"","bits":8,"mime":"image\/png"}
INFO - 2025-06-26 14:42:18 --> STEP 6: Loading Excel file with PhpSpreadsheet
INFO - 2025-06-26 14:42:26 --> STEP 6 PASSED: Excel loaded successfully in 7.36 seconds
INFO - 2025-06-26 14:42:26 --> STEP 7: Analyzing Excel sheets
INFO - 2025-06-26 14:42:26 --> Available sheets: ["00 Informasi","Investment Cost","Market","Tarif","Asumsi Umum","M-DBase","Revenue","Cost","NPV","CBA","Cost Adj. Risk","NPV Adj. Risk","RAB","Loan","FAI 01","FAI 02","FAI 03","FAI 04","FAI 05","Panduan Umum","FormRRProject","RRE","Kertas Kerja","Risk Treatment","Score RR"]
INFO - 2025-06-26 14:42:26 --> Sheet '00 Informasi': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'Investment Cost': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'Market': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'Tarif': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'Asumsi Umum': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'M-DBase': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'Revenue': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'Cost': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'NPV': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'CBA': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'Cost Adj. Risk': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'NPV Adj. Risk': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'RAB': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'Loan': AY1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'FAI 01': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'FAI 02': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'FAI 03': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'FAI 04': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'FAI 05': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'Panduan Umum': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'FormRRProject': AC1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'RRE': AR1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'Kertas Kerja': AU1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> Sheet 'Risk Treatment': BA1114 (rows: 1114)
INFO - 2025-06-26 14:42:26 --> Sheet 'Score RR': Z1000 (rows: 1000)
INFO - 2025-06-26 14:42:26 --> STEP 7 PASSED: Found 25 sheets
INFO - 2025-06-26 14:42:26 --> STEP 8: Checking coordinate mapping for role: vp_finance
INFO - 2025-06-26 14:42:26 --> Using correct signature coordinates for FAI sheets only
INFO - 2025-06-26 14:42:26 --> Correct coordinates mapping: {"FAI 01":{"vp_finance":"D59","vp_business_development_marketing":"N43","direktur":"M53"},"FAI 02":{"vp_finance":"I44","direktur":"M44"},"FAI 03":{"direktur":"M22"},"FAI 04":{"direktur":"P29"},"FAI 05":{"vp_finance":"D37","vp_business_development_marketing":"M30","direktur":"M37"}}
INFO - 2025-06-26 14:42:26 --> Found target sheet: 'FAI 01' with coordinate 'D59' for role 'vp_finance'
INFO - 2025-06-26 14:42:26 --> Found target sheet: 'FAI 02' with coordinate 'I44' for role 'vp_finance'
INFO - 2025-06-26 14:42:26 --> Found target sheet: 'FAI 05' with coordinate 'D37' for role 'vp_finance'
INFO - 2025-06-26 14:42:26 --> Final coordinates for role vp_finance: {"FAI 01":"D59","FAI 02":"I44","FAI 05":"D37"}
INFO - 2025-06-26 14:42:26 --> STEP 8 PASSED: Found coordinates for 3 FAI sheets
INFO - 2025-06-26 14:42:26 --> STEP 9: Validating FAI sheet names and coordinates
INFO - 2025-06-26 14:42:26 --> Sheet 'FAI 01' coordinate 'D59' is valid (current value: '')
INFO - 2025-06-26 14:42:26 --> Sheet 'FAI 02' coordinate 'I44' is valid (current value: '')
INFO - 2025-06-26 14:42:26 --> Sheet 'FAI 05' coordinate 'D37' is valid (current value: '')
INFO - 2025-06-26 14:42:26 --> STEP 9 PASSED: Found 3 valid FAI placements
INFO - 2025-06-26 14:42:26 --> STEP 10: Inserting signatures to FAI sheets only
INFO - 2025-06-26 14:42:26 --> Adding signature to FAI sheet 'FAI 01' at coordinate 'D59'
INFO - 2025-06-26 14:42:26 --> Signature #1 added successfully to FAI sheet 'FAI 01' at 'D59'
INFO - 2025-06-26 14:42:26 --> Drawing properties: Name='Digital_Signature_vp_finance_685cf9e21fc6c', Size=250x89, Offset=(5,5)
INFO - 2025-06-26 14:42:26 --> Adding signature to FAI sheet 'FAI 02' at coordinate 'I44'
INFO - 2025-06-26 14:42:26 --> Signature #2 added successfully to FAI sheet 'FAI 02' at 'I44'
INFO - 2025-06-26 14:42:26 --> Drawing properties: Name='Digital_Signature_vp_finance_685cf9e21fd8d', Size=250x89, Offset=(5,5)
INFO - 2025-06-26 14:42:26 --> Adding signature to FAI sheet 'FAI 05' at coordinate 'D37'
INFO - 2025-06-26 14:42:26 --> Signature #3 added successfully to FAI sheet 'FAI 05' at 'D37'
INFO - 2025-06-26 14:42:26 --> Drawing properties: Name='Digital_Signature_vp_finance_685cf9e21fe2a', Size=250x89, Offset=(5,5)
INFO - 2025-06-26 14:42:26 --> STEP 10 PASSED: Added 3 signatures to FAI sheets
INFO - 2025-06-26 14:42:26 --> STEP 11: Saving Excel file with FAI signatures
INFO - 2025-06-26 14:42:26 --> Backup created: ./uploads/investasi/backup_1750923746_fsnbd_20250626_143558.xlsx
INFO - 2025-06-26 14:42:27 --> STEP 11 PASSED: File saved successfully in 1.69 seconds
INFO - 2025-06-26 14:42:27 --> Original size: 2114748 bytes, New size: 2114748 bytes
INFO - 2025-06-26 14:42:27 --> STEP 12: Verifying saved file
INFO - 2025-06-26 14:42:42 --> STEP 12 PASSED: File verification successful
INFO - 2025-06-26 14:42:42 --> Verified sheets: ["00 Informasi","Investment Cost","Market","Tarif","Asumsi Umum","M-DBase","Revenue","Cost","NPV","CBA","Cost Adj. Risk","NPV Adj. Risk","RAB","Loan","FAI 01","FAI 02","FAI 03","FAI 04","FAI 05","Panduan Umum","FormRRProject","RRE","Kertas Kerja","Risk Treatment","Score RR"]
INFO - 2025-06-26 14:42:42 --> FAI sheets in verified file: ["FAI 01","FAI 02","FAI 03","FAI 04","FAI 05"]
INFO - 2025-06-26 14:42:42 --> STEP 13: Cleaning up memory
INFO - 2025-06-26 14:42:42 --> STEP 13 PASSED: Memory cleanup completed
INFO - 2025-06-26 14:42:42 --> Total process time: 23.55 seconds, Peak memory: 137 MB
INFO - 2025-06-26 14:42:42 --> Summary: Added 3 signatures to FAI sheets for role 'vp_finance'
INFO - 2025-06-26 14:42:42 --> === COMPREHENSIVE SIGNATURE DEBUG SUCCESS ===
INFO - 2025-06-26 14:42:42 --> EXCEL PROCESSING SUCCESS: ./uploads/investasi/fsnbd_20250626_143558.xlsx
INFO - 2025-06-26 14:42:42 --> === SUBMIT SIGNATURE SUCCESS (23.57s) ===
INFO - 2025-06-26 14:42:42 --> Final output sent to browser
DEBUG - 2025-06-26 14:42:42 --> Total execution time: 23.5996
ERROR - 2025-06-26 14:42:44 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:42:44 --> Config Class Initialized
INFO - 2025-06-26 14:42:44 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:42:44 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:42:44 --> Utf8 Class Initialized
INFO - 2025-06-26 14:42:44 --> URI Class Initialized
INFO - 2025-06-26 14:42:44 --> Router Class Initialized
INFO - 2025-06-26 14:42:44 --> Output Class Initialized
INFO - 2025-06-26 14:42:44 --> Security Class Initialized
DEBUG - 2025-06-26 14:42:44 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:42:44 --> Input Class Initialized
INFO - 2025-06-26 14:42:44 --> Language Class Initialized
INFO - 2025-06-26 14:42:44 --> Loader Class Initialized
INFO - 2025-06-26 14:42:44 --> Helper loaded: url_helper
INFO - 2025-06-26 14:42:44 --> Helper loaded: form_helper
INFO - 2025-06-26 14:42:44 --> Helper loaded: file_helper
INFO - 2025-06-26 14:42:44 --> Helper loaded: security_helper
INFO - 2025-06-26 14:42:44 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:42:44 --> Helper loaded: date_helper
INFO - 2025-06-26 14:42:44 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:42:44 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:42:44 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:42:44 --> Helper loaded: log_helper
INFO - 2025-06-26 14:42:44 --> Database Driver Class Initialized
INFO - 2025-06-26 14:42:44 --> Email Class Initialized
DEBUG - 2025-06-26 14:42:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:42:44 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:42:44 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:42:44 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:42:44 --> Cart Class Initialized
INFO - 2025-06-26 14:42:44 --> Upload Class Initialized
INFO - 2025-06-26 14:42:44 --> Model "M_App" initialized
INFO - 2025-06-26 14:42:44 --> Controller Class Initialized
INFO - 2025-06-26 14:42:44 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:42:44 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:42:44 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:42:44 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:42:44 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:42:44 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:42:44 --> Final output sent to browser
DEBUG - 2025-06-26 14:42:44 --> Total execution time: 0.0839
ERROR - 2025-06-26 14:43:21 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:43:21 --> Config Class Initialized
INFO - 2025-06-26 14:43:21 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:43:21 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:43:21 --> Utf8 Class Initialized
INFO - 2025-06-26 14:43:21 --> URI Class Initialized
INFO - 2025-06-26 14:43:21 --> Router Class Initialized
INFO - 2025-06-26 14:43:21 --> Output Class Initialized
INFO - 2025-06-26 14:43:21 --> Security Class Initialized
DEBUG - 2025-06-26 14:43:21 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:43:21 --> Input Class Initialized
INFO - 2025-06-26 14:43:21 --> Language Class Initialized
INFO - 2025-06-26 14:43:21 --> Loader Class Initialized
INFO - 2025-06-26 14:43:21 --> Helper loaded: url_helper
INFO - 2025-06-26 14:43:21 --> Helper loaded: form_helper
INFO - 2025-06-26 14:43:21 --> Helper loaded: file_helper
INFO - 2025-06-26 14:43:21 --> Helper loaded: security_helper
INFO - 2025-06-26 14:43:21 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:43:21 --> Helper loaded: date_helper
INFO - 2025-06-26 14:43:21 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:43:21 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:43:21 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:43:21 --> Helper loaded: log_helper
INFO - 2025-06-26 14:43:21 --> Database Driver Class Initialized
INFO - 2025-06-26 14:43:21 --> Email Class Initialized
DEBUG - 2025-06-26 14:43:21 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:43:21 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:43:21 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:43:21 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:43:21 --> Cart Class Initialized
INFO - 2025-06-26 14:43:21 --> Upload Class Initialized
INFO - 2025-06-26 14:43:21 --> Model "M_App" initialized
INFO - 2025-06-26 14:43:21 --> Controller Class Initialized
INFO - 2025-06-26 14:43:21 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:43:21 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:43:21 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:43:21 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:43:21 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:43:21 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:43:15 --> Final output sent to browser
DEBUG - 2025-06-26 14:43:15 --> Total execution time: -5.9853
ERROR - 2025-06-26 14:51:51 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:51:51 --> Config Class Initialized
INFO - 2025-06-26 14:51:51 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:51:51 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:51:51 --> Utf8 Class Initialized
INFO - 2025-06-26 14:51:51 --> URI Class Initialized
INFO - 2025-06-26 14:51:51 --> Router Class Initialized
INFO - 2025-06-26 14:51:51 --> Output Class Initialized
INFO - 2025-06-26 14:51:51 --> Security Class Initialized
DEBUG - 2025-06-26 14:51:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:51:51 --> Input Class Initialized
INFO - 2025-06-26 14:51:51 --> Language Class Initialized
ERROR - 2025-06-26 14:51:51 --> Severity: Compile Error --> Cannot redeclare Purchase_request_investasi::add_signature_drawing() /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 910
ERROR - 2025-06-26 14:52:06 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:52:06 --> Config Class Initialized
INFO - 2025-06-26 14:52:06 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:52:06 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:52:06 --> Utf8 Class Initialized
INFO - 2025-06-26 14:52:06 --> URI Class Initialized
INFO - 2025-06-26 14:52:06 --> Router Class Initialized
INFO - 2025-06-26 14:52:06 --> Output Class Initialized
INFO - 2025-06-26 14:52:06 --> Security Class Initialized
DEBUG - 2025-06-26 14:52:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:52:06 --> Input Class Initialized
INFO - 2025-06-26 14:52:06 --> Language Class Initialized
ERROR - 2025-06-26 14:52:06 --> Severity: Compile Error --> Cannot redeclare Purchase_request_investasi::add_signature_drawing() /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 910
ERROR - 2025-06-26 14:52:40 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:52:40 --> Config Class Initialized
INFO - 2025-06-26 14:52:40 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:52:40 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:52:40 --> Utf8 Class Initialized
INFO - 2025-06-26 14:52:40 --> URI Class Initialized
INFO - 2025-06-26 14:52:40 --> Router Class Initialized
INFO - 2025-06-26 14:52:40 --> Output Class Initialized
INFO - 2025-06-26 14:52:40 --> Security Class Initialized
DEBUG - 2025-06-26 14:52:40 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:52:40 --> Input Class Initialized
INFO - 2025-06-26 14:52:40 --> Language Class Initialized
INFO - 2025-06-26 14:52:40 --> Loader Class Initialized
INFO - 2025-06-26 14:52:40 --> Helper loaded: url_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: form_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: file_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: security_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: date_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: log_helper
INFO - 2025-06-26 14:52:40 --> Database Driver Class Initialized
INFO - 2025-06-26 14:52:40 --> Email Class Initialized
DEBUG - 2025-06-26 14:52:40 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:52:40 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:52:40 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:52:40 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:52:40 --> Cart Class Initialized
INFO - 2025-06-26 14:52:40 --> Upload Class Initialized
INFO - 2025-06-26 14:52:40 --> Model "M_App" initialized
INFO - 2025-06-26 14:52:40 --> Controller Class Initialized
INFO - 2025-06-26 14:52:40 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:52:40 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:52:40 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:52:40 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:52:40 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:52:40 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 14:52:40 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:52:40 --> Final output sent to browser
DEBUG - 2025-06-26 14:52:40 --> Total execution time: 0.1667
ERROR - 2025-06-26 14:52:40 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:52:40 --> Config Class Initialized
INFO - 2025-06-26 14:52:40 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:52:40 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:52:40 --> Utf8 Class Initialized
INFO - 2025-06-26 14:52:40 --> URI Class Initialized
INFO - 2025-06-26 14:52:40 --> Router Class Initialized
INFO - 2025-06-26 14:52:40 --> Output Class Initialized
INFO - 2025-06-26 14:52:40 --> Security Class Initialized
DEBUG - 2025-06-26 14:52:40 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:52:40 --> Input Class Initialized
INFO - 2025-06-26 14:52:40 --> Language Class Initialized
INFO - 2025-06-26 14:52:40 --> Loader Class Initialized
INFO - 2025-06-26 14:52:40 --> Helper loaded: url_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: form_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: file_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: security_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: date_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: log_helper
INFO - 2025-06-26 14:52:40 --> Database Driver Class Initialized
INFO - 2025-06-26 14:52:40 --> Email Class Initialized
DEBUG - 2025-06-26 14:52:40 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:52:40 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:52:40 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:52:40 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:52:40 --> Cart Class Initialized
INFO - 2025-06-26 14:52:40 --> Upload Class Initialized
INFO - 2025-06-26 14:52:40 --> Model "M_App" initialized
INFO - 2025-06-26 14:52:40 --> Controller Class Initialized
INFO - 2025-06-26 14:52:40 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 14:52:40 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:52:40 --> Final output sent to browser
DEBUG - 2025-06-26 14:52:40 --> Total execution time: 0.2709
ERROR - 2025-06-26 14:52:40 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:52:40 --> Config Class Initialized
INFO - 2025-06-26 14:52:40 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:52:40 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:52:40 --> Utf8 Class Initialized
INFO - 2025-06-26 14:52:40 --> URI Class Initialized
INFO - 2025-06-26 14:52:40 --> Router Class Initialized
INFO - 2025-06-26 14:52:40 --> Output Class Initialized
INFO - 2025-06-26 14:52:40 --> Security Class Initialized
DEBUG - 2025-06-26 14:52:40 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:52:40 --> Input Class Initialized
INFO - 2025-06-26 14:52:40 --> Language Class Initialized
INFO - 2025-06-26 14:52:40 --> Loader Class Initialized
INFO - 2025-06-26 14:52:40 --> Helper loaded: url_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: form_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: file_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: security_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: date_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:52:40 --> Helper loaded: log_helper
INFO - 2025-06-26 14:52:40 --> Database Driver Class Initialized
INFO - 2025-06-26 14:52:40 --> Email Class Initialized
DEBUG - 2025-06-26 14:52:40 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:52:40 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:52:40 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:52:40 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:52:40 --> Cart Class Initialized
INFO - 2025-06-26 14:52:40 --> Upload Class Initialized
INFO - 2025-06-26 14:52:40 --> Model "M_App" initialized
INFO - 2025-06-26 14:52:40 --> Controller Class Initialized
INFO - 2025-06-26 14:52:40 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:52:40 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:52:40 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:52:40 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:52:40 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:52:40 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:52:40 --> Final output sent to browser
DEBUG - 2025-06-26 14:52:40 --> Total execution time: 0.1214
ERROR - 2025-06-26 14:52:42 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:52:42 --> Config Class Initialized
INFO - 2025-06-26 14:52:42 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:52:42 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:52:42 --> Utf8 Class Initialized
INFO - 2025-06-26 14:52:42 --> URI Class Initialized
INFO - 2025-06-26 14:52:42 --> Router Class Initialized
INFO - 2025-06-26 14:52:42 --> Output Class Initialized
INFO - 2025-06-26 14:52:42 --> Security Class Initialized
DEBUG - 2025-06-26 14:52:42 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:52:42 --> Input Class Initialized
INFO - 2025-06-26 14:52:42 --> Language Class Initialized
INFO - 2025-06-26 14:52:42 --> Loader Class Initialized
INFO - 2025-06-26 14:52:42 --> Helper loaded: url_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: form_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: file_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: security_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: date_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: log_helper
INFO - 2025-06-26 14:52:42 --> Database Driver Class Initialized
INFO - 2025-06-26 14:52:42 --> Email Class Initialized
DEBUG - 2025-06-26 14:52:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:52:42 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:52:42 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:52:42 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:52:42 --> Cart Class Initialized
INFO - 2025-06-26 14:52:42 --> Upload Class Initialized
INFO - 2025-06-26 14:52:42 --> Model "M_App" initialized
INFO - 2025-06-26 14:52:42 --> Controller Class Initialized
INFO - 2025-06-26 14:52:42 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 14:52:42 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:52:42 --> Final output sent to browser
DEBUG - 2025-06-26 14:52:42 --> Total execution time: 0.1519
ERROR - 2025-06-26 14:52:42 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:52:42 --> Config Class Initialized
INFO - 2025-06-26 14:52:42 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:52:42 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:52:42 --> Utf8 Class Initialized
INFO - 2025-06-26 14:52:42 --> URI Class Initialized
INFO - 2025-06-26 14:52:42 --> Router Class Initialized
INFO - 2025-06-26 14:52:42 --> Output Class Initialized
INFO - 2025-06-26 14:52:42 --> Security Class Initialized
DEBUG - 2025-06-26 14:52:42 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:52:42 --> Input Class Initialized
INFO - 2025-06-26 14:52:42 --> Language Class Initialized
INFO - 2025-06-26 14:52:42 --> Loader Class Initialized
INFO - 2025-06-26 14:52:42 --> Helper loaded: url_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: form_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: file_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: security_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: date_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:52:42 --> Helper loaded: log_helper
INFO - 2025-06-26 14:52:42 --> Database Driver Class Initialized
INFO - 2025-06-26 14:52:42 --> Email Class Initialized
DEBUG - 2025-06-26 14:52:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:52:42 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:52:42 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:52:42 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:52:42 --> Cart Class Initialized
INFO - 2025-06-26 14:52:42 --> Upload Class Initialized
INFO - 2025-06-26 14:52:42 --> Model "M_App" initialized
INFO - 2025-06-26 14:52:42 --> Controller Class Initialized
INFO - 2025-06-26 14:52:42 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:52:42 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:52:42 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:52:42 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:52:42 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:52:42 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:52:42 --> Final output sent to browser
DEBUG - 2025-06-26 14:52:42 --> Total execution time: 0.0625
ERROR - 2025-06-26 14:53:00 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:53:00 --> Config Class Initialized
INFO - 2025-06-26 14:53:00 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:53:00 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:53:00 --> Utf8 Class Initialized
INFO - 2025-06-26 14:53:00 --> URI Class Initialized
INFO - 2025-06-26 14:53:00 --> Router Class Initialized
INFO - 2025-06-26 14:53:00 --> Output Class Initialized
INFO - 2025-06-26 14:53:00 --> Security Class Initialized
DEBUG - 2025-06-26 14:53:00 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:53:00 --> Input Class Initialized
INFO - 2025-06-26 14:53:00 --> Language Class Initialized
INFO - 2025-06-26 14:53:00 --> Loader Class Initialized
INFO - 2025-06-26 14:53:00 --> Helper loaded: url_helper
INFO - 2025-06-26 14:53:00 --> Helper loaded: form_helper
INFO - 2025-06-26 14:53:00 --> Helper loaded: file_helper
INFO - 2025-06-26 14:53:00 --> Helper loaded: security_helper
INFO - 2025-06-26 14:53:00 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:53:00 --> Helper loaded: date_helper
INFO - 2025-06-26 14:53:00 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:53:00 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:53:00 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:53:00 --> Helper loaded: log_helper
INFO - 2025-06-26 14:53:00 --> Database Driver Class Initialized
INFO - 2025-06-26 14:53:01 --> Email Class Initialized
DEBUG - 2025-06-26 14:53:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:53:01 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:53:01 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:53:01 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:01 --> Cart Class Initialized
INFO - 2025-06-26 14:53:01 --> Upload Class Initialized
INFO - 2025-06-26 14:53:01 --> Model "M_App" initialized
INFO - 2025-06-26 14:53:01 --> Controller Class Initialized
INFO - 2025-06-26 14:53:01 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 14:53:01 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:01 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 14:53:01 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 14:53:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 14:53:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 14:53:01 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 14:53:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 14:53:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 14:53:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 14:53:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 14:53:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 14:53:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 14:53:01 --> Final output sent to browser
DEBUG - 2025-06-26 14:53:01 --> Total execution time: 0.1520
ERROR - 2025-06-26 14:53:06 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:53:06 --> Config Class Initialized
INFO - 2025-06-26 14:53:06 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:53:06 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:53:06 --> Utf8 Class Initialized
INFO - 2025-06-26 14:53:06 --> URI Class Initialized
INFO - 2025-06-26 14:53:06 --> Router Class Initialized
INFO - 2025-06-26 14:53:06 --> Output Class Initialized
INFO - 2025-06-26 14:53:06 --> Security Class Initialized
DEBUG - 2025-06-26 14:53:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:53:06 --> Input Class Initialized
INFO - 2025-06-26 14:53:06 --> Language Class Initialized
INFO - 2025-06-26 14:53:06 --> Loader Class Initialized
INFO - 2025-06-26 14:53:06 --> Helper loaded: url_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: form_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: file_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: security_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: date_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: log_helper
INFO - 2025-06-26 14:53:06 --> Database Driver Class Initialized
INFO - 2025-06-26 14:53:06 --> Email Class Initialized
DEBUG - 2025-06-26 14:53:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:53:06 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:53:06 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:53:06 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:06 --> Cart Class Initialized
INFO - 2025-06-26 14:53:06 --> Upload Class Initialized
INFO - 2025-06-26 14:53:06 --> Model "M_App" initialized
INFO - 2025-06-26 14:53:06 --> Controller Class Initialized
INFO - 2025-06-26 14:53:06 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 14:53:06 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 14:53:06 --> Final output sent to browser
DEBUG - 2025-06-26 14:53:06 --> Total execution time: 0.0759
ERROR - 2025-06-26 14:53:06 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:53:06 --> Config Class Initialized
INFO - 2025-06-26 14:53:06 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:53:06 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:53:06 --> Utf8 Class Initialized
INFO - 2025-06-26 14:53:06 --> URI Class Initialized
INFO - 2025-06-26 14:53:06 --> Router Class Initialized
INFO - 2025-06-26 14:53:06 --> Output Class Initialized
INFO - 2025-06-26 14:53:06 --> Security Class Initialized
DEBUG - 2025-06-26 14:53:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:53:06 --> Input Class Initialized
INFO - 2025-06-26 14:53:06 --> Language Class Initialized
INFO - 2025-06-26 14:53:06 --> Loader Class Initialized
INFO - 2025-06-26 14:53:06 --> Helper loaded: url_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: form_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: file_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: security_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: date_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: log_helper
INFO - 2025-06-26 14:53:06 --> Database Driver Class Initialized
INFO - 2025-06-26 14:53:06 --> Email Class Initialized
DEBUG - 2025-06-26 14:53:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:53:06 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:53:06 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:53:06 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:06 --> Cart Class Initialized
INFO - 2025-06-26 14:53:06 --> Upload Class Initialized
INFO - 2025-06-26 14:53:06 --> Model "M_App" initialized
INFO - 2025-06-26 14:53:06 --> Controller Class Initialized
INFO - 2025-06-26 14:53:06 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:53:06 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:53:06 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:53:06 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:53:06 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:53:06 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:06 --> Final output sent to browser
DEBUG - 2025-06-26 14:53:06 --> Total execution time: 0.0950
ERROR - 2025-06-26 14:53:06 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:53:06 --> Config Class Initialized
INFO - 2025-06-26 14:53:06 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:53:06 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:53:06 --> Utf8 Class Initialized
INFO - 2025-06-26 14:53:06 --> URI Class Initialized
INFO - 2025-06-26 14:53:06 --> Router Class Initialized
INFO - 2025-06-26 14:53:06 --> Output Class Initialized
INFO - 2025-06-26 14:53:06 --> Security Class Initialized
DEBUG - 2025-06-26 14:53:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:53:06 --> Input Class Initialized
INFO - 2025-06-26 14:53:06 --> Language Class Initialized
INFO - 2025-06-26 14:53:06 --> Loader Class Initialized
INFO - 2025-06-26 14:53:06 --> Helper loaded: url_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: form_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: file_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: security_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: date_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:53:06 --> Helper loaded: log_helper
INFO - 2025-06-26 14:53:06 --> Database Driver Class Initialized
INFO - 2025-06-26 14:53:06 --> Email Class Initialized
DEBUG - 2025-06-26 14:53:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:53:06 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:53:06 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:53:06 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:06 --> Cart Class Initialized
INFO - 2025-06-26 14:53:06 --> Upload Class Initialized
INFO - 2025-06-26 14:53:06 --> Model "M_App" initialized
INFO - 2025-06-26 14:53:06 --> Controller Class Initialized
INFO - 2025-06-26 14:53:06 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:53:06 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:53:06 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:53:06 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:53:06 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:53:06 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:06 --> Final output sent to browser
DEBUG - 2025-06-26 14:53:06 --> Total execution time: 0.0406
ERROR - 2025-06-26 14:53:08 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:53:08 --> Config Class Initialized
INFO - 2025-06-26 14:53:08 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:53:08 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:53:08 --> Utf8 Class Initialized
INFO - 2025-06-26 14:53:08 --> URI Class Initialized
INFO - 2025-06-26 14:53:08 --> Router Class Initialized
INFO - 2025-06-26 14:53:08 --> Output Class Initialized
INFO - 2025-06-26 14:53:08 --> Security Class Initialized
DEBUG - 2025-06-26 14:53:08 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:53:08 --> Input Class Initialized
INFO - 2025-06-26 14:53:08 --> Language Class Initialized
INFO - 2025-06-26 14:53:08 --> Loader Class Initialized
INFO - 2025-06-26 14:53:08 --> Helper loaded: url_helper
INFO - 2025-06-26 14:53:08 --> Helper loaded: form_helper
INFO - 2025-06-26 14:53:08 --> Helper loaded: file_helper
INFO - 2025-06-26 14:53:08 --> Helper loaded: security_helper
INFO - 2025-06-26 14:53:08 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:53:08 --> Helper loaded: date_helper
INFO - 2025-06-26 14:53:08 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:53:08 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:53:08 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:53:08 --> Helper loaded: log_helper
INFO - 2025-06-26 14:53:08 --> Database Driver Class Initialized
INFO - 2025-06-26 14:53:08 --> Email Class Initialized
DEBUG - 2025-06-26 14:53:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:53:08 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:53:08 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:53:08 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:08 --> Cart Class Initialized
INFO - 2025-06-26 14:53:08 --> Upload Class Initialized
INFO - 2025-06-26 14:53:08 --> Model "M_App" initialized
INFO - 2025-06-26 14:53:08 --> Controller Class Initialized
INFO - 2025-06-26 14:53:08 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:53:08 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:53:08 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:53:08 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:53:08 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:53:08 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:08 --> Final output sent to browser
DEBUG - 2025-06-26 14:53:08 --> Total execution time: 0.0343
ERROR - 2025-06-26 14:53:16 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:53:16 --> Config Class Initialized
INFO - 2025-06-26 14:53:16 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:53:16 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:53:16 --> Utf8 Class Initialized
INFO - 2025-06-26 14:53:16 --> URI Class Initialized
INFO - 2025-06-26 14:53:16 --> Router Class Initialized
INFO - 2025-06-26 14:53:16 --> Output Class Initialized
INFO - 2025-06-26 14:53:16 --> Security Class Initialized
DEBUG - 2025-06-26 14:53:16 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:53:16 --> Input Class Initialized
INFO - 2025-06-26 14:53:16 --> Language Class Initialized
INFO - 2025-06-26 14:53:16 --> Loader Class Initialized
INFO - 2025-06-26 14:53:16 --> Helper loaded: url_helper
INFO - 2025-06-26 14:53:16 --> Helper loaded: form_helper
INFO - 2025-06-26 14:53:16 --> Helper loaded: file_helper
INFO - 2025-06-26 14:53:16 --> Helper loaded: security_helper
INFO - 2025-06-26 14:53:16 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:53:16 --> Helper loaded: date_helper
INFO - 2025-06-26 14:53:16 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:53:16 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:53:16 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:53:16 --> Helper loaded: log_helper
INFO - 2025-06-26 14:53:16 --> Database Driver Class Initialized
INFO - 2025-06-26 14:53:16 --> Email Class Initialized
DEBUG - 2025-06-26 14:53:16 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:53:16 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:53:16 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:53:16 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:16 --> Cart Class Initialized
INFO - 2025-06-26 14:53:16 --> Upload Class Initialized
INFO - 2025-06-26 14:53:16 --> Model "M_App" initialized
INFO - 2025-06-26 14:53:16 --> Controller Class Initialized
INFO - 2025-06-26 14:53:16 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:53:16 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:53:16 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:53:16 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:53:16 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:53:16 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:16 --> Final output sent to browser
DEBUG - 2025-06-26 14:53:16 --> Total execution time: 0.0573
ERROR - 2025-06-26 14:53:22 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:53:22 --> Config Class Initialized
INFO - 2025-06-26 14:53:22 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:53:22 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:53:22 --> Utf8 Class Initialized
INFO - 2025-06-26 14:53:22 --> URI Class Initialized
INFO - 2025-06-26 14:53:22 --> Router Class Initialized
INFO - 2025-06-26 14:53:22 --> Output Class Initialized
INFO - 2025-06-26 14:53:22 --> Security Class Initialized
DEBUG - 2025-06-26 14:53:22 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:53:22 --> Input Class Initialized
INFO - 2025-06-26 14:53:22 --> Language Class Initialized
INFO - 2025-06-26 14:53:22 --> Loader Class Initialized
INFO - 2025-06-26 14:53:22 --> Helper loaded: url_helper
INFO - 2025-06-26 14:53:22 --> Helper loaded: form_helper
INFO - 2025-06-26 14:53:22 --> Helper loaded: file_helper
INFO - 2025-06-26 14:53:22 --> Helper loaded: security_helper
INFO - 2025-06-26 14:53:22 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:53:22 --> Helper loaded: date_helper
INFO - 2025-06-26 14:53:22 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:53:22 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:53:22 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:53:22 --> Helper loaded: log_helper
INFO - 2025-06-26 14:53:22 --> Database Driver Class Initialized
INFO - 2025-06-26 14:53:22 --> Email Class Initialized
DEBUG - 2025-06-26 14:53:22 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:53:22 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:53:22 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:53:22 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:22 --> Cart Class Initialized
INFO - 2025-06-26 14:53:22 --> Upload Class Initialized
INFO - 2025-06-26 14:53:22 --> Model "M_App" initialized
INFO - 2025-06-26 14:53:22 --> Controller Class Initialized
INFO - 2025-06-26 14:53:22 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:53:22 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:53:22 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:53:22 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:53:22 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:53:22 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:22 --> Final output sent to browser
DEBUG - 2025-06-26 14:53:22 --> Total execution time: 0.0451
ERROR - 2025-06-26 14:53:20 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:53:20 --> Config Class Initialized
INFO - 2025-06-26 14:53:20 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:53:20 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:53:20 --> Utf8 Class Initialized
INFO - 2025-06-26 14:53:20 --> URI Class Initialized
INFO - 2025-06-26 14:53:20 --> Router Class Initialized
INFO - 2025-06-26 14:53:20 --> Output Class Initialized
INFO - 2025-06-26 14:53:20 --> Security Class Initialized
DEBUG - 2025-06-26 14:53:20 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:53:20 --> Input Class Initialized
INFO - 2025-06-26 14:53:20 --> Language Class Initialized
INFO - 2025-06-26 14:53:20 --> Loader Class Initialized
INFO - 2025-06-26 14:53:20 --> Helper loaded: url_helper
INFO - 2025-06-26 14:53:20 --> Helper loaded: form_helper
INFO - 2025-06-26 14:53:20 --> Helper loaded: file_helper
INFO - 2025-06-26 14:53:20 --> Helper loaded: security_helper
INFO - 2025-06-26 14:53:20 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:53:20 --> Helper loaded: date_helper
INFO - 2025-06-26 14:53:20 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:53:20 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:53:20 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:53:20 --> Helper loaded: log_helper
INFO - 2025-06-26 14:53:20 --> Database Driver Class Initialized
INFO - 2025-06-26 14:53:20 --> Email Class Initialized
DEBUG - 2025-06-26 14:53:20 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:53:20 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:53:20 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:53:20 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:53:20 --> Cart Class Initialized
INFO - 2025-06-26 14:53:20 --> Upload Class Initialized
INFO - 2025-06-26 14:53:20 --> Model "M_App" initialized
INFO - 2025-06-26 14:53:20 --> Controller Class Initialized
INFO - 2025-06-26 14:53:20 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:53:20 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:53:20 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:53:20 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:53:20 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:53:20 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 14:53:20 --> ajax_list_investasi called with ID: MksrakVUbkdKODFxQU4zVlVkUm5tZz09
DEBUG - 2025-06-26 14:53:20 --> Decrypted ID: BK_19
DEBUG - 2025-06-26 14:53:20 --> ajax_list_investasi response: {"draw":1,"recordsTotal":0,"recordsFiltered":0,"data":[],"debug_info":{"id_encrypted":"MksrakVUbkdKODFxQU4zVlVkUm5tZz09","id_decrypted":"BK_19","total_found":0,"query_executed":"success"}}
INFO - 2025-06-26 14:53:20 --> Final output sent to browser
DEBUG - 2025-06-26 14:53:20 --> Total execution time: 0.0222
ERROR - 2025-06-26 14:54:00 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:54:00 --> Config Class Initialized
INFO - 2025-06-26 14:54:00 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:54:00 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:54:00 --> Utf8 Class Initialized
INFO - 2025-06-26 14:54:00 --> URI Class Initialized
INFO - 2025-06-26 14:54:00 --> Router Class Initialized
INFO - 2025-06-26 14:54:00 --> Output Class Initialized
INFO - 2025-06-26 14:54:00 --> Security Class Initialized
DEBUG - 2025-06-26 14:54:00 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:54:00 --> Input Class Initialized
INFO - 2025-06-26 14:54:00 --> Language Class Initialized
INFO - 2025-06-26 14:54:00 --> Loader Class Initialized
INFO - 2025-06-26 14:54:00 --> Helper loaded: url_helper
INFO - 2025-06-26 14:54:00 --> Helper loaded: form_helper
INFO - 2025-06-26 14:54:00 --> Helper loaded: file_helper
INFO - 2025-06-26 14:54:00 --> Helper loaded: security_helper
INFO - 2025-06-26 14:54:00 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:54:00 --> Helper loaded: date_helper
INFO - 2025-06-26 14:54:00 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:54:00 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:54:00 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:54:00 --> Helper loaded: log_helper
INFO - 2025-06-26 14:54:00 --> Database Driver Class Initialized
INFO - 2025-06-26 14:54:00 --> Email Class Initialized
DEBUG - 2025-06-26 14:54:00 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:54:00 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:54:00 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:54:00 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:00 --> Cart Class Initialized
INFO - 2025-06-26 14:54:00 --> Upload Class Initialized
INFO - 2025-06-26 14:54:00 --> Model "M_App" initialized
INFO - 2025-06-26 14:54:00 --> Controller Class Initialized
INFO - 2025-06-26 14:54:00 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 14:54:00 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:00 --> Final output sent to browser
DEBUG - 2025-06-26 14:54:00 --> Total execution time: 0.0648
ERROR - 2025-06-26 14:54:02 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:54:02 --> Config Class Initialized
INFO - 2025-06-26 14:54:02 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:54:02 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:54:02 --> Utf8 Class Initialized
INFO - 2025-06-26 14:54:02 --> URI Class Initialized
INFO - 2025-06-26 14:54:02 --> Router Class Initialized
INFO - 2025-06-26 14:54:02 --> Output Class Initialized
INFO - 2025-06-26 14:54:02 --> Security Class Initialized
DEBUG - 2025-06-26 14:54:02 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:54:02 --> Input Class Initialized
INFO - 2025-06-26 14:54:02 --> Language Class Initialized
INFO - 2025-06-26 14:54:02 --> Loader Class Initialized
INFO - 2025-06-26 14:54:02 --> Helper loaded: url_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: form_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: file_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: security_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: date_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: log_helper
INFO - 2025-06-26 14:54:02 --> Database Driver Class Initialized
INFO - 2025-06-26 14:54:02 --> Email Class Initialized
DEBUG - 2025-06-26 14:54:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:54:02 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:54:02 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:54:02 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:02 --> Cart Class Initialized
INFO - 2025-06-26 14:54:02 --> Upload Class Initialized
INFO - 2025-06-26 14:54:02 --> Model "M_App" initialized
INFO - 2025-06-26 14:54:02 --> Controller Class Initialized
INFO - 2025-06-26 14:54:02 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:54:02 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:54:02 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:54:02 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:54:02 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:54:02 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:02 --> Final output sent to browser
DEBUG - 2025-06-26 14:54:02 --> Total execution time: 0.0610
ERROR - 2025-06-26 14:54:02 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:54:02 --> Config Class Initialized
INFO - 2025-06-26 14:54:02 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:54:02 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:54:02 --> Utf8 Class Initialized
INFO - 2025-06-26 14:54:02 --> URI Class Initialized
INFO - 2025-06-26 14:54:02 --> Router Class Initialized
INFO - 2025-06-26 14:54:02 --> Output Class Initialized
INFO - 2025-06-26 14:54:02 --> Security Class Initialized
DEBUG - 2025-06-26 14:54:02 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:54:02 --> Input Class Initialized
INFO - 2025-06-26 14:54:02 --> Language Class Initialized
INFO - 2025-06-26 14:54:02 --> Loader Class Initialized
INFO - 2025-06-26 14:54:02 --> Helper loaded: url_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: form_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: file_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: security_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: date_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:54:02 --> Helper loaded: log_helper
INFO - 2025-06-26 14:54:02 --> Database Driver Class Initialized
INFO - 2025-06-26 14:54:02 --> Email Class Initialized
DEBUG - 2025-06-26 14:54:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:54:02 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:54:02 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:54:02 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:02 --> Cart Class Initialized
INFO - 2025-06-26 14:54:02 --> Upload Class Initialized
INFO - 2025-06-26 14:54:02 --> Model "M_App" initialized
INFO - 2025-06-26 14:54:02 --> Controller Class Initialized
INFO - 2025-06-26 14:54:02 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:54:02 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:54:02 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:54:02 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:54:02 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:54:02 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 14:54:02 --> ajax_list_investasi called with ID: MksrakVUbkdKODFxQU4zVlVkUm5tZz09
DEBUG - 2025-06-26 14:54:02 --> Decrypted ID: BK_19
DEBUG - 2025-06-26 14:54:02 --> ajax_list_investasi response: {"draw":2,"recordsTotal":1,"recordsFiltered":1,"data":[[1,"<button class=\"btn btn-sm btn-primary\" onclick=\"edit_pr('TFJxWHFROVVKQTIycWlSeFFndHdyUT09')\">\n                        <i class=\"fe-edit\"><\/i> Edit\n                    <\/button>","<button class=\"btn btn-sm btn-info\" onclick=\"detail_pr('TFJxWHFROVVKQTIycWlSeFFndHdyUT09')\">\n                        <i class=\"fe-eye\"><\/i> Detail\n                    <\/button>","<span class=\"badge badge-info\">Disetujui<\/span>","PT. BAKTI TIMAH MEDIKA","Jl. Jend. Sudirman 51 B Pangkalpinang","28\/06\/2025","0000233","testing","10","26\/06\/2025","TESTING","Linda","Bahari","Manajer IT","Linda","Manaejer"]],"debug_info":{"id_encrypted":"MksrakVUbkdKODFxQU4zVlVkUm5tZz09","id_decrypted":"BK_19","total_found":1,"query_executed":"success"}}
INFO - 2025-06-26 14:54:02 --> Final output sent to browser
DEBUG - 2025-06-26 14:54:02 --> Total execution time: 0.0269
ERROR - 2025-06-26 14:54:32 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:54:32 --> Config Class Initialized
INFO - 2025-06-26 14:54:32 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:54:32 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:54:32 --> Utf8 Class Initialized
INFO - 2025-06-26 14:54:32 --> URI Class Initialized
INFO - 2025-06-26 14:54:32 --> Router Class Initialized
INFO - 2025-06-26 14:54:32 --> Output Class Initialized
INFO - 2025-06-26 14:54:32 --> Security Class Initialized
DEBUG - 2025-06-26 14:54:32 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:54:32 --> Input Class Initialized
INFO - 2025-06-26 14:54:32 --> Language Class Initialized
INFO - 2025-06-26 14:54:32 --> Loader Class Initialized
INFO - 2025-06-26 14:54:32 --> Helper loaded: url_helper
INFO - 2025-06-26 14:54:32 --> Helper loaded: form_helper
INFO - 2025-06-26 14:54:32 --> Helper loaded: file_helper
INFO - 2025-06-26 14:54:32 --> Helper loaded: security_helper
INFO - 2025-06-26 14:54:32 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:54:32 --> Helper loaded: date_helper
INFO - 2025-06-26 14:54:32 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:54:32 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:54:32 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:54:32 --> Helper loaded: log_helper
INFO - 2025-06-26 14:54:32 --> Database Driver Class Initialized
INFO - 2025-06-26 14:54:26 --> Email Class Initialized
DEBUG - 2025-06-26 14:54:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:54:26 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:54:26 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:54:26 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:26 --> Cart Class Initialized
INFO - 2025-06-26 14:54:26 --> Upload Class Initialized
INFO - 2025-06-26 14:54:26 --> Model "M_App" initialized
INFO - 2025-06-26 14:54:26 --> Controller Class Initialized
INFO - 2025-06-26 14:54:26 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:54:26 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:54:26 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:54:26 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:54:26 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:54:26 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 14:54:26 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:26 --> Final output sent to browser
DEBUG - 2025-06-26 14:54:26 --> Total execution time: -5.9801
ERROR - 2025-06-26 14:54:26 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:54:26 --> Config Class Initialized
INFO - 2025-06-26 14:54:26 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:54:26 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:54:26 --> Utf8 Class Initialized
INFO - 2025-06-26 14:54:26 --> URI Class Initialized
INFO - 2025-06-26 14:54:26 --> Router Class Initialized
INFO - 2025-06-26 14:54:26 --> Output Class Initialized
INFO - 2025-06-26 14:54:26 --> Security Class Initialized
DEBUG - 2025-06-26 14:54:26 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:54:26 --> Input Class Initialized
INFO - 2025-06-26 14:54:26 --> Language Class Initialized
INFO - 2025-06-26 14:54:26 --> Loader Class Initialized
INFO - 2025-06-26 14:54:26 --> Helper loaded: url_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: form_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: file_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: security_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: date_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: log_helper
INFO - 2025-06-26 14:54:26 --> Database Driver Class Initialized
INFO - 2025-06-26 14:54:26 --> Email Class Initialized
DEBUG - 2025-06-26 14:54:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:54:26 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:54:26 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:54:26 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:26 --> Cart Class Initialized
INFO - 2025-06-26 14:54:26 --> Upload Class Initialized
INFO - 2025-06-26 14:54:26 --> Model "M_App" initialized
INFO - 2025-06-26 14:54:26 --> Controller Class Initialized
INFO - 2025-06-26 14:54:26 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:54:26 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:54:26 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:54:26 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:54:26 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:54:26 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:26 --> Final output sent to browser
DEBUG - 2025-06-26 14:54:26 --> Total execution time: 0.0526
ERROR - 2025-06-26 14:54:26 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:54:26 --> Config Class Initialized
INFO - 2025-06-26 14:54:26 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:54:26 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:54:26 --> Utf8 Class Initialized
INFO - 2025-06-26 14:54:26 --> URI Class Initialized
INFO - 2025-06-26 14:54:26 --> Router Class Initialized
INFO - 2025-06-26 14:54:26 --> Output Class Initialized
INFO - 2025-06-26 14:54:26 --> Security Class Initialized
DEBUG - 2025-06-26 14:54:26 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:54:26 --> Input Class Initialized
INFO - 2025-06-26 14:54:26 --> Language Class Initialized
INFO - 2025-06-26 14:54:26 --> Loader Class Initialized
INFO - 2025-06-26 14:54:26 --> Helper loaded: url_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: form_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: file_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: security_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: date_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:54:26 --> Helper loaded: log_helper
INFO - 2025-06-26 14:54:26 --> Database Driver Class Initialized
INFO - 2025-06-26 14:54:26 --> Email Class Initialized
DEBUG - 2025-06-26 14:54:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:54:26 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:54:26 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:54:26 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:26 --> Cart Class Initialized
INFO - 2025-06-26 14:54:26 --> Upload Class Initialized
INFO - 2025-06-26 14:54:26 --> Model "M_App" initialized
INFO - 2025-06-26 14:54:26 --> Controller Class Initialized
INFO - 2025-06-26 14:54:26 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:54:26 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:54:26 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:54:26 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:54:26 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:54:26 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 14:54:26 --> ajax_list_investasi called with ID: MksrakVUbkdKODFxQU4zVlVkUm5tZz09
DEBUG - 2025-06-26 14:54:26 --> Decrypted ID: BK_19
DEBUG - 2025-06-26 14:54:26 --> ajax_list_investasi response: {"draw":3,"recordsTotal":1,"recordsFiltered":1,"data":[[1,"<button class=\"btn btn-sm btn-primary\" onclick=\"edit_pr('TFJxWHFROVVKQTIycWlSeFFndHdyUT09')\">\n                        <i class=\"fe-edit\"><\/i> Edit\n                    <\/button>","<button class=\"btn btn-sm btn-info\" onclick=\"detail_pr('TFJxWHFROVVKQTIycWlSeFFndHdyUT09')\">\n                        <i class=\"fe-eye\"><\/i> Detail\n                    <\/button>","<span class=\"badge badge-info\">Disetujui<\/span>","PT. BAKTI TIMAH MEDIKA","Jl. Jend. Sudirman 51 B Pangkalpinang","28\/06\/2025","0000233","testing","10","26\/06\/2025","TESTING","Linda","Bahari","Manajer IT","Linda","Manaejer"]],"debug_info":{"id_encrypted":"MksrakVUbkdKODFxQU4zVlVkUm5tZz09","id_decrypted":"BK_19","total_found":1,"query_executed":"success"}}
INFO - 2025-06-26 14:54:26 --> Final output sent to browser
DEBUG - 2025-06-26 14:54:26 --> Total execution time: 0.0538
ERROR - 2025-06-26 14:54:38 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:54:38 --> Config Class Initialized
INFO - 2025-06-26 14:54:38 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:54:38 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:54:38 --> Utf8 Class Initialized
INFO - 2025-06-26 14:54:38 --> URI Class Initialized
INFO - 2025-06-26 14:54:38 --> Router Class Initialized
INFO - 2025-06-26 14:54:38 --> Output Class Initialized
INFO - 2025-06-26 14:54:38 --> Security Class Initialized
DEBUG - 2025-06-26 14:54:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:54:38 --> Input Class Initialized
INFO - 2025-06-26 14:54:38 --> Language Class Initialized
INFO - 2025-06-26 14:54:38 --> Loader Class Initialized
INFO - 2025-06-26 14:54:38 --> Helper loaded: url_helper
INFO - 2025-06-26 14:54:38 --> Helper loaded: form_helper
INFO - 2025-06-26 14:54:38 --> Helper loaded: file_helper
INFO - 2025-06-26 14:54:38 --> Helper loaded: security_helper
INFO - 2025-06-26 14:54:38 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:54:38 --> Helper loaded: date_helper
INFO - 2025-06-26 14:54:38 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:54:38 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:54:38 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:54:38 --> Helper loaded: log_helper
INFO - 2025-06-26 14:54:38 --> Database Driver Class Initialized
INFO - 2025-06-26 14:54:38 --> Email Class Initialized
DEBUG - 2025-06-26 14:54:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:54:38 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:54:38 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:54:38 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:38 --> Cart Class Initialized
INFO - 2025-06-26 14:54:38 --> Upload Class Initialized
INFO - 2025-06-26 14:54:38 --> Model "M_App" initialized
INFO - 2025-06-26 14:54:38 --> Controller Class Initialized
INFO - 2025-06-26 14:54:38 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 14:54:38 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:38 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 14:54:38 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 14:54:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 14:54:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 14:54:38 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 14:54:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 14:54:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 14:54:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 14:54:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 14:54:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 14:54:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 14:54:38 --> Final output sent to browser
DEBUG - 2025-06-26 14:54:38 --> Total execution time: 0.0545
ERROR - 2025-06-26 14:54:44 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:54:44 --> Config Class Initialized
INFO - 2025-06-26 14:54:44 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:54:44 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:54:44 --> Utf8 Class Initialized
INFO - 2025-06-26 14:54:44 --> URI Class Initialized
INFO - 2025-06-26 14:54:44 --> Router Class Initialized
INFO - 2025-06-26 14:54:44 --> Output Class Initialized
INFO - 2025-06-26 14:54:44 --> Security Class Initialized
DEBUG - 2025-06-26 14:54:44 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:54:44 --> Input Class Initialized
INFO - 2025-06-26 14:54:44 --> Language Class Initialized
INFO - 2025-06-26 14:54:44 --> Loader Class Initialized
INFO - 2025-06-26 14:54:44 --> Helper loaded: url_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: form_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: file_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: security_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: date_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: log_helper
INFO - 2025-06-26 14:54:44 --> Database Driver Class Initialized
INFO - 2025-06-26 14:54:44 --> Email Class Initialized
DEBUG - 2025-06-26 14:54:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:54:44 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:54:44 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:54:44 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:44 --> Cart Class Initialized
INFO - 2025-06-26 14:54:44 --> Upload Class Initialized
INFO - 2025-06-26 14:54:44 --> Model "M_App" initialized
INFO - 2025-06-26 14:54:44 --> Controller Class Initialized
INFO - 2025-06-26 14:54:44 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 14:54:44 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 14:54:44 --> Final output sent to browser
DEBUG - 2025-06-26 14:54:44 --> Total execution time: 0.0268
ERROR - 2025-06-26 14:54:44 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:54:44 --> Config Class Initialized
INFO - 2025-06-26 14:54:44 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:54:44 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:54:44 --> Utf8 Class Initialized
INFO - 2025-06-26 14:54:44 --> URI Class Initialized
INFO - 2025-06-26 14:54:44 --> Router Class Initialized
INFO - 2025-06-26 14:54:44 --> Output Class Initialized
INFO - 2025-06-26 14:54:44 --> Security Class Initialized
DEBUG - 2025-06-26 14:54:44 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:54:44 --> Input Class Initialized
INFO - 2025-06-26 14:54:44 --> Language Class Initialized
INFO - 2025-06-26 14:54:44 --> Loader Class Initialized
INFO - 2025-06-26 14:54:44 --> Helper loaded: url_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: form_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: file_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: security_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: date_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: log_helper
INFO - 2025-06-26 14:54:44 --> Database Driver Class Initialized
INFO - 2025-06-26 14:54:44 --> Email Class Initialized
DEBUG - 2025-06-26 14:54:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:54:44 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:54:44 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:54:44 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:44 --> Cart Class Initialized
INFO - 2025-06-26 14:54:44 --> Upload Class Initialized
INFO - 2025-06-26 14:54:44 --> Model "M_App" initialized
INFO - 2025-06-26 14:54:44 --> Controller Class Initialized
INFO - 2025-06-26 14:54:44 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:54:44 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:54:44 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:54:44 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:54:44 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:54:44 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:44 --> Final output sent to browser
DEBUG - 2025-06-26 14:54:44 --> Total execution time: 0.0288
ERROR - 2025-06-26 14:54:44 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:54:44 --> Config Class Initialized
INFO - 2025-06-26 14:54:44 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:54:44 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:54:44 --> Utf8 Class Initialized
INFO - 2025-06-26 14:54:44 --> URI Class Initialized
INFO - 2025-06-26 14:54:44 --> Router Class Initialized
INFO - 2025-06-26 14:54:44 --> Output Class Initialized
INFO - 2025-06-26 14:54:44 --> Security Class Initialized
DEBUG - 2025-06-26 14:54:44 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:54:44 --> Input Class Initialized
INFO - 2025-06-26 14:54:44 --> Language Class Initialized
INFO - 2025-06-26 14:54:44 --> Loader Class Initialized
INFO - 2025-06-26 14:54:44 --> Helper loaded: url_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: form_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: file_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: security_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: date_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:54:44 --> Helper loaded: log_helper
INFO - 2025-06-26 14:54:44 --> Database Driver Class Initialized
INFO - 2025-06-26 14:54:44 --> Email Class Initialized
DEBUG - 2025-06-26 14:54:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:54:44 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:54:44 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:54:44 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:44 --> Cart Class Initialized
INFO - 2025-06-26 14:54:44 --> Upload Class Initialized
INFO - 2025-06-26 14:54:44 --> Model "M_App" initialized
INFO - 2025-06-26 14:54:44 --> Controller Class Initialized
INFO - 2025-06-26 14:54:44 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:54:44 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:54:44 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:54:44 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:54:44 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:54:44 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:44 --> Final output sent to browser
DEBUG - 2025-06-26 14:54:44 --> Total execution time: 0.1313
ERROR - 2025-06-26 14:54:47 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:54:47 --> Config Class Initialized
INFO - 2025-06-26 14:54:47 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:54:47 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:54:47 --> Utf8 Class Initialized
INFO - 2025-06-26 14:54:47 --> URI Class Initialized
INFO - 2025-06-26 14:54:47 --> Router Class Initialized
INFO - 2025-06-26 14:54:47 --> Output Class Initialized
INFO - 2025-06-26 14:54:47 --> Security Class Initialized
DEBUG - 2025-06-26 14:54:47 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:54:47 --> Input Class Initialized
INFO - 2025-06-26 14:54:47 --> Language Class Initialized
INFO - 2025-06-26 14:54:47 --> Loader Class Initialized
INFO - 2025-06-26 14:54:47 --> Helper loaded: url_helper
INFO - 2025-06-26 14:54:47 --> Helper loaded: form_helper
INFO - 2025-06-26 14:54:47 --> Helper loaded: file_helper
INFO - 2025-06-26 14:54:47 --> Helper loaded: security_helper
INFO - 2025-06-26 14:54:47 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:54:47 --> Helper loaded: date_helper
INFO - 2025-06-26 14:54:47 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:54:47 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:54:47 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:54:47 --> Helper loaded: log_helper
INFO - 2025-06-26 14:54:47 --> Database Driver Class Initialized
INFO - 2025-06-26 14:54:47 --> Email Class Initialized
DEBUG - 2025-06-26 14:54:47 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:54:47 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:54:47 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:54:47 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:47 --> Cart Class Initialized
INFO - 2025-06-26 14:54:47 --> Upload Class Initialized
INFO - 2025-06-26 14:54:47 --> Model "M_App" initialized
INFO - 2025-06-26 14:54:47 --> Controller Class Initialized
INFO - 2025-06-26 14:54:47 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:54:47 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:54:47 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:54:47 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:54:47 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:54:47 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:47 --> Final output sent to browser
DEBUG - 2025-06-26 14:54:47 --> Total execution time: 0.0539
ERROR - 2025-06-26 14:54:52 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:54:52 --> Config Class Initialized
INFO - 2025-06-26 14:54:52 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:54:52 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:54:52 --> Utf8 Class Initialized
INFO - 2025-06-26 14:54:52 --> URI Class Initialized
INFO - 2025-06-26 14:54:52 --> Router Class Initialized
INFO - 2025-06-26 14:54:52 --> Output Class Initialized
INFO - 2025-06-26 14:54:52 --> Security Class Initialized
DEBUG - 2025-06-26 14:54:52 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:54:52 --> Input Class Initialized
INFO - 2025-06-26 14:54:52 --> Language Class Initialized
INFO - 2025-06-26 14:54:52 --> Loader Class Initialized
INFO - 2025-06-26 14:54:52 --> Helper loaded: url_helper
INFO - 2025-06-26 14:54:52 --> Helper loaded: form_helper
INFO - 2025-06-26 14:54:52 --> Helper loaded: file_helper
INFO - 2025-06-26 14:54:52 --> Helper loaded: security_helper
INFO - 2025-06-26 14:54:52 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:54:52 --> Helper loaded: date_helper
INFO - 2025-06-26 14:54:52 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:54:52 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:54:52 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:54:52 --> Helper loaded: log_helper
INFO - 2025-06-26 14:54:52 --> Database Driver Class Initialized
INFO - 2025-06-26 14:54:52 --> Email Class Initialized
DEBUG - 2025-06-26 14:54:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:54:52 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:54:52 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:54:52 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:52 --> Cart Class Initialized
INFO - 2025-06-26 14:54:52 --> Upload Class Initialized
INFO - 2025-06-26 14:54:52 --> Model "M_App" initialized
INFO - 2025-06-26 14:54:52 --> Controller Class Initialized
INFO - 2025-06-26 14:54:52 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:54:52 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:54:52 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:54:52 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:54:52 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:54:52 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:54:52 --> Submit signature started with data: {"id_pengajuan_ttd":"MksrakVUbkdKODFxQU4zVlVkUm5tZz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAGHBJREFUeF7tnQvwblVZxh8VOBwVQUlBh4tp4qCGjBLOeKNMgbSyEtRAMU0tyUsXdFSkiyiamal4GS\/piMCoSBfLG5mGIimiAWaUNiaCiMZFRUCy23o4a9c639n7+\/Zl3dezZ86c\/zn\/vdd61+9dez97rf2ud90KOkRABERABEQgAwK3ysAGmSACIiACIiACkCCpE4iACIiACGRBQIKUhRtkhAiIgAiIgARJfUAEREAERCALAhKkLNwgI0RABERABCRIcfvA\/6ypjr\/7bwA7xTVJtYmACIhAHgQkSHH9sE6QVi2RQMX1jWoTARFITECClNgBPdX\/J4BbAztEQFKg+Ltd8jNZFomACIjAcgISpOUMQ5fQJ1AUJ\/65TejKVb4IiIAIxCIgQYpF2l89\/M606jeKE0dVOkRABESgWAISpGJdd4vh\/2XFyfUjxelmAFvLbpqsFwERaI2ABKkej\/\/QTuGtipMi9+rxsVoiAlUTkCDV6d4vATiwZ2qP4qTvTnX6XK0SgeIJSJCKd+GoBnBqb\/UbE6f2LgVw31El6CQREAERCExAghQYcIbFD0XtUbR2ztBemSQCItAIAQlSI44eaOZNALasTO0ppLztPqHWi0AyAhKkZOizrFgh5Vm6RUaJQBsEJEht+HlOK4dCyhW1N4emrhEBEdhIQIK0EZFOAPAfNulr34LcqwDcTZREQAREYCkBCdJSgm1ePzR6UjqjNvuDWi0CXghIkLxgbLqQKwHsrXRGTfcBNV4EvBCQIHnBqEIcAqth5cqzp+4hAiIwioAEaRQmnTSTgBu1J2GaCVGXiUArBCRIrXg6bTslTGn5q3YRKIKABKkIN1VjpISpGleqISLgn4AEyT9TlbiZQLeVu\/rfZlY6QwSaIaAHQjOuzqah3ShJ35SycYkMEYE8CEiQ8vBDC1acBuDJtqFcx7RTC41WG0VABMYTkCCNZ6Uz5xNwt79Qn5vPUVeKQNUE9HCo2r1ZNE5TdFm4QUaIQP4EJEj5+6hkC7vgBe1UW7IXZbsIRCIgQYoEurFqbgawi20zE7NyzyUdIiACIrCWgARJHcQ3AX0v8k1U5YlAIwQkSI04OlIz9b0oEmhVIwI1EpAg1ejVNG3S96I03FWrCFRDQIJUjSuTNYTZvW9ja383gOOSWaKKRUAEiiYgQSrafcmN1xRdchfIABGoh4AEqR5fxm6JxCg2cdUnApUTkCBV7uAAzVMKoABQVaQIiAAgQVIvmEJAId1TaOlcERCBSQQkSJNwNX2ypuiadr8av4bACQB+FcC+dhE4n6vus3Xsc5aRqtcD2KNV2mNBtcpH7d5GQCHd6gmbCPymfSjvD2CrfSBPeSivPovcPbP4c9+zqpV9ta4DcKdNDsjs948B8MGpNkmQphJr6\/wYKYB+GsDLARwI4LYrD7J1\/VN9t62+GLK1nbAN1eH+nj\/zD++Ny82o6E8BvNqzcd8BsJtzL5S2d9jBAM4FcMxUUdJN7bknVVLcOwA8BcCtbXs4XdcdEolKnLzSjDkP5ZsAXGYfyq+tE0uyVpU6Rf4jVoxeD+AtU+lJkKYSS3N+KaOIoYfa6hsmF9NeDeAcAE9Lg1S1ikC2BEoVIwLlPf1ZACfNoStBmkNt2zUcRRwOgG8E3P107Hx5TOab3nr7Wt\/ZtyoiPJf\/x+zdnNO+0E61XTAfoa4UARGwBP7E3FfPc54jpU3Tdc9E\/j37JTPmw3FOz3scgKMB3A\/AXew3Bm5l0Nm9av+c9sy5Zk5bugf60LWr4tFnV0xb57ZxzHXrhLL7Hf9mmPn3AXwFwLsAvHlM4TpHBAoi8EP7QtuZXOreYScDeJB9SZ+Nv+9teHZhhV449uHYfczkd5UhQewQhBKOTVNiXdjol8yDnKGonxnpkyVTBKcCeCSAfQDs6nx3yulb0xgfk8GNAK4E8DEAzxnJTqeJwBwC7po+Xs9\/c6alxOPXADwXwGF2Kn52G3IQJPdhwYcCp4Q+AOAsAGfPaBkjXp5oR1Rd0s\/Yo42+B6D75s8InW\/Yt35GmKU63Ci6EqYInmWDLe5lIptub5O6bno5INtQLwh9fuv8zEip0kJ1U\/XDlurtXv7YZvaV7xW+7uj9AB5lxeiipY6MeaPS1ouN0NzXeYuO\/bBweW0abXQf3v+20gzW7o3BN5tPLu1MlV1\/KIATARwC4I52B9wl4iehqqyDTGzOqhB1EawTi8nm9OPNi94f2M8oHED8sg\/LYgvSWJv7hGvd2yiHu98G8B47VTW2nhbPc7eLKHW+uhS\/\/TuAPa2xQ\/eahKoUb063k6PkOxQeqLDa6iNNINcbANwdwPvsWqPpZAauyFWQvDVQBW1HYMm3IqH0R0BC5Y9ljiW5L320r4YXvx+1AsQZg48DOAIA2+n1kCB5xZltYe4H1BpujmxBLzRMQrUQYOLLVwMV+MDeObFNPqpnCqCfAfBFAE8GcImPQvvKkCCFIptPuW4wRenz1vlQjWvJFKG6BsCd45rXdG0M22bwlBsg9joAv1UBlbfb7+dXmeCL3zbLbxjAEPSQIAXFm7Rw9yMqb5pdklqjykMQkFCFoLq5TPfe6s4uIUp1c8u2nfH7VoA4wjslQK6+QTskSGNdVM55zC\/G9UA8arpJyvFAekslVH59wAezu\/6wK7226W\/mr3yljSp9W4q1eBIkvx03dWnum9unzQLPh6Y2SPVnRUBCNc4dfwHg53vWr3Wps7oXvnGl5X\/Wg22C3AMAsO3MkJPkkCAlwe69UjeqR6Mi73irL1BCtS1TAp+H7jOxy87SLbCvrSMwD+dfmoSoFCS+wP7C0kwLSwFJkJYSTH+9QrnT+6BWC651sghsWkdVWjBF17bVdlGEuKUGw5xrPv4MwGPNOqIv240Vz8+hsRKkHLwwzwaFcs\/jpquWEyhVqIZGQXypKzWP3FRvMvfkM0zuOfrwRTZ92dQygp0vQQqGNmjBCuUOileFzySQm1AxL+bq1jBsGu8fJgTlh\/tWjhcAeKHl8RrTaEbSZXdIkLJzyVqD3KCFWhbdleUBWTuHQEyhWl2c2glQS6Mg10dHmfRFFKC9AZwG4OlzHBjrGglSLNLL6uENzQSf3c2lBa7LeOrqPAj4EKpWQrKneuwgAO82Oyb8uNmn6MMAHjO1gBTnS5BSUJ9Wpzsq4k6t2tJgGj+dXR6BMUK12ipOw1GcWl8AzinKj5rs\/Y8wIvQ5AE8wW7b8WyldQIKUr6fcnSQVyp2vn2RZeAJDo6A+UWp1ao4szgTweABfM+HbzwbwkfCu8VuDBMkvT1+luaMi+cgXVZVTCgG+0e8\/sDB1deNDboHAhZyra4i6tvJl7gd2355S2j\/Vzn+xOzZzx+PfM5uTvmlqAbmcr4ddLp7YZodCufPyh6yJR8DnwlSuI9rXmt63zoi\/utyKXrwW+q\/pLWbN1FNtcleK0n38VxG3RAlSXN7ratMC13x8IUvCE+Cohd97+gSDO5Aya4DPg6MHpvzpe+Z1GRnOtlNePusNUdZJdg0R28MMCw8LUUmKMiVIKahvX6c7Pce3xFYW6KUnLwtiE8gtJHvdt6lOpPYxa5a+GRvUQH3HmaCm1wPYHcA\/2gi6TEzzY4YEyQ\/HOaWcB+Ah9kIFLcwhqGtyJ9A3DUebc+3vdzXrdK7Y8D0qRdDEg2zOub1sWiPmnrsyd+fPsU+CNIfa8mvcURGnLrYuL1IliEBSAsx8wI\/pfcEFFCCKU4m7p6YMmuBI6AtmQes9ADAB7hPt9uFJHR2ycglSSLo7ls1UJt1NmetbYlwiqq1UAjfbvjz0TaZUARrjjxhBExcBuD+A6wGcAOCtYwwr\/RwJUjwPKpQ7HmvV5J\/A0PeWLq\/ihQAO9V9tMSX6Cpr4BIDDTNACBf+PzWLflxRDwIOhEiQPEDcUoVDu8IxVg38C677\/UIRq3SPIJ8lNQRNuCjBODf6S\/b52ug3n9mlLEWVJkMK6SaHcYfmqdD8ErrYpqYam31J8yPfTsvxKGRJ6MmZmhSJyzoXCKkEKQ9YdFSmUOwxjlTqfwKY3d+aS426iOsIR4HehP1opvvnvyhIkvx3u4QDOtUU237n8olVpCwho+m0BPM+XcjsIBigwe\/+lTnYF9xsznx03mG9Iu3muO\/viJEj+XOR2KEbTbfFXtEoSgdEELgBwiD27LwuCpt9Go\/R6IreBYBbubq0Ts3F\/paeG1cXDTb3YSpCW9znmkDpAo6LlIFXCLALMCs8Ag6HvP\/y9Xo5mofVyEX3DkdC9AFxjtoJ4CoAPjij5lQC4y2vnVwoTF+3uN+LaYk+RIC1znTsq+jKAey8rTleLwEYCm6bfjjdv4Uy6qSM9AYbCP9BOv73Ypv2ZY1UzoyYJ0pzuAWhUNI+brppGYFP2A4VfT+MZ6+xzADwSAKfuTzWC9HxPFX\/KphtzR01KruoJbqnFaFRUqufyt7vl7Af5e2ezhWfYHVp55nvNN6JjN18y+wz3OcRC+O\/i14ZphDS+P2hUNJ6VzhxHQNkPxnHK\/SyGbz\/HbqfxMQCHRzT463ZzPnfU9CqzKeELI9rgrSoJ0jiUGhWN46Sz1hPY9P2n+DfcxjrAc40InWLWE90OwOed6MZUGIofNUmQ1ncdjYpS3Vrl16vsB+X7cKgFzKbwLvN9aE8bun2gzWaeS4uZkJUi6Y6a3DRFudi5gx0SpGHXaFSUbbfN0jBlP8jSLV6NYuj2x+0UGTftOwLAF73W4L+wokZNEqQdO4BGRf5vihpL1PRbjV4dbtM\/mUAFjoSuM5vjPRPA+wtrPgNmuGV8d2S54FaCtH2v0qiosLsskrnKfhAJdIbVfMZuq3ETgJeazTT\/MEMbp5qUbdJnCdI2V2pUNLVL132+sh\/U7d8xrWM2hSPNfkSciuVCYwYw1HRkKUoSpG3x+x0HZVuo6ZYb35YhAeK0Bv8o+8F4lqWf+U4AT7LPhD8HcHTpDVpjf3ai1LIgaVRU8Z02oml934A6AVL49QiAlZ3yMrNd+O\/YvH\/M2P9TlbVvqDlZiVKrgqRRUSN3m9PMb9s9fvoyYBcREtuey6K0mAEKr7ZbPVwM4OAoteZVSTai1JogaVSU140Q2pqhUZC2YAhNPv\/yuf3DewDcGcBXATwAwHfzNzuYhVmIUkuCpFFRsL6cTcHPMg+YN\/ZsxcCpuA8B+NlsLJUhqQjczaT2OR\/A\/gC+BeCxAD6bypjM6u2ekcl0IVnFER2hUVFE2Amq6luQqm9BCRxRQJVcxHo\/OxJi1NxpBdgc20TeO8k2GK1dkDQqit2d49S3uj8Ma+WNxLUiTJmiQwRcAt22DT8wQQuvMFmxTxaeQQK8j3gk0YYklUboDBoVRYAcsQq+se3Uc5NUkXI\/IsfWquIOrXvYPHMM5+b+UjrWE+gyOiTRhiSVBu4RGhUFBhyp+KGABP7\/zpFsUDVlEqD4HGcyKzB68lqbBLXMlqSxupvyjh59WpsgcUi+xU7fRIeZpu9UU+u\/mjn9ewwEJMiX1bg5aEOeBuDNNmfbFQD2DVpbvYUnC26oTZCSzn\/W2z+DtWwoIEFh2cGQV1nwrmY6jtm3OT3HrRcOAcCsKzrmETgLwFE2gWzUTBU1CVIyVZ\/n82avWk2HTxB8keBakB9rlooaPpcAR9b3BMD0TyeaoBbu3qpjOYEk03a1CFIXdaWP3Ms7ou8S+vLEKSzbN+X2yuO+RD9pm82cc49rD0HQFieZbapFkJKoedDuUHbhQ2HZnKJz92Qpu5WyPgWB19jM28w3eAmA+6cwovI6k2VtqEGQkih55R1yavNuMPvEbFVY9lRsOn8CgUfbbxrsZ8ywsPeEa3XqeALJxIgmli5IHTzGzvPDpo54BJQnLh7r1mtiYlzmnLvRpn\/6ROtAArU\/qRjVIEgaHQXqmT3F\/jUAvqX2Zcv+DRtuG88a1dQCgW7bcL78MFjhRS00OkEb3UCjpFub1zJCSgoxQQeKVaXyxMUirXpcAh9wEuH+DYAjhCcIAWZA6RaZZ\/EMLV2Q6KXkw8wgXSVdoUNh2VcDuEs6s1RzAwR+16T5OcmmidLuzeEcfp1ds8UashCirqk1CJIrStkBDtenvJa8KkIKy\/aKV4VtIMCFrH9nE+Mq1U+47nIhgAfa4nmPP9u8ZL4pXHXTS65FkLqWZzMXOt0Vya7ovsPxb+WJS+aGZiv+BgDuUcTAJOafe1+zJMI1\/Hi7T1hXw+dtNotwNc4suTZBkjCN7wjuWqHvAdh9\/KU6UwQWE+BDkbu08iXybQB+fXGJKqCPgPuS\/h0Ad8wZU62CJGFa3+v03S3nu7Ju284E8ASbifvTAB5ad3OTtc4VImZLKWJBeu2CJGHa\/n5gx+S+Qjw4Qup+TnbXqOJmCHB7+dfaB+NlAO7eTMvjNrTozxatCNKQMLWUVdrtqK35Pe4jQbW5BJhR4Z\/tlDCnhu9tpueuEiLvBIoWoo5Gqw+modBmxuXXmPHBDVzQ3kLenwUqcIDA1wDsD4D31Qlmo7xTRco7AfdbcFYh3HNa2qoguaz6UuDw98U7107LdQJ0HoCHzekkukYEJhJgX3uIDVh4r9mb6JiJ1+v0zQTc6fcanlW3tFiCtKPjh0ZPdDozDJdyKHChFE\/VYyd3a32GvU\/+wUbR1dO6PFpykzOLU40QtT5lN7ZrcUt0Rqf05W\/rRlFM\/HjXsQVGOI\/pfjrhVOBCBOCqAo8328+fBmCL3bmV64p0+CWQbXYFn83UCGkazb7cbn0ldJkOOErpckVNq2ne2RoVzeOmq+YTuAbAnQBwCxJumMdsADr8EWBE4n62OD5XuHj4dH\/F51WSBMmPPzify2815LmJqRtg4Gt09SlnPYd2zfXjU5WyngAj5xgxx5e0k03\/f6mAeSXwuZVsCmcAeJLXGjIsbNPDM0OTizPpmzYpacd6E\/OpoyuFcxfXJYo2+KMAHmVb8CEnK3fRjcrIeI5+jnXs4YjzJzKyL6gpmx6OQStX4bcQmDO66rYCVzi3OlEsAq8w03LPt98nLzU55+4Tq+JG6uHoh9\/humfy123IfCPN39ZMCVLe7h47uiomNUjeuGVdD4GHA\/gwgNua7NDcgoQ7t+rwS6CofHN+m759aRKkkHTDlO0GLrj+ky\/D8G65VGZU2AsAQ42PAsApOh3+CLhCxIjerf6KLrMkPcTK8dt3AdxhwFz5sRw\/lmDpxQAOsgur3wjgeSUYXZCNrhBx+j1mJG7WmPQgy9o9\/2dc32LdLzibbZXRClmZO4GzAfyiNZIb5j0id4MLs8+9jxUN2+M8CVI5PVoBDOX4qjRLGazwcvum\/lUA9yytAZnbW0Xi0xiMJUgxKKsOEciTwAF2IetuALh5GzOO8FuGDj8Eqkp86gfJ+lIkSDEoqw4RyI\/A5QD2sZm4uVfRO\/IzsViLmN28+y5UXb65kF6RIIWkq7JFID8CXXJOTiNx3ctT8zOxWIuuB3B7a72EaIYbJUgzoOkSESiQwAXOin+KEtcV6fBDoBttsjQJ0QKmEqQF8HSpCBRAgGuHjrSL4LmuKKfM9AXgW2viuQC4cLg7XmKDQ0pvVzL7JUjJ0KtiEQhK4K0Anm6FiGvY9ghaW1uFnwjgZU6TPwngsLYQhGmtBCkMV5UqAqkIvMDs4XWKzTl3IwDuTURB0uGHgBvCfQWAff0Uq1JIQIKkfiACdRA43CyU\/iu7oSSjvH4OwDl1NC2LVrhC9H0ADJXX4ZmABMkzUBUnApEJ7A7gShukwHUvLzY\/vyqyDTVX5wqRkhgH9rQEKTBgFS8CAQlwMSsFiZFdbzfC9MyAdbVWtNL8JPC4BCkBdFUpAgsJcFuSva0QfQTAoxeWp8v\/n4DS\/CTsDRKkhPBVtQhMJMApo53sNdzi+tCJ1+v0YQISogx6hwQpAyfIBBHYQKBLrMvT9B3Db3eREPnluag0CdIifLpYBKIQcAWJFfLfZwLgttc65hGQEM3jFvQqCVJQvCpcBLwS+BWbBNW9bylO31IGhtGcJUSjUcU\/UYIUn7lqFAFfBLge5nYrhXFK71gAZ\/mqpJJyJEQFOFKCVICTZKIIjCDAHYQPXlnsztHTRQAeMOL6Wk+REBXkWQlSQc6SqSIwksDRAM5w9uTpLrvB2R5hZFFFnsZ0SUzr0z3flIG7EDdKkApxlMwUgQUEuG5pr57REx\/UnOK7FsDfAzgOAEWr1IO73W5xjJcQFeZJCVJhDpO5IrCQwOkAjpmYx5IPdle8zrMb++UgXpySPGhlNHSJnb5ciEqXxyYgQYpNXPWJQL4EGCDxTpOU9cEA9rSJWvmMmPKccMXragDnBxIv99sQid4MYNd80cqyMQSmdLQx5ekcERCBNgj4FC9mJ79mhHhdZsLe91uZktvHJpdtg3rlrfxfocQo09QbbJsAAAAASUVORK5CYII="}
INFO - 2025-06-26 14:54:52 --> Canvas signature saved: 685cfccc31ee9.png
INFO - 2025-06-26 14:54:52 --> Signature by: vp_finance
INFO - 2025-06-26 14:54:52 --> Inserting signature to database
INFO - 2025-06-26 14:54:52 --> Signature saved to database successfully
INFO - 2025-06-26 14:54:52 --> Starting Excel processing
ERROR - 2025-06-26 14:54:52 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 766
ERROR - 2025-06-26 14:54:52 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 766
ERROR - 2025-06-26 14:55:01 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:01 --> Config Class Initialized
INFO - 2025-06-26 14:55:01 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:01 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:01 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:01 --> URI Class Initialized
INFO - 2025-06-26 14:55:01 --> Router Class Initialized
INFO - 2025-06-26 14:55:01 --> Output Class Initialized
INFO - 2025-06-26 14:55:01 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:01 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:01 --> Input Class Initialized
INFO - 2025-06-26 14:55:01 --> Language Class Initialized
INFO - 2025-06-26 14:55:01 --> Loader Class Initialized
INFO - 2025-06-26 14:55:01 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:01 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:01 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:01 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:01 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:01 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:01 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:01 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:01 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:01 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:01 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:01 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:01 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:01 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:01 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:01 --> Cart Class Initialized
INFO - 2025-06-26 14:55:01 --> Upload Class Initialized
INFO - 2025-06-26 14:55:01 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:01 --> Controller Class Initialized
INFO - 2025-06-26 14:55:01 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 14:55:01 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:01 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 14:55:01 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 14:55:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 14:55:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 14:55:01 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 14:55:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 14:55:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 14:55:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 14:55:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 14:55:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 14:55:01 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 14:55:01 --> Final output sent to browser
DEBUG - 2025-06-26 14:55:01 --> Total execution time: 0.0706
ERROR - 2025-06-26 14:55:06 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:06 --> Config Class Initialized
INFO - 2025-06-26 14:55:06 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:06 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:06 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:06 --> URI Class Initialized
INFO - 2025-06-26 14:55:06 --> Router Class Initialized
INFO - 2025-06-26 14:55:06 --> Output Class Initialized
INFO - 2025-06-26 14:55:06 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:06 --> Input Class Initialized
INFO - 2025-06-26 14:55:06 --> Language Class Initialized
INFO - 2025-06-26 14:55:06 --> Loader Class Initialized
INFO - 2025-06-26 14:55:06 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:06 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:06 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:06 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:06 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:06 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:06 --> Cart Class Initialized
INFO - 2025-06-26 14:55:06 --> Upload Class Initialized
INFO - 2025-06-26 14:55:06 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:06 --> Controller Class Initialized
INFO - 2025-06-26 14:55:06 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:55:06 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:55:06 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:55:06 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:55:06 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:55:06 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:06 --> Final output sent to browser
DEBUG - 2025-06-26 14:55:06 --> Total execution time: 0.0316
ERROR - 2025-06-26 14:55:06 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:06 --> Config Class Initialized
INFO - 2025-06-26 14:55:06 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:06 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:06 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:06 --> URI Class Initialized
INFO - 2025-06-26 14:55:06 --> Router Class Initialized
INFO - 2025-06-26 14:55:06 --> Output Class Initialized
INFO - 2025-06-26 14:55:06 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:06 --> Input Class Initialized
INFO - 2025-06-26 14:55:06 --> Language Class Initialized
INFO - 2025-06-26 14:55:06 --> Loader Class Initialized
INFO - 2025-06-26 14:55:06 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:06 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:06 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:06 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:06 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:06 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:06 --> Cart Class Initialized
INFO - 2025-06-26 14:55:06 --> Upload Class Initialized
INFO - 2025-06-26 14:55:06 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:06 --> Controller Class Initialized
INFO - 2025-06-26 14:55:06 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 14:55:06 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 14:55:06 --> Final output sent to browser
DEBUG - 2025-06-26 14:55:06 --> Total execution time: 0.0143
ERROR - 2025-06-26 14:55:06 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:06 --> Config Class Initialized
INFO - 2025-06-26 14:55:06 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:06 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:06 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:06 --> URI Class Initialized
INFO - 2025-06-26 14:55:06 --> Router Class Initialized
INFO - 2025-06-26 14:55:06 --> Output Class Initialized
INFO - 2025-06-26 14:55:06 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:06 --> Input Class Initialized
INFO - 2025-06-26 14:55:06 --> Language Class Initialized
INFO - 2025-06-26 14:55:06 --> Loader Class Initialized
INFO - 2025-06-26 14:55:06 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:06 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:06 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:06 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:06 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:06 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:06 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:06 --> Cart Class Initialized
INFO - 2025-06-26 14:55:06 --> Upload Class Initialized
INFO - 2025-06-26 14:55:06 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:06 --> Controller Class Initialized
INFO - 2025-06-26 14:55:06 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:55:06 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:55:06 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:55:06 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:55:06 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:55:06 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:06 --> Final output sent to browser
DEBUG - 2025-06-26 14:55:06 --> Total execution time: 0.0948
ERROR - 2025-06-26 14:55:15 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:15 --> Config Class Initialized
INFO - 2025-06-26 14:55:15 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:15 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:15 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:15 --> URI Class Initialized
INFO - 2025-06-26 14:55:15 --> Router Class Initialized
INFO - 2025-06-26 14:55:15 --> Output Class Initialized
INFO - 2025-06-26 14:55:15 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:15 --> Input Class Initialized
INFO - 2025-06-26 14:55:15 --> Language Class Initialized
INFO - 2025-06-26 14:55:15 --> Loader Class Initialized
INFO - 2025-06-26 14:55:15 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:15 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:15 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:15 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:15 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:15 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:15 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:15 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:15 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:15 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:15 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:15 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:15 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:15 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:15 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:15 --> Cart Class Initialized
INFO - 2025-06-26 14:55:15 --> Upload Class Initialized
INFO - 2025-06-26 14:55:15 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:15 --> Controller Class Initialized
INFO - 2025-06-26 14:55:15 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:55:15 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:55:15 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:55:15 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:55:15 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:55:15 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:15 --> Final output sent to browser
DEBUG - 2025-06-26 14:55:15 --> Total execution time: 0.1655
ERROR - 2025-06-26 14:55:21 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:21 --> Config Class Initialized
INFO - 2025-06-26 14:55:21 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:21 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:21 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:21 --> URI Class Initialized
INFO - 2025-06-26 14:55:21 --> Router Class Initialized
INFO - 2025-06-26 14:55:21 --> Output Class Initialized
INFO - 2025-06-26 14:55:21 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:21 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:21 --> Input Class Initialized
INFO - 2025-06-26 14:55:21 --> Language Class Initialized
INFO - 2025-06-26 14:55:21 --> Loader Class Initialized
INFO - 2025-06-26 14:55:21 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:21 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:21 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:21 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:21 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:21 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:21 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:21 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:21 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:21 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:21 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:21 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:21 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:21 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:21 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:21 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:21 --> Cart Class Initialized
INFO - 2025-06-26 14:55:21 --> Upload Class Initialized
INFO - 2025-06-26 14:55:21 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:21 --> Controller Class Initialized
INFO - 2025-06-26 14:55:21 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:55:21 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:55:21 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:55:21 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:55:21 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:55:21 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:21 --> Submit signature started with data: {"id_pengajuan_ttd":"MksrakVUbkdKODFxQU4zVlVkUm5tZz09","signature_type":"vp_business_development_marketing","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAEYtJREFUeF7tnUnMLUUZhl\/GCwgXmRGZkYCK4BAThxinKJgQDepSIxiiERLduHBauHBauNEEjIaIRpcq0ZAIGgcWDolRAVFRBhkUGUVAZLigntd0haI5Q\/fpru6q7qeTzr3n\/NVV3\/d81f2eGrpqN3FAAAIQgAAEMiCwWwY2YAIEIAABCEBACBKVAAIQgAAEsiCAIGURBoyAAAQgAAEEiToAAQhAAAJZEECQsggDRkAAAhCAAIJEHYAABCAAgSwIIEhZhAEjIAABCEAAQaIOQAACEIBAFgQQpCzCgBEQgAAEIIAgUQcgAAEIQCALAghSFmHACAhAAAIQQJCoAxCAAAQgkAUBBCmLMGAEBCAAAQggSNQBCEAAAhDIggCClEUYMAICEIAABBAk6gAEIAABCGRBAEHKIgwYAQEIQAACCBJ1AAIQgAAEsiCAIGURBoyAAAQgAAEEiToAAQhAAAJZEECQsggDRhRG4GZJx0jy\/RPOugt93Vv\/XcMmlOE09fLq1zWxp0mawkKFuSURoAKWFC1s7ULgr5KOGEhEmti5TESaXJc6Dc+E1ITJfyUBKh+VI2cCQ4vIstaIvwvnXZKOzhnYlrb9pxJq+7n7lnlwGQQ6E0CQOiMkgwYEHpO0Z9St1Ge9m6uINMC+McmNkk6qUj0haa+NV5AAAgkJ9PlgSGgmWWdM4FRJ19XGUjbVq00icrukEzP2eQqmPRm1hjbFawr+4kMBBKiIBQRpZBP\/VP2KDl05TepMEBx3Bd0k6ZSRfaD4pxOgi44akSWBJg+XLA3HqN4ItO1OC2ITxlXOlnRFb9aQUWoC8Y+FPVIXRv4QaEMAQWpDq7y0Z0m6fMvuND+4PK6wozy3sXgJAbroqBbZE0CQsg\/RWgPpTis7fkNZTxfdUKQppxMBBKkTvkEudiul6fhNvTvtNEnXD2IlheRKgC66XCODXc8ggCDlUSl2VaKz6q3\/YGUsOHSn5RG7XK1wnfJUex+eWPK8XA3FLggEAgjScHXhfkk71yw1s0x0LltMqX7ncCZS0kQI0EU3kUDOzQ0Eqd+If0vSOQ1fAA2z1CxUh\/ZrBrnNlMA7JLkO+mDVhZlWgpLdRpDWR89L1xy1ZOHKcMP733UMg+j4FytvwZd8p+Rve2gV2dKfSHpD\/iZjIQSeTgBBeorHulWV19WbeNA49NlTzyAwJIF4bJG16IYkT1m9EkCQnureqIP1TX7HRBfT7LUSkdloBOJ3i+6RdPhollAwBHoggCD1AJEsIDACAVpFI0CnyLQEEKS0fMkdAn0TiFtFj0rat+8CyA8CYxFAkMYiT7kQaE+A6dztmXFFQQQQpIKChamzJRC3ivx\/Js\/MtipM23EEadrxxbt8CHxY0vmSjpG0z5LXBcK9WL8naRXlE0MsSUwAQUoMmOwnT8AvNh+44X20thB8X3ppqLA9BK2itgRJXyQBBKnIsGH0iASulPSmJQJUf4\/Nnz3pwLvfXiLp8w1sDi9SO6nvTVZbaACNJNMhgCBNJ5Z4ko5AvApCKMVi4e\/7Gs\/xRol7Ry44bzbQSxdTcs6QAIKUYVAwaXQCYcuP+v2RssXCe0Wjhx0DxiaAII0dAcrPgcCqcSCLxFWL8\/UJjXykmuTgImgVJQRN1vkTQJDyjxEW9k\/Ai4++dsU40AOSDuq\/yKU51rsCuR8HAk8xeRLgBsgzLljVP4EhxoGaWn23pMOqxLbLC6I+LmlH0wxIB4EpEkCQphhVfDKBMcaBmpCPhdH3X\/jMvdiEHmkmTYCbYNLhnZ1zq1pBP5R05sg0fhyNRYXJEZ4W7lZRyskSI7tN8RBoTgBBas6KlHkS+J6ks6PxID\/chxwHakIlFkpvSf9tSTdJOhExaoKPNHMhgCDNJdLT89NjLvEuvDnOUNsVvacUt4I+vvj+U4jR9ColHnUjgCB148fVwxOod8vdJ+nQ4c3YWGJ9rCi+ILxzxP23ESMJ5kSAG2JO0S7b1\/gBn\/OYS7wy97JWG2JUdj3E+oQEEKSEcMm6M4F7JR0S5ZKzEH1X0lsrW1fZiRh1rhJkMGUCCNKUo1uub3Erw154LCZe5y03z+LW262Sjl9iYEjzicXY16dzcwB7IJADAQQphyhgQyBQ75a7PGp15Egp3iJiXest+HWLpBNydASbIJADAQQphyjM24Zl07a9ckHuR9ON80I6r+btjfk4IACBFQQQJKrGWARKmLa9jE3citu0cV5T0RorBpQLgawIIEhZhWMWxpQybbsejAclHVB92WRyRZjAcJekI2cRWZyEQEcCCFJHgFzemEAp07Y3tYreLumyNV5\/Q9K7qr+\/RdIVjQmREAIzJ4AgzbwCJHa\/pGnby1Bseqeofs3DkvarvuTeSly5yH56BLhpphfTHDwqbdp2ndk5kr7TonvOSRkvyqHmYUPRBBCkosOXnfGlTdve1D33kKSdDSgHvz0NPF5fr8GlJIEABAIBBIm60BeB0lsITd8pqvMKkxeuXYwtndEXTPKBwBwJIEhzjHr\/PoeHcqkthG3E9JpFt97pjBf1X5nIcb4EEKT5xr4Pz78q6bwqo4slXdhHpgPm0eadotissK1Ek+nfA7pDURAomwCCVHb8xrQ+3uuntHrkJXyOq+C1FZVtWlNjxomyIVAMgdIeJMWAnbihJT+U41aRly16W4tYha5JT+\/ev8V1JIUABBoQQJAaQCLJ0wiUKkZt3ymKnT5L0verL7652H783dQJCECgfwIIUv9Mp5xjqZMXgt1tu+ccyzslHVEFlftlyrUb30YnwA02egiKMKDUyQtx99w2MwBDq2obISsisBgJgZwIIEg5RSNPW0qdvNC1azFcv2wb8jwjhVUQKJwAglR4ABOb3\/Whnti8ldl3FRNW6h4rcpQ7awII0qzDv9b50sVo015Fy5xnpW7uBwiMSABBGhF+xkWXPnmh6Rp0cQhYqTvjColp8yCAIM0jzk29vEjSBVXi0lZeCCL6OUkfbepwla7U1mBLN0kOgbwJIEh5x2dI60qdvPBZSR+pQG1Tn1mpe8haRlkQWENgmxsYoNMjUGoLId5WfJu6zErd06vLeFQwgW1u4oLdxfQlBEoVo7BdxDbvCLFSN7cCBDIkgCBlGJQBTSp18kKXF1ZZqXvACkZREGhDAEFqQ2s6aePJC5dKem9BrnVp0XW5tiBEmAqBMgkgSGXGrYvVpU5esHCeWzm+TTcdK3V3qTVcC4EBCCBIA0DOqIiSWgjXSzpZkutoXE+\/Fm0K2AQtK3U3oUQaCGRAAEHKIAgDmZCzGHmCwu414alj2aZVxErdA1UuioFAHwQQpD4o5p9H6K7aZjmdvr3bJD621eK5Z8eCcxbgjq5xOQSmSQBBmmZcg1dflvS+6sNXJL1\/BHdXCZCFx+cNkk7t2a4u+x\/1bArZQQACTQkgSE1JlZcuvKdjy4eM8zoB6qPlsy4SV0s6o0rwA0lnlhc2LIbAfAkM+aCaL+XhPY83pmtbulsXrhehlRGub1tX+up6a2o\/XXRNSZEOApkSaPuQydQNzFpCoC4oqyCFdF3rwtACFPtT6gu+VFwIQCAi0PUhBEwIjEngVknHVgZ8UdKHxjSGsiEAgW4EEKRu\/Lh6PAJ00Y3HnpIhkIQAgpQEK5kmJhC66B6XtCNxWWQPAQgMRABBGgg0xfRC4D5JB1c5eRmhr\/eSK5lAAAJZEECQsggDRjQgQBddA0gkgUDJBBCkkqM3D9sPkOSN+Hz8S5I\/c0AAAhMkgCBNMKgTcukhSftX\/uyU5M8cEIDARAkgSBMN7ATcootuAkHEBQi0IYAgtaFF2iEIvEeSt5jw8Q9JhwxRKGVAAALjE0CQxo8BFjxF4DFJe1cfqZvUDAjMjAA3\/cwCnrG7dNFlHBxMg8AQBBCkIShTxjoCX1h0zX2wSnCbpOPABQEIzJMAgjTPuOfi9a5oIz7qYi5RwQ4IjESAh8BI4Cn2\/7vChm0uvH05BwQgMHMCCNLMK8AI7l8p6c1VuddIevEINlAkBCCQIQEEKcOgTNikeONA6t6EA41rENiGAA+FbahxTVsCf1m8W3R8dZFX6qaLri1B0kNgBgQQpBkEeUQXvexPWO4HIRoxEBQNgRIIIEglRKlMG+PuuV9KemWZbmA1BCAwFAEEaSjS8ykn3rOIDfTmE3c8hUBnAghSZ4RkUBH4gKSLGSeiPkAAAtsSQJC2Jcd1MYG4e84Lo54HHghAAAJtCSBIbYmRPibgDfOeVX3xcLR3EZQgAAEItCaAILVGxgWL9eYulXQu3XPUBQhAoE8CCFKfNOeRV9w9d4GkL83DbbyEAARSE0CQUhOeTv7xXkVsnDeduOIJBLIhgCBlE4psDfmFpFfQPZdtfDAMApMhgCBNJpRJHIm75w6Q5EkMHBCAAASSEECQkmAtPtNYiG6RdELxHuEABKZF4GRJL5B0SnV\/Hi3p15GLnyzRXQSpxKils\/kJSXvQPZcOMDlDYA2BnZJOl3SqpJOq3ZOPknSYpIMluZdiR7WppdeG9Eoo\/5b0gKR7JV0V9WIgSFS1YgnEQvRktItrsQ5hOARGIHBEtar9cyUdWZ2HVGJyUCUofm\/vwEpADpVkEfJ3e1cbVvpe9AQiL0rsyUP3SLpj8bL5rZJuknS9pGslPTiCf8mLpIWUHHHWBSBEWYcH4xIQ2LdqeRwrya0Pi8jhkWhYLLxKvUViv6pFYrHYqzq9dYp7EfzsDOcyM92C8enub\/\/I87mrOh+V9AdJN0vy1ix\/lvR7STck8LeoLBGkosLVm7HxGBEtot6wklFCAm5NvE7SS6vuLAuKu7IsIH7A7xOJhgXDp8WjiWhYOHwf+L4IouHuMOf7iCSvQuIWi1sl91ctl7sl3VW1Xm6rWjBOy9GBAILUAV5hl14n6YWRzexPVFgAJ2TuaZJeLelFlbi4peIuLbdMgrBYTFZt5BhaH27hW0A8fvLPSDiCaHjl+Tur82+L1UU8QcciwpEpAQQp08D0aJb7oP3rMhzuGvADgQMCXQnsKemNkl4u6fmSjqm6v54ddXfFLZVl5YVuLYuLWyRujVhcLCTuznLXlvfT+nlXY7k+fwIIUv4x6mqhb\/j48I3vX5C\/XczS+VhtqmjXsri+XAInSnqNpDMk+f8emPcPGc\/s8riLx1DisZO6p6HVEsZK3H3lbi63Xtw6uVHS1ZWweOyEAwLPIIAgzaNSxKLk\/6+Kux8mnkbq2TyXLProL5oHnsl5+apqdQ2\/p+J3yDzjy60WD9S7S8wtmzC+sqnV4rEUt1o8tdjjJrdL+qOkXy0E7EeS\/AOHAwK9EECQesFYdCZeHPVMSc+pZhStqhMWMk9H\/ftiO\/IrF33x3pCPYzUB8\/TYiKf9+vQYiQfg\/T6Jx0p8ehZXGDexUPgdE8\/oimd1WTziQfowy8s\/Htxq8d\/XDdx7oD4M1rtLzKttuIXsqcT+4fE7ST+T5DFGDgiMSgBBGhV\/9oVfKOn8auDZD8\/w0uyq7pp692CuDvpXvet+GDRfN4V3yHukzi98Dt1h5mlx8Wd3h7nV4jFCz\/KyuPxmMRPtp1U3Wa7ssQsCKwkMebMRhmkReNnil\/xnJL2k+vW\/rmVV\/1u923DT577JuRsqtBzi90TCrC3\/3bO3\/K9bhW5ZuCsznG5l+PSLixYFtzg8o8unWx5uRXJAAAItCSBILYGRHAIQgAAE0hBAkNJwJVcIQAACEGhJAEFqCYzkEIAABCCQhgCClIYruUIAAhCAQEsCCFJLYCSHAAQgAIE0BBCkNFzJFQIQgAAEWhJAkFoCIzkEIAABCKQhgCCl4UquEIAABCDQkgCC1BIYySEAAQhAIA0BBCkNV3KFAAQgAIGWBBCklsBIDgEIQAACaQggSGm4kisEIAABCLQkgCC1BEZyCEAAAhBIQwBBSsOVXCEAAQhAoCUBBKklMJJDAAIQgEAaAghSGq7kCgEIQAACLQkgSC2BkRwCEIAABNIQQJDScCVXCEAAAhBoSQBBagmM5BCAAAQgkIbA\/wDVanu1Cka2QQAAAABJRU5ErkJggg=="}
INFO - 2025-06-26 14:55:22 --> Canvas signature saved: 685cfcea00038.png
INFO - 2025-06-26 14:55:22 --> Signature by: vp_business_development_marketing
INFO - 2025-06-26 14:55:22 --> Inserting signature to database
INFO - 2025-06-26 14:55:22 --> Signature saved to database successfully
INFO - 2025-06-26 14:55:22 --> Starting Excel processing
ERROR - 2025-06-26 14:55:22 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 766
ERROR - 2025-06-26 14:55:22 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 766
ERROR - 2025-06-26 14:55:23 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:23 --> Config Class Initialized
INFO - 2025-06-26 14:55:23 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:23 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:23 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:23 --> URI Class Initialized
INFO - 2025-06-26 14:55:23 --> Router Class Initialized
INFO - 2025-06-26 14:55:23 --> Output Class Initialized
INFO - 2025-06-26 14:55:23 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:23 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:23 --> Input Class Initialized
INFO - 2025-06-26 14:55:23 --> Language Class Initialized
INFO - 2025-06-26 14:55:23 --> Loader Class Initialized
INFO - 2025-06-26 14:55:23 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:23 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:23 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:23 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:23 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:23 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:23 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:23 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:23 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:23 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:23 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:23 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:23 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:23 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:23 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:23 --> Cart Class Initialized
INFO - 2025-06-26 14:55:23 --> Upload Class Initialized
INFO - 2025-06-26 14:55:23 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:23 --> Controller Class Initialized
INFO - 2025-06-26 14:55:23 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 14:55:23 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:23 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 14:55:23 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 14:55:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 14:55:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 14:55:23 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 14:55:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 14:55:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 14:55:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 14:55:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 14:55:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 14:55:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 14:55:23 --> Final output sent to browser
DEBUG - 2025-06-26 14:55:23 --> Total execution time: 0.0500
ERROR - 2025-06-26 14:55:30 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:30 --> Config Class Initialized
INFO - 2025-06-26 14:55:30 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:30 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:30 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:30 --> URI Class Initialized
INFO - 2025-06-26 14:55:30 --> Router Class Initialized
INFO - 2025-06-26 14:55:30 --> Output Class Initialized
INFO - 2025-06-26 14:55:30 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:30 --> Input Class Initialized
INFO - 2025-06-26 14:55:30 --> Language Class Initialized
INFO - 2025-06-26 14:55:30 --> Loader Class Initialized
INFO - 2025-06-26 14:55:30 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:30 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:30 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:30 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:30 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:30 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:30 --> Cart Class Initialized
INFO - 2025-06-26 14:55:30 --> Upload Class Initialized
INFO - 2025-06-26 14:55:30 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:30 --> Controller Class Initialized
INFO - 2025-06-26 14:55:30 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:55:30 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:55:30 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:55:30 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:55:30 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:55:30 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:30 --> Final output sent to browser
DEBUG - 2025-06-26 14:55:30 --> Total execution time: 0.0369
ERROR - 2025-06-26 14:55:30 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:30 --> Config Class Initialized
INFO - 2025-06-26 14:55:30 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:30 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:30 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:30 --> URI Class Initialized
INFO - 2025-06-26 14:55:30 --> Router Class Initialized
INFO - 2025-06-26 14:55:30 --> Output Class Initialized
INFO - 2025-06-26 14:55:30 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:30 --> Input Class Initialized
INFO - 2025-06-26 14:55:30 --> Language Class Initialized
INFO - 2025-06-26 14:55:30 --> Loader Class Initialized
INFO - 2025-06-26 14:55:30 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:30 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:30 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:30 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:30 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:30 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:30 --> Cart Class Initialized
INFO - 2025-06-26 14:55:30 --> Upload Class Initialized
INFO - 2025-06-26 14:55:30 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:30 --> Controller Class Initialized
INFO - 2025-06-26 14:55:30 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 14:55:30 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 14:55:30 --> Final output sent to browser
DEBUG - 2025-06-26 14:55:30 --> Total execution time: 0.0300
ERROR - 2025-06-26 14:55:30 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:30 --> Config Class Initialized
INFO - 2025-06-26 14:55:30 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:30 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:30 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:30 --> URI Class Initialized
INFO - 2025-06-26 14:55:30 --> Router Class Initialized
INFO - 2025-06-26 14:55:30 --> Output Class Initialized
INFO - 2025-06-26 14:55:30 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:30 --> Input Class Initialized
INFO - 2025-06-26 14:55:30 --> Language Class Initialized
INFO - 2025-06-26 14:55:30 --> Loader Class Initialized
INFO - 2025-06-26 14:55:30 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:30 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:30 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:30 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:30 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:30 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:30 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:30 --> Cart Class Initialized
INFO - 2025-06-26 14:55:30 --> Upload Class Initialized
INFO - 2025-06-26 14:55:30 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:30 --> Controller Class Initialized
INFO - 2025-06-26 14:55:30 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:55:30 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:55:30 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:55:30 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:55:30 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:55:30 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:30 --> Final output sent to browser
DEBUG - 2025-06-26 14:55:30 --> Total execution time: 0.0672
ERROR - 2025-06-26 14:55:36 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:36 --> Config Class Initialized
INFO - 2025-06-26 14:55:36 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:36 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:36 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:36 --> URI Class Initialized
INFO - 2025-06-26 14:55:36 --> Router Class Initialized
INFO - 2025-06-26 14:55:36 --> Output Class Initialized
INFO - 2025-06-26 14:55:36 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:36 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:36 --> Input Class Initialized
INFO - 2025-06-26 14:55:36 --> Language Class Initialized
INFO - 2025-06-26 14:55:36 --> Loader Class Initialized
INFO - 2025-06-26 14:55:36 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:36 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:36 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:36 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:36 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:36 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:36 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:36 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:36 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:36 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:36 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:36 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:36 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:36 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:36 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:36 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:36 --> Cart Class Initialized
INFO - 2025-06-26 14:55:36 --> Upload Class Initialized
INFO - 2025-06-26 14:55:36 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:36 --> Controller Class Initialized
INFO - 2025-06-26 14:55:36 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:55:36 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:55:36 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:55:36 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:55:36 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:55:36 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:36 --> Final output sent to browser
DEBUG - 2025-06-26 14:55:36 --> Total execution time: 0.0468
ERROR - 2025-06-26 14:55:37 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:37 --> Config Class Initialized
INFO - 2025-06-26 14:55:37 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:37 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:37 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:37 --> URI Class Initialized
INFO - 2025-06-26 14:55:37 --> Router Class Initialized
INFO - 2025-06-26 14:55:37 --> Output Class Initialized
INFO - 2025-06-26 14:55:37 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:37 --> Input Class Initialized
INFO - 2025-06-26 14:55:37 --> Language Class Initialized
INFO - 2025-06-26 14:55:37 --> Loader Class Initialized
INFO - 2025-06-26 14:55:37 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:37 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:37 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:37 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:37 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:37 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:37 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:37 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:37 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:37 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:37 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:37 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:37 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:37 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:37 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:37 --> Cart Class Initialized
INFO - 2025-06-26 14:55:37 --> Upload Class Initialized
INFO - 2025-06-26 14:55:37 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:37 --> Controller Class Initialized
INFO - 2025-06-26 14:55:37 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:55:37 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:55:37 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:55:37 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:55:37 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:55:37 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:37 --> Final output sent to browser
DEBUG - 2025-06-26 14:55:37 --> Total execution time: 0.0590
ERROR - 2025-06-26 14:55:40 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:55:40 --> Config Class Initialized
INFO - 2025-06-26 14:55:40 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:55:40 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:55:40 --> Utf8 Class Initialized
INFO - 2025-06-26 14:55:40 --> URI Class Initialized
INFO - 2025-06-26 14:55:40 --> Router Class Initialized
INFO - 2025-06-26 14:55:40 --> Output Class Initialized
INFO - 2025-06-26 14:55:40 --> Security Class Initialized
DEBUG - 2025-06-26 14:55:40 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:55:40 --> Input Class Initialized
INFO - 2025-06-26 14:55:40 --> Language Class Initialized
INFO - 2025-06-26 14:55:40 --> Loader Class Initialized
INFO - 2025-06-26 14:55:40 --> Helper loaded: url_helper
INFO - 2025-06-26 14:55:40 --> Helper loaded: form_helper
INFO - 2025-06-26 14:55:40 --> Helper loaded: file_helper
INFO - 2025-06-26 14:55:40 --> Helper loaded: security_helper
INFO - 2025-06-26 14:55:40 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:55:40 --> Helper loaded: date_helper
INFO - 2025-06-26 14:55:40 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:55:40 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:55:40 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:55:40 --> Helper loaded: log_helper
INFO - 2025-06-26 14:55:40 --> Database Driver Class Initialized
INFO - 2025-06-26 14:55:40 --> Email Class Initialized
DEBUG - 2025-06-26 14:55:40 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:55:40 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:55:40 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:55:40 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:40 --> Cart Class Initialized
INFO - 2025-06-26 14:55:40 --> Upload Class Initialized
INFO - 2025-06-26 14:55:40 --> Model "M_App" initialized
INFO - 2025-06-26 14:55:40 --> Controller Class Initialized
INFO - 2025-06-26 14:55:40 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:55:40 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:55:40 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:55:40 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:55:40 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:55:40 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:55:40 --> Final output sent to browser
DEBUG - 2025-06-26 14:55:40 --> Total execution time: 0.0245
ERROR - 2025-06-26 14:58:10 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:58:10 --> Config Class Initialized
INFO - 2025-06-26 14:58:10 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:58:10 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:58:10 --> Utf8 Class Initialized
INFO - 2025-06-26 14:58:10 --> URI Class Initialized
INFO - 2025-06-26 14:58:10 --> Router Class Initialized
INFO - 2025-06-26 14:58:10 --> Output Class Initialized
INFO - 2025-06-26 14:58:10 --> Security Class Initialized
DEBUG - 2025-06-26 14:58:10 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:58:10 --> Input Class Initialized
INFO - 2025-06-26 14:58:10 --> Language Class Initialized
INFO - 2025-06-26 14:58:10 --> Loader Class Initialized
INFO - 2025-06-26 14:58:10 --> Helper loaded: url_helper
INFO - 2025-06-26 14:58:10 --> Helper loaded: form_helper
INFO - 2025-06-26 14:58:10 --> Helper loaded: file_helper
INFO - 2025-06-26 14:58:10 --> Helper loaded: security_helper
INFO - 2025-06-26 14:58:10 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:58:10 --> Helper loaded: date_helper
INFO - 2025-06-26 14:58:10 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:58:10 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:58:10 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:58:10 --> Helper loaded: log_helper
INFO - 2025-06-26 14:58:10 --> Database Driver Class Initialized
INFO - 2025-06-26 14:58:10 --> Email Class Initialized
DEBUG - 2025-06-26 14:58:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:58:10 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:58:10 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:58:10 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:58:10 --> Cart Class Initialized
INFO - 2025-06-26 14:58:10 --> Upload Class Initialized
INFO - 2025-06-26 14:58:10 --> Model "M_App" initialized
INFO - 2025-06-26 14:58:10 --> Controller Class Initialized
INFO - 2025-06-26 14:58:10 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 14:58:10 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:58:10 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 14:58:10 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 14:58:10 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 14:58:10 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 14:58:10 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 14:58:10 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 14:58:10 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 14:58:10 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 14:58:10 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 14:58:11 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 14:58:11 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 14:58:11 --> Final output sent to browser
DEBUG - 2025-06-26 14:58:11 --> Total execution time: 0.0782
ERROR - 2025-06-26 14:58:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:58:12 --> Config Class Initialized
INFO - 2025-06-26 14:58:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:58:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:58:12 --> Utf8 Class Initialized
INFO - 2025-06-26 14:58:12 --> URI Class Initialized
INFO - 2025-06-26 14:58:12 --> Router Class Initialized
INFO - 2025-06-26 14:58:12 --> Output Class Initialized
INFO - 2025-06-26 14:58:12 --> Security Class Initialized
DEBUG - 2025-06-26 14:58:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:58:12 --> Input Class Initialized
INFO - 2025-06-26 14:58:12 --> Language Class Initialized
INFO - 2025-06-26 14:58:12 --> Loader Class Initialized
INFO - 2025-06-26 14:58:12 --> Helper loaded: url_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: form_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: file_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: security_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: date_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: log_helper
INFO - 2025-06-26 14:58:12 --> Database Driver Class Initialized
INFO - 2025-06-26 14:58:12 --> Email Class Initialized
DEBUG - 2025-06-26 14:58:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:58:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:58:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:58:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:58:12 --> Cart Class Initialized
INFO - 2025-06-26 14:58:12 --> Upload Class Initialized
INFO - 2025-06-26 14:58:12 --> Model "M_App" initialized
INFO - 2025-06-26 14:58:12 --> Controller Class Initialized
INFO - 2025-06-26 14:58:12 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:58:12 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:58:12 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:58:12 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:58:12 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:58:12 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:58:12 --> Final output sent to browser
DEBUG - 2025-06-26 14:58:12 --> Total execution time: 0.0433
ERROR - 2025-06-26 14:58:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:58:12 --> Config Class Initialized
INFO - 2025-06-26 14:58:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:58:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:58:12 --> Utf8 Class Initialized
INFO - 2025-06-26 14:58:12 --> URI Class Initialized
INFO - 2025-06-26 14:58:12 --> Router Class Initialized
INFO - 2025-06-26 14:58:12 --> Output Class Initialized
INFO - 2025-06-26 14:58:12 --> Security Class Initialized
DEBUG - 2025-06-26 14:58:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:58:12 --> Input Class Initialized
INFO - 2025-06-26 14:58:12 --> Language Class Initialized
INFO - 2025-06-26 14:58:12 --> Loader Class Initialized
INFO - 2025-06-26 14:58:12 --> Helper loaded: url_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: form_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: file_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: security_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: date_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: log_helper
INFO - 2025-06-26 14:58:12 --> Database Driver Class Initialized
INFO - 2025-06-26 14:58:12 --> Email Class Initialized
DEBUG - 2025-06-26 14:58:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:58:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:58:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:58:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:58:12 --> Cart Class Initialized
INFO - 2025-06-26 14:58:12 --> Upload Class Initialized
INFO - 2025-06-26 14:58:12 --> Model "M_App" initialized
INFO - 2025-06-26 14:58:12 --> Controller Class Initialized
INFO - 2025-06-26 14:58:12 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 14:58:12 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 14:58:12 --> Final output sent to browser
DEBUG - 2025-06-26 14:58:12 --> Total execution time: 0.0192
ERROR - 2025-06-26 14:58:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:58:12 --> Config Class Initialized
INFO - 2025-06-26 14:58:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:58:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:58:12 --> Utf8 Class Initialized
INFO - 2025-06-26 14:58:12 --> URI Class Initialized
INFO - 2025-06-26 14:58:12 --> Router Class Initialized
INFO - 2025-06-26 14:58:12 --> Output Class Initialized
INFO - 2025-06-26 14:58:12 --> Security Class Initialized
DEBUG - 2025-06-26 14:58:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:58:12 --> Input Class Initialized
INFO - 2025-06-26 14:58:12 --> Language Class Initialized
INFO - 2025-06-26 14:58:12 --> Loader Class Initialized
INFO - 2025-06-26 14:58:12 --> Helper loaded: url_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: form_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: file_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: security_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: date_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: log_helper
INFO - 2025-06-26 14:58:12 --> Database Driver Class Initialized
INFO - 2025-06-26 14:58:12 --> Email Class Initialized
DEBUG - 2025-06-26 14:58:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:58:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:58:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:58:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:58:12 --> Cart Class Initialized
INFO - 2025-06-26 14:58:12 --> Upload Class Initialized
INFO - 2025-06-26 14:58:12 --> Model "M_App" initialized
INFO - 2025-06-26 14:58:12 --> Controller Class Initialized
INFO - 2025-06-26 14:58:12 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 14:58:12 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:58:12 --> Final output sent to browser
DEBUG - 2025-06-26 14:58:12 --> Total execution time: 0.0780
ERROR - 2025-06-26 14:58:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:58:12 --> Config Class Initialized
INFO - 2025-06-26 14:58:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:58:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:58:12 --> Utf8 Class Initialized
INFO - 2025-06-26 14:58:12 --> URI Class Initialized
INFO - 2025-06-26 14:58:12 --> Router Class Initialized
INFO - 2025-06-26 14:58:12 --> Output Class Initialized
INFO - 2025-06-26 14:58:12 --> Security Class Initialized
DEBUG - 2025-06-26 14:58:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:58:12 --> Input Class Initialized
INFO - 2025-06-26 14:58:12 --> Language Class Initialized
INFO - 2025-06-26 14:58:12 --> Loader Class Initialized
INFO - 2025-06-26 14:58:12 --> Helper loaded: url_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: form_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: file_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: security_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: date_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:58:12 --> Helper loaded: log_helper
INFO - 2025-06-26 14:58:12 --> Database Driver Class Initialized
INFO - 2025-06-26 14:58:12 --> Email Class Initialized
DEBUG - 2025-06-26 14:58:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:58:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:58:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:58:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:58:12 --> Cart Class Initialized
INFO - 2025-06-26 14:58:12 --> Upload Class Initialized
INFO - 2025-06-26 14:58:12 --> Model "M_App" initialized
INFO - 2025-06-26 14:58:12 --> Controller Class Initialized
INFO - 2025-06-26 14:58:12 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:58:12 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:58:12 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:58:12 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:58:12 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:58:12 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:58:12 --> Final output sent to browser
DEBUG - 2025-06-26 14:58:12 --> Total execution time: 0.0377
ERROR - 2025-06-26 14:59:13 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:13 --> Config Class Initialized
INFO - 2025-06-26 14:59:13 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:13 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:13 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:13 --> URI Class Initialized
INFO - 2025-06-26 14:59:13 --> Router Class Initialized
INFO - 2025-06-26 14:59:13 --> Output Class Initialized
INFO - 2025-06-26 14:59:13 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:13 --> Input Class Initialized
INFO - 2025-06-26 14:59:13 --> Language Class Initialized
INFO - 2025-06-26 14:59:13 --> Loader Class Initialized
INFO - 2025-06-26 14:59:13 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:13 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:13 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:13 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:13 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:13 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:13 --> Cart Class Initialized
INFO - 2025-06-26 14:59:13 --> Upload Class Initialized
INFO - 2025-06-26 14:59:13 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:13 --> Controller Class Initialized
INFO - 2025-06-26 14:59:13 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:59:13 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:59:13 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:59:13 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:59:13 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:59:13 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 14:59:13 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:13 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:13 --> Total execution time: 0.0624
ERROR - 2025-06-26 14:59:13 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:13 --> Config Class Initialized
INFO - 2025-06-26 14:59:13 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:13 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:13 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:13 --> URI Class Initialized
INFO - 2025-06-26 14:59:13 --> Router Class Initialized
INFO - 2025-06-26 14:59:13 --> Output Class Initialized
INFO - 2025-06-26 14:59:13 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:13 --> Input Class Initialized
INFO - 2025-06-26 14:59:13 --> Language Class Initialized
INFO - 2025-06-26 14:59:13 --> Loader Class Initialized
INFO - 2025-06-26 14:59:13 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:13 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:13 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:13 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:13 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:13 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:13 --> Cart Class Initialized
INFO - 2025-06-26 14:59:13 --> Upload Class Initialized
INFO - 2025-06-26 14:59:13 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:13 --> Controller Class Initialized
INFO - 2025-06-26 14:59:13 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 14:59:13 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:13 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:13 --> Total execution time: 0.1232
ERROR - 2025-06-26 14:59:13 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:13 --> Config Class Initialized
INFO - 2025-06-26 14:59:13 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:13 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:13 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:13 --> URI Class Initialized
INFO - 2025-06-26 14:59:13 --> Router Class Initialized
INFO - 2025-06-26 14:59:13 --> Output Class Initialized
INFO - 2025-06-26 14:59:13 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:13 --> Input Class Initialized
INFO - 2025-06-26 14:59:13 --> Language Class Initialized
INFO - 2025-06-26 14:59:13 --> Loader Class Initialized
INFO - 2025-06-26 14:59:13 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:13 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:13 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:13 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:13 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:13 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:13 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:13 --> Cart Class Initialized
INFO - 2025-06-26 14:59:13 --> Upload Class Initialized
INFO - 2025-06-26 14:59:13 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:13 --> Controller Class Initialized
INFO - 2025-06-26 14:59:13 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:59:13 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:59:13 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:59:13 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:59:13 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:59:13 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:13 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:13 --> Total execution time: 0.0763
ERROR - 2025-06-26 14:59:15 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:15 --> Config Class Initialized
INFO - 2025-06-26 14:59:15 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:15 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:15 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:15 --> URI Class Initialized
INFO - 2025-06-26 14:59:15 --> Router Class Initialized
INFO - 2025-06-26 14:59:15 --> Output Class Initialized
INFO - 2025-06-26 14:59:15 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:15 --> Input Class Initialized
INFO - 2025-06-26 14:59:15 --> Language Class Initialized
INFO - 2025-06-26 14:59:15 --> Loader Class Initialized
INFO - 2025-06-26 14:59:15 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:15 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:15 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:15 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:15 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:15 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:15 --> Cart Class Initialized
INFO - 2025-06-26 14:59:15 --> Upload Class Initialized
INFO - 2025-06-26 14:59:15 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:15 --> Controller Class Initialized
INFO - 2025-06-26 14:59:15 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 14:59:15 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:15 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:15 --> Total execution time: 0.0777
ERROR - 2025-06-26 14:59:15 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:15 --> Config Class Initialized
INFO - 2025-06-26 14:59:15 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:15 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:15 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:15 --> URI Class Initialized
INFO - 2025-06-26 14:59:15 --> Router Class Initialized
INFO - 2025-06-26 14:59:15 --> Output Class Initialized
INFO - 2025-06-26 14:59:15 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:15 --> Input Class Initialized
INFO - 2025-06-26 14:59:15 --> Language Class Initialized
INFO - 2025-06-26 14:59:15 --> Loader Class Initialized
INFO - 2025-06-26 14:59:15 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:15 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:15 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:15 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:15 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:15 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:15 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:15 --> Cart Class Initialized
INFO - 2025-06-26 14:59:15 --> Upload Class Initialized
INFO - 2025-06-26 14:59:15 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:15 --> Controller Class Initialized
INFO - 2025-06-26 14:59:15 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:59:15 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:59:15 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:59:15 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:59:15 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:59:15 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:15 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:15 --> Total execution time: 0.0882
ERROR - 2025-06-26 14:59:19 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:19 --> Config Class Initialized
INFO - 2025-06-26 14:59:19 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:19 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:19 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:19 --> URI Class Initialized
INFO - 2025-06-26 14:59:19 --> Router Class Initialized
INFO - 2025-06-26 14:59:19 --> Output Class Initialized
INFO - 2025-06-26 14:59:19 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:19 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:19 --> Input Class Initialized
INFO - 2025-06-26 14:59:19 --> Language Class Initialized
INFO - 2025-06-26 14:59:19 --> Loader Class Initialized
INFO - 2025-06-26 14:59:19 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:19 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:19 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:19 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:19 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:19 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:19 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:19 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:19 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:19 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:19 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:19 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:19 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:19 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:19 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:19 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:19 --> Cart Class Initialized
INFO - 2025-06-26 14:59:19 --> Upload Class Initialized
INFO - 2025-06-26 14:59:19 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:19 --> Controller Class Initialized
INFO - 2025-06-26 14:59:19 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 14:59:19 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:19 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 14:59:19 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 14:59:19 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 14:59:19 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 14:59:19 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 14:59:19 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 14:59:19 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 14:59:19 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 14:59:19 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 14:59:19 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 14:59:19 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 14:59:19 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:19 --> Total execution time: 0.0454
ERROR - 2025-06-26 14:59:24 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:24 --> Config Class Initialized
INFO - 2025-06-26 14:59:24 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:24 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:24 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:24 --> URI Class Initialized
INFO - 2025-06-26 14:59:24 --> Router Class Initialized
INFO - 2025-06-26 14:59:24 --> Output Class Initialized
INFO - 2025-06-26 14:59:24 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:24 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:24 --> Input Class Initialized
INFO - 2025-06-26 14:59:24 --> Language Class Initialized
INFO - 2025-06-26 14:59:24 --> Loader Class Initialized
INFO - 2025-06-26 14:59:24 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:24 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:24 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:24 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:24 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:24 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:24 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:24 --> Cart Class Initialized
INFO - 2025-06-26 14:59:24 --> Upload Class Initialized
INFO - 2025-06-26 14:59:24 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:24 --> Controller Class Initialized
INFO - 2025-06-26 14:59:24 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 14:59:24 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 14:59:24 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:24 --> Total execution time: 0.0156
ERROR - 2025-06-26 14:59:24 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:24 --> Config Class Initialized
INFO - 2025-06-26 14:59:24 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:24 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:24 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:24 --> URI Class Initialized
INFO - 2025-06-26 14:59:24 --> Router Class Initialized
INFO - 2025-06-26 14:59:24 --> Output Class Initialized
INFO - 2025-06-26 14:59:24 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:24 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:24 --> Input Class Initialized
INFO - 2025-06-26 14:59:24 --> Language Class Initialized
INFO - 2025-06-26 14:59:24 --> Loader Class Initialized
INFO - 2025-06-26 14:59:24 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:24 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:24 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:24 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:24 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:24 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:24 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:24 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:24 --> Cart Class Initialized
INFO - 2025-06-26 14:59:24 --> Upload Class Initialized
INFO - 2025-06-26 14:59:24 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:24 --> Controller Class Initialized
INFO - 2025-06-26 14:59:24 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:59:24 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:59:24 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:59:24 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:59:24 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:59:24 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:24 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:24 --> Total execution time: 0.0302
ERROR - 2025-06-26 14:59:25 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:25 --> Config Class Initialized
INFO - 2025-06-26 14:59:25 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:25 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:25 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:25 --> URI Class Initialized
INFO - 2025-06-26 14:59:25 --> Router Class Initialized
INFO - 2025-06-26 14:59:25 --> Output Class Initialized
INFO - 2025-06-26 14:59:25 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:25 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:25 --> Input Class Initialized
INFO - 2025-06-26 14:59:25 --> Language Class Initialized
INFO - 2025-06-26 14:59:25 --> Loader Class Initialized
INFO - 2025-06-26 14:59:25 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:25 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:25 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:25 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:25 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:25 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:25 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:25 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:25 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:25 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:25 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:25 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:25 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:25 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:25 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:25 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:25 --> Cart Class Initialized
INFO - 2025-06-26 14:59:25 --> Upload Class Initialized
INFO - 2025-06-26 14:59:25 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:25 --> Controller Class Initialized
INFO - 2025-06-26 14:59:25 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:59:25 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:59:25 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:59:25 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:59:25 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:59:25 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:25 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:25 --> Total execution time: 0.0270
ERROR - 2025-06-26 14:59:30 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:30 --> Config Class Initialized
INFO - 2025-06-26 14:59:30 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:30 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:30 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:30 --> URI Class Initialized
INFO - 2025-06-26 14:59:30 --> Router Class Initialized
INFO - 2025-06-26 14:59:30 --> Output Class Initialized
INFO - 2025-06-26 14:59:30 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:30 --> Input Class Initialized
INFO - 2025-06-26 14:59:30 --> Language Class Initialized
INFO - 2025-06-26 14:59:30 --> Loader Class Initialized
INFO - 2025-06-26 14:59:30 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:30 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:30 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:30 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:30 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:30 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:30 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:30 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:30 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:30 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:30 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:30 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:30 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:30 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:30 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:30 --> Cart Class Initialized
INFO - 2025-06-26 14:59:30 --> Upload Class Initialized
INFO - 2025-06-26 14:59:30 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:30 --> Controller Class Initialized
INFO - 2025-06-26 14:59:30 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:59:30 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:59:30 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:59:30 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:59:30 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:59:30 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:30 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:30 --> Total execution time: 0.0437
ERROR - 2025-06-26 14:59:38 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:38 --> Config Class Initialized
INFO - 2025-06-26 14:59:38 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:38 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:38 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:38 --> URI Class Initialized
INFO - 2025-06-26 14:59:38 --> Router Class Initialized
INFO - 2025-06-26 14:59:38 --> Output Class Initialized
INFO - 2025-06-26 14:59:38 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:38 --> Input Class Initialized
INFO - 2025-06-26 14:59:38 --> Language Class Initialized
INFO - 2025-06-26 14:59:38 --> Loader Class Initialized
INFO - 2025-06-26 14:59:38 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:38 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:38 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:38 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:38 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:38 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:38 --> Cart Class Initialized
INFO - 2025-06-26 14:59:38 --> Upload Class Initialized
INFO - 2025-06-26 14:59:38 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:38 --> Controller Class Initialized
INFO - 2025-06-26 14:59:38 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:59:38 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:59:38 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:59:38 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:59:38 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:59:38 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:38 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:38 --> Total execution time: 0.0468
ERROR - 2025-06-26 14:59:38 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:38 --> Config Class Initialized
INFO - 2025-06-26 14:59:38 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:38 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:38 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:38 --> URI Class Initialized
INFO - 2025-06-26 14:59:38 --> Router Class Initialized
INFO - 2025-06-26 14:59:38 --> Output Class Initialized
INFO - 2025-06-26 14:59:38 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:38 --> Input Class Initialized
INFO - 2025-06-26 14:59:38 --> Language Class Initialized
INFO - 2025-06-26 14:59:38 --> Loader Class Initialized
INFO - 2025-06-26 14:59:38 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:38 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:38 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:38 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:38 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:38 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:38 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:38 --> Cart Class Initialized
INFO - 2025-06-26 14:59:38 --> Upload Class Initialized
INFO - 2025-06-26 14:59:38 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:38 --> Controller Class Initialized
INFO - 2025-06-26 14:59:38 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:59:38 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:59:38 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:59:38 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:59:38 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:59:38 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:38 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:38 --> Total execution time: 0.0443
ERROR - 2025-06-26 14:59:42 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 14:59:42 --> Config Class Initialized
INFO - 2025-06-26 14:59:42 --> Hooks Class Initialized
DEBUG - 2025-06-26 14:59:42 --> UTF-8 Support Enabled
INFO - 2025-06-26 14:59:42 --> Utf8 Class Initialized
INFO - 2025-06-26 14:59:42 --> URI Class Initialized
INFO - 2025-06-26 14:59:42 --> Router Class Initialized
INFO - 2025-06-26 14:59:42 --> Output Class Initialized
INFO - 2025-06-26 14:59:42 --> Security Class Initialized
DEBUG - 2025-06-26 14:59:42 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 14:59:42 --> Input Class Initialized
INFO - 2025-06-26 14:59:42 --> Language Class Initialized
INFO - 2025-06-26 14:59:42 --> Loader Class Initialized
INFO - 2025-06-26 14:59:42 --> Helper loaded: url_helper
INFO - 2025-06-26 14:59:42 --> Helper loaded: form_helper
INFO - 2025-06-26 14:59:42 --> Helper loaded: file_helper
INFO - 2025-06-26 14:59:42 --> Helper loaded: security_helper
INFO - 2025-06-26 14:59:42 --> Helper loaded: jms_helper
INFO - 2025-06-26 14:59:42 --> Helper loaded: date_helper
INFO - 2025-06-26 14:59:42 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 14:59:42 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 14:59:42 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 14:59:42 --> Helper loaded: log_helper
INFO - 2025-06-26 14:59:42 --> Database Driver Class Initialized
INFO - 2025-06-26 14:59:42 --> Email Class Initialized
DEBUG - 2025-06-26 14:59:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 14:59:42 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 14:59:42 --> Form Validation Class Initialized
DEBUG - 2025-06-26 14:59:42 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 14:59:42 --> Cart Class Initialized
INFO - 2025-06-26 14:59:42 --> Upload Class Initialized
INFO - 2025-06-26 14:59:42 --> Model "M_App" initialized
INFO - 2025-06-26 14:59:42 --> Controller Class Initialized
INFO - 2025-06-26 14:59:42 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 14:59:42 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 14:59:42 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 14:59:42 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 14:59:42 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 14:59:42 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 14:59:42 --> ajax_list_investasi called with ID: bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09
DEBUG - 2025-06-26 14:59:42 --> Decrypted ID: BK_20
DEBUG - 2025-06-26 14:59:42 --> ajax_list_investasi response: {"draw":1,"recordsTotal":0,"recordsFiltered":0,"data":[],"debug_info":{"id_encrypted":"bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09","id_decrypted":"BK_20","total_found":0,"query_executed":"success"}}
INFO - 2025-06-26 14:59:42 --> Final output sent to browser
DEBUG - 2025-06-26 14:59:42 --> Total execution time: 0.0282
ERROR - 2025-06-26 15:00:26 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:00:26 --> Config Class Initialized
INFO - 2025-06-26 15:00:26 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:00:26 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:00:26 --> Utf8 Class Initialized
INFO - 2025-06-26 15:00:26 --> URI Class Initialized
INFO - 2025-06-26 15:00:26 --> Router Class Initialized
INFO - 2025-06-26 15:00:26 --> Output Class Initialized
INFO - 2025-06-26 15:00:26 --> Security Class Initialized
DEBUG - 2025-06-26 15:00:26 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:00:26 --> Input Class Initialized
INFO - 2025-06-26 15:00:26 --> Language Class Initialized
INFO - 2025-06-26 15:00:26 --> Loader Class Initialized
INFO - 2025-06-26 15:00:26 --> Helper loaded: url_helper
INFO - 2025-06-26 15:00:26 --> Helper loaded: form_helper
INFO - 2025-06-26 15:00:26 --> Helper loaded: file_helper
INFO - 2025-06-26 15:00:26 --> Helper loaded: security_helper
INFO - 2025-06-26 15:00:26 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:00:26 --> Helper loaded: date_helper
INFO - 2025-06-26 15:00:26 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:00:26 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:00:26 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:00:26 --> Helper loaded: log_helper
INFO - 2025-06-26 15:00:26 --> Database Driver Class Initialized
INFO - 2025-06-26 15:00:26 --> Email Class Initialized
DEBUG - 2025-06-26 15:00:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:00:26 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:00:26 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:00:26 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:00:26 --> Cart Class Initialized
INFO - 2025-06-26 15:00:26 --> Upload Class Initialized
INFO - 2025-06-26 15:00:26 --> Model "M_App" initialized
INFO - 2025-06-26 15:00:26 --> Controller Class Initialized
INFO - 2025-06-26 15:00:26 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:00:26 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:00:26 --> Final output sent to browser
DEBUG - 2025-06-26 15:00:26 --> Total execution time: 0.1170
ERROR - 2025-06-26 15:00:28 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:00:28 --> Config Class Initialized
INFO - 2025-06-26 15:00:28 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:00:28 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:00:28 --> Utf8 Class Initialized
INFO - 2025-06-26 15:00:28 --> URI Class Initialized
INFO - 2025-06-26 15:00:28 --> Router Class Initialized
INFO - 2025-06-26 15:00:28 --> Output Class Initialized
INFO - 2025-06-26 15:00:28 --> Security Class Initialized
DEBUG - 2025-06-26 15:00:28 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:00:28 --> Input Class Initialized
INFO - 2025-06-26 15:00:28 --> Language Class Initialized
INFO - 2025-06-26 15:00:28 --> Loader Class Initialized
INFO - 2025-06-26 15:00:28 --> Helper loaded: url_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: form_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: file_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: security_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: date_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: log_helper
INFO - 2025-06-26 15:00:28 --> Database Driver Class Initialized
INFO - 2025-06-26 15:00:28 --> Email Class Initialized
DEBUG - 2025-06-26 15:00:28 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:00:28 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:00:28 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:00:28 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:00:28 --> Cart Class Initialized
INFO - 2025-06-26 15:00:28 --> Upload Class Initialized
INFO - 2025-06-26 15:00:28 --> Model "M_App" initialized
INFO - 2025-06-26 15:00:28 --> Controller Class Initialized
INFO - 2025-06-26 15:00:28 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:00:28 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:00:28 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:00:28 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:00:28 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:00:28 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:00:28 --> Final output sent to browser
DEBUG - 2025-06-26 15:00:28 --> Total execution time: 0.0899
ERROR - 2025-06-26 15:00:28 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:00:28 --> Config Class Initialized
INFO - 2025-06-26 15:00:28 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:00:28 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:00:28 --> Utf8 Class Initialized
INFO - 2025-06-26 15:00:28 --> URI Class Initialized
INFO - 2025-06-26 15:00:28 --> Router Class Initialized
INFO - 2025-06-26 15:00:28 --> Output Class Initialized
INFO - 2025-06-26 15:00:28 --> Security Class Initialized
DEBUG - 2025-06-26 15:00:28 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:00:28 --> Input Class Initialized
INFO - 2025-06-26 15:00:28 --> Language Class Initialized
INFO - 2025-06-26 15:00:28 --> Loader Class Initialized
INFO - 2025-06-26 15:00:28 --> Helper loaded: url_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: form_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: file_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: security_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: date_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:00:28 --> Helper loaded: log_helper
INFO - 2025-06-26 15:00:28 --> Database Driver Class Initialized
INFO - 2025-06-26 15:00:28 --> Email Class Initialized
DEBUG - 2025-06-26 15:00:28 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:00:28 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:00:28 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:00:28 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:00:28 --> Cart Class Initialized
INFO - 2025-06-26 15:00:28 --> Upload Class Initialized
INFO - 2025-06-26 15:00:28 --> Model "M_App" initialized
INFO - 2025-06-26 15:00:28 --> Controller Class Initialized
INFO - 2025-06-26 15:00:28 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:00:28 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:00:28 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:00:28 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:00:28 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:00:28 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 15:00:28 --> ajax_list_investasi called with ID: bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09
DEBUG - 2025-06-26 15:00:28 --> Decrypted ID: BK_20
DEBUG - 2025-06-26 15:00:28 --> ajax_list_investasi response: {"draw":2,"recordsTotal":1,"recordsFiltered":1,"data":[[1,"<button class=\"btn btn-sm btn-primary\" onclick=\"edit_pr('RklEREhUeXFqUlh5L3BzRzVNcjVVUT09')\">\n                        <i class=\"fe-edit\"><\/i> Edit\n                    <\/button>","<button class=\"btn btn-sm btn-info\" onclick=\"detail_pr('RklEREhUeXFqUlh5L3BzRzVNcjVVUT09')\">\n                        <i class=\"fe-eye\"><\/i> Detail\n                    <\/button>","<span class=\"badge badge-info\">Disetujui<\/span>","PT. BAKTI TIMAH MEDIKA","Jl. Jend. Sudirman 51 B Pangkalpinang","28\/06\/2025","0000233","testing","10","26\/06\/2025","TESTING","Linda","Bahari","Manajer IT","Linda","Manaejer"]],"debug_info":{"id_encrypted":"bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09","id_decrypted":"BK_20","total_found":1,"query_executed":"success"}}
INFO - 2025-06-26 15:00:28 --> Final output sent to browser
DEBUG - 2025-06-26 15:00:28 --> Total execution time: 0.0274
ERROR - 2025-06-26 15:01:03 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:03 --> Config Class Initialized
INFO - 2025-06-26 15:01:03 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:03 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:03 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:03 --> URI Class Initialized
INFO - 2025-06-26 15:01:03 --> Router Class Initialized
INFO - 2025-06-26 15:01:03 --> Output Class Initialized
INFO - 2025-06-26 15:01:03 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:03 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:03 --> Input Class Initialized
INFO - 2025-06-26 15:01:03 --> Language Class Initialized
INFO - 2025-06-26 15:01:03 --> Loader Class Initialized
INFO - 2025-06-26 15:01:03 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:03 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:03 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:03 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:03 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:03 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:03 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:03 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:03 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:03 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:03 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:03 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:03 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:03 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:03 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:03 --> Cart Class Initialized
INFO - 2025-06-26 15:01:03 --> Upload Class Initialized
INFO - 2025-06-26 15:01:03 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:03 --> Controller Class Initialized
INFO - 2025-06-26 15:01:03 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:01:03 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:01:03 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:01:03 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:01:03 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:01:03 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 15:01:03 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:04 --> Final output sent to browser
DEBUG - 2025-06-26 15:01:04 --> Total execution time: 1.6975
ERROR - 2025-06-26 15:01:04 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:04 --> Config Class Initialized
INFO - 2025-06-26 15:01:04 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:04 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:04 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:04 --> URI Class Initialized
INFO - 2025-06-26 15:01:04 --> Router Class Initialized
INFO - 2025-06-26 15:01:04 --> Output Class Initialized
INFO - 2025-06-26 15:01:04 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:04 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:04 --> Input Class Initialized
INFO - 2025-06-26 15:01:04 --> Language Class Initialized
INFO - 2025-06-26 15:01:04 --> Loader Class Initialized
INFO - 2025-06-26 15:01:04 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:04 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:04 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:04 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:04 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:04 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:04 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:04 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:04 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:04 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:04 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:04 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:04 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:04 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:04 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:04 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:04 --> Cart Class Initialized
INFO - 2025-06-26 15:01:04 --> Upload Class Initialized
INFO - 2025-06-26 15:01:04 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:04 --> Controller Class Initialized
INFO - 2025-06-26 15:01:04 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:01:04 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:01:04 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:01:04 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:01:04 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:01:04 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:04 --> Final output sent to browser
DEBUG - 2025-06-26 15:01:04 --> Total execution time: 0.0474
ERROR - 2025-06-26 15:01:05 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:05 --> Config Class Initialized
INFO - 2025-06-26 15:01:05 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:05 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:05 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:05 --> URI Class Initialized
INFO - 2025-06-26 15:01:05 --> Router Class Initialized
INFO - 2025-06-26 15:01:05 --> Output Class Initialized
INFO - 2025-06-26 15:01:05 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:05 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:05 --> Input Class Initialized
INFO - 2025-06-26 15:01:05 --> Language Class Initialized
INFO - 2025-06-26 15:01:05 --> Loader Class Initialized
INFO - 2025-06-26 15:01:05 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:05 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:05 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:05 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:05 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:05 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:05 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:05 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:05 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:05 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:05 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:05 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:05 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:05 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:05 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:05 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:05 --> Cart Class Initialized
INFO - 2025-06-26 15:01:05 --> Upload Class Initialized
INFO - 2025-06-26 15:01:05 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:05 --> Controller Class Initialized
INFO - 2025-06-26 15:01:05 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:01:05 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:01:05 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:01:05 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:01:05 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:01:05 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 15:01:05 --> ajax_list_investasi called with ID: bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09
DEBUG - 2025-06-26 15:01:05 --> Decrypted ID: BK_20
DEBUG - 2025-06-26 15:01:05 --> ajax_list_investasi response: {"draw":3,"recordsTotal":1,"recordsFiltered":1,"data":[[1,"<button class=\"btn btn-sm btn-primary\" onclick=\"edit_pr('RklEREhUeXFqUlh5L3BzRzVNcjVVUT09')\">\n                        <i class=\"fe-edit\"><\/i> Edit\n                    <\/button>","<button class=\"btn btn-sm btn-info\" onclick=\"detail_pr('RklEREhUeXFqUlh5L3BzRzVNcjVVUT09')\">\n                        <i class=\"fe-eye\"><\/i> Detail\n                    <\/button>","<span class=\"badge badge-info\">Disetujui<\/span>","PT. BAKTI TIMAH MEDIKA","Jl. Jend. Sudirman 51 B Pangkalpinang","28\/06\/2025","0000233","testing","10","26\/06\/2025","TESTING","Linda","Bahari","Manajer IT","Linda","Manaejer"]],"debug_info":{"id_encrypted":"bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09","id_decrypted":"BK_20","total_found":1,"query_executed":"success"}}
INFO - 2025-06-26 15:01:05 --> Final output sent to browser
DEBUG - 2025-06-26 15:01:05 --> Total execution time: 0.0224
ERROR - 2025-06-26 15:01:13 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:13 --> Config Class Initialized
INFO - 2025-06-26 15:01:13 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:13 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:13 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:13 --> URI Class Initialized
INFO - 2025-06-26 15:01:13 --> Router Class Initialized
INFO - 2025-06-26 15:01:13 --> Output Class Initialized
INFO - 2025-06-26 15:01:13 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:13 --> Input Class Initialized
INFO - 2025-06-26 15:01:13 --> Language Class Initialized
INFO - 2025-06-26 15:01:13 --> Loader Class Initialized
INFO - 2025-06-26 15:01:13 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:13 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:13 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:13 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:13 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:13 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:13 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:13 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:13 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:13 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:13 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:13 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:13 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:13 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:13 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:13 --> Cart Class Initialized
INFO - 2025-06-26 15:01:13 --> Upload Class Initialized
INFO - 2025-06-26 15:01:13 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:13 --> Controller Class Initialized
INFO - 2025-06-26 15:01:13 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:01:13 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:13 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 15:01:13 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 15:01:13 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 15:01:13 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 15:01:13 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 15:01:13 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 15:01:13 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 15:01:13 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 15:01:13 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 15:01:13 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 15:01:13 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 15:01:13 --> Final output sent to browser
DEBUG - 2025-06-26 15:01:13 --> Total execution time: 0.0545
ERROR - 2025-06-26 15:01:18 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:18 --> Config Class Initialized
INFO - 2025-06-26 15:01:18 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:18 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:18 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:18 --> URI Class Initialized
INFO - 2025-06-26 15:01:18 --> Router Class Initialized
INFO - 2025-06-26 15:01:18 --> Output Class Initialized
INFO - 2025-06-26 15:01:18 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:18 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:18 --> Input Class Initialized
INFO - 2025-06-26 15:01:18 --> Language Class Initialized
INFO - 2025-06-26 15:01:18 --> Loader Class Initialized
INFO - 2025-06-26 15:01:18 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:18 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:18 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:18 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:18 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:18 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:18 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:18 --> Cart Class Initialized
INFO - 2025-06-26 15:01:18 --> Upload Class Initialized
INFO - 2025-06-26 15:01:18 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:18 --> Controller Class Initialized
INFO - 2025-06-26 15:01:18 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:01:18 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:01:18 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:01:18 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:01:18 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:01:18 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:18 --> Final output sent to browser
DEBUG - 2025-06-26 15:01:18 --> Total execution time: 0.0350
ERROR - 2025-06-26 15:01:18 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:18 --> Config Class Initialized
INFO - 2025-06-26 15:01:18 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:18 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:18 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:18 --> URI Class Initialized
INFO - 2025-06-26 15:01:18 --> Router Class Initialized
INFO - 2025-06-26 15:01:18 --> Output Class Initialized
INFO - 2025-06-26 15:01:18 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:18 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:18 --> Input Class Initialized
INFO - 2025-06-26 15:01:18 --> Language Class Initialized
INFO - 2025-06-26 15:01:18 --> Loader Class Initialized
INFO - 2025-06-26 15:01:18 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:18 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:18 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:18 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:18 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:18 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:18 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:18 --> Cart Class Initialized
INFO - 2025-06-26 15:01:18 --> Upload Class Initialized
INFO - 2025-06-26 15:01:18 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:18 --> Controller Class Initialized
INFO - 2025-06-26 15:01:18 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:01:18 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:01:18 --> Final output sent to browser
DEBUG - 2025-06-26 15:01:18 --> Total execution time: 0.0150
ERROR - 2025-06-26 15:01:18 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:18 --> Config Class Initialized
INFO - 2025-06-26 15:01:18 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:18 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:18 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:18 --> URI Class Initialized
INFO - 2025-06-26 15:01:18 --> Router Class Initialized
INFO - 2025-06-26 15:01:18 --> Output Class Initialized
INFO - 2025-06-26 15:01:18 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:18 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:18 --> Input Class Initialized
INFO - 2025-06-26 15:01:18 --> Language Class Initialized
INFO - 2025-06-26 15:01:18 --> Loader Class Initialized
INFO - 2025-06-26 15:01:18 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:18 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:18 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:18 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:18 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:18 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:18 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:18 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:18 --> Cart Class Initialized
INFO - 2025-06-26 15:01:18 --> Upload Class Initialized
INFO - 2025-06-26 15:01:18 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:18 --> Controller Class Initialized
INFO - 2025-06-26 15:01:18 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:01:18 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:01:18 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:01:18 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:01:18 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:01:18 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:18 --> Final output sent to browser
DEBUG - 2025-06-26 15:01:18 --> Total execution time: 0.0437
ERROR - 2025-06-26 15:01:23 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:23 --> Config Class Initialized
INFO - 2025-06-26 15:01:23 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:23 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:23 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:23 --> URI Class Initialized
INFO - 2025-06-26 15:01:23 --> Router Class Initialized
INFO - 2025-06-26 15:01:23 --> Output Class Initialized
INFO - 2025-06-26 15:01:23 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:23 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:23 --> Input Class Initialized
INFO - 2025-06-26 15:01:23 --> Language Class Initialized
INFO - 2025-06-26 15:01:23 --> Loader Class Initialized
INFO - 2025-06-26 15:01:23 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:23 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:23 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:23 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:23 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:23 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:23 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:23 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:23 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:23 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:23 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:23 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:23 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:23 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:23 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:23 --> Cart Class Initialized
INFO - 2025-06-26 15:01:23 --> Upload Class Initialized
INFO - 2025-06-26 15:01:23 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:23 --> Controller Class Initialized
INFO - 2025-06-26 15:01:23 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:01:23 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:01:23 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:01:23 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:01:23 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:01:23 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:23 --> Final output sent to browser
DEBUG - 2025-06-26 15:01:23 --> Total execution time: 0.0455
ERROR - 2025-06-26 15:01:29 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:29 --> Config Class Initialized
INFO - 2025-06-26 15:01:29 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:29 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:29 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:29 --> URI Class Initialized
INFO - 2025-06-26 15:01:29 --> Router Class Initialized
INFO - 2025-06-26 15:01:29 --> Output Class Initialized
INFO - 2025-06-26 15:01:29 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:29 --> Input Class Initialized
INFO - 2025-06-26 15:01:29 --> Language Class Initialized
INFO - 2025-06-26 15:01:29 --> Loader Class Initialized
INFO - 2025-06-26 15:01:29 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:29 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:29 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:29 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:29 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:29 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:29 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:29 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:29 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:29 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:29 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:29 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:29 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:29 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:29 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:29 --> Cart Class Initialized
INFO - 2025-06-26 15:01:29 --> Upload Class Initialized
INFO - 2025-06-26 15:01:29 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:29 --> Controller Class Initialized
INFO - 2025-06-26 15:01:29 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:01:29 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:01:29 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:01:29 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:01:29 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:01:29 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:29 --> Submit signature started with data: {"id_pengajuan_ttd":"SnBLcmk5QnZ6SGF1b1JKckEwZ2N2UT09","signature_type":"vp_business_development_marketing","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAADvFJREFUeF7tnXuoZlUZxh8vWTk6ZhoWXWQMukc3s5KIIroOVnYhs6QocP4JlIqigoiooOii0D8jFEVld8psqIwoJKzULOke1ZRWaKnljGMXtdrPzFq4Z\/udc\/b3ffvs791r\/TbI1Mzee73v71lnP2fdDxEXBCAAAQhAIACBQwLEQAgQgAAEIAABYUhUAghAAAIQCEEAQwohA0FAAAIQgACGRB2AAAQgAIEQBDCkEDIQBAQgAAEIYEjUAQhAAAIQCEEAQwohA0FAAAIQgACGRB2AAAQgAIEQBDCkEDIQBAQgAAEIYEjUAQhAAAIQCEEAQwohA0FAAAIQgACGRB2AAAQgAIEQBDCkEDIQBAQgAAEIYEjUAQhAAAIQCEEAQwohA0FAAAIQgACGRB2AAAQgAIEQBDCkEDIQBAQgAAEIYEjUAQhAAAIQCEEAQwohA0FAAAIQgACGNP06sFPS66T9p\/9mPfvo+r9O6u1n8r\/N877pkyQDCEBgpQT6fLhWGmDlhV8v6fg5jaaNzMbS1XjW322E2c8cutFN\/DsEIACBZQhgSMvQG+bZ29PHvq8WufXiP2+QdMIwYcx8yx1zxraJofBqCECgdAJ9P4Klcxgzvz2Sjlqj5eI4bDT+76OSdowZ2Iyyul13Kw6H4iEAgZIJYEibr+7lkk5ew4D8wT9s80NYqIRPSzpT0q2Stiz0Bh6CAAQgMAcBDGkOWD1v3S7p4gkaUDe9\/3YmSvRMn9sgAAEILEYAQ1qMW\/cpj7W0Z7nlf3cL6DRJu4YpZtS35K5DJjOMip3CIFAvAQxpMe3XM6ArJZ2y2GvDPEXrKIwUBAKBeghgSP20vlnS0Wt0w90iaWu\/10zmLlpHk5GKQCFQDgEMaW0tZ7WC\/KF26+HwcqrAXTLZJ+lISRdKemXBeZIaBCAQjACGdLAguauq\/be1LQplqnewH1LCgUAtBDCkAy2e7rY5kadjb3bdzK3AqNPRNzt\/3g8BCKyIQM2GlLumjN4f4b2SjlmRDlGKZTJDFCWIAwIVEqjVkNqtoloZdKt73iaoti7KCn\/sSRkCMQnU9jHOH12rYVOiW+pAvfy9pG2ppci6o5g\/q0QFgeIJ1GRI7U1J+egeXLWZyFD8jzoJQiA+gRoMqd09x75sd62TmFH8n1MihEAVBEo1JB\/p0O6OY1xkdnXGjKr4MSdJCEyDQGmG1J3C7TGjkhexLlPLMqvdkk5a5kU8CwEIQGAIAiUZUv7A0hrauGZkVkzs2JgVd0AAAiMRKMWQMKP+FQZW\/VlxJwQgMCKBUgzJyPyhZfbc+pWHtUYj\/nBRFAQgMB+Bkgxpvszruxszqk9zMobApAhgSJOSa+FgMaOF0fEgBCAwFgEMaSzSqyvn35KOYBeG1QlAyRCAQD8CGFI\/TlO9a086WJCZh1NVkLghUBEBDKlcsdmfrlxtyQwCRRLAkIqUVV+X9NyUGhqXqTFZQaA4AnysipNU50g6DzMqT1gygkDpBDCk8hRmf7ryNCUjCFRBAEMqS2bMqCw9yQYCVRHAkMqRGzMqR0sygUCVBDCkMmTHjMrQkSwgUDUBDGn68mNG09eQDCAAAUkY0rSrAWY0bf2IHgIQaBHAkKZbHbIZnSvp\/OmmQeQQgAAEDhDAkKZZE7IZfUPS86aZAlFDAAIQOJgAhjS9GsHR49PTjIghAIEeBDCkHpAC3ZLNaK+krYHiIhQIQAACSxPAkJZGONoLshn5OIl7jFYqBUEAAhAYiQCGNBLoJYvJZuQ\/D1vyXTwOAQhAICQBDCmkLAcFhRnF14gIIQCBAQhgSANA3MRXYEabCJdXQwACsQhgSLH0aEeTzYjTXuNqRGQQgMCABDCkAWEO+Krb01gRZjQgVF4FAQjEJoAhxdNnp6SzJWFG8bQhIghAYBMJYEibCHfBV69if7rvSXqMpCM7u3esVz9ynO00fb\/\/Pj9H\/VqwEvAYBGokwAcjlupDmtETJX0nmYyzXIXWtPJi1S+igUBoAqv4SIUGssLg8iSGCyTt6BnHQyRd1dN02i0a\/+9bJV0t6ak9y5rntiGNdZ5yuRcCEJgwAQwphnjZjJaNJhuBzebxkn6z7AsXeD7nQt1aAB6PQKBmAnw04qjfHZNpj8W0o2ybzjMkXREnBd0iaYukfZKOChQXoUBgFoETml6C0yU9XdKvWje8E1yrIYAhrYZ7qaXaLBk3KlXdaeflMdXtkk6V9DBJNqMjpP2\/RF0r6VJJ16UUMaQVaY0hrQh8gcUyblSgqBNN6UWSni3pCZIe3BxgeWzK4yZJv5N0paRvSbpoovkVGzaGVKy0oyaWx40+L+nlo5ZMYbURcMvmyWmZgif1PEDSiZL+KemBqav4P5KuT91wl0naFaxruzbNeueLIfVGxY1rEGCLI6rGMgS8e71nenod3MMlbZN0X0nHJXPxUSt3k3RoZ+mC6513NPFxLB6zdKvHxvPlZEbLxMSzKyKAIa0IfAHFfkDSG1MeP5f0qAJyIoVhCDxC0imSHpm6zO4v6fh0qKQXX3vsxkbU\/v64y\/cOSW7deJboHkl\/a3Yt+UvqZnMdu1zSL4YJkbdEJIAhRVQlfkz+aPi3Vl\/Uofh6LRuhZ0yelrrK3Ipx19h9JN2WZlXeXdLhqRWTy7LBuBXje\/6VJg\/cmCYO7G66dn+Z1sF5lxAbERcE+JhQB+YmQBfd3MhCPvCgNPDvlsxDJd1P0r3TImu3YLpdZG2jsYG4q8zjNJ6hdo2k3yaD+QFdZiH1nkRQ\/HY7CZnCBJln0v09fbzCBEYg+wm42zTPLjspjcUcI+mea4zDZGz+JSObzF5JNyST+WnzPk8KuBi+EBiDAIY0BuXpl+HpsnnqLHVmXD2flhZuPlqSTcZdZVuTyXgcZlZLJq8H86C\/u8s8HvNXSX9IrZjvpnU342ZCaRDYgAAfF6rIRgTootuI0Pz\/7vEYL9C0yeTxmKPTYH93LKbdVZZnlnnQ\/+bUNeZ1NT9q3neJpJ\/NHwpPQCAOAQwpjhYRI8lddB6Y9rgC18YEPH35\/WkCgFswHvDvzijrmkyeWfYPSX+W9Os0o8wm4\/EZLghUQQBDqkLmuZP0b9qesuvrg80MqTfN\/YY6HniVpHPTVjTds6TcmnFL5k9p4N+zyjzg7\/EYb1fDBQEIdAhgSFSJLgG66GbXiXc1K\/\/PkOTZaW4ttn92PFbjNTPfbtbMnEWVggAEFiOAIS3GrdSnMKMDyn5C0rPSBAKP6eTLXZjuXnM32heaNTZvL7UikBcEVkEAQ1oF9XhlvrmZtfW+FNaP01lK8aIcPiJvvvleSSdLuteMhZ3ucvOxBB+R9PHhi+eNEIBAmwCGRH3wR9frVHyVXB9e06yvef064z2eUOD90N6WZq1RMyAAgZEJlPwBGhnlJIsrtYvuPZJetsF4j48fePUkVSNoCBRKAEMqVNgeaeUp3V7P4u6qqV6flPTMDcZ7Ptvsq\/aOqSZI3BCohQCGVIvSd+b5x9Ry8N\/45EyveZnKtTO1avJxBDlum2se7zlP0qemkhBxQgACdxLAkOqqDVProntrOuLCm36266pnunn7G0\/GuLouCckWAuUSwJDK1bab2RR2XfBpsx9Km4J6j7Z8+TRQ71rgo6m5IACBQglgSIUK20rri5Jekv7\/l5r9zl4aKGXvTn1ROoLa2+vkyy2gH0ryxqJcEIBAJQQwpLKFjniQ3k\/StkTtBafe6cAngj62bDnIDgIQWI8AhlRu\/YgyXnSppCd1Nmf12TueXPFCdqgutwKSGQTmJYAhzUss\/v0+\/dO7C\/jyFjcnjhzyV9IhcXmxrYu3OV7XnMvzBkmfGzkeioMABCZCAEOaiFA9w\/RuAz4h1NdY2r6gOdfHY1PdPd98quyHm79\/d8\/YuQ0CEKicwFgfrcoxj5L+mF10NqHPNOf++MiFfHkc6GOSdoySLYVAAALFEcCQypA0T+n29Oi2SQyZnU3oQklbWi\/dJ+nMZjPWrw5ZEO+CAATqJIAhTVv3q5pp049LKbwlnVQ6ZEazTMg7IrwCExoSM++CAATGHGeA9vAENquLDhMaXiveCAEI9CBAC6kHpIC3DG1GmFBAkQkJArURwJCmpfg305RqR+2tdJ6zRPjfT+uD2nWA7rglgPIoBCCwHAEMaTl+Yz59W2tq9SK67U67fLf3iHP8XqT6YsaExpSSsiAAgVkEFvmwQXJ8ArmLzubRXu+zViRnSTq\/+e\/YGTd4Jp7PB3rt+GlQIgQgAIG1CWBIsWvHLknPTyGu10Xn9T9ntI4ib2flBarnSPJBdlwQgAAEwhLAkMJKs3+7nayP\/\/SZQBc0Y0enSjpOkg+p6+rnZ7xd0La4aREZBCAAgdkEMKR4NWO7pK\/1DMtdeFdIekrP+7kNAhCAQFgCGFIsadqtIu++4IkMNzYz6y6TdLakm2KFSzQQgAAEhiOAIQ3Hcqg32ZS6M+GGejfvgQAEIBCWAIYUVhoCgwAEIFAXAQypLr3JFgIQgEBYAhhSWGkIDAIQgEBdBDCkuvQmWwhAAAJhCWBIYaUhMAhAAAJ1EcCQ6tKbbCEAAQiEJYAhhZWGwCAAAQjURQBDqktvsoUABCAQlgCGFFYaAoMABCBQFwEMqS69yRYCEIBAWAIYUlhpCAwCEIBAXQQwpLr0JlsIQAACYQlgSGGlITAIQAACdRHAkOrSm2whAAEIhCWAIYWVhsAgAAEI1EUAQ6pLb7KFAAQgEJYAhhRWGgKDAAQgUBcBDKkuvckWAhCAQFgCGFJYaQgMAhCAQF0EMKS69CZbCEAAAmEJYEhhpSEwCEAAAnURwJDq0ptsIQABCIQlgCGFlYbAIAABCNRFAEOqS2+yhQAEIBCWAIYUVhoCgwAEIFAXAQypLr3JFgIQgEBYAhhSWGkIDAIQgEBdBDCkuvQmWwhAAAJhCWBIYaUhMAhAAAJ1EcCQ6tKbbCEAAQiEJYAhhZWGwCAAAQjURQBDqktvsoUABCAQlgCGFFYaAoMABCBQFwEMqS69yRYCEIBAWAIYUlhpCAwCEIBAXQQwpLr0JlsIQAACYQlgSGGlITAIQAACdRHAkOrSm2whAAEIhCWAIYWVhsAgAAEI1EUAQ6pLb7KFAAQgEJbA\/wFYlaqmSRk8TwAAAABJRU5ErkJggg=="}
INFO - 2025-06-26 15:01:29 --> Canvas signature saved: 685cfe59a4355.png
INFO - 2025-06-26 15:01:29 --> Signature by: vp_business_development_marketing
INFO - 2025-06-26 15:01:29 --> Inserting signature to database
INFO - 2025-06-26 15:01:29 --> Signature saved to database successfully
INFO - 2025-06-26 15:01:29 --> Starting Excel processing
ERROR - 2025-06-26 15:01:29 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 767
ERROR - 2025-06-26 15:01:29 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 767
ERROR - 2025-06-26 15:01:32 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:32 --> Config Class Initialized
INFO - 2025-06-26 15:01:32 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:32 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:32 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:32 --> URI Class Initialized
INFO - 2025-06-26 15:01:32 --> Router Class Initialized
INFO - 2025-06-26 15:01:32 --> Output Class Initialized
INFO - 2025-06-26 15:01:32 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:32 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:32 --> Input Class Initialized
INFO - 2025-06-26 15:01:32 --> Language Class Initialized
INFO - 2025-06-26 15:01:32 --> Loader Class Initialized
INFO - 2025-06-26 15:01:32 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:32 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:32 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:32 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:32 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:32 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:32 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:32 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:32 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:32 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:32 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:32 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:32 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:32 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:32 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:32 --> Cart Class Initialized
INFO - 2025-06-26 15:01:32 --> Upload Class Initialized
INFO - 2025-06-26 15:01:32 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:32 --> Controller Class Initialized
INFO - 2025-06-26 15:01:32 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:01:32 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:32 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 15:01:32 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 15:01:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 15:01:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 15:01:32 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 15:01:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 15:01:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 15:01:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 15:01:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 15:01:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 15:01:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 15:01:32 --> Final output sent to browser
DEBUG - 2025-06-26 15:01:32 --> Total execution time: 0.0585
ERROR - 2025-06-26 15:01:37 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:37 --> Config Class Initialized
INFO - 2025-06-26 15:01:37 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:37 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:37 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:37 --> URI Class Initialized
INFO - 2025-06-26 15:01:37 --> Router Class Initialized
INFO - 2025-06-26 15:01:37 --> Output Class Initialized
INFO - 2025-06-26 15:01:37 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:37 --> Input Class Initialized
INFO - 2025-06-26 15:01:37 --> Language Class Initialized
INFO - 2025-06-26 15:01:37 --> Loader Class Initialized
INFO - 2025-06-26 15:01:37 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:37 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:37 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:37 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:37 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:37 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:37 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:37 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:37 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:37 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:37 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:38 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:38 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:38 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:38 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:38 --> Cart Class Initialized
INFO - 2025-06-26 15:01:38 --> Upload Class Initialized
INFO - 2025-06-26 15:01:38 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:38 --> Controller Class Initialized
INFO - 2025-06-26 15:01:38 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:01:38 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:01:38 --> Final output sent to browser
DEBUG - 2025-06-26 15:01:38 --> Total execution time: 0.1330
ERROR - 2025-06-26 15:01:38 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:38 --> Config Class Initialized
INFO - 2025-06-26 15:01:38 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:38 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:38 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:38 --> URI Class Initialized
INFO - 2025-06-26 15:01:38 --> Router Class Initialized
INFO - 2025-06-26 15:01:38 --> Output Class Initialized
INFO - 2025-06-26 15:01:38 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:38 --> Input Class Initialized
INFO - 2025-06-26 15:01:38 --> Language Class Initialized
INFO - 2025-06-26 15:01:38 --> Loader Class Initialized
INFO - 2025-06-26 15:01:38 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:38 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:38 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:38 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:38 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:38 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:38 --> Cart Class Initialized
INFO - 2025-06-26 15:01:38 --> Upload Class Initialized
INFO - 2025-06-26 15:01:38 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:38 --> Controller Class Initialized
INFO - 2025-06-26 15:01:38 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:01:38 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:01:38 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:01:38 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:01:38 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:01:38 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:38 --> Final output sent to browser
DEBUG - 2025-06-26 15:01:38 --> Total execution time: 0.0313
ERROR - 2025-06-26 15:01:38 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:01:38 --> Config Class Initialized
INFO - 2025-06-26 15:01:38 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:01:38 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:01:38 --> Utf8 Class Initialized
INFO - 2025-06-26 15:01:38 --> URI Class Initialized
INFO - 2025-06-26 15:01:38 --> Router Class Initialized
INFO - 2025-06-26 15:01:38 --> Output Class Initialized
INFO - 2025-06-26 15:01:38 --> Security Class Initialized
DEBUG - 2025-06-26 15:01:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:01:38 --> Input Class Initialized
INFO - 2025-06-26 15:01:38 --> Language Class Initialized
INFO - 2025-06-26 15:01:38 --> Loader Class Initialized
INFO - 2025-06-26 15:01:38 --> Helper loaded: url_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: form_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: file_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: security_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: date_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:01:38 --> Helper loaded: log_helper
INFO - 2025-06-26 15:01:38 --> Database Driver Class Initialized
INFO - 2025-06-26 15:01:38 --> Email Class Initialized
DEBUG - 2025-06-26 15:01:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:01:38 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:01:38 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:01:38 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:38 --> Cart Class Initialized
INFO - 2025-06-26 15:01:38 --> Upload Class Initialized
INFO - 2025-06-26 15:01:38 --> Model "M_App" initialized
INFO - 2025-06-26 15:01:38 --> Controller Class Initialized
INFO - 2025-06-26 15:01:38 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:01:38 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:01:38 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:01:38 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:01:38 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:01:38 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:01:38 --> Final output sent to browser
DEBUG - 2025-06-26 15:01:38 --> Total execution time: 0.0365
ERROR - 2025-06-26 15:02:14 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:02:14 --> Config Class Initialized
INFO - 2025-06-26 15:02:14 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:02:14 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:02:14 --> Utf8 Class Initialized
INFO - 2025-06-26 15:02:14 --> URI Class Initialized
INFO - 2025-06-26 15:02:14 --> Router Class Initialized
INFO - 2025-06-26 15:02:14 --> Output Class Initialized
INFO - 2025-06-26 15:02:14 --> Security Class Initialized
DEBUG - 2025-06-26 15:02:14 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:02:14 --> Input Class Initialized
INFO - 2025-06-26 15:02:14 --> Language Class Initialized
INFO - 2025-06-26 15:02:14 --> Loader Class Initialized
INFO - 2025-06-26 15:02:14 --> Helper loaded: url_helper
INFO - 2025-06-26 15:02:14 --> Helper loaded: form_helper
INFO - 2025-06-26 15:02:14 --> Helper loaded: file_helper
INFO - 2025-06-26 15:02:14 --> Helper loaded: security_helper
INFO - 2025-06-26 15:02:14 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:02:14 --> Helper loaded: date_helper
INFO - 2025-06-26 15:02:14 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:02:14 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:02:14 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:02:14 --> Helper loaded: log_helper
INFO - 2025-06-26 15:02:14 --> Database Driver Class Initialized
INFO - 2025-06-26 15:02:14 --> Email Class Initialized
DEBUG - 2025-06-26 15:02:14 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:02:14 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:02:14 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:02:14 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:02:14 --> Cart Class Initialized
INFO - 2025-06-26 15:02:14 --> Upload Class Initialized
INFO - 2025-06-26 15:02:14 --> Model "M_App" initialized
INFO - 2025-06-26 15:02:14 --> Controller Class Initialized
INFO - 2025-06-26 15:02:14 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:02:14 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:02:14 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:02:14 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:02:14 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:02:14 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:02:14 --> Final output sent to browser
DEBUG - 2025-06-26 15:02:14 --> Total execution time: 0.0508
ERROR - 2025-06-26 15:02:19 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:02:19 --> Config Class Initialized
INFO - 2025-06-26 15:02:19 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:02:19 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:02:19 --> Utf8 Class Initialized
INFO - 2025-06-26 15:02:19 --> URI Class Initialized
INFO - 2025-06-26 15:02:19 --> Router Class Initialized
INFO - 2025-06-26 15:02:19 --> Output Class Initialized
INFO - 2025-06-26 15:02:19 --> Security Class Initialized
DEBUG - 2025-06-26 15:02:19 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:02:19 --> Input Class Initialized
INFO - 2025-06-26 15:02:19 --> Language Class Initialized
INFO - 2025-06-26 15:02:19 --> Loader Class Initialized
INFO - 2025-06-26 15:02:19 --> Helper loaded: url_helper
INFO - 2025-06-26 15:02:19 --> Helper loaded: form_helper
INFO - 2025-06-26 15:02:19 --> Helper loaded: file_helper
INFO - 2025-06-26 15:02:19 --> Helper loaded: security_helper
INFO - 2025-06-26 15:02:19 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:02:19 --> Helper loaded: date_helper
INFO - 2025-06-26 15:02:19 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:02:19 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:02:19 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:02:19 --> Helper loaded: log_helper
INFO - 2025-06-26 15:02:19 --> Database Driver Class Initialized
INFO - 2025-06-26 15:02:19 --> Email Class Initialized
DEBUG - 2025-06-26 15:02:19 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:02:19 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:02:19 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:02:19 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:02:19 --> Cart Class Initialized
INFO - 2025-06-26 15:02:19 --> Upload Class Initialized
INFO - 2025-06-26 15:02:19 --> Model "M_App" initialized
INFO - 2025-06-26 15:02:19 --> Controller Class Initialized
INFO - 2025-06-26 15:02:19 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:02:19 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:02:19 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:02:19 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:02:19 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:02:19 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:02:19 --> Submit signature started with data: {"id_pengajuan_ttd":"N05wZ1dwc1FDQWhyNitTbnRwRTN0UT09","signature_type":"vp_business_development_marketing","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAADghJREFUeF7t3WvMLdccx\/Fvq3o5okrTOpFQVKlLU6EqJFLicngjaERopHE04hZFWryQRvDCLW6pVIKKSImIpm+EKqFvKuoSVaQudWkTtNW0WnpOlTKLPckY8+xnZs+emf+s+e43jZjLWp\/\/evbvzMzasw7BjwIKKKCAAgEEDgnQBpuggAIKKKAABpKDQAEFFFAghICBFKIMNkIBBRRQwEByDCiggAIKhBAwkEKUwUYooIACChhIjgEFFFBAgRACBlKIMtgIBRRQQAEDyTGggAIKKBBCwEAKUQYboYACCihgIDkGFFBAAQVCCBhIIcpgIxRQQAEFDCTHgAIKKKBACAEDKUQZbIQCCiiggIHkGFBAAQUUCCFgIIUog41QQAEFFDCQHAMKKKCAAiEEDKQQZbARCiiggAIGkmNAAQUUUCCEgIEUogw2QgEFFFDAQHIMKKCAAgqEEDCQQpTBRigwusDngacDxwNHAvdpaEH1+8HvitFLtLwTOsiWV3N7nJ\/ALcCxq24N9Tf9L+DQ\/OjsUSSBoQZvpD7aFgVyEPgk8OrVlcy6v9sUHPXPP4GDwM3AVcArO4CUx\/O7ogOam24m4CDbzM29FBhKoO3VTgqKFDRfAM4eqDH3Auk7wu+JgYA97P8KONAcEQqML\/A54BUdrnZuBY4buZl3AUcBB4A9I5\/b0y1UwEBaaOHt9igCka52unY4XYH53Kirmtv3EjCQevG5swLM4Wqna5l8btRVzO23ImAgbYXRgyxE4BPA63Z5plI+2\/kM8NoZupTPjS4DXjzD9tvkGQsYSDMunk0fReCNwMdrIVReQUzxbGfITpdh5K26IZU99o4CBpKDQ4H\/FzgZ+HlDCF0B7MsUrAyjfwD3zbSPdiu4gIEUvECZNO\/XwMNrP6ysj70IY7H8Ui7Z05XCtcCpmdRhp26U\/XZGXeaFjt69CF8C0Y1s384CbYKmrd9Ut4maQuhG4IS2DZ\/5dmX\/bwL2zrwvNn\/mAgbSzAs4UvPT7avHtjxX9U0B6cvud8Cj1uw7xYyuphDK7XlQm3KV9lcDT22zg9soMKSAgTSkbl7HTl\/i5adN0LTpfRkM6W0DZ7XZocc2TSF0J\/CAHsec865lGL0HuGDOHbHt+QgYSPnUcm49uWT1toIhb9WlV+tUXwiaznX36g0Ec\/PaZnunuCrdZvs9VqYCBlKmhZ1Bt4b6UmwKoXuAI2ZgMkYTh3Ifo+2eI3MBAynzAgft3rZv1aWpyvX1fFIwHRa0\/1M064PAeasT+3c\/RQU8564CDsxdidxgywJlePS9VZduvaXfy1THcAq6poXmttyF2R3ue8DphtHs6ra4BhtIiyv55B3u89LO9DuZdOvNEGpfxjSdO60K2\/cfAO3P6JYKbChgIG0I524bCWzy\/OIvwP0b3prg6qW7l6BcQsIw2t3KLQIIGEgBirCQJnRZ7O3PxfvjHmQI9RoZaSJHeoZmGPVidOcxBQykMbWXe64yjNZNNPg98FBDaCuDxJekboXRg4wtYCCNLb68862bxHANcIohtLVBcRtwzOpoXhltjdUDjSVgII0lvdzz1CcxXA48tyGEHgdct1ymXj0\/v1hm\/AMGUS9Ddw4gYCAFKELGTahOYmh6dc+bgAsz7v8YXau6fh14wRgn9RwKDCFgIA2h6jGTQHUSQxlM6b8XAW+QqLdA9cfA6TdZR\/Y+ogdQYGIBA2niAmR6+jKM0n\/L6dk\/Ap6caX\/H7FZa8uNEb8+NSe65xhIwkMaSXs55qpMY0vjy4fr2au\/sue1ZeqSAAgZSwKLMvEn19ZB8lU\/\/glafE12\/y\/pS\/c\/mERSYSMBAmgg+09NWw8ix1b\/IBytvKfdlsf09PUJwAb80ghdoRs3zdtL2ivU14Pk+J9oeqEeah4CBNI86RW7l34rfwOxZNdB\/xfevVPX23NuAtGyEHwUWIWAgLaLMg3Wy+uXp5IXNmT8N7K\/8WPh24IGbH849FZingIE0z7pN3eqnAVdVGmEYda9Imgb\/RF+b1B3OPfIVMJDyre1QPasvEZ7O4zhqp\/0HYG9DCD0P+Ga7Q7iVAvkK+EWSb22H6Fl14kIZRI6h9dJ3rNZzqm6VfquVVrv1o4ACFQG\/TBwObQT+uPqXfdq2XPQtjR0nMTTr\/b0hcNIU7qPaYLuNAksVMJCWWvn2\/a5P5163nET7o+a3Zf1WZnqulpaDODa\/rtojBYYRMJCGcc3lqNWXopbvpKsvJ5FLX7v2I03Jfl\/D86Df+CaFrpRur8B\/BQwkR0KTQPVf+58CXrPaqLqcxBLldlrL6Qpg3xJB7LMC2xQwkLapmcexdnrjQnU5iTx62q4XvwBOargSekdlUbx2R3IrBRRYK2AgOUBKgR8CT1r9j3uAwys0ZRgtZRLDrasfplb\/PpKBL4r170WBAQUMpAFxZ3To6hsXmsbEEp4bHWhY5K4ezDMqqU1VYH4CBtL8ajZEi9cFTs636lLgHFYD\/WvD74aGMPeYCihQEzCQHBLlBIadxkJOV0fPAb7R8DzoT8BDHAoKKDCtgIE0rX+Es+d8dXQJcObqeVh1rKc+\/7jyzCxCHWyDAosXMJCWPQTKpSM+BJzfQDGXq6Nzi1tv7y2Warjfmp8ypL5cDJyz7JLbewXiChhIcWszRsvW\/a4o4rOjJwDfAo7bJXjSbcgfAOmt5H4UUGAmAgbSTAo1QDPTwm\/nrd5Nl64s6p+pr45+CZy4Cp51M\/\/SmxHS74T8KKDAzAUMpJkXsEfz110BjXl19F3gtNVvfNZNrLgFeDbw0x59dlcFFAgsYCAFLs7ATUtXQDv92LO8lVdvQp\/xstMEg+o50nnTc630POj9A\/ffwyugQDCBPl8wwbpiczoIVH8I22E32qwM+3bgnS0mGKQlGr4CnNWlAW6rgAL5ChhI+dZ2t57tdBW00371MHKCwW7C\/v8KKNBJwEDqxLXYjX8FPLLFBIPrgUcvVsmOK6BALwEDqRdfdjs7wSC7ktohBeYjYCDNp1abtjRN6X538fudZwAnAEevltcuF9xbN7MtTTBIz4M+tunJ3U8BBRRoK2AgtZWadrtNQ6VNq9OzIScYtJFyGwUUGFTAQOrG23UiQLejb7512a40ey69wfpO4AbgymJq9wWrqdSbH909FVBAgREEDKRuyEMGkqHSrRZurYACmQkYSMMV9HLgDOCIyinSO9bSktiPH+60HlkBBRSYp4CBNF7dfgY8prYM9t2r22r7xmuGZ1JAAQViChhI09TlZcBHgL21t1anZz9piYQ3T9Msz6qAAgpMJ2AgTWdfPfNHi0kI+2tLZ6dnSmkl07cAX4rRTFuhgAIKDCdgIA1n2+fIPn\/qo+e+CigwSwEDaR5l8\/nTPOpkKxVQoIeAgdQDb6JdXwJc2PD86QBwdjGD78sTtcvTKqCAAr0EDKRefCF2Ts+fXl+sIXRYZYKEkyNClMZGKKBAFwEDqYtW\/G33AFcDJ1eml6fXAn0HcGp5\/PrZQgUWLWAg5V3+NDnimcDhq26mH+ZeB5wO3JV31+2dAgrMTcBAmlvFNm9vfWp5Oa38XJ87bY7qngoosD0BA2l7lnM60suLZSg+DDzY505zKpttVSBvAQMp7\/q26Z3PndoouY0CCgwuYCANTjy7E\/jcaXYls8EK5CFgIOVRx6F60fTc6SbgrcWLYr841Ek9rgIKLFPAQFpm3Tfptc+dNlFzHwUUaC1gILWmcsOKgM+dHA4KKLB1AQNp66SLPKDPnRZZdjutwHYFDKTteno0aHrudBD4CfB94NJiJd1vC6WAAgrUBQwkx8SQAi8tfut0EZBu8aWl3A+tnexeIK2ae3uxHtQNBtaQpfDYCsQXMJDi1yjHFj6ruGJKby1\/SrFC7sOAYwysHMtsnxToJmAgdfNy63EEDKxxnD2LAqEEDKRQ5bAxLQVSYJ0JnNbyCuvG4mrsq8Bni\/2ubXkON1NAgZEFDKSRwT3dKALVwDpp9b6+o1dLcqSXyqbnVjcD1wCXFaF28Sit8iQKKLBWwEBygCxNYD\/wIuBU4PjVs6v0d5CW5rijWHX3t8CVXk0tbVjY3wgCBlKEKtiGqQVOAV5VTEc\/A3hE8SZ0r6amrojnX6SAgbTIstvplgLnAC9cczWVnk3dVjtWuiWYPukq610tz+NmCihQWQtHDAUUaCdQvZq6c80uadl4A6mdqVsp8B8Br5AcCAoooIACIQQMpBBlsBEKKKCAAgaSY0ABBRRQIISAgRSiDDZCAQUUUMBAcgwooIACCoQQMJBClMFGKKCAAgoYSI4BBRRQQIEQAgZSiDLYCAUUUEABA8kxoIACCigQQsBAClEGG6GAAgooYCA5BhRQQAEFQggYSCHKYCMUUEABBQwkx4ACCiigQAgBAylEGWyEAgoooICB5BhQQAEFFAghYCCFKIONUEABBRQwkBwDCiiggAIhBAykEGWwEQoooIACBpJjQAEFFFAghICBFKIMNkIBBRRQwEByDCiggAIKhBAwkEKUwUYooIACChhIjgEFFFBAgRACBlKIMtgIBRRQQAEDyTGggAIKKBBCwEAKUQYboYACCihgIDkGFFBAAQVCCBhIIcpgIxRQQAEFDCTHgAIKKKBACAEDKUQZbIQCCiiggIHkGFBAAQUUCCFgIIUog41QQAEFFDCQHAMKKKCAAiEEDKQQZbARCiiggAIGkmNAAQUUUCCEgIEUogw2QgEFFFDAQHIMKKCAAgqEEDCQQpTBRiiggAIKGEiOAQUUUECBEAIGUogy2AgFFFBAAQPJMaCAAgooEELAQApRBhuhgAIKKPBvyIu+phYZpFIAAAAASUVORK5CYII="}
INFO - 2025-06-26 15:02:19 --> Canvas signature saved: 685cfe8b5d536.png
INFO - 2025-06-26 15:02:19 --> Signature by: vp_business_development_marketing
INFO - 2025-06-26 15:02:19 --> Inserting signature to database
INFO - 2025-06-26 15:02:19 --> Signature saved to database successfully
INFO - 2025-06-26 15:02:19 --> Starting Excel processing
ERROR - 2025-06-26 15:02:19 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 767
ERROR - 2025-06-26 15:02:19 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 767
ERROR - 2025-06-26 15:04:56 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:04:56 --> Config Class Initialized
INFO - 2025-06-26 15:04:56 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:04:56 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:04:56 --> Utf8 Class Initialized
INFO - 2025-06-26 15:04:56 --> URI Class Initialized
INFO - 2025-06-26 15:04:56 --> Router Class Initialized
INFO - 2025-06-26 15:04:56 --> Output Class Initialized
INFO - 2025-06-26 15:04:56 --> Security Class Initialized
DEBUG - 2025-06-26 15:04:56 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:04:56 --> Input Class Initialized
INFO - 2025-06-26 15:04:56 --> Language Class Initialized
INFO - 2025-06-26 15:04:56 --> Loader Class Initialized
INFO - 2025-06-26 15:04:56 --> Helper loaded: url_helper
INFO - 2025-06-26 15:04:56 --> Helper loaded: form_helper
INFO - 2025-06-26 15:04:56 --> Helper loaded: file_helper
INFO - 2025-06-26 15:04:56 --> Helper loaded: security_helper
INFO - 2025-06-26 15:04:56 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:04:56 --> Helper loaded: date_helper
INFO - 2025-06-26 15:04:56 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:04:56 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:04:56 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:04:56 --> Helper loaded: log_helper
INFO - 2025-06-26 15:04:56 --> Database Driver Class Initialized
INFO - 2025-06-26 15:04:56 --> Email Class Initialized
DEBUG - 2025-06-26 15:04:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:04:56 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:04:56 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:04:56 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:04:56 --> Cart Class Initialized
INFO - 2025-06-26 15:04:56 --> Upload Class Initialized
INFO - 2025-06-26 15:04:56 --> Model "M_App" initialized
INFO - 2025-06-26 15:04:56 --> Controller Class Initialized
INFO - 2025-06-26 15:04:56 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:04:56 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:04:56 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 15:04:56 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 15:04:56 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 15:04:56 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 15:04:56 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 15:04:56 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 15:04:56 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 15:04:56 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 15:04:56 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 15:04:56 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 15:04:56 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 15:04:56 --> Final output sent to browser
DEBUG - 2025-06-26 15:04:56 --> Total execution time: 0.2123
ERROR - 2025-06-26 15:05:02 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:05:02 --> Config Class Initialized
INFO - 2025-06-26 15:05:02 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:05:02 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:05:02 --> Utf8 Class Initialized
INFO - 2025-06-26 15:05:02 --> URI Class Initialized
INFO - 2025-06-26 15:05:02 --> Router Class Initialized
INFO - 2025-06-26 15:05:02 --> Output Class Initialized
INFO - 2025-06-26 15:05:02 --> Security Class Initialized
DEBUG - 2025-06-26 15:05:02 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:05:02 --> Input Class Initialized
INFO - 2025-06-26 15:05:02 --> Language Class Initialized
INFO - 2025-06-26 15:05:02 --> Loader Class Initialized
INFO - 2025-06-26 15:05:02 --> Helper loaded: url_helper
INFO - 2025-06-26 15:05:02 --> Helper loaded: form_helper
INFO - 2025-06-26 15:05:02 --> Helper loaded: file_helper
INFO - 2025-06-26 15:05:02 --> Helper loaded: security_helper
INFO - 2025-06-26 15:05:02 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:05:02 --> Helper loaded: date_helper
INFO - 2025-06-26 15:05:02 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:05:02 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:05:02 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:05:02 --> Helper loaded: log_helper
INFO - 2025-06-26 15:05:02 --> Database Driver Class Initialized
INFO - 2025-06-26 15:05:02 --> Email Class Initialized
DEBUG - 2025-06-26 15:05:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:05:02 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:05:02 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:05:02 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:05:02 --> Cart Class Initialized
INFO - 2025-06-26 15:05:02 --> Upload Class Initialized
INFO - 2025-06-26 15:05:02 --> Model "M_App" initialized
INFO - 2025-06-26 15:05:02 --> Controller Class Initialized
INFO - 2025-06-26 15:05:02 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:05:02 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:05:02 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:05:02 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:05:02 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:05:02 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:05:03 --> Final output sent to browser
DEBUG - 2025-06-26 15:05:03 --> Total execution time: 0.1163
ERROR - 2025-06-26 15:05:03 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:05:03 --> Config Class Initialized
INFO - 2025-06-26 15:05:03 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:05:03 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:05:03 --> Utf8 Class Initialized
INFO - 2025-06-26 15:05:03 --> URI Class Initialized
INFO - 2025-06-26 15:05:03 --> Router Class Initialized
INFO - 2025-06-26 15:05:03 --> Output Class Initialized
INFO - 2025-06-26 15:05:03 --> Security Class Initialized
DEBUG - 2025-06-26 15:05:03 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:05:03 --> Input Class Initialized
INFO - 2025-06-26 15:05:03 --> Language Class Initialized
INFO - 2025-06-26 15:05:03 --> Loader Class Initialized
INFO - 2025-06-26 15:05:03 --> Helper loaded: url_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: form_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: file_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: security_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: date_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: log_helper
INFO - 2025-06-26 15:05:03 --> Database Driver Class Initialized
INFO - 2025-06-26 15:05:03 --> Email Class Initialized
DEBUG - 2025-06-26 15:05:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:05:03 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:05:03 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:05:03 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:05:03 --> Cart Class Initialized
INFO - 2025-06-26 15:05:03 --> Upload Class Initialized
INFO - 2025-06-26 15:05:03 --> Model "M_App" initialized
INFO - 2025-06-26 15:05:03 --> Controller Class Initialized
INFO - 2025-06-26 15:05:03 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:05:03 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:05:03 --> Final output sent to browser
DEBUG - 2025-06-26 15:05:03 --> Total execution time: 0.0166
ERROR - 2025-06-26 15:05:03 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:05:03 --> Config Class Initialized
INFO - 2025-06-26 15:05:03 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:05:03 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:05:03 --> Utf8 Class Initialized
INFO - 2025-06-26 15:05:03 --> URI Class Initialized
INFO - 2025-06-26 15:05:03 --> Router Class Initialized
INFO - 2025-06-26 15:05:03 --> Output Class Initialized
INFO - 2025-06-26 15:05:03 --> Security Class Initialized
DEBUG - 2025-06-26 15:05:03 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:05:03 --> Input Class Initialized
INFO - 2025-06-26 15:05:03 --> Language Class Initialized
INFO - 2025-06-26 15:05:03 --> Loader Class Initialized
INFO - 2025-06-26 15:05:03 --> Helper loaded: url_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: form_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: file_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: security_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: date_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:05:03 --> Helper loaded: log_helper
INFO - 2025-06-26 15:05:03 --> Database Driver Class Initialized
INFO - 2025-06-26 15:05:03 --> Email Class Initialized
DEBUG - 2025-06-26 15:05:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:05:03 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:05:03 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:05:03 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:05:03 --> Cart Class Initialized
INFO - 2025-06-26 15:05:03 --> Upload Class Initialized
INFO - 2025-06-26 15:05:03 --> Model "M_App" initialized
INFO - 2025-06-26 15:05:03 --> Controller Class Initialized
INFO - 2025-06-26 15:05:03 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:05:03 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:05:03 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:05:03 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:05:03 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:05:03 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:05:03 --> Final output sent to browser
DEBUG - 2025-06-26 15:05:03 --> Total execution time: 0.0743
ERROR - 2025-06-26 15:05:06 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:05:06 --> Config Class Initialized
INFO - 2025-06-26 15:05:06 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:05:06 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:05:06 --> Utf8 Class Initialized
INFO - 2025-06-26 15:05:06 --> URI Class Initialized
INFO - 2025-06-26 15:05:06 --> Router Class Initialized
INFO - 2025-06-26 15:05:06 --> Output Class Initialized
INFO - 2025-06-26 15:05:06 --> Security Class Initialized
DEBUG - 2025-06-26 15:05:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:05:06 --> Input Class Initialized
INFO - 2025-06-26 15:05:06 --> Language Class Initialized
INFO - 2025-06-26 15:05:06 --> Loader Class Initialized
INFO - 2025-06-26 15:05:06 --> Helper loaded: url_helper
INFO - 2025-06-26 15:05:06 --> Helper loaded: form_helper
INFO - 2025-06-26 15:05:06 --> Helper loaded: file_helper
INFO - 2025-06-26 15:05:06 --> Helper loaded: security_helper
INFO - 2025-06-26 15:05:06 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:05:06 --> Helper loaded: date_helper
INFO - 2025-06-26 15:05:06 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:05:06 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:05:06 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:05:06 --> Helper loaded: log_helper
INFO - 2025-06-26 15:05:06 --> Database Driver Class Initialized
INFO - 2025-06-26 15:05:06 --> Email Class Initialized
DEBUG - 2025-06-26 15:05:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:05:06 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:05:06 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:05:06 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:05:06 --> Cart Class Initialized
INFO - 2025-06-26 15:05:06 --> Upload Class Initialized
INFO - 2025-06-26 15:05:06 --> Model "M_App" initialized
INFO - 2025-06-26 15:05:06 --> Controller Class Initialized
INFO - 2025-06-26 15:05:06 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:05:06 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:05:06 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:05:06 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:05:06 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:05:06 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:05:06 --> Final output sent to browser
DEBUG - 2025-06-26 15:05:06 --> Total execution time: 0.0449
ERROR - 2025-06-26 15:05:15 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:05:15 --> Config Class Initialized
INFO - 2025-06-26 15:05:15 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:05:15 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:05:15 --> Utf8 Class Initialized
INFO - 2025-06-26 15:05:15 --> URI Class Initialized
INFO - 2025-06-26 15:05:15 --> Router Class Initialized
INFO - 2025-06-26 15:05:15 --> Output Class Initialized
INFO - 2025-06-26 15:05:15 --> Security Class Initialized
DEBUG - 2025-06-26 15:05:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:05:15 --> Input Class Initialized
INFO - 2025-06-26 15:05:15 --> Language Class Initialized
INFO - 2025-06-26 15:05:15 --> Loader Class Initialized
INFO - 2025-06-26 15:05:15 --> Helper loaded: url_helper
INFO - 2025-06-26 15:05:15 --> Helper loaded: form_helper
INFO - 2025-06-26 15:05:15 --> Helper loaded: file_helper
INFO - 2025-06-26 15:05:15 --> Helper loaded: security_helper
INFO - 2025-06-26 15:05:15 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:05:15 --> Helper loaded: date_helper
INFO - 2025-06-26 15:05:15 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:05:15 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:05:15 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:05:15 --> Helper loaded: log_helper
INFO - 2025-06-26 15:05:15 --> Database Driver Class Initialized
INFO - 2025-06-26 15:05:15 --> Email Class Initialized
DEBUG - 2025-06-26 15:05:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:05:15 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:05:15 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:05:15 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:05:15 --> Cart Class Initialized
INFO - 2025-06-26 15:05:15 --> Upload Class Initialized
INFO - 2025-06-26 15:05:15 --> Model "M_App" initialized
INFO - 2025-06-26 15:05:15 --> Controller Class Initialized
INFO - 2025-06-26 15:05:15 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:05:15 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:05:15 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:05:15 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:05:15 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:05:15 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:05:15 --> Submit signature started with data: {"id_pengajuan_ttd":"bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAADTxJREFUeF7t3Umo\/WYZB+Bfbau2WJW60U4iSFGQou4UHBeuBWtRUFDUdRHRjRYEdaOIdC2ioKLUCq5daFXQXZXiQoogdtKV1llbp\/vRG5qenpx5eJM8F0rhf5OTN8\/3nvO7X5KTXBE\/BAgQIECggMAVBWpQAgECBAgQiEDSBAQIECBQQkAglRgGRRAgQICAQNIDBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQkAglRgGRRAgQICAQNIDBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQkAglRgGRRAgQICAQNIDBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQkAglRgGRRAgQICAQNqvB96Q5AdJnrfiZf6X5F9JHkvyjYvlPr3fJq1NgACBaQoIpO3G9b9JTmHWQuzfSZ67XXmWJkCAwHgFTvHhOl6dZ1behVELi\/bTZj1vT\/KzLXewzZDel+SGy5nVsjFY\/Le2zfbflVtuy+IECBAYjYBA2myo+mH0nM1WOchSf01y7ZJZWRdQr0vywEG25EUIECBwZoExBVI3MzkmWbeNbVy2WXbf2n+T5OUDhw1b7fcmuWPfjVifAAEC5xA45Yfpvvt3ikDatcZzOd6T5PYVAfXbJK\/YdaesR4AAgVMKnOuD9JT7uM+2ukNjQ4fp1v1+n23vsu5tSX5+GVDLzkP9PckLdnlh6xAgQODYAgJptXALnIcuD5MtW7K7Gu7qYw\/UHq\/\/nxUBdcrzYXvsglUJEJiDgEAaHuX2Qd4+sIeM1v2+av88keSq3n61UL3v8orBqjWriwCBGQgIpOFBXneBw7rfj6F9ulDtam1XE7q0fAwjp0YCExQQSKsDadUHdAukqXyA\/znJdT2Ktm8O503wDW+XCFQWEEjLR6ddnXbLisN1Ty4c9qo8xtvW1r8bhWDaVs\/yBAjsLCCQltN1H8pDPut+v\/OAFFpx8TZJf0nywkL1KYUAgYkJCKTVgfTPJNcsLNLNjuYye3CeaWJvertDoKqAQBoemW6G8Nkkdy2cX5lLGPV12l3N37pwdZ7zTFXf2eoiMEIBgbR60BavpJvClXWHaNPFw3nLZpKH2I7XIEBgRgICaf1gdyHU\/t+82mMhKn8Rdv0eHW6JxcN5c5w5Hk7TKxGYuYBAWt8An7kIoU9dLuYDd7nXh5J8eeFw3q+T3Lqe1xIECBB4SkAgbdYJ\/VmS8yarzVwEsVlPWYoAgQUBgbS+JRYP2bU12oduu\/2On2GBBy8e2f7KhVnTR5J8BRoBAgSWCQik1X3Rnbzvnzfqn9B\/7OJQ1Y1aa63A4kUQU7nDxdodtwABApsLCKRhq1XfN\/rAxR3Av9pb9YNJvrY5+2yX\/EeS5\/f23jm52baCHSfwbAGBNNwVmzzr6NEkN1y+hA\/X7d5h\/VmTGdN2dpYmMEkBgbR8WLf9vlE7pNfdJVswbfdW6QeT7zNtZ2dpApMSEEjPHs5l5402HfT+h6sLHzZVS\/qX1re1Fu+OsfkrWZIAgdEKCKRnDt2h7lPnwofd3hL9c0xmmrsZWovAaAUE0jOHbttDdasG3oUPu78t+t9lEky7O1qTwKgEBNLTw3WsR0q48GH3t0Q3JkJpd0NrEhiNgEB6aqi6D752yO65Rxo9Fz7sBiuUdnOzFoHRCQikp8PoVH+FLz6R9d4kd4yuc05bsFA6rbetETiLwNwD6ZwfdN0FFN3AtxP6156lC8ax0XOO1TiEVElg5AJzDqQqH3D3J3mtB99t9E7qzy7n3LsbYVmIwNgE5vqmrhJGi\/2yeDjvo0nuHltTHbleoXRkYC9P4FwCcwykqmHU74HFRzj8Mcn152qSQttdDGyPAik0OEohsK\/A3AJpDGHUH9OHk9zU+4dTXXixb18dcv3+1YntdedocEhPr0WgrMCcAmlsYdRvmhcn+cPCeaY2Y3q8bGftV9gvkty28ABJt2Laz9TaBMoLzCWQxhxGq84ztd89cvHQu5vLd9r6ApeFkNnQejdLEJiMwBwCaUph1G+8dl6pzZy6nzE+wmEohB64vPJwMm80O0KAwHqBqQfSVMOoP7J3JvnSiC4bb4feWt\/1e6\/NhITQ+verJQhMWmDKgTSHMFp1OK99yLcZyOvP3MHLAqiVJITOPDA2T6CawFQDaY5h1O+tvye5pvcP7Uq1q0\/QfL9KcuvC7KfbbAugFk6nqOMEu2oTBAgcWmCKgTT3MOr3yD1Jbl84nPfFJB8\/UCO12x+1J+Uu66MWQA8medWBtuVlCBCYuMDUAkkYDTds\/0ul3SGzbcPpiYunuV61JIBa+LT\/use4T\/xtY\/cIEDiGwJQCSRht1iFfSPKxJRcVDIXT4l0jujATQJt5W4oAgQ0FphJIwmjDAV9YbCic2mKLvTHGy8p3U7EWAQJnEZhKIHWHjNzbbLc2WjYL2vWw3m4VWIsAgdkLTCGQjvXo8Sk3x9C5oG4WtO1hvSlb2TcCBE4kMIVAMjvarFmGzgW1S8JXPbZdOG3maykCBPYUGHsgmR0NN0ALmnYI85DngoTTnm84qxMgMCww9kAyO3p6bP+U5LqBS7LXzYJ2eY8Ip13UrEOAwKDAmANp7rOj7yR5V5HvBAknHzIECOwtMOZAmuPsaOjGpJW+EzQUTu1CiruStN\/7IUCAwLMExhpIc5kdrbox6XeTvLt4Ty8Lp67k7g+KnyZ5U\/H9UB4BAicQGGsgTXV2NHQhQtvfv1w8ZuJFJ+iJY2+iPfm2PcdpqPfavv4uyY3HLsTrEyBQS2CMgTSl2dGqCxHafrb7xs3hp7tLeNvXoRu1tjuYvznJ\/XMAsY8E5igwxkAa8+yo0oUI1fv960nes+Zu4u2Q5reTvL\/6zqiPAIH1AmMLpDHOjsZwIcL6TqmxRHvY4I+TXLtiJtUq9diLGuOlCgJbCYwtkMYwOxr7hQhbNVCRhR9N8rI156UeT3J9kXqVQYDAEoExBdLDSW5K8kiSmwuN5qpnBE3lQoRC3BuX8pMkb7wMqaHzUsZnY04LEji+wJgCqdLhuqH7ws3pQoTjd+fht9CelPuZy3v3DYXU75PccPhNe0UCBNYJjCmQznm47rEkLx24K4JHXqzrstq\/v\/PinNTnk1y94rzUL5PcVns3Vlb3jst9\/N7FUp8e8X4ofeICYwmkcxyuG7oYwSxo4m+KJPcmeefAzWnbH0atB9qH++1FKX6Y5NVJ\/pbklssaH7o43P3hJO13fgiUFBhLIJ3icF07lPPJgVnQ5y5ve1NyEBV1EoEHLoLqNStmUU8m+USSu09SzfKNtD\/c2uHGNmv\/Z5J7knzz4lza989Yk00T2FhgDIF0zMeTL7szQndo8MqNFS04V4GhQ7nNo\/VR+zJv+yPn2CHVgrIFZvd+vi\/J2+Y6KPZ7vALVA+kYYdS9Zn\/U2oeHk9nj7eNKlQ\/dfaMLqXYouN2\/7y0HKrq7wKb1cDvP1c53+SEwSoHqgdTeZMf66R7XfazX97oEOoFNvifVZlvtaw2b\/nzr8k4WbXm9vKma5UoLVA+k7q\/KQyC2cDvGg+oOUZvXmJ\/Ajy6\/J9UODQ9dgj50BWfr47Zemx3N5X6H8+uQGe7xGAJphsNil2cq0C5BbxfQDN0aqc\/S7uH33pk62e2JCgikiQ6s3ZqEQDcT6u9Me3zHSyaxd3aCwIKAQNISBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQkAglRgGRRAgQICAQNIDBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQkAglRgGRRAgQICAQNIDBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQkAglRgGRRAgQICAQNIDBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQkAglRgGRRAgQICAQNIDBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQkAglRgGRRAgQICAQNIDBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQkAglRgGRRAgQICAQNIDBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQkAglRgGRRAgQICAQNIDBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQkAglRgGRRAgQICAQNIDBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQkAglRgGRRAgQICAQNIDBAgQIFBCQCCVGAZFECBAgIBA0gMECBAgUEJAIJUYBkUQIECAgEDSAwQIECBQQuD\/k\/+\/piuSmkMAAAAASUVORK5CYII="}
INFO - 2025-06-26 15:05:15 --> Canvas signature saved: 685cff3ba5cbb.png
INFO - 2025-06-26 15:05:15 --> Signature by: vp_finance
INFO - 2025-06-26 15:05:15 --> Inserting signature to database: {"id_pengajuan_pembelian_investasi_sig":"TTD_1","id_pengajuan_pembelian_investasi":"BK_20","nm_sig":"vp_finance","is_sig":1,"tanggal_sig":"2025-06-26 15:05:15","sig_by":"vp_finance","nm_file_sig":"685cff3ba5cbb.png","tipe_sig":"goresan"}
INFO - 2025-06-26 15:05:15 --> Signature saved to database successfully
INFO - 2025-06-26 15:05:15 --> Starting Excel processing
ERROR - 2025-06-26 15:05:15 --> PhpSpreadsheet autoload not found: /home/bahari/Eproc-BTM/application/../vendor/autoload.php
ERROR - 2025-06-26 15:05:15 --> Severity: Notice --> Undefined index: WARNING /home/bahari/Eproc-BTM/system/core/Log.php 180
INFO - 2025-06-26 15:05:15 --> Final output sent to browser
DEBUG - 2025-06-26 15:05:15 --> Total execution time: 0.1208
ERROR - 2025-06-26 15:11:48 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:11:48 --> Config Class Initialized
INFO - 2025-06-26 15:11:48 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:11:48 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:11:48 --> Utf8 Class Initialized
INFO - 2025-06-26 15:11:48 --> URI Class Initialized
INFO - 2025-06-26 15:11:48 --> Router Class Initialized
INFO - 2025-06-26 15:11:48 --> Output Class Initialized
INFO - 2025-06-26 15:11:48 --> Security Class Initialized
DEBUG - 2025-06-26 15:11:48 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:11:48 --> Input Class Initialized
INFO - 2025-06-26 15:11:48 --> Language Class Initialized
INFO - 2025-06-26 15:11:48 --> Loader Class Initialized
INFO - 2025-06-26 15:11:48 --> Helper loaded: url_helper
INFO - 2025-06-26 15:11:48 --> Helper loaded: form_helper
INFO - 2025-06-26 15:11:48 --> Helper loaded: file_helper
INFO - 2025-06-26 15:11:48 --> Helper loaded: security_helper
INFO - 2025-06-26 15:11:48 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:11:48 --> Helper loaded: date_helper
INFO - 2025-06-26 15:11:48 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:11:48 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:11:48 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:11:48 --> Helper loaded: log_helper
INFO - 2025-06-26 15:11:48 --> Database Driver Class Initialized
INFO - 2025-06-26 15:11:48 --> Email Class Initialized
DEBUG - 2025-06-26 15:11:48 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:11:49 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:11:49 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:11:49 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:11:49 --> Cart Class Initialized
INFO - 2025-06-26 15:11:49 --> Upload Class Initialized
INFO - 2025-06-26 15:11:49 --> Model "M_App" initialized
INFO - 2025-06-26 15:11:49 --> Controller Class Initialized
INFO - 2025-06-26 15:11:49 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:11:49 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:11:49 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 15:11:49 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 15:11:49 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 15:11:49 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 15:11:49 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 15:11:49 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 15:11:49 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 15:11:49 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 15:11:49 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 15:11:49 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 15:11:49 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 15:11:49 --> Final output sent to browser
DEBUG - 2025-06-26 15:11:49 --> Total execution time: 0.5089
ERROR - 2025-06-26 15:11:54 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:11:54 --> Config Class Initialized
INFO - 2025-06-26 15:11:54 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:11:54 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:11:54 --> Utf8 Class Initialized
INFO - 2025-06-26 15:11:54 --> URI Class Initialized
INFO - 2025-06-26 15:11:54 --> Router Class Initialized
INFO - 2025-06-26 15:11:54 --> Output Class Initialized
INFO - 2025-06-26 15:11:54 --> Security Class Initialized
DEBUG - 2025-06-26 15:11:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:11:54 --> Input Class Initialized
INFO - 2025-06-26 15:11:54 --> Language Class Initialized
INFO - 2025-06-26 15:11:54 --> Loader Class Initialized
INFO - 2025-06-26 15:11:54 --> Helper loaded: url_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: form_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: file_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: security_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: date_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: log_helper
INFO - 2025-06-26 15:11:54 --> Database Driver Class Initialized
INFO - 2025-06-26 15:11:54 --> Email Class Initialized
DEBUG - 2025-06-26 15:11:54 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:11:54 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:11:54 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:11:54 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:11:54 --> Cart Class Initialized
INFO - 2025-06-26 15:11:54 --> Upload Class Initialized
INFO - 2025-06-26 15:11:54 --> Model "M_App" initialized
INFO - 2025-06-26 15:11:54 --> Controller Class Initialized
INFO - 2025-06-26 15:11:54 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:11:54 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:11:54 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:11:54 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:11:54 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:11:54 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:11:54 --> Final output sent to browser
DEBUG - 2025-06-26 15:11:54 --> Total execution time: 0.0717
ERROR - 2025-06-26 15:11:54 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:11:54 --> Config Class Initialized
INFO - 2025-06-26 15:11:54 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:11:54 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:11:54 --> Utf8 Class Initialized
INFO - 2025-06-26 15:11:54 --> URI Class Initialized
INFO - 2025-06-26 15:11:54 --> Router Class Initialized
INFO - 2025-06-26 15:11:54 --> Output Class Initialized
INFO - 2025-06-26 15:11:54 --> Security Class Initialized
DEBUG - 2025-06-26 15:11:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:11:54 --> Input Class Initialized
INFO - 2025-06-26 15:11:54 --> Language Class Initialized
INFO - 2025-06-26 15:11:54 --> Loader Class Initialized
INFO - 2025-06-26 15:11:54 --> Helper loaded: url_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: form_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: file_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: security_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: date_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: log_helper
INFO - 2025-06-26 15:11:54 --> Database Driver Class Initialized
INFO - 2025-06-26 15:11:54 --> Email Class Initialized
DEBUG - 2025-06-26 15:11:54 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:11:54 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:11:54 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:11:54 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:11:54 --> Cart Class Initialized
INFO - 2025-06-26 15:11:54 --> Upload Class Initialized
INFO - 2025-06-26 15:11:54 --> Model "M_App" initialized
INFO - 2025-06-26 15:11:54 --> Controller Class Initialized
INFO - 2025-06-26 15:11:54 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:11:54 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:11:54 --> Final output sent to browser
DEBUG - 2025-06-26 15:11:54 --> Total execution time: 0.0207
ERROR - 2025-06-26 15:11:54 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:11:54 --> Config Class Initialized
INFO - 2025-06-26 15:11:54 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:11:54 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:11:54 --> Utf8 Class Initialized
INFO - 2025-06-26 15:11:54 --> URI Class Initialized
INFO - 2025-06-26 15:11:54 --> Router Class Initialized
INFO - 2025-06-26 15:11:54 --> Output Class Initialized
INFO - 2025-06-26 15:11:54 --> Security Class Initialized
DEBUG - 2025-06-26 15:11:54 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:11:54 --> Input Class Initialized
INFO - 2025-06-26 15:11:54 --> Language Class Initialized
INFO - 2025-06-26 15:11:54 --> Loader Class Initialized
INFO - 2025-06-26 15:11:54 --> Helper loaded: url_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: form_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: file_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: security_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: date_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:11:54 --> Helper loaded: log_helper
INFO - 2025-06-26 15:11:54 --> Database Driver Class Initialized
INFO - 2025-06-26 15:11:54 --> Email Class Initialized
DEBUG - 2025-06-26 15:11:54 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:11:54 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:11:54 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:11:54 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:11:54 --> Cart Class Initialized
INFO - 2025-06-26 15:11:54 --> Upload Class Initialized
INFO - 2025-06-26 15:11:54 --> Model "M_App" initialized
INFO - 2025-06-26 15:11:54 --> Controller Class Initialized
INFO - 2025-06-26 15:11:54 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:11:54 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:11:54 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:11:54 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:11:54 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:11:54 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:11:54 --> Final output sent to browser
DEBUG - 2025-06-26 15:11:54 --> Total execution time: 0.0412
ERROR - 2025-06-26 15:11:58 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:11:58 --> Config Class Initialized
INFO - 2025-06-26 15:11:58 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:11:58 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:11:58 --> Utf8 Class Initialized
INFO - 2025-06-26 15:11:58 --> URI Class Initialized
INFO - 2025-06-26 15:11:58 --> Router Class Initialized
INFO - 2025-06-26 15:11:58 --> Output Class Initialized
INFO - 2025-06-26 15:11:58 --> Security Class Initialized
DEBUG - 2025-06-26 15:11:58 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:11:58 --> Input Class Initialized
INFO - 2025-06-26 15:11:58 --> Language Class Initialized
INFO - 2025-06-26 15:11:58 --> Loader Class Initialized
INFO - 2025-06-26 15:11:58 --> Helper loaded: url_helper
INFO - 2025-06-26 15:11:58 --> Helper loaded: form_helper
INFO - 2025-06-26 15:11:58 --> Helper loaded: file_helper
INFO - 2025-06-26 15:11:58 --> Helper loaded: security_helper
INFO - 2025-06-26 15:11:58 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:11:58 --> Helper loaded: date_helper
INFO - 2025-06-26 15:11:58 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:11:58 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:11:58 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:11:58 --> Helper loaded: log_helper
INFO - 2025-06-26 15:11:58 --> Database Driver Class Initialized
INFO - 2025-06-26 15:11:58 --> Email Class Initialized
DEBUG - 2025-06-26 15:11:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:11:58 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:11:58 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:11:58 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:11:58 --> Cart Class Initialized
INFO - 2025-06-26 15:11:58 --> Upload Class Initialized
INFO - 2025-06-26 15:11:58 --> Model "M_App" initialized
INFO - 2025-06-26 15:11:58 --> Controller Class Initialized
INFO - 2025-06-26 15:11:58 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:11:58 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:11:58 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:11:58 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:11:58 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:11:58 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:11:58 --> Final output sent to browser
DEBUG - 2025-06-26 15:11:58 --> Total execution time: 0.0520
ERROR - 2025-06-26 15:12:03 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:12:03 --> Config Class Initialized
INFO - 2025-06-26 15:12:03 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:12:03 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:12:03 --> Utf8 Class Initialized
INFO - 2025-06-26 15:12:03 --> URI Class Initialized
INFO - 2025-06-26 15:12:03 --> Router Class Initialized
INFO - 2025-06-26 15:12:03 --> Output Class Initialized
INFO - 2025-06-26 15:12:03 --> Security Class Initialized
DEBUG - 2025-06-26 15:12:03 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:12:03 --> Input Class Initialized
INFO - 2025-06-26 15:12:03 --> Language Class Initialized
INFO - 2025-06-26 15:12:03 --> Loader Class Initialized
INFO - 2025-06-26 15:12:03 --> Helper loaded: url_helper
INFO - 2025-06-26 15:12:03 --> Helper loaded: form_helper
INFO - 2025-06-26 15:12:03 --> Helper loaded: file_helper
INFO - 2025-06-26 15:12:03 --> Helper loaded: security_helper
INFO - 2025-06-26 15:12:03 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:12:03 --> Helper loaded: date_helper
INFO - 2025-06-26 15:12:03 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:12:03 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:12:03 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:12:03 --> Helper loaded: log_helper
INFO - 2025-06-26 15:12:03 --> Database Driver Class Initialized
INFO - 2025-06-26 15:12:03 --> Email Class Initialized
DEBUG - 2025-06-26 15:12:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:12:03 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:12:03 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:12:03 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:03 --> Cart Class Initialized
INFO - 2025-06-26 15:12:03 --> Upload Class Initialized
INFO - 2025-06-26 15:12:03 --> Model "M_App" initialized
INFO - 2025-06-26 15:12:03 --> Controller Class Initialized
INFO - 2025-06-26 15:12:03 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:12:03 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:12:03 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:12:03 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:12:03 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:12:03 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:03 --> Submit signature started with data: {"id_pengajuan_ttd":"bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09","signature_type":"vp_business_development_marketing","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAACytJREFUeF7t3UmoZFcdBvAvg4mIYwwZFJyIOK9ERBwiuFCRCOlFVFREEMFhEwRFN+JKNyI4ILhQRHHIohsMglkIxgERceWMQWNAMqBxQMRMap22Xny+fq+7ul7Vvef86\/eWTdU95\/\/7Lv1R991364L4IUCAAAECHQhc0MEebIEAAQIECEQhOQkIECBAoAsBhdRFDDZBgAABAgrJOUCAAAECXQgopC5isAkCBAgQUEjOAQIECBDoQkAhdRGDTRAgQICAQnIOECBAgEAXAgqpixhsggABAgQUknOAAAECBLoQUEhdxGATBAgQIKCQnAMECBAg0IWAQuoiBpsgQIAAAYXkHCBAgACBLgQUUhcx2AQBAgQIKCTnAAECBAh0IaCQuojBJggQIEBAITkHCBAgQKALAYXURQw2QYAAAQIKyTlAgAABAl0IKKQuYrAJAgQIEFBIzgECBAgQ6EJAIZ0Zw7+7SObwTbS9\/SvJ15K8peN92hoBAgTOW0AhjVVIRwXciureJJef9xngDQQIEOhEQCF1EsQa2\/hjksuSHJVhK6kL1ziutxAgQGAWAYU0C\/vWFv1ykjcui6hlq5S2Ru3ABAhsWkAhbVq0n+O1MlJI\/eRhJwQInENAIdU9RRRS3WxNRqCkgEIqGevpoRRS3WxNRqCkgEIqGevDhXR\/kkvrjmgyAgQqCSikSmn+\/yztE9JdSa6uO6LJCBCoJKCQKqV5ZiGdSnKi7ogmI0CgkoBCqpTmmYUk37r5moxAOQH\/YZWL9PRAJ5Ncf5Y\/mq05takIEBhaQCENHd+Rm78zyVUKqWa4piJQVUAh1Uz2viSXKKSa4ZqKQFUBhVQz2fZE8JatfGvmayoCJQX8h1Uy1tNfUaGQamZrKgJlBRRSzWgVUs1cTUWgtIBCqhmvxwbVzNVUBEoLKKR68fp0VC9TExHYCQGFVCvm7yS5Nsk9Sa6sNZppCBCoLqCQaiXcLtW1H7nWytU0BHZCwH9cdWLe+9uj1ye5uc5YJiFAYFcEFFKdpN3IUCdLkxDYSQGFVCN2NzLUyNEUBHZaQCGNH\/8NSb6exJfxjZ+lCQjstIBCGj9+NzKMn6EJCBBwN9bw58DdSa5IcmuSVw4\/jQEIENhpAZ+Qxo7fjQxj52f3BAjsE1BI454ObmQYNzs7J0DgEAGFNO5p4dPRuNnZOQECCqnMOeDTUZkoDUKAwJ6AT0jjnQueVzdeZnZMgMAKAgppBaTOXuI2784CsR0CBDYjoJA24zjVUfaeV\/eGJDdNtah1CBAgMIWAQppCeXNruJFhc5aORIBAZwIKqbNAzrIdNzKMk5WdEiCwhoBCWgNthrdcl+Qbnlc3g7wlCRCYTEAhTUZ9rIXcyHAsPm8mQGAEAYXUf0qeV9d\/RnZIgMAGBBTSBhC3fAg3MmwZ2OEJEOhDQCH1kcNRu3AjQ9\/52B0BAhsUUEgbxNzwoa5PcjJJ+4R04YaP7XAECBDoTkAhdRfJwxtyI0O\/2dgZAQJbEFBIW0DdwCEfTHJRkhNJTm3geA5BgACB7gUUUn8R7V2qeyjJxf1tz44IECCwHQGFtB3X4xzVpbrj6HkvAQLDCiikvqJzqa6vPOyGAIEJBRTShNjnWMqlun6ysBMCBGYQUEgzoB+xpEt1\/WRhJwQIzCCgkGZAP2RJl+r6yMEuCBCYUUAhzYi\/XNqluvkzsAMCBDoQUEjzh+BS3fwZ2AEBAh0IKKR5Q3Cpbl5\/qxMg0JGAQpovDJfq5rO3MgECHQoopPlCcaluPnsrEyDQoYBCmicUl+rmcbcqAQIdCyik6cNxqW56cysSIDCAgEKaPiSX6qY3tyIBAgMIKKRpQ9r7BlhfKzGtu9UIEBhAQCFNG1L7dOQbYKc1txoBAoMIKKTpgvpNkmuSMJ\/O3EoECAwk4D\/H6cLyu6PprK1EgMCAAgpputBaId2W5JnTLWklAgQIjCOgkKbJqn0d+YUu102DbRUCBMYUUEjT5OZy3TTOViFAYGABhTRNeHuFdHuSFya5d5plrUKAAIFxBBTSNFl9JcmbDlmqPULo10meP802rEKAAIF+BRTS9Nm8OskXk1xxxO+UHkjy4yQvnX5rViRAgMB8AgppPvv9K9+4+IPZDyd57BEl9c8k30rSnoPnhwABAiUFFFK\/sX42yVuTPOqQkmq\/k\/pHki8leVe\/I9gZAQIEVhdQSKtb9fDKU0lem+TSQzbTSupvi\/L6SJJP9LBZeyBAgMD5CCik89Hq87XfS\/LiJI84oqTuSfK2JLf0uX27IkCAwH8FFFLNM+FnSZ6V5OJDxmtPHL\/D7ec1gzcVgZEFFNLI6a2+98uS\/CTJU5ZPjDj4Trefr27plQQIbElAIW0JdoDDttvP200Rl5\/l9vMfJXn5ALPYIgECBQQUUoEQNzjC+5N8yO3nGxR1KAIEVhZQSCtT7ewL3X6+s9EbnMC0AgppWu8qq7n9vEqS5iDQkYBC6iiMwbfygyQvcvv54CnaPoEZBRTSjPg7sPTZbj9vf8j7zcXdf9ftgIMRCRBYQUAhrYDkJRsT2Lv9\/KmH3NnXntf3hSTv3thqDkSAwFACCmmouEputt1a3r4j6qID0\/09yQcXt6V\/usjUL0nywyKzGIPAVgQU0lZYHfQYAu37oa455A94\/7z4Wo7XDfyfentae\/vaka8ew8ZbCZQWUEil4y0x3B+SXH3gEl\/7\/dOdSZ48yITPXfyB8beXcwyyZdskML2AQpre3IrrC7TLXu1GiCccOER7Pt9ty+f3rX\/07b3zY8tC\/cD2lnBkAuMLKKTxM9zlCd67+CqOjyZ59AGEh5bP7mtPQe\/hp32ae1WSX\/SwGXsg0KuAQuo1GftaR+BTSd6R5JGHFFQrhFvXOegx3\/P5JE9K8ppjHsfbCZQXUEjlI97pAW9e3gix\/zz\/a5LHT6jyp+Xvj26YcE1LERhSQCENGZtNryHwniQfP\/Btu3cnuWqNY636lrcvPh197oinV6x6DK8jsDMCCmlnojboPoH2Fe+toPZ\/y+7vkjxjw0q\/SvL7xa3q7as+\/BAgcA4BheQU2XWBm5Kc2PeHue2W8p8necExYZ6d5JdJnpOkFZMfAgQUknOAwMoC303ysn1\/89TK6ftJXrHyEf73wluW39DbCskPAQIrCPiEtAKSl+ykwE+TPG9fObVbyU8ubt1e9eaEB5K8c\/l8vp0ENDSB8xVQSOcr5vW7KPDbxWN\/nr5v8FY2n0ly4xEYn0zy5iRP3EUsMxNYV0AhrSvnfbsqcFeSK\/cNf1+S9y0Lau+fb1\/c0fcYhbSrp4i51xVQSOvKeR+B5C9JHrcPov3O6f4klyS5I8nTIBEgsLqAQlrdyisJHCVw7fIZe+0JEQ8mad\/tNOUf30qGQAkBhVQiRkMQIEBgfAGFNH6GJiBAgEAJAYVUIkZDECBAYHwBhTR+hiYgQIBACQGFVCJGQxAgQGB8AYU0foYmIECAQAkBhVQiRkMQIEBgfAGFNH6GJiBAgEAJAYVUIkZDECBAYHwBhTR+hiYgQIBACQGFVCJGQxAgQGB8AYU0foYmIECAQAkBhVQiRkMQIEBgfAGFNH6GJiBAgEAJAYVUIkZDECBAYHwBhTR+hiYgQIBACQGFVCJGQxAgQGB8AYU0foYmIECAQAkBhVQiRkMQIEBgfAGFNH6GJiBAgEAJAYVUIkZDECBAYHwBhTR+hiYgQIBACQGFVCJGQxAgQGB8AYU0foYmIECAQAkBhVQiRkMQIEBgfAGFNH6GJiBAgEAJAYVUIkZDECBAYHwBhTR+hiYgQIBACQGFVCJGQxAgQGB8AYU0foYmIECAQAmB\/wBb8eOXRIU40QAAAABJRU5ErkJggg=="}
INFO - 2025-06-26 15:12:03 --> Canvas signature saved temporarily: temp_685d00d30f912.png
INFO - 2025-06-26 15:12:03 --> Signature by: vp_business_development_marketing
INFO - 2025-06-26 15:12:03 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 15:12:03 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 15:12:03 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 900
ERROR - 2025-06-26 15:12:03 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 900
ERROR - 2025-06-26 15:12:05 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:12:05 --> Config Class Initialized
INFO - 2025-06-26 15:12:05 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:12:05 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:12:05 --> Utf8 Class Initialized
INFO - 2025-06-26 15:12:05 --> URI Class Initialized
INFO - 2025-06-26 15:12:05 --> Router Class Initialized
INFO - 2025-06-26 15:12:05 --> Output Class Initialized
INFO - 2025-06-26 15:12:05 --> Security Class Initialized
DEBUG - 2025-06-26 15:12:05 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:12:05 --> Input Class Initialized
INFO - 2025-06-26 15:12:05 --> Language Class Initialized
INFO - 2025-06-26 15:12:05 --> Loader Class Initialized
INFO - 2025-06-26 15:12:05 --> Helper loaded: url_helper
INFO - 2025-06-26 15:12:05 --> Helper loaded: form_helper
INFO - 2025-06-26 15:12:05 --> Helper loaded: file_helper
INFO - 2025-06-26 15:12:05 --> Helper loaded: security_helper
INFO - 2025-06-26 15:12:05 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:12:05 --> Helper loaded: date_helper
INFO - 2025-06-26 15:12:05 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:12:05 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:12:05 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:12:05 --> Helper loaded: log_helper
INFO - 2025-06-26 15:12:05 --> Database Driver Class Initialized
INFO - 2025-06-26 15:12:05 --> Email Class Initialized
DEBUG - 2025-06-26 15:12:05 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:12:05 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:12:05 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:12:05 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:05 --> Cart Class Initialized
INFO - 2025-06-26 15:12:05 --> Upload Class Initialized
INFO - 2025-06-26 15:12:05 --> Model "M_App" initialized
INFO - 2025-06-26 15:12:05 --> Controller Class Initialized
INFO - 2025-06-26 15:12:05 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:12:05 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:05 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 15:12:05 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 15:12:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 15:12:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 15:12:05 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 15:12:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 15:12:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 15:12:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 15:12:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 15:12:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 15:12:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 15:12:05 --> Final output sent to browser
DEBUG - 2025-06-26 15:12:05 --> Total execution time: 0.0712
ERROR - 2025-06-26 15:12:10 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:12:10 --> Config Class Initialized
INFO - 2025-06-26 15:12:10 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:12:10 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:12:10 --> Utf8 Class Initialized
INFO - 2025-06-26 15:12:10 --> URI Class Initialized
INFO - 2025-06-26 15:12:10 --> Router Class Initialized
INFO - 2025-06-26 15:12:10 --> Output Class Initialized
INFO - 2025-06-26 15:12:10 --> Security Class Initialized
DEBUG - 2025-06-26 15:12:10 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:12:10 --> Input Class Initialized
INFO - 2025-06-26 15:12:10 --> Language Class Initialized
INFO - 2025-06-26 15:12:10 --> Loader Class Initialized
INFO - 2025-06-26 15:12:10 --> Helper loaded: url_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: form_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: file_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: security_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: date_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: log_helper
INFO - 2025-06-26 15:12:10 --> Database Driver Class Initialized
INFO - 2025-06-26 15:12:10 --> Email Class Initialized
DEBUG - 2025-06-26 15:12:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:12:10 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:12:10 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:12:10 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:10 --> Cart Class Initialized
INFO - 2025-06-26 15:12:10 --> Upload Class Initialized
INFO - 2025-06-26 15:12:10 --> Model "M_App" initialized
INFO - 2025-06-26 15:12:10 --> Controller Class Initialized
INFO - 2025-06-26 15:12:10 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:12:10 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:12:10 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:12:10 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:12:10 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:12:10 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:10 --> Final output sent to browser
DEBUG - 2025-06-26 15:12:10 --> Total execution time: 0.0323
ERROR - 2025-06-26 15:12:10 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:12:10 --> Config Class Initialized
INFO - 2025-06-26 15:12:10 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:12:10 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:12:10 --> Utf8 Class Initialized
INFO - 2025-06-26 15:12:10 --> URI Class Initialized
INFO - 2025-06-26 15:12:10 --> Router Class Initialized
INFO - 2025-06-26 15:12:10 --> Output Class Initialized
INFO - 2025-06-26 15:12:10 --> Security Class Initialized
DEBUG - 2025-06-26 15:12:10 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:12:10 --> Input Class Initialized
INFO - 2025-06-26 15:12:10 --> Language Class Initialized
INFO - 2025-06-26 15:12:10 --> Loader Class Initialized
INFO - 2025-06-26 15:12:10 --> Helper loaded: url_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: form_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: file_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: security_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: date_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: log_helper
INFO - 2025-06-26 15:12:10 --> Database Driver Class Initialized
INFO - 2025-06-26 15:12:10 --> Email Class Initialized
DEBUG - 2025-06-26 15:12:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:12:10 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:12:10 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:12:10 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:10 --> Cart Class Initialized
INFO - 2025-06-26 15:12:10 --> Upload Class Initialized
INFO - 2025-06-26 15:12:10 --> Model "M_App" initialized
INFO - 2025-06-26 15:12:10 --> Controller Class Initialized
INFO - 2025-06-26 15:12:10 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:12:10 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:12:10 --> Final output sent to browser
DEBUG - 2025-06-26 15:12:10 --> Total execution time: 0.0143
ERROR - 2025-06-26 15:12:10 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:12:10 --> Config Class Initialized
INFO - 2025-06-26 15:12:10 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:12:10 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:12:10 --> Utf8 Class Initialized
INFO - 2025-06-26 15:12:10 --> URI Class Initialized
INFO - 2025-06-26 15:12:10 --> Router Class Initialized
INFO - 2025-06-26 15:12:10 --> Output Class Initialized
INFO - 2025-06-26 15:12:10 --> Security Class Initialized
DEBUG - 2025-06-26 15:12:10 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:12:10 --> Input Class Initialized
INFO - 2025-06-26 15:12:10 --> Language Class Initialized
INFO - 2025-06-26 15:12:10 --> Loader Class Initialized
INFO - 2025-06-26 15:12:10 --> Helper loaded: url_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: form_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: file_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: security_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: date_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:12:10 --> Helper loaded: log_helper
INFO - 2025-06-26 15:12:10 --> Database Driver Class Initialized
INFO - 2025-06-26 15:12:10 --> Email Class Initialized
DEBUG - 2025-06-26 15:12:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:12:10 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:12:10 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:12:10 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:10 --> Cart Class Initialized
INFO - 2025-06-26 15:12:10 --> Upload Class Initialized
INFO - 2025-06-26 15:12:10 --> Model "M_App" initialized
INFO - 2025-06-26 15:12:10 --> Controller Class Initialized
INFO - 2025-06-26 15:12:10 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:12:10 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:12:10 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:12:10 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:12:10 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:12:10 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:10 --> Final output sent to browser
DEBUG - 2025-06-26 15:12:10 --> Total execution time: 0.0367
ERROR - 2025-06-26 15:12:14 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:12:14 --> Config Class Initialized
INFO - 2025-06-26 15:12:14 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:12:14 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:12:14 --> Utf8 Class Initialized
INFO - 2025-06-26 15:12:14 --> URI Class Initialized
INFO - 2025-06-26 15:12:14 --> Router Class Initialized
INFO - 2025-06-26 15:12:14 --> Output Class Initialized
INFO - 2025-06-26 15:12:14 --> Security Class Initialized
DEBUG - 2025-06-26 15:12:14 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:12:14 --> Input Class Initialized
INFO - 2025-06-26 15:12:14 --> Language Class Initialized
INFO - 2025-06-26 15:12:14 --> Loader Class Initialized
INFO - 2025-06-26 15:12:14 --> Helper loaded: url_helper
INFO - 2025-06-26 15:12:14 --> Helper loaded: form_helper
INFO - 2025-06-26 15:12:14 --> Helper loaded: file_helper
INFO - 2025-06-26 15:12:14 --> Helper loaded: security_helper
INFO - 2025-06-26 15:12:14 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:12:14 --> Helper loaded: date_helper
INFO - 2025-06-26 15:12:14 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:12:14 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:12:14 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:12:14 --> Helper loaded: log_helper
INFO - 2025-06-26 15:12:14 --> Database Driver Class Initialized
INFO - 2025-06-26 15:12:14 --> Email Class Initialized
DEBUG - 2025-06-26 15:12:14 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:12:14 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:12:14 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:12:14 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:14 --> Cart Class Initialized
INFO - 2025-06-26 15:12:14 --> Upload Class Initialized
INFO - 2025-06-26 15:12:14 --> Model "M_App" initialized
INFO - 2025-06-26 15:12:14 --> Controller Class Initialized
INFO - 2025-06-26 15:12:14 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:12:14 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:12:14 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:12:14 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:12:14 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:12:14 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:14 --> Final output sent to browser
DEBUG - 2025-06-26 15:12:14 --> Total execution time: 0.0456
ERROR - 2025-06-26 15:12:19 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:12:19 --> Config Class Initialized
INFO - 2025-06-26 15:12:19 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:12:19 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:12:19 --> Utf8 Class Initialized
INFO - 2025-06-26 15:12:19 --> URI Class Initialized
INFO - 2025-06-26 15:12:19 --> Router Class Initialized
INFO - 2025-06-26 15:12:19 --> Output Class Initialized
INFO - 2025-06-26 15:12:19 --> Security Class Initialized
DEBUG - 2025-06-26 15:12:19 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:12:19 --> Input Class Initialized
INFO - 2025-06-26 15:12:19 --> Language Class Initialized
INFO - 2025-06-26 15:12:19 --> Loader Class Initialized
INFO - 2025-06-26 15:12:19 --> Helper loaded: url_helper
INFO - 2025-06-26 15:12:19 --> Helper loaded: form_helper
INFO - 2025-06-26 15:12:19 --> Helper loaded: file_helper
INFO - 2025-06-26 15:12:19 --> Helper loaded: security_helper
INFO - 2025-06-26 15:12:19 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:12:19 --> Helper loaded: date_helper
INFO - 2025-06-26 15:12:19 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:12:19 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:12:19 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:12:19 --> Helper loaded: log_helper
INFO - 2025-06-26 15:12:19 --> Database Driver Class Initialized
INFO - 2025-06-26 15:12:19 --> Email Class Initialized
DEBUG - 2025-06-26 15:12:19 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:12:19 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:12:19 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:12:19 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:19 --> Cart Class Initialized
INFO - 2025-06-26 15:12:19 --> Upload Class Initialized
INFO - 2025-06-26 15:12:19 --> Model "M_App" initialized
INFO - 2025-06-26 15:12:19 --> Controller Class Initialized
INFO - 2025-06-26 15:12:19 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:12:19 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:12:19 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:12:19 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:12:19 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:12:19 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:12:19 --> Submit signature started with data: {"id_pengajuan_ttd":"bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09","signature_type":"vp_business_development_marketing","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAELhJREFUeF7tnUvLJ0cVh3\/JTC5GRxME4wWCxIVEZbyhIWQhupKAiLjR+AEUl4KIO3cigkvRD2AiiIoIwZVxoyGKtyEaXBgkoDELTfAymsSoc2b+RWp6+l6nq6q7nheGGebtqnPqOafr11VdVX2d+IEABCAAAQhUQOC6CnzABQhAAAIQgIAQJJIAAhCAAASqIIAgVREGnIAABCAAAQSJHIAABCAAgSoIIEhVhAEnIAABCEAAQSIHIAABCECgCgIIUhVhwAkIQAACEECQyAEIQAACEKiCAIJURRhwAgIQgAAEECRyAAIQgAAEqiCAIFURBpyAAAQgAAEEiRyAAAQgAIEqCCBIVYQBJyAAAQhAAEEiByAAAQhAoAoCCFIVYcAJCEAAAhBAkMgBCEAAAhCoggCCVEUYcAICEIAABBCkfDnwX0n252w+k1iCAAQgsB8CCFKeWP2vx4z9HwKVhz9WIACBHRBAkPIEyYQnsA7i1GUf\/t\/+\/puk2\/K4hhUIQAACdRBAkPLGIRampZYRrKXEuB4CENgVAQSpbLj+I+n6aPTU9Sae6puKFYJVNpZYhwAEEglMdXKJ1VN8BYG\/SnrVSaTi+JjgmHiFn2ckvTISs6lYxoJ1UdK5Fb5RBAIQgMBmBKY6sc0MU\/FsAs9JuqEziuqKU19lKYL1oqQbZ3vIhRCAAAQcCCBIDhAzVtE3xWfvpc6s8OFPkm5fOcIymyaS\/EAAAhBwI4AguaHMXpGNYuIpPHNgrTj1Of+IpPdENubkSpgWND++LOnz2algEAIQ2C2BOZ3MbhvXkONdccqxx+mLkj6bIFg\/k3RPQzGiqRCAwAQBBOl4KdJdWm7i9IKkmwo01ezGqwin8i1eePG0pNcX8BmTEIBAIQJTHUQhtzDrRKBPnLrTfE6mVlXz\/On9V8jDqXyMBetZSa9eZZVCEIBAlQSmOoAqncapxQQelvS+zmkRNQnTUIP+LumWlQsvEKzFaZK9wJOSXhM9lMx9MIkdjR9SbOr6CUl3ZW8JBl0IIEguGHdVSfcYoz0I0xDgv0i6FcHaJP++IulTp8OA50y77rEvGTpj0oDa7xC4TVJruNI9JlFmRIc1dyRhalGwbHRhy\/aDWEyNLnLc630dfOjcw9+Wd7Z94WuXzmz8zEZ3ly2YOT9jOtibCQKXGFDvgCS6Q\/ECBFoQJk\/Bsk5nat9XjaOLOWIRVmfagpI7CuRirSZrFrgLp+0ZtbJb5BeCtAjXoS9uWZjiwNrJGPbNqvjeyHGfzBGMHKOLQyd5JY17XNKdhUZwVX\/yJseNVkkO4MZMAkGYbFrlKKcx\/O7UAcx5F9KHaUgshu4f7quZycZlLgTWClyO\/YqLGsiNswhXMxcPfbOpNgCpo5l4hZb9+\/eS3ryykfYC3O4n+zPnrMGVZigGgWQCQ18ZKC5QCFJybA9bgSVniY7VRjNv6px2viRP49GM\/dtuvhybgsPIsgSzwyYhDctCoBqBWnKjZyGDkWoI2CkL9i7Fq4OtaTTjDRkx8iZKfSUJFBMoBKlk2Ou3HTran0i6t8fdvY5mvMizEMSLJPXUTCCbQCFINadBed\/saJ81CxvidzPWadvu+bXvZspTuNaD+DBbrxFkje3EJwj0EdhMoBAkEs4ImPDY9Jz9DOVEqXczNUXIbsSwBwkhqiky+FKSgJtAIUglw7it7aGlylNWQzlLsvDV2DA11Wq+2Jl6rziBMz4PSvrEFEh+D4FGCawWqFY7mBbyZEqQ+oRnjEupVXclY\/UNSfdHDvxD0rmSDmEbAjskMFugEKQdRreQy62NkuIFC\/bOKExpFsKPWQgchsCQQL2IIB0mxlka0sIoKRYiz0\/CZwkQRiCwMwIXJb0sTIcjSDuLXmF3jzxKYgl34eTCfHME4nvO3svejyA1lwPJDT7aKAkhSk4JKoDAIgLxdpKrVqsiSIs4crGko4yS2EtEOkMgP4H4AfAa\/UGQ8gfkCBb3PEpiL9ERMpA27I1AfN8NvptFkPYW1jr83eMoKd5LZBQfYC9RHcmEF4cnMPusRwTp8LmwWQP3MkpiL9FmKUDFEBglEE+Lz1qxiiCRUWsJ7GGUxF6itdGlHATSCMweFcVmEKQ06K2XrnWUxF6i1jOT9pciEI+KFm8oR5BKhe0YdkPHb8s4c3wEb4zarySdjw6H5fDTY+QYrdgPgfiU\/+vXuI0graFGmZhAyc+dd0XI\/EKIyE8I5CUQz0jYaro1n6y57DGClDdwR7WWc+puSIQuSHrHUQHTLghUSiB5VMQ7pEoju2O3wh6DWStpVrQTEVoBjSIQ2JBAPCpym7JnhLRhxDaq+ruSPiQpzNGmxNCebqx8\/HcYOcdTcd1\/z7EZ6gzTaLlG5CWnEOOQPyfp5o1ygGohUIrAU5JeezLuPj0+p2Mp1fBW7b5N0qPRCbjE6CXB3GNOIEx7jBo+9xGIR0V\/lvQ6b0x0dt5E59X3pKQ3RO\/wxuIQz9H+UdId80wUucqE9L0LFxYceTru39HqQ\/enySIRxmiLBOyhKnw9etM8RpC2Sa+l02pBdP4l6W5Jj23jVpZaw1PU2GqbI4vQ2JPls5JuyxIFjEDAh8DoYag+Jl6qBUFaR3TptFoQHAvu9yV9ZJ3Z3ZTqO8WhNRHqBusZSbdKQpR2k8ZNO\/pC9JXkrRYrXQMYQRrOuaNOq+W6y8JScLMX55n9f6tLtIMobTrtkSvA2DksgayjopgigiTZPL\/Nj06xONK02pZ3UusjoSm23c9f\/EDSfVOF+D0EMhCY9YmILf2Y6oS3tF2q7iEBam1azZP\/kAiF0dFPT+\/GPG3uva6HJH0wehBafO7X3gHgf1UEVh2G6t2CFgRpTIBsQxd7RdZl1dyRUC37gta1Mk+p+EBKy9d7Jf0ij2msNE5g8ScituR1REFCgLbLmLki1PUg59FC27V++5pNhN55MmNPrF+X9OntzWKhUQJVjIpi9kcQJARo27vJ5pXtVIiUhQnhKYxpqXmx+qqkT0ancfxS0rvmFeUqCEwSSPpExGTtCRfsUZAQoISAzyhqn\/p+ec8ij9TVcXv4oN8MPFkvMRH6cTStbEtx33\/6v6yOYOwwBFwPQ\/WmsgdBQoC8o351fbYJ9y0DAmTJe8bRPO+T1sOM7wPjaCPXi6d9TVbrHyaq\/tGl339hvXlK7pxAvJTbHmzCyQtVNatGQUKAtk0RO5j1e5kEqNuScAQJ+3DWx9gWPHxL0i2nKmyjLYK0nufRSz4g6eOnRlZ\/39UgSAjQ9reEzRlbrLvxtgT98On0iO29uGKhuhepuRqOHQhkJNB992vHkoWHmIxuLDNVQpAQoGUxWnP1mADZC\/J3r6nUsUx4qVr9E5tjm6kKAlsSsGk4m17ve+hc9TnxLZ0dqjuHICFA20e2byWcWbUO\/5+Szm3vwmIL8VlZOfJwsYMUgEDFBMb6Ve93v9kwbNURxC\/QQmMMEhtRfUI7thLO2J\/1MbN5LT88rRozQ1vl4uaNwAAEMhB4QtIbC737zdC8KyY8O4F4bXt4OkeAfEL589OGyb7h+G6fhiI0YfWd26eQfbBTCwSKEuibeg+bzD1XvxZtZGw8VZBsBcfHOsJGp5Ie3pIr4dK9X1dDECU2z67jR6n9Exh792vL+u\/cfxPHW7BWkPpGQ7t5cVZpUGtaCVcKESvwSpHHbgkCY\/d8k7NLSwTpKUm3R6Mhe6J9eovvqpfIjAI2x5Lxt5LsI4At\/iBKLUa9jTaPLT6y\/uCGNjAMt3KOIHUXKGT7euABgvPrS5sY3xqdSWZN6nsPVOtKuFIhQJRKkceuJ4Gxpdh7WnzkyWS0riFBCjvqQ2EbDX1T0v3ZPKvb0ByhGWqBsSQZp+MbfyxszoPTdI1cAYFtCRxyKfa2yK6uve9pfawj7f4uvIi2zsOm7x6U9LmcDXC2lSo0wR0TnN9Ieruzf61VFz8YIUqtRb\/+9jaxFDtnGJYIUk6\/zJaJnfk39Hcuf4Lomj2EJhf1q+2EGDws6QNlXMAqBC4TaG4pds64b\/HU+aXTYX62ACJs0Oyzk2o7VbAQmpyZlm4rHo03\/\/I3HSc1zCTQ\/FLsmZxcLksVBRcnqAQCMwmExQ4srJkJjMsWE2Ap9mJkfgUQJD+W1JSHACvw8nBuxcrYSjiWYmfOAgQpM3DMuRBAlFwwNlvJ0FmbrH4tnBIIUuEAYH41AT5hsRpdcwWHNqQy9VtZKiBIlQUEdxYRYK\/SIlzNXPyIpLsHNqHbFN1NzZDYWUMRpJ0FDHevIWCbEUMHQz63myAsxz5A7LmBDxBEmnCZQFgWTk63kRAXJd08MAqyh5TqP9fdRpiWtZKbdxkvrq6bQBAlO+HBOit+jkWAUdCx4nlNaxCkgwe4webxXaXjBN0eLGwTdN+JMo9Kuuc4TaUlRgBBIg+OSIANtPuNavdba2E6liXZ+43pbM8RpNmouHBnBNirtI+AXTh9+6tvFMRHP\/cRQzcvESQ3lFRUIYF4A6RN5dHB1ROk7uZUiw8nI9QTnyKeIEhFsGM0MwGEKTPwAXN9ImR7yW6swz28KE0AQSodAeznJIAw5aR9xVb3nRAfqMwfg91YRJB2EyocdSSAMDnC7Kmq76gejunZlvkhakeQDhFGGrGSAMK0ElxPsedP3z+L+xTe2\/nxbaImBKmJMNPICQJdYbLLrTO1c8\/YYDsMb2ijKotHuOVWEUCQVmGj0EEJ9H2WoNtUryOKQj329+Onpc81Yx3apBrE+zFJ52tuAL7VTwBBqj9GeFiWgJ2LFp8WsPaeWSJksVjZ+5hSp1MPCXQYPZbyq2xGYH0zAmtvrs0comIINEogfLnUmj91X8bHI5lYev90pzDN3hlvI9QHgS6BqcSHGAQgUJ6ATZedjYRq7L4NYtXndTzyMtGxd0APSfpo5+K+pdqcoF0+Dw7vAYJ0+BDTwIMTsHc3d80UK08U3+kRMs\/6qatBAghSg0GnyRDoEPi2pPtO03K2Qi70C339w9jvAAuBJAIIUhI+CkMAAhCAgBcBBMmLJPVAAAIQgEASAQQpCR+FIQABCEDAiwCC5EWSeiAAAQhAIIkAgpSEj8IQgAAEIOBFAEHyIkk9EIAABCCQRABBSsJHYQhAAAIQ8CKAIHmRpB4IQAACEEgigCAl4aMwBCAAAQh4EUCQvEhSDwQgAAEIJBFAkJLwURgCEIAABLwIIEheJKkHAhCAAASSCCBISfgoDAEIQAACXgQQJC+S1AMBCEAAAkkEEKQkfBSGAAQgAAEvAgiSF0nqgQAEIACBJAIIUhI+CkMAAhCAgBcBBMmLJPVAAAIQgEASAQQpCR+FIQABCEDAiwCC5EWSeiAAAQhAIIkAgpSEj8IQgAAEIOBFAEHyIkk9EIAABCCQRABBSsJHYQhAAAIQ8CKAIHmRpB4IQAACEEgigCAl4aMwBCAAAQh4EUCQvEhSDwQgAAEIJBFAkJLwURgCEIAABLwIIEheJKkHAhCAAASSCCBISfgoDAEIQAACXgQQJC+S1AMBCEAAAkkEEKQkfBSGAAQgAAEvAgiSF0nqgQAEIACBJAIIUhI+CkMAAhCAgBcBBMmLJPVAAAIQgEASAQQpCR+FIQABCEDAiwCC5EWSeiAAAQhAIIkAgpSEj8IQgAAEIOBFAEHyIkk9EIAABCCQRABBSsJHYQhAAAIQ8CKAIHmRpB4IQAACEEgigCAl4aMwBCAAAQh4EUCQvEhSDwQgAAEIJBH4P9o42a+KzgowAAAAAElFTkSuQmCC"}
INFO - 2025-06-26 15:12:19 --> Canvas signature saved temporarily: temp_685d00e355b0b.png
INFO - 2025-06-26 15:12:19 --> Signature by: vp_business_development_marketing
INFO - 2025-06-26 15:12:19 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 15:12:19 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 15:12:19 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 900
ERROR - 2025-06-26 15:12:19 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 900
ERROR - 2025-06-26 15:14:37 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:14:37 --> Config Class Initialized
INFO - 2025-06-26 15:14:37 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:14:37 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:14:37 --> Utf8 Class Initialized
INFO - 2025-06-26 15:14:37 --> URI Class Initialized
INFO - 2025-06-26 15:14:37 --> Router Class Initialized
INFO - 2025-06-26 15:14:37 --> Output Class Initialized
INFO - 2025-06-26 15:14:37 --> Security Class Initialized
DEBUG - 2025-06-26 15:14:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:14:37 --> Input Class Initialized
INFO - 2025-06-26 15:14:37 --> Language Class Initialized
INFO - 2025-06-26 15:14:37 --> Loader Class Initialized
INFO - 2025-06-26 15:14:37 --> Helper loaded: url_helper
INFO - 2025-06-26 15:14:37 --> Helper loaded: form_helper
INFO - 2025-06-26 15:14:37 --> Helper loaded: file_helper
INFO - 2025-06-26 15:14:37 --> Helper loaded: security_helper
INFO - 2025-06-26 15:14:37 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:14:37 --> Helper loaded: date_helper
INFO - 2025-06-26 15:14:37 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:14:37 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:14:37 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:14:37 --> Helper loaded: log_helper
INFO - 2025-06-26 15:14:37 --> Database Driver Class Initialized
INFO - 2025-06-26 15:14:37 --> Email Class Initialized
DEBUG - 2025-06-26 15:14:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:14:37 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:14:37 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:14:37 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:37 --> Cart Class Initialized
INFO - 2025-06-26 15:14:37 --> Upload Class Initialized
INFO - 2025-06-26 15:14:37 --> Model "M_App" initialized
INFO - 2025-06-26 15:14:37 --> Controller Class Initialized
INFO - 2025-06-26 15:14:37 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:14:37 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:37 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 15:14:37 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 15:14:37 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 15:14:37 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 15:14:37 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 15:14:37 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 15:14:37 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 15:14:37 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 15:14:37 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 15:14:37 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 15:14:37 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 15:14:37 --> Final output sent to browser
DEBUG - 2025-06-26 15:14:37 --> Total execution time: 0.0422
ERROR - 2025-06-26 15:14:42 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:14:42 --> Config Class Initialized
INFO - 2025-06-26 15:14:42 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:14:42 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:14:42 --> Utf8 Class Initialized
INFO - 2025-06-26 15:14:42 --> URI Class Initialized
INFO - 2025-06-26 15:14:42 --> Router Class Initialized
INFO - 2025-06-26 15:14:42 --> Output Class Initialized
INFO - 2025-06-26 15:14:42 --> Security Class Initialized
DEBUG - 2025-06-26 15:14:42 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:14:42 --> Input Class Initialized
INFO - 2025-06-26 15:14:42 --> Language Class Initialized
INFO - 2025-06-26 15:14:42 --> Loader Class Initialized
INFO - 2025-06-26 15:14:42 --> Helper loaded: url_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: form_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: file_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: security_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: date_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: log_helper
INFO - 2025-06-26 15:14:42 --> Database Driver Class Initialized
INFO - 2025-06-26 15:14:42 --> Email Class Initialized
DEBUG - 2025-06-26 15:14:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:14:42 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:14:42 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:14:42 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:42 --> Cart Class Initialized
INFO - 2025-06-26 15:14:42 --> Upload Class Initialized
INFO - 2025-06-26 15:14:42 --> Model "M_App" initialized
INFO - 2025-06-26 15:14:42 --> Controller Class Initialized
INFO - 2025-06-26 15:14:42 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:14:42 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:14:42 --> Final output sent to browser
DEBUG - 2025-06-26 15:14:42 --> Total execution time: 0.0160
ERROR - 2025-06-26 15:14:42 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:14:42 --> Config Class Initialized
INFO - 2025-06-26 15:14:42 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:14:42 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:14:42 --> Utf8 Class Initialized
INFO - 2025-06-26 15:14:42 --> URI Class Initialized
INFO - 2025-06-26 15:14:42 --> Router Class Initialized
INFO - 2025-06-26 15:14:42 --> Output Class Initialized
INFO - 2025-06-26 15:14:42 --> Security Class Initialized
DEBUG - 2025-06-26 15:14:42 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:14:42 --> Input Class Initialized
INFO - 2025-06-26 15:14:42 --> Language Class Initialized
INFO - 2025-06-26 15:14:42 --> Loader Class Initialized
INFO - 2025-06-26 15:14:42 --> Helper loaded: url_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: form_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: file_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: security_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: date_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: log_helper
INFO - 2025-06-26 15:14:42 --> Database Driver Class Initialized
INFO - 2025-06-26 15:14:42 --> Email Class Initialized
DEBUG - 2025-06-26 15:14:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:14:42 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:14:42 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:14:42 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:42 --> Cart Class Initialized
INFO - 2025-06-26 15:14:42 --> Upload Class Initialized
INFO - 2025-06-26 15:14:42 --> Model "M_App" initialized
INFO - 2025-06-26 15:14:42 --> Controller Class Initialized
INFO - 2025-06-26 15:14:42 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:14:42 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:14:42 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:14:42 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:14:42 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:14:42 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:42 --> Final output sent to browser
DEBUG - 2025-06-26 15:14:42 --> Total execution time: 0.0308
ERROR - 2025-06-26 15:14:42 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:14:42 --> Config Class Initialized
INFO - 2025-06-26 15:14:42 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:14:42 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:14:42 --> Utf8 Class Initialized
INFO - 2025-06-26 15:14:42 --> URI Class Initialized
INFO - 2025-06-26 15:14:42 --> Router Class Initialized
INFO - 2025-06-26 15:14:42 --> Output Class Initialized
INFO - 2025-06-26 15:14:42 --> Security Class Initialized
DEBUG - 2025-06-26 15:14:42 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:14:42 --> Input Class Initialized
INFO - 2025-06-26 15:14:42 --> Language Class Initialized
INFO - 2025-06-26 15:14:42 --> Loader Class Initialized
INFO - 2025-06-26 15:14:42 --> Helper loaded: url_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: form_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: file_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: security_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: date_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:14:42 --> Helper loaded: log_helper
INFO - 2025-06-26 15:14:42 --> Database Driver Class Initialized
INFO - 2025-06-26 15:14:42 --> Email Class Initialized
DEBUG - 2025-06-26 15:14:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:14:42 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:14:42 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:14:42 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:42 --> Cart Class Initialized
INFO - 2025-06-26 15:14:42 --> Upload Class Initialized
INFO - 2025-06-26 15:14:42 --> Model "M_App" initialized
INFO - 2025-06-26 15:14:42 --> Controller Class Initialized
INFO - 2025-06-26 15:14:42 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:14:42 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:14:42 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:14:42 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:14:42 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:14:42 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:42 --> Final output sent to browser
DEBUG - 2025-06-26 15:14:42 --> Total execution time: 0.0351
ERROR - 2025-06-26 15:14:44 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:14:44 --> Config Class Initialized
INFO - 2025-06-26 15:14:44 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:14:44 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:14:44 --> Utf8 Class Initialized
INFO - 2025-06-26 15:14:44 --> URI Class Initialized
INFO - 2025-06-26 15:14:44 --> Router Class Initialized
INFO - 2025-06-26 15:14:44 --> Output Class Initialized
INFO - 2025-06-26 15:14:44 --> Security Class Initialized
DEBUG - 2025-06-26 15:14:44 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:14:44 --> Input Class Initialized
INFO - 2025-06-26 15:14:44 --> Language Class Initialized
INFO - 2025-06-26 15:14:44 --> Loader Class Initialized
INFO - 2025-06-26 15:14:44 --> Helper loaded: url_helper
INFO - 2025-06-26 15:14:44 --> Helper loaded: form_helper
INFO - 2025-06-26 15:14:44 --> Helper loaded: file_helper
INFO - 2025-06-26 15:14:44 --> Helper loaded: security_helper
INFO - 2025-06-26 15:14:44 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:14:44 --> Helper loaded: date_helper
INFO - 2025-06-26 15:14:44 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:14:44 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:14:44 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:14:44 --> Helper loaded: log_helper
INFO - 2025-06-26 15:14:44 --> Database Driver Class Initialized
INFO - 2025-06-26 15:14:44 --> Email Class Initialized
DEBUG - 2025-06-26 15:14:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:14:44 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:14:44 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:14:44 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:44 --> Cart Class Initialized
INFO - 2025-06-26 15:14:44 --> Upload Class Initialized
INFO - 2025-06-26 15:14:44 --> Model "M_App" initialized
INFO - 2025-06-26 15:14:44 --> Controller Class Initialized
INFO - 2025-06-26 15:14:44 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:14:44 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:14:44 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:14:44 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:14:44 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:14:44 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:44 --> Final output sent to browser
DEBUG - 2025-06-26 15:14:44 --> Total execution time: 0.0473
ERROR - 2025-06-26 15:14:49 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:14:49 --> Config Class Initialized
INFO - 2025-06-26 15:14:49 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:14:49 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:14:49 --> Utf8 Class Initialized
INFO - 2025-06-26 15:14:49 --> URI Class Initialized
INFO - 2025-06-26 15:14:49 --> Router Class Initialized
INFO - 2025-06-26 15:14:49 --> Output Class Initialized
INFO - 2025-06-26 15:14:49 --> Security Class Initialized
DEBUG - 2025-06-26 15:14:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:14:49 --> Input Class Initialized
INFO - 2025-06-26 15:14:49 --> Language Class Initialized
INFO - 2025-06-26 15:14:49 --> Loader Class Initialized
INFO - 2025-06-26 15:14:49 --> Helper loaded: url_helper
INFO - 2025-06-26 15:14:49 --> Helper loaded: form_helper
INFO - 2025-06-26 15:14:49 --> Helper loaded: file_helper
INFO - 2025-06-26 15:14:49 --> Helper loaded: security_helper
INFO - 2025-06-26 15:14:49 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:14:49 --> Helper loaded: date_helper
INFO - 2025-06-26 15:14:49 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:14:49 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:14:49 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:14:49 --> Helper loaded: log_helper
INFO - 2025-06-26 15:14:49 --> Database Driver Class Initialized
INFO - 2025-06-26 15:14:49 --> Email Class Initialized
DEBUG - 2025-06-26 15:14:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:14:49 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:14:49 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:14:49 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:49 --> Cart Class Initialized
INFO - 2025-06-26 15:14:49 --> Upload Class Initialized
INFO - 2025-06-26 15:14:49 --> Model "M_App" initialized
INFO - 2025-06-26 15:14:49 --> Controller Class Initialized
INFO - 2025-06-26 15:14:49 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:14:49 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:14:49 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:14:49 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:14:49 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:14:49 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:49 --> Submit signature started with data: {"id_pengajuan_ttd":"bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09","signature_type":"vp_business_development_marketing","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAADotJREFUeF7tnQuofUUVhz\/f+SzL0iLtKZVFmFFaaCn0TkxKsMiMhEpRM7EM0ghJiV6YpWgGRmagQVJipRVoGaVFFlEa2Usz0rQUy8zMai+cHYfjuf97zrn7nDOPb8Pl\/sU9M2t9a83+3Zk9e2YzvCQgAQlIQAIZENgsAxs0QQISkIAEJICCZBJIQAISkEAWBBSkLMKgERKQgAQkoCCZAxKQgAQkkAUBBSmLMGiEBCQgAQkoSOaABCQgAQlkQUBByiIMGiEBCUhAAgqSOSABCUhAAlkQUJCyCINGSEACEpCAgmQOSEACEpBAFgQUpCzCoBESkIAEJKAgmQMSkIAEJJAFAQUpizBohAQkIAEJKEjmgAQkIAEJZEFAQcoiDBohAQlIQAIKkjkgAQlIQAJZEFCQsgiDRkhAAhKQgIJkDkhAAhKQQBYEFKQswqAREpCABCSgIJkDEpCABCSQBQEFKYswaIQEJCABCShI5oAEJCABCWRBQEHKIgwaIQEJSEACCpI5IAEJSEACWRBQkLIIg0ZIQAISkICCZA5IQAISkEAWBBSkLMKgERKQgAQkoCCZAxKQgAQkkAUBBSmLMGiEBCQgAQkoSOaABCQgAQlkQUBByiIMGiEBCUhAAgqSOSABCUhAAlkQUJCyCINGSEACEpCAgmQOSEACEpBAFgQUpCzCoBESkIAEJKAgmQMSkIAEJJAFAQUpizBohAQkIAEJKEjmgAQkIAEJZEFAQcoiDBohAQlIQAIKkjkgAQlIQAJZEFCQsgiDRkhAAhKQgIJkDkhAAhKQQBYEFKQswqAREpCABCSgIJkDEpCABCSQBQEFKYswaIQEJCABCShI5oAEJCABCWRBQEHKIgwaIQEJSEACCpI5IAEJSEACWRBQkLIIg0ZIQAISkICCZA5IQAISkEAWBBSkLMKgERKQgAQkoCCZAxKQgAQkkAUBBSmLMGiEBCQgAQkoSOaABCQgAQlkQUBByiIMGiEBCUhAAgqSOSABCUhAAlkQUJCyCINGSEACEpCAgrSaHPjvlM2O3xf\/fT9wG3AZ8O4p6\/E2CUhAAtkTUJBWE6JJQrOIWExq59\/APcB1wMGrcd9WJSABCTycwCIegnJeHoEjgBOBPYHtgM3Hmh4ivuOi9h\/gH8BNwJnARctzN7uWtupGqvukn3Ozs06DJFAYgSEeWIW5rLljBC4H9gV2ArYExnNiozkyKmgPAn8BvgC8t7BIjIpPL0Lx+\/r0cxpwa2E+aa4EsiKw0YdNVs5ozEoIfLJ7IB8C7AZsM4CgjQpYTC\/eDnwcOGuJ3q0nPr0Ixe8HlmiXTUmgagIKUtXhzdq5TwNv7IRm57GpxllzclTAQhxilHIKcPGU3is+U4LyNgksmsCsnX\/R9li\/BNYicAnwijS1OJq3s+ZwL2BRLv4dv38JfG9k+s2Rj3kogRUQmLUzr8BEm5TAXAS+BhzQTfftMGEacZYKR0dgseT+BuDlwF9nqcR7JSCB9QkoSOsz8o7yCLwJOAl4XhKOK4Cz0whorXc+MULaG9h2TMBm6SOj4hX\/vg\/4KbB\/eQi1WALLJzBLZ1u+dbYogekJxCrBeC\/1OmB74FrgQ8A3p69i6jsfDXwL2Cst5OgLztqfxgXsXuAa4LVTW+KNEqiIwKwdqCLXdaUSAkd3S8mPT+LwR+BC4P2Z+fb89L3WU4CtR2ybtf+NC1h84ByCe3hm\/mqOBOYiMGuHmKsRC0lgYAJP60ZBH0uLHOLbqe8Ap3Yjix8N3M6qqovVh2cAu6dvw4YYgcUHzXel1Ych4F4SyI6AgpRdSDRoEwTeB7yjGwU9FfgtcH73zucjEuOEbveMk4HHDiBg8fFyTHt+Xa4SWDYBBWnZxG1vVgIv6B6ypwMv7UZB8aHslcB7gN\/NWpH3\/59AjC7f0r1ze0z3nm2LdaYQY5pQkTJ5lkJAQVoKZhuZg8CHu1HQkd0o6AlpqXUsWDhvjnosMjuB13QrFL+axGrSM0KRmp2pJaYgoCBNAclblkYgPnz9ALBft9ddrDiLh2K874iX916rJaBIrZZ\/E60rSE2EOXsnfwjECrRYTv2TtGAhdmbwypuAIpV3fIqzTkEqLmTVGRybp8bL+N+kYzSqc7AxhxSpxgI+pLsK0pA0rWsWAud0O3kfk6bj4hiHWDXnVScBRarOuA7ulYI0OFIrnILAzcAe3ZY63077wk1RxFsqI6BIVRbQIdxRkIagaB3TEogFCx\/sdlL4VzpDKQTJSwI9AUWq8VxQkBpPgCW6H7tkPyvtpvDCJbZrU2UTUKTKjt9M1itIM+Hy5jkIHAWcm8rFO6ML5qjDIhIYJaBIVZoPClKlgc3ErVjOHTst3Jg2P83ELM2okIAiVUFQFaQKgpihCy8DLks7W5+WjoHI0ExNqpyAIlVYgBWkwgJWgLlxTlAI0i3AkwqwVxPbIqBIZRxvBSnj4BRmWuzAfT2wY3pndFxh9mtuuwSmEanN28WzPM8VpOWxrrmlLwGHAXd0YrRrzY7qWzMEJolUbCqrMC0wBRSkBcJtqOq7ge3GTkNtyH1dbYBAHHDYPy8VpgUFXEFaENjGqg1B2mHscLjGEOhuIwQUpgUGWkFaINyGqv41EMeKm08NBb1xV+OwyP5wwxgxvR74SuNMNuy+D5ANI7SCRCA6ZezY\/XSJSKAhAvePTFVHH4iDJONIea85CChIc0CzyEQCjpJMjJYJ\/C1NW\/cMrgYOahnIPL4rSPNQs8xaBOIvxJjK2EpEEmiUQKw03WXE9\/hDbc9GWczstoI0MzILbIJAP33xoAsczJPGCdw0Nn19ZzqIsnEsm3ZfQTI9hibwTuC8VOmFwFuHbsD6JFAQgauAA0fs\/Xv6eLwgF5ZnqoK0PNattfRPYBsgloTv3Jrz+iuBMQJnAcePrESNM8Gif3iNEFCQTIdFErgOiLOP4t3STkD8deglgZYJHApcOiJMTm8rSC33h6X7Hh\/M3pM6YBxHse\/SLbBBCeRJwI9sx+LiCCnPRK3Rqpi6eyQQCx8eUaOD+iSBOQkoTAmcgjRnBllsLgKfB45MJY8GPjNXLRaSQJ0EmhcmBanOxM7dq37bFefPc4+U9q2CQLxzjau553NzDq8iu2xzIgFFycSQwGQCCpKZIYEVELgAeFtqd3fg1hXYYJMSyIlAL0ZNHnHhCCmnVGzXlr4TXgO8pF0Met4wgf67vUAQG7S+q0UWClKLUc\/T537bIb9kzzM+WrU4Av1ihiZHRaNYFaTFJZk1z06g3\/+r+Y45OzpLFEjgZmCPZPctwJMK9GFQkxWkQXFa2QAEju12Sz471XNctyHlOQPUaRUSyI2Ao6IJEVGQcktT7ekJ9B3W7fvNiZoIfCrtaRc++ZH4WGQVpJpSvT5f+kPP7Lj1xbY1j+J480NGvi3y2esIqbU+UIW\/3wUOSJ7YiasIaTNO3J7OQBrNW9+PbiL8dvBm+kbRjj4R+EPy4HPAUUV7o\/E1E4hjJcZPTI4dSeIIlhjxeylI5kAlBPrdHfwrs5KAVuDGCd2mwWdO2ObHzxfmCK4jpDmgWWSlBPrFDvF7i5VaYuOtEvgZ8JwxEYo\/kn7enXX03FahDOG3gjQERetYNoGLgDenRg\/qjoi+etkG2F5zBPoFNqOOhwid2E3HxWmwXgMQUJAGgGgVKyPQbzn0K+AZK7PChmsl0E8Rj\/r3ALB1rQ6v2i8FadURsP2NEui3HPJBsVGSlh9fmh1E4o+eO4BdxbN4AgrS4hnbwuIJ3Ag8MzVjTi+ed00trLU0+zLg0JocLcEXO28JUdLGaQgcCFyVbvwicMQ0hbynSQJrLc3eskkaGTmtIGUUDE0ZhEB887F5mmqJ314SWGtpdixU2Ek8+RBQkPKJhZYMR6BfGh41ngGcOlzV1lQIgViCvZdLswuJlvPtZQVKa+ci0K\/Ci1GT0zFzISyqkEuziwrXw411hFR4ADV\/XQJ\/AnZLd10LvGjdEt5QCoEdgbsmfCDtistSIjhmp4JUaOA0e2YCnj8zM7KsCpwOvL07K2uXNA03vmGpS7OzCtd8xihI83GzVJkEfgDsl0y\/DXh8mW5UafWr0mGMcYJqbAm13rMppmMv7bbrOaxKGo06tV7QG8Wi25UTiCmd\/p2SfWB5wb4+LTSInQ7W4x6CEz\/3At8ADl+emba0KgLrJcWq7LJdCSyaQEwBnZIacffwYWhfCbwY2D5Vt6nnS7\/gJHba+DGw\/zAmWEvJBBSkkqOn7UMQGF0iHvX9Iu3kPETdtdVxPvAG4FET3uNM8jVEJ0ajv0\/lYim2lwTWJKAgmRwSeIhAPCyfPQKjxaXix6Rvth43w3uc4PTnbgo0RpznmkwS2AgBBWkj9CxbK4HxXZ5rGTXFGT5fBp6cTjVdr\/\/373Hu7vYKvLjbZPTYWgOuX3kQWC8h87BSKySwGgLjo6b+vUdM88W7j3u6c5luAi4HProaEx\/Waqwk3BvYJv2fad7jxMKB7wOvzMQHzWiUgILUaOB1e2YCk87GmaWSfrQR9dwHxAe7sersE+n3tHVdArw6LRyI\/rteH452YzPRG4B9pm3E+ySwCgLrJfMqbLJNCZRIIB72J6WHfnzftG1aWj6NaGzE3xCceI9zS5pSu2IjlVlWAqskoCCtkr5tS+AhAicDBwN7pt2nY7ptdKfyEJ07gc+6UawpUzMBBanm6OqbBCQggYIIKEgFBUtTJSABCdRMQEGqObr6JgEJSKAgAgpSQcHSVAlIQAI1E1CQao6uvklAAhIoiICCVFCwNFUCEpBAzQQUpJqjq28SkIAECiKgIBUULE2VgAQkUDMBBanm6OqbBCQggYIIKEgFBUtTJSABCdRMQEGqObr6JgEJSKAgAgpSQcHSVAlIQAI1E1CQao6uvklAAhIoiICCVFCwNFUCEpBAzQQUpJqjq28SkIAECiKgIBUULE2VgAQkUDMBBanm6OqbBCQggYIIKEgFBUtTJSABCdRM4H8Epp+mgDBa9QAAAABJRU5ErkJggg=="}
INFO - 2025-06-26 15:14:49 --> Canvas signature saved temporarily: temp_685d0179d933c.png
INFO - 2025-06-26 15:14:49 --> Signature by: vp_business_development_marketing
INFO - 2025-06-26 15:14:49 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 15:14:49 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 15:14:49 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 901
ERROR - 2025-06-26 15:14:49 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 901
ERROR - 2025-06-26 15:14:52 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:14:52 --> Config Class Initialized
INFO - 2025-06-26 15:14:52 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:14:52 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:14:52 --> Utf8 Class Initialized
INFO - 2025-06-26 15:14:52 --> URI Class Initialized
INFO - 2025-06-26 15:14:52 --> Router Class Initialized
INFO - 2025-06-26 15:14:52 --> Output Class Initialized
INFO - 2025-06-26 15:14:52 --> Security Class Initialized
DEBUG - 2025-06-26 15:14:52 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:14:52 --> Input Class Initialized
INFO - 2025-06-26 15:14:52 --> Language Class Initialized
INFO - 2025-06-26 15:14:52 --> Loader Class Initialized
INFO - 2025-06-26 15:14:52 --> Helper loaded: url_helper
INFO - 2025-06-26 15:14:52 --> Helper loaded: form_helper
INFO - 2025-06-26 15:14:52 --> Helper loaded: file_helper
INFO - 2025-06-26 15:14:52 --> Helper loaded: security_helper
INFO - 2025-06-26 15:14:52 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:14:52 --> Helper loaded: date_helper
INFO - 2025-06-26 15:14:52 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:14:52 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:14:52 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:14:52 --> Helper loaded: log_helper
INFO - 2025-06-26 15:14:52 --> Database Driver Class Initialized
INFO - 2025-06-26 15:14:52 --> Email Class Initialized
DEBUG - 2025-06-26 15:14:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:14:52 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:14:52 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:14:52 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:52 --> Cart Class Initialized
INFO - 2025-06-26 15:14:52 --> Upload Class Initialized
INFO - 2025-06-26 15:14:52 --> Model "M_App" initialized
INFO - 2025-06-26 15:14:52 --> Controller Class Initialized
INFO - 2025-06-26 15:14:52 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:14:52 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:52 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 15:14:52 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 15:14:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 15:14:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 15:14:52 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 15:14:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 15:14:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 15:14:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 15:14:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 15:14:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 15:14:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 15:14:52 --> Final output sent to browser
DEBUG - 2025-06-26 15:14:52 --> Total execution time: 0.0505
ERROR - 2025-06-26 15:14:57 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:14:57 --> Config Class Initialized
INFO - 2025-06-26 15:14:57 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:14:57 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:14:57 --> Utf8 Class Initialized
INFO - 2025-06-26 15:14:57 --> URI Class Initialized
INFO - 2025-06-26 15:14:57 --> Router Class Initialized
INFO - 2025-06-26 15:14:57 --> Output Class Initialized
INFO - 2025-06-26 15:14:57 --> Security Class Initialized
DEBUG - 2025-06-26 15:14:57 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:14:57 --> Input Class Initialized
INFO - 2025-06-26 15:14:57 --> Language Class Initialized
INFO - 2025-06-26 15:14:57 --> Loader Class Initialized
INFO - 2025-06-26 15:14:57 --> Helper loaded: url_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: form_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: file_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: security_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: date_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: log_helper
INFO - 2025-06-26 15:14:57 --> Database Driver Class Initialized
INFO - 2025-06-26 15:14:57 --> Email Class Initialized
DEBUG - 2025-06-26 15:14:57 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:14:57 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:14:57 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:14:57 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:57 --> Cart Class Initialized
INFO - 2025-06-26 15:14:57 --> Upload Class Initialized
INFO - 2025-06-26 15:14:57 --> Model "M_App" initialized
INFO - 2025-06-26 15:14:57 --> Controller Class Initialized
INFO - 2025-06-26 15:14:57 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:14:57 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:14:57 --> Final output sent to browser
DEBUG - 2025-06-26 15:14:57 --> Total execution time: 0.0210
ERROR - 2025-06-26 15:14:57 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:14:57 --> Config Class Initialized
INFO - 2025-06-26 15:14:57 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:14:57 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:14:57 --> Utf8 Class Initialized
INFO - 2025-06-26 15:14:57 --> URI Class Initialized
INFO - 2025-06-26 15:14:57 --> Router Class Initialized
INFO - 2025-06-26 15:14:57 --> Output Class Initialized
INFO - 2025-06-26 15:14:57 --> Security Class Initialized
DEBUG - 2025-06-26 15:14:57 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:14:57 --> Input Class Initialized
INFO - 2025-06-26 15:14:57 --> Language Class Initialized
INFO - 2025-06-26 15:14:57 --> Loader Class Initialized
INFO - 2025-06-26 15:14:57 --> Helper loaded: url_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: form_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: file_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: security_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: date_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: log_helper
INFO - 2025-06-26 15:14:57 --> Database Driver Class Initialized
INFO - 2025-06-26 15:14:57 --> Email Class Initialized
DEBUG - 2025-06-26 15:14:57 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:14:57 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:14:57 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:14:57 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:57 --> Cart Class Initialized
INFO - 2025-06-26 15:14:57 --> Upload Class Initialized
INFO - 2025-06-26 15:14:57 --> Model "M_App" initialized
INFO - 2025-06-26 15:14:57 --> Controller Class Initialized
INFO - 2025-06-26 15:14:57 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:14:57 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:14:57 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:14:57 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:14:57 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:14:57 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:57 --> Final output sent to browser
DEBUG - 2025-06-26 15:14:57 --> Total execution time: 0.0323
ERROR - 2025-06-26 15:14:57 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:14:57 --> Config Class Initialized
INFO - 2025-06-26 15:14:57 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:14:57 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:14:57 --> Utf8 Class Initialized
INFO - 2025-06-26 15:14:57 --> URI Class Initialized
INFO - 2025-06-26 15:14:57 --> Router Class Initialized
INFO - 2025-06-26 15:14:57 --> Output Class Initialized
INFO - 2025-06-26 15:14:57 --> Security Class Initialized
DEBUG - 2025-06-26 15:14:57 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:14:57 --> Input Class Initialized
INFO - 2025-06-26 15:14:57 --> Language Class Initialized
INFO - 2025-06-26 15:14:57 --> Loader Class Initialized
INFO - 2025-06-26 15:14:57 --> Helper loaded: url_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: form_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: file_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: security_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: date_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:14:57 --> Helper loaded: log_helper
INFO - 2025-06-26 15:14:57 --> Database Driver Class Initialized
INFO - 2025-06-26 15:14:58 --> Email Class Initialized
DEBUG - 2025-06-26 15:14:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:14:58 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:14:58 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:14:58 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:58 --> Cart Class Initialized
INFO - 2025-06-26 15:14:58 --> Upload Class Initialized
INFO - 2025-06-26 15:14:58 --> Model "M_App" initialized
INFO - 2025-06-26 15:14:58 --> Controller Class Initialized
INFO - 2025-06-26 15:14:58 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:14:58 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:14:58 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:14:58 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:14:58 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:14:58 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:14:58 --> Final output sent to browser
DEBUG - 2025-06-26 15:14:58 --> Total execution time: 0.0461
ERROR - 2025-06-26 15:15:00 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:15:00 --> Config Class Initialized
INFO - 2025-06-26 15:15:00 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:15:00 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:15:00 --> Utf8 Class Initialized
INFO - 2025-06-26 15:15:00 --> URI Class Initialized
INFO - 2025-06-26 15:15:00 --> Router Class Initialized
INFO - 2025-06-26 15:15:00 --> Output Class Initialized
INFO - 2025-06-26 15:15:00 --> Security Class Initialized
DEBUG - 2025-06-26 15:15:00 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:15:00 --> Input Class Initialized
INFO - 2025-06-26 15:15:00 --> Language Class Initialized
INFO - 2025-06-26 15:15:00 --> Loader Class Initialized
INFO - 2025-06-26 15:15:00 --> Helper loaded: url_helper
INFO - 2025-06-26 15:15:00 --> Helper loaded: form_helper
INFO - 2025-06-26 15:15:00 --> Helper loaded: file_helper
INFO - 2025-06-26 15:15:00 --> Helper loaded: security_helper
INFO - 2025-06-26 15:15:00 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:15:00 --> Helper loaded: date_helper
INFO - 2025-06-26 15:15:00 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:15:00 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:15:00 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:15:00 --> Helper loaded: log_helper
INFO - 2025-06-26 15:15:00 --> Database Driver Class Initialized
INFO - 2025-06-26 15:15:00 --> Email Class Initialized
DEBUG - 2025-06-26 15:15:00 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:15:00 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:15:00 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:15:00 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:15:00 --> Cart Class Initialized
INFO - 2025-06-26 15:15:00 --> Upload Class Initialized
INFO - 2025-06-26 15:15:00 --> Model "M_App" initialized
INFO - 2025-06-26 15:15:00 --> Controller Class Initialized
INFO - 2025-06-26 15:15:00 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:15:00 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:15:00 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:15:00 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:15:00 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:15:00 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:15:00 --> Final output sent to browser
DEBUG - 2025-06-26 15:15:00 --> Total execution time: 0.0464
ERROR - 2025-06-26 15:15:06 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:15:06 --> Config Class Initialized
INFO - 2025-06-26 15:15:06 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:15:06 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:15:06 --> Utf8 Class Initialized
INFO - 2025-06-26 15:15:06 --> URI Class Initialized
INFO - 2025-06-26 15:15:06 --> Router Class Initialized
INFO - 2025-06-26 15:15:06 --> Output Class Initialized
INFO - 2025-06-26 15:15:06 --> Security Class Initialized
DEBUG - 2025-06-26 15:15:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:15:06 --> Input Class Initialized
INFO - 2025-06-26 15:15:06 --> Language Class Initialized
INFO - 2025-06-26 15:15:06 --> Loader Class Initialized
INFO - 2025-06-26 15:15:06 --> Helper loaded: url_helper
INFO - 2025-06-26 15:15:06 --> Helper loaded: form_helper
INFO - 2025-06-26 15:15:06 --> Helper loaded: file_helper
INFO - 2025-06-26 15:15:06 --> Helper loaded: security_helper
INFO - 2025-06-26 15:15:06 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:15:06 --> Helper loaded: date_helper
INFO - 2025-06-26 15:15:06 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:15:06 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:15:06 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:15:06 --> Helper loaded: log_helper
INFO - 2025-06-26 15:15:06 --> Database Driver Class Initialized
INFO - 2025-06-26 15:15:06 --> Email Class Initialized
DEBUG - 2025-06-26 15:15:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:15:06 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:15:06 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:15:06 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:15:06 --> Cart Class Initialized
INFO - 2025-06-26 15:15:06 --> Upload Class Initialized
INFO - 2025-06-26 15:15:06 --> Model "M_App" initialized
INFO - 2025-06-26 15:15:06 --> Controller Class Initialized
INFO - 2025-06-26 15:15:06 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:15:06 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:15:06 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:15:06 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:15:06 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:15:06 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:15:06 --> Submit signature started with data: {"id_pengajuan_ttd":"bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09","signature_type":"vp_business_development_marketing","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAHNhJREFUeF7tXQvwd0VZfjTiKiagKShOiJhSCN5QHItJGxIsyaZ0MAcbs7CJTB2nkVIzMXUcR7vQJGaOmQOjNRoVSkzYJI4aISAa3hBNFCQVS0Xt3nn6dnW\/851zfmevZ8+e58z857v89\/Lu875nn7PvvvvunaBHCAgBISAEhEAFCNypAhkkQnsI3ArgCAB3BkAb69sZ\/1+PEBACQmAvBERIMoghBL4B4LsNofD3fTuJtZv\/AfBdgl4ICAEh4CIQO7EIzToR+BaA\/RwiSU0o\/9sbNv\/NHxLNPwF4CIB\/N6Rm++bvvwngkDohk1RCQAgsjYAIaWkN7Nv\/mwCcZVYQQ+6uFDobI5T\/BnAxgJ+LgIVtuC45rYYiwFRVIbAlBFJMblvCa85YrwXwAxP7J7GYD5EJ5eL\/\/xeAA+cImaEMicddDf0ngAMy9KMmhYAQaBSB2MmxUVhGh\/VxAA+IHPQYoXBC5yR+cGT7JasPueUUsFBSA+pLCDSEgAjJT5l2FeCSirt\/8mUAR\/o1ucrScsutUm0SWgjUjYAIyV8\/lpS4Qb+m1Yz\/SPetIbdcChTVhhAQAoMIiJDCDMOukLaAn9xyYTaiWkJACHgisIUJ1ROS2cVbJyW55WabggoKASGQAgERUjiKfwLgbBPd1tJGvtxy4TahmkJACEQgIEKKAM+EWTPjAFdLayelPhGtfTxxmlVtISAEiiMgQoqH3E7kaz0A6rrmWiDWeI2qBSEgBBZBQISUBnZLSjxHtH+aJrO3IiLKDrE6EAJCwAcBEZIPWtNl1xLkwGwONrEpZX4MgPelg0EtCQEhIATCEBAhheE2VqtmUmL4trt6+zqAQ9MOX60JASEgBMIRECGFYzdFSjXtxdwE4BhHWK6QeLWEHiEgBIRAVQiIkNKrg\/tIvPqhBlJyI+e4Z0S59AgBISAEqkRAhJRHLTZgYKnIO5eIlpIhD7JqVQgIgWYRECHlU60lhZIrExFRPn2qZSEgBDIjIELKC7AliFMBvCdjVzrUmhFcNS0EhEAZBERI+XHOGXknIsqvP\/UgBIRAIQRESGWATk1KOtRaRm\/qRQgIgYIIiJDKgP0tc513bORd\/1Cr8s2V0d9SvfwrgENMnsT+u2r\/rXd4Ke2o3+QIyJiTQzraoF3VhJCSDSVn46x\/CYAnlRNdPUUiMIdYYrrQexyDnupWg4AMuawqfCPv7MrKSslsCweWFVm97UCAHxp8j0LfJevOtd3w37STOwDcbUffqV3BUrYQWBSB0JdoUaFX3rklpdsA3GtkLO8AcKYzySm7Qj1KHyOgGGIJHZ0IKRQ51asSARHSMmqZmkiUXWEZnQz1+g2zIh16T6hDktOSaZhESPXYiiRJgIAIKQGIgU30JxMdag0EMmE17tUxE\/oYAdGFenDC\/mKbEiHFIqj6VSEgQlpOHdcBONEEKVg9hAQ8LDeC9fc85X6jLuw1HbWOVIRUq2YkVxACIqQg2JJU0qHWJDB6NbJ2AuoPloSkjxgvE1DhmhEQIZXXTv9QKyWgHpQENa0uat\/\/iR2ttSO9w7FIqn41CMiYy6liKruCXS39hzlAW06qdnpa2\/5PLPJy18UiqPrVISBCyq+SudkVNMH46aI195vP6L9qbvvVcQAf1FQ2JQLulkMyHknWUMqRNtKWm12BQ\/o0gPvtGJtIaRygLRNQHxU7Gej9bWSyWNkwXDKi6Mm2G2TQ6S3hawDu4jTr64bTRjXQ+v5PrNXJRmIRVH1fBNwtB9bNcg5PhOSrlvHyjwbwXucMS+jFfDVdgZ4OnemWtrb\/E4OrVkcx6KmuDwJj72W2yE4Rko96xsumPtS69BXoaVAZb+UzAO47cADVfvnXfv4nNz5T7Wt1NI3+MV3y4YcAOB7AsQCOAnAEgO8xnouDTHaN6wGcsqQiK+2b+5K8RcDlBpeAbK7FLO+oCCnOKlITkSuNbbuljeu+71kE5Gd\/dvVMt\/Bd\/apWW3ougeznZNEISWZrbc3ud7ANfvj9Wofla6pFJ79gnwVwn5GPwxd0mUle5YjwzYlUWkkkFSGFwVjqUGsL7pkh3zNJdv8w6Dddq4aglz6BMEHwPZwVCLPRU7epCMTuVdBmuB\/L9E1fB\/BvAL4I4AsAPgXgBgD\/COBmDwu5HcBhAL4M4O4e9dZedChAaM7HYfb5SITkZ1pL3NRawyTkh9KeL0\/38kC7zOckpSccgRB3SU0Ewon\/lggCCUduvOYLu1+9xKy+3gPg1BydLNzmkBuOItGefr1b9bxypnzZ3cUipHma4JeZzeqcbUNvQpQ1kNLQBmiycNB5amqi1NEAHuHsgdgVyEONW4WX\/eVagVCHdMvYFUiNBJJLyVxdPRwAJ+9zAVyYq6MC7XK+4sdff37nPBLjnRAhFVDeri5c9xxf1iWyPfNiPk5CS5DhFD68RI6bxGMboLuwbeH3YwRiN9FdFxZXjXbDOPRjkKtP\/nBi2UUg15rzby3gXGoMJHzqju7A7y3VaWQ\/3Ot5+QgBcf5K4Zk4DsAnAHwEwAmR8o5WD30pcslTU7s5AxZCxhlzBXpIf1N1hoITfhLAX6buKEN7pQjEfk26eyChBKK8dRkMYaLJ8wGcZ9x4V3THOX60bPezegvdB5rV+EChIjYoQtoX+SX2ieYaie8V6HPbnVNuiIToGvC5Uv1wE4bLkG+6oriRzJBcXtVtVxQ8VMxVF3\/YNl2lXB3yT37pcYVh\/7SrDf5J+WJWICkJZA6ePmXW4LL1Gc9aynKFeZJZiT4DwFsWFHxqH+hz5hhFTvGyBzRQeBHSd1Q4N+dcTqUPtW0nI99++\/X4b+q7\/yfbdf\/PnfzcwATf\/nOVd8dlSYR9kRz5M7UHskYXlvLW5bKkee3y44d7aQyzZ0TfkfOqRZeaCsdO5YbzETL7\/pEIaY86XgfgHEcz3Mx8lo+mMpcNJaQQsdy++vtC9K3bfQtO\/NzXsgRgScBuhrMsX+IvmZeYLxejqxhmq8cPgSJfpn4ibbL0q7tQ8+eaVfhlAE7PgEJpN5zPEKzrOcV+1Gi\/W18huW6o0FQ\/PkpNWXaOG4chrU8EwNBffuHZyJtQvbPPrxg3W8qxqK1xBIp8mUoBsxH4MIAfNB9jT+lcen8xu+a+BVOFY0eIMKuq9R6FzhuzOtnyCqm2gIXZCnMK0n1wz4jIOxIVX6b+SuiHOtL5VRMCyygj7uNY192QQRLLa0yocsg4VGccAa2O6rQO7n0yez\/3Oz9vMh3MkTRXOPacvmPKFLPD7IwXg0KGujUHLIQM1365+ISDDwUn0OV2iIcAL+42en\/DBBoMnXVgNNlvd0T2Uo82VXRfBLQ6qtsqLgDwS+ajjhGmjDR1nxLh2CUQKmaHWyEkXmfAqC0+PpN3CWXH9mEJZuoQaonU8TxYyMObQ4EQcvX5a7nFvHX+KKyjxkcBPNDsqzIatJ9rz07oWRKSFoCI8hc55L4FQnJXBHzJW8yhZsfIQAMbhj3kny5iVM4LwsAG5gqTq89\/1pizR+jfqmqkRmDpcOzU4+m3Z\/fMHgDgk7k7a5mQWtgn8tG\/ncBsCLetW5qEpmSWq2++Rot9lc4XSSVNpGn\/egbreeG79iYAPLPE588AMPBhzU+x\/SOC1DIhFfN7Lmxt9F3\/+IrT98jVt68BFZ0EFrbf2rufWgFNnQe60dzHxOzkjwPwvtoHOiJfUVtslZCYmp5hzjxUyAwALT5DwQk8sc3UOGvfJ9uyq6+mFFEtvje7xjR1SyrfK599IIaHX2X2r3kpJY9frO0p+mHfKiEVZfWCFjYnOCEk8q7gEIK62oqrr9YkukFKW0mllAQ0NuQ3A3ia+SXTD529EmwoJgmJqzwbFJZV9FYJqSirZ9XQnozO\/CpzdbVrX6j1K9AJeYuuPgUyZH6ZTF66\/vtkJ17fFZCvtDeZVRKPWZxsMmf7tlGyfJGEqu6AWiSkFtx1KfaF7CqxpSvQd72Ma3b1iYx2aTfs91OHUXMT0JDEjwbADOKMhuVNt\/cPG1aRWsU9TS0SUnEQE5rG0L7QX5v0PyHdrBmLkPH266zF1ScySqHtPW3QvcSjHUMHtpcgoLGRvRXAz5hfvhHAM9NBkKyl4nbZMiGtZWN\/zr5QjIUVN6oYYQvU3eXqK53h3H408Ev+gALjb62LoUsiS7ngUmD5z+bqCB7ef1AXMs5ExLU8xeeOFgmJynSvkqhxjCH7QjFGWtywYoRdoG7f1Vcq0e6cLBsLwFF1l8wkzwja2ldAPiD+GIBLzAfJxwwx+dTPVbb4vFHjZJ0SXAtoqQlmSnZ+AdFvvMR13\/z6ZkqTtawaU9qAb1ulMnsovHueZm41SYRbIqCxkTPZMZMe8z39w+76lnPnQZStlAgpA7R2glliMh4joZh9oVCINAH6IecSE6OiDvarPlla4d3j8HCjn+d1tkBAYyjwPOG9AfB+MWLBe8WWeERImVB3JxeCTL\/zoZn6YrND+0LcbE05qYWIb3GoYcUYIv8SdVzbYQQnr1uPfYq\/6LECZ6zPDAaPGiEgdsssJO\/M2H+tTTNzOAMfGKDxEQAnLCBocTtt3WXX12GfKHad54mxAbZdAwn1x2AnWB7We3rMADdW1yUmnztw+jAVf8kr09PbzTUNQ3OPm4+Re0W8m+uGyuQvLc67AHCPidi8tls1Pb+gAMVtdWuEZHVpU\/vbfy\/hzitoV\/t0VdzQlhxswr5\/wmw+2\/eGmZAf7NH+VnDnBXa8kuFwZ+WTaq7pkxavffiihw7WWpR7afcC8DWDKwO3cj\/F7TWVkeQGJmf7fXde6bDfnGObaru4sS010Az9\/i6AZzvtXm6+Yqe6ajW8u392bpfN0e5uN5Fku\/ZG7gGAUWd0k9q5as6c1eoHJtMP8cwSA5SuB3BiBtt2myw+R8xRbuYxV9N8\/8VqPcOBvbSw1Ze3hGH9TZfF+TSno98z17\/3+24xvLv\/IccxDwUi8KrvYzMq4\/gum\/aVI6TVqm3\/rckgzi2IV3R71i\/KhK8IKROwPs2W3GfykStHWUXepUGVX6t205kv8ZkA\/so03RLGU\/s\/HC7HfhuAI9PAGtXKFjwf\/wKAq8hUwTZ9wEVIUSaYtjJ9tYc4X31UDs\/z2BtZ0\/a2XGtbTy+UEnkbrmsnZ3tD8dq\/1PsfaRYzjotXvKSIPEypB7et1onpHAAXANivi0i8GsAjEgIpQkoIZsqmhnLM8SWlL3ftT\/GMvmsHbIb8jBBz7+Fam2ucNkGZh1xwPJPFD7W1PUueRyyB1d8D+GFz5OQlHUG9LEGnIqQEIOZs4r0AmK23n22Bxs4vlLU+NLzW98xK68a+zO5qotaAmTECsis9ZhD4qdIAZuivdVIiZAwUOaLby\/yKicaLgVGEFIPeAnWHVk5Uos+tkguIvU+XlHntbqUacHTJh3+3Hy42dZOd4JcmpqkVkJW5VXvYAik9rzuE\/yozD30AwCmBL4cIKRC4GqoNhb\/mPHibcszaR0qH5lR4t5v0t+SEP0VA1mVrSbKkXOlQ92tpC6T0BgA\/D+AiAD\/rB8+3S4uQAoGrrdrQJnDNL7r2kdJY0Nzw7rnlQqXaRUB27\/MLJnFpLSu30PGG1Cs+2YYIGViHxw9+pTun9I5IV2txjNa22Rqon0WrDU0ONZITZWLSz9aiCEsp3ze8O+U183MJyGLBy+D+yAHmFwDwi3pLT\/HJthC4PJf0AgBMOXRGZJ\/FMRIhRWrMszpdNnSN9IMimGDyMZ5tpS6ufaRwREOzd4eS0pAd2VXOrgAb17XMM0NMR7PFp\/hkWwBkHpB9aRdt925zcDa2y+IYiZBiVRZef+iSPhoA\/3+Jm0OLG184dNXVjMFuDinFEJAFyyWitext5lR0jM5yyhXa9nO7iwtfA4CRwExKm+IpjpEIKYXa4ttgVnCmmV8ynFyBDWF6TPHS9kmJud7c\/G1WMva1awXUH4W7n1mjqzgM9fhaKfQWL0WaFuiCfb05GHtymib\/v5XiGImQEmovUVM\/DeBtA4cSc3\/V8jIwHnh8ZbeXdF6isbTeTMoXdihK07pRQ44RbDlgYY7dpdTdnP5ylXkKgItNstWTEndSHCMRUmINZmhuLGLvyQD+PHF\/9gs8ZAJMLEr1zcVm7546jBrz8aGAhXmmU3yynSeWV6nTu1RBl5qM6Ewym\/opjpEIKbUK87Y3FhSR6qClAhvm6S8kbHtqH4h5E22qId9oPVdiBSzM098i7qj5os0qySAopgu6CcBxs2r4FxIh+WO22RqM7OJ5EvtRcU2XYfphkWhoH2k3gHMJI2YfyFcPCljYrbd+ieKTrb+IozWYWf5aAEzm+30J210cI62QMmqzUNMfBPDQXl+hew82xY3sYlh5u8K7U+4DzVmttp7JOucrtFZCOtqsihiyf5+cACmoITO6jTc\/NBnaIfsQlPaRxg2lP4lNHUiNdaN+voucOgrALd0h1nv3RBIRxb\/MaySku5jbdrn6LnF+rDhG+hKON+yaWxg66+SSFDMCMzOw+8z5Mq95zLlksy8n\/xy6lsHdB0olQ991JyJKheyekOa1hcFzhc77p3gpX4lHhFQC5Q338WUAhw1MqISExscvfkbYDd2Fs0XYeBPnoSME5HseKBQ\/Oym4HxKxq69QWVqqtzZC4j1U\/Dm8oBJESAXBVld7EJhyO9EgtxYCPub6jAnFjrG1LWSmjsEntC5tey13gN1hMriUvplXhBRqXaqXDIGp66rZCc8+8QxUK88UIXOMXC0uRUatYFzbOBgExGCgxwL4u9qE68lDVzAfrtRLPyKk0oirv0EEXHfGrn2otV3lPjYejplXj1uXiLtnJBdZWy\/KWqJJaY882rHUlfEipLbsfrWjmToHcxmA08zIhjb3a3TzjWW7GNoHcssyx+BBq9WiBB9DwPec1xJIMpKOtrek\/YmQltC8+twHAd8L+3a5vS4H8PiCOI+tgna53rRfU1BJC3ZVOyF9scvcfdeFsv67ahEhLWik6npvBGiMdG2EXIWxhJtvbBU0x6XoXi3O8vvJGJpGoOYIOybFpduYP0x4vOQjQloSffW9FwIpX1pmL2cWcz5Dbj6eOj\/SE\/\/QVVC\/G62KPIFvoHhK204JB1MB3RPA\/QDcnLLhwLZESIHAqVp6BHK7Ncaudp8ip5hVUB8he90G\/3+XKy89umpxSQRqDPn+jEkF9BAAH14SHKdvEVIlipAYeybpUgdkbzVfhnMzh8QSiHvWaG6fsok2EPgRc8V3TSHfnzSrolPNja9LIZ37NoGd49LLuBOizRb4EIAHm4u\/TiyIwhA52SwSDIGNfRTOHYvguuvT1cs9wlrmvhsAPBDAEwC8qzC0XJXddwKL4qmValFKYT2ou5kI1Oprnyn+XsVcd19osEZIv6pTFwIlV\/67Rn6d+eg7C8BbdxVO9PuUGekTifSdZkRIySFtqsFWCEmBC02ZZdRgaiGkqwA8vMvm\/ovd3tEbokY0XTlnRvrkYouQkkPaVIO1vLyhoFr3DOsrnDsUxbbq1fCRdSUA3vj6vO6m4NcmhtcS3VA0K2+XvX\/i\/pI2J0JKCmdzjdkL6dZoJ1oVNWeOSQa0NCFdYXLovbhLXHx+khEBQyTEcZbKSJ9oGPVs7CUbkBpKjoA17LVk\/b7aucq9+KZscvTVYGoEaBNcOe+fuuEZ7b0TwOkAXgngvBnlp4qMkRDt\/+TIthervsYv38XA2mjHS39R+sDubtie0924+nqfyirbPAI25PthAK4pPNq3A3hSdyHm73e3vj47sO8mScjFQoQUaBkbqraWfSSFc2\/IKAOHulTI9\/UATgDwxwCe6Sl78yQkQvK0iI0Xt3neav14ccO5l3LFbNxEVjP8pT6umBXkswCOn4nUpkhIhDTTKlTs2wjYg6m1JR1V4IKM1AeBJQjpdeZCy11Xj2+WhERIPiasskSgtn0ke8EaZYtNIyQNbweBJeyYd2q9zPz0kRYJ9RCp1Q2znVdkHSNd4styDBnloVuHzdQoJQmJV4LzrqESz0UAHmfyNNr+REITyIuQSpjl+vvwvbAvx4h5ov1C07DCuXMg3HabS9gw9zSfA+DpJiuDO9\/Shlcdop3DXERIOVBts80lz2+4q6IPmpe7TZQ1qlwIlL5K4SsA7tYbjEhoh3ZFSLnMv712l\/C\/2z0i2qlWRe3ZVMkRlTjgLXdcpEZFSJEAbqh66X0k91px\/j3F1RMbUpeG6iDwVQCHZrpyYoyEmHbrIGnBDwERkh9eWy5d0gevcO4tW1r6saf+mJpaCfEqiRvN\/UZMFaTHAwERkgdYGy\/6CgAvAHAHgLtkwsImc7WuurXkz8sEh5pNhEAqd3P\/LqGhPaH3AzgYQMlLLRPBtHwzIqTldbAmCVK92ENjVjj3mixhXbLGhHu7rmOOeiow4ZEAPgDgUV0S1X9YF0R1SCtCqkMPa5EiV6SS8tCtxQLWJ2eoq7m\/Gppzn9aHAHzTENL6kKpAYhFSBUpYkQipffFuHrqcrsAVQSxREyPg8xE1tBq680x5zgBwqbkA71Mz66hYDwERkkzCBwGmQTkgUbSSAhd8kFfZUATmhHuHrIb68nyiy+T9OXP5Xqism68nQtq8CXgDMOcFn2rU\/Qqd4wbxFlAVhIBBYCrcO2Y11Af4qQD+FMBh3bXk7FNPIAIipEDgNlwtJrBBq6ING84CQx9yMadYDfWHwqslrusu\/XviAmNsqksRUlPqLDKYkH0kbvQeaKRTdu4ialInJiKOQHAl7h4hSJn145e7FEG\/o4PbaexNhJQGxy214nvrpsK5t2QddY3VBjRYqXK4iG8DcAUAuu30RCIgQooEcKPVd+0j8b4iXuZn7SvlF+lGIdewAxHgB9HcSDnfLl4IgD929e9bX+V7CIiQZBIhCIztI7lh3GxX7rkQdFVnLQjc3l1L\/jYAz1qLwLXLKUKqXUN1ytcnJNctx99xhaSvxjp1J6nSIEAi4tmjXGm00ki5slZESCtTWCXiWped6wqRW64S5UiMIghcCeBWAE8u0ttGOhEhbUTRCYfZD5uVWy4huGpqFQg8odsf\/S1dFJleVyKk9Ji22OJHAXx\/L0PDxwA8qMXBakxCYAcCl3cpgt4C4M1CKi0CIqS0eLbWWj9Iwc0LJttpTdsazxwEHgvggi6Y4fg5hVXGDwFNKn54baX02Gl2ZeXeigVonGMIXAKAF+9dKIjSIyBCSo\/pWltk4tT9R84OuSslXqKnCLq1allyxyBwCoCLABwT04jqjiMgQpJ17Do7pPxzshEhsAeBi83Fe0wVpCcDAiKkDKBW3OSrATzHObnuZlJg9mOukOxjr5rgvxVJV7FSJVoRBE7qLt67DMBR5n0o0unWOhEhta1xutdckgkZrWwkBDXVaQ2BNwK4sXufXt7awGoajyabmrSRR5Z+gsm5veig61ykVK51BHjk4SqzOuLNxnoyISBCygSsmhUCQqAZBP4AAPPWvaiZEVU6EBFSpYqRWEJACFSBwNEAPmVWR1+qQqKGhRAhNaxcDU0ICIFoBBgIxOf50S2pgZ0IiJB2QqQCQkAIbBSBuwO4BcCxAG7eKAZFhy1CKgq3OhMCQmBFCJwP4HAAvKZcTwEEREgFQFYXQkAIrA6BQ8zq6GQAH1+d9CsVWIS0UsVJbCEgBLIicB6A4wA8I2svanwvBERIMgghIASEwN4I8OJJ7h09HsB1AqccAiKkclirJyEgBNaBANNrPbJz1Z21DnHbkVKE1I4uNRIhIATSIPBpAE8F8P40zamVuQiIkOYipXJCQAhsAYFzujRBZwA4cwuDrW2MIqTaNCJ5hIAQWBKBGwCcC+DdSwqx1b5FSFvVvMYtBIRAH4Gzu4zeTwNwmqBZBgER0jK4q1chIATqQ+BqAL8J4NL6RNuGRP8HOPkm8eHS3B8AAAAASUVORK5CYII="}
INFO - 2025-06-26 15:15:06 --> Canvas signature saved temporarily: temp_685d018a3414e.png
INFO - 2025-06-26 15:15:06 --> Signature by: vp_business_development_marketing
INFO - 2025-06-26 15:15:06 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 15:15:06 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 15:15:06 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 901
ERROR - 2025-06-26 15:15:06 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 901
ERROR - 2025-06-26 15:15:07 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:15:07 --> Config Class Initialized
INFO - 2025-06-26 15:15:07 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:15:07 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:15:07 --> Utf8 Class Initialized
INFO - 2025-06-26 15:15:07 --> URI Class Initialized
INFO - 2025-06-26 15:15:07 --> Router Class Initialized
INFO - 2025-06-26 15:15:07 --> Output Class Initialized
INFO - 2025-06-26 15:15:07 --> Security Class Initialized
DEBUG - 2025-06-26 15:15:07 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:15:07 --> Input Class Initialized
INFO - 2025-06-26 15:15:07 --> Language Class Initialized
INFO - 2025-06-26 15:15:07 --> Loader Class Initialized
INFO - 2025-06-26 15:15:07 --> Helper loaded: url_helper
INFO - 2025-06-26 15:15:07 --> Helper loaded: form_helper
INFO - 2025-06-26 15:15:07 --> Helper loaded: file_helper
INFO - 2025-06-26 15:15:07 --> Helper loaded: security_helper
INFO - 2025-06-26 15:15:07 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:15:07 --> Helper loaded: date_helper
INFO - 2025-06-26 15:15:07 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:15:07 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:15:07 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:15:07 --> Helper loaded: log_helper
INFO - 2025-06-26 15:15:07 --> Database Driver Class Initialized
INFO - 2025-06-26 15:15:07 --> Email Class Initialized
DEBUG - 2025-06-26 15:15:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:15:07 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:15:07 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:15:07 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:15:07 --> Cart Class Initialized
INFO - 2025-06-26 15:15:07 --> Upload Class Initialized
INFO - 2025-06-26 15:15:07 --> Model "M_App" initialized
INFO - 2025-06-26 15:15:07 --> Controller Class Initialized
INFO - 2025-06-26 15:15:07 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:15:07 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:15:07 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 15:15:07 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 15:15:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 15:15:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 15:15:07 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 15:15:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 15:15:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 15:15:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 15:15:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 15:15:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 15:15:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 15:15:07 --> Final output sent to browser
DEBUG - 2025-06-26 15:15:07 --> Total execution time: 0.1339
ERROR - 2025-06-26 15:15:13 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:15:13 --> Config Class Initialized
INFO - 2025-06-26 15:15:13 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:15:13 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:15:13 --> Utf8 Class Initialized
INFO - 2025-06-26 15:15:13 --> URI Class Initialized
INFO - 2025-06-26 15:15:13 --> Router Class Initialized
INFO - 2025-06-26 15:15:13 --> Output Class Initialized
INFO - 2025-06-26 15:15:13 --> Security Class Initialized
DEBUG - 2025-06-26 15:15:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:15:13 --> Input Class Initialized
INFO - 2025-06-26 15:15:13 --> Language Class Initialized
INFO - 2025-06-26 15:15:13 --> Loader Class Initialized
INFO - 2025-06-26 15:15:13 --> Helper loaded: url_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: form_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: file_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: security_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: date_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: log_helper
INFO - 2025-06-26 15:15:13 --> Database Driver Class Initialized
INFO - 2025-06-26 15:15:13 --> Email Class Initialized
DEBUG - 2025-06-26 15:15:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:15:13 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:15:13 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:15:13 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:15:13 --> Cart Class Initialized
INFO - 2025-06-26 15:15:13 --> Upload Class Initialized
INFO - 2025-06-26 15:15:13 --> Model "M_App" initialized
INFO - 2025-06-26 15:15:13 --> Controller Class Initialized
INFO - 2025-06-26 15:15:13 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:15:13 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:15:13 --> Final output sent to browser
DEBUG - 2025-06-26 15:15:13 --> Total execution time: 0.0224
ERROR - 2025-06-26 15:15:13 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:15:13 --> Config Class Initialized
INFO - 2025-06-26 15:15:13 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:15:13 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:15:13 --> Utf8 Class Initialized
INFO - 2025-06-26 15:15:13 --> URI Class Initialized
INFO - 2025-06-26 15:15:13 --> Router Class Initialized
INFO - 2025-06-26 15:15:13 --> Output Class Initialized
INFO - 2025-06-26 15:15:13 --> Security Class Initialized
DEBUG - 2025-06-26 15:15:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:15:13 --> Input Class Initialized
INFO - 2025-06-26 15:15:13 --> Language Class Initialized
INFO - 2025-06-26 15:15:13 --> Loader Class Initialized
INFO - 2025-06-26 15:15:13 --> Helper loaded: url_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: form_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: file_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: security_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: date_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: log_helper
INFO - 2025-06-26 15:15:13 --> Database Driver Class Initialized
INFO - 2025-06-26 15:15:13 --> Email Class Initialized
DEBUG - 2025-06-26 15:15:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:15:13 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:15:13 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:15:13 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:15:13 --> Cart Class Initialized
INFO - 2025-06-26 15:15:13 --> Upload Class Initialized
INFO - 2025-06-26 15:15:13 --> Model "M_App" initialized
INFO - 2025-06-26 15:15:13 --> Controller Class Initialized
INFO - 2025-06-26 15:15:13 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:15:13 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:15:13 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:15:13 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:15:13 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:15:13 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:15:13 --> Final output sent to browser
DEBUG - 2025-06-26 15:15:13 --> Total execution time: 0.0352
ERROR - 2025-06-26 15:15:13 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:15:13 --> Config Class Initialized
INFO - 2025-06-26 15:15:13 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:15:13 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:15:13 --> Utf8 Class Initialized
INFO - 2025-06-26 15:15:13 --> URI Class Initialized
INFO - 2025-06-26 15:15:13 --> Router Class Initialized
INFO - 2025-06-26 15:15:13 --> Output Class Initialized
INFO - 2025-06-26 15:15:13 --> Security Class Initialized
DEBUG - 2025-06-26 15:15:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:15:13 --> Input Class Initialized
INFO - 2025-06-26 15:15:13 --> Language Class Initialized
INFO - 2025-06-26 15:15:13 --> Loader Class Initialized
INFO - 2025-06-26 15:15:13 --> Helper loaded: url_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: form_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: file_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: security_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: date_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:15:13 --> Helper loaded: log_helper
INFO - 2025-06-26 15:15:13 --> Database Driver Class Initialized
INFO - 2025-06-26 15:15:13 --> Email Class Initialized
DEBUG - 2025-06-26 15:15:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:15:13 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:15:13 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:15:13 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:15:13 --> Cart Class Initialized
INFO - 2025-06-26 15:15:13 --> Upload Class Initialized
INFO - 2025-06-26 15:15:13 --> Model "M_App" initialized
INFO - 2025-06-26 15:15:13 --> Controller Class Initialized
INFO - 2025-06-26 15:15:13 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:15:13 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:15:13 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:15:13 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:15:13 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:15:13 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:15:13 --> Final output sent to browser
DEBUG - 2025-06-26 15:15:13 --> Total execution time: 0.0828
ERROR - 2025-06-26 15:18:51 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:18:51 --> Config Class Initialized
INFO - 2025-06-26 15:18:51 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:18:51 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:18:51 --> Utf8 Class Initialized
INFO - 2025-06-26 15:18:51 --> URI Class Initialized
INFO - 2025-06-26 15:18:51 --> Router Class Initialized
INFO - 2025-06-26 15:18:51 --> Output Class Initialized
INFO - 2025-06-26 15:18:51 --> Security Class Initialized
DEBUG - 2025-06-26 15:18:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:18:51 --> Input Class Initialized
INFO - 2025-06-26 15:18:51 --> Language Class Initialized
INFO - 2025-06-26 15:18:51 --> Loader Class Initialized
INFO - 2025-06-26 15:18:51 --> Helper loaded: url_helper
INFO - 2025-06-26 15:18:51 --> Helper loaded: form_helper
INFO - 2025-06-26 15:18:51 --> Helper loaded: file_helper
INFO - 2025-06-26 15:18:51 --> Helper loaded: security_helper
INFO - 2025-06-26 15:18:51 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:18:51 --> Helper loaded: date_helper
INFO - 2025-06-26 15:18:51 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:18:51 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:18:51 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:18:51 --> Helper loaded: log_helper
INFO - 2025-06-26 15:18:51 --> Database Driver Class Initialized
INFO - 2025-06-26 15:18:51 --> Email Class Initialized
DEBUG - 2025-06-26 15:18:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:18:51 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:18:51 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:18:51 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:18:51 --> Cart Class Initialized
INFO - 2025-06-26 15:18:51 --> Upload Class Initialized
INFO - 2025-06-26 15:18:51 --> Model "M_App" initialized
INFO - 2025-06-26 15:18:51 --> Controller Class Initialized
INFO - 2025-06-26 15:18:51 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:18:51 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:18:51 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:18:51 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:18:51 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:18:51 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:18:51 --> Final output sent to browser
DEBUG - 2025-06-26 15:18:51 --> Total execution time: 0.0460
ERROR - 2025-06-26 15:18:55 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:18:55 --> Config Class Initialized
INFO - 2025-06-26 15:18:55 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:18:55 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:18:55 --> Utf8 Class Initialized
INFO - 2025-06-26 15:18:55 --> URI Class Initialized
INFO - 2025-06-26 15:18:55 --> Router Class Initialized
INFO - 2025-06-26 15:18:55 --> Output Class Initialized
INFO - 2025-06-26 15:18:55 --> Security Class Initialized
DEBUG - 2025-06-26 15:18:55 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:18:55 --> Input Class Initialized
INFO - 2025-06-26 15:18:55 --> Language Class Initialized
INFO - 2025-06-26 15:18:55 --> Loader Class Initialized
INFO - 2025-06-26 15:18:55 --> Helper loaded: url_helper
INFO - 2025-06-26 15:18:55 --> Helper loaded: form_helper
INFO - 2025-06-26 15:18:55 --> Helper loaded: file_helper
INFO - 2025-06-26 15:18:55 --> Helper loaded: security_helper
INFO - 2025-06-26 15:18:55 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:18:55 --> Helper loaded: date_helper
INFO - 2025-06-26 15:18:55 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:18:55 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:18:55 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:18:55 --> Helper loaded: log_helper
INFO - 2025-06-26 15:18:55 --> Database Driver Class Initialized
INFO - 2025-06-26 15:18:55 --> Email Class Initialized
DEBUG - 2025-06-26 15:18:55 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:18:55 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:18:55 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:18:55 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:18:55 --> Cart Class Initialized
INFO - 2025-06-26 15:18:55 --> Upload Class Initialized
INFO - 2025-06-26 15:18:55 --> Model "M_App" initialized
INFO - 2025-06-26 15:18:55 --> Controller Class Initialized
INFO - 2025-06-26 15:18:55 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:18:55 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:18:55 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:18:55 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:18:55 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:18:55 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:18:55 --> Submit signature started with data: {"id_pengajuan_ttd":"bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09","signature_type":"vp_business_development_marketing","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAADfNJREFUeF7t3VuofOdZB+BfzcFqtDXRJG1UPNFUaCMlKkLbC09EBRGERqMSBS+selMPKFRbKaFaqKj1pp5A1KDGKFikECNWb1QQD5Q2XhiRVgvRVE00GtN67LzpWjIZ9+yZNaf9zswzsAn8sw7ver5v5jdrrW++9bx4ESBAgACBBgLPa1CDEggQIECAQASSTkCAAAECLQQEUotmUAQBAgQICCR9gAABAgRaCAikFs2gCAIECBAQSPoAAQIECLQQEEgtmkERBAgQICCQ9AECBAgQaCEgkFo0gyIIECBAQCDpAwQIECDQQkAgtWgGRRAgQICAQNIHCBAgQKCFgEBq0QyKIECAAAGBpA8QIECAQAsBgdSiGRRBgAABAgJJHyBAgACBFgICqUUzKIIAAQIEBJI+QIAAAQItBARSi2ZQBAECBAgIJH2AAAECBFoICKQWzaAIAgQIEBBI+gABAgQItBAQSC2aQREECBAgIJD0AQIECBBoISCQWjSDIggQIEBAIOkDBAgQINBCQCC1aAZFECBAgIBA0gcIECBAoIWAQGrRDIogQIAAAYGkDxAgQIBACwGB1KIZFEGAAAECAkkfIECAAIEWAgKpRTMoggABAgQEkj5AgAABAi0EBFKLZlAEAQIECAgkfYAAAQIEWggIpBbNoAgCBAgQEEj6AAECBAi0EBBILZpBEQQIECAgkPQBAgQIEGghIJBaNIMiCBAgQEAg6QMECBAg0EJAILVoBkUQIECAgEDSBwgQIECghYBAatEMiiBAgAABgaQPbCrw00m+Jcl1SaofLfaljn3rfy+oc9PjX7XeIfc1X8v8flfVMP7\/Vcstbn\/x2Gv9\/0nyu0m+ahWM\/09gmUDHDw2tdTiBx5LcckSBcjgZe9qHQAXXx+xjw7Z5GgIC6bjb8fdm30pfPbzJd32WUh8eF30zrm\/CjyZ52XHTqX5PAg8l+fK5Pjm\/m\/HzRjDtCf\/YNyuQrrYF70ryQJIX7Oks5aJQqX97Ksk9SX7nag\/f3s9QoL7QCKYzbPh1DlkgraN0+TJ\/keT2uUsRu7yXsixQ6k39B0m+dPvybYHAwQXGUHKmdHD63jsUSM9tn69I8s6Fyw3bGi0LlQ8mua1391AdgZ0L\/Pfw\/hJGO6c9\/g1u+2F7TAKbhs2yQPnPJL+Y5NuPCUGtBK5QQBhdIf4x7PpUAumlSR7Z4MxmDJtx2OrLk\/zlMTScGgkcmcB\/JbkmiTOjI2u4Q5Z7bIG0eLZymdVi2Hx1kocPiWtfBAg8K\/BEkhuFkd6wSuBYA0nYrGpZ\/59AD4FfSnLvUMqxfd70EDyjKnSQM2psh0rgCgTGL48+a64A\/9h2qZMcW4upl8DxCAij42mrFpUKpBbNoAgCJycgjE6uSfd\/QAJp\/8b2QODcBITRubX4jo5XIO0I0mYIEHhWYAyj+5N8MxMCUwQE0hQtyxIgcJnAOCXQk0luQkVgqoBAmipmeQIELhIYw6hmY7gWEYFNBATSJmrWIUBgXmAMo\/pvzcZwiq+fGh4+eGuS65fMzj\/luH32XqAFZUoXsiwBAosCxxxG35rkO5O8JMkNS57htK8W99krkPbVt2yXwNkJPJPk+cNRd5qfroKlZod45XAf67qhxnUDYByUUZce\/yXJe5O8IckfbtnCf5+kzq4eT\/KiLbd1squv20gnC+DACBCYLDD\/kL1DfYbcl+TuJJ8+BGE9Cn3KvscJlD+U5AOzJx7\/epIfmnzkm60wTiwrjFb4TWnQzZrCWgQInIrA+PiIOp5d3C961WwAxJuT3JHkhXP3n9b9XBrPZupRMDWB6x8NQ82fbgReAfixSQz2WKNR1m34NTZlEQIETlTg+5K8dcPLcxUUn7Th2UwFy18leXuSnz9C2\/FM8meTvPYI6z94yQLp4OR2SOCoBOYvz\/1jkpsvqf5vhktqF32u1NlM\/f3HcB\/lodl\/v+OoJNYv9meSfJvHbawPNi4pkKabWYPAOQiM9z3qWC8atPAnSe4cRqYtetTyH07yPbMb+TVc+pxe70\/yGcPxj4M+zun4tzpWgbQVn5UJnKTAeFY0BtEvJ\/m64R7P4mdGLVP3Rx6cXV77ppPUWP+gxvtFdab4meuvZklnSPoAAQKLAvOX5ypoLvrCWsv8eZIvxPccAfeLdtAhnCHtANEmCBypwCck+dtLBh1UKNUQ6boE5XWxgPtFO+wZAmmHmDZFoLnAZYMOqvS6b3Rjkn9rfhxdynO\/aMctIZB2DGpzBJoIrBp0MD9QodNMC034VpbhftFKoukLCKTpZtYg0E1g6qCDxUEL3Y6nez3uF+2phQTSnmBtlsCeBOq3Oz8+\/Pp\/6qCD+UELZg6Y3kDuF003m7SGQJrEZWECBxWoQQc1qKCm1Vn2Y9N1Bh38Q5JPGSp3eW6zJnS\/aDO3SWsJpElcFt6DwJuSfPHcdusDs37lXlPGnNtr1UwHNft0TS46ZdDB\/FnR988es\/Cj54a6g+N1v2gHiOtsQiCto2SZfQrMB1J92N42zOZcHwL1944kNZdaTVtzSq9Vgw62nelg1xOhnpL9lGNxv2iK1pbLCqQtAa2+F4F6YNpvzZ5r89nD0znHndQ8aH+X5PePLKSmDjrYFnWcBdvluc0l3S\/a3G7jNQXSxnRWPKBA3f+oS01fkuTFF4RUnU38XJLvPWBNy3a1zaCDbcufvzxXZ5cft+0Gz3T9epzFteajO3zrC6TDm9vjbgTGkPra2aizF8zd9K+zgrq8d\/+BAqrmeHtgy0EH24rMX55zVrS5ZvWbTx5Wry85Jkfd3HKjNQXSRmxWairwY0nuHUaUjX27PqB\/eDYB6Bt3XPP82Uhtuvbzz8Njs3e8q6WbG7\/Jj\/uvp6h6TRP4suHy8McPbVj39r5o2iYsvSsBgbQrSdvpKDAG1C07Km4+AMYQ+LUk37Cj7a+7mZ+Yhd93zS38tiTfve7KlntW4A3DI8yvG55++5tJXsPmagUE0tX623t\/gX9fuBdTZ0KPJPm8Kyp9\/sys5p6rD1Sv9QXqC0QFT51N1heMH5mtWiM9vRoICKQGjaCEdgKPzx6bvXhW9cHZw+ZuvYJKXzfMzFDv1fH9WqF0zRXUcsy7\/OPhkRllWF8yvibJu475gE6xdoF0iq3qmDYReE+Sly8MTngmSd1bOOSrznrq2\/uymRncJ5rWGu+be1jeE3ODFqZtxdIHERBIB2G2k6YCv5rk6xc+\/A91GawuF9VZzrL3YF0arL96DPhPNvXrXNY\/zQ0wqWl\/PqtzsWr7qIBA0hPOTaBG3L1+oe\/vY6h0\/V7q3Qsj\/i57z1UNdSmufv\/itZmAEXObubVZSyC1aQqF7FFgWQjdk+TBCfudGjIXbbqCp3439Auz4cZ3Dn\/1SPDFvzqD8lpPoAYl\/MAwwKNC\/TeGM9\/11rZUGwGB1KYpFLJjgWUh9JbZ6KofvGBfv7Jw+W7Ke2Ocqqc2O\/4w9xXDNEerDqtGyY3BNP9fIbVKLlkcMXff7AzzzatXs0RXgSlvuq7HoC4Co8CqEHpyblaHVX1\/MWRq3TvWDJltW0RIXS5oxNy2Pazp+qvelE3LVhaB\/xNYFkK1wKr+PQ4ceGo2cODG5qarQur2JDU0vR5RUeFZI8rqr56FVP9eQ9nrr471WF5fkOQrk3z+bCqoz5lN0fS5c7+7qkEL4zOejuV41LlCYNUbFiCBrgKLU\/dcVOf8rNd1eecbux7MhnWNIfXKJHcPQ9RvGH7IW\/OwXT98gNdAifkRfeN9rBpRWPeqahb1moy1hrnXb3Sens0D+K9DuFWAjQFXc71VEIwBVzOvT3k20\/xhVsjcNfw2qM4867EjVe9FIw\/HeqvOquXTNvSyWnMBgdS8gZT3\/wTqQ3TZj0Lrg+vR4Zs0uosF6im0NTijfuRbP\/69eRgefdNwllhPp63Jaj9xNsN6hVv9VbhtGnAVbvWqEKl9V4iOv6WqLxUViBV69W+PzeYi\/Oskf5bkt5P8qUY8LwGBdF7tfWxHe9lZ0Hi5zYwFV9uqFV4VbqsCrs6A6inAFTIPD6FztZXbezsBgdSuSRQ0CCwLo\/oW\/amUCBA4PQGBdHptekpHtDjSzbQ5p9S6joXAgoBA0iUIECBAoIWAQGrRDIogQIAAAYGkDxAgQIBACwGB1KIZFEGAAAECAkkfIECAAIEWAgKpRTMoggABAgQEkj5AgAABAi0EBFKLZlAEAQIECAgkfYAAAQIEWggIpBbNoAgCBAgQEEj6AAECBAi0EBBILZpBEQQIECAgkPQBAgQIEGghIJBaNIMiCBAgQEAg6QMECBAg0EJAILVoBkUQIECAgEDSBwgQIECghYBAatEMiiBAgAABgaQPECBAgEALAYHUohkUQYAAAQICSR8gQIAAgRYCAqlFMyiCAAECBASSPkCAAAECLQQEUotmUAQBAgQICCR9gAABAgRaCAikFs2gCAIECBAQSPoAAQIECLQQEEgtmkERBAgQICCQ9AECBAgQaCEgkFo0gyIIECBAQCDpAwQIECDQQkAgtWgGRRAgQICAQNIHCBAgQKCFgEBq0QyKIECAAAGBpA8QIECAQAsBgdSiGRRBgAABAgJJHyBAgACBFgICqUUzKIIAAQIEBJI+QIAAAQItBARSi2ZQBAECBAgIJH2AAAECBFoICKQWzaAIAgQIEBBI+gABAgQItBAQSC2aQREECBAgIJD0AQIECBBoISCQWjSDIggQIEBAIOkDBAgQINBCQCC1aAZFECBAgIBA0gcIECBAoIWAQGrRDIogQIAAgY8ATVK3phXlOToAAAAASUVORK5CYII="}
INFO - 2025-06-26 15:18:55 --> Canvas signature saved temporarily: temp_685d026fe0ea0.png
INFO - 2025-06-26 15:18:55 --> Signature by: vp_business_development_marketing
INFO - 2025-06-26 15:18:55 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 15:18:55 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 15:18:55 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 901
ERROR - 2025-06-26 15:18:55 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 901
ERROR - 2025-06-26 15:18:58 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:18:58 --> Config Class Initialized
INFO - 2025-06-26 15:18:58 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:18:58 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:18:58 --> Utf8 Class Initialized
INFO - 2025-06-26 15:18:58 --> URI Class Initialized
INFO - 2025-06-26 15:18:58 --> Router Class Initialized
INFO - 2025-06-26 15:18:58 --> Output Class Initialized
INFO - 2025-06-26 15:18:58 --> Security Class Initialized
DEBUG - 2025-06-26 15:18:58 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:18:58 --> Input Class Initialized
INFO - 2025-06-26 15:18:58 --> Language Class Initialized
INFO - 2025-06-26 15:18:58 --> Loader Class Initialized
INFO - 2025-06-26 15:18:58 --> Helper loaded: url_helper
INFO - 2025-06-26 15:18:58 --> Helper loaded: form_helper
INFO - 2025-06-26 15:18:58 --> Helper loaded: file_helper
INFO - 2025-06-26 15:18:58 --> Helper loaded: security_helper
INFO - 2025-06-26 15:18:58 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:18:58 --> Helper loaded: date_helper
INFO - 2025-06-26 15:18:58 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:18:58 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:18:58 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:18:58 --> Helper loaded: log_helper
INFO - 2025-06-26 15:18:58 --> Database Driver Class Initialized
INFO - 2025-06-26 15:19:04 --> Email Class Initialized
DEBUG - 2025-06-26 15:19:04 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:19:04 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:19:04 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:19:04 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:19:04 --> Cart Class Initialized
INFO - 2025-06-26 15:19:04 --> Upload Class Initialized
INFO - 2025-06-26 15:19:04 --> Model "M_App" initialized
INFO - 2025-06-26 15:19:04 --> Controller Class Initialized
INFO - 2025-06-26 15:19:04 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:19:04 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:19:04 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 15:19:04 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 15:19:04 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 15:19:04 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 15:19:04 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 15:19:04 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 15:19:04 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 15:19:04 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 15:19:04 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 15:19:04 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 15:19:04 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 15:19:04 --> Final output sent to browser
DEBUG - 2025-06-26 15:19:04 --> Total execution time: 5.5741
ERROR - 2025-06-26 15:19:03 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:19:03 --> Config Class Initialized
INFO - 2025-06-26 15:19:03 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:19:03 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:19:03 --> Utf8 Class Initialized
INFO - 2025-06-26 15:19:03 --> URI Class Initialized
INFO - 2025-06-26 15:19:03 --> Router Class Initialized
INFO - 2025-06-26 15:19:03 --> Output Class Initialized
INFO - 2025-06-26 15:19:03 --> Security Class Initialized
DEBUG - 2025-06-26 15:19:03 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:19:03 --> Input Class Initialized
INFO - 2025-06-26 15:19:03 --> Language Class Initialized
INFO - 2025-06-26 15:19:03 --> Loader Class Initialized
INFO - 2025-06-26 15:19:03 --> Helper loaded: url_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: form_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: file_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: security_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: date_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: log_helper
INFO - 2025-06-26 15:19:03 --> Database Driver Class Initialized
INFO - 2025-06-26 15:19:03 --> Email Class Initialized
DEBUG - 2025-06-26 15:19:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:19:03 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:19:03 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:19:03 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:19:03 --> Cart Class Initialized
INFO - 2025-06-26 15:19:03 --> Upload Class Initialized
INFO - 2025-06-26 15:19:03 --> Model "M_App" initialized
INFO - 2025-06-26 15:19:03 --> Controller Class Initialized
INFO - 2025-06-26 15:19:03 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:19:03 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:19:03 --> Final output sent to browser
DEBUG - 2025-06-26 15:19:03 --> Total execution time: 0.0211
ERROR - 2025-06-26 15:19:03 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:19:03 --> Config Class Initialized
INFO - 2025-06-26 15:19:03 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:19:03 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:19:03 --> Utf8 Class Initialized
INFO - 2025-06-26 15:19:03 --> URI Class Initialized
INFO - 2025-06-26 15:19:03 --> Router Class Initialized
INFO - 2025-06-26 15:19:03 --> Output Class Initialized
INFO - 2025-06-26 15:19:03 --> Security Class Initialized
DEBUG - 2025-06-26 15:19:03 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:19:03 --> Input Class Initialized
INFO - 2025-06-26 15:19:03 --> Language Class Initialized
INFO - 2025-06-26 15:19:03 --> Loader Class Initialized
INFO - 2025-06-26 15:19:03 --> Helper loaded: url_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: form_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: file_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: security_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: date_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: log_helper
INFO - 2025-06-26 15:19:03 --> Database Driver Class Initialized
INFO - 2025-06-26 15:19:03 --> Email Class Initialized
DEBUG - 2025-06-26 15:19:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:19:03 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:19:03 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:19:03 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:19:03 --> Cart Class Initialized
INFO - 2025-06-26 15:19:03 --> Upload Class Initialized
INFO - 2025-06-26 15:19:03 --> Model "M_App" initialized
INFO - 2025-06-26 15:19:03 --> Controller Class Initialized
INFO - 2025-06-26 15:19:03 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:19:03 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:19:03 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:19:03 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:19:03 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:19:03 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:19:03 --> Final output sent to browser
DEBUG - 2025-06-26 15:19:03 --> Total execution time: 0.0404
ERROR - 2025-06-26 15:19:03 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:19:03 --> Config Class Initialized
INFO - 2025-06-26 15:19:03 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:19:03 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:19:03 --> Utf8 Class Initialized
INFO - 2025-06-26 15:19:03 --> URI Class Initialized
INFO - 2025-06-26 15:19:03 --> Router Class Initialized
INFO - 2025-06-26 15:19:03 --> Output Class Initialized
INFO - 2025-06-26 15:19:03 --> Security Class Initialized
DEBUG - 2025-06-26 15:19:03 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:19:03 --> Input Class Initialized
INFO - 2025-06-26 15:19:03 --> Language Class Initialized
INFO - 2025-06-26 15:19:03 --> Loader Class Initialized
INFO - 2025-06-26 15:19:03 --> Helper loaded: url_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: form_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: file_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: security_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: date_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:19:03 --> Helper loaded: log_helper
INFO - 2025-06-26 15:19:03 --> Database Driver Class Initialized
INFO - 2025-06-26 15:19:03 --> Email Class Initialized
DEBUG - 2025-06-26 15:19:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:19:03 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:19:03 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:19:03 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:19:03 --> Cart Class Initialized
INFO - 2025-06-26 15:19:03 --> Upload Class Initialized
INFO - 2025-06-26 15:19:03 --> Model "M_App" initialized
INFO - 2025-06-26 15:19:03 --> Controller Class Initialized
INFO - 2025-06-26 15:19:03 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:19:03 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:19:03 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:19:03 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:19:03 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:19:03 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:19:09 --> Final output sent to browser
DEBUG - 2025-06-26 15:19:09 --> Total execution time: 5.5764
ERROR - 2025-06-26 15:19:08 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:19:08 --> Config Class Initialized
INFO - 2025-06-26 15:19:08 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:19:08 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:19:08 --> Utf8 Class Initialized
INFO - 2025-06-26 15:19:08 --> URI Class Initialized
INFO - 2025-06-26 15:19:08 --> Router Class Initialized
INFO - 2025-06-26 15:19:08 --> Output Class Initialized
INFO - 2025-06-26 15:19:08 --> Security Class Initialized
DEBUG - 2025-06-26 15:19:08 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:19:08 --> Input Class Initialized
INFO - 2025-06-26 15:19:08 --> Language Class Initialized
INFO - 2025-06-26 15:19:08 --> Loader Class Initialized
INFO - 2025-06-26 15:19:08 --> Helper loaded: url_helper
INFO - 2025-06-26 15:19:08 --> Helper loaded: form_helper
INFO - 2025-06-26 15:19:08 --> Helper loaded: file_helper
INFO - 2025-06-26 15:19:08 --> Helper loaded: security_helper
INFO - 2025-06-26 15:19:08 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:19:08 --> Helper loaded: date_helper
INFO - 2025-06-26 15:19:08 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:19:08 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:19:08 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:19:08 --> Helper loaded: log_helper
INFO - 2025-06-26 15:19:08 --> Database Driver Class Initialized
INFO - 2025-06-26 15:19:08 --> Email Class Initialized
DEBUG - 2025-06-26 15:19:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:19:08 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:19:08 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:19:08 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:19:08 --> Cart Class Initialized
INFO - 2025-06-26 15:19:08 --> Upload Class Initialized
INFO - 2025-06-26 15:19:08 --> Model "M_App" initialized
INFO - 2025-06-26 15:19:08 --> Controller Class Initialized
INFO - 2025-06-26 15:19:08 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:19:08 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:19:08 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:19:08 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:19:08 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:19:08 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:19:08 --> Final output sent to browser
DEBUG - 2025-06-26 15:19:08 --> Total execution time: 0.0418
ERROR - 2025-06-26 15:19:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:19:12 --> Config Class Initialized
INFO - 2025-06-26 15:19:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:19:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:19:12 --> Utf8 Class Initialized
INFO - 2025-06-26 15:19:12 --> URI Class Initialized
INFO - 2025-06-26 15:19:12 --> Router Class Initialized
INFO - 2025-06-26 15:19:12 --> Output Class Initialized
INFO - 2025-06-26 15:19:12 --> Security Class Initialized
DEBUG - 2025-06-26 15:19:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:19:12 --> Input Class Initialized
INFO - 2025-06-26 15:19:12 --> Language Class Initialized
INFO - 2025-06-26 15:19:12 --> Loader Class Initialized
INFO - 2025-06-26 15:19:12 --> Helper loaded: url_helper
INFO - 2025-06-26 15:19:12 --> Helper loaded: form_helper
INFO - 2025-06-26 15:19:12 --> Helper loaded: file_helper
INFO - 2025-06-26 15:19:12 --> Helper loaded: security_helper
INFO - 2025-06-26 15:19:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:19:12 --> Helper loaded: date_helper
INFO - 2025-06-26 15:19:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:19:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:19:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:19:12 --> Helper loaded: log_helper
INFO - 2025-06-26 15:19:12 --> Database Driver Class Initialized
INFO - 2025-06-26 15:19:12 --> Email Class Initialized
DEBUG - 2025-06-26 15:19:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:19:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:19:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:19:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:19:12 --> Cart Class Initialized
INFO - 2025-06-26 15:19:12 --> Upload Class Initialized
INFO - 2025-06-26 15:19:12 --> Model "M_App" initialized
INFO - 2025-06-26 15:19:12 --> Controller Class Initialized
INFO - 2025-06-26 15:19:12 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:19:12 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:19:12 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:19:12 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:19:12 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:19:12 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:19:12 --> Submit signature started with data: {"id_pengajuan_ttd":"bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09","signature_type":"vp_business_development_marketing","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAADE9JREFUeF7t3curJVcVB+CVjklrYjQGjTP9B1RQ0Ix8IcGJiLTgSEEciROHOtAg0UEcC+JIBB0JBhEnEsRWR1FQUP8AdeSLmJgYTUzUu+FUqK7UvefUvfVYe9fXELrTOXfvtb+17\/mlHrfObeEXAQIECBBIIHBbghqUQIAAAQIEQiDZBAQIECCQQkAgpWiDIggQIEBAINkDBAgQIJBCQCClaIMiCBAgQEAg2QMECBAgkEJAIKVogyIIECBAQCDZAwQIECCQQkAgpWiDIggQIEBAINkDBAgQIJBCQCClaIMiCBAgQEAg2QMECBAgkEJAIKVogyIIECBAQCDZAwQIECCQQkAgpWiDIggQIEBAINkDBAgQIJBCQCClaIMiCBAgQEAg2QMECBAgkEJAIKVogyIIECBAQCDZAwQIECCQQkAgpWiDIggQIEBAINkDBAgQIJBCQCClaIMiCBAgQEAg2QMECBAgkEJAIKVogyIIECBAQCDZAwQIECCQQkAgpWiDIggQIEBAINkDBAgQIJBCQCClaIMiCBAgQEAg2QMECBAgkEJAIKVogyIIECBAQCDZAwQIECCQQkAgpWiDIggQIEBAINkDBAgQIJBCQCClaIMiCBAgQEAg2QMECBAgkEJAIKVogyIIzCLw38Mo5fdXzDKiQQisKCCQVsQ2VdMCT0XE3RFRvqf631dbf4+9KJya3ndNLW7rb5amMC2mGYG3R8TjEXEtYcBMRfY9PlXM6zcTsFk3ozfxigIlXN7RC5hu6svs\/\/\/16i5\/LqfHfhURD6y0njJfV3eZvxyZvW6luU1DYFGBy3xDLlqQwQlMEHjucDqq28dT9\/MwXLqAKeHy6wl1LP3SFyLi9kEQlqM3vwg0JTD1G7ipxVtMeoH\/DI5qju3XsYD5Z0S8Nv1KxwvsHw2VV5R\/7wdTpctSNoFxgWPf4NwILCVwIyK+ewicbo5j+7ELnPJ7CZrXLFXchuP+ICI+NDgt98Oz04If3rAmUxNYReDYG8AqRZikSYFfRkS5OaA7tXTKXusCpxwJlFNm72xSZnxR5W64\/mm4YuG03I42gKXeensqDwJTBP7Ru825fN2xwOmfTiuB87GIeHTKhI2+dnhazm3ajTbaso4LHHsTOT6CV7QsUK7hdNcsju2V\/um08iZ7R8swV1zb3w\/Xtfp3yzkauiKqL69f4NibTP0rtIJjAjcj4t29I5zz9kQ\/cMpdX9ePDey\/v0xgeFrOTQo2CYGegEDaz3Z4\/nC0M3ySwFCgBE\/559mIuGc\/PIut9Atn14IeHtykUAL9zsVmNDCBSgUEUqWNu6Ds8mZ37EaC\/s0Dnnm2zB4YXhtyk8IyzkZtSEAg1dnMpyPirpHH2px3tFNOFfk\/8uV7PXanXPk719OWtzdDAwIC6fQm9u8SG3vjfzIi7jt9uAtfWW55fusgcE65tvPziHjfTDUY5jSB7saPfn9cGzrNzqsI3CIgkE7fEBcFUn+U8rqLwumyj7vp5vd\/3Kf3bKlXDq8LlXmckltK27i7ERBI87X6iYi494Sfxxmb0R1s8\/VhyZHGrgt9LSI+u+SkxiawFwGBtEynu3DqRu\/uXPvt4ekFy8xq1CUEXBdaQtWYBEYEBJJtQeDlAq4L2RUENhAQSBugmzKlgOtCKduiqD0JCKQ9ddtaxwTGrgs9dPY5S1\/BRYDAugICaV1vs+UQcF0oRx9UQeAWAYFkQ+xFwHWhvXTaOqsVEEjVtk7hJwiUj7f4yOBWfD8vdAKclxDYQkAgbaFuzqUFXBdaWtj4BBYQEEgLoBpyE4GxEPJU7U1aYVIClxMQSJdz81U5BMZuTijB5AnmOfqjCgKTBATSJK7NXzw8CugK2tN1ke7jNTzMdPPtqAAC8woIpHk9lxrtkYj43JHBWw6l8uGC5ainv19bXu9S+8i4BFILCKTU7YnHIuIDvTfir0bE50dK7o6cWnqTdodc7r2pOgKzCwik2UlnGfAynzbaSiiNrf3HEfHgLLIGIUAgrYBAyteafrBMfSP+d0RcPyyppt66Qy7fPlQRgdUFanrTWh1ngwnnOMr5Se9TYzP31x1yG2wwUxLILJD5DSuz2xK1zRFG\/bq6D\/27GRHvX6LgS4zpDrlLoPkSAnsREEh5Ot19iN+1GUvqQql8bPorZxx3ylDukJui5bUEdiwgkHI0\/6cR8Z6I+FlEvHfmkuY+8jqlvKci4h63aZ9C5TUECHQCAinHXuhCY6l+rBFKY0\/TLkdo34+IGzmYVUGAQGaBpd4AM685Y23dqbUl+7HEHXjlxoRS8\/AHVr8VEZ\/KCK0mAgTyCiz5Bph31fkqWyOQyqrnuANveHdcGbelH8jNtztURGAnAgIpR6PXCqRutVPvwBt7hl75u9tz8KmCAIEWBARSji6uHUjdUU35fewOvG9GxCdHTsWVOoVQjj2jCgLNCQikHC3tAql\/BLPGxyj0b3Yofy63nA+vB5VTdHfkYFIFAQItCwikPN0dhlK\/su5nlOY8Ohn7IdXuyOnZiHh1HhqVECCwBwGBlLvL54VGFxxPRsR9E5YwFnrl74ZHR3+MiDdPGNdLCRAgcGUBgXRlwlUHeCIi7h2cVjv1NF8XRl0AjX2q6scj4tu9FX0iIr6z6gpNRoDAbgUEUv2tH\/tZoItWdUrP\/xARbzoM4pbu+veIFRCoQuCUN6cqFqLIlwQuOs03td\/l6QvdkZRgsskIEFhUYOob1KLFGDytQP\/nkOyZtG1SGIG6Bby51N2\/Nat\/OCK+eJiwnCYcuwa1Zj3mIkCgMQGB1FhDV1iOo6UVkE1BYI8CAmmPXb\/6mh+PiHcdhvlXRNx19SGNQIDA3gUE0t53wNXWv8bHWlytQl9NgEA1AgKpmlalLfTPEXH\/obq\/RMQb01aqMAIEUgsIpNTtqao4R0tVtUuxBPIJCKR8Pam5ovIMvFcdFvCLiHig5sWonQCBdQUE0rree5mt\/5ii8gRxvwgQIHBUQCAdJfKCSwqUJ0Z0Tyf\/8tkDXB+65Di+jACBnQgIpJ00esNlOlraEN\/UBGoSEEg1daveWocfgf7X3p159a5K5QQIzCogkGblNNgRgXJb+Bt6r\/HAVluGAIGXBASSzbCVgKOmreTNSyCpgEBK2pgdleWoaUfNtlQCFwkIJPsjk0D\/qMnpvEydUQuBFQQE0grIppgsIJgmk\/kCAvULCKT6e9jyCgRTy921NgIDAYFkS9QgIJhq6JIaCVxRQCBdEdCXryogmFblNhmBdQUE0rreZptHQDDN42gUAqkEBFKqdihmooBgmgjm5QQyCwikzN1R26kCgulUKa8jkFhAICVujtImCwimyWS+gEAeAYGUpxcqmU9AMM1naSQCqwkIpNWoTbSBwDCY3hYRv9ugDlMSIHCCgEA6AclLqhcYPsj1+Yi4Xv2qLIBAYwICqbGGWs6FAj+KiAcjor\/v\/zb4SAyEBAhsJCCQNoI37eYC5UMCX9+rojzM9bGI+ODmlSmAwE4FBNJOG2\/Ztwg8FxF3DsLpGiMCBNYVEEjrepstt8BbIuI3vVN6j0bER3OXrDoC7QgIpHZ6aSXzCpRTeOWXz2Wa19VoBM4VEEg2B4HzBfqfZluuOd0PiwCB5QQE0nK2Rm5HoH\/buO+ZdvpqJckEfHMla4hy0gp87+z60o3eabzPRMQ30larMAIVCgikCpum5E0Fhj9k6xrTpu0weUsCAqmlblrLmgKfPrum9PXeHXkvRsQLvQL+FBG\/j4ibvb\/70poFmotAbQICqbaOqTebwDMRcXdECKRsnVFPdQICqbqWKZgAAQJtCgikNvtqVQQIEKhOQCBV1zIFEyBAoE0BgdRmX62KAAEC1QkIpOpapmACBAi0KSCQ2uyrVREgQKA6AYFUXcsUTIAAgTYFBFKbfbUqAgQIVCcgkKprmYIJECDQpoBAarOvVkWAAIHqBARSdS1TMAECBNoUEEht9tWqCBAgUJ2AQKquZQomQIBAmwICqc2+WhUBAgSqExBI1bVMwQQIEGhTQCC12VerIkCAQHUCAqm6limYAAECbQoIpDb7alUECBCoTkAgVdcyBRMgQKBNAYHUZl+tigABAtUJCKTqWqZgAgQItCkgkNrsq1URIECgOgGBVF3LFEyAAIE2BQRSm321KgIECFQnIJCqa5mCCRAg0KaAQGqzr1ZFgACB6gQEUnUtUzABAgTaFBBIbfbVqggQIFCdwP8Bi4hJpjV8mbgAAAAASUVORK5CYII="}
INFO - 2025-06-26 15:19:12 --> Canvas signature saved temporarily: temp_685d0280ae4b5.png
INFO - 2025-06-26 15:19:12 --> Signature by: vp_business_development_marketing
INFO - 2025-06-26 15:19:12 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 15:19:12 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 15:19:12 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 901
ERROR - 2025-06-26 15:19:12 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 901
ERROR - 2025-06-26 15:27:07 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:07 --> Config Class Initialized
INFO - 2025-06-26 15:27:07 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:07 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:07 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:07 --> URI Class Initialized
INFO - 2025-06-26 15:27:07 --> Router Class Initialized
INFO - 2025-06-26 15:27:07 --> Output Class Initialized
INFO - 2025-06-26 15:27:07 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:07 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:07 --> Input Class Initialized
INFO - 2025-06-26 15:27:07 --> Language Class Initialized
INFO - 2025-06-26 15:27:07 --> Loader Class Initialized
INFO - 2025-06-26 15:27:07 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:07 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:07 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:07 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:07 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:07 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:07 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:07 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:07 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:07 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:07 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:07 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:07 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:07 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:07 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:07 --> Cart Class Initialized
INFO - 2025-06-26 15:27:07 --> Upload Class Initialized
INFO - 2025-06-26 15:27:07 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:07 --> Controller Class Initialized
INFO - 2025-06-26 15:27:07 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:27:07 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:07 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 15:27:07 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 15:27:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 15:27:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 15:27:07 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 15:27:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 15:27:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 15:27:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 15:27:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 15:27:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 15:27:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 15:27:07 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:07 --> Total execution time: 0.0647
ERROR - 2025-06-26 15:27:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:12 --> Config Class Initialized
INFO - 2025-06-26 15:27:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:12 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:12 --> URI Class Initialized
INFO - 2025-06-26 15:27:12 --> Router Class Initialized
INFO - 2025-06-26 15:27:12 --> Output Class Initialized
INFO - 2025-06-26 15:27:12 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:12 --> Input Class Initialized
INFO - 2025-06-26 15:27:12 --> Language Class Initialized
INFO - 2025-06-26 15:27:12 --> Loader Class Initialized
INFO - 2025-06-26 15:27:12 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:12 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:12 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:12 --> Cart Class Initialized
INFO - 2025-06-26 15:27:12 --> Upload Class Initialized
INFO - 2025-06-26 15:27:12 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:12 --> Controller Class Initialized
INFO - 2025-06-26 15:27:12 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:27:12 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:27:12 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:27:12 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:27:12 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:27:12 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:12 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:12 --> Total execution time: 0.0396
ERROR - 2025-06-26 15:27:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:12 --> Config Class Initialized
INFO - 2025-06-26 15:27:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:12 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:12 --> URI Class Initialized
INFO - 2025-06-26 15:27:12 --> Router Class Initialized
INFO - 2025-06-26 15:27:12 --> Output Class Initialized
INFO - 2025-06-26 15:27:12 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:12 --> Input Class Initialized
INFO - 2025-06-26 15:27:12 --> Language Class Initialized
INFO - 2025-06-26 15:27:12 --> Loader Class Initialized
INFO - 2025-06-26 15:27:12 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:12 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:12 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:12 --> Cart Class Initialized
INFO - 2025-06-26 15:27:12 --> Upload Class Initialized
INFO - 2025-06-26 15:27:12 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:12 --> Controller Class Initialized
INFO - 2025-06-26 15:27:12 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:27:12 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:27:12 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:12 --> Total execution time: 0.0181
ERROR - 2025-06-26 15:27:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:12 --> Config Class Initialized
INFO - 2025-06-26 15:27:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:12 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:12 --> URI Class Initialized
INFO - 2025-06-26 15:27:12 --> Router Class Initialized
INFO - 2025-06-26 15:27:12 --> Output Class Initialized
INFO - 2025-06-26 15:27:12 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:12 --> Input Class Initialized
INFO - 2025-06-26 15:27:12 --> Language Class Initialized
INFO - 2025-06-26 15:27:12 --> Loader Class Initialized
INFO - 2025-06-26 15:27:12 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:12 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:12 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:12 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:12 --> Cart Class Initialized
INFO - 2025-06-26 15:27:12 --> Upload Class Initialized
INFO - 2025-06-26 15:27:12 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:12 --> Controller Class Initialized
INFO - 2025-06-26 15:27:12 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:27:12 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:27:12 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:27:12 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:27:12 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:27:12 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:12 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:12 --> Total execution time: 0.0305
ERROR - 2025-06-26 15:27:23 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:23 --> Config Class Initialized
INFO - 2025-06-26 15:27:23 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:23 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:23 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:23 --> URI Class Initialized
INFO - 2025-06-26 15:27:23 --> Router Class Initialized
INFO - 2025-06-26 15:27:23 --> Output Class Initialized
INFO - 2025-06-26 15:27:23 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:23 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:23 --> Input Class Initialized
INFO - 2025-06-26 15:27:23 --> Language Class Initialized
INFO - 2025-06-26 15:27:23 --> Loader Class Initialized
INFO - 2025-06-26 15:27:23 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:23 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:23 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:23 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:23 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:23 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:23 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:23 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:23 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:23 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:23 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:23 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:23 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:23 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:23 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:23 --> Cart Class Initialized
INFO - 2025-06-26 15:27:23 --> Upload Class Initialized
INFO - 2025-06-26 15:27:23 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:23 --> Controller Class Initialized
INFO - 2025-06-26 15:27:23 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:27:23 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:23 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 15:27:23 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 15:27:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 15:27:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 15:27:23 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 15:27:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 15:27:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 15:27:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 15:27:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 15:27:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 15:27:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 15:27:23 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:23 --> Total execution time: 0.0849
ERROR - 2025-06-26 15:27:28 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:28 --> Config Class Initialized
INFO - 2025-06-26 15:27:28 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:28 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:28 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:28 --> URI Class Initialized
INFO - 2025-06-26 15:27:28 --> Router Class Initialized
INFO - 2025-06-26 15:27:28 --> Output Class Initialized
INFO - 2025-06-26 15:27:28 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:28 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:28 --> Input Class Initialized
INFO - 2025-06-26 15:27:28 --> Language Class Initialized
INFO - 2025-06-26 15:27:28 --> Loader Class Initialized
INFO - 2025-06-26 15:27:28 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:28 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:28 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:28 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:28 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:28 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:28 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:28 --> Cart Class Initialized
INFO - 2025-06-26 15:27:28 --> Upload Class Initialized
INFO - 2025-06-26 15:27:28 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:28 --> Controller Class Initialized
INFO - 2025-06-26 15:27:28 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:27:28 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:27:28 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:28 --> Total execution time: 0.0348
ERROR - 2025-06-26 15:27:28 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:28 --> Config Class Initialized
INFO - 2025-06-26 15:27:28 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:28 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:28 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:28 --> URI Class Initialized
INFO - 2025-06-26 15:27:28 --> Router Class Initialized
INFO - 2025-06-26 15:27:28 --> Output Class Initialized
INFO - 2025-06-26 15:27:28 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:28 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:28 --> Input Class Initialized
INFO - 2025-06-26 15:27:28 --> Language Class Initialized
INFO - 2025-06-26 15:27:28 --> Loader Class Initialized
INFO - 2025-06-26 15:27:28 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:28 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:28 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:28 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:28 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:28 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:28 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:28 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:28 --> Cart Class Initialized
INFO - 2025-06-26 15:27:28 --> Upload Class Initialized
INFO - 2025-06-26 15:27:28 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:28 --> Controller Class Initialized
INFO - 2025-06-26 15:27:28 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:27:28 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:27:28 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:27:28 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:27:28 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:27:28 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:28 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:28 --> Total execution time: 0.0529
ERROR - 2025-06-26 15:27:29 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:29 --> Config Class Initialized
INFO - 2025-06-26 15:27:29 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:29 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:29 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:29 --> URI Class Initialized
INFO - 2025-06-26 15:27:29 --> Router Class Initialized
INFO - 2025-06-26 15:27:29 --> Output Class Initialized
INFO - 2025-06-26 15:27:29 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:29 --> Input Class Initialized
INFO - 2025-06-26 15:27:29 --> Language Class Initialized
INFO - 2025-06-26 15:27:29 --> Loader Class Initialized
INFO - 2025-06-26 15:27:29 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:29 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:29 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:29 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:29 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:29 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:29 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:29 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:29 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:29 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:29 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:29 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:29 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:29 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:29 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:29 --> Cart Class Initialized
INFO - 2025-06-26 15:27:29 --> Upload Class Initialized
INFO - 2025-06-26 15:27:29 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:29 --> Controller Class Initialized
INFO - 2025-06-26 15:27:29 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:27:29 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:27:29 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:27:29 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:27:29 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:27:29 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:29 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:29 --> Total execution time: 0.0546
ERROR - 2025-06-26 15:27:34 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:34 --> Config Class Initialized
INFO - 2025-06-26 15:27:34 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:34 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:34 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:34 --> URI Class Initialized
INFO - 2025-06-26 15:27:34 --> Router Class Initialized
INFO - 2025-06-26 15:27:34 --> Output Class Initialized
INFO - 2025-06-26 15:27:34 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:34 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:34 --> Input Class Initialized
INFO - 2025-06-26 15:27:34 --> Language Class Initialized
INFO - 2025-06-26 15:27:34 --> Loader Class Initialized
INFO - 2025-06-26 15:27:34 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:34 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:34 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:34 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:34 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:34 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:34 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:34 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:34 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:34 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:34 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:34 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:34 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:34 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:34 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:34 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:34 --> Cart Class Initialized
INFO - 2025-06-26 15:27:34 --> Upload Class Initialized
INFO - 2025-06-26 15:27:34 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:34 --> Controller Class Initialized
INFO - 2025-06-26 15:27:34 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:27:34 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:27:34 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:27:34 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:27:34 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:27:34 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:34 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:34 --> Total execution time: 0.2082
ERROR - 2025-06-26 15:27:37 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:37 --> Config Class Initialized
INFO - 2025-06-26 15:27:37 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:37 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:37 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:37 --> URI Class Initialized
INFO - 2025-06-26 15:27:37 --> Router Class Initialized
INFO - 2025-06-26 15:27:37 --> Output Class Initialized
INFO - 2025-06-26 15:27:37 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:37 --> Input Class Initialized
INFO - 2025-06-26 15:27:37 --> Language Class Initialized
INFO - 2025-06-26 15:27:37 --> Loader Class Initialized
INFO - 2025-06-26 15:27:37 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:37 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:37 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:37 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:37 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:37 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:37 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:37 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:37 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:37 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:37 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:37 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:37 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:37 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:37 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:37 --> Cart Class Initialized
INFO - 2025-06-26 15:27:37 --> Upload Class Initialized
INFO - 2025-06-26 15:27:37 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:37 --> Controller Class Initialized
INFO - 2025-06-26 15:27:37 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:27:37 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:27:37 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:27:37 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:27:37 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:27:37 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:37 --> Submit signature started with data: {"id_pengajuan_ttd":"bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09","signature_type":"vp_business_development_marketing","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAD1RJREFUeF7tnWvILlUVx\/+aZsdumqaoiUkRds+EwsLKL0kXrD5IGYFZlJb6QYqKilLohhQGamVBFEQX+lAJSZcPYlJSUNGdoKIwjZOXpEy71yzP3radM\/M8e+bZzzxrZv8G5PU978yetX5rzfxn3w8QBwQgAAEIQMABgQMc2IAJEIAABCAAASFIJAEEIAABCLgggCC5CANGQAACEIAAgkQOQAACEICACwIIkoswYAQEIAABCCBI5AAEIAABCLgggCC5CANGQAACEIAAgkQOQAACEICACwIIkoswYAQEIAABCCBI5AAEIAABCLgggCC5CANGQAACEIAAgkQOQAACEICACwIIkoswYAQEIAABCCBI5AAEIAABCLgggCC5CANGQAACEIAAgkQOQAACEICACwIIkoswYAQEIAABCCBI5AAEIAABCLgggCC5CANGQAACEIAAgkQOQAACEICACwIIkoswYAQEIAABCCBI5AAEIAABCLgggCC5CANGQAACEIAAgkQOQAACEICACwIIkoswYAQEIAABCCBI5AAEIAABCLgggCC5CANGQAACEIAAgkQOQAACEICACwIIkoswYAQEIAABCCBI5AAEIAABCLgggCC5CANGQAACEIAAgkQOQAACEICACwIIkoswYAQEIAABCCBI5AAEIAABCLgggCC5CANGQAACEIAAgkQOQAACEICACwIIkoswYAQEIAABCCBI5AAEIAABCLgggCC5CANGQAACEIAAgkQOQAACEICACwIIkoswYAQEIAABCCBI5AAEhhPYK+kISQcml9qzxPM0nCVXQOA+AjxAJAMEugn8OwjM0Gdk6PnwhwAEAgEeHlIBAtK\/Qm2n63n4bwLoP5Jul3R0B7R4Hs8UGQWBkQR4eEaC47LZEvijpCN7PsiiqNwm6agBHlptyprv7Pq0GW9AEZwKAQggSOTAkgncJOnYkU1vpbnwrJUmSnmLI8BDsriQLtqhVzficqmkYyQdlHg6hzyeg42LTh6c809gyEOStqUP9azdvm6\/D7n30PuVOD\/a2PezxD0oYzsELGb232slfWo7t7i31K5+I+uPekByT5rxthgAil4WgVxROFvSZ5fl+sbeIFjDEPZ9hHT9e\/rxE\/++asCB9eEcPMycjc+2AQ5m0w8knSIp\/h4LNpvSWtzGN6QACCydQK4greNggnV+I1qPk3R4eDnEskvdY50N8avYXgR3S\/qDpO9Juir8XHc9f98tgX8mNYs+8bEY3yLp+N2aep\/4mAhZbSgKKLWhHQeG28+bwFRiMZTS0xsReaGkkyWd0IjKIyU9WNKe8NVpL4H2RMSxvthLxF4s\/5B0p6RfSbpG0geHGs352QTWzfGJHxdp01d24Vs+MR1RlwrQryU9dsv3pngILJrA2Jf43KC8uWlaOTO8MB4u6ZAV805yfKM2lkNp3zk5c3x20eSW78H\/z7RanDXDpX1H1IrGkOQaCHQQqEWQxgT\/GZIukGQ\/bVTXoaF5ZpMlYmqojfUJUBRxD01uY\/LhnDBAIu3zik12Y8rjGghAoEUAQSqfEtuojf25EcZrJb2yvLkbl7hKgOyFvZSO\/fYoU56djVOHAiBwfwI8VD4yYkxtzF6Qf5P0Q0nPntCNWgQoRdoe9cdqDBMmHLeqhwCCNK9YX9KMHjwvDPJY1eFvfR2\/lfQ6Sddv6GKNAhSR\/UbSieEX+oo2TCQuh8A6AgjSOkLz+PsZzXYIVzR9HI9eMx\/HBg\/c2vSJXd24ZeLWddQsQCmPdF6RMZl6ntM8Mg8rIVCQAIJUEKbTor4dhs8\/aMXqGH2TU5fUB5QbnvYEVwYu5JLjPAhsSABB2hDgTC+Pc2nWmb+rfqp1dm3r7+kEV3s2aKbbFmnKhUAHAQSpjrSIqyC049319f8OSRcO6Ke6SNLXZ44xXX\/O\/j\/ONWLwwswDi\/nzIoAgzSteQ6ztqgXZF\/\/YSajPlfSJQv1UQ\/zY9rmxic7YnJvMNUKMtk2e8iHQIoAgLSclhtSCSnt9Q1hgdFU\/lb34bX3BDzQb5F1Z2oAR5T1LkvWv2dFek47nYgRQLoHApgR48DYluNvrS9eCSntjK8TbmoQPWzGg4h5J322Gp59e+uYryku52Ryu7\/RsJTGhSdwKAhBAkOaXA+1RYOkX\/ly8sVUnTmsWsH1Ij8EmGLaN+EfDhnwl\/Uqb6GKzXPw32wDw0yVvRlkQgEA+AQQpn9Uuz+za9G1sX9Au\/Vh175dJ+lDYWqJvuSFbmeLHkp45wom9ko4K16V7FUUxYq7RCKhcAoGSBBCkkjTLl8Wmb9IXJdnEX9t+pGuggTG6o1nJ\/TOSLu4JQcoxzfn478w1Kp+7lAiBwQQQpMHItn4BW2CvR3yqpE9KesyKFRRsfyuraUURa88p6mq6W39nzoAABLZGAEHaGtrBBVMbGoxsvwtMpKzpz\/a86sptY2wrpx8WrqRmtDlzSoBAMQIIUjGUowqiNjQK28qLUmH\/q6QnNUsnfUXSSZIe2HOl1aZsIdXXNM2DN5Y3iRIhAIEcAghSDqWy59jipke0vuDTTvayd6untHQod1fNJ+72akQs7y9vtqt\/laRHrOibMkGzVSjOqgcjnkJgdwQQpOnYt+cMsU5aGfZ3hQEPVlof08g+h7nNiXpKM4HXJvl2HVarvUnSmyR9qYwLlAIBCMQvRUhMR8C+3G8P68RNd9fl3iltnvtwzyi7EoMX3i3pDc0KE0eGbezbRE3orDZlK1bYRGAOCEBgBAFqSCOgccnOCaRCtGpgQgkxWuXsdWFO1J6ek6xmZhslXibp4zunhgEQcE4AQXIeIMzbj0CuyMStJKbun7OV0t\/WbIJ4TE\/flNl1dzMa8EeSXi7p98QYAhDYRwBBIhPmRCBnIuvnw4ve\/PqCpFc4cdCWJHpRGHLetf28Ceedkq4Jo\/2cmI0ZEJiOAII0HWvutBmBnBpPOox+Drn9qCCaT22a9Q7t+UC0Iek2iMJGBV61GUKuhoBvAnN4aH0TxLopCEQxulmSvcS7jtymvCns3fQeF4QBGsf3zJ2i2W9TwlzvkgCC5DIsGJUQiGK0KleXJEargm8rUZxJsx\/Px1IJIEhLjez8\/bLO\/uOCGzliVOsyQDT7zT\/X8SDjQQcSBHZFILcvKNae2Dpi\/0i9vhnN95awnUfXkkk0++0qu7lvLwFqSCSHNwI5qyrY5GJb8scOcnhYBK3Z78WB36rRfl+VdM6wojkbApsR4GHejB9XlyWQ0xeULsFE\/pbhn9Ps9\/ewm+55ZW5JKRDYnwAPNFnhhUBOzShHsLz4swQ7YrPfia1JvtbcZ3OmPiLpnUtwFB98EECQfMShditsa\/JDViyOanwQIx9ZYjv42np9Nm8qHiZQtzW\/XBJEyoelWDE7AgjS7EK2OINfIunLmWJU60g6z0H\/hqTnhA+KaKfF6RZJNp\/KVp7ggEAWAQQpCxMnbZHAunlGOSs0bNE8ih5IwLbvOLm1tbw1x\/5Okn18\/HRgeZxeEQEEqaJgO3Q1V4z+lIyqc+gGJvUQsOHm32+WR3p8a9sOE6hfSDpFki2NxAGBewkgSCTCrgjEPqGXhi3G23asE6td2c19xxOI28mf0BIo283XhOvU8UVz5RIIIEhLiOL8fIhiZEOJ2zuz3iHp8OAS+Tm\/2A6x2JZBsgVjj22N4rO8+Jak5w8pjHPnT4AHfv4xnJsHq7aQyF2hYW4+Y28egTc2p9lIPduZN3032f5R10o6K68YzporAQRprpGbr93WFGf\/HdhyIWce0ny9xvIxBN4jyUTqsJZA3SPprZKuGFMo1\/glgCD5jc0SLYu1o3beMcdoidEu79PVzWi9cyUdlAiUNe\/dKOn08rejxKkJIEhTE6\/3fvZVa\/1F7blEcfBCV62pXlp4nkPgujAQwiZV22E5tLfZQ+p91J5y8Pk7B0HyF5OlWtQeNZf2F90l6aFLdRy\/JiFwUTOE\/O2Sjqb2NAnvrdwEQdoKVgptEYj9Q9bkcj7LAJEfExCg9jQB5NK3QJBKE6W8LgJxIMMZkmypGTtYBohcmYoAtaepSG94HwRpQ4BcvpZAOsw7jqyz+SXfXHslJ0BgOwS6ak9\/kWQ1eNvUkGNHBBCkHYGv5LYfk2T751gNyXKNgQuVBH5Gblrt6b1hwM3BSe3dlqu6oVnF\/EJJN8\/In1mbiiDNOnzujY8DGcxQ60ey4bocEPBM4GxJF0t6oqQ9yYeUjRL9maTLJX3OswNztg1BmnP0fNsem+rMSvLMd6ywrp\/Acc3KEVdKOi0saRWbnW39vZ83W6c8DXjlCPCiKMeSku5PoG9FBjhBYO4ELgsrSFgNyoTp0mY\/qPfP3SkP9iNIHqKwPBv6VmRYnqd4VDuBn0iyVcxvlfSCsGp57UxG+48gjUbHhR0E0mY6BjCQIrUQsH2dvhYWhbUNCJ9ci+Ol\/USQShOlPBOl9sKpUIFADQRspYh3hd1yfynpCTU4XdJHBKkkTcqCAAQgsG833JOaBV+vl\/Q8gOQTQJDyWXEmBCAAgVwCtq+THfFn7nVVn4cgVR1+nIcABCDghwCC5CcWWAIBCECgagIIUtXhx3kIQAACfgggSH5igSUQgAAEqiaAIFUdfpyHAAQg4IcAguQnFlgCAQhAoGoCCFLV4cd5CEAAAn4IIEh+YoElEIAABKomgCBVHX6chwAEIOCHAILkJxZYAgEIQKBqAghS1eHHeQhAAAJ+CCBIfmKBJRCAAASqJoAgVR1+nIcABCDghwCC5CcWWAIBCECgagIIUtXhx3kIQAACfgggSH5igSUQgAAEqiaAIFUdfpyHAAQg4IcAguQnFlgCAQhAoGoCCFLV4cd5CEAAAn4IIEh+YoElEIAABKomgCBVHX6chwAEIOCHAILkJxZYAgEIQKBqAghS1eHHeQhAAAJ+CCBIfmKBJRCAAASqJoAgVR1+nIcABCDghwCC5CcWWAIBCECgagIIUtXhx3kIQAACfgggSH5igSUQgAAEqiaAIFUdfpyHAAQg4IcAguQnFlgCAQhAoGoCCFLV4cd5CEAAAn4IIEh+YoElEIAABKomgCBVHX6chwAEIOCHAILkJxZYAgEIQKBqAghS1eHHeQhAAAJ+CCBIfmKBJRCAAASqJoAgVR1+nIcABCDghwCC5CcWWAIBCECgagIIUtXhx3kIQAACfgggSH5igSUQgAAEqiaAIFUdfpyHAAQg4IcAguQnFlgCAQhAoGoCCFLV4cd5CEAAAn4I\/A\/MF+Sm7xaxywAAAABJRU5ErkJggg=="}
INFO - 2025-06-26 15:27:37 --> Canvas signature saved temporarily: temp_685d0479cd037.png
INFO - 2025-06-26 15:27:37 --> Signature by: vp_business_development_marketing
INFO - 2025-06-26 15:27:37 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 15:27:37 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 15:27:37 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 900
ERROR - 2025-06-26 15:27:37 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 900
ERROR - 2025-06-26 15:27:39 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:39 --> Config Class Initialized
INFO - 2025-06-26 15:27:39 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:39 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:39 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:39 --> URI Class Initialized
INFO - 2025-06-26 15:27:39 --> Router Class Initialized
INFO - 2025-06-26 15:27:39 --> Output Class Initialized
INFO - 2025-06-26 15:27:39 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:39 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:39 --> Input Class Initialized
INFO - 2025-06-26 15:27:39 --> Language Class Initialized
INFO - 2025-06-26 15:27:39 --> Loader Class Initialized
INFO - 2025-06-26 15:27:39 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:39 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:39 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:39 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:39 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:39 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:39 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:39 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:39 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:39 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:39 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:45 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:45 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:45 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:45 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:45 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:45 --> Cart Class Initialized
INFO - 2025-06-26 15:27:45 --> Upload Class Initialized
INFO - 2025-06-26 15:27:45 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:45 --> Controller Class Initialized
INFO - 2025-06-26 15:27:45 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 15:27:45 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:45 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 15:27:45 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 15:27:45 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 15:27:45 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 15:27:45 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 15:27:45 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 15:27:45 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 15:27:45 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 15:27:45 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 15:27:45 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 15:27:45 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 15:27:45 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:45 --> Total execution time: 5.5635
ERROR - 2025-06-26 15:27:50 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:50 --> Config Class Initialized
INFO - 2025-06-26 15:27:50 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:50 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:50 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:50 --> URI Class Initialized
INFO - 2025-06-26 15:27:50 --> Router Class Initialized
INFO - 2025-06-26 15:27:50 --> Output Class Initialized
INFO - 2025-06-26 15:27:50 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:50 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:50 --> Input Class Initialized
INFO - 2025-06-26 15:27:50 --> Language Class Initialized
INFO - 2025-06-26 15:27:50 --> Loader Class Initialized
INFO - 2025-06-26 15:27:50 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:50 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:50 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:50 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:50 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:50 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:50 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:50 --> Cart Class Initialized
INFO - 2025-06-26 15:27:50 --> Upload Class Initialized
INFO - 2025-06-26 15:27:50 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:50 --> Controller Class Initialized
INFO - 2025-06-26 15:27:50 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:27:50 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 15:27:50 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:50 --> Total execution time: 0.1020
ERROR - 2025-06-26 15:27:50 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:50 --> Config Class Initialized
INFO - 2025-06-26 15:27:50 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:50 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:50 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:50 --> URI Class Initialized
INFO - 2025-06-26 15:27:50 --> Router Class Initialized
INFO - 2025-06-26 15:27:50 --> Output Class Initialized
INFO - 2025-06-26 15:27:50 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:50 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:50 --> Input Class Initialized
INFO - 2025-06-26 15:27:50 --> Language Class Initialized
INFO - 2025-06-26 15:27:50 --> Loader Class Initialized
INFO - 2025-06-26 15:27:50 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:50 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:50 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:50 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:50 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:50 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:50 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:50 --> Cart Class Initialized
INFO - 2025-06-26 15:27:50 --> Upload Class Initialized
INFO - 2025-06-26 15:27:50 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:50 --> Controller Class Initialized
INFO - 2025-06-26 15:27:50 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:27:50 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:27:50 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:27:50 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:27:50 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:27:50 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:50 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:50 --> Total execution time: 0.1391
ERROR - 2025-06-26 15:27:50 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:50 --> Config Class Initialized
INFO - 2025-06-26 15:27:50 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:50 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:50 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:50 --> URI Class Initialized
INFO - 2025-06-26 15:27:50 --> Router Class Initialized
INFO - 2025-06-26 15:27:50 --> Output Class Initialized
INFO - 2025-06-26 15:27:50 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:50 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:50 --> Input Class Initialized
INFO - 2025-06-26 15:27:50 --> Language Class Initialized
INFO - 2025-06-26 15:27:50 --> Loader Class Initialized
INFO - 2025-06-26 15:27:50 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:50 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:50 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:50 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:50 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:50 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:50 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:50 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:50 --> Cart Class Initialized
INFO - 2025-06-26 15:27:50 --> Upload Class Initialized
INFO - 2025-06-26 15:27:50 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:50 --> Controller Class Initialized
INFO - 2025-06-26 15:27:50 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:27:50 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:27:50 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:27:50 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:27:50 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:27:50 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:44 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:44 --> Total execution time: -6.1501
ERROR - 2025-06-26 15:27:51 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:51 --> Config Class Initialized
INFO - 2025-06-26 15:27:51 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:51 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:51 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:51 --> URI Class Initialized
INFO - 2025-06-26 15:27:51 --> Router Class Initialized
INFO - 2025-06-26 15:27:51 --> Output Class Initialized
INFO - 2025-06-26 15:27:51 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:51 --> Input Class Initialized
INFO - 2025-06-26 15:27:51 --> Language Class Initialized
INFO - 2025-06-26 15:27:51 --> Loader Class Initialized
INFO - 2025-06-26 15:27:51 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:51 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:51 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:51 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:51 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:51 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:51 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:51 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:51 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:51 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:51 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:51 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:51 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:51 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:51 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:51 --> Cart Class Initialized
INFO - 2025-06-26 15:27:51 --> Upload Class Initialized
INFO - 2025-06-26 15:27:51 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:51 --> Controller Class Initialized
INFO - 2025-06-26 15:27:51 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:27:51 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:27:51 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:27:51 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:27:51 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:27:51 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:51 --> Final output sent to browser
DEBUG - 2025-06-26 15:27:51 --> Total execution time: 0.0531
ERROR - 2025-06-26 15:27:56 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 15:27:56 --> Config Class Initialized
INFO - 2025-06-26 15:27:56 --> Hooks Class Initialized
DEBUG - 2025-06-26 15:27:56 --> UTF-8 Support Enabled
INFO - 2025-06-26 15:27:56 --> Utf8 Class Initialized
INFO - 2025-06-26 15:27:56 --> URI Class Initialized
INFO - 2025-06-26 15:27:56 --> Router Class Initialized
INFO - 2025-06-26 15:27:56 --> Output Class Initialized
INFO - 2025-06-26 15:27:56 --> Security Class Initialized
DEBUG - 2025-06-26 15:27:56 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 15:27:56 --> Input Class Initialized
INFO - 2025-06-26 15:27:56 --> Language Class Initialized
INFO - 2025-06-26 15:27:56 --> Loader Class Initialized
INFO - 2025-06-26 15:27:56 --> Helper loaded: url_helper
INFO - 2025-06-26 15:27:56 --> Helper loaded: form_helper
INFO - 2025-06-26 15:27:56 --> Helper loaded: file_helper
INFO - 2025-06-26 15:27:56 --> Helper loaded: security_helper
INFO - 2025-06-26 15:27:56 --> Helper loaded: jms_helper
INFO - 2025-06-26 15:27:56 --> Helper loaded: date_helper
INFO - 2025-06-26 15:27:56 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 15:27:56 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 15:27:56 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 15:27:56 --> Helper loaded: log_helper
INFO - 2025-06-26 15:27:56 --> Database Driver Class Initialized
INFO - 2025-06-26 15:27:56 --> Email Class Initialized
DEBUG - 2025-06-26 15:27:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 15:27:56 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 15:27:56 --> Form Validation Class Initialized
DEBUG - 2025-06-26 15:27:56 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:56 --> Cart Class Initialized
INFO - 2025-06-26 15:27:56 --> Upload Class Initialized
INFO - 2025-06-26 15:27:56 --> Model "M_App" initialized
INFO - 2025-06-26 15:27:56 --> Controller Class Initialized
INFO - 2025-06-26 15:27:56 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 15:27:56 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 15:27:56 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 15:27:56 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 15:27:56 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 15:27:56 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 15:27:56 --> Submit signature started with data: {"id_pengajuan_ttd":"bjlnTWV5WTQ2L0pGM2FZeHQrcXgxZz09","signature_type":"vp_business_development_marketing","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAADsVJREFUeF7tnUnILUcZht\/EjFdxHuNGJM4ahWx0oRA3Ig4g7kQjSBA3iihIEBcuRIKgC92IiGAUdyI47ozowoUENM4axI1xNnG63iRO\/4dVWv+x+5yu6q7ur7qe3uTe3Bq+et46\/XYNXX2ZuCAAAQhAAAIOCFzmIAZCgAAEIAABCAhDohNAAAIQgIALAhiSCxkIAgIQgAAEMCT6AAQgAAEIuCCAIbmQgSAgAAEIQABDog9AAAIQgIALAhiSCxkIAgIQgAAEMCT6AAQgAAEIuCCAIbmQgSAgAAEIQABDog9AAAIQgIALAhiSCxkIAgIQgAAEMCT6AAQgAAEIuCCAIbmQgSAgAAEIQABDog9AAAIQgIALAhiSCxkIAgIQgAAEMCT6AAQgAAEIuCCAIbmQgSAgAAEIQABDog9AAAIQgIALAhiSCxkIAgIQgAAEMCT6AAQgAAEIuCCAIbmQgSAgAAEIQABDog9AAAIQgIALAhiSCxkIAgIQgAAEMCT6AAQgAAEIuCCAIbmQgSAgAAEIQABDog9AAAIQgIALAhiSCxkIAgIQgAAEMCT6AAQgAAEIuCCAIbmQgSAgAAEIQABDog9AAAIQgIALAhiSCxkIAgIQgAAEMCT6AAQgAAEIuCCAIbmQgSAgAAEIQABDog9AAAIQgIALAhiSCxkIAgIQgAAEMCT6AAQgAAEIuCCAIbmQgSAgAAEIQABDog9AAAIQgIALAhiSCxkIAgIQgAAEMCT6AAQgAAEIuCCAIbmQgSAgAAEIQABDog9AAAIQgIALAhiSCxkIAgIQgAAEMCT6AAQgAAEIuCCAIR2X4QFJV4Qkp1j9S1JMY3+261Sew9pjvvj\/7e\/\/lHRR0iNc9BiCgAAEIFCJQO4Ns1IYboo9NIRagaXmtUQdVt4\/JF25RGGUsSkBewDJ+V1aentwulfS9yXdLulTm7aAyiFQSCCn4xdW0VQ2u7FHU\/q7pKscRf9HSRckXT5wwzrU0W5SD3EUO6GcJpBrRKdLPJ9i6sPWg5L+Kul3kn4i6Q5JHwmml1sn6SGQRQBDysLlPrGNksyw0stuRIf\/z31DOgowNaKltHqDpJslPUfSo8KD1eFvfWyUPjUGi9vMy6aTMa+OOmzNpmJINeluW7bdLGyUFDVG6231iLW\/VNJXwvRquubo+aHBZgreKukmSU+X9LgwWrf11SlxY14++p77KLhJuZdodoDpEzh6z8aZXYCNHh49si40dTSSXemGGVLzeoakxxaa1\/1hmtD+a6Mwm0a878wYfy\/pV5J+IennYVrxzg3bS9ULEuAGtSBMx0XFtbEpT7OOm9FEaGMGZBrYqPXlkr7aREvqB2nm9fYw8ro+MS+r2frq4Xppyf0qXTuLu1btIe3Pkn4r6Z5gat+S9OVgdvVbTg2DBEoEBmV7BDCkepodM6A\/hJtsvdopORK4MUwnPkXSkyU9MYxMbQ3toWGUdnVYTzMjtPVW+69Naw89qEXzss1NlyTZpqLfhFHZdyV9I2z4QIEFCWBIC8J0XFR8Ove0a9AxrtHQPiTpbSM7HY0xBtSiqudjtnWyF0t6niQzt8eHdwCvCe8kDu1ytRJs1GUmZ1vwzbxsNDz1sqnHU9fXkgTvPZW41X\/HkFpVbnrc9gOx95PQejozS3n32Ts9Tw1ZhthhQHk895jaRmEvk\/TCMDq7LozK\/pbZWAzpyA8tkyXJnROImxowpHGhbMH82iOmbeZjNxmb+uGCAAQqEeAmVQmso2IxpPNifFzSm47serPUP5Nki+xcEIDAigQwpBVhb1DVr8Mc+B63F+fgHDKhuGj9YUnvyCmMtBCAQB0CGFIdrl5KLT3k1Uv8c+IYM6FPSLplTsHkhQAE6hDAkOpw9VBqnKqzrapP8BDQCjFgQitApgoI1CKAIdUiu225PU3V2Zv8h7sIbWTISGjbPkjtEMgmgCFlI2siw16n6j569mb9m4MCQ4eFYkJNdE+ChMAwAQxpfz1jT1N19qLpI4\/siPthONF6fyrSIgh0SABD2pfo0Yxa3FX3mHA0i\/XJodGPtcnemrfDNbkgAIEdEsCQ9iNqa2ZkXzd91pHRjx2\/YueQcUEAAp0QwJD2IXQLZvRjSU8bGf2YCh87O2n5LfuQg1ZAAAIlBDCkEmq+8ng2IztHzz7ilvazeNCrnbzMBQEIQOC\/BDCktjuDRzNKPwgY6ba4ptV2zyB6CDRIAENqULQQshczerak7w2Mguw7Mnzuot3+ReQQWJ0AhrQ68kUq9GBG9u2X9MNmNgr6qST7bDUXBCAAgWwCGFI2ss0zxJdezZTsa5drXofvBVks94VvwKwZB3VBAAI7JIAhtSVqNCPbLLDEpgCbVoujHA99IbbPVLE\/2yjsRZLubEsmooUABEoIeLgJlcTdWx47ry2ux+Rqdq+kh4c1nty8njmbYcUde\/Z5aS4IQKBxAnu6QTUuxWj46VqN6RW3UluGEv3ijfxPAy+eepySu\/HsM9HfDNOTaXvH2h7b90FJ79prp6BdENgjgZIb2h45rN2muaZyKt50ncneAzp1HW7V3mJ96lSMx\/791NRjLo85sZAXAhAoJIAhFYLLyPYXSRcKRzOxmnhDXXordTr6sjqeK+kHGW3znPQDkt55YqqS96M8K0hs3RHAkOpIPmRCU00lHa388uxInesqhJiuSfV2U76UfD8p9n9j8FpJn6vAmiIhAIGJBDCkiaAmJBszoYuSHjYh\/z2SnhTS1TKJHyXvCdWqY0JTXSU5nK58kBd6XelDMB0RwJDKxH6fpFtHtkzbjX6qCcXa1xgVpXXYQafPLGv6bnMdvujb2jraboWhYf0QwJCmaT10Pluas8SELP8ao6I09qXeX5pGrc1Uxsg+iR4vRpJt6kjUDRLAkE6Llh7TY6nt77dJes\/prEdT1B4VpeXztJ8v1mskfTbZjIIx5TMkBwSyCGBIx3HFjQg2nTNl+\/RU+LXPootxcxOdqsjxdLX1WiZKSoFA4wQwpGEBbXt1PCduaUa1TM5aku6euzt8EK\/xLuomfNvsEB9KrH+k03pugiQQCLRMYOmbbcssYuy1noZrmlycSjQ9GRXV7YWMPuvypfSOCWBI\/y9+PHom\/bRCaRe5Q9JLkpcza5jFDZK+EwJkrahUqbx8tR5a8qIgNQR2RgBDOi9ouhGghE08wmYobw0zSrcqP1\/SXTvrn56bwxSeZ3WIrUkCJTfdJhuaEXT6CYSMbOeSxlHW1yXdVFrIiXw8pVcCm1ksU3iZwEgOgTECGNJ438gxJktrBrHkTryxyOyrrNeHf+S9Ih+\/7bkjax+tIAoIbEwAQ9pYgMzqufFlAlsxeTqFx\/FDK4Knqv0QwJDa0ZIpuja0Qqc2dCJKhwQwJIeiDITETa4NnWKUcbqX31dbuhHtxgT4wWwswITqMaMJkJwlwZCcCUI4bRDAkHzrhBn51mcsOgypTd2IemMCGNLGAhypHjPyq82pyDCkU4T4dwgMEMCQfHaL+MJrjZdpfbZ4X1FhSPvSk9asRABDWgl0RjWflHQzZ9JlEPOXdMnjp\/y1joggUIkAhlQJ7IxiebqeAc9B1vg+0qslfcFBPIQAgWYIYEi+pMKMfOlREk1c++O3VUKPPF0T4EfjR\/54I7td0hv9hEUkmQTiMVLxe1qZ2UkOgX4JYEg+tI9mxOcjfOhRGkXcjMLvqpQg+bomwA\/Hh\/xM1fnQYW4UbGaYS5D8XRPAkHzIjyH50GFOFK+S9HlJfN58DkXydk0AQ\/IhP4bkQ4c5UbCZYQ498kIgfFobENsTwJC212BOBLzIPIceeSEQCDBC8tEVMCQfOpREcb+kq3iRuQQdeSBwngCG5KNHYEg+dCiJAu1KqJEHAgMEMCQf3YKbmg8dcqNAt1xipIfAEQIYko\/uwY3Nhw45UaBZDi3SQmACAQxpAqQVkrBDawXIC1YR9XpA0tULlktREOiaAIbkR\/74xG0R2Z\/vkvQCP+ERSSDAqRp0BQhUIoAhVQJbUGy80R1m5ZtIBTArZYkPDWhSCTDF9k0AQ\/Kr\/7cl3ZC8K2bvulzhN9xdR2anL8TDUpmm27XUNG5LAhjSlvSn183nzKezWjol7JcmSnkQGCGAIbXTNdKn9Dh1ZC9lXttOE5qK9BWSvpisG\/E5iabkI9gWCWBI7ak2ttZkLWFtYxk941FAVtorJX1pmWIpBQIQOEYAQ2q\/f1yUdE1oRqona05l2jJFV8aNXBCYTQBDmo3QXQHp1B6jpunyxDPpLAdmPp0bKSGwGAEMaTGULgs6nN7jRjssU8qJ34TLrkxQPRDgx9eDyv\/5aFy6KG9rTZckXeij+aOtTI2I9bfOOwPN354AhrS9BmtHcDhqip\/d7mkXGUa0dq+jPghMIIAhTYC04yRDO\/b2PFLAiHbcmWla+wQwpPY1XKoFtr5k\/SHtE3sZPWFES\/USyoFARQIYUkW4DRcdt5If9o\/4Qu5nJL3eeftuPfuS6\/sTg93zyM+5FIQHgWkEMKRpnHpP9WDYFDHUX+xGb6OrK51AGloju9xJbIQBAQgcIYAh0T1KCHxa0utCxqFR1NoGlZ6sYGF5M8kSxuSBQHcEMKTuJK\/W4KE1KKvMRiw1dvANjdpq1VUNGgVDAAL\/I4Ah0RtqETgctdSqh7WhWmQpFwIrE8CQVgbeaXXH1qBKkJgJvfvsDL\/bSjKTBwIQ8EkAQ\/KpC1FBAAIQ6I4AhtSd5DQYAhCAgE8CGJJPXYgKAhCAQHcEMKTuJKfBEIAABHwSwJB86kJUEIAABLojgCF1JzkNhgAEIOCTAIbkUxeiggAEINAdAQypO8lpMAQgAAGfBDAkn7oQFQQgAIHuCGBI3UlOgyEAAQj4JIAh+dSFqCAAAQh0RwBD6k5yGgwBCEDAJwEMyacuRAUBCECgOwIYUneS02AIQAACPglgSD51ISoIQAAC3RHAkLqTnAZDAAIQ8EkAQ\/KpC1FBAAIQ6I4AhtSd5DQYAhCAgE8CGJJPXYgKAhCAQHcEMKTuJKfBEIAABHwSwJB86kJUEIAABLojgCF1JzkNhgAEIOCTwL8B9q\/jpg5PlggAAAAASUVORK5CYII="}
INFO - 2025-06-26 15:27:56 --> Canvas signature saved temporarily: temp_685d048c19b0d.png
INFO - 2025-06-26 15:27:56 --> Signature by: vp_business_development_marketing
INFO - 2025-06-26 15:27:56 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 15:27:56 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 15:27:56 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 900
ERROR - 2025-06-26 15:27:56 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 900
ERROR - 2025-06-26 16:33:02 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 16:33:02 --> Config Class Initialized
INFO - 2025-06-26 16:33:02 --> Hooks Class Initialized
DEBUG - 2025-06-26 16:33:02 --> UTF-8 Support Enabled
INFO - 2025-06-26 16:33:02 --> Utf8 Class Initialized
INFO - 2025-06-26 16:33:02 --> URI Class Initialized
DEBUG - 2025-06-26 16:33:02 --> No URI present. Default controller set.
INFO - 2025-06-26 16:33:02 --> Router Class Initialized
INFO - 2025-06-26 16:33:02 --> Output Class Initialized
INFO - 2025-06-26 16:33:02 --> Security Class Initialized
DEBUG - 2025-06-26 16:33:02 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 16:33:02 --> Input Class Initialized
INFO - 2025-06-26 16:33:02 --> Language Class Initialized
INFO - 2025-06-26 16:33:02 --> Loader Class Initialized
INFO - 2025-06-26 16:33:02 --> Helper loaded: url_helper
INFO - 2025-06-26 16:33:02 --> Helper loaded: form_helper
INFO - 2025-06-26 16:33:02 --> Helper loaded: file_helper
INFO - 2025-06-26 16:33:02 --> Helper loaded: security_helper
INFO - 2025-06-26 16:33:02 --> Helper loaded: jms_helper
INFO - 2025-06-26 16:33:02 --> Helper loaded: date_helper
INFO - 2025-06-26 16:33:02 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 16:33:02 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 16:33:02 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 16:33:02 --> Helper loaded: log_helper
INFO - 2025-06-26 16:33:02 --> Database Driver Class Initialized
INFO - 2025-06-26 16:33:02 --> Email Class Initialized
DEBUG - 2025-06-26 16:33:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 16:33:02 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 16:33:02 --> Form Validation Class Initialized
DEBUG - 2025-06-26 16:33:02 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 16:33:02 --> Cart Class Initialized
INFO - 2025-06-26 16:33:02 --> Upload Class Initialized
INFO - 2025-06-26 16:33:02 --> Model "M_App" initialized
INFO - 2025-06-26 16:33:02 --> Controller Class Initialized
DEBUG - 2025-06-26 16:33:02 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2025-06-26 16:33:02 --> File loaded: /home/bahari/Eproc-BTM/application/views/admin/auth/login.php
INFO - 2025-06-26 16:33:02 --> Final output sent to browser
DEBUG - 2025-06-26 16:33:02 --> Total execution time: 0.1377
ERROR - 2025-06-26 16:39:48 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 16:39:48 --> Config Class Initialized
INFO - 2025-06-26 16:39:48 --> Hooks Class Initialized
DEBUG - 2025-06-26 16:39:48 --> UTF-8 Support Enabled
INFO - 2025-06-26 16:39:48 --> Utf8 Class Initialized
INFO - 2025-06-26 16:39:48 --> URI Class Initialized
INFO - 2025-06-26 16:39:48 --> Router Class Initialized
INFO - 2025-06-26 16:39:48 --> Output Class Initialized
INFO - 2025-06-26 16:39:48 --> Security Class Initialized
DEBUG - 2025-06-26 16:39:48 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 16:39:48 --> Input Class Initialized
INFO - 2025-06-26 16:39:48 --> Language Class Initialized
INFO - 2025-06-26 16:39:48 --> Loader Class Initialized
INFO - 2025-06-26 16:39:48 --> Helper loaded: url_helper
INFO - 2025-06-26 16:39:48 --> Helper loaded: form_helper
INFO - 2025-06-26 16:39:48 --> Helper loaded: file_helper
INFO - 2025-06-26 16:39:48 --> Helper loaded: security_helper
INFO - 2025-06-26 16:39:48 --> Helper loaded: jms_helper
INFO - 2025-06-26 16:39:48 --> Helper loaded: date_helper
INFO - 2025-06-26 16:39:48 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 16:39:48 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 16:39:48 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 16:39:48 --> Helper loaded: log_helper
INFO - 2025-06-26 16:39:48 --> Database Driver Class Initialized
INFO - 2025-06-26 16:39:48 --> Email Class Initialized
DEBUG - 2025-06-26 16:39:48 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 16:39:48 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 16:39:48 --> Form Validation Class Initialized
DEBUG - 2025-06-26 16:39:48 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 16:39:48 --> Cart Class Initialized
INFO - 2025-06-26 16:39:48 --> Upload Class Initialized
INFO - 2025-06-26 16:39:48 --> Model "M_App" initialized
INFO - 2025-06-26 16:39:48 --> Controller Class Initialized
INFO - 2025-06-26 16:39:48 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 16:39:48 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 16:39:48 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 16:39:48 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 16:39:48 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 16:39:48 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 16:39:48 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 16:39:48 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 16:39:48 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 16:39:48 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 16:39:48 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 16:39:48 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 16:39:48 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 16:39:48 --> Final output sent to browser
DEBUG - 2025-06-26 16:39:48 --> Total execution time: 0.2094
ERROR - 2025-06-26 16:39:50 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 16:39:50 --> Config Class Initialized
INFO - 2025-06-26 16:39:50 --> Hooks Class Initialized
DEBUG - 2025-06-26 16:39:50 --> UTF-8 Support Enabled
INFO - 2025-06-26 16:39:50 --> Utf8 Class Initialized
INFO - 2025-06-26 16:39:50 --> URI Class Initialized
INFO - 2025-06-26 16:39:50 --> Router Class Initialized
INFO - 2025-06-26 16:39:50 --> Output Class Initialized
INFO - 2025-06-26 16:39:50 --> Security Class Initialized
DEBUG - 2025-06-26 16:39:50 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 16:39:50 --> Input Class Initialized
INFO - 2025-06-26 16:39:50 --> Language Class Initialized
INFO - 2025-06-26 16:39:50 --> Loader Class Initialized
INFO - 2025-06-26 16:39:50 --> Helper loaded: url_helper
INFO - 2025-06-26 16:39:50 --> Helper loaded: form_helper
INFO - 2025-06-26 16:39:50 --> Helper loaded: file_helper
INFO - 2025-06-26 16:39:50 --> Helper loaded: security_helper
INFO - 2025-06-26 16:39:50 --> Helper loaded: jms_helper
INFO - 2025-06-26 16:39:50 --> Helper loaded: date_helper
INFO - 2025-06-26 16:39:50 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 16:39:50 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 16:39:50 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 16:39:50 --> Helper loaded: log_helper
INFO - 2025-06-26 16:39:50 --> Database Driver Class Initialized
INFO - 2025-06-26 16:39:50 --> Email Class Initialized
DEBUG - 2025-06-26 16:39:50 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 16:39:50 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 16:39:50 --> Form Validation Class Initialized
DEBUG - 2025-06-26 16:39:50 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 16:39:50 --> Cart Class Initialized
INFO - 2025-06-26 16:39:50 --> Upload Class Initialized
INFO - 2025-06-26 16:39:50 --> Model "M_App" initialized
INFO - 2025-06-26 16:39:50 --> Controller Class Initialized
INFO - 2025-06-26 16:39:50 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 16:39:50 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 16:39:50 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 16:39:50 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 16:39:50 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 16:39:50 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 16:39:51 --> Final output sent to browser
DEBUG - 2025-06-26 16:39:51 --> Total execution time: 0.1019
ERROR - 2025-06-26 16:39:51 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 16:39:51 --> Config Class Initialized
INFO - 2025-06-26 16:39:51 --> Hooks Class Initialized
DEBUG - 2025-06-26 16:39:51 --> UTF-8 Support Enabled
INFO - 2025-06-26 16:39:51 --> Utf8 Class Initialized
INFO - 2025-06-26 16:39:51 --> URI Class Initialized
INFO - 2025-06-26 16:39:51 --> Router Class Initialized
INFO - 2025-06-26 16:39:51 --> Output Class Initialized
INFO - 2025-06-26 16:39:51 --> Security Class Initialized
DEBUG - 2025-06-26 16:39:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 16:39:51 --> Input Class Initialized
INFO - 2025-06-26 16:39:51 --> Language Class Initialized
INFO - 2025-06-26 16:39:51 --> Loader Class Initialized
INFO - 2025-06-26 16:39:51 --> Helper loaded: url_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: form_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: file_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: security_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: jms_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: date_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: log_helper
INFO - 2025-06-26 16:39:51 --> Database Driver Class Initialized
INFO - 2025-06-26 16:39:51 --> Email Class Initialized
DEBUG - 2025-06-26 16:39:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 16:39:51 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 16:39:51 --> Form Validation Class Initialized
DEBUG - 2025-06-26 16:39:51 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 16:39:51 --> Cart Class Initialized
INFO - 2025-06-26 16:39:51 --> Upload Class Initialized
INFO - 2025-06-26 16:39:51 --> Model "M_App" initialized
INFO - 2025-06-26 16:39:51 --> Controller Class Initialized
INFO - 2025-06-26 16:39:51 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 16:39:51 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 16:39:51 --> Final output sent to browser
DEBUG - 2025-06-26 16:39:51 --> Total execution time: 0.0258
ERROR - 2025-06-26 16:39:51 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 16:39:51 --> Config Class Initialized
INFO - 2025-06-26 16:39:51 --> Hooks Class Initialized
DEBUG - 2025-06-26 16:39:51 --> UTF-8 Support Enabled
INFO - 2025-06-26 16:39:51 --> Utf8 Class Initialized
INFO - 2025-06-26 16:39:51 --> URI Class Initialized
INFO - 2025-06-26 16:39:51 --> Router Class Initialized
INFO - 2025-06-26 16:39:51 --> Output Class Initialized
INFO - 2025-06-26 16:39:51 --> Security Class Initialized
DEBUG - 2025-06-26 16:39:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 16:39:51 --> Input Class Initialized
INFO - 2025-06-26 16:39:51 --> Language Class Initialized
INFO - 2025-06-26 16:39:51 --> Loader Class Initialized
INFO - 2025-06-26 16:39:51 --> Helper loaded: url_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: form_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: file_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: security_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: jms_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: date_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: log_helper
INFO - 2025-06-26 16:39:51 --> Database Driver Class Initialized
INFO - 2025-06-26 16:39:51 --> Email Class Initialized
DEBUG - 2025-06-26 16:39:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 16:39:51 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 16:39:51 --> Form Validation Class Initialized
DEBUG - 2025-06-26 16:39:51 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 16:39:51 --> Cart Class Initialized
INFO - 2025-06-26 16:39:51 --> Upload Class Initialized
INFO - 2025-06-26 16:39:51 --> Model "M_App" initialized
INFO - 2025-06-26 16:39:51 --> Controller Class Initialized
INFO - 2025-06-26 16:39:51 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 16:39:51 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 16:39:51 --> Final output sent to browser
DEBUG - 2025-06-26 16:39:51 --> Total execution time: 0.0958
ERROR - 2025-06-26 16:39:51 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 16:39:51 --> Config Class Initialized
INFO - 2025-06-26 16:39:51 --> Hooks Class Initialized
DEBUG - 2025-06-26 16:39:51 --> UTF-8 Support Enabled
INFO - 2025-06-26 16:39:51 --> Utf8 Class Initialized
INFO - 2025-06-26 16:39:51 --> URI Class Initialized
INFO - 2025-06-26 16:39:51 --> Router Class Initialized
INFO - 2025-06-26 16:39:51 --> Output Class Initialized
INFO - 2025-06-26 16:39:51 --> Security Class Initialized
DEBUG - 2025-06-26 16:39:51 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 16:39:51 --> Input Class Initialized
INFO - 2025-06-26 16:39:51 --> Language Class Initialized
INFO - 2025-06-26 16:39:51 --> Loader Class Initialized
INFO - 2025-06-26 16:39:51 --> Helper loaded: url_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: form_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: file_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: security_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: jms_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: date_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 16:39:51 --> Helper loaded: log_helper
INFO - 2025-06-26 16:39:51 --> Database Driver Class Initialized
INFO - 2025-06-26 16:39:51 --> Email Class Initialized
DEBUG - 2025-06-26 16:39:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 16:39:51 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 16:39:51 --> Form Validation Class Initialized
DEBUG - 2025-06-26 16:39:51 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 16:39:51 --> Cart Class Initialized
INFO - 2025-06-26 16:39:51 --> Upload Class Initialized
INFO - 2025-06-26 16:39:51 --> Model "M_App" initialized
INFO - 2025-06-26 16:39:51 --> Controller Class Initialized
INFO - 2025-06-26 16:39:51 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 16:39:51 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 16:39:51 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 16:39:51 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 16:39:51 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 16:39:51 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 16:39:57 --> Final output sent to browser
DEBUG - 2025-06-26 16:39:57 --> Total execution time: 5.5183
ERROR - 2025-06-26 17:19:33 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:19:33 --> Config Class Initialized
INFO - 2025-06-26 17:19:33 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:19:33 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:19:33 --> Utf8 Class Initialized
INFO - 2025-06-26 17:19:33 --> URI Class Initialized
INFO - 2025-06-26 17:19:33 --> Router Class Initialized
INFO - 2025-06-26 17:19:33 --> Output Class Initialized
INFO - 2025-06-26 17:19:33 --> Security Class Initialized
DEBUG - 2025-06-26 17:19:33 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:19:33 --> Input Class Initialized
INFO - 2025-06-26 17:19:33 --> Language Class Initialized
INFO - 2025-06-26 17:19:33 --> Loader Class Initialized
INFO - 2025-06-26 17:19:33 --> Helper loaded: url_helper
INFO - 2025-06-26 17:19:33 --> Helper loaded: form_helper
INFO - 2025-06-26 17:19:33 --> Helper loaded: file_helper
INFO - 2025-06-26 17:19:33 --> Helper loaded: security_helper
INFO - 2025-06-26 17:19:33 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:19:33 --> Helper loaded: date_helper
INFO - 2025-06-26 17:19:33 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:19:33 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:19:33 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:19:33 --> Helper loaded: log_helper
INFO - 2025-06-26 17:19:33 --> Database Driver Class Initialized
INFO - 2025-06-26 17:19:33 --> Email Class Initialized
DEBUG - 2025-06-26 17:19:33 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:19:33 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:19:33 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:19:33 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:19:33 --> Cart Class Initialized
INFO - 2025-06-26 17:19:33 --> Upload Class Initialized
INFO - 2025-06-26 17:19:33 --> Model "M_App" initialized
INFO - 2025-06-26 17:19:33 --> Controller Class Initialized
INFO - 2025-06-26 17:19:33 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 17:19:33 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:19:33 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 17:19:33 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 17:19:33 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 17:19:33 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 17:19:33 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 17:19:33 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 17:19:33 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 17:19:33 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 17:19:33 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 17:19:33 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 17:19:33 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 17:19:33 --> Final output sent to browser
DEBUG - 2025-06-26 17:19:33 --> Total execution time: 0.1248
ERROR - 2025-06-26 17:19:38 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:19:38 --> Config Class Initialized
INFO - 2025-06-26 17:19:38 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:19:38 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:19:38 --> Utf8 Class Initialized
INFO - 2025-06-26 17:19:38 --> URI Class Initialized
INFO - 2025-06-26 17:19:38 --> Router Class Initialized
INFO - 2025-06-26 17:19:38 --> Output Class Initialized
INFO - 2025-06-26 17:19:38 --> Security Class Initialized
DEBUG - 2025-06-26 17:19:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:19:38 --> Input Class Initialized
INFO - 2025-06-26 17:19:38 --> Language Class Initialized
INFO - 2025-06-26 17:19:38 --> Loader Class Initialized
INFO - 2025-06-26 17:19:38 --> Helper loaded: url_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: form_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: file_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: security_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: date_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: log_helper
INFO - 2025-06-26 17:19:38 --> Database Driver Class Initialized
INFO - 2025-06-26 17:19:38 --> Email Class Initialized
DEBUG - 2025-06-26 17:19:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:19:38 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:19:38 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:19:38 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:19:38 --> Cart Class Initialized
INFO - 2025-06-26 17:19:38 --> Upload Class Initialized
INFO - 2025-06-26 17:19:38 --> Model "M_App" initialized
INFO - 2025-06-26 17:19:38 --> Controller Class Initialized
INFO - 2025-06-26 17:19:38 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 17:19:38 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 17:19:38 --> Final output sent to browser
DEBUG - 2025-06-26 17:19:38 --> Total execution time: 0.0306
ERROR - 2025-06-26 17:19:38 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:19:38 --> Config Class Initialized
INFO - 2025-06-26 17:19:38 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:19:38 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:19:38 --> Utf8 Class Initialized
INFO - 2025-06-26 17:19:38 --> URI Class Initialized
INFO - 2025-06-26 17:19:38 --> Router Class Initialized
INFO - 2025-06-26 17:19:38 --> Output Class Initialized
INFO - 2025-06-26 17:19:38 --> Security Class Initialized
DEBUG - 2025-06-26 17:19:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:19:38 --> Input Class Initialized
INFO - 2025-06-26 17:19:38 --> Language Class Initialized
INFO - 2025-06-26 17:19:38 --> Loader Class Initialized
INFO - 2025-06-26 17:19:38 --> Helper loaded: url_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: form_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: file_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: security_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: date_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: log_helper
INFO - 2025-06-26 17:19:38 --> Database Driver Class Initialized
INFO - 2025-06-26 17:19:38 --> Email Class Initialized
DEBUG - 2025-06-26 17:19:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:19:38 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:19:38 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:19:38 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:19:38 --> Cart Class Initialized
INFO - 2025-06-26 17:19:38 --> Upload Class Initialized
INFO - 2025-06-26 17:19:38 --> Model "M_App" initialized
INFO - 2025-06-26 17:19:38 --> Controller Class Initialized
INFO - 2025-06-26 17:19:38 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 17:19:38 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 17:19:38 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 17:19:38 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 17:19:38 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 17:19:38 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:19:38 --> Final output sent to browser
DEBUG - 2025-06-26 17:19:38 --> Total execution time: 0.0813
ERROR - 2025-06-26 17:19:38 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:19:38 --> Config Class Initialized
INFO - 2025-06-26 17:19:38 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:19:38 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:19:38 --> Utf8 Class Initialized
INFO - 2025-06-26 17:19:38 --> URI Class Initialized
INFO - 2025-06-26 17:19:38 --> Router Class Initialized
INFO - 2025-06-26 17:19:38 --> Output Class Initialized
INFO - 2025-06-26 17:19:38 --> Security Class Initialized
DEBUG - 2025-06-26 17:19:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:19:38 --> Input Class Initialized
INFO - 2025-06-26 17:19:38 --> Language Class Initialized
INFO - 2025-06-26 17:19:38 --> Loader Class Initialized
INFO - 2025-06-26 17:19:38 --> Helper loaded: url_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: form_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: file_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: security_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: date_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:19:38 --> Helper loaded: log_helper
INFO - 2025-06-26 17:19:38 --> Database Driver Class Initialized
INFO - 2025-06-26 17:19:38 --> Email Class Initialized
DEBUG - 2025-06-26 17:19:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:19:38 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:19:38 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:19:38 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:19:38 --> Cart Class Initialized
INFO - 2025-06-26 17:19:38 --> Upload Class Initialized
INFO - 2025-06-26 17:19:38 --> Model "M_App" initialized
INFO - 2025-06-26 17:19:38 --> Controller Class Initialized
INFO - 2025-06-26 17:19:38 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 17:19:38 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 17:19:38 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 17:19:38 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 17:19:38 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 17:19:38 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:19:38 --> Final output sent to browser
DEBUG - 2025-06-26 17:19:38 --> Total execution time: 0.0920
ERROR - 2025-06-26 17:19:43 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:19:43 --> Config Class Initialized
INFO - 2025-06-26 17:19:43 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:19:43 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:19:43 --> Utf8 Class Initialized
INFO - 2025-06-26 17:19:43 --> URI Class Initialized
INFO - 2025-06-26 17:19:43 --> Router Class Initialized
INFO - 2025-06-26 17:19:43 --> Output Class Initialized
INFO - 2025-06-26 17:19:43 --> Security Class Initialized
DEBUG - 2025-06-26 17:19:43 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:19:43 --> Input Class Initialized
INFO - 2025-06-26 17:19:43 --> Language Class Initialized
INFO - 2025-06-26 17:19:43 --> Loader Class Initialized
INFO - 2025-06-26 17:19:43 --> Helper loaded: url_helper
INFO - 2025-06-26 17:19:43 --> Helper loaded: form_helper
INFO - 2025-06-26 17:19:43 --> Helper loaded: file_helper
INFO - 2025-06-26 17:19:43 --> Helper loaded: security_helper
INFO - 2025-06-26 17:19:43 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:19:43 --> Helper loaded: date_helper
INFO - 2025-06-26 17:19:43 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:19:43 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:19:43 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:19:43 --> Helper loaded: log_helper
INFO - 2025-06-26 17:19:43 --> Database Driver Class Initialized
INFO - 2025-06-26 17:19:43 --> Email Class Initialized
DEBUG - 2025-06-26 17:19:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:19:43 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:19:43 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:19:43 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:19:43 --> Cart Class Initialized
INFO - 2025-06-26 17:19:43 --> Upload Class Initialized
INFO - 2025-06-26 17:19:43 --> Model "M_App" initialized
INFO - 2025-06-26 17:19:43 --> Controller Class Initialized
INFO - 2025-06-26 17:19:43 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 17:19:43 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 17:19:43 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 17:19:43 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 17:19:43 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 17:19:43 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:19:43 --> Final output sent to browser
DEBUG - 2025-06-26 17:19:43 --> Total execution time: 0.0617
ERROR - 2025-06-26 17:22:36 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:22:36 --> Config Class Initialized
INFO - 2025-06-26 17:22:36 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:22:36 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:22:36 --> Utf8 Class Initialized
INFO - 2025-06-26 17:22:36 --> URI Class Initialized
INFO - 2025-06-26 17:22:36 --> Router Class Initialized
INFO - 2025-06-26 17:22:36 --> Output Class Initialized
INFO - 2025-06-26 17:22:36 --> Security Class Initialized
DEBUG - 2025-06-26 17:22:36 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:22:36 --> Input Class Initialized
INFO - 2025-06-26 17:22:36 --> Language Class Initialized
INFO - 2025-06-26 17:22:36 --> Loader Class Initialized
INFO - 2025-06-26 17:22:36 --> Helper loaded: url_helper
INFO - 2025-06-26 17:22:36 --> Helper loaded: form_helper
INFO - 2025-06-26 17:22:36 --> Helper loaded: file_helper
INFO - 2025-06-26 17:22:36 --> Helper loaded: security_helper
INFO - 2025-06-26 17:22:36 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:22:36 --> Helper loaded: date_helper
INFO - 2025-06-26 17:22:36 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:22:36 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:22:36 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:22:36 --> Helper loaded: log_helper
INFO - 2025-06-26 17:22:36 --> Database Driver Class Initialized
INFO - 2025-06-26 17:22:36 --> Email Class Initialized
DEBUG - 2025-06-26 17:22:36 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:22:36 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:22:36 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:22:36 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:22:36 --> Cart Class Initialized
INFO - 2025-06-26 17:22:36 --> Upload Class Initialized
INFO - 2025-06-26 17:22:36 --> Model "M_App" initialized
INFO - 2025-06-26 17:22:36 --> Controller Class Initialized
INFO - 2025-06-26 17:22:36 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 17:22:36 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:22:36 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 17:22:36 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 17:22:36 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 17:22:36 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 17:22:36 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 17:22:36 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 17:22:36 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 17:22:36 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 17:22:36 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 17:22:36 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 17:22:36 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 17:22:36 --> Final output sent to browser
DEBUG - 2025-06-26 17:22:36 --> Total execution time: 0.0547
ERROR - 2025-06-26 17:22:41 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:22:41 --> Config Class Initialized
INFO - 2025-06-26 17:22:41 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:22:41 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:22:41 --> Utf8 Class Initialized
INFO - 2025-06-26 17:22:41 --> URI Class Initialized
INFO - 2025-06-26 17:22:41 --> Router Class Initialized
INFO - 2025-06-26 17:22:41 --> Output Class Initialized
INFO - 2025-06-26 17:22:41 --> Security Class Initialized
DEBUG - 2025-06-26 17:22:41 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:22:41 --> Input Class Initialized
INFO - 2025-06-26 17:22:41 --> Language Class Initialized
INFO - 2025-06-26 17:22:41 --> Loader Class Initialized
INFO - 2025-06-26 17:22:41 --> Helper loaded: url_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: form_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: file_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: security_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: date_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: log_helper
INFO - 2025-06-26 17:22:41 --> Database Driver Class Initialized
INFO - 2025-06-26 17:22:41 --> Email Class Initialized
DEBUG - 2025-06-26 17:22:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:22:41 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:22:41 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:22:41 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:22:41 --> Cart Class Initialized
INFO - 2025-06-26 17:22:41 --> Upload Class Initialized
INFO - 2025-06-26 17:22:41 --> Model "M_App" initialized
INFO - 2025-06-26 17:22:41 --> Controller Class Initialized
INFO - 2025-06-26 17:22:41 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 17:22:41 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 17:22:41 --> Final output sent to browser
DEBUG - 2025-06-26 17:22:41 --> Total execution time: 0.0395
ERROR - 2025-06-26 17:22:41 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:22:41 --> Config Class Initialized
INFO - 2025-06-26 17:22:41 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:22:41 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:22:41 --> Utf8 Class Initialized
INFO - 2025-06-26 17:22:41 --> URI Class Initialized
INFO - 2025-06-26 17:22:41 --> Router Class Initialized
INFO - 2025-06-26 17:22:41 --> Output Class Initialized
INFO - 2025-06-26 17:22:41 --> Security Class Initialized
DEBUG - 2025-06-26 17:22:41 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:22:41 --> Input Class Initialized
INFO - 2025-06-26 17:22:41 --> Language Class Initialized
INFO - 2025-06-26 17:22:41 --> Loader Class Initialized
INFO - 2025-06-26 17:22:41 --> Helper loaded: url_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: form_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: file_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: security_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: date_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: log_helper
INFO - 2025-06-26 17:22:41 --> Database Driver Class Initialized
INFO - 2025-06-26 17:22:41 --> Email Class Initialized
DEBUG - 2025-06-26 17:22:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:22:41 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:22:41 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:22:41 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:22:41 --> Cart Class Initialized
INFO - 2025-06-26 17:22:41 --> Upload Class Initialized
INFO - 2025-06-26 17:22:41 --> Model "M_App" initialized
INFO - 2025-06-26 17:22:41 --> Controller Class Initialized
INFO - 2025-06-26 17:22:41 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 17:22:41 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 17:22:41 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 17:22:41 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 17:22:41 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 17:22:41 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:22:41 --> Final output sent to browser
DEBUG - 2025-06-26 17:22:41 --> Total execution time: 0.0354
ERROR - 2025-06-26 17:22:41 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:22:41 --> Config Class Initialized
INFO - 2025-06-26 17:22:41 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:22:41 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:22:41 --> Utf8 Class Initialized
INFO - 2025-06-26 17:22:41 --> URI Class Initialized
INFO - 2025-06-26 17:22:41 --> Router Class Initialized
INFO - 2025-06-26 17:22:41 --> Output Class Initialized
INFO - 2025-06-26 17:22:41 --> Security Class Initialized
DEBUG - 2025-06-26 17:22:41 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:22:41 --> Input Class Initialized
INFO - 2025-06-26 17:22:41 --> Language Class Initialized
INFO - 2025-06-26 17:22:41 --> Loader Class Initialized
INFO - 2025-06-26 17:22:41 --> Helper loaded: url_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: form_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: file_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: security_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: date_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:22:41 --> Helper loaded: log_helper
INFO - 2025-06-26 17:22:41 --> Database Driver Class Initialized
INFO - 2025-06-26 17:22:41 --> Email Class Initialized
DEBUG - 2025-06-26 17:22:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:22:41 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:22:41 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:22:41 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:22:41 --> Cart Class Initialized
INFO - 2025-06-26 17:22:41 --> Upload Class Initialized
INFO - 2025-06-26 17:22:41 --> Model "M_App" initialized
INFO - 2025-06-26 17:22:41 --> Controller Class Initialized
INFO - 2025-06-26 17:22:41 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 17:22:41 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 17:22:41 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 17:22:41 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 17:22:41 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 17:22:41 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:22:41 --> Final output sent to browser
DEBUG - 2025-06-26 17:22:41 --> Total execution time: 0.0349
ERROR - 2025-06-26 17:22:49 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:22:49 --> Config Class Initialized
INFO - 2025-06-26 17:22:49 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:22:49 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:22:49 --> Utf8 Class Initialized
INFO - 2025-06-26 17:22:49 --> URI Class Initialized
INFO - 2025-06-26 17:22:49 --> Router Class Initialized
INFO - 2025-06-26 17:22:49 --> Output Class Initialized
INFO - 2025-06-26 17:22:49 --> Security Class Initialized
DEBUG - 2025-06-26 17:22:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:22:49 --> Input Class Initialized
INFO - 2025-06-26 17:22:49 --> Language Class Initialized
INFO - 2025-06-26 17:22:49 --> Loader Class Initialized
INFO - 2025-06-26 17:22:49 --> Helper loaded: url_helper
INFO - 2025-06-26 17:22:49 --> Helper loaded: form_helper
INFO - 2025-06-26 17:22:49 --> Helper loaded: file_helper
INFO - 2025-06-26 17:22:49 --> Helper loaded: security_helper
INFO - 2025-06-26 17:22:49 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:22:49 --> Helper loaded: date_helper
INFO - 2025-06-26 17:22:49 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:22:49 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:22:49 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:22:49 --> Helper loaded: log_helper
INFO - 2025-06-26 17:22:49 --> Database Driver Class Initialized
INFO - 2025-06-26 17:22:49 --> Email Class Initialized
DEBUG - 2025-06-26 17:22:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:22:49 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:22:49 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:22:49 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:22:49 --> Cart Class Initialized
INFO - 2025-06-26 17:22:49 --> Upload Class Initialized
INFO - 2025-06-26 17:22:49 --> Model "M_App" initialized
INFO - 2025-06-26 17:22:49 --> Controller Class Initialized
INFO - 2025-06-26 17:22:49 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 17:22:49 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 17:22:49 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 17:22:49 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 17:22:49 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 17:22:49 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:22:49 --> Final output sent to browser
DEBUG - 2025-06-26 17:22:49 --> Total execution time: 0.0420
ERROR - 2025-06-26 17:24:52 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:24:52 --> Config Class Initialized
INFO - 2025-06-26 17:24:52 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:24:52 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:24:52 --> Utf8 Class Initialized
INFO - 2025-06-26 17:24:52 --> URI Class Initialized
INFO - 2025-06-26 17:24:52 --> Router Class Initialized
INFO - 2025-06-26 17:24:52 --> Output Class Initialized
INFO - 2025-06-26 17:24:52 --> Security Class Initialized
DEBUG - 2025-06-26 17:24:52 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:24:52 --> Input Class Initialized
INFO - 2025-06-26 17:24:52 --> Language Class Initialized
INFO - 2025-06-26 17:24:52 --> Loader Class Initialized
INFO - 2025-06-26 17:24:52 --> Helper loaded: url_helper
INFO - 2025-06-26 17:24:52 --> Helper loaded: form_helper
INFO - 2025-06-26 17:24:52 --> Helper loaded: file_helper
INFO - 2025-06-26 17:24:52 --> Helper loaded: security_helper
INFO - 2025-06-26 17:24:52 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:24:52 --> Helper loaded: date_helper
INFO - 2025-06-26 17:24:52 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:24:52 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:24:52 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:24:52 --> Helper loaded: log_helper
INFO - 2025-06-26 17:24:52 --> Database Driver Class Initialized
INFO - 2025-06-26 17:24:52 --> Email Class Initialized
DEBUG - 2025-06-26 17:24:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:24:52 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:24:52 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:24:52 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:24:52 --> Cart Class Initialized
INFO - 2025-06-26 17:24:52 --> Upload Class Initialized
INFO - 2025-06-26 17:24:52 --> Model "M_App" initialized
INFO - 2025-06-26 17:24:52 --> Controller Class Initialized
INFO - 2025-06-26 17:24:52 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 17:24:52 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:24:52 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 17:24:52 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 17:24:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 17:24:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 17:24:52 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 17:24:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 17:24:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 17:24:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 17:24:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 17:24:53 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 17:24:53 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 17:24:53 --> Final output sent to browser
DEBUG - 2025-06-26 17:24:53 --> Total execution time: 0.0757
ERROR - 2025-06-26 17:24:57 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:24:57 --> Config Class Initialized
INFO - 2025-06-26 17:24:57 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:24:57 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:24:57 --> Utf8 Class Initialized
INFO - 2025-06-26 17:24:57 --> URI Class Initialized
INFO - 2025-06-26 17:24:57 --> Router Class Initialized
INFO - 2025-06-26 17:24:57 --> Output Class Initialized
INFO - 2025-06-26 17:24:57 --> Security Class Initialized
DEBUG - 2025-06-26 17:24:57 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:24:57 --> Input Class Initialized
INFO - 2025-06-26 17:24:57 --> Language Class Initialized
INFO - 2025-06-26 17:24:57 --> Loader Class Initialized
INFO - 2025-06-26 17:24:57 --> Helper loaded: url_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: form_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: file_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: security_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: date_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: log_helper
INFO - 2025-06-26 17:24:57 --> Database Driver Class Initialized
INFO - 2025-06-26 17:24:57 --> Email Class Initialized
DEBUG - 2025-06-26 17:24:57 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:24:57 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:24:57 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:24:57 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:24:57 --> Cart Class Initialized
INFO - 2025-06-26 17:24:57 --> Upload Class Initialized
INFO - 2025-06-26 17:24:57 --> Model "M_App" initialized
INFO - 2025-06-26 17:24:57 --> Controller Class Initialized
INFO - 2025-06-26 17:24:57 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 17:24:57 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 17:24:57 --> Final output sent to browser
DEBUG - 2025-06-26 17:24:57 --> Total execution time: 0.0357
ERROR - 2025-06-26 17:24:57 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:24:57 --> Config Class Initialized
INFO - 2025-06-26 17:24:57 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:24:57 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:24:57 --> Utf8 Class Initialized
INFO - 2025-06-26 17:24:57 --> URI Class Initialized
INFO - 2025-06-26 17:24:57 --> Router Class Initialized
INFO - 2025-06-26 17:24:57 --> Output Class Initialized
INFO - 2025-06-26 17:24:57 --> Security Class Initialized
DEBUG - 2025-06-26 17:24:57 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:24:57 --> Input Class Initialized
INFO - 2025-06-26 17:24:57 --> Language Class Initialized
INFO - 2025-06-26 17:24:57 --> Loader Class Initialized
INFO - 2025-06-26 17:24:57 --> Helper loaded: url_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: form_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: file_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: security_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: date_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:24:57 --> Helper loaded: log_helper
INFO - 2025-06-26 17:24:57 --> Database Driver Class Initialized
INFO - 2025-06-26 17:24:57 --> Email Class Initialized
DEBUG - 2025-06-26 17:24:57 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:24:57 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:24:57 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:24:57 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:24:57 --> Cart Class Initialized
INFO - 2025-06-26 17:24:57 --> Upload Class Initialized
INFO - 2025-06-26 17:24:57 --> Model "M_App" initialized
INFO - 2025-06-26 17:24:57 --> Controller Class Initialized
INFO - 2025-06-26 17:24:57 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 17:24:57 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 17:24:57 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 17:24:57 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 17:24:57 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 17:24:57 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:24:57 --> Final output sent to browser
DEBUG - 2025-06-26 17:24:57 --> Total execution time: 0.0480
ERROR - 2025-06-26 17:24:58 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 17:24:58 --> Config Class Initialized
INFO - 2025-06-26 17:24:58 --> Hooks Class Initialized
DEBUG - 2025-06-26 17:24:58 --> UTF-8 Support Enabled
INFO - 2025-06-26 17:24:58 --> Utf8 Class Initialized
INFO - 2025-06-26 17:24:58 --> URI Class Initialized
INFO - 2025-06-26 17:24:58 --> Router Class Initialized
INFO - 2025-06-26 17:24:58 --> Output Class Initialized
INFO - 2025-06-26 17:24:58 --> Security Class Initialized
DEBUG - 2025-06-26 17:24:58 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 17:24:58 --> Input Class Initialized
INFO - 2025-06-26 17:24:58 --> Language Class Initialized
INFO - 2025-06-26 17:24:58 --> Loader Class Initialized
INFO - 2025-06-26 17:24:58 --> Helper loaded: url_helper
INFO - 2025-06-26 17:24:58 --> Helper loaded: form_helper
INFO - 2025-06-26 17:24:58 --> Helper loaded: file_helper
INFO - 2025-06-26 17:24:58 --> Helper loaded: security_helper
INFO - 2025-06-26 17:24:58 --> Helper loaded: jms_helper
INFO - 2025-06-26 17:24:58 --> Helper loaded: date_helper
INFO - 2025-06-26 17:24:58 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 17:24:58 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 17:24:58 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 17:24:58 --> Helper loaded: log_helper
INFO - 2025-06-26 17:24:58 --> Database Driver Class Initialized
INFO - 2025-06-26 17:24:58 --> Email Class Initialized
DEBUG - 2025-06-26 17:24:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 17:24:58 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 17:24:58 --> Form Validation Class Initialized
DEBUG - 2025-06-26 17:24:58 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:24:58 --> Cart Class Initialized
INFO - 2025-06-26 17:24:58 --> Upload Class Initialized
INFO - 2025-06-26 17:24:58 --> Model "M_App" initialized
INFO - 2025-06-26 17:24:58 --> Controller Class Initialized
INFO - 2025-06-26 17:24:58 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 17:24:58 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 17:24:58 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 17:24:58 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 17:24:58 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 17:24:58 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 17:24:58 --> Final output sent to browser
DEBUG - 2025-06-26 17:24:58 --> Total execution time: 0.0526
ERROR - 2025-06-26 18:08:07 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:07 --> Config Class Initialized
INFO - 2025-06-26 18:08:07 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:07 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:07 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:07 --> URI Class Initialized
INFO - 2025-06-26 18:08:07 --> Router Class Initialized
INFO - 2025-06-26 18:08:07 --> Output Class Initialized
INFO - 2025-06-26 18:08:07 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:07 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:07 --> Input Class Initialized
INFO - 2025-06-26 18:08:07 --> Language Class Initialized
INFO - 2025-06-26 18:08:07 --> Loader Class Initialized
INFO - 2025-06-26 18:08:07 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:07 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:07 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:07 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:07 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:07 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:07 --> Cart Class Initialized
INFO - 2025-06-26 18:08:07 --> Upload Class Initialized
INFO - 2025-06-26 18:08:07 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:07 --> Controller Class Initialized
ERROR - 2025-06-26 18:08:07 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:07 --> Config Class Initialized
INFO - 2025-06-26 18:08:07 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:07 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:07 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:07 --> URI Class Initialized
INFO - 2025-06-26 18:08:07 --> Router Class Initialized
INFO - 2025-06-26 18:08:07 --> Output Class Initialized
INFO - 2025-06-26 18:08:07 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:07 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:07 --> Input Class Initialized
INFO - 2025-06-26 18:08:07 --> Language Class Initialized
INFO - 2025-06-26 18:08:07 --> Loader Class Initialized
INFO - 2025-06-26 18:08:07 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:07 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:07 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:07 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:07 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:07 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:07 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:07 --> Cart Class Initialized
INFO - 2025-06-26 18:08:07 --> Upload Class Initialized
INFO - 2025-06-26 18:08:07 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:07 --> Controller Class Initialized
DEBUG - 2025-06-26 18:08:07 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/admin/auth/login.php
INFO - 2025-06-26 18:08:07 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:07 --> Total execution time: 0.0221
ERROR - 2025-06-26 18:08:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:12 --> Config Class Initialized
INFO - 2025-06-26 18:08:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:12 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:12 --> URI Class Initialized
INFO - 2025-06-26 18:08:12 --> Router Class Initialized
INFO - 2025-06-26 18:08:12 --> Output Class Initialized
INFO - 2025-06-26 18:08:12 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:12 --> Input Class Initialized
INFO - 2025-06-26 18:08:12 --> Language Class Initialized
INFO - 2025-06-26 18:08:12 --> Loader Class Initialized
INFO - 2025-06-26 18:08:12 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:12 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:12 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:12 --> Cart Class Initialized
INFO - 2025-06-26 18:08:12 --> Upload Class Initialized
INFO - 2025-06-26 18:08:12 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:12 --> Controller Class Initialized
ERROR - 2025-06-26 18:08:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:12 --> Config Class Initialized
INFO - 2025-06-26 18:08:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:12 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:12 --> URI Class Initialized
INFO - 2025-06-26 18:08:12 --> Router Class Initialized
INFO - 2025-06-26 18:08:12 --> Output Class Initialized
INFO - 2025-06-26 18:08:12 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:12 --> Input Class Initialized
INFO - 2025-06-26 18:08:12 --> Language Class Initialized
INFO - 2025-06-26 18:08:12 --> Loader Class Initialized
INFO - 2025-06-26 18:08:12 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:12 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:12 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:12 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:12 --> Cart Class Initialized
INFO - 2025-06-26 18:08:12 --> Upload Class Initialized
INFO - 2025-06-26 18:08:12 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:12 --> Controller Class Initialized
DEBUG - 2025-06-26 18:08:12 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:12 --> File loaded: /home/bahari/Eproc-BTM/application/views/admin/auth/login.php
INFO - 2025-06-26 18:08:12 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:12 --> Total execution time: 0.0150
ERROR - 2025-06-26 18:08:15 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:15 --> Config Class Initialized
INFO - 2025-06-26 18:08:15 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:15 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:15 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:15 --> URI Class Initialized
INFO - 2025-06-26 18:08:15 --> Router Class Initialized
INFO - 2025-06-26 18:08:15 --> Output Class Initialized
INFO - 2025-06-26 18:08:15 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:15 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:15 --> Input Class Initialized
INFO - 2025-06-26 18:08:15 --> Language Class Initialized
INFO - 2025-06-26 18:08:15 --> Loader Class Initialized
INFO - 2025-06-26 18:08:15 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:15 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:15 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:15 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:15 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:15 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:15 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:15 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:15 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:15 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:15 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:15 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:15 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:15 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:15 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:15 --> Cart Class Initialized
INFO - 2025-06-26 18:08:15 --> Upload Class Initialized
INFO - 2025-06-26 18:08:15 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:15 --> Controller Class Initialized
ERROR - 2025-06-26 18:08:16 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:16 --> Config Class Initialized
INFO - 2025-06-26 18:08:16 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:16 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:16 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:16 --> URI Class Initialized
INFO - 2025-06-26 18:08:16 --> Router Class Initialized
INFO - 2025-06-26 18:08:16 --> Output Class Initialized
INFO - 2025-06-26 18:08:16 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:16 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:16 --> Input Class Initialized
INFO - 2025-06-26 18:08:16 --> Language Class Initialized
INFO - 2025-06-26 18:08:16 --> Loader Class Initialized
INFO - 2025-06-26 18:08:16 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:16 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:16 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:16 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:16 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:16 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:16 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:16 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:16 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:16 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:16 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:16 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:16 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:16 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:16 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:16 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:16 --> Cart Class Initialized
INFO - 2025-06-26 18:08:16 --> Upload Class Initialized
INFO - 2025-06-26 18:08:16 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:16 --> Controller Class Initialized
DEBUG - 2025-06-26 18:08:16 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:16 --> File loaded: /home/bahari/Eproc-BTM/application/views/admin/auth/login.php
INFO - 2025-06-26 18:08:16 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:16 --> Total execution time: 0.0117
ERROR - 2025-06-26 18:08:29 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:29 --> Config Class Initialized
INFO - 2025-06-26 18:08:29 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:29 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:29 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:29 --> URI Class Initialized
INFO - 2025-06-26 18:08:29 --> Router Class Initialized
INFO - 2025-06-26 18:08:29 --> Output Class Initialized
INFO - 2025-06-26 18:08:29 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:29 --> Input Class Initialized
INFO - 2025-06-26 18:08:29 --> Language Class Initialized
INFO - 2025-06-26 18:08:29 --> Loader Class Initialized
INFO - 2025-06-26 18:08:29 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:29 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:29 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:29 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:29 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:29 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:29 --> Cart Class Initialized
INFO - 2025-06-26 18:08:29 --> Upload Class Initialized
INFO - 2025-06-26 18:08:29 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:29 --> Controller Class Initialized
DEBUG - 2025-06-26 18:08:29 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:29 --> Language file loaded: language/english/form_validation_lang.php
ERROR - 2025-06-26 18:08:23 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:23 --> Config Class Initialized
INFO - 2025-06-26 18:08:23 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:23 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:23 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:23 --> URI Class Initialized
INFO - 2025-06-26 18:08:23 --> Router Class Initialized
INFO - 2025-06-26 18:08:23 --> Output Class Initialized
INFO - 2025-06-26 18:08:23 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:23 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:23 --> Input Class Initialized
INFO - 2025-06-26 18:08:23 --> Language Class Initialized
INFO - 2025-06-26 18:08:23 --> Loader Class Initialized
INFO - 2025-06-26 18:08:23 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:23 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:23 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:23 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:23 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:23 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:23 --> Cart Class Initialized
INFO - 2025-06-26 18:08:23 --> Upload Class Initialized
INFO - 2025-06-26 18:08:23 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:23 --> Controller Class Initialized
DEBUG - 2025-06-26 18:08:23 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/admin/auth/login.php
INFO - 2025-06-26 18:08:23 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:23 --> Total execution time: 0.0270
ERROR - 2025-06-26 18:08:23 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:23 --> Config Class Initialized
INFO - 2025-06-26 18:08:23 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:23 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:23 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:23 --> URI Class Initialized
INFO - 2025-06-26 18:08:23 --> Router Class Initialized
INFO - 2025-06-26 18:08:23 --> Output Class Initialized
INFO - 2025-06-26 18:08:23 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:23 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:23 --> Input Class Initialized
INFO - 2025-06-26 18:08:23 --> Language Class Initialized
INFO - 2025-06-26 18:08:23 --> Loader Class Initialized
INFO - 2025-06-26 18:08:23 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:23 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:23 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:23 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:23 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:23 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:23 --> Cart Class Initialized
INFO - 2025-06-26 18:08:23 --> Upload Class Initialized
INFO - 2025-06-26 18:08:23 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:23 --> Controller Class Initialized
DEBUG - 2025-06-26 18:08:23 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:23 --> Language file loaded: language/english/form_validation_lang.php
ERROR - 2025-06-26 18:08:23 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:23 --> Config Class Initialized
INFO - 2025-06-26 18:08:23 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:23 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:23 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:23 --> URI Class Initialized
INFO - 2025-06-26 18:08:23 --> Router Class Initialized
INFO - 2025-06-26 18:08:23 --> Output Class Initialized
INFO - 2025-06-26 18:08:23 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:23 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:23 --> Input Class Initialized
INFO - 2025-06-26 18:08:23 --> Language Class Initialized
INFO - 2025-06-26 18:08:23 --> Loader Class Initialized
INFO - 2025-06-26 18:08:23 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:23 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:23 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:23 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:23 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:23 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:23 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:23 --> Cart Class Initialized
INFO - 2025-06-26 18:08:23 --> Upload Class Initialized
INFO - 2025-06-26 18:08:23 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:23 --> Controller Class Initialized
DEBUG - 2025-06-26 18:08:23 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/admin/auth/login.php
INFO - 2025-06-26 18:08:23 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:23 --> Total execution time: 0.0252
ERROR - 2025-06-26 18:08:29 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:29 --> Config Class Initialized
INFO - 2025-06-26 18:08:29 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:29 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:29 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:29 --> URI Class Initialized
INFO - 2025-06-26 18:08:29 --> Router Class Initialized
INFO - 2025-06-26 18:08:29 --> Output Class Initialized
INFO - 2025-06-26 18:08:29 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:29 --> Input Class Initialized
INFO - 2025-06-26 18:08:29 --> Language Class Initialized
INFO - 2025-06-26 18:08:29 --> Loader Class Initialized
INFO - 2025-06-26 18:08:29 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:29 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:29 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:29 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:29 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:29 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:29 --> Cart Class Initialized
INFO - 2025-06-26 18:08:29 --> Upload Class Initialized
INFO - 2025-06-26 18:08:29 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:29 --> Controller Class Initialized
DEBUG - 2025-06-26 18:08:29 --> Form_validation class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:29 --> Language file loaded: language/english/form_validation_lang.php
ERROR - 2025-06-26 18:08:29 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:29 --> Config Class Initialized
INFO - 2025-06-26 18:08:29 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:29 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:29 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:29 --> URI Class Initialized
INFO - 2025-06-26 18:08:29 --> Router Class Initialized
INFO - 2025-06-26 18:08:29 --> Output Class Initialized
INFO - 2025-06-26 18:08:29 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:29 --> Input Class Initialized
INFO - 2025-06-26 18:08:29 --> Language Class Initialized
INFO - 2025-06-26 18:08:29 --> Loader Class Initialized
INFO - 2025-06-26 18:08:29 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:29 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:29 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:29 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:29 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:29 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:29 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:29 --> Cart Class Initialized
INFO - 2025-06-26 18:08:29 --> Upload Class Initialized
INFO - 2025-06-26 18:08:29 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:29 --> Controller Class Initialized
INFO - 2025-06-26 18:08:29 --> Model "M_admin" initialized
INFO - 2025-06-26 18:08:29 --> Model "M_pegawai" initialized
ERROR - 2025-06-26 18:08:29 --> Severity: Notice --> Undefined variable: m /home/bahari/Eproc-BTM/application/views/admin/dashboard.php 110
INFO - 2025-06-26 18:08:29 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:08:29 --> File loaded: /home/bahari/Eproc-BTM/application/views/admin/dashboard.php
INFO - 2025-06-26 18:08:29 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:08:29 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:08:29 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:08:29 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:29 --> Total execution time: 0.1819
ERROR - 2025-06-26 18:08:32 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:32 --> Config Class Initialized
INFO - 2025-06-26 18:08:32 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:32 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:32 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:32 --> URI Class Initialized
INFO - 2025-06-26 18:08:32 --> Router Class Initialized
INFO - 2025-06-26 18:08:32 --> Output Class Initialized
INFO - 2025-06-26 18:08:32 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:32 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:32 --> Input Class Initialized
INFO - 2025-06-26 18:08:32 --> Language Class Initialized
INFO - 2025-06-26 18:08:32 --> Loader Class Initialized
INFO - 2025-06-26 18:08:32 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:32 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:32 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:32 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:32 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:32 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:32 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:32 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:32 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:32 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:32 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:32 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:32 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:32 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:32 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:32 --> Cart Class Initialized
INFO - 2025-06-26 18:08:32 --> Upload Class Initialized
INFO - 2025-06-26 18:08:32 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:32 --> Controller Class Initialized
INFO - 2025-06-26 18:08:32 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:08:32 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:32 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:08:32 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:08:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:08:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:08:32 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:08:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:08:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:08:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:08:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:08:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:08:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:08:32 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:32 --> Total execution time: 0.0807
ERROR - 2025-06-26 18:08:37 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:37 --> Config Class Initialized
INFO - 2025-06-26 18:08:37 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:37 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:37 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:37 --> URI Class Initialized
INFO - 2025-06-26 18:08:37 --> Router Class Initialized
INFO - 2025-06-26 18:08:37 --> Output Class Initialized
INFO - 2025-06-26 18:08:37 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:37 --> Input Class Initialized
INFO - 2025-06-26 18:08:37 --> Language Class Initialized
INFO - 2025-06-26 18:08:37 --> Loader Class Initialized
INFO - 2025-06-26 18:08:37 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:37 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:37 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:37 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:37 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:37 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:37 --> Cart Class Initialized
INFO - 2025-06-26 18:08:37 --> Upload Class Initialized
INFO - 2025-06-26 18:08:37 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:37 --> Controller Class Initialized
INFO - 2025-06-26 18:08:37 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:08:37 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:08:37 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:37 --> Total execution time: 0.0255
ERROR - 2025-06-26 18:08:37 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:37 --> Config Class Initialized
INFO - 2025-06-26 18:08:37 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:37 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:37 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:37 --> URI Class Initialized
INFO - 2025-06-26 18:08:37 --> Router Class Initialized
INFO - 2025-06-26 18:08:37 --> Output Class Initialized
INFO - 2025-06-26 18:08:37 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:37 --> Input Class Initialized
INFO - 2025-06-26 18:08:37 --> Language Class Initialized
INFO - 2025-06-26 18:08:37 --> Loader Class Initialized
INFO - 2025-06-26 18:08:37 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:37 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:37 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:37 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:37 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:37 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:37 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:37 --> Cart Class Initialized
INFO - 2025-06-26 18:08:37 --> Upload Class Initialized
INFO - 2025-06-26 18:08:37 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:37 --> Controller Class Initialized
INFO - 2025-06-26 18:08:37 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:08:37 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:08:37 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:08:37 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:08:37 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:08:37 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:38 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:38 --> Total execution time: 0.0667
ERROR - 2025-06-26 18:08:38 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:38 --> Config Class Initialized
INFO - 2025-06-26 18:08:38 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:38 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:38 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:38 --> URI Class Initialized
INFO - 2025-06-26 18:08:38 --> Router Class Initialized
INFO - 2025-06-26 18:08:38 --> Output Class Initialized
INFO - 2025-06-26 18:08:38 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:38 --> Input Class Initialized
INFO - 2025-06-26 18:08:38 --> Language Class Initialized
INFO - 2025-06-26 18:08:38 --> Loader Class Initialized
INFO - 2025-06-26 18:08:38 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:38 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:38 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:38 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:38 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:38 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:38 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:38 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:38 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:38 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:38 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:38 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:38 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:38 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:38 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:38 --> Cart Class Initialized
INFO - 2025-06-26 18:08:38 --> Upload Class Initialized
INFO - 2025-06-26 18:08:38 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:38 --> Controller Class Initialized
INFO - 2025-06-26 18:08:38 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:08:38 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:08:38 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:08:38 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:08:38 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:08:38 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:38 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:38 --> Total execution time: 0.0447
ERROR - 2025-06-26 18:08:41 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:41 --> Config Class Initialized
INFO - 2025-06-26 18:08:41 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:41 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:41 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:41 --> URI Class Initialized
INFO - 2025-06-26 18:08:41 --> Router Class Initialized
INFO - 2025-06-26 18:08:41 --> Output Class Initialized
INFO - 2025-06-26 18:08:41 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:41 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:41 --> Input Class Initialized
INFO - 2025-06-26 18:08:41 --> Language Class Initialized
INFO - 2025-06-26 18:08:41 --> Loader Class Initialized
INFO - 2025-06-26 18:08:41 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:41 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:41 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:41 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:41 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:41 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:41 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:41 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:41 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:41 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:41 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:41 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:41 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:41 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:41 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:41 --> Cart Class Initialized
INFO - 2025-06-26 18:08:41 --> Upload Class Initialized
INFO - 2025-06-26 18:08:41 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:41 --> Controller Class Initialized
INFO - 2025-06-26 18:08:41 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:08:41 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:08:41 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:08:41 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:08:41 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:08:41 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:41 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:41 --> Total execution time: 0.0732
ERROR - 2025-06-26 18:08:52 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:52 --> Config Class Initialized
INFO - 2025-06-26 18:08:52 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:52 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:52 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:52 --> URI Class Initialized
INFO - 2025-06-26 18:08:52 --> Router Class Initialized
INFO - 2025-06-26 18:08:52 --> Output Class Initialized
INFO - 2025-06-26 18:08:52 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:52 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:52 --> Input Class Initialized
INFO - 2025-06-26 18:08:52 --> Language Class Initialized
INFO - 2025-06-26 18:08:52 --> Loader Class Initialized
INFO - 2025-06-26 18:08:52 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:52 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:52 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:52 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:52 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:52 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:52 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:52 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:52 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:52 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:52 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:52 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:52 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:52 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:52 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:52 --> Cart Class Initialized
INFO - 2025-06-26 18:08:52 --> Upload Class Initialized
INFO - 2025-06-26 18:08:52 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:52 --> Controller Class Initialized
INFO - 2025-06-26 18:08:52 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:08:52 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:52 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:08:52 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:08:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:08:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:08:52 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:08:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:08:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:08:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:08:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:08:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:08:52 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:08:52 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:52 --> Total execution time: 0.1024
ERROR - 2025-06-26 18:08:53 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:53 --> Config Class Initialized
INFO - 2025-06-26 18:08:53 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:53 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:53 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:53 --> URI Class Initialized
INFO - 2025-06-26 18:08:53 --> Router Class Initialized
INFO - 2025-06-26 18:08:53 --> Output Class Initialized
INFO - 2025-06-26 18:08:53 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:53 --> Input Class Initialized
INFO - 2025-06-26 18:08:53 --> Language Class Initialized
INFO - 2025-06-26 18:08:53 --> Loader Class Initialized
INFO - 2025-06-26 18:08:53 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:53 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:53 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:53 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:53 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:53 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:53 --> Cart Class Initialized
INFO - 2025-06-26 18:08:53 --> Upload Class Initialized
INFO - 2025-06-26 18:08:53 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:53 --> Controller Class Initialized
INFO - 2025-06-26 18:08:53 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:08:53 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:08:53 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:08:53 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:08:53 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:08:53 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:53 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:53 --> Total execution time: 0.0802
ERROR - 2025-06-26 18:08:53 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:53 --> Config Class Initialized
INFO - 2025-06-26 18:08:53 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:53 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:53 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:53 --> URI Class Initialized
INFO - 2025-06-26 18:08:53 --> Router Class Initialized
INFO - 2025-06-26 18:08:53 --> Output Class Initialized
INFO - 2025-06-26 18:08:53 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:53 --> Input Class Initialized
INFO - 2025-06-26 18:08:53 --> Language Class Initialized
INFO - 2025-06-26 18:08:53 --> Loader Class Initialized
INFO - 2025-06-26 18:08:53 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:53 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:53 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:53 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:53 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:53 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:53 --> Cart Class Initialized
INFO - 2025-06-26 18:08:53 --> Upload Class Initialized
INFO - 2025-06-26 18:08:53 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:53 --> Controller Class Initialized
INFO - 2025-06-26 18:08:53 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:08:53 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:08:53 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:53 --> Total execution time: 0.0299
ERROR - 2025-06-26 18:08:53 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:53 --> Config Class Initialized
INFO - 2025-06-26 18:08:53 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:53 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:53 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:53 --> URI Class Initialized
INFO - 2025-06-26 18:08:53 --> Router Class Initialized
INFO - 2025-06-26 18:08:53 --> Output Class Initialized
INFO - 2025-06-26 18:08:53 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:53 --> Input Class Initialized
INFO - 2025-06-26 18:08:53 --> Language Class Initialized
INFO - 2025-06-26 18:08:53 --> Loader Class Initialized
INFO - 2025-06-26 18:08:53 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:53 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:53 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:53 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:53 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:53 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:53 --> Cart Class Initialized
INFO - 2025-06-26 18:08:53 --> Upload Class Initialized
INFO - 2025-06-26 18:08:53 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:53 --> Controller Class Initialized
INFO - 2025-06-26 18:08:53 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:08:53 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:53 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:53 --> Total execution time: 0.0998
ERROR - 2025-06-26 18:08:53 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:08:53 --> Config Class Initialized
INFO - 2025-06-26 18:08:53 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:08:53 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:08:53 --> Utf8 Class Initialized
INFO - 2025-06-26 18:08:53 --> URI Class Initialized
INFO - 2025-06-26 18:08:53 --> Router Class Initialized
INFO - 2025-06-26 18:08:53 --> Output Class Initialized
INFO - 2025-06-26 18:08:53 --> Security Class Initialized
DEBUG - 2025-06-26 18:08:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:08:53 --> Input Class Initialized
INFO - 2025-06-26 18:08:53 --> Language Class Initialized
INFO - 2025-06-26 18:08:53 --> Loader Class Initialized
INFO - 2025-06-26 18:08:53 --> Helper loaded: url_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: form_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: file_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: security_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: date_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:08:53 --> Helper loaded: log_helper
INFO - 2025-06-26 18:08:53 --> Database Driver Class Initialized
INFO - 2025-06-26 18:08:53 --> Email Class Initialized
DEBUG - 2025-06-26 18:08:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:08:53 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:08:53 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:08:53 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:53 --> Cart Class Initialized
INFO - 2025-06-26 18:08:53 --> Upload Class Initialized
INFO - 2025-06-26 18:08:53 --> Model "M_App" initialized
INFO - 2025-06-26 18:08:53 --> Controller Class Initialized
INFO - 2025-06-26 18:08:53 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:08:53 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:08:53 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:08:53 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:08:53 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:08:53 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:08:53 --> Final output sent to browser
DEBUG - 2025-06-26 18:08:53 --> Total execution time: 0.0562
ERROR - 2025-06-26 18:09:56 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:09:56 --> Config Class Initialized
INFO - 2025-06-26 18:09:56 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:09:56 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:09:56 --> Utf8 Class Initialized
INFO - 2025-06-26 18:09:56 --> URI Class Initialized
INFO - 2025-06-26 18:09:56 --> Router Class Initialized
INFO - 2025-06-26 18:09:56 --> Output Class Initialized
INFO - 2025-06-26 18:09:56 --> Security Class Initialized
DEBUG - 2025-06-26 18:09:56 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:09:56 --> Input Class Initialized
INFO - 2025-06-26 18:09:56 --> Language Class Initialized
INFO - 2025-06-26 18:09:56 --> Loader Class Initialized
INFO - 2025-06-26 18:09:56 --> Helper loaded: url_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: form_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: file_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: security_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: date_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: log_helper
INFO - 2025-06-26 18:09:56 --> Database Driver Class Initialized
INFO - 2025-06-26 18:09:56 --> Email Class Initialized
DEBUG - 2025-06-26 18:09:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:09:56 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:09:56 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:09:56 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:09:56 --> Cart Class Initialized
INFO - 2025-06-26 18:09:56 --> Upload Class Initialized
INFO - 2025-06-26 18:09:56 --> Model "M_App" initialized
INFO - 2025-06-26 18:09:56 --> Controller Class Initialized
INFO - 2025-06-26 18:09:56 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:09:56 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:09:56 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:09:56 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:09:56 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:09:56 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 18:09:56 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:09:56 --> Final output sent to browser
DEBUG - 2025-06-26 18:09:56 --> Total execution time: 0.0963
ERROR - 2025-06-26 18:09:56 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:09:56 --> Config Class Initialized
INFO - 2025-06-26 18:09:56 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:09:56 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:09:56 --> Utf8 Class Initialized
INFO - 2025-06-26 18:09:56 --> URI Class Initialized
INFO - 2025-06-26 18:09:56 --> Router Class Initialized
INFO - 2025-06-26 18:09:56 --> Output Class Initialized
INFO - 2025-06-26 18:09:56 --> Security Class Initialized
DEBUG - 2025-06-26 18:09:56 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:09:56 --> Input Class Initialized
INFO - 2025-06-26 18:09:56 --> Language Class Initialized
INFO - 2025-06-26 18:09:56 --> Loader Class Initialized
INFO - 2025-06-26 18:09:56 --> Helper loaded: url_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: form_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: file_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: security_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: date_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: log_helper
INFO - 2025-06-26 18:09:56 --> Database Driver Class Initialized
INFO - 2025-06-26 18:09:56 --> Email Class Initialized
DEBUG - 2025-06-26 18:09:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:09:56 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:09:56 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:09:56 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:09:56 --> Cart Class Initialized
INFO - 2025-06-26 18:09:56 --> Upload Class Initialized
INFO - 2025-06-26 18:09:56 --> Model "M_App" initialized
INFO - 2025-06-26 18:09:56 --> Controller Class Initialized
INFO - 2025-06-26 18:09:56 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:09:56 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:09:56 --> Final output sent to browser
DEBUG - 2025-06-26 18:09:56 --> Total execution time: 0.1353
ERROR - 2025-06-26 18:09:56 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:09:56 --> Config Class Initialized
INFO - 2025-06-26 18:09:56 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:09:56 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:09:56 --> Utf8 Class Initialized
INFO - 2025-06-26 18:09:56 --> URI Class Initialized
INFO - 2025-06-26 18:09:56 --> Router Class Initialized
INFO - 2025-06-26 18:09:56 --> Output Class Initialized
INFO - 2025-06-26 18:09:56 --> Security Class Initialized
DEBUG - 2025-06-26 18:09:56 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:09:56 --> Input Class Initialized
INFO - 2025-06-26 18:09:56 --> Language Class Initialized
INFO - 2025-06-26 18:09:56 --> Loader Class Initialized
INFO - 2025-06-26 18:09:56 --> Helper loaded: url_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: form_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: file_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: security_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: date_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:09:56 --> Helper loaded: log_helper
INFO - 2025-06-26 18:09:56 --> Database Driver Class Initialized
INFO - 2025-06-26 18:09:56 --> Email Class Initialized
DEBUG - 2025-06-26 18:09:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:09:56 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:09:56 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:09:56 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:09:56 --> Cart Class Initialized
INFO - 2025-06-26 18:09:56 --> Upload Class Initialized
INFO - 2025-06-26 18:09:56 --> Model "M_App" initialized
INFO - 2025-06-26 18:09:56 --> Controller Class Initialized
INFO - 2025-06-26 18:09:56 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:09:56 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:09:56 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:09:56 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:09:56 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:09:56 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:09:57 --> Final output sent to browser
DEBUG - 2025-06-26 18:09:57 --> Total execution time: 0.0940
ERROR - 2025-06-26 18:10:04 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:10:04 --> Config Class Initialized
INFO - 2025-06-26 18:10:04 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:10:04 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:10:04 --> Utf8 Class Initialized
INFO - 2025-06-26 18:10:04 --> URI Class Initialized
INFO - 2025-06-26 18:10:04 --> Router Class Initialized
INFO - 2025-06-26 18:10:04 --> Output Class Initialized
INFO - 2025-06-26 18:10:04 --> Security Class Initialized
DEBUG - 2025-06-26 18:10:04 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:10:04 --> Input Class Initialized
INFO - 2025-06-26 18:10:04 --> Language Class Initialized
INFO - 2025-06-26 18:10:04 --> Loader Class Initialized
INFO - 2025-06-26 18:10:04 --> Helper loaded: url_helper
INFO - 2025-06-26 18:10:04 --> Helper loaded: form_helper
INFO - 2025-06-26 18:10:04 --> Helper loaded: file_helper
INFO - 2025-06-26 18:10:04 --> Helper loaded: security_helper
INFO - 2025-06-26 18:10:04 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:10:04 --> Helper loaded: date_helper
INFO - 2025-06-26 18:10:04 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:10:04 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:10:04 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:10:04 --> Helper loaded: log_helper
INFO - 2025-06-26 18:10:04 --> Database Driver Class Initialized
INFO - 2025-06-26 18:10:04 --> Email Class Initialized
DEBUG - 2025-06-26 18:10:04 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:10:04 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:10:04 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:10:04 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:04 --> Cart Class Initialized
INFO - 2025-06-26 18:10:04 --> Upload Class Initialized
INFO - 2025-06-26 18:10:04 --> Model "M_App" initialized
INFO - 2025-06-26 18:10:04 --> Controller Class Initialized
INFO - 2025-06-26 18:10:04 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:10:04 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:09:58 --> Final output sent to browser
DEBUG - 2025-06-26 18:09:58 --> Total execution time: -5.7506
ERROR - 2025-06-26 18:09:58 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:09:58 --> Config Class Initialized
INFO - 2025-06-26 18:09:58 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:09:58 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:09:58 --> Utf8 Class Initialized
INFO - 2025-06-26 18:09:58 --> URI Class Initialized
INFO - 2025-06-26 18:09:58 --> Router Class Initialized
INFO - 2025-06-26 18:09:58 --> Output Class Initialized
INFO - 2025-06-26 18:09:58 --> Security Class Initialized
DEBUG - 2025-06-26 18:09:58 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:09:58 --> Input Class Initialized
INFO - 2025-06-26 18:09:58 --> Language Class Initialized
INFO - 2025-06-26 18:09:58 --> Loader Class Initialized
INFO - 2025-06-26 18:09:58 --> Helper loaded: url_helper
INFO - 2025-06-26 18:09:58 --> Helper loaded: form_helper
INFO - 2025-06-26 18:09:58 --> Helper loaded: file_helper
INFO - 2025-06-26 18:09:58 --> Helper loaded: security_helper
INFO - 2025-06-26 18:09:58 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:09:58 --> Helper loaded: date_helper
INFO - 2025-06-26 18:09:58 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:09:58 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:09:58 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:09:58 --> Helper loaded: log_helper
INFO - 2025-06-26 18:09:58 --> Database Driver Class Initialized
INFO - 2025-06-26 18:09:58 --> Email Class Initialized
DEBUG - 2025-06-26 18:09:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:09:58 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:09:58 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:09:58 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:09:58 --> Cart Class Initialized
INFO - 2025-06-26 18:09:58 --> Upload Class Initialized
INFO - 2025-06-26 18:09:58 --> Model "M_App" initialized
INFO - 2025-06-26 18:09:58 --> Controller Class Initialized
INFO - 2025-06-26 18:09:58 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:09:58 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:09:58 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:09:58 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:09:58 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:09:58 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:09:58 --> Final output sent to browser
DEBUG - 2025-06-26 18:09:58 --> Total execution time: 0.0844
ERROR - 2025-06-26 18:10:07 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:10:07 --> Config Class Initialized
INFO - 2025-06-26 18:10:07 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:10:07 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:10:07 --> Utf8 Class Initialized
INFO - 2025-06-26 18:10:07 --> URI Class Initialized
INFO - 2025-06-26 18:10:07 --> Router Class Initialized
INFO - 2025-06-26 18:10:07 --> Output Class Initialized
INFO - 2025-06-26 18:10:07 --> Security Class Initialized
DEBUG - 2025-06-26 18:10:07 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:10:07 --> Input Class Initialized
INFO - 2025-06-26 18:10:07 --> Language Class Initialized
INFO - 2025-06-26 18:10:07 --> Loader Class Initialized
INFO - 2025-06-26 18:10:07 --> Helper loaded: url_helper
INFO - 2025-06-26 18:10:07 --> Helper loaded: form_helper
INFO - 2025-06-26 18:10:07 --> Helper loaded: file_helper
INFO - 2025-06-26 18:10:07 --> Helper loaded: security_helper
INFO - 2025-06-26 18:10:07 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:10:07 --> Helper loaded: date_helper
INFO - 2025-06-26 18:10:07 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:10:07 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:10:07 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:10:07 --> Helper loaded: log_helper
INFO - 2025-06-26 18:10:07 --> Database Driver Class Initialized
INFO - 2025-06-26 18:10:07 --> Email Class Initialized
DEBUG - 2025-06-26 18:10:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:10:07 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:10:07 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:10:07 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:07 --> Cart Class Initialized
INFO - 2025-06-26 18:10:07 --> Upload Class Initialized
INFO - 2025-06-26 18:10:07 --> Model "M_App" initialized
INFO - 2025-06-26 18:10:07 --> Controller Class Initialized
INFO - 2025-06-26 18:10:07 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:10:07 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:07 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:10:07 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:10:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:10:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:10:07 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:10:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:10:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:10:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:10:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:10:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:10:07 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:10:07 --> Final output sent to browser
DEBUG - 2025-06-26 18:10:07 --> Total execution time: 0.0484
ERROR - 2025-06-26 18:10:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:10:12 --> Config Class Initialized
INFO - 2025-06-26 18:10:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:10:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:10:12 --> Utf8 Class Initialized
INFO - 2025-06-26 18:10:12 --> URI Class Initialized
INFO - 2025-06-26 18:10:12 --> Router Class Initialized
INFO - 2025-06-26 18:10:12 --> Output Class Initialized
INFO - 2025-06-26 18:10:12 --> Security Class Initialized
DEBUG - 2025-06-26 18:10:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:10:12 --> Input Class Initialized
INFO - 2025-06-26 18:10:12 --> Language Class Initialized
INFO - 2025-06-26 18:10:12 --> Loader Class Initialized
INFO - 2025-06-26 18:10:12 --> Helper loaded: url_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: form_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: file_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: security_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: date_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: log_helper
INFO - 2025-06-26 18:10:12 --> Database Driver Class Initialized
INFO - 2025-06-26 18:10:12 --> Email Class Initialized
DEBUG - 2025-06-26 18:10:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:10:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:10:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:10:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:12 --> Cart Class Initialized
INFO - 2025-06-26 18:10:12 --> Upload Class Initialized
INFO - 2025-06-26 18:10:12 --> Model "M_App" initialized
INFO - 2025-06-26 18:10:12 --> Controller Class Initialized
INFO - 2025-06-26 18:10:12 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:10:12 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:10:12 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:10:12 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:10:12 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:10:12 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:12 --> Final output sent to browser
DEBUG - 2025-06-26 18:10:12 --> Total execution time: 0.0764
ERROR - 2025-06-26 18:10:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:10:12 --> Config Class Initialized
INFO - 2025-06-26 18:10:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:10:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:10:12 --> Utf8 Class Initialized
INFO - 2025-06-26 18:10:12 --> URI Class Initialized
INFO - 2025-06-26 18:10:12 --> Router Class Initialized
INFO - 2025-06-26 18:10:12 --> Output Class Initialized
INFO - 2025-06-26 18:10:12 --> Security Class Initialized
DEBUG - 2025-06-26 18:10:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:10:12 --> Input Class Initialized
INFO - 2025-06-26 18:10:12 --> Language Class Initialized
INFO - 2025-06-26 18:10:12 --> Loader Class Initialized
INFO - 2025-06-26 18:10:12 --> Helper loaded: url_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: form_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: file_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: security_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: date_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: log_helper
INFO - 2025-06-26 18:10:12 --> Database Driver Class Initialized
INFO - 2025-06-26 18:10:12 --> Email Class Initialized
DEBUG - 2025-06-26 18:10:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:10:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:10:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:10:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:12 --> Cart Class Initialized
INFO - 2025-06-26 18:10:12 --> Upload Class Initialized
INFO - 2025-06-26 18:10:12 --> Model "M_App" initialized
INFO - 2025-06-26 18:10:12 --> Controller Class Initialized
INFO - 2025-06-26 18:10:12 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:10:12 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:10:12 --> Final output sent to browser
DEBUG - 2025-06-26 18:10:12 --> Total execution time: 0.0199
ERROR - 2025-06-26 18:10:12 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:10:12 --> Config Class Initialized
INFO - 2025-06-26 18:10:12 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:10:12 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:10:12 --> Utf8 Class Initialized
INFO - 2025-06-26 18:10:12 --> URI Class Initialized
INFO - 2025-06-26 18:10:12 --> Router Class Initialized
INFO - 2025-06-26 18:10:12 --> Output Class Initialized
INFO - 2025-06-26 18:10:12 --> Security Class Initialized
DEBUG - 2025-06-26 18:10:12 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:10:12 --> Input Class Initialized
INFO - 2025-06-26 18:10:12 --> Language Class Initialized
INFO - 2025-06-26 18:10:12 --> Loader Class Initialized
INFO - 2025-06-26 18:10:12 --> Helper loaded: url_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: form_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: file_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: security_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: date_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:10:12 --> Helper loaded: log_helper
INFO - 2025-06-26 18:10:12 --> Database Driver Class Initialized
INFO - 2025-06-26 18:10:12 --> Email Class Initialized
DEBUG - 2025-06-26 18:10:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:10:12 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:10:12 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:10:12 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:12 --> Cart Class Initialized
INFO - 2025-06-26 18:10:12 --> Upload Class Initialized
INFO - 2025-06-26 18:10:12 --> Model "M_App" initialized
INFO - 2025-06-26 18:10:12 --> Controller Class Initialized
INFO - 2025-06-26 18:10:12 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:10:12 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:10:12 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:10:12 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:10:12 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:10:12 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:12 --> Final output sent to browser
DEBUG - 2025-06-26 18:10:12 --> Total execution time: 0.0901
ERROR - 2025-06-26 18:10:23 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:10:23 --> Config Class Initialized
INFO - 2025-06-26 18:10:23 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:10:23 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:10:23 --> Utf8 Class Initialized
INFO - 2025-06-26 18:10:23 --> URI Class Initialized
INFO - 2025-06-26 18:10:23 --> Router Class Initialized
INFO - 2025-06-26 18:10:23 --> Output Class Initialized
INFO - 2025-06-26 18:10:23 --> Security Class Initialized
DEBUG - 2025-06-26 18:10:23 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:10:23 --> Input Class Initialized
INFO - 2025-06-26 18:10:23 --> Language Class Initialized
INFO - 2025-06-26 18:10:23 --> Loader Class Initialized
INFO - 2025-06-26 18:10:23 --> Helper loaded: url_helper
INFO - 2025-06-26 18:10:23 --> Helper loaded: form_helper
INFO - 2025-06-26 18:10:23 --> Helper loaded: file_helper
INFO - 2025-06-26 18:10:23 --> Helper loaded: security_helper
INFO - 2025-06-26 18:10:23 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:10:23 --> Helper loaded: date_helper
INFO - 2025-06-26 18:10:23 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:10:23 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:10:23 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:10:23 --> Helper loaded: log_helper
INFO - 2025-06-26 18:10:23 --> Database Driver Class Initialized
INFO - 2025-06-26 18:10:23 --> Email Class Initialized
DEBUG - 2025-06-26 18:10:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:10:23 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:10:23 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:10:23 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:23 --> Cart Class Initialized
INFO - 2025-06-26 18:10:23 --> Upload Class Initialized
INFO - 2025-06-26 18:10:23 --> Model "M_App" initialized
INFO - 2025-06-26 18:10:23 --> Controller Class Initialized
INFO - 2025-06-26 18:10:23 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:10:23 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:10:23 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:10:23 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:10:23 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:10:23 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:23 --> Final output sent to browser
DEBUG - 2025-06-26 18:10:23 --> Total execution time: 0.0568
ERROR - 2025-06-26 18:10:24 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:10:24 --> Config Class Initialized
INFO - 2025-06-26 18:10:24 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:10:24 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:10:24 --> Utf8 Class Initialized
INFO - 2025-06-26 18:10:24 --> URI Class Initialized
INFO - 2025-06-26 18:10:24 --> Router Class Initialized
INFO - 2025-06-26 18:10:24 --> Output Class Initialized
INFO - 2025-06-26 18:10:24 --> Security Class Initialized
DEBUG - 2025-06-26 18:10:24 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:10:24 --> Input Class Initialized
INFO - 2025-06-26 18:10:24 --> Language Class Initialized
INFO - 2025-06-26 18:10:24 --> Loader Class Initialized
INFO - 2025-06-26 18:10:24 --> Helper loaded: url_helper
INFO - 2025-06-26 18:10:24 --> Helper loaded: form_helper
INFO - 2025-06-26 18:10:24 --> Helper loaded: file_helper
INFO - 2025-06-26 18:10:24 --> Helper loaded: security_helper
INFO - 2025-06-26 18:10:24 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:10:24 --> Helper loaded: date_helper
INFO - 2025-06-26 18:10:24 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:10:24 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:10:24 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:10:24 --> Helper loaded: log_helper
INFO - 2025-06-26 18:10:24 --> Database Driver Class Initialized
INFO - 2025-06-26 18:10:24 --> Email Class Initialized
DEBUG - 2025-06-26 18:10:24 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:10:24 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:10:24 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:10:24 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:24 --> Cart Class Initialized
INFO - 2025-06-26 18:10:24 --> Upload Class Initialized
INFO - 2025-06-26 18:10:24 --> Model "M_App" initialized
INFO - 2025-06-26 18:10:24 --> Controller Class Initialized
INFO - 2025-06-26 18:10:24 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:10:24 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:10:24 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:10:24 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:10:24 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:10:24 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:24 --> Final output sent to browser
DEBUG - 2025-06-26 18:10:24 --> Total execution time: 0.0584
ERROR - 2025-06-26 18:10:26 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:10:26 --> Config Class Initialized
INFO - 2025-06-26 18:10:26 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:10:26 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:10:26 --> Utf8 Class Initialized
INFO - 2025-06-26 18:10:26 --> URI Class Initialized
INFO - 2025-06-26 18:10:26 --> Router Class Initialized
INFO - 2025-06-26 18:10:26 --> Output Class Initialized
INFO - 2025-06-26 18:10:26 --> Security Class Initialized
DEBUG - 2025-06-26 18:10:26 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:10:26 --> Input Class Initialized
INFO - 2025-06-26 18:10:26 --> Language Class Initialized
INFO - 2025-06-26 18:10:26 --> Loader Class Initialized
INFO - 2025-06-26 18:10:26 --> Helper loaded: url_helper
INFO - 2025-06-26 18:10:26 --> Helper loaded: form_helper
INFO - 2025-06-26 18:10:26 --> Helper loaded: file_helper
INFO - 2025-06-26 18:10:26 --> Helper loaded: security_helper
INFO - 2025-06-26 18:10:26 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:10:26 --> Helper loaded: date_helper
INFO - 2025-06-26 18:10:26 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:10:26 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:10:26 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:10:26 --> Helper loaded: log_helper
INFO - 2025-06-26 18:10:26 --> Database Driver Class Initialized
INFO - 2025-06-26 18:10:26 --> Email Class Initialized
DEBUG - 2025-06-26 18:10:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:10:26 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:10:26 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:10:26 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:10:26 --> Cart Class Initialized
INFO - 2025-06-26 18:10:26 --> Upload Class Initialized
INFO - 2025-06-26 18:10:26 --> Model "M_App" initialized
INFO - 2025-06-26 18:10:26 --> Controller Class Initialized
INFO - 2025-06-26 18:10:26 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:10:26 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:10:26 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:10:26 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:10:26 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:10:26 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 18:10:26 --> ajax_list_investasi called with ID: UjlIaDcxb001U0lYdFdkNitZWEZidz09
DEBUG - 2025-06-26 18:10:26 --> Decrypted ID: BK_22
DEBUG - 2025-06-26 18:10:26 --> ajax_list_investasi response: {"draw":1,"recordsTotal":0,"recordsFiltered":0,"data":[],"debug_info":{"id_encrypted":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","id_decrypted":"BK_22","total_found":0,"query_executed":"success"}}
INFO - 2025-06-26 18:10:26 --> Final output sent to browser
DEBUG - 2025-06-26 18:10:26 --> Total execution time: 0.0357
ERROR - 2025-06-26 18:11:03 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:03 --> Config Class Initialized
INFO - 2025-06-26 18:11:03 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:03 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:03 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:03 --> URI Class Initialized
INFO - 2025-06-26 18:11:03 --> Router Class Initialized
INFO - 2025-06-26 18:11:03 --> Output Class Initialized
INFO - 2025-06-26 18:11:03 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:03 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:03 --> Input Class Initialized
INFO - 2025-06-26 18:11:03 --> Language Class Initialized
INFO - 2025-06-26 18:11:03 --> Loader Class Initialized
INFO - 2025-06-26 18:11:03 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:03 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:03 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:03 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:03 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:03 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:03 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:03 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:03 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:03 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:03 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:03 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:03 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:03 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:03 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:03 --> Cart Class Initialized
INFO - 2025-06-26 18:11:03 --> Upload Class Initialized
INFO - 2025-06-26 18:11:03 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:03 --> Controller Class Initialized
INFO - 2025-06-26 18:11:03 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:11:03 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:03 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:03 --> Total execution time: 0.0732
ERROR - 2025-06-26 18:11:05 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:05 --> Config Class Initialized
INFO - 2025-06-26 18:11:05 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:05 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:05 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:05 --> URI Class Initialized
INFO - 2025-06-26 18:11:05 --> Router Class Initialized
INFO - 2025-06-26 18:11:05 --> Output Class Initialized
INFO - 2025-06-26 18:11:05 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:05 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:05 --> Input Class Initialized
INFO - 2025-06-26 18:11:05 --> Language Class Initialized
INFO - 2025-06-26 18:11:05 --> Loader Class Initialized
INFO - 2025-06-26 18:11:05 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:05 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:05 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:05 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:05 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:05 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:05 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:05 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:05 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:05 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:05 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:05 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:05 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:05 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:05 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:05 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:05 --> Cart Class Initialized
INFO - 2025-06-26 18:11:05 --> Upload Class Initialized
INFO - 2025-06-26 18:11:05 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:05 --> Controller Class Initialized
INFO - 2025-06-26 18:11:05 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:11:05 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:11:05 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:11:05 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:11:05 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:11:05 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:05 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:05 --> Total execution time: 0.0531
ERROR - 2025-06-26 18:11:06 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:06 --> Config Class Initialized
INFO - 2025-06-26 18:11:06 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:06 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:06 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:06 --> URI Class Initialized
INFO - 2025-06-26 18:11:06 --> Router Class Initialized
INFO - 2025-06-26 18:11:06 --> Output Class Initialized
INFO - 2025-06-26 18:11:06 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:06 --> Input Class Initialized
INFO - 2025-06-26 18:11:06 --> Language Class Initialized
INFO - 2025-06-26 18:11:06 --> Loader Class Initialized
INFO - 2025-06-26 18:11:06 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:06 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:06 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:06 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:06 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:06 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:06 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:06 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:06 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:06 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:06 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:06 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:06 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:06 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:06 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:06 --> Cart Class Initialized
INFO - 2025-06-26 18:11:06 --> Upload Class Initialized
INFO - 2025-06-26 18:11:06 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:06 --> Controller Class Initialized
INFO - 2025-06-26 18:11:06 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:11:06 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:11:06 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:11:06 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:11:06 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:11:06 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 18:11:06 --> ajax_list_investasi called with ID: UjlIaDcxb001U0lYdFdkNitZWEZidz09
DEBUG - 2025-06-26 18:11:06 --> Decrypted ID: BK_22
DEBUG - 2025-06-26 18:11:06 --> ajax_list_investasi response: {"draw":2,"recordsTotal":1,"recordsFiltered":1,"data":[[1,"<button class=\"btn btn-sm btn-primary\" onclick=\"edit_pr('dEdYWDc1NmoyV0labXY3NFRiYWJRUT09')\">\n                        <i class=\"fe-edit\"><\/i> Edit\n                    <\/button>","<button class=\"btn btn-sm btn-info\" onclick=\"detail_pr('dEdYWDc1NmoyV0labXY3NFRiYWJRUT09')\">\n                        <i class=\"fe-eye\"><\/i> Detail\n                    <\/button>","<span class=\"badge badge-info\">Disetujui<\/span>","PT. BAKTI TIMAH MEDIKA","Jl. Jend. Sudirman 51 B Pangkalpinang","28\/06\/2025","0000233","testing","10","26\/06\/2025","TESTING","Linda","Bahari","Manajer IT","Linda","Manaejer"]],"debug_info":{"id_encrypted":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","id_decrypted":"BK_22","total_found":1,"query_executed":"success"}}
INFO - 2025-06-26 18:11:06 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:06 --> Total execution time: 0.0505
ERROR - 2025-06-26 18:11:28 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:28 --> Config Class Initialized
INFO - 2025-06-26 18:11:28 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:28 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:28 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:28 --> URI Class Initialized
INFO - 2025-06-26 18:11:28 --> Router Class Initialized
INFO - 2025-06-26 18:11:28 --> Output Class Initialized
INFO - 2025-06-26 18:11:28 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:28 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:28 --> Input Class Initialized
INFO - 2025-06-26 18:11:28 --> Language Class Initialized
INFO - 2025-06-26 18:11:28 --> Loader Class Initialized
INFO - 2025-06-26 18:11:28 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:28 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:28 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:28 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:28 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:28 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:28 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:28 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:28 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:28 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:28 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:28 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:28 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:28 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:28 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:28 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:28 --> Cart Class Initialized
INFO - 2025-06-26 18:11:28 --> Upload Class Initialized
INFO - 2025-06-26 18:11:28 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:28 --> Controller Class Initialized
INFO - 2025-06-26 18:11:28 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:11:28 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:11:28 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:11:28 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:11:28 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:11:28 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 18:11:28 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:28 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:28 --> Total execution time: 0.0332
ERROR - 2025-06-26 18:11:29 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:29 --> Config Class Initialized
INFO - 2025-06-26 18:11:29 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:29 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:29 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:29 --> URI Class Initialized
INFO - 2025-06-26 18:11:29 --> Router Class Initialized
INFO - 2025-06-26 18:11:29 --> Output Class Initialized
INFO - 2025-06-26 18:11:29 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:29 --> Input Class Initialized
INFO - 2025-06-26 18:11:29 --> Language Class Initialized
INFO - 2025-06-26 18:11:29 --> Loader Class Initialized
INFO - 2025-06-26 18:11:29 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:29 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:29 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:29 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:29 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:29 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:29 --> Cart Class Initialized
INFO - 2025-06-26 18:11:29 --> Upload Class Initialized
INFO - 2025-06-26 18:11:29 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:29 --> Controller Class Initialized
INFO - 2025-06-26 18:11:29 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:11:29 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:11:29 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:11:29 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:11:29 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:11:29 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:29 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:29 --> Total execution time: 0.0587
ERROR - 2025-06-26 18:11:29 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:29 --> Config Class Initialized
INFO - 2025-06-26 18:11:29 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:29 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:29 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:29 --> URI Class Initialized
INFO - 2025-06-26 18:11:29 --> Router Class Initialized
INFO - 2025-06-26 18:11:29 --> Output Class Initialized
INFO - 2025-06-26 18:11:29 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:29 --> Input Class Initialized
INFO - 2025-06-26 18:11:29 --> Language Class Initialized
INFO - 2025-06-26 18:11:29 --> Loader Class Initialized
INFO - 2025-06-26 18:11:29 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:29 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:29 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:29 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:29 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:29 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:29 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:29 --> Cart Class Initialized
INFO - 2025-06-26 18:11:29 --> Upload Class Initialized
INFO - 2025-06-26 18:11:29 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:29 --> Controller Class Initialized
INFO - 2025-06-26 18:11:29 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:11:29 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:11:29 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:11:29 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:11:29 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:11:29 --> Upload class already loaded. Second attempt ignored.
DEBUG - 2025-06-26 18:11:29 --> ajax_list_investasi called with ID: UjlIaDcxb001U0lYdFdkNitZWEZidz09
DEBUG - 2025-06-26 18:11:29 --> Decrypted ID: BK_22
DEBUG - 2025-06-26 18:11:29 --> ajax_list_investasi response: {"draw":3,"recordsTotal":1,"recordsFiltered":1,"data":[[1,"<button class=\"btn btn-sm btn-primary\" onclick=\"edit_pr('dEdYWDc1NmoyV0labXY3NFRiYWJRUT09')\">\n                        <i class=\"fe-edit\"><\/i> Edit\n                    <\/button>","<button class=\"btn btn-sm btn-info\" onclick=\"detail_pr('dEdYWDc1NmoyV0labXY3NFRiYWJRUT09')\">\n                        <i class=\"fe-eye\"><\/i> Detail\n                    <\/button>","<span class=\"badge badge-info\">Disetujui<\/span>","PT. BAKTI TIMAH MEDIKA","Jl. Jend. Sudirman 51 B Pangkalpinang","28\/06\/2025","0000233","testing","10","26\/06\/2025","TESTING","Linda","Bahari","Manajer IT","Linda","Manaejer"]],"debug_info":{"id_encrypted":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","id_decrypted":"BK_22","total_found":1,"query_executed":"success"}}
INFO - 2025-06-26 18:11:29 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:29 --> Total execution time: 0.0348
ERROR - 2025-06-26 18:11:38 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:38 --> Config Class Initialized
INFO - 2025-06-26 18:11:38 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:38 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:38 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:38 --> URI Class Initialized
INFO - 2025-06-26 18:11:38 --> Router Class Initialized
INFO - 2025-06-26 18:11:38 --> Output Class Initialized
INFO - 2025-06-26 18:11:38 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:38 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:38 --> Input Class Initialized
INFO - 2025-06-26 18:11:38 --> Language Class Initialized
INFO - 2025-06-26 18:11:38 --> Loader Class Initialized
INFO - 2025-06-26 18:11:38 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:38 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:38 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:38 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:38 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:38 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:38 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:38 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:38 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:38 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:38 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:38 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:38 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:38 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:38 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:38 --> Cart Class Initialized
INFO - 2025-06-26 18:11:38 --> Upload Class Initialized
INFO - 2025-06-26 18:11:38 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:38 --> Controller Class Initialized
INFO - 2025-06-26 18:11:38 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:11:38 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:38 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:11:38 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:11:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:11:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:11:38 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:11:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:11:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:11:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:11:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:11:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:11:38 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:11:38 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:38 --> Total execution time: 0.0426
ERROR - 2025-06-26 18:11:43 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:43 --> Config Class Initialized
INFO - 2025-06-26 18:11:43 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:43 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:43 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:43 --> URI Class Initialized
INFO - 2025-06-26 18:11:43 --> Router Class Initialized
INFO - 2025-06-26 18:11:43 --> Output Class Initialized
INFO - 2025-06-26 18:11:43 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:43 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:43 --> Input Class Initialized
INFO - 2025-06-26 18:11:43 --> Language Class Initialized
INFO - 2025-06-26 18:11:43 --> Loader Class Initialized
INFO - 2025-06-26 18:11:43 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:43 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:43 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:43 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:43 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:43 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:43 --> Cart Class Initialized
INFO - 2025-06-26 18:11:43 --> Upload Class Initialized
INFO - 2025-06-26 18:11:43 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:43 --> Controller Class Initialized
INFO - 2025-06-26 18:11:43 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:11:43 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:11:43 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:43 --> Total execution time: 0.0290
ERROR - 2025-06-26 18:11:43 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:43 --> Config Class Initialized
INFO - 2025-06-26 18:11:43 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:43 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:43 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:43 --> URI Class Initialized
INFO - 2025-06-26 18:11:43 --> Router Class Initialized
INFO - 2025-06-26 18:11:43 --> Output Class Initialized
INFO - 2025-06-26 18:11:43 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:43 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:43 --> Input Class Initialized
INFO - 2025-06-26 18:11:43 --> Language Class Initialized
INFO - 2025-06-26 18:11:43 --> Loader Class Initialized
INFO - 2025-06-26 18:11:43 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:43 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:43 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:43 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:43 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:43 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:43 --> Cart Class Initialized
INFO - 2025-06-26 18:11:43 --> Upload Class Initialized
INFO - 2025-06-26 18:11:43 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:43 --> Controller Class Initialized
INFO - 2025-06-26 18:11:43 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:11:43 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:11:43 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:11:43 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:11:43 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:11:43 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:43 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:43 --> Total execution time: 0.0389
ERROR - 2025-06-26 18:11:43 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:43 --> Config Class Initialized
INFO - 2025-06-26 18:11:43 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:43 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:43 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:43 --> URI Class Initialized
INFO - 2025-06-26 18:11:43 --> Router Class Initialized
INFO - 2025-06-26 18:11:43 --> Output Class Initialized
INFO - 2025-06-26 18:11:43 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:43 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:43 --> Input Class Initialized
INFO - 2025-06-26 18:11:43 --> Language Class Initialized
INFO - 2025-06-26 18:11:43 --> Loader Class Initialized
INFO - 2025-06-26 18:11:43 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:43 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:43 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:43 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:43 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:43 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:43 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:43 --> Cart Class Initialized
INFO - 2025-06-26 18:11:43 --> Upload Class Initialized
INFO - 2025-06-26 18:11:43 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:43 --> Controller Class Initialized
INFO - 2025-06-26 18:11:43 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:11:43 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:11:43 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:11:43 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:11:43 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:11:43 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:43 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:43 --> Total execution time: 0.0543
ERROR - 2025-06-26 18:11:47 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:47 --> Config Class Initialized
INFO - 2025-06-26 18:11:47 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:47 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:47 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:47 --> URI Class Initialized
INFO - 2025-06-26 18:11:47 --> Router Class Initialized
INFO - 2025-06-26 18:11:47 --> Output Class Initialized
INFO - 2025-06-26 18:11:47 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:47 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:47 --> Input Class Initialized
INFO - 2025-06-26 18:11:47 --> Language Class Initialized
INFO - 2025-06-26 18:11:47 --> Loader Class Initialized
INFO - 2025-06-26 18:11:47 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:47 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:47 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:47 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:47 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:47 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:47 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:47 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:47 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:47 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:47 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:47 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:47 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:47 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:47 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:47 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:47 --> Cart Class Initialized
INFO - 2025-06-26 18:11:47 --> Upload Class Initialized
INFO - 2025-06-26 18:11:47 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:47 --> Controller Class Initialized
INFO - 2025-06-26 18:11:47 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:11:47 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:11:47 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:11:47 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:11:47 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:11:47 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:47 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:47 --> Total execution time: 0.0673
ERROR - 2025-06-26 18:11:49 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:49 --> Config Class Initialized
INFO - 2025-06-26 18:11:49 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:49 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:49 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:49 --> URI Class Initialized
INFO - 2025-06-26 18:11:49 --> Router Class Initialized
INFO - 2025-06-26 18:11:49 --> Output Class Initialized
INFO - 2025-06-26 18:11:49 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:49 --> Input Class Initialized
INFO - 2025-06-26 18:11:49 --> Language Class Initialized
INFO - 2025-06-26 18:11:49 --> Loader Class Initialized
INFO - 2025-06-26 18:11:49 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:49 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:49 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:49 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:49 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:49 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:49 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:49 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:49 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:49 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:49 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:49 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:49 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:49 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:49 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:49 --> Cart Class Initialized
INFO - 2025-06-26 18:11:49 --> Upload Class Initialized
INFO - 2025-06-26 18:11:49 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:49 --> Controller Class Initialized
INFO - 2025-06-26 18:11:49 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:11:49 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:11:49 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:11:49 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:11:49 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:11:49 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:49 --> Submit signature started with data: {"id_pengajuan_ttd":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAD3FJREFUeF7tnVvMHVUVx\/+0pZSWKq0QrzEY0HgDixHRWE1MjJAoPhk1IUZLjPEWYyJeEB54APFGYrybGCoxGGN8UkxAH0wUo4BKFeMVolHxErQQoFBKvcxqZ3Q8\/b5zzsyZfVv7d14a+GbvvdZvrTn\/s\/bs2fs48YEABCAAAQhkQOC4DGzABAhAAAIQgIAQJJIAAhCAAASyIIAgZREGjIAABCAAAQSJHIAABCAAgSwIIEhZhAEjIAABCEAAQSIHIAABCEAgCwIIUhZhwAgIQAACEECQyAEIQAACEMiCAIKURRgwohACt0o6W9KGnr2z9xD3VCHBxMz8CHDz5BcTLEpL4A2S9kqj39H794xgpfWG0SFQEAEEqaBgYWpQAv+aESETlu5jf7tN0jlzLOiu554KGiY690yAm8dzdPFtEYF\/zlQzJioHJG1f1HDm752YXS3p4oFtuRwCEGgJIEikQm0E7pe0baYaMkHZuAIIEzKm6lYASFMIGAEEiTyogYBVQpbr\/XyfSkC66oh7qYZMwsegBLiJguKl8wQEDrfTcGvltonQHknXTmTXQUknSHpY0paJ+qQbCFRLAEGqNvQuHF9r+q1zrFtkcJOklwTylqm6QGDptk4CCFKdcS\/R6+9K2j3n2efYBQljWTBVN5Yc7SCwDgEEidTImcDsUux+9WN\/25TQeKqjhPAZ2icBBMlnXEv26j2SPtxbgNB98a+yCm5qHlRHUxOlPwiwyo4cyIhAt0CgM2nVpdihXGMhQyiy9Fs9ASqk6lMgOYDZl1Ptv1NOxS0CwlTdIkL8HQIjCSBII8HRbGUC\/edD9iX\/B0mnrdxr2A6YqgvLl94rJ4AgVZ4ACdyfFaL+ztkJzFl6yCskXcqODEvz4kIIDCaAIA1GRoMRBH4v6ckzCxVKEaLOXTZPHRF4mkBgCAEEaQgtrh1KwHZN6K+Oy3WhwiK\/uqruSkmXLbqYv0MAAuMIIEjjuNFqPoHZhQolb63DVB3ZDoFIBBCkSKArGWb2+dD7mp21P1q470zVFR5AzC+HAIJUTqxytrTUhQqLmDJVt4gQf4fAhAQQpAlhVtiVVyGyUDJVV2FC43JaAghSWv6lju5ZiLqYMFVXanZid7EEEKRiQxfd8Ksk2TOhLmdKXTG3DDim6pahxDUQmJgAgjQxUIfd7ZN0ViVC1K+OpjpR1mFK4BIEwhBAkMJw9dDrfkk7eo54roj68WKqzkP24kORBBCkIsMW1OhDko7vjZD7ZqdTwujen7pT0hlTdkxfEIDAYgII0mJGtVwxu6vCI5I21+J86yc7eVcWcNzNiwCClFc8Ulgzu6vCPZJ2pjAk8Zjs5J04AAwPAQSp3hzoC5FVBj+TtKtSHA80O0psa\/apsyqxP11ZKQ7chkAaAghSGu4pR50VIjsu\/JKUBmUwNlN1GQQBEyCAINWTAzW8zDommkzVjaFGGwgEIIAgBYCaWZcI0foBuUbSHg7dyyxjMadaAgiS39AjRItjyztHixlxBQSiEUCQoqGONpAtTjizHY3dBtbH3gn2XkkXRYsOA0EAAusSQJB8JUe\/KnqrpM\/5cm9Sb1jIMClOOoPA6gQQpNUZ5tCDvTt0MlXR0qFgIcPSqLgQAvEIIEjxWIcaqV8VEc\/FlG0Hik2SDkg6afHlXAEBCMQiwBdYLNLTj9N9sVrPtWx8OgVFpuqmoEgfEAhAAEEKADVCl1RF4yAzVTeOG60gEIUAghQF82SD9DdApSoahvUOSadTTQ6DxtUQiEkAQYpJe7Wxul\/3LOUex5F3jsZxoxUEohFAkKKhHj1Qf+85qqJxGJmqG8eNVhCISgBBiop78GBURYORrdmAhQzTcKQXCAQlgCAFxTu6835VVNOJraOBzWlIdRSCKn1CIAABBCkA1BW77J518KxoRZBtc6qjaTjSCwSCE0CQgiNeeoB+VcRBcUtjm3thx5Q8n4YnvUAgKAFu1KB4l+6cqmhpVIMupDoahIuLIZCWAIKUln\/\/Bdd7Je1Ia46r0Q+1x5GfL+lGV57hDAScEkCQ0gT2LZI+23vGsSGNGa5HpTpyHV6c80gAQYob1bdJ+pSkjvvtks6Ka0IVo+1vq82bJL24Co9xEgIOCCBIcYLYn5qzEVlBF5Y7uzKE5UvvEAhCAEEKgvVIp\/1Vc50I2XONLeGGpGdJ35O0W5KdEbUTIhCAQDkEEKRpY3VQ0ubelJz1znY\/0zJe1Bsvwi4ixN8hkCkBBGmawDAlNw3HVXs5T9INkuysKPthwAcCECiIAIK0erD67xC9Q9JnVu+SHkYSoDoaCY5mEMiBAII0Pgr9s4kelLRtfFe0nIiA\/ThginQimHQDgdgEEKRxxNmFexy3kK2ojkLSpW8IRCCAIA2HzDY\/w5nFaMGLsDEoMwYEAhJAkJaH21\/GvU\/S2cs35crABKiOAgOmewjEIIAgLUeZKbrlOKW6iuooFXnGhcCEBBCk+TBPl3RHewkPyydMvAm7ojqaECZdQSAlAQRpffr9KbozJN2ZMlCMvS4BqiOSAwJOCCBIaweSKboyEpwD+MqIE1ZCYCkCCNL\/Y7pN0i6m6JbKnRwuojrKIQrYAIGJCCBI\/wPZ3\/4HLhMlWMBuOIAvIFy6hkAKAnzxHqXOFF2K7FttTKqj1fjRGgLZEahdkA5I2tpGxZ5HbMouQhi0FgEO4CMvIOCQQM2CxBRduQnNAXzlxg7LIbAugVoFiSm6cm8KDuArN3ZYDoG5BGoUJMSo7JuCF2HLjh\/WQ4AKqSWAGJV9M3AAX9nxw3oIUCEhRm7uAqojN6HEEQgcS6CWKTsqIx\/ZzwF8PuKIFxBYk0ANgoQY+Uh+qiMfccQLCFT7DAkx8pP8vAjrJ5Z4AoHqKiTEyE\/SUx35iSWeQKC6Cgkx8pX0VEe+4ok3EKimQkKMfCU71ZGveOINBKqpkBAjf8lOdeQvpngEAfcVEmLkL8k5gM9fTPEIAlVUSPyS9pfoxNRfTPEIAtUIklVJG4m3CwKH21jW8K6ci4DhBARWJeDlZr9S0gckfVDSpatCoX0WBKiOsggDRkAgHgEvgsSzhng5E2OkhyRtkXRJ8++HYgzIGBCAQHoCXgSJpcHpc2lKCziAb0qa9AWBQgh4ESS+wApJuCXMvFvSKZJukXTuEtdzCQQg4ISAF0FyEg7ckMSPC9IAApUSQJAqDXymbt8s6fmS\/i7p1ExtxCwIQCAQAQQpEFi6HUWA6mgUNhpBwAcBBMlHHD148X5JV0k6KOlEDw7hAwQgMIwAgjSMF1eHI8BKyXBs6RkCRRBAkIoIUxVG2nSdvU+2qQpvcRICEDiGAIJEUuRAgOoohyhgAwQSE0CQEgeA4Y8QsOqIfQhJhqEEPinpH02jy4c25Po8CSBIecalJquojmqK9uq+XtDuV3mOpP2SfiDpVat3Sw85EECQcohC3TawiWrd8V\/G+6dK+oakx0ja2e7iYRsp2\/\/j44gAguQomAW6QnVUYNAimWwi9HlJL2w32rXXAX4saXek8RkmAQEEKQF0hvwvAaojkqFP4DxJX5K0vSdCP5T0Zkm\/BZV\/AgiS\/xjn6iHVUa6RiWvXZZLeLumxkuz7yJb+3yXpZYhQ3EDkMBqClEMU6rPhz810zOMl2blHW+tzv3qPr2um32xxglVC9nm4fS708nanjuoB1QoAQao18mn9Zs+6tPxjj26HLX6r3Tj3hHbw+9tFCRfGNobx8iWAIOUbG6+WdVN1tqv3rV6dxK8jS7GtErJ9CTe275r9rdnF\/dPNbhxXwAcCaxFAkMiL2ARYyBCbeLzxLm6Pnd\/RPg+yWN8n6bXNarkb45nBSKUSQJBKjVyZdrOQocy4zbP6E5L2SDqpvchi\/DtJL5X0R3\/u4lFIAghSSLr03SdwfTNF9wq2CHKRFF+T9MrmuJDueZCtjPu5pF0uvMOJZAQQpGToqxuYhQxlh\/w7kl4k6fjWjUckfb+thMr2DOuzIYAgZRMK14bYL+gNkr7Z\/rJ27awj5\/ZJena7KMHcsuXZVum+2pGPuJIRAQQpo2A4NoWFDGUE9ylNFfRtSfav\/YCwzwOS9jYbmb6zDBewsmQCCFLJ0SvDdhYy5Bun90p6o6SntQJk3wf24+Ge9jj5j+VrOpZ5JIAgeYxqPj7ZEQG3tF9y3S\/ufKyrx5JOeE5r94ibve9NhOxF1ddL+no9WPA0NwIIUm4R8WUPCxnixvPdki5qp9xsd4S1hMd2zbZl2dc0W\/dcHdc8RoPAfAIIEhkSisCD7Vv6f5H0hFCDVNovwlNp4L27jSB5j3A6\/1jIMA17O4Tu\/Hal27yK59pmo9qPTDMkvUAgDQEEKQ1376OykGF8hO38n+f23vfperKl87+R9EWEZzxcWuZNAEHKOz4lWteJkVVILGRYHMFfNpuQ2umotgFp\/3NA0lfbZ0KLe+EKCDgggCA5CGJGLiBG84NxZvti6ZNmxLrbhPTjTfPLM4onpkAgKgEEKSpu14MhRseG15ZR27s8p86seDMBurt56dR2x7Yju\/lAAAJrLAsFCgTGEECMjlKz6uZdkh41c28Znz+12ybdPgYwbSBQAwEqpBqiHNbHmsXI3uV5jaRtM4htAcKvJT0rLHp6h4AvAgiSr3jG9qYWMXpcO7X2PEmPXmNmwXa+\/omkF8QOAONBwBMBBMlTNOP64k2M+qKzfY1Vb326hxvxuUHSBXGRMxoEfBNAkHzHN5R3pYrRyZK+IuncZtucRaJj0262v9vNkl7XPBu6NxRM+oUABI4SQJDIhKEEfiHpGRlvmPrE9v2d5zQvkG5dkOOd6Pyo3Vj0r0NhcD0EIDAdAQRpOpa19JTDlkA7JdmWOiY6Jy54AdequfuaFW6ITi0Zip\/FEkCQig1dEsNj7N59YbNE+k3N1NrTJdkU2+a2ypmXqyY6D0n6aftcZ38SOgwKAQisRABBWglfVY2750a21c0zR3huRx2Y2JzSOwxuSDcmhraDuImOLbW+a0hjroUABPIngCDlH6McLOwqoylt6ab+DrULBn4l6QvNvm7XTTkIfUEAAuUQQJDKiVVKS8cIkrWxqsq2yPlys2LNzvDhAwEIQGBdAggSyQEBCEAAAlkQQJCyCANGQAACEIAAgkQOQAACEIBAFgQQpCzCgBEQgAAEIIAgkQMQgAAEIJAFAQQpizBgBAQgAAEIIEjkAAQgAAEIZEEAQcoiDBgBAQhAAAIIEjkAAQhAAAJZEECQsggDRkAAAhCAAIJEDkAAAhCAQBYEEKQswoAREIAABCCAIJEDEIAABCCQBYH\/AEYcBLWbzHZXAAAAAElFTkSuQmCC"}
INFO - 2025-06-26 18:11:49 --> Canvas signature saved temporarily: temp_685d2af5f2eff.png
INFO - 2025-06-26 18:11:49 --> Signature by: vp_finance
INFO - 2025-06-26 18:11:49 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 18:11:49 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 18:11:50 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 900
ERROR - 2025-06-26 18:11:50 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 900
ERROR - 2025-06-26 18:11:53 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:53 --> Config Class Initialized
INFO - 2025-06-26 18:11:53 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:53 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:53 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:53 --> URI Class Initialized
INFO - 2025-06-26 18:11:53 --> Router Class Initialized
INFO - 2025-06-26 18:11:53 --> Output Class Initialized
INFO - 2025-06-26 18:11:53 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:53 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:53 --> Input Class Initialized
INFO - 2025-06-26 18:11:53 --> Language Class Initialized
INFO - 2025-06-26 18:11:53 --> Loader Class Initialized
INFO - 2025-06-26 18:11:53 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:53 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:53 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:53 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:53 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:53 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:53 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:53 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:53 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:53 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:53 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:53 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:53 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:53 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:53 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:53 --> Cart Class Initialized
INFO - 2025-06-26 18:11:53 --> Upload Class Initialized
INFO - 2025-06-26 18:11:53 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:53 --> Controller Class Initialized
INFO - 2025-06-26 18:11:53 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:11:53 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:53 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:11:53 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:11:53 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:11:53 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:11:53 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:11:53 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:11:53 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:11:53 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:11:53 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:11:54 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:11:54 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:11:54 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:54 --> Total execution time: 0.0622
ERROR - 2025-06-26 18:11:58 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:58 --> Config Class Initialized
INFO - 2025-06-26 18:11:58 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:58 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:58 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:58 --> URI Class Initialized
INFO - 2025-06-26 18:11:58 --> Router Class Initialized
INFO - 2025-06-26 18:11:58 --> Output Class Initialized
INFO - 2025-06-26 18:11:58 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:58 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:58 --> Input Class Initialized
INFO - 2025-06-26 18:11:58 --> Language Class Initialized
INFO - 2025-06-26 18:11:58 --> Loader Class Initialized
INFO - 2025-06-26 18:11:58 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:58 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:58 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:58 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:58 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:58 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:58 --> Cart Class Initialized
INFO - 2025-06-26 18:11:58 --> Upload Class Initialized
INFO - 2025-06-26 18:11:58 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:58 --> Controller Class Initialized
INFO - 2025-06-26 18:11:58 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:11:58 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:11:58 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:58 --> Total execution time: 0.0421
ERROR - 2025-06-26 18:11:58 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:58 --> Config Class Initialized
INFO - 2025-06-26 18:11:58 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:58 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:58 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:58 --> URI Class Initialized
INFO - 2025-06-26 18:11:58 --> Router Class Initialized
INFO - 2025-06-26 18:11:58 --> Output Class Initialized
INFO - 2025-06-26 18:11:58 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:58 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:58 --> Input Class Initialized
INFO - 2025-06-26 18:11:58 --> Language Class Initialized
INFO - 2025-06-26 18:11:58 --> Loader Class Initialized
INFO - 2025-06-26 18:11:58 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:58 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:58 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:58 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:58 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:58 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:58 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:58 --> Cart Class Initialized
INFO - 2025-06-26 18:11:58 --> Upload Class Initialized
INFO - 2025-06-26 18:11:58 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:58 --> Controller Class Initialized
INFO - 2025-06-26 18:11:58 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:11:58 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:11:58 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:11:58 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:11:58 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:11:58 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:58 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:58 --> Total execution time: 0.0800
ERROR - 2025-06-26 18:11:59 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:11:59 --> Config Class Initialized
INFO - 2025-06-26 18:11:59 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:11:59 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:11:59 --> Utf8 Class Initialized
INFO - 2025-06-26 18:11:59 --> URI Class Initialized
INFO - 2025-06-26 18:11:59 --> Router Class Initialized
INFO - 2025-06-26 18:11:59 --> Output Class Initialized
INFO - 2025-06-26 18:11:59 --> Security Class Initialized
DEBUG - 2025-06-26 18:11:59 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:11:59 --> Input Class Initialized
INFO - 2025-06-26 18:11:59 --> Language Class Initialized
INFO - 2025-06-26 18:11:59 --> Loader Class Initialized
INFO - 2025-06-26 18:11:59 --> Helper loaded: url_helper
INFO - 2025-06-26 18:11:59 --> Helper loaded: form_helper
INFO - 2025-06-26 18:11:59 --> Helper loaded: file_helper
INFO - 2025-06-26 18:11:59 --> Helper loaded: security_helper
INFO - 2025-06-26 18:11:59 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:11:59 --> Helper loaded: date_helper
INFO - 2025-06-26 18:11:59 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:11:59 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:11:59 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:11:59 --> Helper loaded: log_helper
INFO - 2025-06-26 18:11:59 --> Database Driver Class Initialized
INFO - 2025-06-26 18:11:59 --> Email Class Initialized
DEBUG - 2025-06-26 18:11:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:11:59 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:11:59 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:11:59 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:59 --> Cart Class Initialized
INFO - 2025-06-26 18:11:59 --> Upload Class Initialized
INFO - 2025-06-26 18:11:59 --> Model "M_App" initialized
INFO - 2025-06-26 18:11:59 --> Controller Class Initialized
INFO - 2025-06-26 18:11:59 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:11:59 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:11:59 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:11:59 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:11:59 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:11:59 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:11:59 --> Final output sent to browser
DEBUG - 2025-06-26 18:11:59 --> Total execution time: 0.0500
ERROR - 2025-06-26 18:12:06 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:12:06 --> Config Class Initialized
INFO - 2025-06-26 18:12:06 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:12:06 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:12:06 --> Utf8 Class Initialized
INFO - 2025-06-26 18:12:06 --> URI Class Initialized
INFO - 2025-06-26 18:12:06 --> Router Class Initialized
INFO - 2025-06-26 18:12:06 --> Output Class Initialized
INFO - 2025-06-26 18:12:06 --> Security Class Initialized
DEBUG - 2025-06-26 18:12:06 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:12:06 --> Input Class Initialized
INFO - 2025-06-26 18:12:06 --> Language Class Initialized
INFO - 2025-06-26 18:12:06 --> Loader Class Initialized
INFO - 2025-06-26 18:12:06 --> Helper loaded: url_helper
INFO - 2025-06-26 18:12:06 --> Helper loaded: form_helper
INFO - 2025-06-26 18:12:06 --> Helper loaded: file_helper
INFO - 2025-06-26 18:12:06 --> Helper loaded: security_helper
INFO - 2025-06-26 18:12:06 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:12:06 --> Helper loaded: date_helper
INFO - 2025-06-26 18:12:06 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:12:06 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:12:06 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:12:06 --> Helper loaded: log_helper
INFO - 2025-06-26 18:12:06 --> Database Driver Class Initialized
INFO - 2025-06-26 18:12:06 --> Email Class Initialized
DEBUG - 2025-06-26 18:12:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:12:06 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:12:06 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:12:06 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:12:06 --> Cart Class Initialized
INFO - 2025-06-26 18:12:06 --> Upload Class Initialized
INFO - 2025-06-26 18:12:06 --> Model "M_App" initialized
INFO - 2025-06-26 18:12:06 --> Controller Class Initialized
INFO - 2025-06-26 18:12:06 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:12:06 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:12:06 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:12:06 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:12:06 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:12:06 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:12:06 --> Submit signature started with data: {"id_pengajuan_ttd":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAD8hJREFUeF7tnQnIdUUZx\/\/q175Ylm1WllbaImWbFJIphUSrbVhgZIVBBS20byTtCy2UQWILFSWVtiOSmIZktkeLGmppe2rZYpu2nD\/MqdP1\/d5777lz5jznzG\/g40Xfc2ae+T1z7\/+dmWee2UUUCEAAAhCAQAACuwSwARMgAAEIQAACQpAYBBCAAAQgEIIAghTCDRgBAQhAAAIIEmMAAhCAAARCEECQQrgBIyAAAQhAAEFiDEAAAhCAQAgCCFIIN2AEBCAAAQggSIwBCEAAAhAIQQBBCuEGjIAABCAAAQSJMQABCEAAAiEIIEgh3IAREIAABCCAIDEGIAABCEAgBAEEKYQbMAICEIAABBAkxgAEIAABCIQggCCFcANGQAACEIAAgsQYgAAEIACBEAQQpBBuwAgIQAACEECQGAMQgAAEIBCCAIIUwg0YAQEIQAACCBJjAAIQgAAEQhBAkEK4ASMgAAEIQABBYgxAAAIQgEAIAghSCDdgBAQgAAEIIEiMAQhAAAIQCEEAQQrhBoyAAAQgAAEEiTEAAQhAAAIhCCBIIdyAERCAAAQggCAxBiAAAQhAIAQBBCmEGzACAhCAAAQQJMYABCAAAQiEIIAghXADRkAAAhCAAILEGIAABCAAgRAEEKQQbsAICEAAAhBAkBgDEIAABCAQggCCFMINGAEBCEAAAggSYwACEIAABEIQQJBCuAEjIAABCEAAQWIMQAACEIBACAIIUgg3YAQEIAABCCBIjAEIQAACEAhBAEEK4QaMgAAEIAABBIkxAAEIQAACIQggSCHcgBEQgAAEIIAgMQYgAAEIQCAEAQQphBswAgIQgAAEECTGAAQgAAEIhCCAIIVwQ3YjTpd0sKQdnZrX9fW\/Je2a3TIqhAAEILATAut+SQEyH4HzJd1JUuuD7XxhcVgsft7\/f0gfIkr5\/E1NEIDAEgJDfpnVDn8dwdmEVVesrpZ0lqTDNqkwvfuvJHaIUgaYVAEBCCwngCD9j9FFkvZeccaynOw1n2iFwz8vkLRfn0oKv9OKkptlrBSGT3MQqI1ALV8yWy155fb1FAVnFQaI0iqUeAYCENiYQM2C1BWQiyXtszHN+VbQsqplvMzXk\/QMAoEJ8AUT2DmBTGtnSYyXQE7BFAjMjQBfMHPz6HD98SyJAIfh+FIzBKongCBVPwRWBsAsaWVUPAgBCPQhgCD1oVbvO8yS6vU9PYfA4AQQpMERz6oBZkmzciedgUAsAghSLH9MwRpmSVPwEjZCoAwBZ5t5sKQTcjSHIOWgWFcdhIDX5W96C4EugdslATok\/bxO8\/OM5uD8senA\/0a0EKSN8FX5MoJUpdvpdKUEbrEgQHsmAToz\/fxhTi4IUk6addSFINXhZ3pZJ4HdFwRo3wUB+vaQWBCkIenOs24EaZ5+pVd1ErjuggAduCBAZ5fEgiCVpD3tto6QdHLqwj8X7lqads+wHgL1EPB3voMQ2j0g\/\/QekJfg2mW4Erk\/tySOINUzEDfpaTfB6mMlfXqTyngXAhAoSuCBCwL0nYVZ0N+KWrNNYwhSFE\/EtYN7keL6BssgsBWBe6dZUDsTunBBgP4QFRuCFNUz49v1WUmPSmZ8TtKjxzcJCyAAgS0I3H1hGe7SBQH67VSoIUhT8VRZO\/8u6dqpScZIWfa0BoFlBB4u6RmS\/pyEyJ\/Xdh\/IP3+2rIKov+fLJqpnxrOrXaK7qiNK41lDyxCAwBMk+d9BkvaS5M\/oJSnI6PgcB1KjIEaQonhifDtOkuSABReW6Mb3BxbUS+BoSY+RdD9Jt5R0taSLJH1F0sdSNNws6SBIs3Tr2p3imvK1kfECBLIReHbar\/UZoJtLctTbBZJOl\/QRSd\/K1lLwihCk4A4qYF73KvddC7RHExComcCNJR0j6RGSDpC0h6QrJZ0n6TRJH5D041oBIUi1el5yChD\/ReZynKTn1IuCnkNgMALe83EAwuGSHA1nQfpjsyfkHHCnpizZvxis9YlVjCBNzGGZzHWmBc+GuJI8E1CqgUAicJcm4OBpkh4iaX9JN5D0O0nfl\/QFSQ5CsCBRtiCAINU1LLw+7TMKLpen9eq6CNBbCOQlcB9JRzUBB4dJ8t1Azg13WXNuz9kQHBzk1QfKigQQpBVBzeAxf0hulvrhFPL+bwoEILAeAed+e3ITcPAgSfuknI6\/kfQNSZ+R9MH1quPpLgEEqY7x0EbRkRS1Dn\/TyzwE\/Ifb89NxiB1NwMHt01K393zOafaEPpn+5WmNWoQgzXsQvKdZonNIqYuXEJzjigIBCFyTgGc7Duzx0tsdJd0wiY\/\/mPtTCr1+e3M26IvAG44AgjQc27Fr5mzR2B6g\/agE7iXpmWnZbW9J12+u4PZ3oVcQnHjUYdenNAEJb5X016idmKNdCNL8vOpDdb7n3oUouvn5lx6tR+DgJrfb0yX5CobbSrpeEh9nP7hC0o8kfb6ZEb1tvWp5eggCCNIQVMepsytETrboaB8KBMYg8JrUaPuzlA0Pa1LsPEXS\/Zvw6tukP8z8HWfxcVSpQ699l9d7SxlEO+sRQJDW4xXxaYQoolfqtslj8mspE\/VQJB6fot0cdu18b+2qwD9SBOl3U8DBh4YygHrzE0CQ8jMtVSNCVIo07SwjcOvmAc+GvC\/j8lNJd1j20hq\/f2rKdu29H5+la69G8UqAQ66d681JRz+1Rp08GpAAghTQKUtMQoim57O5Wvy9JBBeHvtlsyfzvAxh0M+SdETK8+Zzcw639l6oxcdtfL05\/\/PhFHQwV67V9gtBmo7ru1Fz7BFNx29zs9SC8UpJnhV5eezc5kyO925+1aOjL2xmN4+UdDdJN+mIjyPbfi7pq5Le36ThOatH3bwyQQIIUnynPSB9MG0pUXPx\/TUnCw9tAgEe1+Rgu2+zHHYPSddKy2Weqbx+jeAAR7a9KAmXc73tLmm3NJ7\/IunidNfP+5p7gLz3Q6mUAIIU2\/FOwnijZKLDVs+ObS7WTZSA92Uc\/uzDoA4OWLyGxLNzz8p\/kCLYlnXzJZKem873ePy6PtfhK7d\/ku758aFtXzpHgcB\/CSBIMQdDd1bkU+JOWU+BQG4C30xXkLSZ3y063hdyXraTJX15xQYdzOD9I2c7aAMOHGrtZbyPNjOid3SS+q5YJY\/VSABBiud1ZkXxfDInixyN5mW4Vjg83l62xvKbWTxR0isk7dcJt3aWA+\/7+IbTV80JGH0pRwBBKsd6WUvMipYR4vd9CTgQ4U2d5V8HI5yUzvGsUqfv9nlD2kfyfpCLBcgh1w619vIcBQIbE0CQNkaYpYJuBB17RVmQVl+JI+FenSLX\/Dn3GHOCXQcoLCt+xolEfejUed5c\/L6vLHGaHd+ASoFAdgIIUnaka1f463TSnAi6tdHxwgIBC84BKYKt\/ZWj2JxAdLv7r3ytwgnNldqepfuGU38veDz+Pl2z7ft\/KBAYnACCNDjibRtoxchLH7ca1xRanyABz4J8lsdh1G3xUppzth24TX+c5\/DElNrHATOtAHk\/6QxJR0ryAWwKBIoSQJCK4v6\/xhCj8dhPueWtZkG+MsHZql+3TccsQA+VdNOOADkM2znnvAR3yZShYPs8CCBI4\/jRIbE+GMjMaBz+U2nVYdTOTu1Dqd2zQavMgrwE5ywIPmPUvuvlO+d9e4Ekh3xTIBCKAIJU3h0OsXXEEteJl2cfucVWfPbvhGR37fUZIc+AdjYLeldzcNUZsJ352n\/suDgFjw+zvlzSaZE7j20QMAEEqfw48GaxZ0hOw0Kpk8Ay8XFY9nkpyejOshm8Nt39s1dHgCxa56e0Pp+oEy29njIBBKms99qlOriX5V66NQcNeCbj8zu+pdTpc\/wHyFZ+X0V8bL8DGF6aDqI6A7aL37VgvbNJduo8cBQITJoAX4zl3OcEkg6v9fLJG8s1W21LnonmKlvV1UamrfMZuiplx\/b1CsvyuB3S3Hp6fJP5YN\/ODMh2OIDBh1zfnKtz1AOBKATW+TBFsXmqdlyRwnPP7HTAIbaLpfS1z1PluczunIK0XVs+MGqhcc5BR6o5\/5tnM33Cpv2uzwK1t5+6D1ems0DeH6JAYNYEEKSy7vVNmv7XFgSpLP9orTkSzkLTngWyfV6Gc4JTh2h7NkSBQDUEEKRqXE1HAxBwTjknJfUh6DYU2zMsz6y8lPvxADZiAgRGI4AgjYaehisgcOeUxPSuKaecu9ym5HFWbF\/ZQIEABBIBBImhAIG8BE5p9pEckNBmxXbtPg\/kvUNf9U2BAAR2QgBBYmhAYDMCDrk+qpOSx7U5vP\/clBPON7FSIACBFQggSCtA4hEIdAg8KWXacAh\/dx\/IuQkdjv1uaEEAAv0IIEj9uPFWPQScSftLTU65e3ZS+ngfyJmxnWfu6HpQ0FMIDEsAQRqWL7VPk4BvQT28czeQe+G0POek\/aFp9gqrIRCcAIIU3EGYV4yAM2E75U\/7mXDy2wslHZMCEooZQkMQqJUAglSr5+m3CTjr+os7qXkcjHDsknuFIAcBCAxEAEEaCCzVhibgTNr7JQu9H+Q9Ii\/RUSAAgREJIEgjwqfpogQOSnnm2vNBPht0aNoXKmoIjUEAAlsTQJAYGXMncGrKC9eOdd8X5EvwKBCAQDACCFIwh2BONgKXpuu7XaEDFN6S8sVla4CKIACBvAQQpLw8qW1cAotBCpdJ2nNck2gdAhBYlQCCtCopnotMgCCFyN7BNgisSABBWhEUj4UjQJBCOJdgEAQ2I4AgbcaPt8sTIEihPHNahEARAghSEcw0koGArwnfkeohSCEDUKqAQDQCCFI0j2DPIgHfonpk+p8+xNpm2IYUBCAwMwII0swcOrPuOJXPbilsu50dzayLdAcCEGgJIEiMhYgELpe0RzLsREm+g4gCAQjMnACCNHMHT7R7XppzYXxO1IGYDYE+BPjA96HGOxCAAAQgkJ0AgpQdKRVCAAIQgEAfAghSH2q8AwEIQAAC2QkgSNmRUiEEIAABCPQhgCD1ocY7EIAABCCQnQCClB0pFUIAAhCAQB8CCFIfarwDAQhAAALZCSBI2ZFSIQQgAAEI9CGAIPWhxjsQgAAEIJCdAIKUHSkVQgACEIBAHwIIUh9qvAMBCEAAAtkJIEjZkVIhBCAAAQj0IYAg9aHGOxCAAAQgkJ0AgpQdKRVCAAIQgEAfAghSH2q8AwEIQAAC2QkgSNmRUiEEIAABCPQhgCD1ocY7EIAABCCQnQCClB0pFUIAAhCAQB8CCFIfarwDAQhAAALZCSBI2ZFSIQQgAAEI9CGAIPWhxjsQgAAEIJCdAIKUHSkVQgACEIBAHwIIUh9qvAMBCEAAAtkJIEjZkVIhBCAAAQj0IYAg9aHGOxCAAAQgkJ0AgpQdKRVCAAIQgEAfAghSH2q8AwEIQAAC2Qn8B\/DTvqbpp84eAAAAAElFTkSuQmCC"}
INFO - 2025-06-26 18:12:06 --> Canvas signature saved temporarily: temp_685d2b06ef34f.png
INFO - 2025-06-26 18:12:06 --> Signature by: vp_finance
INFO - 2025-06-26 18:12:06 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 18:12:06 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 18:12:06 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 900
ERROR - 2025-06-26 18:12:06 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 900
ERROR - 2025-06-26 18:16:47 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:16:47 --> Config Class Initialized
INFO - 2025-06-26 18:16:47 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:16:47 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:16:47 --> Utf8 Class Initialized
INFO - 2025-06-26 18:16:47 --> URI Class Initialized
INFO - 2025-06-26 18:16:47 --> Router Class Initialized
INFO - 2025-06-26 18:16:47 --> Output Class Initialized
INFO - 2025-06-26 18:16:47 --> Security Class Initialized
DEBUG - 2025-06-26 18:16:47 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:16:47 --> Input Class Initialized
INFO - 2025-06-26 18:16:47 --> Language Class Initialized
INFO - 2025-06-26 18:16:47 --> Loader Class Initialized
INFO - 2025-06-26 18:16:47 --> Helper loaded: url_helper
INFO - 2025-06-26 18:16:47 --> Helper loaded: form_helper
INFO - 2025-06-26 18:16:47 --> Helper loaded: file_helper
INFO - 2025-06-26 18:16:47 --> Helper loaded: security_helper
INFO - 2025-06-26 18:16:47 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:16:47 --> Helper loaded: date_helper
INFO - 2025-06-26 18:16:47 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:16:47 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:16:47 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:16:47 --> Helper loaded: log_helper
INFO - 2025-06-26 18:16:47 --> Database Driver Class Initialized
INFO - 2025-06-26 18:16:47 --> Email Class Initialized
DEBUG - 2025-06-26 18:16:47 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:16:47 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:16:47 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:16:47 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:16:47 --> Cart Class Initialized
INFO - 2025-06-26 18:16:47 --> Upload Class Initialized
INFO - 2025-06-26 18:16:47 --> Model "M_App" initialized
INFO - 2025-06-26 18:16:47 --> Controller Class Initialized
INFO - 2025-06-26 18:16:47 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:16:47 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:16:47 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:16:47 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:16:47 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:16:47 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:16:47 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:16:47 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:16:47 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:16:47 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:16:47 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:16:47 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:16:47 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:16:47 --> Final output sent to browser
DEBUG - 2025-06-26 18:16:47 --> Total execution time: 0.0589
ERROR - 2025-06-26 18:16:52 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:16:52 --> Config Class Initialized
INFO - 2025-06-26 18:16:52 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:16:52 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:16:52 --> Utf8 Class Initialized
INFO - 2025-06-26 18:16:52 --> URI Class Initialized
INFO - 2025-06-26 18:16:52 --> Router Class Initialized
INFO - 2025-06-26 18:16:52 --> Output Class Initialized
INFO - 2025-06-26 18:16:52 --> Security Class Initialized
DEBUG - 2025-06-26 18:16:52 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:16:52 --> Input Class Initialized
INFO - 2025-06-26 18:16:52 --> Language Class Initialized
INFO - 2025-06-26 18:16:52 --> Loader Class Initialized
INFO - 2025-06-26 18:16:52 --> Helper loaded: url_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: form_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: file_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: security_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: date_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: log_helper
INFO - 2025-06-26 18:16:52 --> Database Driver Class Initialized
INFO - 2025-06-26 18:16:52 --> Email Class Initialized
DEBUG - 2025-06-26 18:16:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:16:52 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:16:52 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:16:52 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:16:52 --> Cart Class Initialized
INFO - 2025-06-26 18:16:52 --> Upload Class Initialized
INFO - 2025-06-26 18:16:52 --> Model "M_App" initialized
INFO - 2025-06-26 18:16:52 --> Controller Class Initialized
INFO - 2025-06-26 18:16:52 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:16:52 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:16:52 --> Final output sent to browser
DEBUG - 2025-06-26 18:16:52 --> Total execution time: 0.0317
ERROR - 2025-06-26 18:16:52 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:16:52 --> Config Class Initialized
INFO - 2025-06-26 18:16:52 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:16:52 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:16:52 --> Utf8 Class Initialized
INFO - 2025-06-26 18:16:52 --> URI Class Initialized
INFO - 2025-06-26 18:16:52 --> Router Class Initialized
INFO - 2025-06-26 18:16:52 --> Output Class Initialized
INFO - 2025-06-26 18:16:52 --> Security Class Initialized
DEBUG - 2025-06-26 18:16:52 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:16:52 --> Input Class Initialized
INFO - 2025-06-26 18:16:52 --> Language Class Initialized
INFO - 2025-06-26 18:16:52 --> Loader Class Initialized
INFO - 2025-06-26 18:16:52 --> Helper loaded: url_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: form_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: file_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: security_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: date_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: log_helper
INFO - 2025-06-26 18:16:52 --> Database Driver Class Initialized
INFO - 2025-06-26 18:16:52 --> Email Class Initialized
DEBUG - 2025-06-26 18:16:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:16:52 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:16:52 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:16:52 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:16:52 --> Cart Class Initialized
INFO - 2025-06-26 18:16:52 --> Upload Class Initialized
INFO - 2025-06-26 18:16:52 --> Model "M_App" initialized
INFO - 2025-06-26 18:16:52 --> Controller Class Initialized
INFO - 2025-06-26 18:16:52 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:16:52 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:16:52 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:16:52 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:16:52 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:16:52 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:16:52 --> Final output sent to browser
DEBUG - 2025-06-26 18:16:52 --> Total execution time: 0.0736
ERROR - 2025-06-26 18:16:52 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:16:52 --> Config Class Initialized
INFO - 2025-06-26 18:16:52 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:16:52 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:16:52 --> Utf8 Class Initialized
INFO - 2025-06-26 18:16:52 --> URI Class Initialized
INFO - 2025-06-26 18:16:52 --> Router Class Initialized
INFO - 2025-06-26 18:16:52 --> Output Class Initialized
INFO - 2025-06-26 18:16:52 --> Security Class Initialized
DEBUG - 2025-06-26 18:16:52 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:16:52 --> Input Class Initialized
INFO - 2025-06-26 18:16:52 --> Language Class Initialized
INFO - 2025-06-26 18:16:52 --> Loader Class Initialized
INFO - 2025-06-26 18:16:52 --> Helper loaded: url_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: form_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: file_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: security_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: date_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:16:52 --> Helper loaded: log_helper
INFO - 2025-06-26 18:16:52 --> Database Driver Class Initialized
INFO - 2025-06-26 18:16:52 --> Email Class Initialized
DEBUG - 2025-06-26 18:16:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:16:52 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:16:52 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:16:52 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:16:52 --> Cart Class Initialized
INFO - 2025-06-26 18:16:52 --> Upload Class Initialized
INFO - 2025-06-26 18:16:52 --> Model "M_App" initialized
INFO - 2025-06-26 18:16:52 --> Controller Class Initialized
INFO - 2025-06-26 18:16:52 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:16:52 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:16:52 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:16:52 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:16:52 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:16:52 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:16:52 --> Final output sent to browser
DEBUG - 2025-06-26 18:16:52 --> Total execution time: 0.0592
ERROR - 2025-06-26 18:16:56 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:16:56 --> Config Class Initialized
INFO - 2025-06-26 18:16:56 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:16:56 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:16:56 --> Utf8 Class Initialized
INFO - 2025-06-26 18:16:56 --> URI Class Initialized
INFO - 2025-06-26 18:16:56 --> Router Class Initialized
INFO - 2025-06-26 18:16:56 --> Output Class Initialized
INFO - 2025-06-26 18:16:56 --> Security Class Initialized
DEBUG - 2025-06-26 18:16:56 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:16:56 --> Input Class Initialized
INFO - 2025-06-26 18:16:56 --> Language Class Initialized
INFO - 2025-06-26 18:16:56 --> Loader Class Initialized
INFO - 2025-06-26 18:16:56 --> Helper loaded: url_helper
INFO - 2025-06-26 18:16:56 --> Helper loaded: form_helper
INFO - 2025-06-26 18:16:56 --> Helper loaded: file_helper
INFO - 2025-06-26 18:16:56 --> Helper loaded: security_helper
INFO - 2025-06-26 18:16:56 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:16:56 --> Helper loaded: date_helper
INFO - 2025-06-26 18:16:56 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:16:56 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:16:56 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:16:56 --> Helper loaded: log_helper
INFO - 2025-06-26 18:16:56 --> Database Driver Class Initialized
INFO - 2025-06-26 18:16:56 --> Email Class Initialized
DEBUG - 2025-06-26 18:16:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:16:56 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:16:56 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:16:56 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:16:56 --> Cart Class Initialized
INFO - 2025-06-26 18:16:56 --> Upload Class Initialized
INFO - 2025-06-26 18:16:56 --> Model "M_App" initialized
INFO - 2025-06-26 18:16:56 --> Controller Class Initialized
INFO - 2025-06-26 18:16:56 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:16:56 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:16:56 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:16:56 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:16:56 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:16:56 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:16:56 --> Submit signature started with data: {"id_pengajuan_ttd":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAADV5JREFUeF7t3V3ILXUVx\/GfHbVzNEUqyAwrFLoJLCjqoiiLJDCKoFNQl9ELQZgY0UU33XQRkdgLSCldFtS5kCJvCrO3i8KgpKtAqTQzSJLUc8yXalbN0J9pP8\/es+c\/s9da\/+8Dh+dwzt4za33W7P175uWZfZ74QgABBBBAwIHAeQ5qoAQEEEAAAQREILERIIAAAgi4ECCQXIyBIhBAAAEECCS2AQQQQAABFwIEkosxUAQCCCCAAIHENoAAAggg4EKAQHIxBopAAAEEECCQ2AYQQAABBFwIEEguxkARCCCAAAIEEtsAAggggIALAQLJxRgoAgEEEECAQGIbQAABBBBwIUAguRgDRSCAAAIIEEhsAwgggAACLgQIJBdjoAgEEEAAAQKJbQABBBBAwIUAgeRiDBSBAAIIIEAgsQ0ggAACCLgQIJBcjIEiEEAAAQQIJLYBBBBAAAEXAgSSizFQBAIIIIAAgcQ2gAACCCDgQoBAcjEGikAAAQQQIJDYBhBAAAEEXAgQSC7GQBEIIIAAAgQS2wACCCCAgAsBAsnFGCgCAQQQQIBAYhtAAAEEEHAhQCC5GANFIIAAAggQSGwDCCCAAAIuBAgkF2OgiGACz0qy186U18+UxwbjoFwE6gjwIqnjyFLyCnxe0qf69ua8Xv4l6Tl5megMgfkCc15g89fOEhDwJ\/B3Sc87Yu\/HQuVxSZfuWPY5SSclEUY7gvGwtgUIpLbn32L3L5F0r6TLRqEzfi1YiNjXFyR9ek+oYRm8zvYE5GltCfBCaWveLXX7z4nneCw87M+JSkjD+nmNVQJlMfkFeLHkn3FrHZZBNOyhmIH9\/VFJ10j608IoQw1PSjq18LpYPAJpBAikNKNsvpFxEK19AcEzo70rzhs1v0kCMFWAQJoqxuM9Cdwi6Ybi0JyFUq1Dbrv2OT40aJeEn7\/rk3kcAgj8T4BAYmuIKHCfpKuKwg8RRN+RdLqvgb2hiFsRNbsTIJDcjYSCjhF4QtJFxf8fam+k3Cs6I+m9TA0BBOYLEEjzDVnC8gLj8zNnu8uxL15+tf+3BvaKDoDOKtsRIJDamXXETm0PqLw44X5JVx+oEfaKDgTPatsRIJDamXWkTssgsvMzX+4u2b7xQA2wV3QgeFbbngCB1N7MPXd86Eu3xzbsFXneWqgtnQCBlG6kIRvyFETje9lxBV3ITYqiIwoQSBGnlqvm4W4Kh37jH5+vOsSl5LkmSzcITBQgkCaC8fBqAmUA\/FDSddWWvPuC7LzUzcUv1k69m\/fua+KRCCCwVYBA2krEAxYQGA7RHWqvaHx3hUPVsQAti0QgrgCBFHd2ESsv94rsc4UuWbGJ8SE5CyH7twtWrIFVIYDAMQIEEpvHWgKH2Ct6ur+3Xbmdc25orYmzHgQmChBIE8F4+GSBx\/pPYLUnrhEGdlcH+2XactvmkNzksfEEBNYXIJDWN29pjWvsFd0l6doNH8ZnIXRT98mwdkdwvhBAIIAAgRRgSAFL\/IGkt\/V1L7FXZOd+bNsd7wXV\/MTXgOyUjEBsAQIp9vw8Vl9ewVZj+\/qFpNduCCDr3QLobklv9QhBTQggME2gxhvGtDXy6KwCNe62YB\/5fWEPtGnbtACy9fABeFm3IvpqWoBAanr8VZrfN4g2XXxQFmThwyG4KiNiIQjEECCQYszJY5VTgmjTOZ9x+LDn43HK1ITAigIE0orYSVZ1XBANez3W6lGH3Oz\/npJ0MokHbSCAQCUBAqkSZCOLKS\/jPip0BorhkNs9kl7fiA9tIoDADAECaQZe4qf+RNIbir2co7aT8k7dP5f0psQmtIYAAgsLEEgLAztdvN1H7tTosNpx24IFj\/0\/dzxwOlDKQiCDAIGUYYr\/7eGMpHePfl9nynyHvZ3xxQVr3G0hzxToBAEE9haY8oa190p44myBByRdscMhtE0rKg+r2d\/vkHR6x4oIox2heBgCCMwXIJDmG9ZYwvWSvtvfFNSWt20uQ8jYY+3v54obmNaoZ1iufbdlX1RroSwHAQQQOEpg2xsfcvUE7FLnEzvu5ZR7NfY7PMPdC+pVc\/SSzvbnl3YJxjXqYR0IINCIAIG036AflvSC4nzNJsdttuU5m3dJunO\/Uqo9a8ovulZbKQtCAAEEBoFtb5otSNmey3BvtJoe5V7OQ5KudIxJGDkeDqUh0IpAzTfgCGabPkG0rLs8NzP8+\/ALnvb9EUmXR2h0Yo1D361tDxOZeDgCCCwp0MIbkJ2DsU8Q3RQ8dqubNc\/PLDnLOcsmkObo8VwEEKgikCmQysNOm3CW+KC4KkNwsBACycEQKAGB1gWyBNKmMLI3Wds7uqD1Ie\/Q\/3BYcrwnucNTeQgCCCBQRyBLIJnGcHubOjLtLGUI80zbQjvTo1MEEgnwJpRomHu08tf+8nW7WOOFezyfpyCAAALVBAikapQhF8ShupBjo2gEcgoQSDnnuktXHKrbRYnHIIDAagIE0mrUrlb04e5mrV\/n4yRczYRiEGhegEBqcxPgMu82507XCLgWIJBcj2eR4oZDdR+RdNsia2ChCCCAwB4CBNIeaMGfwt5R8AFSPgJZBQikrJM9ui8Cqb2Z0zECIQQIpBBjqlokgVSVk4UhgEAtAQKplmSc5RBIcWZFpQg0JUAgNTXu\/zRLILU3czpGIIQAgRRiTFWLJJCqcrIwxwJXSfqYpLdIeryv8+7u+2cd19x0aQRSe+PnDg3tzbyFjt8h6QOSXtf90vcVkk5Jsvc3u+P\/Y5L+KOlvkggkx1sDgeR4OAuWxj3sFsRl0YsL3CDpnZJe2d8UePiImaf6T3X+raTvdTcO\/srilbCCqgIEUlXOMAsbf36U\/fT4sjDVU2grAp\/og+dVks6XdImkE\/150HOSHpL0S0nflPT9VlAy90kgZZ7u9t7+IOmlxcNsz4kP6dvuxiPqCdiezvu7PZrXFIfaLHSGL9sm\/yHpQUl3SLpV0v31Vs+SPAkQSJ6mcdhayr0mtovDziLb2u3igo9LenO\/J35pv8czbGcWOs\/053p+312E8OPuUNxXCZ5sm8H2fnjj2W7U0iO+KOmmvuE\/9z+xttQ\/vc4XOCPpOkkXSnpuf2HBsFS7wGA41PYrSd\/qz\/XMXytLSCFAIKUYY\/Umhr0lDuFVp021QPsB5n2SLu\/3eIbmbPuxK9vu6QPnS6m6ppnFBAikxWjDL9hOGL+47+Lm7g3mk+E7ooE5Ah\/tLpu2iwzs8Jvt\/ZSH256Q9Ot+G7GLDPhCYC8BAmkvtqaeNPwirX3\/Rndy+UNNdd9ms\/a7PLb382pJF4\/Cxy6ttosKbK\/na23y0PVSAgTSUrK5lju+TNzCyU4+20\/LfMUXsPM+djeDy0ZXWdqFBg9L+jZ7yPGHHKEDAinClHzVeLb\/LfiyKvs3+0maL\/8Cx533ebS7Eu5Hkk77b4MKMwoQSBmnul5Pdujm5aMrqWzv6ZHup+1bJH1uvVJY0waBbed9ftNfVcl5HzYfFwIEkosxpCji9u5+YR8chVPZmB3+sQC7XtJ9KTr21QTnfXzNg2r2ECCQ9kDjKTsL3NndzPJaSSePCCrbm3pS0k8lvX3npeZ\/4BslXdPdEucVkq7s7k7wIknP72+dY5b2+z12\/zb7Y6\/h8u4anPfJv32k7ZBASjtat41d3d2R2YLKLoiw+5Ot+TVcMbjPOu259nopv9tyhn876u\/2\/+Ud1mu85oab49p3+32fuyS9Z5+meA4CngRqvDg89UMtcQU+I+nGfk9gqfvpzQmkObK212J3KXi6vy+bXQRin89jH4fwF0kPdB+d8DtJ90r62ZwV8VwEIgsQSJGnR+0IIIBAIgECKdEwaQUBBBCILEAgRZ4etSOAAAKJBAikRMOkFQQQQCCyAIEUeXrUjgACCCQSIJASDZNWEEAAgcgCBFLk6VE7AgggkEiAQEo0TFpBAAEEIgsQSJGnR+0IIIBAIgECKdEwaQUBBBCILEAgRZ4etSOAAAKJBAikRMOkFQQQQCCyAIEUeXrUjgACCCQSIJASDZNWEEAAgcgCBFLk6VE7AgggkEiAQEo0TFpBAAEEIgsQSJGnR+0IIIBAIgECKdEwaQUBBBCILEAgRZ4etSOAAAKJBAikRMOkFQQQQCCyAIEUeXrUjgACCCQSIJASDZNWEEAAgcgCBFLk6VE7AgggkEiAQEo0TFpBAAEEIgsQSJGnR+0IIIBAIgECKdEwaQUBBBCILEAgRZ4etSOAAAKJBAikRMOkFQQQQCCyAIEUeXrUjgACCCQSIJASDZNWEEAAgcgCBFLk6VE7AgggkEiAQEo0TFpBAAEEIgsQSJGnR+0IIIBAIgECKdEwaQUBBBCILEAgRZ4etSOAAAKJBAikRMOkFQQQQCCyAIEUeXrUjgACCCQSIJASDZNWEEAAgcgCBFLk6VE7AgggkEiAQEo0TFpBAAEEIgsQSJGnR+0IIIBAIgECKdEwaQUBBBCILEAgRZ4etSOAAAKJBAikRMOkFQQQQCCyAIEUeXrUjgACCCQSIJASDZNWEEAAgcgCBFLk6VE7AgggkEiAQEo0TFpBAAEEIgsQSJGnR+0IIIBAIoF\/A5brVaZzvas8AAAAAElFTkSuQmCC"}
INFO - 2025-06-26 18:16:56 --> Canvas signature saved temporarily: temp_685d2c28b3eeb.png
INFO - 2025-06-26 18:16:56 --> Signature by: vp_finance
INFO - 2025-06-26 18:16:56 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 18:16:56 --> Memory limit increased from 256M to 1024M
INFO - 2025-06-26 18:16:56 --> Starting Excel load with memory limit: 2048M
INFO - 2025-06-26 18:16:56 --> Temporary file deleted due to throwable
ERROR - 2025-06-26 18:16:56 --> Submit signature Throwable: Class 'PhpOffice\PhpSpreadsheet\Cache\Memory' not found
ERROR - 2025-06-26 18:16:56 --> Throwable trace: #0 /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php(740): Purchase_request_investasi->insert_signature_to_excel()
#1 /home/bahari/Eproc-BTM/system/core/CodeIgniter.php(532): Purchase_request_investasi->submit_tanda_tangan()
#2 /home/bahari/Eproc-BTM/index.php(315): require_once('/home/bahari/Ep...')
#3 {main}
INFO - 2025-06-26 18:16:56 --> Final output sent to browser
DEBUG - 2025-06-26 18:16:56 --> Total execution time: 0.2414
ERROR - 2025-06-26 18:17:32 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:17:32 --> Config Class Initialized
INFO - 2025-06-26 18:17:32 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:17:32 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:17:32 --> Utf8 Class Initialized
INFO - 2025-06-26 18:17:32 --> URI Class Initialized
INFO - 2025-06-26 18:17:32 --> Router Class Initialized
INFO - 2025-06-26 18:17:32 --> Output Class Initialized
INFO - 2025-06-26 18:17:32 --> Security Class Initialized
DEBUG - 2025-06-26 18:17:32 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:17:32 --> Input Class Initialized
INFO - 2025-06-26 18:17:32 --> Language Class Initialized
INFO - 2025-06-26 18:17:32 --> Loader Class Initialized
INFO - 2025-06-26 18:17:32 --> Helper loaded: url_helper
INFO - 2025-06-26 18:17:32 --> Helper loaded: form_helper
INFO - 2025-06-26 18:17:32 --> Helper loaded: file_helper
INFO - 2025-06-26 18:17:32 --> Helper loaded: security_helper
INFO - 2025-06-26 18:17:32 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:17:32 --> Helper loaded: date_helper
INFO - 2025-06-26 18:17:32 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:17:32 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:17:32 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:17:32 --> Helper loaded: log_helper
INFO - 2025-06-26 18:17:32 --> Database Driver Class Initialized
INFO - 2025-06-26 18:17:32 --> Email Class Initialized
DEBUG - 2025-06-26 18:17:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:17:32 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:17:32 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:17:32 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:32 --> Cart Class Initialized
INFO - 2025-06-26 18:17:32 --> Upload Class Initialized
INFO - 2025-06-26 18:17:32 --> Model "M_App" initialized
INFO - 2025-06-26 18:17:32 --> Controller Class Initialized
INFO - 2025-06-26 18:17:32 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:17:32 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:32 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:17:32 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:17:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:17:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:17:32 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:17:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:17:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:17:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:17:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:17:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:17:32 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:17:32 --> Final output sent to browser
DEBUG - 2025-06-26 18:17:32 --> Total execution time: 0.0990
ERROR - 2025-06-26 18:17:37 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:17:37 --> Config Class Initialized
INFO - 2025-06-26 18:17:37 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:17:37 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:17:37 --> Utf8 Class Initialized
INFO - 2025-06-26 18:17:37 --> URI Class Initialized
INFO - 2025-06-26 18:17:37 --> Router Class Initialized
INFO - 2025-06-26 18:17:37 --> Output Class Initialized
INFO - 2025-06-26 18:17:37 --> Security Class Initialized
DEBUG - 2025-06-26 18:17:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:17:37 --> Input Class Initialized
INFO - 2025-06-26 18:17:37 --> Language Class Initialized
INFO - 2025-06-26 18:17:37 --> Loader Class Initialized
INFO - 2025-06-26 18:17:37 --> Helper loaded: url_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: form_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: file_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: security_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: date_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: log_helper
INFO - 2025-06-26 18:17:37 --> Database Driver Class Initialized
INFO - 2025-06-26 18:17:37 --> Email Class Initialized
DEBUG - 2025-06-26 18:17:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:17:37 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:17:37 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:17:37 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:37 --> Cart Class Initialized
INFO - 2025-06-26 18:17:37 --> Upload Class Initialized
INFO - 2025-06-26 18:17:37 --> Model "M_App" initialized
INFO - 2025-06-26 18:17:37 --> Controller Class Initialized
INFO - 2025-06-26 18:17:37 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:17:37 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:17:37 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:17:37 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:17:37 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:17:37 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:37 --> Final output sent to browser
DEBUG - 2025-06-26 18:17:37 --> Total execution time: 0.0466
ERROR - 2025-06-26 18:17:37 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:17:37 --> Config Class Initialized
INFO - 2025-06-26 18:17:37 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:17:37 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:17:37 --> Utf8 Class Initialized
INFO - 2025-06-26 18:17:37 --> URI Class Initialized
INFO - 2025-06-26 18:17:37 --> Router Class Initialized
INFO - 2025-06-26 18:17:37 --> Output Class Initialized
INFO - 2025-06-26 18:17:37 --> Security Class Initialized
DEBUG - 2025-06-26 18:17:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:17:37 --> Input Class Initialized
INFO - 2025-06-26 18:17:37 --> Language Class Initialized
INFO - 2025-06-26 18:17:37 --> Loader Class Initialized
INFO - 2025-06-26 18:17:37 --> Helper loaded: url_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: form_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: file_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: security_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: date_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: log_helper
INFO - 2025-06-26 18:17:37 --> Database Driver Class Initialized
INFO - 2025-06-26 18:17:37 --> Email Class Initialized
DEBUG - 2025-06-26 18:17:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:17:37 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:17:37 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:17:37 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:37 --> Cart Class Initialized
INFO - 2025-06-26 18:17:37 --> Upload Class Initialized
INFO - 2025-06-26 18:17:37 --> Model "M_App" initialized
INFO - 2025-06-26 18:17:37 --> Controller Class Initialized
INFO - 2025-06-26 18:17:37 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:17:37 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:17:37 --> Final output sent to browser
DEBUG - 2025-06-26 18:17:37 --> Total execution time: 0.0136
ERROR - 2025-06-26 18:17:37 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:17:37 --> Config Class Initialized
INFO - 2025-06-26 18:17:37 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:17:37 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:17:37 --> Utf8 Class Initialized
INFO - 2025-06-26 18:17:37 --> URI Class Initialized
INFO - 2025-06-26 18:17:37 --> Router Class Initialized
INFO - 2025-06-26 18:17:37 --> Output Class Initialized
INFO - 2025-06-26 18:17:37 --> Security Class Initialized
DEBUG - 2025-06-26 18:17:37 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:17:37 --> Input Class Initialized
INFO - 2025-06-26 18:17:37 --> Language Class Initialized
INFO - 2025-06-26 18:17:37 --> Loader Class Initialized
INFO - 2025-06-26 18:17:37 --> Helper loaded: url_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: form_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: file_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: security_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: date_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:17:37 --> Helper loaded: log_helper
INFO - 2025-06-26 18:17:37 --> Database Driver Class Initialized
INFO - 2025-06-26 18:17:37 --> Email Class Initialized
DEBUG - 2025-06-26 18:17:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:17:37 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:17:37 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:17:37 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:37 --> Cart Class Initialized
INFO - 2025-06-26 18:17:37 --> Upload Class Initialized
INFO - 2025-06-26 18:17:37 --> Model "M_App" initialized
INFO - 2025-06-26 18:17:37 --> Controller Class Initialized
INFO - 2025-06-26 18:17:37 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:17:37 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:17:37 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:17:37 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:17:37 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:17:37 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:37 --> Final output sent to browser
DEBUG - 2025-06-26 18:17:37 --> Total execution time: 0.0397
ERROR - 2025-06-26 18:17:41 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:17:41 --> Config Class Initialized
INFO - 2025-06-26 18:17:41 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:17:41 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:17:41 --> Utf8 Class Initialized
INFO - 2025-06-26 18:17:41 --> URI Class Initialized
INFO - 2025-06-26 18:17:41 --> Router Class Initialized
INFO - 2025-06-26 18:17:41 --> Output Class Initialized
INFO - 2025-06-26 18:17:41 --> Security Class Initialized
DEBUG - 2025-06-26 18:17:41 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:17:41 --> Input Class Initialized
INFO - 2025-06-26 18:17:41 --> Language Class Initialized
INFO - 2025-06-26 18:17:41 --> Loader Class Initialized
INFO - 2025-06-26 18:17:41 --> Helper loaded: url_helper
INFO - 2025-06-26 18:17:41 --> Helper loaded: form_helper
INFO - 2025-06-26 18:17:41 --> Helper loaded: file_helper
INFO - 2025-06-26 18:17:41 --> Helper loaded: security_helper
INFO - 2025-06-26 18:17:41 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:17:41 --> Helper loaded: date_helper
INFO - 2025-06-26 18:17:41 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:17:41 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:17:41 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:17:41 --> Helper loaded: log_helper
INFO - 2025-06-26 18:17:41 --> Database Driver Class Initialized
INFO - 2025-06-26 18:17:41 --> Email Class Initialized
DEBUG - 2025-06-26 18:17:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:17:41 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:17:41 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:17:41 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:41 --> Cart Class Initialized
INFO - 2025-06-26 18:17:41 --> Upload Class Initialized
INFO - 2025-06-26 18:17:41 --> Model "M_App" initialized
INFO - 2025-06-26 18:17:41 --> Controller Class Initialized
INFO - 2025-06-26 18:17:41 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:17:41 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:17:41 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:17:41 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:17:41 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:17:41 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:41 --> Submit signature started with data: {"id_pengajuan_ttd":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAC9xJREFUeF7t3TuoPFcdB\/BvTHwkEUVFNEGjXcRKGx8RS0WxFFGsFMEXFrY+Sh+thQoKQirRwlIUUwoaBVEQxJRGSRTxiUkUn\/fgDozXvfe\/u3d29zfnfG4T8md35nc+v7P73Zk9O3Nb\/BEgQIAAgQICtxWoQQkECBAgQCACySQgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFHEmgX8l2fU18O9Njbs+\/lRDanU97VQ7sx8CxxSo9uI65lhtm8BcYJ8w6kHOa72HLnY+BpO08wYb3laBKYx6ObrYJVx7Gasp3bGAQOq4uYZ2pUB7c+79DXoeUg8mea\/5QKC6gECq3iH1LS0wvVH3PPd7OwJceg7YXlGBnl+URcmVdWaB3o+OpsUXLZRuP7O13RPYS0Ag7cXlwSsX6P3oaAqj3yd5wcp7pfwBBQTSgE0feMi9Hh39LsnzN331mh54gq996Cbv2juo\/l0Fej06+ufsd0hez7vOBo8rKWACl2yLoo4g0OPRkcULR5goNnk+AYF0Pnt7Pp1Aj0dHwuh088eeTiQgkE4EbTdnFejt6GhavNBO191xVlk7J7CggEBaENOmygq0N\/CnktxVtsLdCvvHbCm31+5uZh61IgGTekXNUupBAt9J8qY9LqJ60E5O8CSn6E6AbBfnFRBI5\/W39+ML9PD9kTA6\/jyxhwICAqlAE5RwVIGqt43YddC+L9pVyuNWLyCQVt9CA7iFwFoXNPi+yNQeTkAgDdfy4QbcAumhJG9e0cidoltRs5S6nIBAWs7SluoJPJnkzhUtaJgfFfV+e4x6s0VFZxcQSGdvgQKOKLCmBQ2Oio44EWx6HQICaR19UuVhAmv4\/mh+Iz0\/dD2sz57ViYBA6qSRhrFVoAVS1Td5p+dMWgKXBASSKdGzQAukHyZ5bbFBOj1XrCHKqSEgkGr0QRXLC3wvyeuLLWhwem75PttiRwICqaNmGsr\/CEynxCrM8b8kuXtTndVzJiqBKwQqvFg1h8AxBKqssJsfFXm9HaPTttmNgBdIN600kEsC515hN7+Tawul23WIAIHrBQSSGdKrwDlX2Fm00OusMq6jCgiko\/La+BkFWiB9P8kDJ6zBooUTYttVfwICqb+eGlHygySvOeEKu4dnS8stWjADCRwoIJAOhPO00gKnXGE3PypqQfi60jKKI1BYQCAVbo7SDhY4xQo7V1o4uD2eSGC7gEAyM3oUOPYKO4sWepw1xnR2AYF09hYoYGGBTyf5eJLPJPnEwtu2lHthUJsjMBcQSOZDbwLHOl033UrcooXeZozxlBEQSGVaoZCFBJY+XTdftPBEkmcvVKfNECBwSUAgmRI9CSx5us6ihZ5mhrGsQkAgraJNitxRYInTde9M8rXN\/pye2xHewwgsISCQllC0jSoCNz1dNz89146Qnl5lYOogMIKAQBqhy2OM8San6+ar5xwVjTFfjLKggEAq2BQlHSRwyOm6x5Lc4\/TcQd6eRGBxAYG0OKkNnklg39N189Nzjye590x12y0BAhsBgWQq9CKw6+0m5kHkPkW9dN84uhAQSF200SCStEB6NMnLrtD4e5I7nJ4zVwjUFRBIdXujst0F7k\/y84vl2q9I8siWp82Pit6V5Ou7b9ojCRA4lYBAOpW0\/RxT4BdJ7tty\/yM3zDumum0TWFhAIC0ManNnEbh8\/yNXWThLG+yUwM0EBNLN\/Dy7hsB8ybdbQ9ToiSoI7C0gkPYm84SCAtOVuKfS2g9dpwUMBctVEgEC2wQEknmxdgGn59beQfUT2AgIJFNhzQLzRQttHObzmrup9uEFvICHnwKrA2in49q8neZu+\/\/bfcBaXR8VTOD\/BASSSVFZ4KsXvy9qvxvadvQzvwjq9B2S+Vy5m2ojcAsBL2BTpJJAu5pCO9rZNi+nSwNtuyWEQKrURbUQOFBAIB0I52k7C\/wqyYtmp9m2zbnL\/zYFTLtR3rt32JNA2gHJQwhUFxBIy3fo8nccy++hvy1OV+qevgvad4R\/S\/KMJD9J8up9n+zxBAjUEBBIN+tDeyNsp5B2cWxvurs87mYV7f7sXeu56nGXf\/vT9jwFS\/vvb5K8ZPdybvzIQ+6HdOOd2gABAssJVHqDXG5Ux9nSn5PcfWmF13xP7U24fQfyzOPs3lZ3EHDqbgckDyFQVUAgbe9M+7Hl0645ornpKaaq86GHuva9UV8PYzYGAl0ICKT\/HtVctbJrOg3VTge5FM06pvyPk7xqc\/qwfajwR4DASgRGDaS28ODym9X0yfqJJM9ZSf+UuV1gfgWH1tcvJvkILAIEaguMEEhfSfKeK777cQvr2vPzptU9nuTFs438Osk9N92o5xMgcByBXgLp8jXNrtK67seVxxG21QoCn0\/y4dl3gm0e\/HFz59gPVShQDQQI1FqGvE8\/\/pDkubdYRj2dgnswyfv22bjHdi2w7XTtNOD2weaxi+8LP3VxJPWlrhUMjkBBgbUdIV31ZjK\/rllBZiUVFvhyknfc4gPOk0m+m+QthcehNAKrF1hbIDXw9in2T0met3p9A6gs8O0kb0xy1xVFtg9H7TsqR1OVu6i2VQmsMZBWBazYrgQ+kOSTm4URV13myNFUVy03mFMKCKRTattXrwIPJXngmqOpdlT\/1yTtah+\/vDj193CSLyR5pFcQ4yJwiIBAOkTNcwjcWmB+NHXdVT8ub2m6BNVTSX6b5GdJvpmkfdflj0DXAgKp6\/YaXHGB9yd5W5JXXhwxvTDJnXtcrLcNrYVXu8Dvjza36Xi0+HiVR+BaAYFkghBYh8D9ST6Y5A1JXrq5msiztvzgu4VU+x6r3Yqj3UtKSK2jv6osdjsEDSFA4HCB+5K0W7636\/i1lYHzD5vTD8LbysAl\/tr3YVf9bbstSaul\/ftPL66G\/9kk31qiCNvoT8ARUn89NSICk8A8pJa8OPB1gXSVfruBYgulFpbTD5C\/cXHFjI9qF4FJQCCZCwQInFrgcxdHS2+\/WKhx7+Yix+0UY7vV\/XQvsZefuiD7qyEgkGr0QRUERhV468XCjI9tjpqmIBJIg84GgTRo4w2bAAEC1QQEUrWOqIcAAQKDCgikQRtv2AQIEKgmIJCqdUQ9BAgQGFRAIA3aeMMmQIBANQGBVK0j6iFAgMCgAgJp0MYbNgECBKoJCKRqHVEPAQIEBhUQSIM23rAJECBQTUAgVeuIeggQIDCogEAatPGGTYAAgWoCAqlaR9RDgACBQQUE0qCNN2wCBAhUExBI1TqiHgIECAwqIJAGbbxhEyBAoJqAQKrWEfUQIEBgUAGBNGjjDZsAAQLVBARStY6ohwABAoMKCKRBG2\/YBAgQqCYgkKp1RD0ECBAYVEAgDdp4wyZAgEA1AYFUrSPqIUCAwKACAmnQxhs2AQIEqgkIpGodUQ8BAgQGFRBIgzbesAkQIFBNQCBV64h6CBAgMKiAQBq08YZNgACBagICqVpH1EOAAIFBBQTSoI03bAIECFQTEEjVOqIeAgQIDCogkAZtvGETIECgmoBAqtYR9RAgQGBQAYE0aOMNmwABAtUEBFK1jqiHAAECgwoIpEEbb9gECBCoJiCQqnVEPQQIEBhUQCAN2njDJkCAQDUBgVStI+ohQIDAoAICadDGGzYBAgSqCQikah1RDwECBAYV+A9x3CWmvrLKhwAAAABJRU5ErkJggg=="}
INFO - 2025-06-26 18:17:41 --> PhpSpreadsheet autoload found at: /home/bahari/Eproc-BTM/application/third_party/vendor/autoload.php
INFO - 2025-06-26 18:17:41 --> Canvas signature saved temporarily: temp_685d2c552105a.png
INFO - 2025-06-26 18:17:41 --> Signature by: vp_finance
INFO - 2025-06-26 18:17:41 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 18:17:41 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 18:17:41 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 926
ERROR - 2025-06-26 18:17:41 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 926
ERROR - 2025-06-26 18:17:44 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:17:44 --> Config Class Initialized
INFO - 2025-06-26 18:17:44 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:17:44 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:17:44 --> Utf8 Class Initialized
INFO - 2025-06-26 18:17:44 --> URI Class Initialized
INFO - 2025-06-26 18:17:44 --> Router Class Initialized
INFO - 2025-06-26 18:17:44 --> Output Class Initialized
INFO - 2025-06-26 18:17:44 --> Security Class Initialized
DEBUG - 2025-06-26 18:17:44 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:17:44 --> Input Class Initialized
INFO - 2025-06-26 18:17:44 --> Language Class Initialized
INFO - 2025-06-26 18:17:44 --> Loader Class Initialized
INFO - 2025-06-26 18:17:44 --> Helper loaded: url_helper
INFO - 2025-06-26 18:17:44 --> Helper loaded: form_helper
INFO - 2025-06-26 18:17:44 --> Helper loaded: file_helper
INFO - 2025-06-26 18:17:44 --> Helper loaded: security_helper
INFO - 2025-06-26 18:17:44 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:17:44 --> Helper loaded: date_helper
INFO - 2025-06-26 18:17:44 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:17:44 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:17:44 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:17:44 --> Helper loaded: log_helper
INFO - 2025-06-26 18:17:44 --> Database Driver Class Initialized
INFO - 2025-06-26 18:17:44 --> Email Class Initialized
DEBUG - 2025-06-26 18:17:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:17:44 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:17:44 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:17:44 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:44 --> Cart Class Initialized
INFO - 2025-06-26 18:17:44 --> Upload Class Initialized
INFO - 2025-06-26 18:17:44 --> Model "M_App" initialized
INFO - 2025-06-26 18:17:44 --> Controller Class Initialized
INFO - 2025-06-26 18:17:44 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:17:44 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:44 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:17:44 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:17:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:17:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:17:44 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:17:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:17:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:17:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:17:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:17:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:17:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:17:44 --> Final output sent to browser
DEBUG - 2025-06-26 18:17:44 --> Total execution time: 0.0472
ERROR - 2025-06-26 18:17:49 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:17:49 --> Config Class Initialized
INFO - 2025-06-26 18:17:49 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:17:49 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:17:49 --> Utf8 Class Initialized
INFO - 2025-06-26 18:17:49 --> URI Class Initialized
INFO - 2025-06-26 18:17:49 --> Router Class Initialized
INFO - 2025-06-26 18:17:49 --> Output Class Initialized
INFO - 2025-06-26 18:17:49 --> Security Class Initialized
DEBUG - 2025-06-26 18:17:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:17:49 --> Input Class Initialized
INFO - 2025-06-26 18:17:49 --> Language Class Initialized
INFO - 2025-06-26 18:17:49 --> Loader Class Initialized
INFO - 2025-06-26 18:17:49 --> Helper loaded: url_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: form_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: file_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: security_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: date_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: log_helper
INFO - 2025-06-26 18:17:49 --> Database Driver Class Initialized
INFO - 2025-06-26 18:17:49 --> Email Class Initialized
DEBUG - 2025-06-26 18:17:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:17:49 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:17:49 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:17:49 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:49 --> Cart Class Initialized
INFO - 2025-06-26 18:17:49 --> Upload Class Initialized
INFO - 2025-06-26 18:17:49 --> Model "M_App" initialized
INFO - 2025-06-26 18:17:49 --> Controller Class Initialized
INFO - 2025-06-26 18:17:49 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:17:49 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:17:49 --> Final output sent to browser
DEBUG - 2025-06-26 18:17:49 --> Total execution time: 0.0315
ERROR - 2025-06-26 18:17:49 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:17:49 --> Config Class Initialized
INFO - 2025-06-26 18:17:49 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:17:49 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:17:49 --> Utf8 Class Initialized
INFO - 2025-06-26 18:17:49 --> URI Class Initialized
INFO - 2025-06-26 18:17:49 --> Router Class Initialized
INFO - 2025-06-26 18:17:49 --> Output Class Initialized
INFO - 2025-06-26 18:17:49 --> Security Class Initialized
DEBUG - 2025-06-26 18:17:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:17:49 --> Input Class Initialized
INFO - 2025-06-26 18:17:49 --> Language Class Initialized
INFO - 2025-06-26 18:17:49 --> Loader Class Initialized
INFO - 2025-06-26 18:17:49 --> Helper loaded: url_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: form_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: file_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: security_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: date_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: log_helper
INFO - 2025-06-26 18:17:49 --> Database Driver Class Initialized
INFO - 2025-06-26 18:17:49 --> Email Class Initialized
DEBUG - 2025-06-26 18:17:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:17:49 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:17:49 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:17:49 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:49 --> Cart Class Initialized
INFO - 2025-06-26 18:17:49 --> Upload Class Initialized
INFO - 2025-06-26 18:17:49 --> Model "M_App" initialized
INFO - 2025-06-26 18:17:49 --> Controller Class Initialized
INFO - 2025-06-26 18:17:49 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:17:49 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:17:49 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:17:49 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:17:49 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:17:49 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:49 --> Final output sent to browser
DEBUG - 2025-06-26 18:17:49 --> Total execution time: 0.0308
ERROR - 2025-06-26 18:17:49 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:17:49 --> Config Class Initialized
INFO - 2025-06-26 18:17:49 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:17:49 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:17:49 --> Utf8 Class Initialized
INFO - 2025-06-26 18:17:49 --> URI Class Initialized
INFO - 2025-06-26 18:17:49 --> Router Class Initialized
INFO - 2025-06-26 18:17:49 --> Output Class Initialized
INFO - 2025-06-26 18:17:49 --> Security Class Initialized
DEBUG - 2025-06-26 18:17:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:17:49 --> Input Class Initialized
INFO - 2025-06-26 18:17:49 --> Language Class Initialized
INFO - 2025-06-26 18:17:49 --> Loader Class Initialized
INFO - 2025-06-26 18:17:49 --> Helper loaded: url_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: form_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: file_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: security_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: date_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:17:49 --> Helper loaded: log_helper
INFO - 2025-06-26 18:17:49 --> Database Driver Class Initialized
INFO - 2025-06-26 18:17:49 --> Email Class Initialized
DEBUG - 2025-06-26 18:17:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:17:49 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:17:49 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:17:49 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:49 --> Cart Class Initialized
INFO - 2025-06-26 18:17:49 --> Upload Class Initialized
INFO - 2025-06-26 18:17:49 --> Model "M_App" initialized
INFO - 2025-06-26 18:17:49 --> Controller Class Initialized
INFO - 2025-06-26 18:17:49 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:17:49 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:17:49 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:17:49 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:17:49 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:17:49 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:17:49 --> Final output sent to browser
DEBUG - 2025-06-26 18:17:49 --> Total execution time: 0.0427
ERROR - 2025-06-26 18:18:30 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:18:30 --> Config Class Initialized
INFO - 2025-06-26 18:18:30 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:18:30 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:18:30 --> Utf8 Class Initialized
INFO - 2025-06-26 18:18:30 --> URI Class Initialized
INFO - 2025-06-26 18:18:30 --> Router Class Initialized
INFO - 2025-06-26 18:18:30 --> Output Class Initialized
INFO - 2025-06-26 18:18:30 --> Security Class Initialized
DEBUG - 2025-06-26 18:18:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:18:30 --> Input Class Initialized
INFO - 2025-06-26 18:18:30 --> Language Class Initialized
INFO - 2025-06-26 18:18:30 --> Loader Class Initialized
INFO - 2025-06-26 18:18:30 --> Helper loaded: url_helper
INFO - 2025-06-26 18:18:30 --> Helper loaded: form_helper
INFO - 2025-06-26 18:18:30 --> Helper loaded: file_helper
INFO - 2025-06-26 18:18:30 --> Helper loaded: security_helper
INFO - 2025-06-26 18:18:30 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:18:30 --> Helper loaded: date_helper
INFO - 2025-06-26 18:18:30 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:18:30 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:18:30 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:18:30 --> Helper loaded: log_helper
INFO - 2025-06-26 18:18:30 --> Database Driver Class Initialized
INFO - 2025-06-26 18:18:30 --> Email Class Initialized
DEBUG - 2025-06-26 18:18:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:18:30 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:18:30 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:18:30 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:18:30 --> Cart Class Initialized
INFO - 2025-06-26 18:18:30 --> Upload Class Initialized
INFO - 2025-06-26 18:18:30 --> Model "M_App" initialized
INFO - 2025-06-26 18:18:30 --> Controller Class Initialized
INFO - 2025-06-26 18:18:30 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:18:30 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:18:30 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:18:30 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:18:30 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:18:30 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:18:30 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:18:30 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:18:30 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:18:30 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:18:30 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:18:30 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:18:30 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:18:30 --> Final output sent to browser
DEBUG - 2025-06-26 18:18:30 --> Total execution time: 0.0493
ERROR - 2025-06-26 18:18:35 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:18:35 --> Config Class Initialized
INFO - 2025-06-26 18:18:35 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:18:35 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:18:35 --> Utf8 Class Initialized
INFO - 2025-06-26 18:18:35 --> URI Class Initialized
INFO - 2025-06-26 18:18:35 --> Router Class Initialized
INFO - 2025-06-26 18:18:35 --> Output Class Initialized
INFO - 2025-06-26 18:18:35 --> Security Class Initialized
DEBUG - 2025-06-26 18:18:35 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:18:35 --> Input Class Initialized
INFO - 2025-06-26 18:18:35 --> Language Class Initialized
INFO - 2025-06-26 18:18:35 --> Loader Class Initialized
INFO - 2025-06-26 18:18:35 --> Helper loaded: url_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: form_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: file_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: security_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: date_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: log_helper
INFO - 2025-06-26 18:18:35 --> Database Driver Class Initialized
INFO - 2025-06-26 18:18:35 --> Email Class Initialized
DEBUG - 2025-06-26 18:18:35 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:18:35 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:18:35 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:18:35 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:18:35 --> Cart Class Initialized
INFO - 2025-06-26 18:18:35 --> Upload Class Initialized
INFO - 2025-06-26 18:18:35 --> Model "M_App" initialized
INFO - 2025-06-26 18:18:35 --> Controller Class Initialized
INFO - 2025-06-26 18:18:35 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:18:35 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:18:35 --> Final output sent to browser
DEBUG - 2025-06-26 18:18:35 --> Total execution time: 0.0182
ERROR - 2025-06-26 18:18:35 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:18:35 --> Config Class Initialized
INFO - 2025-06-26 18:18:35 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:18:35 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:18:35 --> Utf8 Class Initialized
INFO - 2025-06-26 18:18:35 --> URI Class Initialized
INFO - 2025-06-26 18:18:35 --> Router Class Initialized
INFO - 2025-06-26 18:18:35 --> Output Class Initialized
INFO - 2025-06-26 18:18:35 --> Security Class Initialized
DEBUG - 2025-06-26 18:18:35 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:18:35 --> Input Class Initialized
INFO - 2025-06-26 18:18:35 --> Language Class Initialized
INFO - 2025-06-26 18:18:35 --> Loader Class Initialized
INFO - 2025-06-26 18:18:35 --> Helper loaded: url_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: form_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: file_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: security_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: date_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: log_helper
INFO - 2025-06-26 18:18:35 --> Database Driver Class Initialized
INFO - 2025-06-26 18:18:35 --> Email Class Initialized
DEBUG - 2025-06-26 18:18:35 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:18:35 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:18:35 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:18:35 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:18:35 --> Cart Class Initialized
INFO - 2025-06-26 18:18:35 --> Upload Class Initialized
INFO - 2025-06-26 18:18:35 --> Model "M_App" initialized
INFO - 2025-06-26 18:18:35 --> Controller Class Initialized
INFO - 2025-06-26 18:18:35 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:18:35 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:18:35 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:18:35 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:18:35 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:18:35 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:18:35 --> Final output sent to browser
DEBUG - 2025-06-26 18:18:35 --> Total execution time: 0.0410
ERROR - 2025-06-26 18:18:35 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:18:35 --> Config Class Initialized
INFO - 2025-06-26 18:18:35 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:18:35 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:18:35 --> Utf8 Class Initialized
INFO - 2025-06-26 18:18:35 --> URI Class Initialized
INFO - 2025-06-26 18:18:35 --> Router Class Initialized
INFO - 2025-06-26 18:18:35 --> Output Class Initialized
INFO - 2025-06-26 18:18:35 --> Security Class Initialized
DEBUG - 2025-06-26 18:18:35 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:18:35 --> Input Class Initialized
INFO - 2025-06-26 18:18:35 --> Language Class Initialized
INFO - 2025-06-26 18:18:35 --> Loader Class Initialized
INFO - 2025-06-26 18:18:35 --> Helper loaded: url_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: form_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: file_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: security_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: date_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:18:35 --> Helper loaded: log_helper
INFO - 2025-06-26 18:18:35 --> Database Driver Class Initialized
INFO - 2025-06-26 18:18:35 --> Email Class Initialized
DEBUG - 2025-06-26 18:18:35 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:18:35 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:18:35 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:18:35 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:18:35 --> Cart Class Initialized
INFO - 2025-06-26 18:18:35 --> Upload Class Initialized
INFO - 2025-06-26 18:18:35 --> Model "M_App" initialized
INFO - 2025-06-26 18:18:35 --> Controller Class Initialized
INFO - 2025-06-26 18:18:35 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:18:35 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:18:35 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:18:35 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:18:35 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:18:35 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:18:35 --> Final output sent to browser
DEBUG - 2025-06-26 18:18:35 --> Total execution time: 0.0448
ERROR - 2025-06-26 18:18:41 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:18:41 --> Config Class Initialized
INFO - 2025-06-26 18:18:41 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:18:41 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:18:41 --> Utf8 Class Initialized
INFO - 2025-06-26 18:18:41 --> URI Class Initialized
INFO - 2025-06-26 18:18:41 --> Router Class Initialized
INFO - 2025-06-26 18:18:41 --> Output Class Initialized
INFO - 2025-06-26 18:18:41 --> Security Class Initialized
DEBUG - 2025-06-26 18:18:41 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:18:41 --> Input Class Initialized
INFO - 2025-06-26 18:18:41 --> Language Class Initialized
INFO - 2025-06-26 18:18:41 --> Loader Class Initialized
INFO - 2025-06-26 18:18:41 --> Helper loaded: url_helper
INFO - 2025-06-26 18:18:41 --> Helper loaded: form_helper
INFO - 2025-06-26 18:18:41 --> Helper loaded: file_helper
INFO - 2025-06-26 18:18:41 --> Helper loaded: security_helper
INFO - 2025-06-26 18:18:41 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:18:41 --> Helper loaded: date_helper
INFO - 2025-06-26 18:18:41 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:18:41 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:18:41 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:18:41 --> Helper loaded: log_helper
INFO - 2025-06-26 18:18:41 --> Database Driver Class Initialized
INFO - 2025-06-26 18:18:41 --> Email Class Initialized
DEBUG - 2025-06-26 18:18:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:18:41 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:18:41 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:18:41 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:18:41 --> Cart Class Initialized
INFO - 2025-06-26 18:18:41 --> Upload Class Initialized
INFO - 2025-06-26 18:18:41 --> Model "M_App" initialized
INFO - 2025-06-26 18:18:41 --> Controller Class Initialized
INFO - 2025-06-26 18:18:41 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:18:41 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:18:41 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:18:41 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:18:41 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:18:41 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:18:41 --> Submit signature started with data: {"id_pengajuan_ttd":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAEJRJREFUeF7tnWmsJUUVx\/\/MgAwwLI6MoGKCuxIXEAUNatyNGiEm7lvcoiCKa6J+UFE\/uMW4skjcYiTG5YOQuMQ9olFQBDUBFZdJJIgyCozDNjBon5nqmTuP9969vVTVqa7fTV7ue0PXOad+p7r\/VHUte4kPBCAAAQhAwAGBvRzEQAgQgAAEIAABIUg0AghAAAIQcEEAQXKRBoKAAAQgAAEEiTYAAQhAAAIuCCBILtJAEBCAAAQggCDRBiAAAQhAwAUBBMlFGggCAhCAAAQQJNoABCAAAQi4IIAguUgDQUAAAhCAAIJEG4AABCAAARcEECQXaSAICEAAAhBAkGgDEIAABCDgggCC5CINBAEBCEAAAggSbQACEIAABFwQQJBcpIEgIAABCEAAQaINQAACEICACwIIkos0EAQEIAABCCBItAEIQAACEHBBAEFykQaCgAAEIAABBIk2UDqB26VdJx\/TnkvPJvFXTYAbuOr0F135WSFqK0J7LjqlBF87AW7g2ltAefWfFaL\/SVpTXhWIGAIQWI4AgkS7KI2AiRBCVFrWiBcCCxBAkBaAxCVuCLS9I9qtm5QQCATGI8CNPR5LLMUl8F9J6yVtlXRgXFdYhwAEchBAkHJQx2cfAgzV9aFGGQgURABBKihZFYfKUF3Fyafq9RBAkOrJdck1pXdUcvaIHQILEkCQFgTFZVkJIEhZ8eMcAmkIIEhpOONlGAEEaRg\/SkOgCAIIUhFpqj5IEyR7j7S2ehIAgMCECSBIE07uhKpmgnSjpAMmVCeqAgEILCGAINEkSiBggnSRpONLCJYYIQCBfgQQpH7cKJWWgAkSbTUtc7xBIDkBbvLkyHHYkcCFko5DkDpS43IIFEgAQSowaZWFfIOk\/RGkyrJOdaskgCBVmfaiKr09HDFBWy0qbQQLge4EuMm7M6NEWgJsG5SWN94gkI0AgpQNPY4XJIAgLQiKyyBQOgEEqfQMTj9+BGn6OaaGENhBAEGiIXgnwLZB3jNEfBAYiQCCNBJIzEQjgCBFQ4thCPgigCD5ygfR3JGACZKdFnsQcCAAgWkTQJCmnd\/Sa3dfSVdIeoSki0uvDPFDAAKrE0CQaCGeCVwfeka0U89ZIjYIjESAG30kkJiJQoAZdlGwYhQCPgkgSD7zQlQ7CSBItAQIVEQAQaoo2QVWlRl2BSaNkCHQlwCC1Jcc5VIQQJBSUMYHBJwQQJCcJIIwliXAlG8aBgQqIoAgVZTswqp6rKRfM+W7sKwRLgQGEECQBsCjaFQCWyQdyPZWURljHAKuCCBIrtJBMDMEcs+wO1fSCZK+2MR0OpmBAATiE0CQ4jPGQz8CKQXpthBi+233xZ0k\/UvSYf3CpxQEINCVAILUlRjXpyKQcobdUkG6WdK3mm2LXpyqsviBAAQ4foI24JdASkHyS4HIIFARAXpIFSW7sKqaINnEhoMLi5twIQCBngQQpJ7gKBaVQDvl+36S\/hxm2tm7nMPDOx373X4+EjUKjEMAAkkJpBAkm6H0+CW1OnKBWh4SrrH\/U7ZPG6v9PS\/udQvYH+uSvccyNNDOdknbJN0kyXbJthfyfwzHNpwn6cqB9mMXXy\/p45Kuk3SapH0k\/W5GgP4paemPta2tsQPDPgQgkIbAvAf7GFEMFaQ+MQwVpJVEb7l\/9yBIaxYQ6dU4tqJvonZrEDY7FO8\/kjZJukzSDyX9oE8y5pSx9vESSfcJgvMjSS8I9Tl6RoTaGCOEgEkIQMADgRSC5KGexCA9WdKTJB3VrK2xHuqGsPB0X0kmqmuX9ET7MGsnIti3zVyzHpv1YP4dhO1SSd+W9FBJrw3fN0j6XuP\/\/aFHZH5TTvnuU0\/KQAACEQggSBGgTtjkEZJOkmTveB4g6a5h0sF+Yd2OiVorbEMxmKiZMK0mbL8Y6oTyEICAHwIIkp9cTDGSB0t6j6SnNhMQDpD0+2ZiwtmhJ\/QMSTYkZ721u0iyd0i2GHW2tzYGExO1GyX9StITxzCIDQhAIA4BBCkO15qtWu\/py5LuHCYk\/CX83WX7nUXXID1a0mrCNu\/dmomVTQD5vqTn15w06g4BDwQQJA9ZKD+GE5vhtXdLekjo5dhMv0skPa3nLLhFBakrORMw66HdX5K9O1ut\/dtQ4eZmaPIrzXqot3R1xPUQgEB3AghSd2aU2EngNc0U7TdJsrVCNsxms\/J+0kxeeHmYnTeEUyxBWi0mq8\/bJdl7MptyvtK9YbHZTESbRv8hSecMqShlIQCB3QQQJFpDFwLvkvQqSfeUZMNhNi3c9nx7WRcjC1xrD32boWe9GA+fD0t6qaRDg\/iuFJPFfYukP0k6uekhMunCQ\/aIoRgCCFIxqcoWqC1Wtfcr7a7Xtjj1q6F3FCsoe7DbVHETAO8fY\/GUMNvQRHo1sfp807N6tfcKER8EchFAkHKR9+33S82stGeGtUr24v\/vTa\/oc2GtUIrITZAulPSoFM4i+rBFvo8MMwxn7zWrny04vndE35iGQHEEEKTiUhYl4I1BcGyLJzul1V7oXxG28snxjsQe2Kc265zOjFLbvEZtIfD+S0KwSSBL\/y1vlHiHQAYCCFIG6E5cPiEMvdn6H1vYau9sbJ3Q+ySdnzHG10k6Y+BWSBnD7+T6r2Ed1ux9aD3SLzC014kjF0+EAII0kUQuWI1XhoWqNpPM3nfY3nVXSXp22IR1QTNRL\/ulpOMrEaRZkJ+V9IqQl\/bfGdqL2tQw7o0AguQtI+PHY+uDbPjLhuUs3zZl+beNAD2rmQl29fjuBlu0tT+2c0PtbdN2l7Ce6+yHob3BzQsDngnUftN7zs2Q2M5qjp544czhdjYV+edhc9UhdlOUtVhtCyHa5m7aDO2laHn4yE6Amz57CkYL4OvNzLSnhxldZtRenn9H0nNH85DGEDt9r86Zob007RAvGQggSBmgj+jSzig6YWYBqe3LZlvdnDKij9SmEKRuxBna68aLqx0TQJAcJ2eZ0O7R7JD9TUkPC9vb2Evva8KsNJsdN4UPgtQ\/i8sN7VkbWW3Bbn9vlITAyAQQpJGBRjD3jbBI1fZXs7OG7IFt+6i9V5Kt\/J\/aB0EaJ6M2tGezKtt73A5HPGYc01iBQBwCCFIcrn2tfrQ5Lvx5zY7Uhy\/ZM80e0jb7zI72\/nFf44WUQ5DGT1TLlN7S+GyxOCIBBGlEmB1N2RHebwzbx8zOKrOHhk1IsKnZduzBRR3tln55jp2+S2e2SPx2HIgdiGgfW39mO7TzgYArAghSmnQc12zJY70feyDYyakt93ZXaxv7\/4Skz6QJx7UXBCluemxbqPaYeYbx4rLGekcCCFJHYHMu39Cs\/fmYpMeFc3XsZfLsC2V7GNhi1K815we9dVzXk7GGIKVJJcN4aTjjpQMBBKkDrHCp7f1me62Z6Ni7npVOHrUHq03J\/a6k53R3U20JBCld6meH8Xi\/lI47nlYggCDtCcZuyvYz+7v923Ks2gPZrNfz07BFz1Za2yACCNIgfL0Kt70l68HbbE4+EMhCAEFaTJBsO5tWdN48whHdWZJdiFNvp8UWgm1wmLbHoU10QJQGo8RAXwIIUl9ylItFoKTTYmMxyGUXUcpFHr87CCBINARvBKZyWqw3rovGgygtSorrRieAII2OFIMDCUz5tNiBaJIVR5SSocbRLAEEifbgiUBNp8V64r5cLIiS9wxNMD4EaYJJLbhKtZ4W6zVl7UxTnhNeMzSxuGhoE0to4dXhtFhfCbTjTS5oQjrdV1hEM1UCCNJUM1tmvTgt1lfetkg6R9LbfIVFNFMlgCBNNbNl1oudvv3k7XJJdv7WQX5CIpKpE0CQpp7hsuqHIPnI17mSXhR2nG93CPcRGVFMmgCCNOn0Flc5BMlHyq6TtF\/Yp9FHRERRBQEEqYo0F1NJBMlHqkyQ7HOIj3CIohYCCFItmS6jngiSjzxZHrZJWucjHKKohQCCVEumy6gn617y5+lvko6UtEnSvfKHQwQ1EUCQasq2\/7oiSHlzdFPoFSFGefNQrXcEqdrUu6w4gpQ3LZxFlZd\/9d4RpOqbgCsACFK+dJwo6TxJJ0k6P18YeK6ZAIJUc\/b91R1BypeT7ZLWcCRNvgTgmfOQaAO+CCBI+fJh7G123dp8IeC5dgL0kGpvAb7qjyDly4ex\/6Ckd+YLAc+1E0CQam8BvuqPIOXJB7us5+GO1yUEECSahCcCCFKebDBcl4c7XhEk2oBjAghSnuQY999IOjaPe7xCYCcBeki0BE8EEKT02bi4meb9cJ4F6cHj8Y4EECRahScCCFL6bDDdOz1zPK5AAEGiaXgigCClz4Yxv1bShvSu8QiBPQkgSLQITwQQpLTZ+ICkdzBclxY63lYmgCDROjwRQJDSZoPhurS88TaHAIJEE\/FEAEFKmw02U03LG28IEm2gIAIIUtpkGe+fSXpsWrd4g8DyBOgh0TI8EUCQ0mXjAkmP4f1ROuB4mk8AQZrPiCvSEUCQ0rG+LWykyjMgHXM8MWRHGyiIAIKULlnG2iY17J3OJZ4gsDoB\/u+IFuKJAIKULhu8P0rHGk8LEkCQFgTFZUkIIEhJMIv3R2k446UjAQSpIzAuj0qAachR8e4yzvujNJzx0pEAgtQRGJdHJYAgRcW7yzjvj9JwxktHAghSR2BcHpUAghQV7x6CxPqjNKzx0oEAgtQBFpdGJ4AgRUfM+6P4iPHQlwCC1Jcc5WIQYCgpBtU9bd4eFsNy78dnjYeOBGiUHYFxeVQCJki3SFoX1UvdxumF1p1\/17VHkFynp7rg7GG5WdLG6mqepsL\/kHQ42wWlgY2X7gQQpO7MKBGPgAnSpZKOieeiasv0jqpOv\/\/KI0j+c1RThPbA\/JSk02qqdKK6flrSqU3v84ymF\/r6RD5xA4FOBBCkTri4ODIBEyTaZBzITGaIwxWrIxLg5h8RJqYGEfikpDcgSIMYrlbYxP5qSXeL5gHDEBhIAEEaCJDioxG4RNLRCNJoPGcN0TuKghWjYxNAkMYmir2+BK6RdCiC1BffquWYzBAFK0bHJoAgjU0Ue30J3CxpXwSpL74Vy7GD+uhIMRiLAIIUiyx2uxJgB+quxOZff72kg5q1R2dLOmX+5VwBgbwEEKS8\/PG+mwDvOcZvDQzVjc8UixEJIEgR4WK6EwEEqROuuRfDcy4iLvBGAEHylpF64+EBOl7uL5f0QEl\/kPSg8cxiCQJxCSBIcflifXECCNLirOZdyVDdPEL8d5cEECSXaakyKGaDjZN2hH0cjljJQABBygAdl8sSQJCGN4yzmt0YTpa0RdLBw81hAQJpCSBIaXnjbWUCCNLw1gHD4QyxkJEAgpQRPq73IMDDdFiDYKhuGD9KOyCAIDlIAiHsIIAg9W8Il4XZdMZwTX8zlIRAXgIIUl7+eN9NAEHq3xqYVdefHSUdEUCQHCWj8lAQpH4NAG79uFHKIQEEyWFSKg2JB2v3xPPeqDszSjgmgCA5Tk5loXkWpLtLOlLSEeF7o6TDwsal68MUa9up3H7WSdpn5sfuMfvbvu39jn23P5bi2d+7ptzK2q4MR3UtyPUQ8EgAQfKYlTpjagWpztr3q7XtkG5ixwcCkyCAIE0ijZOphA1B9fm0L\/WtbPu7fZs9+7EHt\/29Lfx+qyQ7f+mW8GPHNGyVtFnStZLssMBNkq4M31f1CYoyEIBANwL\/B6kmC7X0rOelAAAAAElFTkSuQmCC"}
INFO - 2025-06-26 18:18:41 --> PhpSpreadsheet autoload found at: /home/bahari/Eproc-BTM/application/third_party/vendor/autoload.php
INFO - 2025-06-26 18:18:41 --> Canvas signature saved temporarily: temp_685d2c9118584.png
INFO - 2025-06-26 18:18:41 --> Signature by: vp_finance
INFO - 2025-06-26 18:18:41 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 18:18:41 --> Memory limit increased from 256M to 1024M
INFO - 2025-06-26 18:18:41 --> Starting Excel load with memory limit: 2048M
INFO - 2025-06-26 18:18:41 --> Temporary file deleted due to throwable
ERROR - 2025-06-26 18:18:41 --> Submit signature Throwable: Class 'PhpOffice\PhpSpreadsheet\Cache\Memory' not found
ERROR - 2025-06-26 18:18:41 --> Throwable trace: #0 /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php(765): Purchase_request_investasi->insert_signature_to_excel()
#1 /home/bahari/Eproc-BTM/system/core/CodeIgniter.php(532): Purchase_request_investasi->submit_tanda_tangan()
#2 /home/bahari/Eproc-BTM/index.php(315): require_once('/home/bahari/Ep...')
#3 {main}
INFO - 2025-06-26 18:18:41 --> Final output sent to browser
DEBUG - 2025-06-26 18:18:41 --> Total execution time: 0.0737
ERROR - 2025-06-26 18:22:04 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:22:04 --> Config Class Initialized
INFO - 2025-06-26 18:22:04 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:22:04 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:22:04 --> Utf8 Class Initialized
INFO - 2025-06-26 18:22:04 --> URI Class Initialized
INFO - 2025-06-26 18:22:04 --> Router Class Initialized
INFO - 2025-06-26 18:22:04 --> Output Class Initialized
INFO - 2025-06-26 18:22:04 --> Security Class Initialized
DEBUG - 2025-06-26 18:22:04 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:22:04 --> Input Class Initialized
INFO - 2025-06-26 18:22:04 --> Language Class Initialized
INFO - 2025-06-26 18:22:04 --> Loader Class Initialized
INFO - 2025-06-26 18:22:04 --> Helper loaded: url_helper
INFO - 2025-06-26 18:22:04 --> Helper loaded: form_helper
INFO - 2025-06-26 18:22:04 --> Helper loaded: file_helper
INFO - 2025-06-26 18:22:04 --> Helper loaded: security_helper
INFO - 2025-06-26 18:22:04 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:22:04 --> Helper loaded: date_helper
INFO - 2025-06-26 18:22:04 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:22:04 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:22:04 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:22:04 --> Helper loaded: log_helper
INFO - 2025-06-26 18:22:04 --> Database Driver Class Initialized
INFO - 2025-06-26 18:22:04 --> Email Class Initialized
DEBUG - 2025-06-26 18:22:04 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:22:04 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:22:04 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:22:04 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:22:04 --> Cart Class Initialized
INFO - 2025-06-26 18:22:04 --> Upload Class Initialized
INFO - 2025-06-26 18:22:04 --> Model "M_App" initialized
INFO - 2025-06-26 18:22:04 --> Controller Class Initialized
INFO - 2025-06-26 18:22:04 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:22:04 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:22:04 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:22:04 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:22:04 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:22:04 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:22:04 --> Submit signature started with data: {"id_pengajuan_ttd":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAEJRJREFUeF7tnWmsJUUVx\/\/MgAwwLI6MoGKCuxIXEAUNatyNGiEm7lvcoiCKa6J+UFE\/uMW4skjcYiTG5YOQuMQ9olFQBDUBFZdJJIgyCozDNjBon5nqmTuP9969vVTVqa7fTV7ue0PXOad+p7r\/VHUte4kPBCAAAQhAwAGBvRzEQAgQgAAEIAABIUg0AghAAAIQcEEAQXKRBoKAAAQgAAEEiTYAAQhAAAIuCCBILtJAEBCAAAQggCDRBiAAAQhAwAUBBMlFGggCAhCAAAQQJNoABCAAAQi4IIAguUgDQUAAAhCAAIJEG4AABCAAARcEECQXaSAICEAAAhBAkGgDEIAABCDgggCC5CINBAEBCEAAAggSbQACEIAABFwQQJBcpIEgIAABCEAAQaINQAACEICACwIIkos0EAQEIAABCCBItAEIQAACEHBBAEFykQaCgAAEIAABBIk2UDqB26VdJx\/TnkvPJvFXTYAbuOr0F135WSFqK0J7LjqlBF87AW7g2ltAefWfFaL\/SVpTXhWIGAIQWI4AgkS7KI2AiRBCVFrWiBcCCxBAkBaAxCVuCLS9I9qtm5QQCATGI8CNPR5LLMUl8F9J6yVtlXRgXFdYhwAEchBAkHJQx2cfAgzV9aFGGQgURABBKihZFYfKUF3Fyafq9RBAkOrJdck1pXdUcvaIHQILEkCQFgTFZVkJIEhZ8eMcAmkIIEhpOONlGAEEaRg\/SkOgCAIIUhFpqj5IEyR7j7S2ehIAgMCECSBIE07uhKpmgnSjpAMmVCeqAgEILCGAINEkSiBggnSRpONLCJYYIQCBfgQQpH7cKJWWgAkSbTUtc7xBIDkBbvLkyHHYkcCFko5DkDpS43IIFEgAQSowaZWFfIOk\/RGkyrJOdaskgCBVmfaiKr09HDFBWy0qbQQLge4EuMm7M6NEWgJsG5SWN94gkI0AgpQNPY4XJIAgLQiKyyBQOgEEqfQMTj9+BGn6OaaGENhBAEGiIXgnwLZB3jNEfBAYiQCCNBJIzEQjgCBFQ4thCPgigCD5ygfR3JGACZKdFnsQcCAAgWkTQJCmnd\/Sa3dfSVdIeoSki0uvDPFDAAKrE0CQaCGeCVwfeka0U89ZIjYIjESAG30kkJiJQoAZdlGwYhQCPgkgSD7zQlQ7CSBItAQIVEQAQaoo2QVWlRl2BSaNkCHQlwCC1Jcc5VIQQJBSUMYHBJwQQJCcJIIwliXAlG8aBgQqIoAgVZTswqp6rKRfM+W7sKwRLgQGEECQBsCjaFQCWyQdyPZWURljHAKuCCBIrtJBMDMEcs+wO1fSCZK+2MR0OpmBAATiE0CQ4jPGQz8CKQXpthBi+233xZ0k\/UvSYf3CpxQEINCVAILUlRjXpyKQcobdUkG6WdK3mm2LXpyqsviBAAQ4foI24JdASkHyS4HIIFARAXpIFSW7sKqaINnEhoMLi5twIQCBngQQpJ7gKBaVQDvl+36S\/hxm2tm7nMPDOx373X4+EjUKjEMAAkkJpBAkm6H0+CW1OnKBWh4SrrH\/U7ZPG6v9PS\/udQvYH+uSvccyNNDOdknbJN0kyXbJthfyfwzHNpwn6cqB9mMXXy\/p45Kuk3SapH0k\/W5GgP4paemPta2tsQPDPgQgkIbAvAf7GFEMFaQ+MQwVpJVEb7l\/9yBIaxYQ6dU4tqJvonZrEDY7FO8\/kjZJukzSDyX9oE8y5pSx9vESSfcJgvMjSS8I9Tl6RoTaGCOEgEkIQMADgRSC5KGexCA9WdKTJB3VrK2xHuqGsPB0X0kmqmuX9ET7MGsnIti3zVyzHpv1YP4dhO1SSd+W9FBJrw3fN0j6XuP\/\/aFHZH5TTvnuU0\/KQAACEQggSBGgTtjkEZJOkmTveB4g6a5h0sF+Yd2OiVorbEMxmKiZMK0mbL8Y6oTyEICAHwIIkp9cTDGSB0t6j6SnNhMQDpD0+2ZiwtmhJ\/QMSTYkZ721u0iyd0i2GHW2tzYGExO1GyX9StITxzCIDQhAIA4BBCkO15qtWu\/py5LuHCYk\/CX83WX7nUXXID1a0mrCNu\/dmomVTQD5vqTn15w06g4BDwQQJA9ZKD+GE5vhtXdLekjo5dhMv0skPa3nLLhFBakrORMw66HdX5K9O1ut\/dtQ4eZmaPIrzXqot3R1xPUQgEB3AghSd2aU2EngNc0U7TdJsrVCNsxms\/J+0kxeeHmYnTeEUyxBWi0mq8\/bJdl7MptyvtK9YbHZTESbRv8hSecMqShlIQCB3QQQJFpDFwLvkvQqSfeUZMNhNi3c9nx7WRcjC1xrD32boWe9GA+fD0t6qaRDg\/iuFJPFfYukP0k6uekhMunCQ\/aIoRgCCFIxqcoWqC1Wtfcr7a7Xtjj1q6F3FCsoe7DbVHETAO8fY\/GUMNvQRHo1sfp807N6tfcKER8EchFAkHKR9+33S82stGeGtUr24v\/vTa\/oc2GtUIrITZAulPSoFM4i+rBFvo8MMwxn7zWrny04vndE35iGQHEEEKTiUhYl4I1BcGyLJzul1V7oXxG28snxjsQe2Kc265zOjFLbvEZtIfD+S0KwSSBL\/y1vlHiHQAYCCFIG6E5cPiEMvdn6H1vYau9sbJ3Q+ySdnzHG10k6Y+BWSBnD7+T6r2Ed1ux9aD3SLzC014kjF0+EAII0kUQuWI1XhoWqNpPM3nfY3nVXSXp22IR1QTNRL\/ulpOMrEaRZkJ+V9IqQl\/bfGdqL2tQw7o0AguQtI+PHY+uDbPjLhuUs3zZl+beNAD2rmQl29fjuBlu0tT+2c0PtbdN2l7Ce6+yHob3BzQsDngnUftN7zs2Q2M5qjp544czhdjYV+edhc9UhdlOUtVhtCyHa5m7aDO2laHn4yE6Amz57CkYL4OvNzLSnhxldZtRenn9H0nNH85DGEDt9r86Zob007RAvGQggSBmgj+jSzig6YWYBqe3LZlvdnDKij9SmEKRuxBna68aLqx0TQJAcJ2eZ0O7R7JD9TUkPC9vb2Evva8KsNJsdN4UPgtQ\/i8sN7VkbWW3Bbn9vlITAyAQQpJGBRjD3jbBI1fZXs7OG7IFt+6i9V5Kt\/J\/aB0EaJ6M2tGezKtt73A5HPGYc01iBQBwCCFIcrn2tfrQ5Lvx5zY7Uhy\/ZM80e0jb7zI72\/nFf44WUQ5DGT1TLlN7S+GyxOCIBBGlEmB1N2RHebwzbx8zOKrOHhk1IsKnZduzBRR3tln55jp2+S2e2SPx2HIgdiGgfW39mO7TzgYArAghSmnQc12zJY70feyDYyakt93ZXaxv7\/4Skz6QJx7UXBCluemxbqPaYeYbx4rLGekcCCFJHYHMu39Cs\/fmYpMeFc3XsZfLsC2V7GNhi1K815we9dVzXk7GGIKVJJcN4aTjjpQMBBKkDrHCp7f1me62Z6Ni7npVOHrUHq03J\/a6k53R3U20JBCld6meH8Xi\/lI47nlYggCDtCcZuyvYz+7v923Ks2gPZrNfz07BFz1Za2yACCNIgfL0Kt70l68HbbE4+EMhCAEFaTJBsO5tWdN48whHdWZJdiFNvp8UWgm1wmLbHoU10QJQGo8RAXwIIUl9ylItFoKTTYmMxyGUXUcpFHr87CCBINARvBKZyWqw3rovGgygtSorrRieAII2OFIMDCUz5tNiBaJIVR5SSocbRLAEEifbgiUBNp8V64r5cLIiS9wxNMD4EaYJJLbhKtZ4W6zVl7UxTnhNeMzSxuGhoE0to4dXhtFhfCbTjTS5oQjrdV1hEM1UCCNJUM1tmvTgt1lfetkg6R9LbfIVFNFMlgCBNNbNl1oudvv3k7XJJdv7WQX5CIpKpE0CQpp7hsuqHIPnI17mSXhR2nG93CPcRGVFMmgCCNOn0Flc5BMlHyq6TtF\/Yp9FHRERRBQEEqYo0F1NJBMlHqkyQ7HOIj3CIohYCCFItmS6jngiSjzxZHrZJWucjHKKohQCCVEumy6gn617y5+lvko6UtEnSvfKHQwQ1EUCQasq2\/7oiSHlzdFPoFSFGefNQrXcEqdrUu6w4gpQ3LZxFlZd\/9d4RpOqbgCsACFK+dJwo6TxJJ0k6P18YeK6ZAIJUc\/b91R1BypeT7ZLWcCRNvgTgmfOQaAO+CCBI+fJh7G123dp8IeC5dgL0kGpvAb7qjyDly4ex\/6Ckd+YLAc+1E0CQam8BvuqPIOXJB7us5+GO1yUEECSahCcCCFKebDBcl4c7XhEk2oBjAghSnuQY999IOjaPe7xCYCcBeki0BE8EEKT02bi4meb9cJ4F6cHj8Y4EECRahScCCFL6bDDdOz1zPK5AAEGiaXgigCClz4Yxv1bShvSu8QiBPQkgSLQITwQQpLTZ+ICkdzBclxY63lYmgCDROjwRQJDSZoPhurS88TaHAIJEE\/FEAEFKmw02U03LG28IEm2gIAIIUtpkGe+fSXpsWrd4g8DyBOgh0TI8EUCQ0mXjAkmP4f1ROuB4mk8AQZrPiCvSEUCQ0rG+LWykyjMgHXM8MWRHGyiIAIKULlnG2iY17J3OJZ4gsDoB\/u+IFuKJAIKULhu8P0rHGk8LEkCQFgTFZUkIIEhJMIv3R2k446UjAQSpIzAuj0qAachR8e4yzvujNJzx0pEAgtQRGJdHJYAgRcW7yzjvj9JwxktHAghSR2BcHpUAghQV7x6CxPqjNKzx0oEAgtQBFpdGJ4AgRUfM+6P4iPHQlwCC1Jcc5WIQYCgpBtU9bd4eFsNy78dnjYeOBGiUHYFxeVQCJki3SFoX1UvdxumF1p1\/17VHkFynp7rg7GG5WdLG6mqepsL\/kHQ42wWlgY2X7gQQpO7MKBGPgAnSpZKOieeiasv0jqpOv\/\/KI0j+c1RThPbA\/JSk02qqdKK6flrSqU3v84ymF\/r6RD5xA4FOBBCkTri4ODIBEyTaZBzITGaIwxWrIxLg5h8RJqYGEfikpDcgSIMYrlbYxP5qSXeL5gHDEBhIAEEaCJDioxG4RNLRCNJoPGcN0TuKghWjYxNAkMYmir2+BK6RdCiC1BffquWYzBAFK0bHJoAgjU0Ue30J3CxpXwSpL74Vy7GD+uhIMRiLAIIUiyx2uxJgB+quxOZff72kg5q1R2dLOmX+5VwBgbwEEKS8\/PG+mwDvOcZvDQzVjc8UixEJIEgR4WK6EwEEqROuuRfDcy4iLvBGAEHylpF64+EBOl7uL5f0QEl\/kPSg8cxiCQJxCSBIcflifXECCNLirOZdyVDdPEL8d5cEECSXaakyKGaDjZN2hH0cjljJQABBygAdl8sSQJCGN4yzmt0YTpa0RdLBw81hAQJpCSBIaXnjbWUCCNLw1gHD4QyxkJEAgpQRPq73IMDDdFiDYKhuGD9KOyCAIDlIAiHsIIAg9W8Il4XZdMZwTX8zlIRAXgIIUl7+eN9NAEHq3xqYVdefHSUdEUCQHCWj8lAQpH4NAG79uFHKIQEEyWFSKg2JB2v3xPPeqDszSjgmgCA5Tk5loXkWpLtLOlLSEeF7o6TDwsal68MUa9up3H7WSdpn5sfuMfvbvu39jn23P5bi2d+7ptzK2q4MR3UtyPUQ8EgAQfKYlTpjagWpztr3q7XtkG5ixwcCkyCAIE0ijZOphA1B9fm0L\/WtbPu7fZs9+7EHt\/29Lfx+qyQ7f+mW8GPHNGyVtFnStZLssMBNkq4M31f1CYoyEIBANwL\/B6kmC7X0rOelAAAAAElFTkSuQmCC"}
INFO - 2025-06-26 18:22:04 --> PhpSpreadsheet autoload found at: /home/bahari/Eproc-BTM/application/third_party/vendor/autoload.php
INFO - 2025-06-26 18:22:04 --> Canvas signature saved temporarily: temp_685d2d5c49f43.png
INFO - 2025-06-26 18:22:04 --> Signature by: vp_finance
INFO - 2025-06-26 18:22:04 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 18:22:04 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 18:22:04 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 926
ERROR - 2025-06-26 18:22:04 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 926
ERROR - 2025-06-26 18:22:05 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:22:05 --> Config Class Initialized
INFO - 2025-06-26 18:22:05 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:22:05 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:22:05 --> Utf8 Class Initialized
INFO - 2025-06-26 18:22:05 --> URI Class Initialized
INFO - 2025-06-26 18:22:05 --> Router Class Initialized
INFO - 2025-06-26 18:22:05 --> Output Class Initialized
INFO - 2025-06-26 18:22:05 --> Security Class Initialized
DEBUG - 2025-06-26 18:22:05 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:22:05 --> Input Class Initialized
INFO - 2025-06-26 18:22:05 --> Language Class Initialized
INFO - 2025-06-26 18:22:05 --> Loader Class Initialized
INFO - 2025-06-26 18:22:05 --> Helper loaded: url_helper
INFO - 2025-06-26 18:22:05 --> Helper loaded: form_helper
INFO - 2025-06-26 18:22:05 --> Helper loaded: file_helper
INFO - 2025-06-26 18:22:05 --> Helper loaded: security_helper
INFO - 2025-06-26 18:22:05 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:22:05 --> Helper loaded: date_helper
INFO - 2025-06-26 18:22:05 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:22:05 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:22:05 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:22:05 --> Helper loaded: log_helper
INFO - 2025-06-26 18:22:05 --> Database Driver Class Initialized
INFO - 2025-06-26 18:22:05 --> Email Class Initialized
DEBUG - 2025-06-26 18:22:05 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:22:05 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:22:05 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:22:05 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:22:05 --> Cart Class Initialized
INFO - 2025-06-26 18:22:05 --> Upload Class Initialized
INFO - 2025-06-26 18:22:05 --> Model "M_App" initialized
INFO - 2025-06-26 18:22:05 --> Controller Class Initialized
INFO - 2025-06-26 18:22:05 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:22:05 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:22:05 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:22:05 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:22:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:22:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:22:05 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:22:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:22:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:22:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:22:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:22:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:22:05 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:22:05 --> Final output sent to browser
DEBUG - 2025-06-26 18:22:05 --> Total execution time: 0.1043
ERROR - 2025-06-26 18:22:10 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:22:10 --> Config Class Initialized
INFO - 2025-06-26 18:22:10 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:22:10 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:22:10 --> Utf8 Class Initialized
INFO - 2025-06-26 18:22:10 --> URI Class Initialized
INFO - 2025-06-26 18:22:10 --> Router Class Initialized
INFO - 2025-06-26 18:22:10 --> Output Class Initialized
INFO - 2025-06-26 18:22:10 --> Security Class Initialized
DEBUG - 2025-06-26 18:22:10 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:22:10 --> Input Class Initialized
INFO - 2025-06-26 18:22:10 --> Language Class Initialized
INFO - 2025-06-26 18:22:10 --> Loader Class Initialized
INFO - 2025-06-26 18:22:10 --> Helper loaded: url_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: form_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: file_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: security_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: date_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: log_helper
INFO - 2025-06-26 18:22:10 --> Database Driver Class Initialized
INFO - 2025-06-26 18:22:10 --> Email Class Initialized
DEBUG - 2025-06-26 18:22:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:22:10 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:22:10 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:22:10 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:22:10 --> Cart Class Initialized
INFO - 2025-06-26 18:22:10 --> Upload Class Initialized
INFO - 2025-06-26 18:22:10 --> Model "M_App" initialized
INFO - 2025-06-26 18:22:10 --> Controller Class Initialized
INFO - 2025-06-26 18:22:10 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:22:10 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:22:10 --> Final output sent to browser
DEBUG - 2025-06-26 18:22:10 --> Total execution time: 0.0303
ERROR - 2025-06-26 18:22:10 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:22:10 --> Config Class Initialized
INFO - 2025-06-26 18:22:10 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:22:10 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:22:10 --> Utf8 Class Initialized
INFO - 2025-06-26 18:22:10 --> URI Class Initialized
INFO - 2025-06-26 18:22:10 --> Router Class Initialized
INFO - 2025-06-26 18:22:10 --> Output Class Initialized
INFO - 2025-06-26 18:22:10 --> Security Class Initialized
DEBUG - 2025-06-26 18:22:10 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:22:10 --> Input Class Initialized
INFO - 2025-06-26 18:22:10 --> Language Class Initialized
INFO - 2025-06-26 18:22:10 --> Loader Class Initialized
INFO - 2025-06-26 18:22:10 --> Helper loaded: url_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: form_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: file_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: security_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: date_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: log_helper
INFO - 2025-06-26 18:22:10 --> Database Driver Class Initialized
INFO - 2025-06-26 18:22:10 --> Email Class Initialized
DEBUG - 2025-06-26 18:22:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:22:10 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:22:10 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:22:10 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:22:10 --> Cart Class Initialized
INFO - 2025-06-26 18:22:10 --> Upload Class Initialized
INFO - 2025-06-26 18:22:10 --> Model "M_App" initialized
INFO - 2025-06-26 18:22:10 --> Controller Class Initialized
INFO - 2025-06-26 18:22:10 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:22:10 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:22:10 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:22:10 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:22:10 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:22:10 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:22:10 --> Final output sent to browser
DEBUG - 2025-06-26 18:22:10 --> Total execution time: 0.0336
ERROR - 2025-06-26 18:22:10 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:22:10 --> Config Class Initialized
INFO - 2025-06-26 18:22:10 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:22:10 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:22:10 --> Utf8 Class Initialized
INFO - 2025-06-26 18:22:10 --> URI Class Initialized
INFO - 2025-06-26 18:22:10 --> Router Class Initialized
INFO - 2025-06-26 18:22:10 --> Output Class Initialized
INFO - 2025-06-26 18:22:10 --> Security Class Initialized
DEBUG - 2025-06-26 18:22:10 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:22:10 --> Input Class Initialized
INFO - 2025-06-26 18:22:10 --> Language Class Initialized
INFO - 2025-06-26 18:22:10 --> Loader Class Initialized
INFO - 2025-06-26 18:22:10 --> Helper loaded: url_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: form_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: file_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: security_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: date_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:22:10 --> Helper loaded: log_helper
INFO - 2025-06-26 18:22:10 --> Database Driver Class Initialized
INFO - 2025-06-26 18:22:10 --> Email Class Initialized
DEBUG - 2025-06-26 18:22:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:22:10 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:22:10 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:22:10 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:22:10 --> Cart Class Initialized
INFO - 2025-06-26 18:22:10 --> Upload Class Initialized
INFO - 2025-06-26 18:22:10 --> Model "M_App" initialized
INFO - 2025-06-26 18:22:10 --> Controller Class Initialized
INFO - 2025-06-26 18:22:10 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:22:10 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:22:10 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:22:10 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:22:10 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:22:10 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:22:10 --> Final output sent to browser
DEBUG - 2025-06-26 18:22:10 --> Total execution time: 0.0526
ERROR - 2025-06-26 18:22:16 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:22:16 --> Config Class Initialized
INFO - 2025-06-26 18:22:16 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:22:16 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:22:16 --> Utf8 Class Initialized
INFO - 2025-06-26 18:22:16 --> URI Class Initialized
INFO - 2025-06-26 18:22:16 --> Router Class Initialized
INFO - 2025-06-26 18:22:16 --> Output Class Initialized
INFO - 2025-06-26 18:22:16 --> Security Class Initialized
DEBUG - 2025-06-26 18:22:16 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:22:16 --> Input Class Initialized
INFO - 2025-06-26 18:22:16 --> Language Class Initialized
INFO - 2025-06-26 18:22:16 --> Loader Class Initialized
INFO - 2025-06-26 18:22:16 --> Helper loaded: url_helper
INFO - 2025-06-26 18:22:16 --> Helper loaded: form_helper
INFO - 2025-06-26 18:22:16 --> Helper loaded: file_helper
INFO - 2025-06-26 18:22:16 --> Helper loaded: security_helper
INFO - 2025-06-26 18:22:16 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:22:16 --> Helper loaded: date_helper
INFO - 2025-06-26 18:22:16 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:22:16 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:22:16 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:22:16 --> Helper loaded: log_helper
INFO - 2025-06-26 18:22:16 --> Database Driver Class Initialized
INFO - 2025-06-26 18:22:17 --> Email Class Initialized
DEBUG - 2025-06-26 18:22:17 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:22:17 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:22:17 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:22:17 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:22:17 --> Cart Class Initialized
INFO - 2025-06-26 18:22:17 --> Upload Class Initialized
INFO - 2025-06-26 18:22:17 --> Model "M_App" initialized
INFO - 2025-06-26 18:22:17 --> Controller Class Initialized
INFO - 2025-06-26 18:22:17 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:22:17 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:22:17 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:22:17 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:22:17 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:22:17 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:22:17 --> Submit signature started with data: {"id_pengajuan_ttd":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAC31JREFUeF7t3V2offkYB\/BnDGa8jxnvrze4UormZhKROwrJjUIpYcoFNzMyI4ZpuOGCQsoF5UZCcSN5S1JK4g4XooYQxrvxuh\/9frVmzzn\/vc\/aa539rL0+u077nPPfe+1nfZ5nn+9\/rb322leFCwECBAgQKCBwVYEalECAAAECBEIgGQICBAgQKCEgkEq0QREECBAgIJDMAAECBAiUEBBIJdqgCAIECBAQSGaAAAECBEoICKQSbVAEAQIECAgkM0CAAAECJQQEUok2KIIAAQIEBJIZIECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQEAgmQECBAgQKCEgkEq0QREECBAgIJDMAAECBAiUEBBIJdqgCAIECBAQSGaAAAECBEoICKQSbVAEAQIECAgkM0CAAAECJQQEUok2KIIAAQIEBJIZIECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQEAgmYHqAv+JiCvNqRmu3kH1EdhTwJN5Tyg3u3SBf0XE1Xs8qhneA8lNCCxBwJN5CV1aX419q+i\/EfGA9a2+NSawTgGBtM6+V13r4e65f0fEA6sWqi4CBKYXEEjTm1riOIEMoNwaslU0zs+9CCxeQCAtvoUnsQL\/iIgHC6OT6KWVIDBaQCCNpnPHiQS+FBEvFUYTaVoMgQULCKQFN+9ESs9ddHkxiyfSUKtBYKyAPwJj5dxvCgFhNIWiZRA4EQGBdCKNXOBqCKMFNk3JBOYUEEhz6lr2eQL98O4vR8TLMBEgQMB+ezNwDIEeRv9sR9YdWsO72wL69aHLc38CBI4kYAvpSPArfdgeRnm9z2mB9mESSPsouQ2BBQgIpAU06URKnOt0QALpRAbEahAQSGbgMgTmCqOs\/Rvtyy67y+ikxyAwo4BAmhHXov8vMDw\/3XuayTvbG2Hzxzzarh9x17\/v13kuuzylUJ75+96IyDM6\/K0tM1+DemZ7HeruiPhZu13+Pr\/y9v1+\/b5\/Hywjf5fLyq+\/RsRf2vWfIyK\/8vd\/iog\/RsQ9ekmAwPwCAml+4zU\/wnDL6I4GkSFz6xbK9hz2n9c0nz2Uz5uX4b8PA7yH+na4Z\/jm5QeDBebWZF5sTa75WVl43df0hC\/chpMtrW\/pHPoRErml8vC2ZZTf5\/J+HBGfi4inR8RTIuLZIxSva8vNAyyy1t9FxKc2W0VvP2NZj4qIR0bEIyLiIe1+WdNDI+Jh7fqa9m\/Xtuv8Ob\/P6we1rbnhdX6fAT38ylry97mO+fu8zq\/8fT5f8zp\/7t\/n9fCrW+cWoEAaMRTucjwBgXQ8+1N\/5L51dOiM9bOAf+CMLaspDb8SEc9vQZLLzV1234mIl0z5IJZFgMD5Aof+sWBL4DyBQ7eO3r8JhVvaVtFUh4jv260PRsRrI+KGtvWRofjTFohf2HchbkeAwMUEBNLFvNx6P4GxW0dPi4jPRMRNLQjy4ILcRXbMyys2u90yHJ\/Rdpft2rV3zFo9NoFFCwikRbevbPH7nqcuj7bLF9j76yN9hfL+v42IxxVcw6+2wMzXkfJi117BJilpmQICaZl9q171lQLpW+0P+nA3XO4S++7mQIXXRMTPq6\/coL7ctfe6iLh+sGsvDx9\/YjuEfEGrolQCxxcQSMfvwSlWsB1Iv4yIxw8+8yj\/PX\/35BNa+dy19+l2xF0+rzJkM3xffELraFUIzCogkGblXe3Cz3pPTf6BzqPWXrAClXds3pR7WzsUPFc333j7vs3h33etYN2tIoHRAgJpNJ07niPwo633BGU4Hfo+pCVjf62FcH+vU55FIt+X5EKAwJaAQDISUwm8bfPG0XxNJS\/9bN7D0watPZjyDbS\/H3zkRgbTWzevN318qgZYDoGlCwikpXewRv39zatZTZ7l4ENbZQmm+4Lka0v5Jtx8\/mVQf3sluzJrTKsqygoIpLKtKV9YHlmWh2b3GfphRDxnR9WC6b5Ab9q8+fbD7VRB+S+\/KXqoe\/lhVOBpCAik0+jjZa7FryPisYMHHLMrTjDdv2MZRo9pv7Y77zIn2mOVERBIZVpRupDPR8TLtw7b\/mJEvPLAqreDKU+W+uoDl7n0u9udt\/QOqn+0gEAaTXeyd8zDk1\/f3jeUZ5sezshcu5SGwZSwudW19nDa3p2XRo9un890ssNnxdYtIJDW2f\/nbl5Uz1Pg5Mcv7JqBPGAhT+GTH80w9+WzEfGqrZrG7BKcu87LXn7uwsv\/HPTLTzbn\/HvWZRfh8QjMLbDrj9Hcj2\/58wvsCp\/8g5+frJpnTsgzDeQbOitctsMp67xzcwaE2ysUd6QaPhoRb2zn\/ssS8j8Ln4iItxypHg9LYFIBgTQpZ4mF5QfX5Zmpz+pt\/lH\/Q\/uMn++XqHa\/IoaHlec98mPF8wPz1nzJPudHuPdL9vN5awax7ssXEEjL7+F5AbTU8LlSR+5pn9rab9PfgLv8Lo5bgzdvjsz7yGCLyfN5nKN7FREwwEUa0crYfnH\/ItVlAOWHyK3htYX3RkR+dEWf337uvDxn3Isi4nsXgVvYbe+OiCecsQXsubywRir3\/gKG+PhTcdaJSPepak0BdCWPXSHeffP6VxHxwhbc+xgf+zb5mtEbBqcbGtaT63PzJpw+duwiPT6BqQQE0lSS45YzDCNHk40z3L7XjZvQ+frgTNsXnfH+0ev5mkwua+7Lu9rHpT91EDxn1XxvRHzSAQxzt8Pyjylw0SfrMWv12ASmEMgDPr65tdur2vOgb809aYoVtgwCSxGo9kRcips61yGQW0l5fr58nkzxXOlbxLm184t2mP0d66C0lgR2C0zxJNv9KG5BgAABAgR2CAgkI0KAAAECJQQEUok2KIIAAQIEBJIZIECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQEAgmQECBAgQKCEgkEq0QREECBAgIJDMAAECBAiUEBBIJdqgCAIECBAQSGaAAAECBEoICKQSbVAEAQIECAgkM0CAAAECJQQEUok2KIIAAQIEBJIZIECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQEAgmQECBAgQKCEgkEq0QREECBAgIJDMAAECBAiUEBBIJdqgCAIECBAQSGaAAAECBEoICKQSbVAEAQIECAgkM0CAAAECJQQEUok2KIIAAQIEBJIZIECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQEAgmQECBAgQKCEgkEq0QREECBAgIJDMAAECBAiUEBBIJdqgCAIECBAQSGaAAAECBEoICKQSbVAEAQIECAgkM0CAAAECJQQEUok2KIIAAQIEBJIZIECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQEAgmQECBAgQKCEgkEq0QREECBAgIJDMAAECBAiUEBBIJdqgCAIECBAQSGaAAAECBEoICKQSbVAEAQIECAgkM0CAAAECJQQEUok2KIIAAQIEBJIZIECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQOB\/dH8Jpmow9qkAAAAASUVORK5CYII="}
INFO - 2025-06-26 18:22:17 --> PhpSpreadsheet autoload found at: /home/bahari/Eproc-BTM/application/third_party/vendor/autoload.php
INFO - 2025-06-26 18:22:17 --> Canvas signature saved temporarily: temp_685d2d69043e4.png
INFO - 2025-06-26 18:22:17 --> Signature by: vp_finance
INFO - 2025-06-26 18:22:17 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 18:22:17 --> Memory limit increased from 256M to 1024M
ERROR - 2025-06-26 18:22:17 --> Severity: Warning --> require_once(/home/bahari/Eproc-BTM/application/../vendor/autoload.php): failed to open stream: No such file or directory /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 926
ERROR - 2025-06-26 18:22:17 --> Severity: Compile Error --> require_once(): Failed opening required '/home/bahari/Eproc-BTM/application/../vendor/autoload.php' (include_path='.:/usr/share/php') /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php 926
ERROR - 2025-06-26 18:23:25 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:23:25 --> Config Class Initialized
INFO - 2025-06-26 18:23:25 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:23:25 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:23:25 --> Utf8 Class Initialized
INFO - 2025-06-26 18:23:25 --> URI Class Initialized
INFO - 2025-06-26 18:23:25 --> Router Class Initialized
INFO - 2025-06-26 18:23:25 --> Output Class Initialized
INFO - 2025-06-26 18:23:25 --> Security Class Initialized
DEBUG - 2025-06-26 18:23:25 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:23:25 --> Input Class Initialized
INFO - 2025-06-26 18:23:25 --> Language Class Initialized
INFO - 2025-06-26 18:23:25 --> Loader Class Initialized
INFO - 2025-06-26 18:23:25 --> Helper loaded: url_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: form_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: file_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: security_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: date_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: log_helper
INFO - 2025-06-26 18:23:25 --> Database Driver Class Initialized
INFO - 2025-06-26 18:23:25 --> Email Class Initialized
DEBUG - 2025-06-26 18:23:25 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:23:25 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:23:25 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:23:25 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:23:25 --> Cart Class Initialized
INFO - 2025-06-26 18:23:25 --> Upload Class Initialized
INFO - 2025-06-26 18:23:25 --> Model "M_App" initialized
INFO - 2025-06-26 18:23:25 --> Controller Class Initialized
INFO - 2025-06-26 18:23:25 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:23:25 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:23:25 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:23:25 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:23:25 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:23:25 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:23:25 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:23:25 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:23:25 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:23:25 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:23:25 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:23:25 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:23:25 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:23:25 --> Final output sent to browser
DEBUG - 2025-06-26 18:23:25 --> Total execution time: 0.0371
ERROR - 2025-06-26 18:23:25 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:23:25 --> Config Class Initialized
INFO - 2025-06-26 18:23:25 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:23:25 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:23:25 --> Utf8 Class Initialized
INFO - 2025-06-26 18:23:25 --> URI Class Initialized
INFO - 2025-06-26 18:23:25 --> Router Class Initialized
INFO - 2025-06-26 18:23:25 --> Output Class Initialized
INFO - 2025-06-26 18:23:25 --> Security Class Initialized
DEBUG - 2025-06-26 18:23:25 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:23:25 --> Input Class Initialized
INFO - 2025-06-26 18:23:25 --> Language Class Initialized
INFO - 2025-06-26 18:23:25 --> Loader Class Initialized
INFO - 2025-06-26 18:23:25 --> Helper loaded: url_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: form_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: file_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: security_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: date_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: log_helper
INFO - 2025-06-26 18:23:25 --> Database Driver Class Initialized
INFO - 2025-06-26 18:23:25 --> Email Class Initialized
DEBUG - 2025-06-26 18:23:25 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:23:25 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:23:25 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:23:25 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:23:25 --> Cart Class Initialized
INFO - 2025-06-26 18:23:25 --> Upload Class Initialized
INFO - 2025-06-26 18:23:25 --> Model "M_App" initialized
INFO - 2025-06-26 18:23:25 --> Controller Class Initialized
INFO - 2025-06-26 18:23:25 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:23:25 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:23:25 --> Final output sent to browser
DEBUG - 2025-06-26 18:23:25 --> Total execution time: 0.0242
ERROR - 2025-06-26 18:23:30 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:23:30 --> Config Class Initialized
INFO - 2025-06-26 18:23:30 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:23:30 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:23:30 --> Utf8 Class Initialized
INFO - 2025-06-26 18:23:30 --> URI Class Initialized
INFO - 2025-06-26 18:23:30 --> Router Class Initialized
INFO - 2025-06-26 18:23:30 --> Output Class Initialized
INFO - 2025-06-26 18:23:30 --> Security Class Initialized
DEBUG - 2025-06-26 18:23:30 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:23:30 --> Input Class Initialized
INFO - 2025-06-26 18:23:30 --> Language Class Initialized
INFO - 2025-06-26 18:23:30 --> Loader Class Initialized
INFO - 2025-06-26 18:23:30 --> Helper loaded: url_helper
INFO - 2025-06-26 18:23:30 --> Helper loaded: form_helper
INFO - 2025-06-26 18:23:30 --> Helper loaded: file_helper
INFO - 2025-06-26 18:23:30 --> Helper loaded: security_helper
INFO - 2025-06-26 18:23:30 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:23:30 --> Helper loaded: date_helper
INFO - 2025-06-26 18:23:30 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:23:30 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:23:30 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:23:30 --> Helper loaded: log_helper
INFO - 2025-06-26 18:23:30 --> Database Driver Class Initialized
INFO - 2025-06-26 18:23:30 --> Email Class Initialized
DEBUG - 2025-06-26 18:23:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:23:30 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:23:30 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:23:30 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:23:30 --> Cart Class Initialized
INFO - 2025-06-26 18:23:30 --> Upload Class Initialized
INFO - 2025-06-26 18:23:30 --> Model "M_App" initialized
INFO - 2025-06-26 18:23:30 --> Controller Class Initialized
INFO - 2025-06-26 18:23:30 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:23:30 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:23:30 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:23:30 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:23:30 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:23:30 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:23:30 --> Final output sent to browser
DEBUG - 2025-06-26 18:23:30 --> Total execution time: 0.0382
ERROR - 2025-06-26 18:23:25 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:23:25 --> Config Class Initialized
INFO - 2025-06-26 18:23:25 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:23:25 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:23:25 --> Utf8 Class Initialized
INFO - 2025-06-26 18:23:25 --> URI Class Initialized
INFO - 2025-06-26 18:23:25 --> Router Class Initialized
INFO - 2025-06-26 18:23:25 --> Output Class Initialized
INFO - 2025-06-26 18:23:25 --> Security Class Initialized
DEBUG - 2025-06-26 18:23:25 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:23:25 --> Input Class Initialized
INFO - 2025-06-26 18:23:25 --> Language Class Initialized
INFO - 2025-06-26 18:23:25 --> Loader Class Initialized
INFO - 2025-06-26 18:23:25 --> Helper loaded: url_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: form_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: file_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: security_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: date_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:23:25 --> Helper loaded: log_helper
INFO - 2025-06-26 18:23:25 --> Database Driver Class Initialized
INFO - 2025-06-26 18:23:25 --> Email Class Initialized
DEBUG - 2025-06-26 18:23:25 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:23:25 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:23:25 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:23:25 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:23:25 --> Cart Class Initialized
INFO - 2025-06-26 18:23:25 --> Upload Class Initialized
INFO - 2025-06-26 18:23:25 --> Model "M_App" initialized
INFO - 2025-06-26 18:23:25 --> Controller Class Initialized
INFO - 2025-06-26 18:23:25 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:23:25 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:23:25 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:23:25 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:23:25 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:23:25 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:23:25 --> Final output sent to browser
DEBUG - 2025-06-26 18:23:25 --> Total execution time: 0.0585
ERROR - 2025-06-26 18:23:29 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:23:29 --> Config Class Initialized
INFO - 2025-06-26 18:23:29 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:23:29 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:23:29 --> Utf8 Class Initialized
INFO - 2025-06-26 18:23:29 --> URI Class Initialized
INFO - 2025-06-26 18:23:29 --> Router Class Initialized
INFO - 2025-06-26 18:23:29 --> Output Class Initialized
INFO - 2025-06-26 18:23:29 --> Security Class Initialized
DEBUG - 2025-06-26 18:23:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:23:29 --> Input Class Initialized
INFO - 2025-06-26 18:23:29 --> Language Class Initialized
INFO - 2025-06-26 18:23:29 --> Loader Class Initialized
INFO - 2025-06-26 18:23:29 --> Helper loaded: url_helper
INFO - 2025-06-26 18:23:29 --> Helper loaded: form_helper
INFO - 2025-06-26 18:23:29 --> Helper loaded: file_helper
INFO - 2025-06-26 18:23:29 --> Helper loaded: security_helper
INFO - 2025-06-26 18:23:29 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:23:29 --> Helper loaded: date_helper
INFO - 2025-06-26 18:23:29 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:23:29 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:23:29 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:23:29 --> Helper loaded: log_helper
INFO - 2025-06-26 18:23:29 --> Database Driver Class Initialized
INFO - 2025-06-26 18:23:29 --> Email Class Initialized
DEBUG - 2025-06-26 18:23:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:23:29 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:23:29 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:23:29 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:23:29 --> Cart Class Initialized
INFO - 2025-06-26 18:23:29 --> Upload Class Initialized
INFO - 2025-06-26 18:23:29 --> Model "M_App" initialized
INFO - 2025-06-26 18:23:29 --> Controller Class Initialized
INFO - 2025-06-26 18:23:29 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:23:29 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:23:29 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:23:29 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:23:29 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:23:29 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:23:29 --> Submit signature started with data: {"id_pengajuan_ttd":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAACyRJREFUeF7t3UuLPGcVB+BfLmo08YIbb3hBEDTgSreiggqCi0RcKhj1AwiK4kIQshBFwQ+gJiDuxGQhiKioe10JMaALL6gkCzFq1Jh4mVe74LXpma6+VPXp6qchBP4zXXXe55zp31RNddct8SBAgAABAgUEbilQgxIIECBAgEAEkiEgQIAAgRICAqlEGxRBgAABAgLJDBAgQIBACQGBVKINiiBAgAABgWQGCBAgQKCEgEAq0QZFECBAgIBAMgMECBAgUEJAIJVogyIIECBAQCCZAQIECBAoISCQSrRBEQQIECAgkMwAAQIECJQQEEgl2qAIAgQIEBBIZoAAAQIESggIpBJtUAQBAgQICCQzQIAAAQIlBARSiTYoggABAgQEkhkgQIAAgRICAqlEGxRBgAABAgLJDBAgQIBACQGBVKINiiBAgAABgWQGCBAgQKCEgEAq0QZFECBAgIBAMgMECBAgUEJAIJVogyIIECBAQCCZAQIECBAoISCQSrRBEQQIECAgkMwAAQIECJQQEEgl2qAIAgQIEBBIZoAAAQIESggIpBJtUAQBAgQICCQzQIAAAQIlBARSiTYoggABAgQEkhkgQIAAgRICAqlEGxRBgAABAgLJDBAgQIBACQGBVKINiiBAgAABgWQGCBAgQKCEgEAq0QZFECBAgIBAMgMECBAgUEJAIJVogyIIECBAQCCZAQIECBAoISCQSrRBEQQIECAgkMwAAQIECJQQEEgl2qAIAgQIEBBIZoAAAQIESggIpBJtUAQBAgQICCQzQIAAAQIlBARSiTYoggABAgQE0s0z8O8tIzJ8fZPjTV9rmx2+3v7\/9yR3GkcCZyjw7SRvSXL7DrW3ee8ff0zy4NU\/fGaHbfjWBQoIpMMCacqREFhT6tr2PgIfSvLpJK9Mclu3gTar\/0ryTPeL1k2vLQJpH\/0LeI5AqtPkJ5PckWToybbe9IHVXgzuTfKtOstRyZkLfGAVPq9Ncms3l21Z\/0zym6tQuj\/JV898ncovJLDtRa9QqRdfyq6BNZwWbMH1RJIXX7wggOsEvpHkHUlesBY8w\/c\/fXVa7vtJ3o2QwJQCAmlK3Xm3\/Z4kD639Nntdf4dTLLuc9593NfY2lcCnVkc2\/Sm3YV9tLv6U5HtJ3jdVAbZL4DoBgXQ5s9HO76+feulX358CbEdj7bdlj2UIPJyk\/cKy\/nefX6zC6WvLWKZVnLuAQDr3Dh5W\/x+SvHB1mmbbLLTAav99KcnHDtutZ88g8NMkd69+CRl295ckb0zyyxn2bxcEdhbY9iK08wY9YTEC7dRNuxT9poss+svi24UVjyV5xWIEzm8hv0vysrWyf5\/k5ee3FBVfooBAusSuH7bmLyb56MijqmFPQ3C10LoviVNEh\/VgePZrkrQjobu6zTXjR1ZHQsfZi60QmElAIM0EfUG7+W2Sl6ydKho7Zy242t+5PG4WaKHTm7bLsNsl\/\/eAI3DOAmNfKM55jWqvJdDe3\/JAFzxTzWALt2Hb2z41Y06hoa71\/7caNv3bdbXdtL7h730\/T\/L6ORdnXwQOEZjqxeCQmjz3cgXWf\/O\/XIlpVu5y\/2lcbfVIAgLpSJA2Q+DIAk8lefZqmy1IvpDkE3vsY9vl\/mM36bVirJTv21vAkO1N54kEji7w+SQf7041\/iPJc46+l+TRJK\/b8cIUrxUTNMIm\/1\/AkJkIAqcX+NXVZ8K9qivj11d\/Z3v1hGW1C0+Gy8PXXwPaadNNn+IwYTk2TeB\/AgLJJBA4ncCxTsvdtIK\/rY6ybvoYqXb7B591eLo5sOeVgEAyCgTmFZj6tFwLl00fkjpcafh4kpfOu2R7IzBOQCCNc\/JdBA4VmOq03GeTfHLD2Y4WQO0I7LmHFu75BOYSEEhzSdvPpQr0l7IfcrVc79feCNt+dvuf3+G9R\/7+c6mTtoB1C6QFNNESSgq0DzIdbkt\/jE+g2PQerbbdz10dCbVbSngQOHsBgXT2LbSAYgL9B5weesVaOxLqP0ppuF\/Ri4qtWTkEjiIgkI7CaCME8uMkb1o5HHJE9IMkb1372KM\/r24TgpnAogUE0qLba3EzCHw5yYe7\/bwryXf32O\/6KblDQm2P3XsKgdMLCKTT90AF5ynwziTf6Y5kvpLkIzsu5Ykkz187GvpRkrfvuB3fTmARAgJpEW20iJkF+qOZn1zd+uHNO+5\/\/Wjo0L817bh7306gpoBAqtkXVdUU6C8y2PVOrH9de0+QU3I1e6yqEwoIpBPi2\/XZCPRHNE+u3aF12yLWj4baR\/k8b9uTfJ3AJQoIpEvsujXvIjAEyi5HNI6GdhH2vQRWAgLJKBDYLNDuPdTedNoePxx5oYGjIdNE4AABgXQAnqcuVqC97+euHX5p+1l3q\/BdjqQWC2hhBPYREEj7qHnOkgWGo5yxV771R0V+npY8GdY2uYAfoMmJ7eCMBIZbNIy5QV67m+uzVmt7urvd+BktV6kEagkIpFr9UM1pBPpbQ4z5mRiCy+m50\/TLXhcqMOaHb6FLtywC\/xUY3ls0Jlz603OPJnkDQwIEjicgkI5naUvnJzAc6bRbRbSP8Lnu0d57NLx3aExwnZ+EigkUEBBIBZqghNkF2idqv22113a31XZb8U2PDyZ5YPUFQTR7m+zw0gQE0qV13HrHvtG1Pz3XLuu+Gx0BAtMKCKRpfW29jsC9Sb454min\/7y6sZd+11mlSgicsYBAOuPmKX20wDNJblt993uTPLThmY90Fyk4PTea1jcSOJ6AQDqepS3VE+iPitqRz+3XlNifnrsvyYP1lqIiAssXEEjL7\/GlrnDMUVEfRO0DUe+8VCzrJlBBQCBV6IIajikw5qio3QLijhF\/TzpmXbZFgMAWAYFkRJYksO2oqP3t6B5BtKSWW8uSBATSkrp5uWsZc1TUn557OEl7jgcBAoUEBFKhZihlL4E+aDZdQdd\/\/anuVN1eO\/MkAgSmExBI09na8jwC7RLtTZdp90HkMu55emEvBA4SEEgH8XnyiQWG0OnnWBCduCl2T2BfAYG0r5znVRDoj44EUYWOqIHAAQIC6QA8Tz2pQP+ZdMMcOzV30pbYOYHDBATSYX6efTqB4dYRrQJBdLo+2DOBowkIpKNR2tCMAv3pufcn+fqM+7YrAgQmEhBIE8Ha7OQCLZRunXwvdkCAwGwCAmk2ajsiQIAAgZsEBJL5IECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQEAgmQECBAgQKCEgkEq0QREECBAgIJDMAAECBAiUEBBIJdqgCAIECBAQSGaAAAECBEoICKQSbVAEAQIECAgkM0CAAAECJQQEUok2KIIAAQIEBJIZIECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQEAgmQECBAgQKCEgkEq0QREECBAgIJDMAAECBAiUEBBIJdqgCAIECBAQSGaAAAECBEoICKQSbVAEAQIECAgkM0CAAAECJQQEUok2KIIAAQIEBJIZIECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQEAgmQECBAgQKCEgkEq0QREECBAgIJDMAAECBAiUEBBIJdqgCAIECBAQSGaAAAECBEoICKQSbVAEAQIECAgkM0CAAAECJQT+A0OU+5dXIkrUAAAAAElFTkSuQmCC"}
INFO - 2025-06-26 18:23:29 --> PhpSpreadsheet autoload found at: /home/bahari/Eproc-BTM/application/third_party/vendor/autoload.php
INFO - 2025-06-26 18:23:29 --> Canvas signature saved temporarily: temp_685d2db185bbb.png
INFO - 2025-06-26 18:23:29 --> Signature by: vp_finance
INFO - 2025-06-26 18:23:29 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 18:23:29 --> Memory limit increased from 256M to 1024M
INFO - 2025-06-26 18:23:29 --> Starting Excel load with memory limit: 2048M
INFO - 2025-06-26 18:23:29 --> PhpSpreadsheet cache optimization applied
INFO - 2025-06-26 18:23:29 --> Loading Excel with optimized settings
INFO - 2025-06-26 18:23:35 --> Adding signature to sheet: FAI 01 at G54
INFO - 2025-06-26 18:23:35 --> Signature drawing created:
INFO - 2025-06-26 18:23:35 --> - Path: ./uploads/ttd/temp_685d2db185bbb.png
INFO - 2025-06-26 18:23:35 --> - Coordinate: G54
INFO - 2025-06-26 18:23:35 --> - Size: 200x120
INFO - 2025-06-26 18:23:35 --> - File size: 2922 bytes
INFO - 2025-06-26 18:23:35 --> Adding signature to sheet: FAI 02 at I44
INFO - 2025-06-26 18:23:35 --> Signature drawing created:
INFO - 2025-06-26 18:23:35 --> - Path: ./uploads/ttd/temp_685d2db185bbb.png
INFO - 2025-06-26 18:23:35 --> - Coordinate: I44
INFO - 2025-06-26 18:23:35 --> - Size: 200x120
INFO - 2025-06-26 18:23:35 --> - File size: 2922 bytes
INFO - 2025-06-26 18:23:35 --> Adding signature to sheet: FAI 05 at D37
INFO - 2025-06-26 18:23:35 --> Signature drawing created:
INFO - 2025-06-26 18:23:35 --> - Path: ./uploads/ttd/temp_685d2db185bbb.png
INFO - 2025-06-26 18:23:35 --> - Coordinate: D37
INFO - 2025-06-26 18:23:35 --> - Size: 200x120
INFO - 2025-06-26 18:23:35 --> - File size: 2922 bytes
INFO - 2025-06-26 18:23:35 --> Temporary file deleted due to throwable
ERROR - 2025-06-26 18:23:35 --> Submit signature Throwable: Call to undefined method PhpOffice\PhpSpreadsheet\Writer\Xlsx::setUseBOM()
ERROR - 2025-06-26 18:23:35 --> Throwable trace: #0 /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php(765): Purchase_request_investasi->insert_signature_to_excel()
#1 /home/bahari/Eproc-BTM/system/core/CodeIgniter.php(532): Purchase_request_investasi->submit_tanda_tangan()
#2 /home/bahari/Eproc-BTM/index.php(315): require_once('/home/bahari/Ep...')
#3 {main}
INFO - 2025-06-26 18:23:35 --> Final output sent to browser
DEBUG - 2025-06-26 18:23:35 --> Total execution time: 5.6806
ERROR - 2025-06-26 18:25:13 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:25:13 --> Config Class Initialized
INFO - 2025-06-26 18:25:13 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:25:13 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:25:13 --> Utf8 Class Initialized
INFO - 2025-06-26 18:25:13 --> URI Class Initialized
INFO - 2025-06-26 18:25:13 --> Router Class Initialized
INFO - 2025-06-26 18:25:13 --> Output Class Initialized
INFO - 2025-06-26 18:25:13 --> Security Class Initialized
DEBUG - 2025-06-26 18:25:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:25:13 --> Input Class Initialized
INFO - 2025-06-26 18:25:13 --> Language Class Initialized
INFO - 2025-06-26 18:25:13 --> Loader Class Initialized
INFO - 2025-06-26 18:25:13 --> Helper loaded: url_helper
INFO - 2025-06-26 18:25:13 --> Helper loaded: form_helper
INFO - 2025-06-26 18:25:13 --> Helper loaded: file_helper
INFO - 2025-06-26 18:25:13 --> Helper loaded: security_helper
INFO - 2025-06-26 18:25:13 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:25:13 --> Helper loaded: date_helper
INFO - 2025-06-26 18:25:13 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:25:13 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:25:13 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:25:13 --> Helper loaded: log_helper
INFO - 2025-06-26 18:25:13 --> Database Driver Class Initialized
INFO - 2025-06-26 18:25:13 --> Email Class Initialized
DEBUG - 2025-06-26 18:25:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:25:13 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:25:13 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:25:13 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:25:13 --> Cart Class Initialized
INFO - 2025-06-26 18:25:13 --> Upload Class Initialized
INFO - 2025-06-26 18:25:13 --> Model "M_App" initialized
INFO - 2025-06-26 18:25:13 --> Controller Class Initialized
INFO - 2025-06-26 18:25:13 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:25:13 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:25:13 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:25:13 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:25:13 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:25:13 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:25:13 --> Submit signature started with data: {"id_pengajuan_ttd":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAACyRJREFUeF7t3UuLPGcVB+BfLmo08YIbb3hBEDTgSreiggqCi0RcKhj1AwiK4kIQshBFwQ+gJiDuxGQhiKioe10JMaALL6gkCzFq1Jh4mVe74LXpma6+VPXp6qchBP4zXXXe55zp31RNddct8SBAgAABAgUEbilQgxIIECBAgEAEkiEgQIAAgRICAqlEGxRBgAABAgLJDBAgQIBACQGBVKINiiBAgAABgWQGCBAgQKCEgEAq0QZFECBAgIBAMgMECBAgUEJAIJVogyIIECBAQCCZAQIECBAoISCQSrRBEQQIECAgkMwAAQIECJQQEEgl2qAIAgQIEBBIZoAAAQIESggIpBJtUAQBAgQICCQzQIAAAQIlBARSiTYoggABAgQEkhkgQIAAgRICAqlEGxRBgAABAgLJDBAgQIBACQGBVKINiiBAgAABgWQGCBAgQKCEgEAq0QZFECBAgIBAMgMECBAgUEJAIJVogyIIECBAQCCZAQIECBAoISCQSrRBEQQIECAgkMwAAQIECJQQEEgl2qAIAgQIEBBIZoAAAQIESggIpBJtUAQBAgQICCQzQIAAAQIlBARSiTYoggABAgQEkhkgQIAAgRICAqlEGxRBgAABAgLJDBAgQIBACQGBVKINiiBAgAABgWQGCBAgQKCEgEAq0QZFECBAgIBAMgMECBAgUEJAIJVogyIIECBAQCCZAQIECBAoISCQSrRBEQQIECAgkMwAAQIECJQQEEgl2qAIAgQIEBBIZoAAAQIESggIpBJtUAQBAgQICCQzQIAAAQIlBARSiTYoggABAgQE0s0z8O8tIzJ8fZPjTV9rmx2+3v7\/9yR3GkcCZyjw7SRvSXL7DrW3ee8ff0zy4NU\/fGaHbfjWBQoIpMMCacqREFhT6tr2PgIfSvLpJK9Mclu3gTar\/0ryTPeL1k2vLQJpH\/0LeI5AqtPkJ5PckWToybbe9IHVXgzuTfKtOstRyZkLfGAVPq9Ncms3l21Z\/0zym6tQuj\/JV898ncovJLDtRa9QqRdfyq6BNZwWbMH1RJIXX7wggOsEvpHkHUlesBY8w\/c\/fXVa7vtJ3o2QwJQCAmlK3Xm3\/Z4kD639Nntdf4dTLLuc9593NfY2lcCnVkc2\/Sm3YV9tLv6U5HtJ3jdVAbZL4DoBgXQ5s9HO76+feulX358CbEdj7bdlj2UIPJyk\/cKy\/nefX6zC6WvLWKZVnLuAQDr3Dh5W\/x+SvHB1mmbbLLTAav99KcnHDtutZ88g8NMkd69+CRl295ckb0zyyxn2bxcEdhbY9iK08wY9YTEC7dRNuxT9poss+svi24UVjyV5xWIEzm8hv0vysrWyf5\/k5ee3FBVfooBAusSuH7bmLyb56MijqmFPQ3C10LoviVNEh\/VgePZrkrQjobu6zTXjR1ZHQsfZi60QmElAIM0EfUG7+W2Sl6ydKho7Zy242t+5PG4WaKHTm7bLsNsl\/\/eAI3DOAmNfKM55jWqvJdDe3\/JAFzxTzWALt2Hb2z41Y06hoa71\/7caNv3bdbXdtL7h730\/T\/L6ORdnXwQOEZjqxeCQmjz3cgXWf\/O\/XIlpVu5y\/2lcbfVIAgLpSJA2Q+DIAk8lefZqmy1IvpDkE3vsY9vl\/mM36bVirJTv21vAkO1N54kEji7w+SQf7041\/iPJc46+l+TRJK\/b8cIUrxUTNMIm\/1\/AkJkIAqcX+NXVZ8K9qivj11d\/Z3v1hGW1C0+Gy8PXXwPaadNNn+IwYTk2TeB\/AgLJJBA4ncCxTsvdtIK\/rY6ybvoYqXb7B591eLo5sOeVgEAyCgTmFZj6tFwLl00fkjpcafh4kpfOu2R7IzBOQCCNc\/JdBA4VmOq03GeTfHLD2Y4WQO0I7LmHFu75BOYSEEhzSdvPpQr0l7IfcrVc79feCNt+dvuf3+G9R\/7+c6mTtoB1C6QFNNESSgq0DzIdbkt\/jE+g2PQerbbdz10dCbVbSngQOHsBgXT2LbSAYgL9B5weesVaOxLqP0ppuF\/Ri4qtWTkEjiIgkI7CaCME8uMkb1o5HHJE9IMkb1372KM\/r24TgpnAogUE0qLba3EzCHw5yYe7\/bwryXf32O\/6KblDQm2P3XsKgdMLCKTT90AF5ynwziTf6Y5kvpLkIzsu5Ykkz187GvpRkrfvuB3fTmARAgJpEW20iJkF+qOZn1zd+uHNO+5\/\/Wjo0L817bh7306gpoBAqtkXVdUU6C8y2PVOrH9de0+QU3I1e6yqEwoIpBPi2\/XZCPRHNE+u3aF12yLWj4baR\/k8b9uTfJ3AJQoIpEvsujXvIjAEyi5HNI6GdhH2vQRWAgLJKBDYLNDuPdTedNoePxx5oYGjIdNE4AABgXQAnqcuVqC97+euHX5p+1l3q\/BdjqQWC2hhBPYREEj7qHnOkgWGo5yxV771R0V+npY8GdY2uYAfoMmJ7eCMBIZbNIy5QV67m+uzVmt7urvd+BktV6kEagkIpFr9UM1pBPpbQ4z5mRiCy+m50\/TLXhcqMOaHb6FLtywC\/xUY3ls0Jlz603OPJnkDQwIEjicgkI5naUvnJzAc6bRbRbSP8Lnu0d57NLx3aExwnZ+EigkUEBBIBZqghNkF2idqv22113a31XZb8U2PDyZ5YPUFQTR7m+zw0gQE0qV13HrHvtG1Pz3XLuu+Gx0BAtMKCKRpfW29jsC9Sb454min\/7y6sZd+11mlSgicsYBAOuPmKX20wDNJblt993uTPLThmY90Fyk4PTea1jcSOJ6AQDqepS3VE+iPitqRz+3XlNifnrsvyYP1lqIiAssXEEjL7\/GlrnDMUVEfRO0DUe+8VCzrJlBBQCBV6IIajikw5qio3QLijhF\/TzpmXbZFgMAWAYFkRJYksO2oqP3t6B5BtKSWW8uSBATSkrp5uWsZc1TUn557OEl7jgcBAoUEBFKhZihlL4E+aDZdQdd\/\/anuVN1eO\/MkAgSmExBI09na8jwC7RLtTZdp90HkMu55emEvBA4SEEgH8XnyiQWG0OnnWBCduCl2T2BfAYG0r5znVRDoj44EUYWOqIHAAQIC6QA8Tz2pQP+ZdMMcOzV30pbYOYHDBATSYX6efTqB4dYRrQJBdLo+2DOBowkIpKNR2tCMAv3pufcn+fqM+7YrAgQmEhBIE8Ha7OQCLZRunXwvdkCAwGwCAmk2ajsiQIAAgZsEBJL5IECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQEAgmQECBAgQKCEgkEq0QREECBAgIJDMAAECBAiUEBBIJdqgCAIECBAQSGaAAAECBEoICKQSbVAEAQIECAgkM0CAAAECJQQEUok2KIIAAQIEBJIZIECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQEAgmQECBAgQKCEgkEq0QREECBAgIJDMAAECBAiUEBBIJdqgCAIECBAQSGaAAAECBEoICKQSbVAEAQIECAgkM0CAAAECJQQEUok2KIIAAQIEBJIZIECAAIESAgKpRBsUQYAAAQICyQwQIECAQAkBgVSiDYogQIAAAYFkBggQIECghIBAKtEGRRAgQICAQDIDBAgQIFBCQCCVaIMiCBAgQEAgmQECBAgQKCEgkEq0QREECBAgIJDMAAECBAiUEBBIJdqgCAIECBAQSGaAAAECBEoICKQSbVAEAQIECAgkM0CAAAECJQT+A0OU+5dXIkrUAAAAAElFTkSuQmCC"}
INFO - 2025-06-26 18:25:13 --> PhpSpreadsheet autoload found at: /home/bahari/Eproc-BTM/application/third_party/vendor/autoload.php
INFO - 2025-06-26 18:25:13 --> Canvas signature saved temporarily: temp_685d2e1942052.png
INFO - 2025-06-26 18:25:13 --> Signature by: vp_finance
INFO - 2025-06-26 18:25:13 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 18:25:13 --> Memory limit increased from 256M to 1024M
INFO - 2025-06-26 18:25:13 --> Starting Excel load with memory limit: 2048M
INFO - 2025-06-26 18:25:13 --> PhpSpreadsheet cache optimization applied
INFO - 2025-06-26 18:25:13 --> Loading Excel with optimized settings
INFO - 2025-06-26 18:25:20 --> Adding signature to sheet: FAI 01 at G54
INFO - 2025-06-26 18:25:20 --> Signature drawing created:
INFO - 2025-06-26 18:25:20 --> - Path: ./uploads/ttd/temp_685d2e1942052.png
INFO - 2025-06-26 18:25:20 --> - Coordinate: G54
INFO - 2025-06-26 18:25:20 --> - Size: 200x120
INFO - 2025-06-26 18:25:20 --> - File size: 2922 bytes
INFO - 2025-06-26 18:25:20 --> Adding signature to sheet: FAI 02 at I44
INFO - 2025-06-26 18:25:20 --> Signature drawing created:
INFO - 2025-06-26 18:25:20 --> - Path: ./uploads/ttd/temp_685d2e1942052.png
INFO - 2025-06-26 18:25:20 --> - Coordinate: I44
INFO - 2025-06-26 18:25:20 --> - Size: 200x120
INFO - 2025-06-26 18:25:20 --> - File size: 2922 bytes
INFO - 2025-06-26 18:25:20 --> Adding signature to sheet: FAI 05 at D37
INFO - 2025-06-26 18:25:20 --> Signature drawing created:
INFO - 2025-06-26 18:25:20 --> - Path: ./uploads/ttd/temp_685d2e1942052.png
INFO - 2025-06-26 18:25:20 --> - Coordinate: D37
INFO - 2025-06-26 18:25:20 --> - Size: 200x120
INFO - 2025-06-26 18:25:20 --> - File size: 2922 bytes
INFO - 2025-06-26 18:25:20 --> Temporary file deleted due to throwable
ERROR - 2025-06-26 18:25:20 --> Submit signature Throwable: Call to undefined method PhpOffice\PhpSpreadsheet\Writer\Xlsx::setUseBOM()
ERROR - 2025-06-26 18:25:20 --> Throwable trace: #0 /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php(765): Purchase_request_investasi->insert_signature_to_excel()
#1 /home/bahari/Eproc-BTM/system/core/CodeIgniter.php(532): Purchase_request_investasi->submit_tanda_tangan()
#2 /home/bahari/Eproc-BTM/index.php(315): require_once('/home/bahari/Ep...')
#3 {main}
INFO - 2025-06-26 18:25:20 --> Final output sent to browser
DEBUG - 2025-06-26 18:25:20 --> Total execution time: 7.0583
ERROR - 2025-06-26 18:25:23 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:25:23 --> Config Class Initialized
INFO - 2025-06-26 18:25:23 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:25:23 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:25:23 --> Utf8 Class Initialized
INFO - 2025-06-26 18:25:23 --> URI Class Initialized
INFO - 2025-06-26 18:25:23 --> Router Class Initialized
INFO - 2025-06-26 18:25:23 --> Output Class Initialized
INFO - 2025-06-26 18:25:23 --> Security Class Initialized
DEBUG - 2025-06-26 18:25:23 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:25:23 --> Input Class Initialized
INFO - 2025-06-26 18:25:23 --> Language Class Initialized
INFO - 2025-06-26 18:25:23 --> Loader Class Initialized
INFO - 2025-06-26 18:25:23 --> Helper loaded: url_helper
INFO - 2025-06-26 18:25:23 --> Helper loaded: form_helper
INFO - 2025-06-26 18:25:23 --> Helper loaded: file_helper
INFO - 2025-06-26 18:25:23 --> Helper loaded: security_helper
INFO - 2025-06-26 18:25:23 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:25:23 --> Helper loaded: date_helper
INFO - 2025-06-26 18:25:23 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:25:23 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:25:23 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:25:23 --> Helper loaded: log_helper
INFO - 2025-06-26 18:25:23 --> Database Driver Class Initialized
INFO - 2025-06-26 18:25:23 --> Email Class Initialized
DEBUG - 2025-06-26 18:25:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:25:23 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:25:23 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:25:23 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:25:23 --> Cart Class Initialized
INFO - 2025-06-26 18:25:23 --> Upload Class Initialized
INFO - 2025-06-26 18:25:23 --> Model "M_App" initialized
INFO - 2025-06-26 18:25:23 --> Controller Class Initialized
INFO - 2025-06-26 18:25:23 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:25:23 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:25:23 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:25:23 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:25:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:25:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:25:23 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:25:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:25:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:25:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:25:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:25:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:25:23 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:25:23 --> Final output sent to browser
DEBUG - 2025-06-26 18:25:23 --> Total execution time: 0.0681
ERROR - 2025-06-26 18:25:28 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:25:28 --> Config Class Initialized
INFO - 2025-06-26 18:25:28 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:25:28 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:25:28 --> Utf8 Class Initialized
INFO - 2025-06-26 18:25:28 --> URI Class Initialized
INFO - 2025-06-26 18:25:28 --> Router Class Initialized
INFO - 2025-06-26 18:25:28 --> Output Class Initialized
INFO - 2025-06-26 18:25:28 --> Security Class Initialized
DEBUG - 2025-06-26 18:25:28 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:25:28 --> Input Class Initialized
INFO - 2025-06-26 18:25:28 --> Language Class Initialized
INFO - 2025-06-26 18:25:28 --> Loader Class Initialized
INFO - 2025-06-26 18:25:28 --> Helper loaded: url_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: form_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: file_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: security_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: date_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: log_helper
INFO - 2025-06-26 18:25:28 --> Database Driver Class Initialized
INFO - 2025-06-26 18:25:28 --> Email Class Initialized
DEBUG - 2025-06-26 18:25:28 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:25:28 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:25:28 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:25:28 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:25:28 --> Cart Class Initialized
INFO - 2025-06-26 18:25:28 --> Upload Class Initialized
INFO - 2025-06-26 18:25:28 --> Model "M_App" initialized
INFO - 2025-06-26 18:25:28 --> Controller Class Initialized
INFO - 2025-06-26 18:25:28 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:25:28 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:25:28 --> Final output sent to browser
DEBUG - 2025-06-26 18:25:28 --> Total execution time: 0.0232
ERROR - 2025-06-26 18:25:28 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:25:28 --> Config Class Initialized
INFO - 2025-06-26 18:25:28 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:25:28 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:25:28 --> Utf8 Class Initialized
INFO - 2025-06-26 18:25:28 --> URI Class Initialized
INFO - 2025-06-26 18:25:28 --> Router Class Initialized
INFO - 2025-06-26 18:25:28 --> Output Class Initialized
INFO - 2025-06-26 18:25:28 --> Security Class Initialized
DEBUG - 2025-06-26 18:25:28 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:25:28 --> Input Class Initialized
INFO - 2025-06-26 18:25:28 --> Language Class Initialized
INFO - 2025-06-26 18:25:28 --> Loader Class Initialized
INFO - 2025-06-26 18:25:28 --> Helper loaded: url_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: form_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: file_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: security_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: date_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:25:28 --> Helper loaded: log_helper
INFO - 2025-06-26 18:25:28 --> Database Driver Class Initialized
INFO - 2025-06-26 18:25:28 --> Email Class Initialized
DEBUG - 2025-06-26 18:25:28 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:25:28 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:25:28 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:25:28 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:25:28 --> Cart Class Initialized
INFO - 2025-06-26 18:25:28 --> Upload Class Initialized
INFO - 2025-06-26 18:25:28 --> Model "M_App" initialized
INFO - 2025-06-26 18:25:28 --> Controller Class Initialized
INFO - 2025-06-26 18:25:28 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:25:28 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:25:28 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:25:28 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:25:28 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:25:28 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:25:28 --> Final output sent to browser
DEBUG - 2025-06-26 18:25:28 --> Total execution time: 0.0325
ERROR - 2025-06-26 18:25:29 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:25:29 --> Config Class Initialized
INFO - 2025-06-26 18:25:29 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:25:29 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:25:29 --> Utf8 Class Initialized
INFO - 2025-06-26 18:25:29 --> URI Class Initialized
INFO - 2025-06-26 18:25:29 --> Router Class Initialized
INFO - 2025-06-26 18:25:29 --> Output Class Initialized
INFO - 2025-06-26 18:25:29 --> Security Class Initialized
DEBUG - 2025-06-26 18:25:29 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:25:29 --> Input Class Initialized
INFO - 2025-06-26 18:25:29 --> Language Class Initialized
INFO - 2025-06-26 18:25:29 --> Loader Class Initialized
INFO - 2025-06-26 18:25:29 --> Helper loaded: url_helper
INFO - 2025-06-26 18:25:29 --> Helper loaded: form_helper
INFO - 2025-06-26 18:25:29 --> Helper loaded: file_helper
INFO - 2025-06-26 18:25:29 --> Helper loaded: security_helper
INFO - 2025-06-26 18:25:29 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:25:29 --> Helper loaded: date_helper
INFO - 2025-06-26 18:25:29 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:25:29 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:25:29 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:25:29 --> Helper loaded: log_helper
INFO - 2025-06-26 18:25:29 --> Database Driver Class Initialized
INFO - 2025-06-26 18:25:29 --> Email Class Initialized
DEBUG - 2025-06-26 18:25:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:25:29 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:25:29 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:25:29 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:25:29 --> Cart Class Initialized
INFO - 2025-06-26 18:25:29 --> Upload Class Initialized
INFO - 2025-06-26 18:25:29 --> Model "M_App" initialized
INFO - 2025-06-26 18:25:29 --> Controller Class Initialized
INFO - 2025-06-26 18:25:29 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:25:29 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:25:29 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:25:29 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:25:29 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:25:29 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:25:29 --> Final output sent to browser
DEBUG - 2025-06-26 18:25:29 --> Total execution time: 0.0392
ERROR - 2025-06-26 18:25:33 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:25:33 --> Config Class Initialized
INFO - 2025-06-26 18:25:33 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:25:33 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:25:33 --> Utf8 Class Initialized
INFO - 2025-06-26 18:25:33 --> URI Class Initialized
INFO - 2025-06-26 18:25:33 --> Router Class Initialized
INFO - 2025-06-26 18:25:33 --> Output Class Initialized
INFO - 2025-06-26 18:25:33 --> Security Class Initialized
DEBUG - 2025-06-26 18:25:33 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:25:33 --> Input Class Initialized
INFO - 2025-06-26 18:25:33 --> Language Class Initialized
INFO - 2025-06-26 18:25:33 --> Loader Class Initialized
INFO - 2025-06-26 18:25:33 --> Helper loaded: url_helper
INFO - 2025-06-26 18:25:33 --> Helper loaded: form_helper
INFO - 2025-06-26 18:25:33 --> Helper loaded: file_helper
INFO - 2025-06-26 18:25:33 --> Helper loaded: security_helper
INFO - 2025-06-26 18:25:33 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:25:33 --> Helper loaded: date_helper
INFO - 2025-06-26 18:25:33 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:25:33 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:25:33 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:25:33 --> Helper loaded: log_helper
INFO - 2025-06-26 18:25:33 --> Database Driver Class Initialized
INFO - 2025-06-26 18:25:33 --> Email Class Initialized
DEBUG - 2025-06-26 18:25:33 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:25:33 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:25:33 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:25:33 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:25:33 --> Cart Class Initialized
INFO - 2025-06-26 18:25:33 --> Upload Class Initialized
INFO - 2025-06-26 18:25:33 --> Model "M_App" initialized
INFO - 2025-06-26 18:25:33 --> Controller Class Initialized
INFO - 2025-06-26 18:25:33 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:25:33 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:25:33 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:25:33 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:25:33 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:25:33 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:25:33 --> Submit signature started with data: {"id_pengajuan_ttd":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAC79JREFUeF7t3Uuoa1cZB\/B\/26utVtsOfFRHOlDUgTq1guB7phNRfNSRiorDgkUEKzgROhQFdeIbxYnOxFcRxKGPgQUFrQ60PkAr2tpi1bO82d6Qm3tyzkl21pesX6D03nuSvb79+1byP3tnZee6uBEgQIAAgQIC1xWoQQkECBAgQCACySQgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgJpN3PgkSSPJ3nKbjZnKwQIEBhPQCBt3\/MWRjctNvP9JK\/afpO2QIAAgfEEBNJ2PZ\/C6J9JbkzSPI\/Z9D9ruKZ\/u+h+r26z\/b0dbT6a5KEkvz4J+R8k+XiSv23XLo8mQKCywEVfRCrv075qWw6jJy0G3fbFeV+1X2Scfx9Q2E59aP9\/LMmfkvwwyVsvsuMeQ4DAfgQE0sWc14XRtKX2Itj+u\/5imy7\/qNVgmvb3LUm+PmP1tyT5YJJXJHluklsXR6U3rAnKued12+d\/JflNkvcm+e6M+23TBIYRmPuJe4yQp4VR29\/vJXllkn8c+SKHzyW58xpHTZUD+StJXp7k6UmeuFT\/9FzY9ii3Pb6F9p+TfCLJx47xSWCfCMwhIJDOp7opjKat\/T3JzUlGWuTwpiRfXXofrXIona\/rm+\/9oyQvXXof8bRHtLBq8+NbSd68edPuQWAcAYF09l6fNYymLU6ntkY0bqez2qm0dhtx\/5dn1deSvH5xtLzpNG4L8baY4ycngfWys09N9yRwHAKjv1ictYtTuLTVdNMChrM8dtvTP2cZo+p9fprkxULp1PZ8+OTU3gdOTu09bfGe41mej2e5T9U5oS4CpwqY3JsnyPKKrU2\/4a7b2rEvctgkOPn9LMlLNt3Zz\/8v8Ookn0zynCRPWDnS9Lw1UY5SwMS+dlu\/keQNix9\/M8kbLzgDRlnkcBrPFErt80WXLujoYZdXbz68eH+SB4GjExBI61s6naLb1RvzIy5yWJXdtenRPRk37FD75aj9ktR+MWq\/ILkRODoBgXR1S+d64Rx5kcOkvPwZpo+e\/OM9R\/eMmm+HzJ\/5bG25iIBAutKI5RfLXR0ZrbZ55EUOk0ULoY8s\/jKXc5Gn187KaJdPau8lnXdRzc4KsCEC+xAQSJeV23sbbcHCPl4gR1\/ksHq0tA\/zfTyX5hqjLQNvH+B9YHGFirnGsV0C3QUE0pUWtFCaPjszZ2Mscrj6qFQorZ9x02ff2vX42sV73QgctYBA6tNeixyE0mkz7\/2Lyw61+7TPKbXl324Ejl5AIPVrsTepr9h7b+2KRbsG4pMXV2yYvmer3yw1MoE9CgikPWKvGcoL8WUUDpcd\/pLkNp816vukNHo\/AYHUz34a2SIHgdS+p+mLiwnxjiTtiuRuBIYTEEj9W26Rw9iB9MfFV2G0b8dtR0duBIYVEEg1Wj\/6IodRT9l9KcnbFt9o+4waU1EVBPoJCKR+9qsjj7zIYcRAmsLoy0neXmcaqoRAPwGB1M9+3cgjvjA3h9H2+\/4kL0hSOYzatfNaULYvHrx9qUdnfcb8dcMd2wd9T7vdt\/JDl5k6q\/wB308g1WveaIsc5rp2YL3OJvcmec+isF8tXuz3WWf74sTV2\/TLQPv39sHw1deE9vP2ofF2xYh1j79W\/QJpn509krEEUr1GjrTIoX3g8317umRTz05\/6OQ6dHcvCvj0yVeY39WpmNMCpX3+6cGTq4n\/eHHk5orinZo08rACqWb3R1nkMMqpuna66XVJ7qg53VRFoIaAQKrRh3VVHPsih2n\/PpWkXSrHjQCBwQUEUu0JcKxHECO9b1R7hqmOQCEBgVSoGdco5dgWOQij+nNOhQS6CAikLuznGvRYFjm0N9Snr\/fwdRPnmgLuTGAMAYF0GH1uL+DtyGIf39c0h4ijojlUbZPAkQkIpMNoaAukQ\/z66uWvhW+fZbl0GNyqJECgh4BA6qF+\/jFbIP0+ybPP\/9Buj3BU1I3ewAQOU0AgHUbfWiB9J8lrD6Pc\/51ebHPLe0UH0jBlEqggIJAqdGFzDe2F\/Z1JvrD5rt3vIYy6t0ABBA5TQCDV79udST6\/5hpj1Spffr\/IkVG17qiHwAEICKT6Tfp2ktcUDiRBVH8OqZDAQQgIpPpt+l2SZxUMJEFUf+6okMBBCQik+u16JMlNhQJJENWfMyokcJACAql+26pcZFUQ1Z8rKiRw0AICqX772gKBh5Pc3KnU9oHW6xdjW6zQqQmGJTCCgECq3eX2rZu3djpd59pzteeG6ggcnYBAqt3SdkTyUJLb9ljmZ5K8a2m8zyZ59x7HNxQBAoMKCKS6je9xdOTac3Xng8oIHL2AQKrb4n0eHS0H0SFfVbxuN1VGgMBGAYG0kajLHfZ1dNSuIH6jBQtdemxQAgRWBARSzSmxj6Oj5aMi86DmPFAVgaEEvBDVa\/e0zHqu3iwv43Z6rl7\/VURgWIG5XvSGBd3Bjrejo7m+zK5tu918nmgHjbIJAgR2KyCQduu57dYeTPLMGT53tHx67tHFpYi2rdXjCRAgsFMBgbRTzq031o5c\/pDk9q23dPUGWihNV1yYYfM2SYAAge0EBNJ2frt89FxHR7us0bYIECAwm4BAmo323Bue8+jo3MV4AAECBPYtIJD2Lb5+vOm6cfpRox+qIECgg4AXwA7oK0M+L8kvkjy29CHV\/lWpgAABAnsWEEh7Bl8zXDs6ardL\/UtRAQECBPoJCKR+9m3knyd5YZLnJ\/ll31KMToAAgb4CAqmf\/3Sq7v4kL+pXhpEJECBQQ0Ag9euDU3X97I1MgEBBAYHUpylO1fVxNyoBAoUFBFKf5rSvl3hqkhv6DG9UAgQI1BMQSH160gLpliS\/TfLAUgn3Lf35nj6lGZUAAQJ9BARSH\/c26hREAqlfD4xMgEAhAYFUqBlKIUCAwMgCAmnk7tt3AgQIFBIQSIWaoRQCBAiMLCCQRu6+fSdAgEAhAYFUqBlKIUCAwMgCAmnk7tt3AgQIFBIQSIWaoRQCBAiMLCCQRu6+fSdAgEAhAYFUqBlKIUCAwMgCAmnk7tt3AgQIFBIQSIWaoRQCBAiMLCCQRu6+fSdAgEAhAYFUqBlKIUCAwMgCAmnk7tt3AgQIFBIQSIWaoRQCBAiMLCCQRu6+fSdAgEAhAYFUqBlKIUCAwMgCAmnk7tt3AgQIFBIQSIWaoRQCBAiMLCCQRu6+fSdAgEAhAYFUqBlKIUCAwMgCAmnk7tt3AgQIFBIQSIWaoRQCBAiMLCCQRu6+fSdAgEAhAYFUqBlKIUCAwMgCAmnk7tt3AgQIFBIQSIWaoRQCBAiMLCCQRu6+fSdAgEAhgf8CnWIwpiHjWPkAAAAASUVORK5CYII="}
INFO - 2025-06-26 18:25:33 --> PhpSpreadsheet autoload found at: /home/bahari/Eproc-BTM/application/third_party/vendor/autoload.php
INFO - 2025-06-26 18:25:33 --> Canvas signature saved temporarily: temp_685d2e2db3f20.png
INFO - 2025-06-26 18:25:33 --> Signature by: vp_finance
INFO - 2025-06-26 18:25:33 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 18:25:33 --> Memory limit increased from 256M to 1024M
INFO - 2025-06-26 18:25:33 --> Starting Excel load with memory limit: 2048M
INFO - 2025-06-26 18:25:33 --> PhpSpreadsheet cache optimization applied
INFO - 2025-06-26 18:25:33 --> Loading Excel with optimized settings
INFO - 2025-06-26 18:25:37 --> Adding signature to sheet: FAI 01 at G54
INFO - 2025-06-26 18:25:37 --> Signature drawing created:
INFO - 2025-06-26 18:25:37 --> - Path: ./uploads/ttd/temp_685d2e2db3f20.png
INFO - 2025-06-26 18:25:37 --> - Coordinate: G54
INFO - 2025-06-26 18:25:37 --> - Size: 200x120
INFO - 2025-06-26 18:25:37 --> - File size: 3077 bytes
INFO - 2025-06-26 18:25:37 --> Adding signature to sheet: FAI 02 at I44
INFO - 2025-06-26 18:25:37 --> Signature drawing created:
INFO - 2025-06-26 18:25:37 --> - Path: ./uploads/ttd/temp_685d2e2db3f20.png
INFO - 2025-06-26 18:25:37 --> - Coordinate: I44
INFO - 2025-06-26 18:25:37 --> - Size: 200x120
INFO - 2025-06-26 18:25:37 --> - File size: 3077 bytes
INFO - 2025-06-26 18:25:37 --> Adding signature to sheet: FAI 05 at D37
INFO - 2025-06-26 18:25:37 --> Signature drawing created:
INFO - 2025-06-26 18:25:37 --> - Path: ./uploads/ttd/temp_685d2e2db3f20.png
INFO - 2025-06-26 18:25:37 --> - Coordinate: D37
INFO - 2025-06-26 18:25:37 --> - Size: 200x120
INFO - 2025-06-26 18:25:37 --> - File size: 3077 bytes
INFO - 2025-06-26 18:25:37 --> Temporary file deleted due to throwable
ERROR - 2025-06-26 18:25:37 --> Submit signature Throwable: Call to undefined method PhpOffice\PhpSpreadsheet\Writer\Xlsx::setUseBOM()
ERROR - 2025-06-26 18:25:37 --> Throwable trace: #0 /home/bahari/Eproc-BTM/application/controllers/Purchase_request_investasi.php(765): Purchase_request_investasi->insert_signature_to_excel()
#1 /home/bahari/Eproc-BTM/system/core/CodeIgniter.php(532): Purchase_request_investasi->submit_tanda_tangan()
#2 /home/bahari/Eproc-BTM/index.php(315): require_once('/home/bahari/Ep...')
#3 {main}
INFO - 2025-06-26 18:25:37 --> Final output sent to browser
DEBUG - 2025-06-26 18:25:37 --> Total execution time: 4.0653
ERROR - 2025-06-26 18:30:44 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:30:44 --> Config Class Initialized
INFO - 2025-06-26 18:30:44 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:30:44 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:30:44 --> Utf8 Class Initialized
INFO - 2025-06-26 18:30:44 --> URI Class Initialized
INFO - 2025-06-26 18:30:44 --> Router Class Initialized
INFO - 2025-06-26 18:30:44 --> Output Class Initialized
INFO - 2025-06-26 18:30:44 --> Security Class Initialized
DEBUG - 2025-06-26 18:30:44 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:30:44 --> Input Class Initialized
INFO - 2025-06-26 18:30:44 --> Language Class Initialized
INFO - 2025-06-26 18:30:44 --> Loader Class Initialized
INFO - 2025-06-26 18:30:44 --> Helper loaded: url_helper
INFO - 2025-06-26 18:30:44 --> Helper loaded: form_helper
INFO - 2025-06-26 18:30:44 --> Helper loaded: file_helper
INFO - 2025-06-26 18:30:44 --> Helper loaded: security_helper
INFO - 2025-06-26 18:30:44 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:30:44 --> Helper loaded: date_helper
INFO - 2025-06-26 18:30:44 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:30:44 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:30:44 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:30:44 --> Helper loaded: log_helper
INFO - 2025-06-26 18:30:44 --> Database Driver Class Initialized
INFO - 2025-06-26 18:30:44 --> Email Class Initialized
DEBUG - 2025-06-26 18:30:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:30:44 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:30:44 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:30:44 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:30:44 --> Cart Class Initialized
INFO - 2025-06-26 18:30:44 --> Upload Class Initialized
INFO - 2025-06-26 18:30:44 --> Model "M_App" initialized
INFO - 2025-06-26 18:30:44 --> Controller Class Initialized
INFO - 2025-06-26 18:30:44 --> Model "M_pengajuan_pembelian_non_investasi" initialized
DEBUG - 2025-06-26 18:30:44 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:30:44 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_investasi.php
INFO - 2025-06-26 18:30:44 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_non_investasi.php
INFO - 2025-06-26 18:30:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_non_investasi.php
INFO - 2025-06-26 18:30:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/detail_investasi.php
INFO - 2025-06-26 18:30:44 --> File loaded: /home/bahari/Eproc-BTM/application/views//pengaju/purchase_request/form_keekonomian.php
INFO - 2025-06-26 18:30:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/footer.php
INFO - 2025-06-26 18:30:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_investasi.php
INFO - 2025-06-26 18:30:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/pengaju/purchase_request/list_non_investasi.php
INFO - 2025-06-26 18:30:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/header.php
INFO - 2025-06-26 18:30:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/includes/sidebar.php
INFO - 2025-06-26 18:30:44 --> File loaded: /home/bahari/Eproc-BTM/application/views/templates/master.php
INFO - 2025-06-26 18:30:44 --> Final output sent to browser
DEBUG - 2025-06-26 18:30:44 --> Total execution time: 0.0714
ERROR - 2025-06-26 18:30:49 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:30:49 --> Config Class Initialized
INFO - 2025-06-26 18:30:49 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:30:49 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:30:49 --> Utf8 Class Initialized
INFO - 2025-06-26 18:30:49 --> URI Class Initialized
INFO - 2025-06-26 18:30:49 --> Router Class Initialized
INFO - 2025-06-26 18:30:49 --> Output Class Initialized
INFO - 2025-06-26 18:30:49 --> Security Class Initialized
DEBUG - 2025-06-26 18:30:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:30:49 --> Input Class Initialized
INFO - 2025-06-26 18:30:49 --> Language Class Initialized
INFO - 2025-06-26 18:30:49 --> Loader Class Initialized
INFO - 2025-06-26 18:30:49 --> Helper loaded: url_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: form_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: file_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: security_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: date_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: log_helper
INFO - 2025-06-26 18:30:49 --> Database Driver Class Initialized
INFO - 2025-06-26 18:30:49 --> Email Class Initialized
DEBUG - 2025-06-26 18:30:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:30:49 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:30:49 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:30:49 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:30:49 --> Cart Class Initialized
INFO - 2025-06-26 18:30:49 --> Upload Class Initialized
INFO - 2025-06-26 18:30:49 --> Model "M_App" initialized
INFO - 2025-06-26 18:30:49 --> Controller Class Initialized
INFO - 2025-06-26 18:30:49 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:30:49 --> Model "M_klasifikasi" initialized
INFO - 2025-06-26 18:30:49 --> Final output sent to browser
DEBUG - 2025-06-26 18:30:49 --> Total execution time: 0.0377
ERROR - 2025-06-26 18:30:49 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:30:49 --> Config Class Initialized
INFO - 2025-06-26 18:30:49 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:30:49 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:30:49 --> Utf8 Class Initialized
INFO - 2025-06-26 18:30:49 --> URI Class Initialized
INFO - 2025-06-26 18:30:49 --> Router Class Initialized
INFO - 2025-06-26 18:30:49 --> Output Class Initialized
INFO - 2025-06-26 18:30:49 --> Security Class Initialized
DEBUG - 2025-06-26 18:30:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:30:49 --> Input Class Initialized
INFO - 2025-06-26 18:30:49 --> Language Class Initialized
INFO - 2025-06-26 18:30:49 --> Loader Class Initialized
INFO - 2025-06-26 18:30:49 --> Helper loaded: url_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: form_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: file_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: security_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: date_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: log_helper
INFO - 2025-06-26 18:30:49 --> Database Driver Class Initialized
INFO - 2025-06-26 18:30:49 --> Email Class Initialized
DEBUG - 2025-06-26 18:30:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:30:49 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:30:49 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:30:49 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:30:49 --> Cart Class Initialized
INFO - 2025-06-26 18:30:49 --> Upload Class Initialized
INFO - 2025-06-26 18:30:49 --> Model "M_App" initialized
INFO - 2025-06-26 18:30:49 --> Controller Class Initialized
INFO - 2025-06-26 18:30:49 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:30:49 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:30:49 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:30:49 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:30:49 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:30:49 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:30:49 --> Final output sent to browser
DEBUG - 2025-06-26 18:30:49 --> Total execution time: 0.0492
ERROR - 2025-06-26 18:30:49 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:30:49 --> Config Class Initialized
INFO - 2025-06-26 18:30:49 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:30:49 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:30:49 --> Utf8 Class Initialized
INFO - 2025-06-26 18:30:49 --> URI Class Initialized
INFO - 2025-06-26 18:30:49 --> Router Class Initialized
INFO - 2025-06-26 18:30:49 --> Output Class Initialized
INFO - 2025-06-26 18:30:49 --> Security Class Initialized
DEBUG - 2025-06-26 18:30:49 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:30:49 --> Input Class Initialized
INFO - 2025-06-26 18:30:49 --> Language Class Initialized
INFO - 2025-06-26 18:30:49 --> Loader Class Initialized
INFO - 2025-06-26 18:30:49 --> Helper loaded: url_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: form_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: file_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: security_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: date_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:30:49 --> Helper loaded: log_helper
INFO - 2025-06-26 18:30:49 --> Database Driver Class Initialized
INFO - 2025-06-26 18:30:49 --> Email Class Initialized
DEBUG - 2025-06-26 18:30:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:30:49 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:30:49 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:30:49 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:30:49 --> Cart Class Initialized
INFO - 2025-06-26 18:30:49 --> Upload Class Initialized
INFO - 2025-06-26 18:30:49 --> Model "M_App" initialized
INFO - 2025-06-26 18:30:49 --> Controller Class Initialized
INFO - 2025-06-26 18:30:49 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:30:49 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:30:49 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:30:49 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:30:49 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:30:49 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:30:49 --> Final output sent to browser
DEBUG - 2025-06-26 18:30:49 --> Total execution time: 0.0479
ERROR - 2025-06-26 18:31:19 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:31:19 --> Config Class Initialized
INFO - 2025-06-26 18:31:19 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:31:19 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:31:19 --> Utf8 Class Initialized
INFO - 2025-06-26 18:31:19 --> URI Class Initialized
INFO - 2025-06-26 18:31:19 --> Router Class Initialized
INFO - 2025-06-26 18:31:19 --> Output Class Initialized
INFO - 2025-06-26 18:31:19 --> Security Class Initialized
DEBUG - 2025-06-26 18:31:19 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:31:19 --> Input Class Initialized
INFO - 2025-06-26 18:31:19 --> Language Class Initialized
INFO - 2025-06-26 18:31:19 --> Loader Class Initialized
INFO - 2025-06-26 18:31:19 --> Helper loaded: url_helper
INFO - 2025-06-26 18:31:19 --> Helper loaded: form_helper
INFO - 2025-06-26 18:31:19 --> Helper loaded: file_helper
INFO - 2025-06-26 18:31:19 --> Helper loaded: security_helper
INFO - 2025-06-26 18:31:19 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:31:19 --> Helper loaded: date_helper
INFO - 2025-06-26 18:31:19 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:31:19 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:31:19 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:31:19 --> Helper loaded: log_helper
INFO - 2025-06-26 18:31:19 --> Database Driver Class Initialized
INFO - 2025-06-26 18:31:19 --> Email Class Initialized
DEBUG - 2025-06-26 18:31:19 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:31:19 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:31:19 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:31:19 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:31:19 --> Cart Class Initialized
INFO - 2025-06-26 18:31:19 --> Upload Class Initialized
INFO - 2025-06-26 18:31:19 --> Model "M_App" initialized
INFO - 2025-06-26 18:31:19 --> Controller Class Initialized
INFO - 2025-06-26 18:31:19 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:31:19 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:31:19 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:31:19 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:31:19 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:31:19 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:31:19 --> Submit signature started with data: {"id_pengajuan_ttd":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","signature_type":"vp_finance","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAADKVJREFUeF7t3WmobWUZB\/C\/laZWalnRQANlBUGhYEFlHwoaEQKL9CaEVF8aiAqavogJ0YhFNHypkMA0aCCIBgL7kBVkoRQESQXRRDR5bdCyab+5NqyO595zzj17eNZ6f\/tLkHuv9by\/5933f9baa73rpHgRIECAAIECAicVqEEJBAgQIEAgAskkIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbFEGAAAECAskcIECAAIESAgKpRBsUQYAAAQICyRwgQIAAgRICAqlEGxRBgAABAgLJHCBAgACBEgICqUQbui7iHkmOJLmmawWDJ0AgAskk2JbAM5O8bAijG5K8I8mN2yrGfgkQ2L6AQNp+D3qq4FGjEGrjvjbJp5P8vCcEYyVAYHcBgWRmrFPg9CSXJLk4yZ1JLhiF0DfXuWPbJkBgegICaXo9q1zxKUna6bczkjwiSQukvyX5xfAb0TuT\/LvyANRGgMD2BATS9uzntOerklyW5P5J\/rE4LXdLkg8kuW4IpDmN1VgIEFiTgEBaE2wHm70oybuTnDOM9SdJ3pbk8x2M3RAJEFiDgEBaA+rMN\/nLJA9K0k7P\/SnJ1UneNPMxGx4BAhsQEEgbQJ7JLj6V5NIk7b6ho0kePJyem8nwDIMAgW0LCKRtd6D+\/l+d5IPDEVG7OOGR9UtWIQECUxQQSFPs2mZqfniSHw1XzN2W5IlJfrWZXdsLAQI9CgikHru+95jbjartSKhdMfeGJB\/b+yPeQYAAgcMJCKTD+c3p0w9M0i5YuPdwr1BbW+7lcxqgsRAgUFtAINXuzyaq+16S84aLFf4zXDl39iZ2bB8ECBAYCwikPudDWz\/uxcOFCk2g\/Ub09sWVcx\/tk8OoCRCoICCQKnRhMzW8ZriR9X7D7trvQ58bFjvdTAX19tKWMWqXsXsRIFBAQCAVaMIaS3h9kvcnudfi8Q6t1+0f4JuSnL\/GfU5l082imXxi8dvZq6ZStDoJzFlAIM2vu19K8twkJ4+G1hY4bY9++P38hnuoEbXfzNrL9+BQjD5MYDUCvoircdz2Vn66WMLn0aPTT+2v\/58tVth+3LYLK77\/jy9WIn9lkhZMTt0Vb5by5i8gkKbb4\/Z8oXYqbvlqvwl9PcmF0x3SVip36m4r7HZK4O4CAmlas+JdSd6c5J5D2e0f0zcm+dC0hlGuWqfuyrVEQT0KCKRpdL092uGxo1JvTPLUaZQ+iSqduptEmxQ5dwGBVLfDbcWEWxeXap86lPjPJEeSfLZuyZOubHnq7i9JlpfGT3pAMyz+oYsxXZHkN8P\/znCIfQ9JINXr\/xcWl2a\/aHTl12+TPKRembOsaBlKvhfbbW+7NaE9fXj5us+wruLDkvw6ybcWC\/++dLsl2vs6BHzx1qF6YttswdOeMdRe7TeN9uTVl5zYpnzqEAJ+TzoE3iE++pgkNyRpR0GtB7cn+d1oe18bHR0dYjc+WllAIG23Oy1wrh1dLXfH4tlDZy2W8fn7dsvqeu9\/XtxMfF+Xgm9sDrSnDV+ZpB0FtdPS7Q+xize2dzsqJSCQttOO7yZ5ymjX7T6ic7ZTir3uIuDU3fqnxWeSXDT8MfbXxSoily+evXXV+ndrD5UFBNLmunPz4q+\/J49+G\/rX4q\/C9w2Lmm6uCnvaj0A7dfSM4beKC\/bzAe\/Zt0ALn9OG70G7OKH5tpu4vQhYMmVNc6CtnP2W4fTbzl20G1pPWdN+bXZ1Au13DCs4rMazXR3aLq0\/fdicKxlX4zq7rThCWk1L2z1Ctxxj+Zl26fZ7Fw++aze1ek1HwGm7w\/fqi8PKIW1ZpubZ1llsV5B6EdhVQCAdbmK0sDlztIn2F\/UPkpx7uM36dAEBp+1OrAnPWdy0\/eXRhTptYd+2mnq7eMeLwHEFBNLBJ8iPkzx+RwhdneQVB9+UTxQXcNpufw1qIdQuUhjfO9Qu216eotvfVryrewGBtL8p8Mkkl+14TEE7RfeE\/X3cuyYq4LTdsRu3Wwi1MwbthtW2yK8XgQMLCKTjky3\/QVq+6+gxLlQ4MLwPTEJAIN29Te0eufFFOUJoElN5GkUKpN37NP5tqJ22ac8VavcKefUl8IfFSuoP8AC\/\/zW9\/QZ0ydD+9p14niOhvr4MmxitQPp\/5XZBwpNGXzoPbdvELKy9j\/aPb+9Hxm0FhfbIk3bv3PgZXLU7p7rJCQiku1r24cW6Wa8VRJObv5souOcLG5ZHiM35umG1+U2Y20enAgLprvsjlg4fSfK6TueCYe8u0GMgjU\/P\/THJ2SYHgU0I9BxI4yD64bCszybM7WNaAr2t\/u303LTm56yq7S2Q2p3iLxwdEfX+28CsJvOaBtNLII3\/QHN6bk2TyWaPL9BDILV1s9rS9uOXNcp8M\/YrMPdAelqSb\/v9dL\/TwfvWKTDHQHrrsG7czrG1VYbbc268CBxEYM6BdNvoce3nJ\/n+QWC8l8CqBeYQSMt\/MHbatP+\/ral14arRbK8rgTkG0vioqD2Q8IyuOmqwZQXmFkjtH4\/26If3lBVX2NQE5hZIjoqmNgM7qncOgdRRuwx1CwJzCSRHRVuYPHZ5MAGBdDAv7+5PYA6B5Kiov3k7yRELpEm2TdEbFJjyAquOijY4Uezq8AIC6fCGtjBvga8keX6SryZ5wYSGOj4qevpiMdTvTKh2pXYqIJA6bbxhH0hgSssHOSo6UGu9uZKAQKrUDbVUFZjK70jj1RYcFVWdTeo6poBAMjkI7C1QPZCuT\/KsYRhWIdm7n95RVEAgFW2MskoJVA6k5VGRICo1ZRRzIgIC6UTUfKY3gYqBND49940kz+6tKcY7PwGBNL+eGtHqBaoF0u1JTk3iqGj1vbbFLQoIpC3i2\/VkBCoF0jKM7lgskXXaZAQVSmAfAgJpH0je0r1AlUBanqYTRt1PyXkCCKR59tWoVitQIZBcvLDantpaQQGBVLApSionsO1AWu7\/5iTnldNREIEVCQikFUHazKwFthVINyU5d5D1XZ31FDO4JmCSmwcE9hbYxumybexzbwnvILBGAYG0RlybnpXA+L6fNrB1XHJ9TZIjoz8U17GPWTXFYOYlIJDm1U+jWa\/AzlBaVTDdmuTMUelHk5y13qHYOoF6AgKpXk9UNB2BcUC1o5k7h0dUtLXl9npdvnjDFTuOhq5NculeH\/TfCcxVQCDNtbPGtUmB3Y6c9rt\/p+X2K+V9sxcQSLNvsQFuWKCtKdce6nfycS4aaiHUjo6u3HBtdkegtIBAKt0exREgQKAfAYHUT6+NlAABAqUFBFLp9iiOAAEC\/QgIpH56baQECBAoLSCQSrdHcQQIEOhHQCD102sjJUCAQGkBgVS6PYojQIBAPwICqZ9eGykBAgRKCwik0u1RHAECBPoREEj99NpICRAgUFpAIJVuj+IIECDQj4BA6qfXRkqAAIHSAgKpdHsUR4AAgX4EBFI\/vTZSAgQIlBYQSKXbozgCBAj0IyCQ+um1kRIgQKC0gEAq3R7FESBAoB8BgdRPr42UAAECpQUEUun2KI4AAQL9CAikfnptpAQIECgtIJBKt0dxBAgQ6EdAIPXTayMlQIBAaQGBVLo9iiNAgEA\/AgKpn14bKQECBEoLCKTS7VEcAQIE+hEQSP302kgJECBQWkAglW6P4ggQINCPgEDqp9dGSoAAgdICAql0exRHgACBfgQEUj+9NlICBAiUFhBIpdujOAIECPQjIJD66bWREiBAoLSAQCrdHsURIECgHwGB1E+vjZQAAQKlBQRS6fYojgABAv0ICKR+em2kBAgQKC0gkEq3R3EECBDoR0Ag9dNrIyVAgEBpAYFUuj2KI0CAQD8CAqmfXhspAQIESgsIpNLtURwBAgT6ERBI\/fTaSAkQIFBaQCCVbo\/iCBAg0I+AQOqn10ZKgACB0gICqXR7FEeAAIF+BARSP702UgIECJQWEEil26M4AgQI9CMgkPrptZESIECgtIBAKt0exREgQKAfAYHUT6+NlAABAqUFBFLp9iiOAAEC\/QgIpH56baQECBAoLSCQSrdHcQQIEOhHQCD102sjJUCAQGmB\/wKZ0SOmYvUo0AAAAABJRU5ErkJggg=="}
INFO - 2025-06-26 18:31:19 --> PhpSpreadsheet autoload found at: /home/bahari/Eproc-BTM/application/third_party/vendor/autoload.php
INFO - 2025-06-26 18:31:19 --> Canvas signature saved temporarily: temp_685d2f87330a8.png
INFO - 2025-06-26 18:31:19 --> Signature by: vp_finance
INFO - 2025-06-26 18:31:19 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 18:31:19 --> Starting Excel processing for: vp_finance
INFO - 2025-06-26 18:31:19 --> Backup created: fsnbd_20250626_180956.xlsx.bak.1750937479
INFO - 2025-06-26 18:31:19 --> Loading Excel file...
INFO - 2025-06-26 18:31:28 --> Sheet found: FAI 01
INFO - 2025-06-26 18:31:28 --> Sheet found: FAI 02
INFO - 2025-06-26 18:31:28 --> Sheet found: FAI 03
INFO - 2025-06-26 18:31:28 --> Sheet found: FAI 04
INFO - 2025-06-26 18:31:28 --> Sheet found: FAI 05
INFO - 2025-06-26 18:31:28 --> Adding signature to FAI 01 at G54
INFO - 2025-06-26 18:31:28 --> Signature added successfully
INFO - 2025-06-26 18:31:28 --> Adding signature to FAI 02 at I44
INFO - 2025-06-26 18:31:28 --> Signature added successfully
INFO - 2025-06-26 18:31:28 --> Adding signature to FAI 05 at D37
INFO - 2025-06-26 18:31:28 --> Signature added successfully
INFO - 2025-06-26 18:31:28 --> Saving Excel file...
INFO - 2025-06-26 18:31:33 --> Excel saved successfully
INFO - 2025-06-26 18:31:33 --> Total signatures added: 3
INFO - 2025-06-26 18:31:33 --> Excel signature processed successfully, proceeding to database
INFO - 2025-06-26 18:31:33 --> File renamed from temp_685d2f87330a8.png to ttd_canvas_20250626_183133_685d2f95c28eb.png
INFO - 2025-06-26 18:31:33 --> Inserting signature to database
INFO - 2025-06-26 18:31:33 --> Signature saved to database successfully
INFO - 2025-06-26 18:31:33 --> Final output sent to browser
DEBUG - 2025-06-26 18:31:33 --> Total execution time: 14.6375
ERROR - 2025-06-26 18:31:41 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:31:41 --> Config Class Initialized
INFO - 2025-06-26 18:31:41 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:31:41 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:31:41 --> Utf8 Class Initialized
INFO - 2025-06-26 18:31:41 --> URI Class Initialized
INFO - 2025-06-26 18:31:41 --> Router Class Initialized
INFO - 2025-06-26 18:31:41 --> Output Class Initialized
INFO - 2025-06-26 18:31:41 --> Security Class Initialized
DEBUG - 2025-06-26 18:31:41 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:31:41 --> Input Class Initialized
INFO - 2025-06-26 18:31:41 --> Language Class Initialized
INFO - 2025-06-26 18:31:41 --> Loader Class Initialized
INFO - 2025-06-26 18:31:41 --> Helper loaded: url_helper
INFO - 2025-06-26 18:31:41 --> Helper loaded: form_helper
INFO - 2025-06-26 18:31:41 --> Helper loaded: file_helper
INFO - 2025-06-26 18:31:41 --> Helper loaded: security_helper
INFO - 2025-06-26 18:31:41 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:31:41 --> Helper loaded: date_helper
INFO - 2025-06-26 18:31:41 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:31:41 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:31:41 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:31:41 --> Helper loaded: log_helper
INFO - 2025-06-26 18:31:41 --> Database Driver Class Initialized
INFO - 2025-06-26 18:31:41 --> Email Class Initialized
DEBUG - 2025-06-26 18:31:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:31:41 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:31:41 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:31:41 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:31:41 --> Cart Class Initialized
INFO - 2025-06-26 18:31:41 --> Upload Class Initialized
INFO - 2025-06-26 18:31:41 --> Model "M_App" initialized
INFO - 2025-06-26 18:31:41 --> Controller Class Initialized
INFO - 2025-06-26 18:31:41 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:31:41 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:31:41 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:31:41 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:31:41 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:31:41 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:31:35 --> Final output sent to browser
DEBUG - 2025-06-26 18:31:35 --> Total execution time: -5.7759
ERROR - 2025-06-26 18:31:42 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:31:42 --> Config Class Initialized
INFO - 2025-06-26 18:31:42 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:31:42 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:31:42 --> Utf8 Class Initialized
INFO - 2025-06-26 18:31:42 --> URI Class Initialized
INFO - 2025-06-26 18:31:42 --> Router Class Initialized
INFO - 2025-06-26 18:31:42 --> Output Class Initialized
INFO - 2025-06-26 18:31:42 --> Security Class Initialized
DEBUG - 2025-06-26 18:31:42 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:31:42 --> Input Class Initialized
INFO - 2025-06-26 18:31:42 --> Language Class Initialized
INFO - 2025-06-26 18:31:42 --> Loader Class Initialized
INFO - 2025-06-26 18:31:42 --> Helper loaded: url_helper
INFO - 2025-06-26 18:31:42 --> Helper loaded: form_helper
INFO - 2025-06-26 18:31:42 --> Helper loaded: file_helper
INFO - 2025-06-26 18:31:42 --> Helper loaded: security_helper
INFO - 2025-06-26 18:31:42 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:31:42 --> Helper loaded: date_helper
INFO - 2025-06-26 18:31:42 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:31:42 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:31:42 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:31:42 --> Helper loaded: log_helper
INFO - 2025-06-26 18:31:42 --> Database Driver Class Initialized
INFO - 2025-06-26 18:31:42 --> Email Class Initialized
DEBUG - 2025-06-26 18:31:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:31:42 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:31:42 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:31:42 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:31:42 --> Cart Class Initialized
INFO - 2025-06-26 18:31:42 --> Upload Class Initialized
INFO - 2025-06-26 18:31:42 --> Model "M_App" initialized
INFO - 2025-06-26 18:31:42 --> Controller Class Initialized
INFO - 2025-06-26 18:31:42 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:31:42 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:31:42 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:31:42 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:31:42 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:31:42 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:31:42 --> Final output sent to browser
DEBUG - 2025-06-26 18:31:42 --> Total execution time: 0.0211
ERROR - 2025-06-26 18:32:41 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:32:41 --> Config Class Initialized
INFO - 2025-06-26 18:32:41 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:32:41 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:32:41 --> Utf8 Class Initialized
INFO - 2025-06-26 18:32:41 --> URI Class Initialized
INFO - 2025-06-26 18:32:41 --> Router Class Initialized
INFO - 2025-06-26 18:32:41 --> Output Class Initialized
INFO - 2025-06-26 18:32:41 --> Security Class Initialized
DEBUG - 2025-06-26 18:32:41 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:32:41 --> Input Class Initialized
INFO - 2025-06-26 18:32:41 --> Language Class Initialized
INFO - 2025-06-26 18:32:41 --> Loader Class Initialized
INFO - 2025-06-26 18:32:41 --> Helper loaded: url_helper
INFO - 2025-06-26 18:32:41 --> Helper loaded: form_helper
INFO - 2025-06-26 18:32:41 --> Helper loaded: file_helper
INFO - 2025-06-26 18:32:41 --> Helper loaded: security_helper
INFO - 2025-06-26 18:32:41 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:32:41 --> Helper loaded: date_helper
INFO - 2025-06-26 18:32:41 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:32:41 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:32:41 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:32:41 --> Helper loaded: log_helper
INFO - 2025-06-26 18:32:41 --> Database Driver Class Initialized
INFO - 2025-06-26 18:32:41 --> Email Class Initialized
DEBUG - 2025-06-26 18:32:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:32:41 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:32:41 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:32:41 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:32:41 --> Cart Class Initialized
INFO - 2025-06-26 18:32:41 --> Upload Class Initialized
INFO - 2025-06-26 18:32:41 --> Model "M_App" initialized
INFO - 2025-06-26 18:32:41 --> Controller Class Initialized
INFO - 2025-06-26 18:32:41 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:32:41 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:32:41 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:32:41 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:32:41 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:32:41 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:32:41 --> Submit signature started with data: {"id_pengajuan_ttd":"UjlIaDcxb001U0lYdFdkNitZWEZidz09","signature_type":"vp_business_development_marketing","ttd_canvas":"data:image\/png;base64,iVBORw0KGgoAAAANSUhEUgAAAaQAAACWCAYAAACRifwnAAAAAXNSR0IArs4c6QAAEUVJREFUeF7tnWmoblUZx\/\/OWk63HNKIIG5hpY1gpaYZDn3QolJEISoT7UMZmYRWH4RCC6TIBtDMjCgJNSiFSgPTrhaImEMmdckGnNLyOpRDNuxH9473bs8573733mvt51nvb0Mk9+y11rN+\/3XW\/6xhr7WFeEol8B9JW0i6QNIpC1byu5JOkLRB0lsXTMvrEIAABHoRsA6LpywC50s6WdJ\/JW05oGobJe0g6cUD8iApBCAAgc4EMKTOqEK8+LSkrSQ9KWn7gRHvVRnbPdUIa+9qhHXvwLxIDgEIQGAuAQxpLqIwL3xW0mck\/VvS1iNFfbekKyR9eKT8yAYCEIDAqgQwpHIah03RDZ2ma9Ow6b+jmLYrp5FQEwh4JoAheVane2w2KrL1orH1ZNquuwa8CQEIDCQwdgc2MByS9yBwv6Q9qjWjz1drR2f2SD8viU3b2W674+a9yM8hAAEIDCGAIQ2hN33acySdIemB2pRSRPR1SeskHZ8ic\/KEAAQg0BDAkGK3hRTrRm0itu37VkkvjI2qU\/TG8ylJ23V6m5cgAIFRCWBIo+LMmlmqdaOVKnGjpE9Iui5rDfMXZoZkD6aUnz0lQmD0RXCQ5iHQnMKQat2oXYvP1f9g28o9POdKeqwVyFkjBWbfcG2bYMfiSOGRDQTKJcAIKZ62b5F0Q+YO82BJZgL7T4zLYrBTKOyxUdsvZuIZy5Asy8bw7b+PkHT1xPWmeAgsBQEMKZ7MzbRSbu3+Juk1kmzXXe5n1ojsbL7TMwRwuKSr6nLG\/r4rQ\/gUAYF4BHJ3avEI+Yr4EUk7VR3lAZJ+mTm0S+oO+lsZy53CiNrVa0ZL\/6hGiTtmrDtFQWDpCGBIcSRvpuoelbTzBGHvI+nODOXa+s0dM9vYc42I1qqarVc9XxKmlKEBUMTyEsCQ4mg\/1VRdLkJflPSB+psn2+V2Uz0SzFX+vHIwpXmE+DkEBhLAkAYCzJR8yqm6lFV8T33CxPq6ELvywj70\/UHKQgfkjSkNgEdSCMwjgCHNIzT9z6eeqktB4K76WgubnntI0sWSTktRUII8G1Nio0MCuGS53AQwJP\/6lzZVd42kt9VG9KL6I1T\/KmweYbPR4cpqavHoaMETLwS8EsCQvCrzbFxNxzfFrroUZBoz+rmkQ1MUkDHPnCdlZKwWRUFgOgIY0nTsu5Sc46y6LnGM8U4z1VWCGTU8Shu9jqEzeUCgNwEMqTe65Al\/Wp8SUIJGdjjrfoVumzZTspGsXR3PAwEIDCBQQmc3oPqukzbTddE1aszotvqkB9fQewRnV7zbrbpscugBjyQQmCUQvbMrWU3r4O4Jfn146WbUtL\/mjwc7aujIkhsldYNASgIYUkq6\/fPeJGmXBFeS949o8ZTLYkYNGfuYd5t6B+G1i+MiBQQggCH5bAPRNzM0VziUOk23WqspZZrV528FURVPAEPyJ\/Exki6tbmj9iqRT\/YU3N6JPSvrCEl9yF\/2PibkC8wIEUhHAkFKR7Z9v9O9brEO2OmzdH0HolIdU03a2tf1f9UV\/oStD8BDISQBDykm7W1nWoT8u6XndXnf1lnXCZkTL3q6aLfvLbMyuGibBxCCw7B2HN5VszWXfoB36HyW9tJqq+5Skc7yBnSCe6CPdCZBR5LITwJB8tYCoX\/6fWU1PnS3pz7Up+aI6XTSm5\/2S7Mw+HghAYA4BDMlXE7EO7Pb6VANfka0dzbKvG61G5z5JewYd8UZqf8RaCAEMyY+Q\/6x2p+0QsPNi3Wi+WTNK8vN7RiSOCWBIfsSJeCba0\/UZbqwbrd6OGCX5+R0jEucEMCQfAp0n6aOSjq02NVzmI6S5Udws6XVLvsV7LqT6Bftj44l6BNw1De9BYOkIYEg+JI\/2hf9Fkj4YeHt6btVtWtNOA98yd8GUB4FIBDAkH2rZX9APS9rVRzhrRnGYpKsZGS2k1IGSNkg6SNL1C6XkZQgsEQEMaXqx75a0d6DNDByN06\/N2Cj43uCnt\/erOakg0JEAhtQRVMLXInXwUb+TSihf56ztKhH7Holpu87IeHHZCGBI0ytunXyEe3SirXNNr+zmETBt500R4nFHAEOaVpIonXyzvfvwah3kZ9MiC1266f1ofddV6IoQPARSEMCQUlDtnmeE6brmg91vVDfYnty9ary5AoFH6q3fdpEfDwQg0CKAIU3XJJoToXeX9OB0YaxZcjOC+7Wk1zuNMVJYzZl\/\/N5FUo1YsxHgFyMb6ucUFGG6LsIIbjoF+5VsTDnZoh87UhVOAEOaTmDrmDZJWjddCGuWzPUJaYSxj2T\/JGl9muzJFQJxCWBI02j3UP0RrFf+V0g6StKVko6eBlGxpW6sr+hgHalYialYXwJeO8S+9YmSzvtUWMSDXqNozzpSFKWIMzsBDCk7cu0m6QHH3x7ZtuQdA50ckV\/B4SWyjjScITkUSABDyi9q802PV\/bWWT4maaf8aJamRFtH+nt9ed\/SVJqKQmAeAa+d4ry4I\/\/c8+2qbGTI07Lukp4ZKWP6eXhTShACGFJeoTx\/e8RGhnxt4URJ32RaNB9wSopBAEPKq5Pnb4\/YyJC3LRjvD0myu6V4IAAB\/kLL3ga8fnvk2Sizi5SpQNs8clu1ueWATOVRDATcE2CElE8iz98eed+Gnk+lfCXdIGk\/1pHyAack\/wQwpHwaee30\/yrJztOjLeRrC1YS60h5eVNaAAJ0QnlE8vztkVejzKPMtKWwjjQtf0p3RgBDyiOI1zWaqyUdJukdkmwHIE9eAqwj5eVNac4JYEh5BPI6CuFK8jz6r1YK60jT8qd0ZwQwpDyCWMf\/G0n75imuUylHSvpJfQOs3QTLk58A60j5mVOiYwIYUnpxbpf0aoebBrxOI6ZXxFcJrCP50oNoJiSAIaWH77Xjt47QDnndIz0CSliDgK0j\/U7SG6EEgWUngCGlbwEe14+8mmR6NfyVcFMdEobkTxsiykwAQ0oP3NP6UWNEVmuLa8v01aeEOQS+JOmY6my7l0AKAstOAENK2wKmXD+aNZ+Vaon2abXvmvsp1f1T53JiQ1dcvFcyATqltOrmnhprtnGvVKtmRGT\/\/3B9hXra2pN7FwJvrr4F2yBp6y4v8w4ESiaAIaVVN+f6UXMEUJ8arWRk1jbs39dqI33T9YlxijSz9bP\/tkv1XivpnhGDMSOyC\/u2kWSXN\/JAYGkJYEhppZ9y\/ehd1eGdl8+sE5Wk9TyjTKvq\/NwXZW1GdFB1Ysav5mfNGxAol8Civzjlkhi\/ZlOuH602ZWf\/jubDtN5b0i2SXtBi2ea6CGfb+n26pPOHhUZqCMQmsMgvTeya5o8+9\/rRWjW8tb7q4GuSPpIfRdEl2qhm\/5Y52VXwi6wJ\/aU6xeOyam3v40WTonIQmEMAQ0rXRHKuH82rhadY5sUa4ee2lrRry4SM8Q+r0dO7e1TAvkWyjSZv75GWJBAohgCGlE7KKdePZmu1SdIuTNUNFvqpetQz+ztjGp8s6cKBuZ8m6U2SjhuYD8khEJoAhpRGPk\/rR4yO+mtsU2\/tj4dTfFC8p6SNfIvUXyhSlkEAQ0qjo5f1Iy9xpKGcJteVPii2f9sqTXH\/z\/U6SWfXJ7AnLorsIeCTAIaURhcvoxIvcaShPE6uJ0m6YIX1INuKve04RXTK5Yxql91ekj7W6W1egkCBBDCk8UW1m1ePqHe12dTdVI8tsL9T0quqtYnfThWE43LbIyEzb1tvs+3cUzz2we2lkl4xReGUCQEPBDCk8VXwMk3mJY7xCQ\/LsX3A7M2Orn6wayiOrb9zGlZLUkMgIAEMaXzR7C9t25G13fhZL5SjxfGEpB0WSlXuy7MbFFJsTBiD3Jcl3Ve1nXPGyIw8IBCNAIY0rmJ24d1uDrZY21lrth6Bvs+eD9dsSPBqRE0rtGvlPy3p4HGbJblBIAYBOqxxdWoO45yaq5c4xqW7WG6PS9q+TuLdiGZrZscIrZd0\/2LV5W0IxCcwdccZn+DmNbCO70FJu09cMYvj3mr3mJ27tmyPdeTNtezG4dRq1PrVQBC+X30k+2NJFweKmVAhMAoBDGkUjM9k8mS9TXhqps3IYOo4xiPbLSe7U+jAmVevr0\/Q7pbaz1u2K\/IOP+EQCQTyEVi2TislWS\/f\/HiJIyXr2bztsNjzZtbL7F4oO\/mABwIQCEYAQxpHsH0l3SbpKkm2MD3V88r6r+sfSbL7kEp\/Zrdws6OwdLWpX\/EEMKRxJPbyzY+XOMahunous0a06FUPqWMjfwhAoCcBDKknuFYyL9NkXuIYh+pzc5k1ohzny6WqB\/lCAAIrEMCQhjcL26a7o5NvfsyQSuyo26crtE\/gHq4iOUAAApMTwJCGS+BpVGKx2EVvdnlc9OehVj0ifUsUnT3xQ2ASAhjSMOx27fR7q4NUL5d0zLCsRkltnfYV9aGqo2Q4QSbtQ09tO33zgesE4VAkBCCQiwCGNIy0p00Ex1cnRX\/PydTholTvrE+5btqjGes+kuywUR4IQGBJCGBIw4S2jvMxJzd9\/r4+ciaSpu3RUInrX8NaGKkhsEQEInVe3mTxNDoyNl5Oipin07clvW9mJGem\/h1J75+XkJ9DAAJlE8CQ+uvr7QBTbwbZJjt7\/YP9jE0K\/dseKSFQJAEMqb+s3gzJWzxG1m4\/tfWh2bUhWxey9SEeCEAAApsRwJD6NwhvBuBp+7kd4zN7QSGjof7tjJQQWBoCGFJ\/qT0a0pQ31V4o6cTWLr9Nktb1R0zKDgSaP0Tar9oUbvuxywrbT9OObQ2yeUw3u\/7irA7l8woERiOAIY2GcvKMrGPZKOnlGSNZyYQYDWUUoF6La0xltuSuhtSksVEthpRXO0prEcCQymkS1imdIOmSxFVazYQuknRS4rLJHgIQKJgAhlSGuHbdxNEJP4rFhMpoJ9QCAq4JYEiu5ekcnM357zKyIV0j6ZBWnjYKYyTUWRZehAAEFiGAIS1Cy++7zTc+Q\/U0Y9sZE\/IrNJFBoGQCQzuwktlEqtuQj2Jt59VWrcraSGi9pD9EgkCsEIBAbAIYUmz9mugX2YL+sno3Xlt7bl4toy1QCwiEJYAhhZVus8DXMqQbJb2hnoab1dvSPFLI3UllqEgtILDkBDCkMhrASt+hrFQze+\/a6n+HllFtagEBCJREAEMqR81ZU2q+3r+lHh2VU0tqAgEIFEsAQypWWioGAQhAIBYBDCmWXkQLAQhAoFgCGFKx0lIxCEAAArEIYEix9CJaCEAAAsUSwJCKlZaKQQACEIhFAEOKpRfRQgACECiWAIZUrLRUDAIQgEAsAhhSLL2IFgIQgECxBDCkYqWlYhCAAARiEcCQYulFtBCAAASKJYAhFSstFYMABCAQiwCGFEsvooUABCBQLAEMqVhpqRgEIACBWAQwpFh6ES0EIACBYglgSMVKS8UgAAEIxCKAIcXSi2ghAAEIFEsAQypWWioGAQhAIBYBDCmWXkQLAQhAoFgCGFKx0lIxCEAAArEIYEix9CJaCEAAAsUSwJCKlZaKQQACEIhFAEOKpRfRQgACECiWAIZUrLRUDAIQgEAsAhhSLL2IFgIQgECxBDCkYqWlYhCAAARiEcCQYulFtBCAAASKJYAhFSstFYMABCAQiwCGFEsvooUABCBQLAEMqVhpqRgEIACBWAQwpFh6ES0EIACBYglgSMVKS8UgAAEIxCKAIcXSi2ghAAEIFEsAQypWWioGAQhAIBYBDCmWXkQLAQhAoFgCGFKx0lIxCEAAArEIYEix9CJaCEAAAsUSwJCKlZaKQQACEIhFAEOKpRfRQgACECiWAIZUrLRUDAIQgEAsAhhSLL2IFgIQgECxBDCkYqWlYhCAAARiEcCQYulFtBCAAASKJYAhFSstFYMABCAQiwCGFEsvooUABCBQLAEMqVhpqRgEIACBWAT+B9XHNrWq+pdyAAAAAElFTkSuQmCC"}
INFO - 2025-06-26 18:32:41 --> PhpSpreadsheet autoload found at: /home/bahari/Eproc-BTM/application/third_party/vendor/autoload.php
INFO - 2025-06-26 18:32:41 --> Canvas signature saved temporarily: temp_685d2fd92a3c1.png
INFO - 2025-06-26 18:32:41 --> Signature by: vp_business_development_marketing
INFO - 2025-06-26 18:32:41 --> Starting Excel processing BEFORE database insert
INFO - 2025-06-26 18:32:41 --> Starting Excel processing for: vp_business_development_marketing
INFO - 2025-06-26 18:32:41 --> Backup created: fsnbd_20250626_180956.xlsx.bak.1750937561
INFO - 2025-06-26 18:32:41 --> Loading Excel file...
INFO - 2025-06-26 18:32:59 --> Sheet found: FAI 01
INFO - 2025-06-26 18:32:59 --> Sheet found: FAI 02
INFO - 2025-06-26 18:32:59 --> Sheet found: FAI 03
INFO - 2025-06-26 18:32:59 --> Sheet found: FAI 04
INFO - 2025-06-26 18:32:59 --> Sheet found: FAI 05
INFO - 2025-06-26 18:32:59 --> Adding signature to FAI 01 at N43
INFO - 2025-06-26 18:32:59 --> Signature added successfully
INFO - 2025-06-26 18:32:59 --> Adding signature to FAI 05 at M30
INFO - 2025-06-26 18:32:59 --> Signature added successfully
INFO - 2025-06-26 18:32:59 --> Saving Excel file...
INFO - 2025-06-26 18:33:05 --> Excel saved successfully
INFO - 2025-06-26 18:33:05 --> Total signatures added: 2
INFO - 2025-06-26 18:33:06 --> Excel signature processed successfully, proceeding to database
INFO - 2025-06-26 18:33:06 --> File renamed from temp_685d2fd92a3c1.png to ttd_canvas_20250626_183306_685d2ff2001e4.png
INFO - 2025-06-26 18:33:06 --> Inserting signature to database
INFO - 2025-06-26 18:33:06 --> Signature saved to database successfully
INFO - 2025-06-26 18:33:06 --> Final output sent to browser
DEBUG - 2025-06-26 18:33:06 --> Total execution time: 24.8813
ERROR - 2025-06-26 18:33:08 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:33:08 --> Config Class Initialized
INFO - 2025-06-26 18:33:08 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:33:08 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:33:08 --> Utf8 Class Initialized
INFO - 2025-06-26 18:33:08 --> URI Class Initialized
INFO - 2025-06-26 18:33:08 --> Router Class Initialized
INFO - 2025-06-26 18:33:08 --> Output Class Initialized
INFO - 2025-06-26 18:33:08 --> Security Class Initialized
DEBUG - 2025-06-26 18:33:08 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:33:08 --> Input Class Initialized
INFO - 2025-06-26 18:33:08 --> Language Class Initialized
INFO - 2025-06-26 18:33:08 --> Loader Class Initialized
INFO - 2025-06-26 18:33:08 --> Helper loaded: url_helper
INFO - 2025-06-26 18:33:08 --> Helper loaded: form_helper
INFO - 2025-06-26 18:33:08 --> Helper loaded: file_helper
INFO - 2025-06-26 18:33:08 --> Helper loaded: security_helper
INFO - 2025-06-26 18:33:08 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:33:08 --> Helper loaded: date_helper
INFO - 2025-06-26 18:33:08 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:33:08 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:33:08 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:33:08 --> Helper loaded: log_helper
INFO - 2025-06-26 18:33:08 --> Database Driver Class Initialized
INFO - 2025-06-26 18:33:08 --> Email Class Initialized
DEBUG - 2025-06-26 18:33:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:33:08 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:33:08 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:33:08 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:33:08 --> Cart Class Initialized
INFO - 2025-06-26 18:33:08 --> Upload Class Initialized
INFO - 2025-06-26 18:33:08 --> Model "M_App" initialized
INFO - 2025-06-26 18:33:08 --> Controller Class Initialized
INFO - 2025-06-26 18:33:08 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:33:08 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:33:08 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:33:08 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:33:08 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:33:08 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:33:08 --> Final output sent to browser
DEBUG - 2025-06-26 18:33:08 --> Total execution time: 0.0565
ERROR - 2025-06-26 18:33:13 --> Could not find the specified $config['composer_autoload'] path: vendor/autoload.php
INFO - 2025-06-26 18:33:13 --> Config Class Initialized
INFO - 2025-06-26 18:33:13 --> Hooks Class Initialized
DEBUG - 2025-06-26 18:33:13 --> UTF-8 Support Enabled
INFO - 2025-06-26 18:33:13 --> Utf8 Class Initialized
INFO - 2025-06-26 18:33:13 --> URI Class Initialized
INFO - 2025-06-26 18:33:13 --> Router Class Initialized
INFO - 2025-06-26 18:33:13 --> Output Class Initialized
INFO - 2025-06-26 18:33:13 --> Security Class Initialized
DEBUG - 2025-06-26 18:33:13 --> Global POST, GET and COOKIE data sanitized
INFO - 2025-06-26 18:33:13 --> Input Class Initialized
INFO - 2025-06-26 18:33:13 --> Language Class Initialized
INFO - 2025-06-26 18:33:13 --> Loader Class Initialized
INFO - 2025-06-26 18:33:13 --> Helper loaded: url_helper
INFO - 2025-06-26 18:33:13 --> Helper loaded: form_helper
INFO - 2025-06-26 18:33:13 --> Helper loaded: file_helper
INFO - 2025-06-26 18:33:13 --> Helper loaded: security_helper
INFO - 2025-06-26 18:33:13 --> Helper loaded: jms_helper
INFO - 2025-06-26 18:33:13 --> Helper loaded: date_helper
INFO - 2025-06-26 18:33:13 --> Helper loaded: tgl_indo_helper
INFO - 2025-06-26 18:33:13 --> Helper loaded: rupiah_helper
INFO - 2025-06-26 18:33:13 --> Helper loaded: terbilang_helper
INFO - 2025-06-26 18:33:13 --> Helper loaded: log_helper
INFO - 2025-06-26 18:33:13 --> Database Driver Class Initialized
INFO - 2025-06-26 18:33:13 --> Email Class Initialized
DEBUG - 2025-06-26 18:33:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
INFO - 2025-06-26 18:33:13 --> Session: Class initialized using 'files' driver.
INFO - 2025-06-26 18:33:13 --> Form Validation Class Initialized
DEBUG - 2025-06-26 18:33:13 --> Session class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:33:13 --> Cart Class Initialized
INFO - 2025-06-26 18:33:13 --> Upload Class Initialized
INFO - 2025-06-26 18:33:13 --> Model "M_App" initialized
INFO - 2025-06-26 18:33:13 --> Controller Class Initialized
INFO - 2025-06-26 18:33:13 --> Model "M_pengajuan_pembelian_investasi" initialized
INFO - 2025-06-26 18:33:13 --> Model "M_pengajuan_pembelian_investasi_sig" initialized
INFO - 2025-06-26 18:33:13 --> Model "M_pengajuan_pembelian_non_investasi" initialized
INFO - 2025-06-26 18:33:13 --> Model "M_keekonomian" initialized
INFO - 2025-06-26 18:33:13 --> Model "M_pengajuan_pembelian_investasi_file" initialized
DEBUG - 2025-06-26 18:33:13 --> Upload class already loaded. Second attempt ignored.
INFO - 2025-06-26 18:33:13 --> Final output sent to browser
DEBUG - 2025-06-26 18:33:13 --> Total execution time: 0.0391

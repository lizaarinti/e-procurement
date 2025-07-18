<?php
/**
 * File cleanup script for tender documents
 * For tender numbers: SPP/008/07/2025 and SPP/009/07/2025
 * 
 * This script identifies and optionally deletes files associated with specific tenders
 * Run this AFTER the database deletion to clean up orphaned files
 */

// Database configuration (adjust according to your setup)
$config = [
    'host' => 'localhost',
    'username' => 'your_username',
    'password' => 'your_password',
    'database' => 'your_database'
];

// File paths to check (adjust according to your application structure)
$upload_paths = [
    'uploads/tender/',
    'uploads/quotation/',
    'uploads/po/',
    'uploads/negotiation/',
    'uploads/evaluation/',
    'uploads/tor/',
    'uploads/specifications/',
    'uploads/proposals/'
];

// Target tender numbers
$tender_numbers = ['SPP/008/07/2025', 'SPP/009/07/2025'];

// Connect to database
try {
    $pdo = new PDO(
        "mysql:host={$config['host']};dbname={$config['database']};charset=utf8mb4",
        $config['username'],
        $config['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

/**
 * Get all file paths associated with the tender numbers
 */
function getTenderFiles($pdo, $tender_numbers) {
    $files = [];
    $placeholders = implode(',', array_fill(0, count($tender_numbers), '?'));
    
    // Get tender files
    $stmt = $pdo->prepare("
        SELECT id_tender, tender_number, specification_file, terms_file 
        FROM tender 
        WHERE tender_number IN ($placeholders)
    ");
    $stmt->execute($tender_numbers);
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "Found tender: {$row['tender_number']}\n";
        
        if (!empty($row['specification_file'])) {
            $files[] = [
                'type' => 'tender_specification',
                'path' => $row['specification_file'],
                'tender_number' => $row['tender_number']
            ];
        }
        
        if (!empty($row['terms_file'])) {
            $files[] = [
                'type' => 'tender_terms',
                'path' => $row['terms_file'],
                'tender_number' => $row['tender_number']
            ];
        }
    }
    
    // Get quotation files
    $stmt = $pdo->prepare("
        SELECT vq.id_quotation, t.tender_number, vq.technical_proposal, 
               vq.financial_proposal, vq.company_profile, vq.supporting_docs
        FROM vendor_quotation vq
        JOIN tender t ON vq.id_tender = t.id_tender
        WHERE t.tender_number IN ($placeholders)
    ");
    $stmt->execute($tender_numbers);
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "Found quotation: {$row['id_quotation']} for tender {$row['tender_number']}\n";
        
        $quotation_files = [
            'technical_proposal' => $row['technical_proposal'],
            'financial_proposal' => $row['financial_proposal'],
            'company_profile' => $row['company_profile'],
            'supporting_docs' => $row['supporting_docs']
        ];
        
        foreach ($quotation_files as $type => $file_path) {
            if (!empty($file_path)) {
                $files[] = [
                    'type' => "quotation_{$type}",
                    'path' => $file_path,
                    'tender_number' => $row['tender_number']
                ];
            }
        }
    }
    
    // Get PO documents
    $stmt = $pdo->prepare("
        SELECT pd.id_document, pd.document_type, pd.file_path, t.tender_number
        FROM po_documents pd
        JOIN purchase_orders po ON pd.id_po = po.id_po
        JOIN tender t ON po.id_tender = t.id_tender
        WHERE t.tender_number IN ($placeholders)
    ");
    $stmt->execute($tender_numbers);
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "Found PO document: {$row['document_type']} for tender {$row['tender_number']}\n";
        
        $files[] = [
            'type' => "po_{$row['document_type']}",
            'path' => $row['file_path'],
            'tender_number' => $row['tender_number']
        ];
    }
    
    // Get negotiation documents
    $stmt = $pdo->prepare("
        SELECT nd.id_document, nd.document_type, nd.file_path, t.tender_number
        FROM negotiation_documents nd
        JOIN tender_negotiations tn ON nd.id_negotiation = tn.id_negotiation
        JOIN tender t ON tn.id_tender = t.id_tender
        WHERE t.tender_number IN ($placeholders)
    ");
    $stmt->execute($tender_numbers);
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "Found negotiation document: {$row['document_type']} for tender {$row['tender_number']}\n";
        
        $files[] = [
            'type' => "negotiation_{$row['document_type']}",
            'path' => $row['file_path'],
            'tender_number' => $row['tender_number']
        ];
    }
    
    return $files;
}

/**
 * Check if file exists and get its details
 */
function analyzeFile($file_path) {
    if (file_exists($file_path)) {
        return [
            'exists' => true,
            'size' => filesize($file_path),
            'modified' => filemtime($file_path),
            'readable' => is_readable($file_path),
            'writable' => is_writable($file_path)
        ];
    }
    return ['exists' => false];
}

/**
 * Safe file deletion with backup option
 */
function safeDeleteFile($file_path, $backup_dir = null) {
    if (!file_exists($file_path)) {
        return ['success' => false, 'message' => 'File does not exist'];
    }
    
    // Create backup if requested
    if ($backup_dir && !file_exists($backup_dir)) {
        mkdir($backup_dir, 0755, true);
    }
    
    if ($backup_dir) {
        $backup_file = $backup_dir . '/' . basename($file_path) . '_' . date('Y-m-d_H-i-s');
        if (!copy($file_path, $backup_file)) {
            return ['success' => false, 'message' => 'Failed to create backup'];
        }
    }
    
    // Delete original file
    if (unlink($file_path)) {
        return ['success' => true, 'message' => 'File deleted successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to delete file'];
    }
}

// Main execution
echo "=== Tender File Cleanup Analysis ===\n";
echo "Target tender numbers: " . implode(', ', $tender_numbers) . "\n\n";

// Get all files associated with these tenders
$files = getTenderFiles($pdo, $tender_numbers);

if (empty($files)) {
    echo "No files found for the specified tender numbers.\n";
    exit;
}

echo "\n=== File Analysis ===\n";
$total_size = 0;
$existing_files = [];

foreach ($files as $file) {
    $full_path = $file['path'];
    $analysis = analyzeFile($full_path);
    
    echo "File: {$file['path']}\n";
    echo "  Type: {$file['type']}\n";
    echo "  Tender: {$file['tender_number']}\n";
    echo "  Exists: " . ($analysis['exists'] ? 'Yes' : 'No') . "\n";
    
    if ($analysis['exists']) {
        echo "  Size: " . number_format($analysis['size']) . " bytes\n";
        echo "  Modified: " . date('Y-m-d H:i:s', $analysis['modified']) . "\n";
        echo "  Readable: " . ($analysis['readable'] ? 'Yes' : 'No') . "\n";
        echo "  Writable: " . ($analysis['writable'] ? 'Yes' : 'No') . "\n";
        
        $total_size += $analysis['size'];
        $existing_files[] = $file;
    }
    echo "\n";
}

echo "=== Summary ===\n";
echo "Total files found in database: " . count($files) . "\n";
echo "Existing files on disk: " . count($existing_files) . "\n";
echo "Total size: " . number_format($total_size) . " bytes (" . number_format($total_size / 1024 / 1024, 2) . " MB)\n";

// Ask for confirmation before deletion
if (count($existing_files) > 0) {
    echo "\n=== Deletion Options ===\n";
    echo "The following files will be deleted:\n";
    foreach ($existing_files as $file) {
        echo "  - {$file['path']} ({$file['type']})\n";
    }
    
    echo "\nTo proceed with deletion, uncomment the deletion code below and run again.\n";
    
    /*
    // Uncomment this section to actually delete files
    echo "\nProceeding with file deletion...\n";
    $backup_dir = 'backups/tender_files_' . date('Y-m-d_H-i-s');
    
    foreach ($existing_files as $file) {
        echo "Deleting: {$file['path']}... ";
        $result = safeDeleteFile($file['path'], $backup_dir);
        echo $result['message'] . "\n";
    }
    
    echo "\nFile deletion completed.\n";
    if (is_dir($backup_dir)) {
        echo "Backup files saved to: $backup_dir\n";
    }
    */
}

echo "\n=== Instructions ===\n";
echo "1. Review the file analysis above\n";
echo "2. Ensure you have backups of important files\n";
echo "3. Uncomment the deletion section if you want to proceed\n";
echo "4. Run this script again to actually delete the files\n";
echo "5. Files will be backed up before deletion\n";
?>
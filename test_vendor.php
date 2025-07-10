<?php
// Simple test file to check if daftar_vendor works
echo "Testing vendor list...\n";

// Try direct access to see if controller works
$url = "http://localhost/Eproc-BTM/index.php/daftar_vendor";
echo "Testing URL: $url\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: " . substr($response, 0, 500) . "\n";

// Test AJAX endpoint
$ajaxUrl = "http://localhost/Eproc-BTM/index.php/daftar_vendor/ajax_list";
echo "\nTesting AJAX URL: $ajaxUrl\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $ajaxUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, "draw=1&start=0&length=25");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$ajaxResponse = curl_exec($ch);
$ajaxHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "AJAX HTTP Code: $ajaxHttpCode\n";
echo "AJAX Response: " . substr($ajaxResponse, 0, 500) . "\n";
?>
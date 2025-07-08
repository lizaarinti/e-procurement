<?php
// Test send_to_vendor route
echo "Testing send_to_vendor route...\n";

$base_url = "http://localhost/Eproc-BTM/";
$test_url = $base_url . "purchase_order/send_to_vendor/1";

echo "Testing URL: " . $test_url . "\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $test_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, "test=1");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: " . $http_code . "\n";
echo "Response:\n" . $response . "\n";
?>
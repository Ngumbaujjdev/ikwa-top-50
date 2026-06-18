<?php
// Temporary diagnostic — delete after fixing
$url = 'https://tuqio.hekimaconsult.co.ke/api/public/events?client=ikwa-top-50-under-40';

echo "Testing: $url\n\n";

// Test 1: with SSL verify on
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 10,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTPHEADER     => ['Accept: application/json'],
]);
$body   = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err    = curl_error($ch);
curl_close($ch);
echo "SSL ON — HTTP $status | error: " . ($err ?: 'none') . "\n";
echo "Body (first 200): " . substr($body ?: '', 0, 200) . "\n\n";

// Test 2: with SSL verify off
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 10,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTPHEADER     => ['Accept: application/json'],
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
]);
$body2  = curl_exec($ch);
$status2= curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err2   = curl_error($ch);
curl_close($ch);
echo "SSL OFF — HTTP $status2 | error: " . ($err2 ?: 'none') . "\n";
echo "Body (first 200): " . substr($body2 ?: '', 0, 200) . "\n";

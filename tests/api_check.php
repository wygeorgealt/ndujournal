<?php

// Validates that the Supabase REST API is accessible using credentials from .env

$envPath = __DIR__ . '/../.env';
if (!file_exists($envPath)) {
    echo "Error: .env file not found.\n";
    exit(1);
}

// Robustly parse .env since parse_ini_file fails on some chars
$env = [];
$lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
    if (str_starts_with(trim($line), '#')) continue;
    
    $parts = explode('=', $line, 2);
    if (count($parts) === 2) {
        $key = trim($parts[0]);
        $value = trim($parts[1]);
        // Remove quotes if present
        $value = trim($value, '"\''); 
        $env[$key] = $value;
    }
}

$supabaseUrl = $env['SUPABASE_URL'] ?? null;
$supabaseKey = $env['SUPABASE_ANON_KEY'] ?? null;

if (!$supabaseUrl || !$supabaseKey) {
    echo "Error: SUPABASE_URL or SUPABASE_ANON_KEY not set in .env.\n";
    exit(1);
}

// PostgREST endpoint for 'articles' table, selecting just one to test
$url = "$supabaseUrl/rest/v1/articles?select=title&limit=1";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "apikey: $supabaseKey",
    "Authorization: Bearer $supabaseKey",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Bypass local SSL cert issues

echo "Testing connection to: $url\n";

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($httpCode >= 200 && $httpCode < 300) {
    echo "SUCCESS (HTTP $httpCode)!\n";
    echo "Response preview: " . substr($response, 0, 100) . "...\n";
} else {
    echo "FAILURE (HTTP $httpCode).\n";
    echo "Response: $response\n";
    if (curl_errno($ch)) {
        echo "Curl Error: " . curl_error($ch) . "\n";
    }
}

curl_close($ch);

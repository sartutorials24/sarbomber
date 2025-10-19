<?php
// backend.php — handles sending requests to target endpoints

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

if (!isset($_GET['phone'])) {
    echo json_encode(["error" => "Missing phone parameter"]);
    exit;
}

$phone = preg_replace('/\D/', '', $_GET['phone']); // digits only
if (strlen($phone) < 8) {
    echo json_encode(["error" => "Invalid phone number"]);
    exit;
}

$endpoints = [
    "https://earningzone.shop/BOOMB/?number={$phone}&submit=submit",
    "https://mr-ags.fun/Bomb/?mo={$phone}&submit=Bomb+Now"
];

$results = [];
foreach ($endpoints as $url) {
    $start = microtime(true);
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT => "Mozilla/5.0 (ServerTest/1.0)"
    ]);
    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    $duration = round((microtime(true) - $start) * 1000, 2);
    $results[] = [
        "url" => $url,
        "status" => $status,
        "error" => $err,
        "time_ms" => $duration
    ];
}

echo json_encode(["success" => true, "results" => $results]);

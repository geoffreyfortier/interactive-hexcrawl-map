<?php
header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["ok" => false, "error" => "Method not allowed"]);
    exit;
}

// Replace with a strong secret token before deploying to production
$EXPECTED_TOKEN = "CHANGE_ME_TOKEN";
$DATA_FILE = __DIR__ . "/hex-notes.json";

$rawBody = file_get_contents("php://input");
$payload = json_decode($rawBody, true);
if (!is_array($payload)) {
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => "Invalid JSON payload"]);
    exit;
}

$headerToken = $_SERVER["HTTP_X_MAP_TOKEN"] ?? "";
$bodyToken = $payload["token"] ?? "";
$token = $headerToken !== "" ? $headerToken : $bodyToken;

if (!is_string($token) || !hash_equals($EXPECTED_TOKEN, $token)) {
    http_response_code(403);
    echo json_encode(["ok" => false, "error" => "Invalid write token"]);
    exit;
}

$hexes = $payload["hexes"] ?? null;
if (!is_array($hexes)) {
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => "Missing hexes object"]);
    exit;
}

$out = ["hexes" => $hexes];
if (isset($payload["calib"]) && is_array($payload["calib"])) {
    $out["calib"] = $payload["calib"];
}

$encoded = json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
if ($encoded === false || file_put_contents($DATA_FILE, $encoded . PHP_EOL, LOCK_EX) === false) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => "Failed to write hex-notes.json"]);
    exit;
}

echo json_encode(["ok" => true]);

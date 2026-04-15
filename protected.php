<?php
require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

include 'config.php';

$headers = getallheaders();

if (!isset($headers['Authorization'])) {
    echo json_encode(["message" => "Access denied"]);
    exit;
}

$jwt = str_replace("Bearer ", "", $headers['Authorization']);

try {
    $decoded = JWT::decode($jwt, new Key($key, 'HS256'));
    echo json_encode(["message" => "Access granted", "user" => $decoded->data]);

} catch (Exception $e) {
    echo json_encode(["message" => "Invalid token"]);
}
?>
<?php
require 'vendor/autoload.php';
use Firebase\JWT\JWT;

include 'db.php';
include 'config.php';

$data = json_decode(file_get_contents("php://input"));

$email = $data->email;
$password = $data->password;

$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {

    $payload = [
        "iss" => "localhost",
        "iat" => time(),
        "exp" => time() + 3600,
        "data" => [
            "id" => $user['id'],
            "email" => $user['email']
        ]
    ];

    $jwt = JWT::encode($payload, $key, 'HS256');

    echo json_encode(["token" => $jwt]);

} else {
    echo json_encode(["message" => "Invalid login"]);
}
?>
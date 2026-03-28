<?php
header("Content-Type: application/json");

$headers = getallheaders();

if (!isset($headers['Authorization'])) {
    echo json_encode(["error" => "Token requerido"]);
    exit();
}

$token = str_replace("Bearer ", "", $headers['Authorization']);

$partes = explode(".", $token);

if (count($partes) !== 3) {
    echo json_encode(["error" => "Token inválido"]);
    exit();
}

$payload = json_decode(base64_decode($partes[1]), true);

if ($payload['exp'] < time()) {
    echo json_encode(["error" => "Token expirado"]);
    exit();
}

echo json_encode([
    "mensaje" => "Acceso permitido",
    "usuario" => $payload
]);
?>
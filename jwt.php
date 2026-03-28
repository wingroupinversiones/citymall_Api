

<?php

function generarJWT($payload, $secret) {

    $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);

    $base64Header = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
    $base64Payload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode(json_encode($payload)));

    $firma = hash_hmac('sha256', $base64Header . "." . $base64Payload, $secret, true);
    $base64Firma = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($firma));

    return $base64Header . "." . $base64Payload . "." . $base64Firma;
}
?>
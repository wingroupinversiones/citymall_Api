<?php
include 'database.php';

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

// Validar datos
if (!isset($data['nombre']) || !isset($data['email']) || !isset($data['password']) || !isset($data['whatsapp'])) {
    echo json_encode(["error" => "Faltan datos"]);
    exit();
}

// 🔗 REFERIDO OBLIGATORIO
$referido_por = $_GET['ref'] ?? null;

if (!$referido_por) {
    echo json_encode(["error" => "Debe registrarse con un link de afiliación"]);
    exit();
}

// Validar patrocinador
$validar = "SELECT id FROM usuarios WHERE id = '$referido_por'";
$resultado = $conn->query($validar);

if ($resultado->num_rows == 0) {
    echo json_encode(["error" => "El link de afiliación no es válido"]);
    exit();
}

// Datos
$nombre = $data['nombre'];
$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);
$whatsapp = $data['whatsapp'];

// Insertar
$sql = "INSERT INTO usuarios (nombre, email, password, whatsapp, referido_por)
VALUES ('$nombre', '$email', '$password', '$whatsapp', '$referido_por')";

if ($conn->query($sql) === TRUE) {

    $nuevo_id = $conn->insert_id;

    $link = "http://localhost/citymall_api/registro.php?ref=" . $nuevo_id;

    echo json_encode([
        "mensaje" => "Registro exitoso",
        "id" => $nuevo_id,
        "link_afiliado" => $link
    ]);

} else {
    echo json_encode(["error" => $conn->error]);
}

$conn->close();
?>
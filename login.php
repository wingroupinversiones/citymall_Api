
<?php
include 'database.php';
include 'jwt.php';

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['email']) || !isset($data['password'])) {
    echo json_encode(["error" => "Datos incompletos"]);
    exit();
}

$email = $data['email'];
$password = $data['password'];

$sql = "SELECT * FROM usuarios WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $usuario = $result->fetch_assoc();

    if (password_verify($password, $usuario['password'])) {

        $payload = [
            "id" => $usuario['id'],
            "email" => $usuario['email'],
            "exp" => time() + 3600
        ];

        $secret = "mi_clave_secreta";

        $token = generarJWT($payload, $secret);

        echo json_encode([
            "mensaje" => "Login exitoso",
            "token" => $token
        ]);

    } else {
        echo json_encode(["error" => "Contraseña incorrecta"]);
    }

} else {
    echo json_encode(["error" => "Usuario no encontrado"]);
}

$conn->close();
?>
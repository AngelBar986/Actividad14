<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

// 1. Conexión a Base de Datos
$host = 'localhost';
$db = 'notes_api';
$user = 'root';
$pass = ''; // Por defecto en XAMPP es vacío

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die(json_encode(["error" => "Error de conexión: " . $e->getMessage()]));
}

// 2. Detectar el método HTTP
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // LEER NOTAS (READ)
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT * FROM notes WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            $stmt = $pdo->query("SELECT * FROM notes");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        // CREAR NOTA (CREATE)
        $data = json_decode(file_get_contents("php://input"), true);
        
        $sql = "INSERT INTO notes (title, author, body, classification, created_at) VALUES (?, ?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        
        if($stmt->execute([$data['title'], $data['author'], $data['body'], $data['classification']])) {
            echo json_encode(["message" => "Nota creada exitosamente"]);
        } else {
            echo json_encode(["error" => "Error al crear nota"]);
        }
        break;

    case 'PUT':
        // ACTUALIZAR NOTA (UPDATE)
        // Nota: En PHP simple, $_PUT no existe nativamente, leemos el input
        $data = json_decode(file_get_contents("php://input"), true);
        
        // Asumimos que envías el ID en el JSON
        $sql = "UPDATE notes SET title=?, author=?, body=?, classification=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        
        if($stmt->execute([$data['title'], $data['author'], $data['body'], $data['classification'], $data['id']])) {
            echo json_encode(["message" => "Nota actualizada"]);
        }
        break;

    case 'DELETE':
        // BORRAR NOTA (DELETE)
        $id = $_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ?");
        if($stmt->execute([$id])) {
            echo json_encode(["message" => "Nota eliminada"]);
        }
        break;
}
?>
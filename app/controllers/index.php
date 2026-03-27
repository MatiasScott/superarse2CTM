<?php
// Incluimos los archivos del modelo y la vista
require_once 'app/models/Database.php'; // Lo crearemos en el siguiente paso
require_once 'app/views/home.php';

// Aquí manejaremos las diferentes acciones de la URL
$action = isset($_GET['action']) ? $_GET['action'] : 'home';

switch ($action) {
    case 'home':
        // Cargar la vista principal
        // El contenido ya está en el home.html
        break;

    case 'register':
        // Lógica para registrar un nuevo asistente
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'];
            $apellido = $_POST['apellido'];
            $email = $_POST['email'];
            $institucion = $_POST['institucion'];

            $db = new Database();
            $pdo = $db->connect();
            
            // Lógica para insertar en la base de datos
            $stmt = $pdo->prepare("INSERT INTO asistentes (nombre, apellido, email, institucion) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nombre, $apellido, $email, $institucion]);

            echo "¡Gracias por registrarse, " . htmlspecialchars($nombre) . "!";
        }
        break;

    default:
        echo "Página no encontrada.";
        break;
}
?>
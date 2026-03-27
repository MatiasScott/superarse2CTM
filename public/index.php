<?php
define('ROOT_PATH', dirname(__DIR__, 2) . '/landing_superarseCTM/');

// 1. Cargar las dependencias
require_once(ROOT_PATH . 'app/models/Database.php');
require_once(ROOT_PATH . 'app/models/InscripcionModel.php');
require_once(ROOT_PATH . 'app/models/UsuarioModel.php');
require_once(ROOT_PATH . 'app/controllers/InscripcionController.php');

// 2. Iniciar sesión
session_start();

// 3. Instanciar la conexión a la base de datos
$db = Database::connect();

// 4. Instanciar modelos y controlador
$inscripcionModel = new InscripcionModel($db);
$usuarioModel = new UsuarioModel($db);
$inscripcionController = new InscripcionController($inscripcionModel, $usuarioModel, $db);

// 5. Manejar las solicitudes (Enrutador)
$action = $_GET['action'] ?? 'home';

// Procesa el login o logout antes de la verificación general de autenticación
if ($action === 'login') {
    $inscripcionController->handleLogin();
    exit(); // Importante: Salir después de cargar la vista de login
} elseif ($action === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit();
}

// Verifica si la página solicitada requiere autenticación
$protectedActions = ['asistencia'];

if (in_array($action, $protectedActions)) {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header('Location: index.php?action=login');
        exit();
    }
}

// Ejecuta la acción principal
switch ($action) {
    case 'inscripciones_ajax':
        $inscripcionController->handleInscripcionAjax();
        break;
    case 'asistencia':
        $inscripcionController->handleAsistencia();
        break;
    case 'home':
    default:
        // Carga la página de inicio por defecto
        include ROOT_PATH . 'app/views/home.php';
        break;
}
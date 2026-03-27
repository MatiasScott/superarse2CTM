<?php
// controllers/InscripcionController.php
require_once(__DIR__ . '/../models/UsuarioModel.php');
require_once(__DIR__ . '/../models/InscripcionModel.php');
require_once(__DIR__ . '/../utils/export_excel.php');

class InscripcionController
{
    private $inscripcionModel;
    private $usuarioModel;
    private $uploadDir = 'uploads/'; // Directorio para guardar archivos subidos (relativo a index.php)

    public function __construct(InscripcionModel $inscripcionModel, UsuarioModel $usuarioModel, PDO $db)
    {
        $this->inscripcionModel = $inscripcionModel;
        $this->usuarioModel = $usuarioModel;
        // Asegurarse de que el directorio de carga exista
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }

    /**
     * Maneja la solicitud para la página de inscripciones.
     * Muestra el formulario o procesa su envío.
     */
    public function handleInscripciones()
    {
        $successMessage = '';
        $errorMessage = '';
        $formData = []; // Para repopular el formulario en caso de error

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Recopilar y sanear datos del formulario
            $nombres = htmlspecialchars(trim($_POST['nombres'] ?? ''));
            $apellidos = htmlspecialchars(trim($_POST['apellidos'] ?? ''));
            $correo = htmlspecialchars(trim($_POST['correo'] ?? ''));
            $telefono = htmlspecialchars(trim($_POST['telefono'] ?? ''));
            $cedula = htmlspecialchars(trim($_POST['cedula'] ?? ''));
            $categoria = htmlspecialchars(trim($_POST['categoria'] ?? ''));
            
            // Guardar datos en $formData para repoblar el formulario en caso de error
            $formData = [
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'correo' => $correo,
                'telefono' => $telefono,
                'cedula' => $cedula,
                'categoria' => $categoria,
            ];

            // Validar campos básicos
            if (empty($nombres) || empty($apellidos) || empty($correo) || empty($telefono) || empty($cedula) || empty($categoria)) {
                $errorMessage = 'Todos los campos obligatorios deben ser completados.';
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $errorMessage = 'El formato del correo electrónico es inválido.';
            } else {
                $filePath = null;
                // Manejo de la subida de archivos
                if (isset($_FILES['documento']) && $_FILES['documento']['error'] === UPLOAD_ERR_OK) {
                    $file = $_FILES['documento'];
                    $fileName = basename($file['name']);
                    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
                    $maxFileSize = 5 * 1024 * 1024; // 5 MB

                    if (!in_array($fileExt, $allowedExtensions)) {
                        $errorMessage = 'Tipo de archivo no permitido. Solo PDF, JPG, JPEG, PNG son aceptados.';
                    } elseif ($file['size'] > $maxFileSize) {
                        $errorMessage = 'El archivo es demasiado grande. El tamaño máximo permitido es 5 MB.';
                    } else {
                        $uniqueFileName = uniqid('doc_') . '.' . $fileExt;
                        $uploadFile = $this->uploadDir . $uniqueFileName;

                        if (move_uploaded_file($file['tmp_name'], $uploadFile)) {
                            $filePath = $uploadFile;
                        } else {
                            $errorMessage = 'Error al subir el archivo. Por favor, inténtalo de nuevo.';
                        }
                    }
                } elseif (isset($_FILES['documento']) && $_FILES['documento']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $errorMessage = 'Error en la subida del archivo: ' . $this->getFileUploadErrorMessage($_FILES['documento']['error']);
                }

                // Si no hay errores en la subida y los datos son válidos, guardar en BD
                if (empty($errorMessage)) {
                    if ($this->inscripcionModel->guardarInscripcion($nombres, $apellidos, $correo, $telefono, $cedula, $categoria, $filePath)) {
                        $successMessage = '¡Inscripción registrada exitosamente! Su estado actual es: Pendiente.';
                        $formData = []; // Vaciar los datos para un formulario limpio
                    } else {
                        $errorMessage = 'Hubo un error al registrar la inscripción en la base de datos. Por favor, inténtalo de nuevo más tarde.';
                    }
                }
            }
        }
        include 'views/inscripciones.php';
    }

    /**
     * Maneja la solicitud para la página de asistencia y pagos.
     */
    public function handleAsistencia()
    {
        //session_start();

        // Verificación de seguridad: si no está logueado, redirigir al login
        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header('Location: index.php?action=login');
            exit();
        }

        $searchResultPago = null;
        $searchResultAsistencia = null;
        $messagePago = '';
        $messageAsistencia = '';
        $cedulaBusquedaPago = '';
        $cedulaBusquedaAsistencia = '';

        // Determinar qué pestaña está activa
        $tab = $_GET['tab'] ?? 'pagos';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Lógica para el formulario de PAGOS
            if ($tab === 'pagos') {
                if (isset($_POST['action_pago'])) {
                    $cedula = htmlspecialchars(trim($_POST['cedula'] ?? ''));

                    // Lógica para APROBAR PAGO
                    if ($_POST['action_pago'] === 'aprobar') {
                        if ($this->inscripcionModel->actualizarEstado($cedula, 'aprobado')) {
                            $messagePago = 'El estado de pago ha sido aprobado correctamente.';
                        } else {
                            $messagePago = 'Error al aprobar el pago. Inténtalo de nuevo.';
                        }
                    }
                    // Lógica para SUBIR DOCUMENTO
                    else if ($_POST['action_pago'] === 'subir_documento') {
                        if (isset($_FILES['documento_subido']) && $_FILES['documento_subido']['error'] === UPLOAD_ERR_OK) {
                            $file = $_FILES['documento_subido'];
                            $fileExt = strtolower(pathinfo(basename($file['name']), PATHINFO_EXTENSION));
                            $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
                            $maxFileSize = 5 * 1024 * 1024;

                            if (!in_array($fileExt, $allowedExtensions)) {
                                $messagePago = 'Tipo de archivo no permitido. Solo PDF, JPG, JPEG, PNG son aceptados.';
                            } elseif ($file['size'] > $maxFileSize) {
                                $messagePago = 'El archivo es demasiado grande. El tamaño máximo permitido es 5 MB.';
                            } else {
                                $uniqueFileName = uniqid('doc_') . '.' . $fileExt;
                                $uploadFile = $this->uploadDir . $uniqueFileName;

                                if (move_uploaded_file($file['tmp_name'], $uploadFile)) {
                                    if ($this->inscripcionModel->actualizarArchivoRuta($cedula, $uploadFile)) {
                                        $messagePago = "El documento para la cédula $cedula ha sido actualizado exitosamente.";
                                    } else {
                                        $messagePago = "Error al actualizar la ruta del documento en la base de datos.";
                                        unlink($uploadFile);
                                    }
                                } else {
                                    $messagePago = 'Error al subir el archivo al servidor. Por favor, inténtalo de nuevo.';
                                }
                            }
                        } else {
                            $messagePago = 'No se ha seleccionado ningún archivo o hubo un error en la subida.';
                            if (isset($_FILES['documento_subido']) && $_FILES['documento_subido']['error'] !== UPLOAD_ERR_NO_FILE) {
                                $messagePago .= ' (' . $this->getFileUploadErrorMessage($_FILES['documento_subido']['error']) . ')';
                            }
                        }
                    }
                }
                // Lógica de BÚSQUEDA en la pestaña de pagos
                elseif (isset($_POST['cedula_busqueda_pago'])) {
                    $cedulaBusquedaPago = htmlspecialchars(trim($_POST['cedula_busqueda_pago']));
                    if (!empty($cedulaBusquedaPago)) {
                        $searchResultPago = $this->inscripcionModel->buscarInscripcionPorCedula($cedulaBusquedaPago);
                        if (!$searchResultPago) {
                            $messagePago = 'No se encontró ningún asistente con esa cédula.';
                        }
                    } else {
                        $messagePago = 'Por favor, introduce un número de cédula para buscar.';
                    }
                }
            }
            // Lógica para la pestaña de ASISTENCIA
            elseif ($tab === 'asistencia') {
                if (isset($_POST['tipo_asistencia']) && isset($_POST['cedula'])) {
                    $cedula = htmlspecialchars(trim($_POST['cedula']));
                    $tipo_asistencia = htmlspecialchars(trim($_POST['tipo_asistencia']));

                    $inscripcion = $this->inscripcionModel->buscarInscripcionPorCedula($cedula);
                    if ($inscripcion && $inscripcion['estado'] === 'aprobado') {
                        if ($this->inscripcionModel->registrarAsistencia($cedula, $tipo_asistencia)) {
                            $messageAsistencia = 'Asistencia de ' . $tipo_asistencia . ' registrada con éxito.';
                        } else {
                            $messageAsistencia = 'Error al registrar la asistencia. Inténtalo de nuevo.';
                        }
                    } else {
                        $messageAsistencia = 'El asistente no tiene el pago aprobado.';
                    }
                } elseif (isset($_POST['cedula_busqueda_asistencia'])) {
                    $cedulaBusquedaAsistencia = htmlspecialchars(trim($_POST['cedula_busqueda_asistencia']));
                    if (!empty($cedulaBusquedaAsistencia)) {
                        $searchResultAsistencia = $this->inscripcionModel->buscarInscripcionPorCedula($cedulaBusquedaAsistencia);
                        if (!$searchResultAsistencia) {
                            $messageAsistencia = 'No se encontró ningún asistente con esa cédula.';
                        } elseif ($searchResultAsistencia['estado'] !== 'aprobado') {
                            $messageAsistencia = 'El asistente no tiene el pago aprobado.';
                            $searchResultAsistencia = null;
                        }
                    } else {
                        $messageAsistencia = 'Por favor, introduce un número de cédula para buscar.';
                    }
                }
            }
        }
        
        // Lógica para exportar a Excel
        if (isset($_GET['export']) && $_GET['export'] === 'excel') {
            // Obtiene todos los asistentes con pago aprobado desde el modelo
            $dataToExport = $this->inscripcionModel->getAllApprovedInscripciones();
            
            // Llama a la función de exportación
            exportToExcel($dataToExport);
            
            // Detiene la ejecución para que no se renderice la vista
            exit();
        }

        $allInscripciones = $this->inscripcionModel->obtenerTodasInscripciones();
        $approvedInscripciones = $this->inscripcionModel->obtenerInscripcionesAprobadas();

        include ROOT_PATH . 'app/views/asistencia.php';
    }

    /**
     * Devuelve un mensaje de error legible para códigos de error de subida de archivos.
     *
     * @param int $errorCode El código de error de UPLOAD_ERR_*.
     * @return string El mensaje de error.
     */
    private function getFileUploadErrorMessage($errorCode)
    {
        switch ($errorCode) {
            case UPLOAD_ERR_INI_SIZE:
                return "El archivo subido excede la directiva upload_max_filesize en php.ini.";
            case UPLOAD_ERR_FORM_SIZE:
                return "El archivo subido excede la directiva MAX_FILE_SIZE que fue especificada en el formulario HTML.";
            case UPLOAD_ERR_PARTIAL:
                return "El archivo subido fue sólo parcialmente subido.";
            case UPLOAD_ERR_NO_FILE:
                return "No se ha subido ningún archivo.";
            case UPLOAD_ERR_NO_TMP_DIR:
                return "Falta una carpeta temporal.";
            case UPLOAD_ERR_CANT_WRITE:
                return "Fallo al escribir el archivo en el disco.";
            case UPLOAD_ERR_EXTENSION:
                return "Una extensión de PHP detuvo la subida del archivo. PHP no proporciona una forma de determinar qué extensión causó el fallo. Examinar la lista de extensiones cargadas con phpinfo() puede ayudar.";
            default:
                return "Error desconocido en la subida del archivo.";
        }
    }

    /**
     * Maneja la solicitud de inscripción a través de AJAX.
     * Devuelve una respuesta JSON.
     */
    public function handleInscripcionAjax()
    {
        header('Content-Type: application/json');

        $response = ['success' => false, 'message' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombres = htmlspecialchars(trim($_POST['nombres'] ?? ''));
            $apellidos = htmlspecialchars(trim($_POST['apellidos'] ?? ''));
            $correo = htmlspecialchars(trim($_POST['correo'] ?? ''));
            $telefono = htmlspecialchars(trim($_POST['telefono'] ?? ''));
            $cedula = htmlspecialchars(trim($_POST['cedula'] ?? ''));
            $categoria = htmlspecialchars(trim($_POST['categoria'] ?? ''));

            if (empty($nombres) || empty($apellidos) || empty($correo) || empty($telefono) || empty($cedula) || empty($categoria)) {
                $response['message'] = 'Todos los campos obligatorios deben ser completados.';
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $response['message'] = 'El formato del correo electrónico es inválido.';
            } else {
                $filePath = null;
                $fileError = false;

                if (isset($_FILES['documento']) && $_FILES['documento']['error'] === UPLOAD_ERR_OK) {
                    $file = $_FILES['documento'];
                    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
                    $maxFileSize = 5 * 1024 * 1024;

                    if (!in_array($fileExt, $allowedExtensions)) {
                        $response['message'] = 'Tipo de archivo no permitido. Solo PDF, JPG, JPEG, PNG son aceptados.';
                        $fileError = true;
                    } elseif ($file['size'] > $maxFileSize) {
                        $response['message'] = 'El archivo es demasiado grande. El tamaño máximo permitido es 5 MB.';
                        $fileError = true;
                    } else {
                        $uniqueFileName = uniqid('doc_') . '.' . $fileExt;
                        $uploadFile = $this->uploadDir . $uniqueFileName;

                        if (move_uploaded_file($file['tmp_name'], $uploadFile)) {
                            $filePath = $uploadFile;
                        } else {
                            $response['message'] = 'Error al subir el archivo. Por favor, inténtalo de nuevo.';
                            $fileError = true;
                        }
                    }
                } elseif (isset($_FILES['documento']) && $_FILES['documento']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $response['message'] = 'Error en la subida del archivo: ' . $this->getFileUploadErrorMessage($_FILES['documento']['error']);
                    $fileError = true;
                }

                if (!$fileError) {
                    if ($this->inscripcionModel->guardarInscripcion($nombres, $apellidos, $correo, $telefono, $cedula, $categoria, $filePath)) {
                        $response['success'] = true;
                        $response['message'] = '¡Inscripción registrada exitosamente! Su estado actual es: Pendiente.';
                    } else {
                        $response['message'] = 'Hubo un error al registrar la inscripción en la base de datos. Por favor, inténtalo de nuevo más tarde.';
                    }
                }
            }
        } else {
            $response['message'] = 'Método de solicitud no permitido.';
        }

        echo json_encode($response);
        exit;
    }

    public function handleLogin()
    {
        $errorMessage = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = htmlspecialchars(trim($_POST['username'] ?? ''));
            $password = $_POST['password'] ?? '';

            $usuario = $this->usuarioModel->buscarPorUsername($username);

            if ($usuario && $password === $usuario['password']) {
                session_start();
                $_SESSION['logged_in'] = true;
                header('Location: index.php?action=asistencia');
                exit();
            } else {
                $errorMessage = 'Usuario o contraseña incorrectos.';
            }
        }

        include ROOT_PATH . 'app/views/login.php';
    }
}

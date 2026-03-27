<?php
// models/InscripcionModel.php

class InscripcionModel
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Guarda una nueva inscripción en la base de datos.
     *
     * @param string $nombres Los nombres del asistente.
     * @param string $apellidos Los apellidos del asistente.
     * @param string $correo El correo electrónico del asistente.
     * @param string $telefono El número de teléfono del asistente.
     * @param string $cedula El número de cédula del asistente.
     * @param string $categoria La categoría de inscripción (público general, etc.).
     * @param string|null $archivoRuta La ruta al archivo subido, o null si no hay archivo.
     * @return bool True si la inscripción se guardó correctamente, false en caso contrario.
     */
    public function guardarInscripcion($nombres, $apellidos, $correo, $telefono, $cedula, $categoria, $archivoRuta = null)
    {
        $sql = "INSERT INTO inscripciones (nombres, apellidos, correo, telefono, cedula, categoria, archivo_ruta, estado)
                VALUES (:nombres, :apellidos, :correo, :telefono, :cedula, :categoria, :archivo_ruta, 'pendiente')";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':nombres', $nombres);
            $stmt->bindParam(':apellidos', $apellidos);
            $stmt->bindParam(':correo', $correo);
            $stmt->bindParam(':telefono', $telefono);
            $stmt->bindParam(':cedula', $cedula);
            $stmt->bindParam(':categoria', $categoria);
            $stmt->bindParam(':archivo_ruta', $archivoRuta);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al guardar inscripción: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Busca una inscripción por número de cédula.
     *
     * @param string $cedula El número de cédula a buscar.
     * @return array|false Los datos del asistente si se encuentra, o false si no.
     */
    public function buscarInscripcionPorCedula($cedula)
    {
        $sql = "SELECT * FROM inscripciones WHERE cedula = :cedula LIMIT 1";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':cedula', $cedula);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al buscar inscripción por cédula: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza el estado de una inscripción.
     * @param string $cedula La cédula del asistente.
     * @param string $nuevoEstado El nuevo estado ('aprobado', 'pendiente', etc.).
     * @return bool True si se actualizó correctamente, false en caso contrario.
     */
    public function actualizarEstado($cedula, $nuevoEstado)
    {
        $sql = "UPDATE inscripciones SET estado = :estado WHERE cedula = :cedula";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':estado', $nuevoEstado);
            $stmt->bindParam(':cedula', $cedula);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al actualizar estado: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Registra la hora de entrada o salida de un asistente.
     * @param string $cedula La cédula del asistente.
     * @param string $tipo_asistencia 'entrada' o 'salida'.
     * @return bool True si se registró correctamente, false en caso contrario.
     */
    public function registrarAsistencia($cedula, $tipo_asistencia)
    {
        if ($tipo_asistencia == 'entrada') {
            $sql = "UPDATE inscripciones SET hora_entrada = CURRENT_TIMESTAMP WHERE cedula = :cedula";
        } elseif ($tipo_asistencia == 'salida') {
            $sql = "UPDATE inscripciones SET hora_salida = CURRENT_TIMESTAMP WHERE cedula = :cedula";
        } else {
            return false;
        }

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':cedula', $cedula);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al registrar asistencia: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene todas las inscripciones de la base de datos.
     * @return array Un array de objetos con todas las inscripciones.
     */
    public function obtenerTodasInscripciones()
    {
        $sql = "SELECT * FROM inscripciones ORDER BY fecha_registro DESC";
        try {
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error al obtener inscripciones: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene solo las inscripciones con el estado 'aprobado'.
     * @return array Un array de objetos con las inscripciones aprobadas.
     */
    public function obtenerInscripcionesAprobadas()
    {
        $sql = "SELECT * FROM inscripciones WHERE estado = 'aprobado' ORDER BY nombres ASC";
        try {
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error al obtener inscripciones aprobadas: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Actualiza la ruta del archivo de una inscripción.
     *
     * @param string $cedula La cédula del asistente.
     * @param string $archivoRuta La nueva ruta del archivo.
     * @return bool True si se actualizó correctamente, false en caso contrario.
     */
    public function actualizarArchivoRuta($cedula, $archivoRuta)
    {
        $sql = "UPDATE inscripciones SET archivo_ruta = :archivo_ruta WHERE cedula = :cedula";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':archivo_ruta', $archivoRuta);
            $stmt->bindParam(':cedula', $cedula);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al actualizar la ruta del archivo: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtiene todos los asistentes con el estado de pago 'aprobado'.
     *
     * @return array Un array de arrays asociativos con los datos de los asistentes.
     */
    public function getAllApprovedInscripciones()
    {
        $stmt = $this->db->prepare("SELECT nombres, apellidos, cedula, correo FROM inscripciones WHERE estado = 'aprobado'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}


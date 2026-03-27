<?php
// app/models/Database.php

class Database {
    private static $db = null;

    public static function connect() {
        if (self::$db === null) {
            // *** IMPORTANTE ***
            // Reemplaza 'your_cpanel_server_ip_or_hostname' con la IP o el nombre de host real de tu servidor.
            // Esto NO es 'localhost' cuando te conectas desde fuera del servidor.
            // Puedes usar el nombre de tu dominio (ej. 'tudominio.com') o la IP que te dé tu proveedor.
            $host = 'localhost';

            // El nombre completo de la base de datos en cPanel (ej. 'superars_congreso_topografia_mineria').
            $dbname = 'superar1_congreso_topografia_mineria';

            // El nombre completo del usuario de la base de datos en cPanel (ej. 'superars_Tics').
            $user = 'superar1_Tics';

            // La contraseña del usuario de la base de datos que configuraste en cPanel.
            $password = '/Msvs5297*';

            $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8";

            try {
                self::$db = new PDO($dsn, $user, $password);
                self::$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Error de conexión a la base de datos: " . $e->getMessage());
            }
        }
        return self::$db;
    }
}

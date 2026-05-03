<?php

class Connection {

    private static $instance = null;  
    protected $conn;

    private function __construct() {
        $this->makeConnection();
    }

     // metodo para obtener la unica instancia
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Connection();
        }
        return self::$instance;
    }

    private function makeConnection() {
        try {
            $dbPath = __DIR__ . "/clinica.db";
            $dsn = "sqlite:" . $dbPath;

            $this->conn = new PDO($dsn);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $this->createTablesIfNotExist();

        } catch (PDOException $e) {
            throw new Exception("Error de conexión: " . $e->getMessage());
        }
    }

    private function createTablesIfNotExist() {
        $sqlMascotas = "CREATE TABLE IF NOT EXISTS mascotas (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nombre TEXT NOT NULL,
            tipo TEXT NOT NULL,
            genero TEXT NOT NULL,
            edad INTEGER NOT NULL,
            dueno TEXT NOT NULL,
            detalle TEXT NOT NULL
        )";
        $this->conn->exec($sqlMascotas);

        $sqlUsuarios = "CREATE TABLE IF NOT EXISTS usuarios (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL
        )";
        $this->conn->exec($sqlUsuarios);
    }

    public function getConn() {
        return $this->conn;
    }
}
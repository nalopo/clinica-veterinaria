<?php

class GestorPDO {

    private $conn;

    public function __construct() {
        // conexión con singleton
        $this->conn = Connection::getInstance()->getConn();
    }

    public function listar() {
        $consulta = "SELECT * FROM mascotas";
        $rtdo = $this->conn->query($consulta);
        $arrayMascotas = [];

        while ($value = $rtdo->fetch(PDO::FETCH_ASSOC)) {
            if ($value['tipo'] == "perro") {
                $mascota = new Perro($value['nombre'], $value['genero'], $value['edad'], $value['dueno'], $value['detalle'], $value['id']);
            } else {
                $mascota = new Gato($value['nombre'], $value['genero'], $value['edad'], $value['dueno'], $value['detalle'], $value['id']);
            }
            $arrayMascotas[] = $mascota;
        }
        return $arrayMascotas;
    }

    public function agregar($mascota) {
        try {
            $sql = "INSERT INTO mascotas (nombre, tipo, genero, edad, dueno, detalle) VALUES (:nombre, :tipo, :genero, :edad, :dueno, :detalle)";
            $stmt = $this->conn->prepare($sql);

            if ($mascota instanceof Perro) {
                $stmt->bindValue(':tipo', "perro");
            } else {
                $stmt->bindValue(':tipo', "gato");
            }

            $stmt->bindValue(':nombre', $mascota->getNombre());
            $stmt->bindValue(':genero', $mascota->getGenero());
            $stmt->bindValue(':edad', $mascota->getEdad());
            $stmt->bindValue(':dueno', $mascota->getDueno());
            $stmt->bindValue(':detalle', $mascota->getDetalle());

            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function buscar($id) {
        $sql = "SELECT * FROM mascotas WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        if ($value = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if ($value['tipo'] == "perro") {
                return new Perro($value['nombre'], $value['genero'], $value['edad'], $value['dueno'], $value['detalle'], $value['id']);
            } else {
                return new Gato($value['nombre'], $value['genero'], $value['edad'], $value['dueno'], $value['detalle'], $value['id']);
            }
        }
        return null;
    }

    public function actualizar($mascota) {
        $sql = "UPDATE mascotas SET nombre=:nombre, tipo=:tipo, genero=:genero, edad=:edad, dueno=:dueno, detalle=:detalle WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        if ($mascota instanceof Perro) {
            $stmt->bindValue(':tipo', "perro");
        } else {
            $stmt->bindValue(':tipo', "gato");
        }

        $stmt->bindValue(':id', $mascota->getId());
        $stmt->bindValue(':nombre', $mascota->getNombre());
        $stmt->bindValue(':genero', $mascota->getGenero());
        $stmt->bindValue(':edad', $mascota->getEdad());
        $stmt->bindValue(':dueno', $mascota->getDueno());
        $stmt->bindValue(':detalle', $mascota->getDetalle());

        return $stmt->execute();
    }

    public function eliminar($id) {
        $sql = "DELETE FROM mascotas WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function registrarUsuario(Usuario $usuario) {
        try {
            $sql = "INSERT INTO usuarios (username, password) VALUES (:username, :password)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':username', $usuario->getUsername());
            $stmt->bindValue(':password', $usuario->getPassword());
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function buscarUsuarioPorUsername($username) {
        $sql = "SELECT * FROM usuarios WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':username', $username);
        $stmt->execute();

        $value = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($value) {
            return new Usuario($value['username'], $value['password'], $value['id']);
        }

        return false;
    }
}
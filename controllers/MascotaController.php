<?php

class MascotaController {
    private $gestor;

    public function __construct($gestor) {
        $this->gestor = $gestor;
    }

    public function index() {
        $mascotas = $this->gestor->listar();
        include 'views/listar.php';
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tipo = $_POST['tipo'];
            $nombre = $_POST['nombre'];
            $genero = $_POST['genero'];
            $edad = $_POST['edad'];
            $dueno = $_POST['dueno'];
            $detalle = $_POST['detalle'];

            if ($tipo === 'perro') {
                $mascota = new Perro($nombre, $genero, $edad, $dueno, $detalle);
            } else {
                $mascota = new Gato($nombre, $genero, $edad, $dueno, $detalle);
            }

            $this->gestor->agregar($mascota);
            header('Location: index.php');
            exit;
        } else {
            include 'views/crear.php';
        }
    }

    public function editar() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $mascota = $this->gestor->buscar($id);
        if (!$mascota) {
            header('Location: index.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tipo = $_POST['tipo'];
            $nombre = $_POST['nombre'];
            $genero = $_POST['genero'];
            $edad = $_POST['edad'];
            $dueno = $_POST['dueno'];
            $detalle = $_POST['detalle'];

            if ($tipo === 'perro') {
                $mascotaActualizada = new Perro($nombre, $genero, $edad, $dueno, $detalle, $id);
            } else {
                $mascotaActualizada = new Gato($nombre, $genero, $edad, $dueno, $detalle, $id);
            }

            $this->gestor->actualizar($mascotaActualizada);
            header('Location: index.php');
            exit;
        } else {
            include 'views/editar.php';
        }
    }

    public function eliminar() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->gestor->eliminar($id);
        }
        header('Location: index.php');
        exit;
    }
}
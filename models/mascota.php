<?php
abstract class Mascota {
    protected $id;
    protected $nombre;
    protected $genero;
    protected $edad;
    protected $dueno;
    protected $detalle;

    public function __construct($nombre, $genero, $edad, $dueno, $detalle, $id = null) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->genero = $genero;
        $this->edad = $edad;
        $this->dueno = $dueno;
        $this->detalle = $detalle;
    }

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getGenero() { return $this->genero; }
    public function getEdad() { return $this->edad; }
    public function getDueno() { return $this->dueno; }
    public function getDetalle() { return $this->detalle; }

    abstract public function getInfoEspecifica();
}
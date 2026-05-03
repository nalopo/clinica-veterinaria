<?php
require_once 'Mascota.php';

class Perro extends Mascota {
    public function getInfoEspecifica() {
        return "Raza: " . $this->detalle;
    }
        public function hacerRuido() {
        return "¡Guau Guau!";
    }
}

<?php
require_once 'Mascota.php';

class Gato extends Mascota {
    public function getInfoEspecifica() {
        return "Pelaje: " . $this->detalle;
    }
        public function hacerRuido() {
        return "¡Miau!";
    }
}
}

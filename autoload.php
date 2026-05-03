<?php

spl_autoload_register(function ($clase) {
    $directorios = ["models/", "controllers/"];
    foreach ($directorios as $dir) {
        $ruta = $dir . $clase . ".php";
        if (file_exists($ruta)) {
            require_once $ruta;
            return;
        }
    }
});
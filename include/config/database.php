<?php

function conectarDB():mysqli{
    $db = new mysqli("localhost", "root", "", "restaurante_admin");

    if ($db -> connect_error) {
        echo "Error al conectar con la base de datos: " . $db -> connect_error;
        exit;
    }
    return $db;
}
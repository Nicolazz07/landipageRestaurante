<?php

require '../include/funciones.php';
incluirTemplates('header');


session_start();
$_SESSION = [];
session_destroy();

header("Location: login.php");

?>

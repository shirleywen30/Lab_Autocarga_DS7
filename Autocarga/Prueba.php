<?php

// reemplaza todos los require manuales
require_once __DIR__ . '/vendor/autoload.php';

// Importar las clases
use App\Bienvenida;
use Database\Model\User;
use Database\Connection\DatabaseConnection;

$saludo = new Bienvenida();
echo $saludo->saludo("Maria") . PHP_EOL;

$usuario = new User("Maria Gomez", "maria@correo.com");
echo $usuario->getInfo() . PHP_EOL;

$db = new DatabaseConnection("db.miservidor.com");
echo $db->getStatus() . PHP_EOL;
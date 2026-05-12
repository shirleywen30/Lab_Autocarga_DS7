<?php

namespace App;

class Bienvenida
{
    public function saludo(string $nombre): string
    {
        return "Hola, $nombre! Bienvenido al sistema.";
    }
}
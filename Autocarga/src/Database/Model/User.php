<?php

namespace Database\Model;

class User
{
    private string $nombre;
    private string $email;

    public function __construct(string $nombre, string $email)
    {
        $this->nombre  = $nombre;
        $this->email = $email;
    }

    public function getInfo(): string
    {
        return "Usuario: {$this->nombre} | Email: {$this->email}";
    }
}
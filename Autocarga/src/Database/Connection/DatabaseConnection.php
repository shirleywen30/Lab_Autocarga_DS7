<?php

namespace Database\Connection;

class DatabaseConnection
{
    private string $host;

    public function __construct(string $host = 'localhost')
    {
        $this->host = $host;
    }

    public function getStatus(): string
    {
        return "Conexión establecida con el host: {$this->host}";
    }
}
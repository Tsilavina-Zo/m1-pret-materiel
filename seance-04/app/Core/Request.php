<?php

namespace App\Core;

class Request
{
    public string $methode;
    public string $chemin;

    public function __construct()
    {
        $this->methode = $_SERVER['REQUEST_METHOD'];

        $this->chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

        $this->chemin = $this->chemin === '/'
            ? '/'
            : rtrim($this->chemin, '/');
    }

    public function get(string $cle): string
    {
        $value = $_GET[$cle] ?? '';

        return trim((string) $value);
    }

    public function post(string $cle): string
    {
        $value = $_POST[$cle] ?? '';

        return trim((string) $value);
    }
}

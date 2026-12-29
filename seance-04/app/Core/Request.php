<?php
namespace App\Core;
class Request {
    public function methode():string {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function chemin() : string {
        $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }

    public function get(string $cle): string {
        $valeur = $_GET[$cle] ?? '';
        return is_string($valeur) ? trim($valeur) : '';
    }

    public function post($cle) :string {
        $valeur = $_POST[$cle] ?? '';
        return is_string($valeur) ? trim($valeur) : '';
    }
}
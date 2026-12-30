<?php
function chemin_courant(): string
{

    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat) : string {
    $classe = match ($etat) {
        'Disponible' => 'text-bg-success',
        'En panne' => 'text-bg-danger',
        'Prêté' => 'text-bg-warning',
        default => 'text-bg-secondary',
    };
    return $classe;
}
function url(string $chemin) : string {
    return $chemin;
}

function afficher(string $gabarit, array $donnees, string $titre): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}
function erreur(int $code, string $message): void
{
    http_response_code($code);
    afficher('erreur', ['code'=>$code, 'message'=>$message], 'Erreur');
    exit;
}
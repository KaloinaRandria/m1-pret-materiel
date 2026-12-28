<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function erreur($code , $message) {
    http_response_code($code);
    vue('erreur',['code'=>$code,
        'message'=>$message],'Erreur');
    exit;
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

function vue($gabarit, $donnees, $titre) : void {
    extract($donnees);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();
    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin) : void {
    header('Location: ' . url($chemin));
    exit();
}
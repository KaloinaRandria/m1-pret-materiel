<?php
namespace App\Core;

class Router {

    private array $routes;

    public function __construct($routes)
    {
        $this->routes = $routes;
    }
    function repartir(Request $request): void
    {
        $methode = $request->methode();
        $chemin = $request->chemin();
        $chemin_connu = false;
        foreach ($this->routes as $route) {
            $methode_route = $route[0];   // 'GET'
            $motif         = $route[1];   // '#^/equipements$#'
            $action        = $route[2];   // 'action_liste'
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $methode) {
                continue;
            }

            array_shift($trouve);
            [$classe, $methode_action] = $action;
            $controleur = new $classe($request);
            $controleur->$methode_action(...array_map('intval', $trouve));
            return;
        }

        if ($chemin_connu) {
            (new Controller($request))->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        (new Controller($request))->erreur(404, 'Page introuvable.');
    }
}
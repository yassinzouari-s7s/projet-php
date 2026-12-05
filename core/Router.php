<?php
declare(strict_types=1);

/** Associe (méthode HTTP + route) à une action de contrôleur. */
final class Router
{
    private array $routes = [];

    /** $guard : null (public), 'client' (connecté) ou 'admin'. */
    public function add(string $method, string $route, string $controller, string $action, ?string $guard = null): void
    {
        $this->routes[$method][$route] = [$controller, $action, $guard];
    }

    public function dispatch(string $method, string $route): void
    {
        $match = $this->routes[$method][$route] ?? null;
        $isApi = str_starts_with($route, 'api/');

        if ($match === null) {
            http_response_code(404);
            echo $isApi ? json_encode(['error' => 'Route inconnue']) : 'Page introuvable';
            return;
        }
        [$controller, $action, $guard] = $match;

        // Protection CSRF sur toute requête qui modifie des données
        if ($method !== 'GET') {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf'] ?? '';
            if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
                http_response_code(403);
                echo $isApi ? json_encode(['error' => 'Session expirée, rechargez la page']) : 'Jeton CSRF invalide';
                return;
            }
        }
        if (($guard === 'client' && !current_user()) || ($guard === 'admin' && !is_admin())) {
            flash('Veuillez vous connecter.', 'warning');
            redirect('login');
        }
        (new $controller())->$action();
    }
}

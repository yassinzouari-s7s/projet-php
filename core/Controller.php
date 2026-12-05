<?php
declare(strict_types=1);

/** Classe mère : tout ce qui est commun aux contrôleurs. */
abstract class Controller
{
    /** Affiche une vue entre le header et le footer. */
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        require ROOT . '/views/layouts/header.php';
        require ROOT . '/views/' . $view . '.php';
        require ROOT . '/views/layouts/footer.php';
    }

    /** Réponse JSON pour l'API (AJAX). */
    protected function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /** Corps JSON envoyé par fetch(). */
    protected function body(): array
    {
        $data = json_decode((string) file_get_contents('php://input'), true);
        return is_array($data) ? $data : [];
    }

    protected function notFound(): never
    {
        http_response_code(404);
        $this->view('layouts/404');
        exit;
    }
}

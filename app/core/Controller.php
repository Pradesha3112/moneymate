<?php
declare(strict_types=1);

/**
 * Base controller — view rendering + JSON + redirect helpers.
 */
abstract class Controller
{
    /**
     * Render a view file with data.
     * View path is relative to app/views/.
     * Layout (header/footer) handled by view itself.
     */
    protected function view(string $viewPath, array $data = []): void
    {
        $file = VIEW_PATH . '/' . str_replace('.', '/', $viewPath) . '.php';
        if (!is_file($file)) {
            http_response_code(500);
            echo "View not found: {$viewPath}";
            return;
        }
        extract($data, EXTR_SKIP);
        require $file;
    }

    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    /** Read JSON body from AJAX requests */
    protected function jsonInput(): array
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        return is_array($data) ? $data : $_POST;
    }
}
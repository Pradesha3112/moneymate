<?php
declare(strict_types=1);

/**
 * Base for every admin controller.
 * Runs role check on every action.
 */
abstract class AdminController extends Controller
{
    public function __construct()
    {
        if (!Auth::isAdmin()) {
            header('Location: ' . url('/admin'));
            exit;
        }
    }

    /** Render an admin view using admin layout */
    protected function adminView(string $viewPath, array $data = []): void
    {
        $data['admin'] = Auth::user();
        $data['activeNav'] = $data['activeNav'] ?? '';

        $file = VIEW_PATH . '/' . str_replace('.', '/', $viewPath) . '.php';
        if (!is_file($file)) {
            http_response_code(500);
            echo "Admin view not found: {$viewPath}";
            return;
        }
        extract($data, EXTR_SKIP);
        require $file;
    }
}
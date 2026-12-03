
<?php

class AdminDashboardController
{
    public function index(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /?page=login');
            exit;
        }

        if (($_SESSION['user_role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Access denied. Administrators only.');
        }

        $pageTitle = 'Admin Dashboard';

        ob_start();

        require __DIR__ . '/../Views/pages/admin/dashboard.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }
}

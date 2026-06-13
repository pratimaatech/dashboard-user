<?php
/**
 * UserController
 * --------------
 * Routes requests to the correct model method and renders the appropriate view.
 *
 * Supported actions (via $_GET['action']):
 *   index   – list / search / paginate users
 *   create  – show create form
 *   edit    – show edit form  (requires $_GET['id'])
 *   view    – show detail     (requires $_GET['id'])
 *
 * AJAX actions are handled by ajax/user_ajax.php.
 */

require_once __DIR__ . '/../models/User.php';

class UserController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // ──────────────────────────────────────────────────────────
    // Router
    // ──────────────────────────────────────────────────────────

    /**
     * Dispatch to the appropriate action method.
     */
    public function dispatch(string $action): void
    {
        match ($action) {
            'create' => $this->create(),
            'edit'   => $this->edit(),
            'view'   => $this->view(),
            default  => $this->index(),
        };
    }

    // ──────────────────────────────────────────────────────────
    // Actions
    // ──────────────────────────────────────────────────────────

    /** List all users with search and pagination */
    private function index(): void
    {
        $search      = isset($_GET['search']) ? trim($_GET['search']) : '';
        $perPage     = isset($_GET['per_page']) ? (int) $_GET['per_page'] : 10;
        $currentPage = isset($_GET['page'])     ? max(1, (int) $_GET['page']) : 1;

        // Clamp per-page to allowed values
        $allowedPerPage = [5, 10, 25, 50];
        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $offset     = ($currentPage - 1) * $perPage;
        $totalUsers = $this->userModel->countAll($search);
        $totalPages = (int) ceil($totalUsers / $perPage);
        $users      = $this->userModel->getAll($search, $perPage, $offset);
        $allTotal   = $this->userModel->countAll(); // for dashboard card

        // Pass data to the view
        require_once __DIR__ . '/../views/users/index.php';
    }

    /** Show the create-user form */
    private function create(): void
    {
        require_once __DIR__ . '/../views/users/create.php';
    }

    /** Show the edit-user form */
    private function edit(): void
    {
        $id   = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $user = $this->userModel->getById($id);

        if (!$user) {
            $this->redirect('index', 'User not found.');
            return;
        }

        require_once __DIR__ . '/../views/users/edit.php';
    }

    /** Show a single user detail */
    private function view(): void
    {
        $id   = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $user = $this->userModel->getById($id);

        if (!$user) {
            $this->redirect('index', 'User not found.');
            return;
        }

        require_once __DIR__ . '/../views/users/view.php';
    }

    // ──────────────────────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────────────────────

    /**
     * Redirect to a given action, optionally with a flash message.
     */
    private function redirect(string $action, string $message = ''): void
    {
        if ($message) {
            $_SESSION['flash_error'] = $message;
        }
        header('Location: index.php?action=' . $action);
        exit;
    }
}

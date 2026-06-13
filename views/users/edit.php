<?php
/**
 * View: Edit User
 * $user is passed from UserController::edit()
 */
$pageTitle = 'Edit User';
require_once __DIR__ . '/../partials/header.php';

// Safely output a field value
function e($val) { return htmlspecialchars($val ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<div class="content-wrapper p-3 p-md-4">

    <!-- Page header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 mb-0 fw-bold text-dark">
                <i class="bi bi-pencil-square text-warning me-2"></i>Edit User
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active">Edit User #<?= (int) $user['id'] ?></li>
                </ol>
            </nav>
        </div>
        <a href="index.php" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">

            <!-- User meta strip -->
            <div class="alert alert-light border d-flex align-items-center gap-3 mb-3 py-2">
                <div class="user-avatar bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:42px;height:42px;font-size:1rem">
                    <?= strtoupper(substr($user['first_name'],0,1) . substr($user['last_name'],0,1)) ?>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-semibold"><?= e($user['name_to_use']) ?></div>
                    <div class="text-muted small">
                        Created: <?= date('M d, Y H:i', strtotime($user['created_at'])) ?>
                        &bull;
                        Updated: <?= date('M d, Y H:i', strtotime($user['updated_at'])) ?>
                    </div>
                </div>
                <span class="badge bg-warning text-dark">ID #<?= (int) $user['id'] ?></span>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold text-warning">
                        <i class="bi bi-pencil me-2"></i>Update Information
                    </h5>
                </div>
                <div class="card-body p-4">

                    <!-- Alert area -->
                    <div id="formAlert" class="d-none"></div>

                    <form id="editUserForm" novalidate>
                        <!-- Hidden fields -->
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="first_name" class="form-label fw-semibold">
                                    First Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="first_name" name="first_name"
                                           value="<?= e($user['first_name']) ?>" maxlength="100" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="last_name" class="form-label fw-semibold">
                                    Last Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="last_name" name="last_name"
                                           value="<?= e($user['last_name']) ?>" maxlength="100" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold text-muted">
                                    Display Name <span class="badge bg-info text-dark ms-1" style="font-size:.65rem">auto-generated</span>
                                </label>
                                <input type="text" class="form-control bg-light" id="namePreview"
                                       value="<?= e($user['name_to_use']) ?>" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email"
                                           value="<?= e($user['email']) ?>" maxlength="150" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold">
                                    Phone Number <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                           value="<?= e($user['phone']) ?>" maxlength="10" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="form-text small text-muted">
                                    <i class="bi bi-info-circle me-1"></i>Exactly 10 digits.
                                </div>
                            </div>

                        </div>

                        <div class="d-flex gap-2 mt-4 pt-2 border-top">
                            <button type="submit" class="btn btn-warning px-4" id="submitBtn">
                                <span id="submitSpinner" class="spinner-border spinner-border-sm d-none me-1" role="status"></span>
                                <i class="bi bi-save me-1" id="submitIcon"></i>
                                Update User
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg me-1"></i> Cancel
                            </a>
                            <a href="index.php?action=view&id=<?= (int) $user['id'] ?>" class="btn btn-outline-info ms-auto">
                                <i class="bi bi-eye me-1"></i> View Profile
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$pageScripts = '<script src="assets/js/user-form.js"></script>';
require_once __DIR__ . '/../partials/footer.php';
?>

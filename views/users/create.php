<?php
/**
 * View: Create User
 */
$pageTitle = 'Add New User';
require_once __DIR__ . '/../partials/header.php';
?>

<div class="content-wrapper p-3 p-md-4">

    <!-- Page header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 mb-0 fw-bold text-dark">
                <i class="bi bi-person-plus-fill text-primary me-2"></i>Add New User
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active">Add User</li>
                </ol>
            </nav>
        </div>
        <a href="index.php" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <!-- Form card -->
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold text-primary">
                        <i class="bi bi-person-vcard me-2"></i>User Information
                    </h5>
                </div>
                <div class="card-body p-4">

                    <!-- Alert area -->
                    <div id="formAlert" class="d-none"></div>

                    <form id="createUserForm" novalidate>
                        <!-- CSRF token -->
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="action" value="create">

                        <div class="row g-3">

                            <!-- First Name -->
                            <div class="col-md-6">
                                <label for="first_name" class="form-label fw-semibold">
                                    First Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="first_name" name="first_name"
                                           placeholder="e.g. John" maxlength="100" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <!-- Last Name -->
                            <div class="col-md-6">
                                <label for="last_name" class="form-label fw-semibold">
                                    Last Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="last_name" name="last_name"
                                           placeholder="e.g. Doe" maxlength="100" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <!-- Display Name (read-only preview) -->
                            <div class="col-12">
                                <label class="form-label fw-semibold text-muted">
                                    Display Name <span class="badge bg-info text-dark ms-1" style="font-size:.65rem">auto-generated</span>
                                </label>
                                <input type="text" class="form-control bg-light" id="namePreview"
                                       readonly placeholder="Will be generated from first + last name">
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email"
                                           placeholder="e.g. john@example.com" maxlength="150" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold">
                                    Phone Number <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                           placeholder="e.g. 1234567890" maxlength="10" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="form-text text-muted small">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Enter exactly 10 digits. Will be formatted as 123-456-7890.
                                </div>
                            </div>

                        </div><!-- /.row -->

                        <!-- Action buttons -->
                        <div class="d-flex gap-2 mt-4 pt-2 border-top">
                            <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                <span id="submitSpinner" class="spinner-border spinner-border-sm d-none me-1" role="status"></span>
                                <i class="bi bi-check-lg me-1" id="submitIcon"></i>
                                Save User
                            </button>
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                            </button>
                            <a href="index.php" class="btn btn-outline-danger ms-auto">
                                <i class="bi bi-x-lg me-1"></i> Cancel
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

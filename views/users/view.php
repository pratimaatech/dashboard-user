<?php
/**
 * View: User Detail Page
 * $user is passed from UserController::view()
 */
$pageTitle = 'User Profile';
require_once __DIR__ . '/../partials/header.php';

function ev($val) { return htmlspecialchars($val ?? '', ENT_QUOTES, 'UTF-8'); }

// Format phone
$rawPhone = preg_replace('/[^0-9]/', '', $user['phone']);
$fmtPhone = strlen($rawPhone) === 10
    ? substr($rawPhone,0,3).'-'.substr($rawPhone,3,3).'-'.substr($rawPhone,6)
    : ev($user['phone']);
?>

<div class="content-wrapper p-3 p-md-4">

    <!-- Page header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 mb-0 fw-bold text-dark">
                <i class="bi bi-person-badge text-info me-2"></i>User Profile
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active">User #<?= (int) $user['id'] ?></li>
                </ol>
            </nav>
        </div>
        <a href="index.php" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="row g-4 justify-content-center">

        <!-- Profile card -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body py-4">
                    <div class="profile-avatar mx-auto mb-3 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                         style="width:80px;height:80px;font-size:2rem">
                        <?= strtoupper(substr($user['first_name'],0,1) . substr($user['last_name'],0,1)) ?>
                    </div>
                    <h4 class="fw-bold mb-0"><?= ev($user['name_to_use']) ?></h4>
                    <p class="text-muted small mb-3">User ID #<?= (int) $user['id'] ?></p>

                    <div class="d-flex justify-content-center gap-2">
                        <a href="index.php?action=edit&id=<?= (int) $user['id'] ?>"
                           class="btn btn-warning btn-sm px-3">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <button class="btn btn-danger btn-sm px-3" id="deleteBtn"
                                data-id="<?= (int) $user['id'] ?>"
                                data-name="<?= ev($user['name_to_use']) ?>">
                            <i class="bi bi-trash me-1"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details card -->
        <div class="col-12 col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold text-info">
                        <i class="bi bi-info-circle me-2"></i>Account Details
                    </h5>
                </div>
                <div class="card-body p-4">

                    <dl class="row g-3 mb-0">

                        <dt class="col-sm-4 text-muted small text-uppercase fw-semibold" style="letter-spacing:.04em">
                            First Name
                        </dt>
                        <dd class="col-sm-8 mb-0 fw-semibold"><?= ev($user['first_name']) ?></dd>

                        <dt class="col-sm-4 text-muted small text-uppercase fw-semibold" style="letter-spacing:.04em">
                            Last Name
                        </dt>
                        <dd class="col-sm-8 mb-0 fw-semibold"><?= ev($user['last_name']) ?></dd>

                        <dt class="col-sm-4 text-muted small text-uppercase fw-semibold" style="letter-spacing:.04em">
                            Display Name
                        </dt>
                        <dd class="col-sm-8 mb-0">
                            <?= ev($user['name_to_use']) ?>
                            <span class="badge bg-info text-dark ms-1" style="font-size:.65rem">auto</span>
                        </dd>

                        <hr class="my-1">

                        <dt class="col-sm-4 text-muted small text-uppercase fw-semibold" style="letter-spacing:.04em">
                            Email
                        </dt>
                        <dd class="col-sm-8 mb-0">
                            <a href="mailto:<?= ev($user['email']) ?>" class="text-decoration-none">
                                <i class="bi bi-envelope me-1"></i><?= ev($user['email']) ?>
                            </a>
                        </dd>

                        <dt class="col-sm-4 text-muted small text-uppercase fw-semibold" style="letter-spacing:.04em">
                            Phone
                        </dt>
                        <dd class="col-sm-8 mb-0">
                            <a href="tel:<?= ev($user['phone']) ?>" class="text-decoration-none">
                                <i class="bi bi-telephone me-1"></i><?= $fmtPhone ?>
                            </a>
                        </dd>

                        <hr class="my-1">

                        <dt class="col-sm-4 text-muted small text-uppercase fw-semibold" style="letter-spacing:.04em">
                            Created
                        </dt>
                        <dd class="col-sm-8 mb-0 text-muted small">
                            <i class="bi bi-calendar-plus me-1"></i>
                            <?= date('F d, Y \a\t H:i:s', strtotime($user['created_at'])) ?>
                        </dd>

                        <dt class="col-sm-4 text-muted small text-uppercase fw-semibold" style="letter-spacing:.04em">
                            Last Updated
                        </dt>
                        <dd class="col-sm-8 mb-0 text-muted small">
                            <i class="bi bi-calendar-check me-1"></i>
                            <?= date('F d, Y \a\t H:i:s', strtotime($user['updated_at'])) ?>
                        </dd>

                    </dl>

                </div>
            </div>
        </div>
    </div>
</div>

<?php
$pageScripts = '<script>
$(function () {
    $("#deleteBtn").on("click", function () {
        const id   = $(this).data("id");
        const name = $(this).data("name");
        Swal.fire({
            title: "Delete " + name + "?",
            text: "This action cannot be undone.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#dc3545",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Yes, delete",
            cancelButtonText: "Cancel"
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "ajax/user_ajax.php",
                    method: "POST",
                    headers: { "X-Requested-With": "XMLHttpRequest" },
                    data: { action: "delete", id: id, csrf_token: CSRF_TOKEN },
                    success: function (res) {
                        if (res.success) {
                            Swal.fire({ icon: "success", title: "Deleted!", text: res.message, timer: 1500, showConfirmButton: false })
                                .then(() => { window.location.href = "index.php"; });
                        } else {
                            Swal.fire("Error", res.message, "error");
                        }
                    },
                    error: function () { Swal.fire("Error", "Server error. Please try again.", "error"); }
                });
            }
        });
    });
});
</script>';
require_once __DIR__ . '/../partials/footer.php';
?>

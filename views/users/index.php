<?php

$pageTitle = 'Dashboard';
require_once __DIR__ . '/../partials/header.php';

// Helper: format 10-digit phone as 123-456-7890
function formatPhone(string $phone): string {
    $d = preg_replace('/[^0-9]/', '', $phone);
    return strlen($d) === 10 ? substr($d,0,3).'-'.substr($d,3,3).'-'.substr($d,6) : $phone;
}
?>


<div class="content-wrapper p-3 p-md-4">

    <!-- Page header -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-4 gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold text-dark">
                <i class="bi bi-speedometer2 text-primary me-2"></i>Dashboard
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item active">Home</li>
                    <li class="breadcrumb-item active">Users</li>
                </ol>
            </nav>
        </div>
        <a href="index.php?action=create" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-person-plus-fill"></i> Add New User
        </a>
    </div>

    <!-- ── Stats Card ──────────────────────────────────────── -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary-subtle text-primary rounded-3 p-3">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="stat-value fw-bold fs-3 lh-1" id="totalUsersCount">
                            <?= number_format($allTotal) ?>
                        </div>
                        <div class="stat-label text-muted small">Total Users</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success-subtle text-success rounded-3 p-3">
                        <i class="bi bi-person-check-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="stat-value fw-bold fs-3 lh-1">
                            <?= number_format($totalUsers) ?>
                        </div>
                        <div class="stat-label text-muted small">Showing</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-info-subtle text-info rounded-3 p-3">
                        <i class="bi bi-calendar-plus fs-4"></i>
                    </div>
                    <div>
                        <div class="stat-value fw-bold fs-3 lh-1">
                            <?= $currentPage ?>
                        </div>
                        <div class="stat-label text-muted small">Current Page</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning-subtle text-warning rounded-3 p-3">
                        <i class="bi bi-collection fs-4"></i>
                    </div>
                    <div>
                        <div class="stat-value fw-bold fs-3 lh-1">
                            <?= $totalPages ?: 1 ?>
                        </div>
                        <div class="stat-label text-muted small">Total Pages</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Users Table Card ─────────────────────────────────── -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <h5 class="card-title mb-0 fw-semibold">
                    <i class="bi bi-table text-primary me-1"></i> User Records
                </h5>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <!-- Per page selector -->
                    <div class="d-flex align-items-center gap-1">
                        <label for="perPageSelect" class="small text-muted text-nowrap">Show:</label>
                        <select id="perPageSelect" class="form-select form-select-sm" style="width:75px">
                            <?php foreach ([5, 10, 25, 50] as $n): ?>
                                <option value="<?= $n ?>" <?= $perPage == $n ? 'selected' : '' ?>><?= $n ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Search box -->
                    <div class="input-group input-group-sm" style="min-width:220px">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="search" id="searchInput" class="form-control border-start-0 ps-0"
                               placeholder="Search name, email, phone…"
                               value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-0" id="tableWrapper">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="usersTable">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width:50px">S No.</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Created</th>
                            <th class="text-center" style="width:140px">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                    No users found.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $i => $user): ?>
                                <tr data-id="<?= $user['id'] ?>">
                                    <td class="ps-3 text-muted small"><?= $offset + $i + 1 ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="user-avatar-sm bg-primary-subtle text-primary rounded-circle">
                                                <?= strtoupper(substr($user['first_name'],0,1) . substr($user['last_name'],0,1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-semibold small">
                                                    <?= htmlspecialchars($user['name_to_use'], ENT_QUOTES, 'UTF-8') ?>
                                                </div>
                                                <div class="text-muted" style="font-size:.72rem">
                                                    ID #<?= $user['id'] ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="small"><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="small"><?= htmlspecialchars(formatPhone($user['phone']), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="small text-muted">
                                        <?= date('M d, Y', strtotime($user['created_at'])) ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <button class="btn btn-sm btn-outline-info btn-view py-0 px-2"
                                                    data-id="<?= $user['id'] ?>" title="View">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <a href="index.php?action=edit&id=<?= $user['id'] ?>"
                                               class="btn btn-sm btn-outline-warning py-0 px-2" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger btn-delete py-0 px-2"
                                                    data-id="<?= $user['id'] ?>"
                                                    data-name="<?= htmlspecialchars($user['name_to_use'], ENT_QUOTES, 'UTF-8') ?>"
                                                    title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Loading overlay -->
            <div id="tableLoading" class="table-loading d-none">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading…</span>
                </div>
            </div>
        </div><!-- /.card-body -->

        <!-- Pagination footer -->
        <div class="card-footer bg-white border-top py-2">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                <div class="small text-muted" id="paginationInfo">
                    <?php if ($totalUsers > 0): ?>
                        Showing <?= $offset + 1 ?>–<?= min($offset + $perPage, $totalUsers) ?> of <?= number_format($totalUsers) ?> records
                    <?php else: ?>
                        No records found
                    <?php endif; ?>
                </div>
                <nav id="paginationNav">
                    <?php if ($totalPages > 1): ?>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="#" data-page="<?= $currentPage - 1 ?>">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>
                        <?php
                        $start = max(1, $currentPage - 2);
                        $end   = min($totalPages, $currentPage + 2);
                        if ($start > 1) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                        for ($p = $start; $p <= $end; $p++):
                        ?>
                            <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="#" data-page="<?= $p ?>"><?= $p ?></a>
                            </li>
                        <?php endfor;
                        if ($end < $totalPages) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                        ?>
                        <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                            <a class="page-link" href="#" data-page="<?= $currentPage + 1 ?>">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                    <?php endif; ?>
                </nav>
            </div>
        </div>

    </div><!-- /.card -->
</div><!-- /.content-wrapper -->

<!-- USER DETAIL MODAL   -->

<div class="modal fade" id="viewUserModal" tabindex="-1" aria-labelledby="viewUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="viewUserModalLabel">
                    <i class="bi bi-person-badge me-2"></i>User Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="viewUserBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                <a href="#" id="modalEditLink" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
            </div>
        </div>
    </div>
</div>

<?php
// Inline page-specific JS data
$pageScripts = '<script>
const PAGE_DATA = ' . json_encode([
    'search'      => $search,
    'perPage'     => $perPage,
    'currentPage' => $currentPage,
    'totalPages'  => $totalPages,
    'totalUsers'  => $totalUsers,
    'offset'      => $offset,
]) . ';
</script>
<script src="assets/js/users.js"></script>';

require_once __DIR__ . '/../partials/footer.php';

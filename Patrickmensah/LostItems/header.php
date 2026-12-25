<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function status_badge_class(string $status): string
{
    switch ($status) {
        case 'Found':
            return 'bg-success-subtle text-success border border-success-subtle';
        case 'Returned':
            return 'bg-primary-subtle text-primary border border-primary-subtle';
        default:
            return 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
    }
}

function format_date(string $date): string
{
    $ts = strtotime($date);
    if ($ts === false) {
        return $date;
    }
    return date('M j, Y', $ts);
}

function str_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
}

$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'Lost Items';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> | CampusFind</title>
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('cf-theme');
                var theme = saved === 'dark' || saved === 'light'
                    ? saved
                    : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.setAttribute('data-bs-theme', theme);
            } catch (e) {
                document.documentElement.setAttribute('data-bs-theme', 'light');
            }
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary app-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-geo-alt-fill me-2"></i>CampusFind
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'index.php' ? 'active fw-semibold' : ''; ?>" href="index.php">
                            <i class="bi bi-list-ul me-1"></i>Lost Items
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === 'report.php' ? 'active fw-semibold' : ''; ?>" href="report.php">
                            <i class="bi bi-plus-circle me-1"></i>Report Item
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <button type="button" class="btn btn-outline-light btn-sm theme-toggle" id="themeToggle" aria-label="Switch to dark mode" aria-pressed="false">
                            <i class="bi bi-moon-stars-fill me-1 theme-toggle-icon"></i>
                            <span class="theme-toggle-label">Dark mode</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4 py-md-5">
        <div class="container-fluid px-3 px-lg-4">
            <?php if ($flash): ?>
                <div class="alert alert-<?php echo e($flash['type']); ?> alert-dismissible fade show alert-auto-dismiss" role="alert">
                    <?php echo e($flash['message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <aside class="col-lg-3 col-xl-2">
                    <div class="sidebar card sticky-lg-top">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h2 class="h6 fw-bold mb-0 text-uppercase sidebar-title">
                                    <i class="bi bi-grid-1x2-fill me-2"></i>Menu
                                </h2>
                                <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-expanded="true" aria-controls="sidebarMenu">
                                    <i class="bi bi-list"></i>
                                </button>
                            </div>
                            <div class="collapse show d-lg-block" id="sidebarMenu">
                                <div class="sidebar-section mb-3">
                                    <div class="sidebar-section-label">Lost Items</div>
                                    <nav class="nav flex-column gap-1">
                                        <a class="sidebar-link <?php echo $currentPage === 'index.php' ? 'active' : ''; ?>" href="index.php">
                                            <i class="bi bi-search-heart me-2"></i>All Lost Items
                                        </a>
                                        <a class="sidebar-link <?php echo $currentPage === 'report.php' ? 'active' : ''; ?>" href="report.php">
                                            <i class="bi bi-plus-circle me-2"></i>Report Lost Item
                                        </a>
                                    </nav>
                                </div>

                                <div class="sidebar-section mb-3">
                                    <div class="sidebar-section-label">Other Modules</div>
                                    <nav class="nav flex-column gap-1">
                                        <a class="sidebar-link" href="../../ANDY%20KOFI%20ESHUN%20BC-ITS-24-186/found-items.php">
                                            <i class="bi bi-box2-heart me-2"></i>Found Items
                                        </a>
                                        <a class="sidebar-link" href="../../member-5-claims/claims.php">
                                            <i class="bi bi-clipboard-check me-2"></i>Claims
                                        </a>
                                        <a class="sidebar-link" href="../../member-5-claims/manage-claims.php">
                                            <i class="bi bi-kanban me-2"></i>Manage Claims
                                        </a>
                                    </nav>
                                </div>

                                <div class="sidebar-section">
                                    <div class="sidebar-section-label">Quick Info</div>
                                    <div class="small text-muted">
                                        <i class="bi bi-info-circle me-1"></i>Use this module to report and track lost items on campus.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>

                <section class="col-lg-9 col-xl-10 content-area">



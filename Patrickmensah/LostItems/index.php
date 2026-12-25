<?php
$pageTitle = 'Lost Items';
require_once __DIR__ . '/header.php';

$conn = getDBConnection();

// Filters
$search = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');
$category = trim($_GET['category'] ?? '');

$allowedStatuses = ['Pending', 'Found', 'Returned'];
if (!in_array($status, $allowedStatuses, true)) {
    $status = '';
}

// Stats
$stats = [
    'total' => 0,
    'Pending' => 0,
    'Found' => 0,
    'Returned' => 0,
];
$statsResult = $conn->query("SELECT status, COUNT(*) AS total FROM lost_items GROUP BY status");
if ($statsResult) {
    while ($row = $statsResult->fetch_assoc()) {
        $stats[$row['status']] = (int) $row['total'];
        $stats['total'] += (int) $row['total'];
    }
    $statsResult->free();
}

// Category options (from DB + defaults)
$defaultCategories = ['Electronics', 'IDs/Cards', 'Books', 'Bags', 'Clothing', 'Keys', 'Personal Items', 'Other'];
$categoryOptions = $defaultCategories;
$catResult = $conn->query("SELECT DISTINCT category FROM lost_items ORDER BY category ASC");
if ($catResult) {
    while ($row = $catResult->fetch_assoc()) {
        $catName = trim((string) $row['category']);
        if ($catName !== '' && !in_array($catName, $categoryOptions, true)) {
            $categoryOptions[] = $catName;
        }
    }
    $catResult->free();
}

// Build filtered query
$where = [];
$params = [];
$types = '';

if ($search !== '') {
    $where[] = '(item_name LIKE ? OR description LIKE ? OR location_lost LIKE ? OR reporter_name LIKE ?)';
    $searchTerm = '%' . $search . '%';
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= 'ssss';
}

if ($status !== '') {
    $where[] = 'status = ?';
    $params[] = $status;
    $types .= 's';
}

if ($category !== '') {
    $where[] = 'category = ?';
    $params[] = $category;
    $types .= 's';
}

$sql = "SELECT * FROM lost_items";
if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY created_at DESC';

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die('Failed to load lost items.');
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$items = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$stmt->close();

function build_query(array $overrides = []): string
{
    $params = array_merge($_GET, $overrides);
    $params = array_filter($params, static fn($v) => $v !== '' && $v !== null);
    return http_build_query($params);
}
?>

<div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
        <h1 class="h2 fw-bold mb-2"><i class="bi bi-search-heart me-2"></i>Lost Items</h1>
        <p>Report lost belongings and track their recovery status around campus.</p>
    </div>
    <div>
        <a href="report.php" class="btn btn-light btn-lg fw-semibold">
            <i class="bi bi-plus-circle me-2"></i>Report Lost Item
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-archive"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Reports</div>
                    <div class="h4 mb-0 fw-bold"><?php echo $stats['total']; ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning-subtle text-warning-emphasis">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="text-muted small">Pending</div>
                    <div class="h4 mb-0 fw-bold"><?php echo $stats['Pending']; ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div>
                    <div class="text-muted small">Found</div>
                    <div class="h4 mb-0 fw-bold"><?php echo $stats['Found']; ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-info-subtle text-info-emphasis">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <div class="text-muted small">Returned</div>
                    <div class="h4 mb-0 fw-bold"><?php echo $stats['Returned']; ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="index.php" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label for="q" class="form-label fw-semibold">Search</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="q" name="q" value="<?php echo e($search); ?>" placeholder="Search by item, location, or reporter...">
                </div>
            </div>
            <div class="col-md-3">
                <label for="category" class="form-label fw-semibold">Category</label>
                <select class="form-select" id="category" name="category">
                    <option value="">All categories</option>
                    <?php foreach ($categoryOptions as $cat): ?>
                        <option value="<?php echo e($cat); ?>" <?php echo $category === $cat ? 'selected' : ''; ?>>
                            <?php echo e($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label fw-semibold">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach ($allowedStatuses as $s): ?>
                        <option value="<?php echo e($s); ?>" <?php echo $status === $s ? 'selected' : ''; ?>>
                            <?php echo e($s); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
        </form>
        <?php if ($search !== '' || $status !== '' || $category !== ''): ?>
            <div class="mt-3">
                <a href="index.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i>Clear filters
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h2 class="h5 mb-0 fw-semibold">Reported Lost Items</h2>
        <span class="badge text-bg-light border"><?php echo count($items); ?> item(s)</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($items)): ?>
            <div class="empty-state">
                <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                <h3 class="h5">No lost items found</h3>
                <p class="mb-3">No reports match your filters, or no items have been reported yet.</p>
                <a href="report.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Report a lost item
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="width: 72px;">Image</th>
                            <th scope="col">Item</th>
                            <th scope="col">Category</th>
                            <th scope="col">Location</th>
                            <th scope="col">Date Lost</th>
                            <th scope="col">Reported By</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end" style="min-width: 210px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($item['image_path']) && file_exists(__DIR__ . '/' . $item['image_path'])): ?>
                                        <img src="<?php echo e($item['image_path']); ?>" alt="<?php echo e($item['item_name']); ?>" class="item-thumb">
                                    <?php else: ?>
                                        <div class="item-thumb-placeholder" aria-label="No image">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?php echo e($item['item_name']); ?></div>
                                    <div class="text-muted small">
                                        <?php
                                            $desc = (string) $item['description'];
                                            if (function_exists('mb_strlen')) {
                                                echo e(mb_strlen($desc) > 60 ? mb_substr($desc, 0, 60) . '...' : $desc);
                                            } else {
                                                echo e(strlen($desc) > 60 ? substr($desc, 0, 60) . '...' : $desc);
                                            }
                                        ?>
                                    </div>
                                </td>
                                <td><?php echo e($item['category']); ?></td>
                                <td><?php echo e($item['location_lost']); ?></td>
                                <td><?php echo e(format_date($item['date_lost'])); ?></td>
                                <td>
                                    <div><?php echo e($item['reporter_name']); ?></div>
                                    <div class="text-muted small"><?php echo e($item['reporter_email']); ?></div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill badge-status <?php echo status_badge_class($item['status']); ?>">
                                        <?php echo e($item['status']); ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Actions for <?php echo e($item['item_name']); ?>">
                                        <a href="view.php?id=<?php echo (int) $item['id']; ?>" class="btn btn-outline-primary" title="View details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="edit.php?id=<?php echo (int) $item['id']; ?>" class="btn btn-outline-secondary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </div>
                                    <div class="btn-group btn-group-sm ms-1">
                                        <button type="button" class="btn btn-outline-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Update status">
                                            <i class="bi bi-check2-square"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><h6 class="dropdown-header">Mark as</h6></li>
                                            <?php foreach ($allowedStatuses as $s): ?>
                                                <li>
                                                    <form method="post" action="update_status.php" class="px-2 py-1">
                                                        <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                                        <input type="hidden" name="status" value="<?php echo e($s); ?>">
                                                        <input type="hidden" name="return_to" value="<?php echo e('index.php' . (build_query() ? '?' . build_query() : '')); ?>">
                                                        <button type="submit" class="dropdown-item rounded <?php echo $item['status'] === $s ? 'active' : ''; ?>">
                                                            <?php echo e($s); ?>
                                                        </button>
                                                    </form>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <form method="post" action="delete.php" class="d-inline ms-1" data-confirm="Are you sure you want to delete this report? This action cannot be undone.">
                                        <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$conn->close();
require_once __DIR__ . '/footer.php';


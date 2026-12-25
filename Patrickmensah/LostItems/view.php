<?php
$pageTitle = 'View Lost Item';
require_once __DIR__ . '/header.php';

$conn = getDBConnection();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    flash('danger', 'Invalid item selected.');
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare('SELECT * FROM lost_items WHERE id = ? LIMIT 1');
if ($stmt === false) {
    flash('danger', 'Could not load the item.');
    header('Location: index.php');
    exit;
}
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$item) {
    $conn->close();
    flash('danger', 'Lost item not found.');
    header('Location: index.php');
    exit;
}

$allowedStatuses = ['Pending', 'Found', 'Returned'];
$imageExists = !empty($item['image_path']) && file_exists(__DIR__ . '/' . $item['image_path']);
?>

<div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php">Lost Items</a></li>
                <li class="breadcrumb-item active" aria-current="page">Item details</li>
            </ol>
        </nav>
        <h1 class="h2 fw-bold mb-0"><?php echo e($item['item_name']); ?></h1>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
        <a href="edit.php?id=<?php echo (int) $item['id']; ?>" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h2 class="h6 mb-0 fw-semibold"><i class="bi bi-image me-2 text-primary"></i>Item Photo</h2>
            </div>
            <div class="card-body">
                <?php if ($imageExists): ?>
                    <img src="<?php echo e($item['image_path']); ?>" alt="<?php echo e($item['item_name']); ?>" class="detail-image">
                <?php else: ?>
                    <div class="border rounded-3 bg-light d-flex flex-column align-items-center justify-content-center text-muted py-5">
                        <i class="bi bi-image fs-1 mb-2"></i>
                        <p class="mb-0">No photo uploaded for this item.</p>
                    </div>
                <?php endif; ?>

                <div class="mt-4">
                    <div class="detail-label">Current status</div>
                    <div class="mt-2">
                        <span class="badge rounded-pill badge-status <?php echo status_badge_class($item['status']); ?> fs-6">
                            <?php echo e($item['status']); ?>
                        </span>
                    </div>
                </div>

                <hr>

                <div class="detail-label mb-2">Update status</div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($allowedStatuses as $s): ?>
                        <form method="post" action="update_status.php">
                            <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                            <input type="hidden" name="status" value="<?php echo e($s); ?>">
                            <input type="hidden" name="return_to" value="view.php?id=<?php echo (int) $item['id']; ?>">
                            <button type="submit" class="btn btn-sm <?php echo $item['status'] === $s ? 'btn-primary' : 'btn-outline-primary'; ?>" <?php echo $item['status'] === $s ? 'disabled' : ''; ?>>
                                <?php echo e($s); ?>
                            </button>
                        </form>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0 fw-semibold"><i class="bi bi-info-circle me-2 text-primary"></i>Item Information</h2>
                <span class="text-muted small">Report #<?php echo (int) $item['id']; ?></span>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="detail-label">Item name</div>
                        <p class="detail-value fw-semibold"><?php echo e($item['item_name']); ?></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Category</div>
                        <p class="detail-value"><?php echo e($item['category']); ?></p>
                    </div>
                    <div class="col-12">
                        <div class="detail-label">Description</div>
                        <p class="detail-value"><?php echo nl2br(e($item['description'])); ?></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Location lost</div>
                        <p class="detail-value">
                            <i class="bi bi-geo-alt text-primary me-1"></i><?php echo e($item['location_lost']); ?>
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Date lost</div>
                        <p class="detail-value">
                            <i class="bi bi-calendar-event text-primary me-1"></i><?php echo e(format_date($item['date_lost'])); ?>
                        </p>
                    </div>
                </div>

                <hr class="my-4">

                <h3 class="h6 fw-semibold mb-3"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Reporter Contact</h3>
                <div class="row g-4">
                    <div class="col-sm-4">
                        <div class="detail-label">Name</div>
                        <p class="detail-value"><?php echo e($item['reporter_name']); ?></p>
                    </div>
                    <div class="col-sm-4">
                        <div class="detail-label">Email</div>
                        <p class="detail-value">
                            <a href="mailto:<?php echo e($item['reporter_email']); ?>"><?php echo e($item['reporter_email']); ?></a>
                        </p>
                    </div>
                    <div class="col-sm-4">
                        <div class="detail-label">Phone</div>
                        <p class="detail-value">
                            <?php if (!empty($item['reporter_phone'])): ?>
                                <a href="tel:<?php echo e($item['reporter_phone']); ?>"><?php echo e($item['reporter_phone']); ?></a>
                            <?php else: ?>
                                <span class="text-muted">Not provided</span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="detail-label">Reported on</div>
                        <p class="detail-value"><?php echo e(format_date($item['created_at'])); ?></p>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Last updated</div>
                        <p class="detail-value"><?php echo e(format_date($item['updated_at'])); ?></p>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <small class="text-muted">Use the status buttons to track recovery progress.</small>
                <form method="post" action="delete.php" class="d-inline" data-confirm="Are you sure you want to delete this report? This action cannot be undone.">
                    <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash me-1"></i>Delete report
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once __DIR__ . '/footer.php';

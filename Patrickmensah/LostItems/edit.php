<?php
$pageTitle = 'Edit Lost Item';
require_once __DIR__ . '/header.php';

$conn = getDBConnection();

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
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

$categories = ['Electronics', 'IDs/Cards', 'Books', 'Bags', 'Clothing', 'Keys', 'Personal Items', 'Other'];
$allowedStatuses = ['Pending', 'Found', 'Returned'];
$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$maxFileSize = 2 * 1024 * 1024;

$errors = [];
$values = [
    'item_name' => (string) $item['item_name'],
    'category' => (string) $item['category'],
    'description' => (string) $item['description'],
    'location_lost' => (string) $item['location_lost'],
    'date_lost' => (string) $item['date_lost'],
    'reporter_name' => (string) $item['reporter_name'],
    'reporter_email' => (string) $item['reporter_email'],
    'reporter_phone' => (string) ($item['reporter_phone'] ?? ''),
    'status' => (string) $item['status'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $default) {
        $values[$key] = trim((string) ($_POST[$key] ?? ''));
    }

    if ($values['item_name'] === '') {
        $errors['item_name'] = 'Item name is required.';
    } elseif (str_length($values['item_name']) > 120) {
        $errors['item_name'] = 'Item name must be 120 characters or less.';
    }

    if ($values['category'] === '') {
        $errors['category'] = 'Please select a category.';
    } elseif (!in_array($values['category'], $categories, true)) {
        $errors['category'] = 'Please select a valid category.';
    }

    if ($values['description'] === '') {
        $errors['description'] = 'Description is required.';
    } elseif (str_length($values['description']) < 10) {
        $errors['description'] = 'Please provide a short description (at least 10 characters).';
    }

    if ($values['location_lost'] === '') {
        $errors['location_lost'] = 'Location is required.';
    }

    if ($values['date_lost'] === '') {
        $errors['date_lost'] = 'Date lost is required.';
    } else {
        $date = DateTime::createFromFormat('Y-m-d', $values['date_lost']);
        $dateErrors = DateTime::getLastErrors();
        $hasDateErrors = is_array($dateErrors) && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0);
        if (!$date || $hasDateErrors) {
            $errors['date_lost'] = 'Please enter a valid date.';
        } else {
            $today = new DateTime('today');
            if ($date > $today) {
                $errors['date_lost'] = 'Date lost cannot be in the future.';
            }
        }
    }

    if ($values['reporter_name'] === '') {
        $errors['reporter_name'] = 'Your name is required.';
    }

    if ($values['reporter_email'] === '') {
        $errors['reporter_email'] = 'Email address is required.';
    } elseif (!filter_var($values['reporter_email'], FILTER_VALIDATE_EMAIL)) {
        $errors['reporter_email'] = 'Please enter a valid email address.';
    }

    if ($values['reporter_phone'] !== '' && !preg_match('/^[0-9+\-\s()]{7,30}$/', $values['reporter_phone'])) {
        $errors['reporter_phone'] = 'Please enter a valid phone number.';
    }

    if (!in_array($values['status'], $allowedStatuses, true)) {
        $errors['status'] = 'Please select a valid status.';
    }

    $removeImage = isset($_POST['remove_image']) && $_POST['remove_image'] === '1';
    $newImagePath = null;
    $oldImagePath = (string) ($item['image_path'] ?? '');

    if (isset($_FILES['image']) && is_array($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['image'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors['image'] = 'Image upload failed. Please try again.';
        } else {
            if ($file['size'] > $maxFileSize) {
                $errors['image'] = 'Image must be 2 MB or smaller.';
            }
            $originalName = (string) $file['name'];
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            if (!in_array($extension, $allowedExtensions, true)) {
                $errors['image'] = 'Only JPG, PNG, GIF, and WEBP images are allowed.';
            }
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : false;
            if ($finfo) {
                finfo_close($finfo);
            }
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if ($mime === false || !in_array($mime, $allowedMimes, true)) {
                $errors['image'] = 'The selected file is not a valid image.';
            }
            if (!isset($errors['image'])) {
                $uploadDir = __DIR__ . '/uploads';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $fileName = 'lost_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
                $destination = $uploadDir . '/' . $fileName;
                if (!move_uploaded_file($file['tmp_name'], $destination)) {
                    $errors['image'] = 'Could not save the uploaded image.';
                } else {
                    $newImagePath = 'uploads/' . $fileName;
                }
            }
        }
    }

    if (empty($errors)) {
        $finalImagePath = $oldImagePath;
        if ($newImagePath !== null) {
            $finalImagePath = $newImagePath;
        } elseif ($removeImage) {
            $finalImagePath = null;
        }

        $sql = "UPDATE lost_items
                SET item_name = ?, category = ?, description = ?, location_lost = ?, date_lost = ?,
                    reporter_name = ?, reporter_email = ?, reporter_phone = ?, image_path = ?, status = ?
                WHERE id = ?";
        $updateStmt = $conn->prepare($sql);
        if ($updateStmt === false) {
            $errors['general'] = 'Could not update the report. Please try again.';
            if ($newImagePath && file_exists(__DIR__ . '/' . $newImagePath)) {
                unlink(__DIR__ . '/' . $newImagePath);
            }
        } else {
            $updateStmt->bind_param(
                'ssssssssssi',
                $values['item_name'],
                $values['category'],
                $values['description'],
                $values['location_lost'],
                $values['date_lost'],
                $values['reporter_name'],
                $values['reporter_email'],
                $values['reporter_phone'],
                $finalImagePath,
                $values['status'],
                $id
            );

            if ($updateStmt->execute()) {
                $updateStmt->close();

                // Remove old image if replaced or explicitly removed
                if ($oldImagePath !== '' && $oldImagePath !== $finalImagePath) {
                    $oldFullPath = __DIR__ . '/' . $oldImagePath;
                    if (file_exists($oldFullPath)) {
                        unlink($oldFullPath);
                    }
                }

                $conn->close();
                flash('success', 'Lost item report updated successfully.');
                header('Location: view.php?id=' . $id);
                exit;
            }

            $errors['general'] = 'Could not update the report. Please try again.';
            $updateStmt->close();
            if ($newImagePath && file_exists(__DIR__ . '/' . $newImagePath)) {
                unlink(__DIR__ . '/' . $newImagePath);
            }
        }
    } else {
        if ($newImagePath && file_exists(__DIR__ . '/' . $newImagePath)) {
            unlink(__DIR__ . '/' . $newImagePath);
        }
    }
}

$currentImageExists = !empty($item['image_path']) && file_exists(__DIR__ . '/' . $item['image_path']);
?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
            <div>
                <h1 class="h2 fw-bold mb-1">Edit Lost Item</h1>
                <p class="text-muted mb-0">Update the details or status of this lost item report.</p>
            </div>
            <a href="view.php?id=<?php echo (int) $id; ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Back to details
            </a>
        </div>

        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-danger" role="alert"><?php echo e($errors['general']); ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body p-4">
                <form action="edit.php?id=<?php echo (int) $id; ?>" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <input type="hidden" name="id" value="<?php echo (int) $id; ?>">

                    <div class="form-section-title"><i class="bi bi-box-seam me-2"></i>Item Details</div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="itemName" class="form-label required">Item name</label>
                            <input type="text" class="form-control <?php echo isset($errors['item_name']) ? 'is-invalid' : ''; ?>" id="itemName" name="item_name" value="<?php echo e($values['item_name']); ?>" required maxlength="120">
                            <?php if (isset($errors['item_name'])): ?><div class="invalid-feedback"><?php echo e($errors['item_name']); ?></div><?php else: ?><div class="invalid-feedback">Please enter the item name.</div><?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label for="category" class="form-label required">Category</label>
                            <select class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>" id="category" name="category" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo e($cat); ?>" <?php echo $values['category'] === $cat ? 'selected' : ''; ?>><?php echo e($cat); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['category'])): ?><div class="invalid-feedback"><?php echo e($errors['category']); ?></div><?php else: ?><div class="invalid-feedback">Please select a category.</div><?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label for="status" class="form-label required">Status</label>
                            <select class="form-select <?php echo isset($errors['status']) ? 'is-invalid' : ''; ?>" id="status" name="status" required>
                                <?php foreach ($allowedStatuses as $s): ?>
                                    <option value="<?php echo e($s); ?>" <?php echo $values['status'] === $s ? 'selected' : ''; ?>><?php echo e($s); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['status'])): ?><div class="invalid-feedback"><?php echo e($errors['status']); ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label required">Description</label>
                        <textarea class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>" id="description" name="description" rows="4" required><?php echo e($values['description']); ?></textarea>
                        <?php if (isset($errors['description'])): ?><div class="invalid-feedback"><?php echo e($errors['description']); ?></div><?php else: ?><div class="invalid-feedback">Please provide a description.</div><?php endif; ?>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="locationLost" class="form-label required">Where was it lost?</label>
                            <input type="text" class="form-control <?php echo isset($errors['location_lost']) ? 'is-invalid' : ''; ?>" id="locationLost" name="location_lost" value="<?php echo e($values['location_lost']); ?>" required maxlength="150">
                            <?php if (isset($errors['location_lost'])): ?><div class="invalid-feedback"><?php echo e($errors['location_lost']); ?></div><?php else: ?><div class="invalid-feedback">Please enter where the item was lost.</div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="dateLost" class="form-label required">Date lost</label>
                            <input type="date" class="form-control <?php echo isset($errors['date_lost']) ? 'is-invalid' : ''; ?>" id="dateLost" name="date_lost" value="<?php echo e($values['date_lost']); ?>" required max="<?php echo date('Y-m-d'); ?>">
                            <?php if (isset($errors['date_lost'])): ?><div class="invalid-feedback"><?php echo e($errors['date_lost']); ?></div><?php else: ?><div class="invalid-feedback">Please select the date the item was lost.</div><?php endif; ?>
                        </div>
                    </div>

                    <div class="form-section-title"><i class="bi bi-person-lines-fill me-2"></i>Contact Information</div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="reporterName" class="form-label required">Your name</label>
                            <input type="text" class="form-control <?php echo isset($errors['reporter_name']) ? 'is-invalid' : ''; ?>" id="reporterName" name="reporter_name" value="<?php echo e($values['reporter_name']); ?>" required maxlength="100">
                            <?php if (isset($errors['reporter_name'])): ?><div class="invalid-feedback"><?php echo e($errors['reporter_name']); ?></div><?php else: ?><div class="invalid-feedback">Please enter your name.</div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="reporterEmail" class="form-label required">Email address</label>
                            <input type="email" class="form-control <?php echo isset($errors['reporter_email']) ? 'is-invalid' : ''; ?>" id="reporterEmail" name="reporter_email" value="<?php echo e($values['reporter_email']); ?>" required maxlength="120">
                            <?php if (isset($errors['reporter_email'])): ?><div class="invalid-feedback"><?php echo e($errors['reporter_email']); ?></div><?php else: ?><div class="invalid-feedback">Please enter a valid email address.</div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="reporterPhone" class="form-label">Phone number <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="tel" class="form-control <?php echo isset($errors['reporter_phone']) ? 'is-invalid' : ''; ?>" id="reporterPhone" name="reporter_phone" value="<?php echo e($values['reporter_phone']); ?>" maxlength="30">
                            <?php if (isset($errors['reporter_phone'])): ?><div class="invalid-feedback"><?php echo e($errors['reporter_phone']); ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="form-section-title"><i class="bi bi-image me-2"></i>Item Photo</div>

                    <?php if ($currentImageExists): ?>
                        <div class="mb-3">
                            <p class="small text-muted mb-2">Current photo:</p>
                            <img src="<?php echo e($item['image_path']); ?>" alt="Current item photo" class="img-thumbnail" style="max-height: 180px;">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="1" id="removeImage" name="remove_image">
                                <label class="form-check-label" for="removeImage">Remove current photo</label>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <label for="itemImage" class="form-label"><?php echo $currentImageExists ? 'Replace photo (optional)' : 'Upload a photo (optional)'; ?></label>
                        <input type="file" class="form-control <?php echo isset($errors['image']) ? 'is-invalid' : ''; ?>" id="itemImage" name="image" accept="image/png,image/jpeg,image/gif,image/webp">
                        <div class="form-text">Accepted formats: JPG, PNG, GIF, WEBP. Max size: 2 MB.</div>
                        <?php if (isset($errors['image'])): ?><div class="invalid-feedback d-block"><?php echo e($errors['image']); ?></div><?php endif; ?>
                        <div id="imagePreviewWrapper" class="mt-3 d-none">
                            <p class="small text-muted mb-2">New photo preview:</p>
                            <img id="imagePreview" src="" alt="Selected image preview" class="img-thumbnail" style="max-height: 220px;">
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                        <a href="view.php?id=<?php echo (int) $id; ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once __DIR__ . '/footer.php';

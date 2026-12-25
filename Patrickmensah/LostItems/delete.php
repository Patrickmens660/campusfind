<?php
session_start();
require_once __DIR__ . '/db.php';

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

$id = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
} else {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
}

if ($id <= 0) {
    flash('danger', 'Invalid item selected.');
    header('Location: index.php');
    exit;
}

$conn = getDBConnection();

// Fetch image path so we can remove the file after deletion
$stmt = $conn->prepare('SELECT image_path FROM lost_items WHERE id = ? LIMIT 1');
if ($stmt === false) {
    $conn->close();
    flash('danger', 'Could not delete the item. Please try again.');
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

$deleteStmt = $conn->prepare('DELETE FROM lost_items WHERE id = ?');
if ($deleteStmt === false) {
    $conn->close();
    flash('danger', 'Could not delete the item. Please try again.');
    header('Location: index.php');
    exit;
}

$deleteStmt->bind_param('i', $id);
if ($deleteStmt->execute()) {
    $deleteStmt->close();
    $conn->close();

    $imagePath = (string) ($item['image_path'] ?? '');
    if ($imagePath !== '') {
        $fullPath = __DIR__ . '/' . $imagePath;
        $uploadsDir = realpath(__DIR__ . '/uploads');
        $realFile = realpath($fullPath);
        // Only delete files inside the uploads folder
        if ($realFile !== false && $uploadsDir !== false && strpos($realFile, $uploadsDir) === 0 && file_exists($realFile)) {
            unlink($realFile);
        }
    }

    flash('success', 'Lost item report deleted successfully.');
    header('Location: index.php');
    exit;
}

$deleteStmt->close();
$conn->close();
flash('danger', 'Could not delete the item. Please try again.');
header('Location: index.php');
exit;

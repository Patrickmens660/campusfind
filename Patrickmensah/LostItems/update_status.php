<?php
session_start();
require_once __DIR__ . '/db.php';

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$status = trim((string) ($_POST['status'] ?? ''));
$allowedStatuses = ['Pending', 'Found', 'Returned'];

$returnTo = trim((string) ($_POST['return_to'] ?? 'index.php'));
// Allow only local redirects within this module
if ($returnTo === '' || preg_match('/^[a-zA-Z0-9_\/.\-?=&%]+$/', $returnTo) !== 1 || strpos($returnTo, '://') !== false || strpos($returnTo, '//') === 0) {
    $returnTo = 'index.php';
}

if ($id <= 0 || !in_array($status, $allowedStatuses, true)) {
    flash('danger', 'Invalid status update request.');
    header('Location: ' . $returnTo);
    exit;
}

$conn = getDBConnection();
$stmt = $conn->prepare('UPDATE lost_items SET status = ? WHERE id = ?');
if ($stmt === false) {
    $conn->close();
    flash('danger', 'Could not update the status. Please try again.');
    header('Location: ' . $returnTo);
    exit;
}

$stmt->bind_param('si', $status, $id);
if ($stmt->execute() && $stmt->affected_rows >= 0) {
    $stmt->close();
    $conn->close();
    flash('success', 'Item status updated to "' . $status . '".');
    header('Location: ' . $returnTo);
    exit;
}

$stmt->close();
$conn->close();
flash('danger', 'Could not update the status. Please try again.');
header('Location: ' . $returnTo);
exit;

<?php

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

require_once __DIR__ . '/../config/database.php';

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

function getCurrentUserId(): int
{
    $sessionUserId = $_SESSION['user_id'] ?? null;
    return is_numeric($sessionUserId) ? (int) $sessionUserId : 1;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = getDatabaseConnection();
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($method === 'GET') {
        $search = trim($_GET['search'] ?? '');
        $category = trim($_GET['category'] ?? '');
        $status = trim($_GET['status'] ?? '');

        $sql = 'SELECT fi.*, u.full_name AS reporter_name
                FROM found_items fi
                LEFT JOIN users u ON u.id = fi.reporter_id
                WHERE 1 = 1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (fi.title LIKE :search OR fi.description LIKE :search OR fi.location LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }
        if ($category !== '' && $category !== 'All') {
            $sql .= ' AND fi.category = :category';
            $params['category'] = $category;
        }
        if ($status !== '' && $status !== 'All') {
            $sql .= ' AND fi.status = :status';
            $params['status'] = $status;
        }

        $sql .= ' ORDER BY fi.created_at DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        respond(200, ['success' => true, 'items' => $stmt->fetchAll()]);
    }

    if ($method === 'POST') {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $foundDate = trim($_POST['found_date'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $status = trim($_POST['status'] ?? 'Available');

        if ($title === '' || $category === '' || $location === '' || $foundDate === '' || $description === '') {
            respond(422, ['success' => false, 'message' => 'Please complete all required fields.']);
        }

        $imagePath = null;
        if (!empty($_FILES['image']['name'])) {
            $upload = $_FILES['image'];
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            $extension = strtolower(pathinfo($upload['name'], PATHINFO_EXTENSION));

            if ($upload['error'] !== UPLOAD_ERR_OK) {
                respond(422, ['success' => false, 'message' => 'The image could not be uploaded.']);
            }
            if (!in_array($upload['type'], $allowedTypes, true) || !in_array($extension, $allowedExtensions, true)) {
                respond(422, ['success' => false, 'message' => 'Only JPG, PNG, and WEBP images are allowed.']);
            }
            if ($upload['size'] > 5 * 1024 * 1024) {
                respond(422, ['success' => false, 'message' => 'The image must be 5 MB or smaller.']);
            }

            $uploadDirectory = __DIR__ . '/../uploads';
            if (!is_dir($uploadDirectory)) {
                mkdir($uploadDirectory, 0775, true);
            }

            $filename = 'found-' . bin2hex(random_bytes(8)) . '.' . $extension;
            if (!move_uploaded_file($upload['tmp_name'], $uploadDirectory . '/' . $filename)) {
                respond(500, ['success' => false, 'message' => 'The image could not be saved.']);
            }
            $imagePath = 'uploads/' . $filename;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO found_items
                (reporter_id, title, category, location, found_date, description, status, image_path)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            getCurrentUserId(),
            $title,
            $category,
            $location,
            $foundDate,
            $description,
            $status,
            $imagePath,
        ]);

        respond(201, ['success' => true, 'message' => 'Found item reported successfully.', 'id' => $pdo->lastInsertId()]);
    }

    if ($method === 'PATCH' || $method === 'PUT') {
        parse_str(file_get_contents('php://input'), $input);
        $id = (int) ($input['id'] ?? $_GET['id'] ?? 0);
        $allowedStatuses = ['Available', 'Claimed', 'Returned'];

        if ($id < 1 || !in_array($input['status'] ?? '', $allowedStatuses, true)) {
            respond(422, ['success' => false, 'message' => 'Invalid item or status.']);
        }

        $stmt = $pdo->prepare('UPDATE found_items SET status = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$input['status'], $id]);

        respond(200, ['success' => true, 'message' => 'Item status updated.']);
    }

    if ($method === 'DELETE') {
        parse_str(file_get_contents('php://input'), $input);
        $id = (int) ($input['id'] ?? $_GET['id'] ?? 0);

        if ($id < 1) {
            respond(422, ['success' => false, 'message' => 'Invalid item.']);
        }

        $stmt = $pdo->prepare('SELECT image_path FROM found_items WHERE id = ?');
        $stmt->execute([$id]);
        $item = $stmt->fetch();

        if (!$item) {
            respond(404, ['success' => false, 'message' => 'Item not found.']);
        }

        $stmt = $pdo->prepare('DELETE FROM found_items WHERE id = ?');
        $stmt->execute([$id]);

        if (!empty($item['image_path'])) {
            $file = __DIR__ . '/../' . $item['image_path'];
            if (is_file($file)) {
                unlink($file);
            }
        }

        respond(200, ['success' => true, 'message' => 'Found item deleted.']);
    }

    respond(405, ['success' => false, 'message' => 'Method not allowed.']);
} catch (Throwable $exception) {
    respond(500, ['success' => false, 'message' => 'A server error occurred.', 'detail' => $exception->getMessage()]);
}

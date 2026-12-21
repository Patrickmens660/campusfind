<?php
// CampusFind - Claims Management API
// Member 5 implementation

header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only authenticated reviewers or administrators may access this API.
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['user_role']) ||
    !in_array($_SESSION['user_role'], ['admin', 'reviewer'], true)
) {
    http_response_code(403);

    echo json_encode([
        'success' => false,
        'message' => 'You are not authorised to manage claims.'
    ]);

    exit;
}

require_once __DIR__ . '/../ANDY KOFI ESHUN BC-ITS-24-186/config/database.php';

try {
    $pdo = getDatabaseConnection();

    // Retrieve all submitted claims for authorised reviewers.
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $statement = $pdo->prepare(
            "SELECT
                claims.id,
                users.full_name AS student_name,
                found_items.title AS item_title,
                claims.claim_details,
                claims.created_at,
                claims.status
             FROM claims
             INNER JOIN users
                ON claims.user_id = users.id
             INNER JOIN found_items
                ON claims.item_id = found_items.id
             ORDER BY claims.created_at DESC"
        );

        $statement->execute();

        echo json_encode([
            'success' => true,
            'claims' => $statement->fetchAll()
        ]);

        exit;
    }
    // Process claim approval or rejection.
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Invalid request data.'
            ]);

            exit;
        }

        $claimId = $input['claim_id'] ?? null;
        $decision = $input['decision'] ?? '';

        if (
            !is_numeric($claimId) ||
            (int) $claimId <= 0 ||
            !in_array($decision, ['Approved', 'Rejected'], true)
        ) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Invalid claim ID or decision.'
            ]);

            exit;
        }

        $pdo->beginTransaction();

        // Find the pending claim.
        $check = $pdo->prepare(
            "SELECT item_id
             FROM claims
             WHERE id = :claim_id AND status = 'Pending'
             FOR UPDATE"
        );

        $check->execute([
            ':claim_id' => (int) $claimId
        ]);

        $claim = $check->fetch();

        if (!$claim) {
            $pdo->rollBack();

            http_response_code(404);

            echo json_encode([
                'success' => false,
                'message' => 'Claim not found or already reviewed.'
            ]);

            exit;
        }
        // Prevent approval if another claim has already claimed the item.
        if ($decision === 'Approved') {

            $itemCheck = $pdo->prepare(
                "SELECT status
                 FROM found_items
                 WHERE id = :item_id
                 FOR UPDATE"
            );

            $itemCheck->execute([
                ':item_id' => $claim['item_id']
            ]);

            $item = $itemCheck->fetch();

            if (!$item || $item['status'] !== 'Available') {

                $pdo->rollBack();

                http_response_code(409);

                echo json_encode([
                    'success' => false,
                    'message' => 'This item is no longer available for approval.'
                ]);

                exit;
            }
        }

        // Update the claim decision.
        $update = $pdo->prepare(
            "UPDATE claims
             SET status = :status
             WHERE id = :claim_id"
        );

        $update->execute([
            ':status' => $decision,
            ':claim_id' => (int) $claimId
        ]);

        // If approved, mark the found item as claimed.
        if ($decision === 'Approved') {

            $itemUpdate = $pdo->prepare(
                "UPDATE found_items
                 SET status = 'Claimed'
                 WHERE id = :item_id"
            );

            $itemUpdate->execute([
                ':item_id' => $claim['item_id']
            ]);
            // Reject other pending claims for the same item.
            $otherClaims = $pdo->prepare(
                "UPDATE claims
                 SET status = 'Rejected'
                 WHERE item_id = :item_id
                 AND id != :claim_id
                 AND status = 'Pending'"
            );

            $otherClaims->execute([
                ':item_id' => $claim['item_id'],
                ':claim_id' => (int) $claimId
            ]);
        }

        $pdo->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Claim ' . strtolower($decision) . ' successfully.'
        ]);

        exit;
    }

    // Reject unsupported request methods.
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed.'
    ]);

    exit;
} catch (Throwable $error) {

    // Roll back any unfinished database transaction.
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'A server error occurred.'
    ]);
}

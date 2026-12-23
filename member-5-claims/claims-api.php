
<?php
// CampusFind - Claims Management API
// Member 5 implementation

header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../ANDY KOFI ESHUN BC-ITS-24-186/config/database.php';

try {
    $pdo = getDatabaseConnection();


    // GET: Retrieve items or the student's claims
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        // Retrieve the student's own claims
        if (($_GET['action'] ?? '') === 'my_claims') {

            if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
                http_response_code(401);

                echo json_encode([
                    'success' => false,
                    'message' => 'Please log in to view your claims.'
                ]);

                exit;
            }

            $userId = (int) $_SESSION['user_id'];

            $statement = $pdo->prepare(
                "SELECT
                claims.id,
                found_items.title AS item_title,
                claims.created_at,
                claims.status
             FROM claims
             INNER JOIN found_items
                ON claims.item_id = found_items.id
             WHERE claims.user_id = :user_id
             ORDER BY claims.created_at DESC"
            );

            $statement->execute([
                ':user_id' => $userId
            ]);

            echo json_encode([
                'success' => true,
                'claims' => $statement->fetchAll()
            ]);

            exit;
        }

        // Retrieve available found items
        $statement = $pdo->prepare(
            "SELECT id, title
         FROM found_items
         WHERE status = 'Available'
         ORDER BY created_at DESC"
        );

        $statement->execute();

        echo json_encode([
            'success' => true,
            'items' => $statement->fetchAll()
        ]);

        exit;
    }


    // POST: Submit a new claim
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Require a logged-in student
        if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Please log in before submitting a claim.'
            ]);

            exit;
        }

        $userId = (int) $_SESSION['user_id'];

        $input = json_decode(file_get_contents('php://input'), true);

        $itemId = $input['item_id'] ?? null;
        $claimDetails = trim($input['claim_details'] ?? '');

        // Validate the submitted information
        if (!is_numeric($itemId) || (int) $itemId <= 0 || $claimDetails === '') {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Please select an item and provide claim details.'
            ]);

            exit;
        }

        // Check that the selected item is still available
        $itemCheck = $pdo->prepare(
            "SELECT id FROM found_items
             WHERE id = :item_id AND status = 'Available'"
        );

        $itemCheck->execute([
            ':item_id' => (int) $itemId
        ]);

        if (!$itemCheck->fetch()) {
            http_response_code(404);

            echo json_encode([
                'success' => false,
                'message' => 'The selected item is unavailable.'
            ]);

            exit;
        }

        // Save the claim
        $insert = $pdo->prepare(
            "INSERT INTO claims (user_id, item_id, claim_details)
             VALUES (:user_id, :item_id, :claim_details)"
        );

        $insert->execute([
            ':user_id' => $userId,
            ':item_id' => (int) $itemId,
            ':claim_details' => $claimDetails
        ]);

        http_response_code(201);

        echo json_encode([
            'success' => true,
            'message' => 'Your claim has been submitted successfully.',
            'claim_id' => $pdo->lastInsertId()
        ]);

        exit;
    }

    // Reject unsupported request methods
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed.'
    ]);
} catch (PDOException $error) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'A database error occurred.'
    ]);
}

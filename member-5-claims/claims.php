<?php
// CampusFind - Claims Management Module
// Member 5 implementation

$pageTitle = "CampusFind | Claims Management";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="claims.css">
</head>

<body>
<?php $cf_base = '../'; include __DIR__ . '/../shared-sidebar.php'; ?>

    <header>
        <h1>CampusFind</h1>
        <p>Campus Lost and Found Management System</p>
    </header>

    <main class="container">

        <section class="page-intro">
            <h2>Claims Management</h2>

            <p>
                Submit a claim for an item you believe belongs to you
                and monitor the progress of your submission.
            </p>
        </section>

        <section class="claim-form-section">
            <h3>Submit a Claim</h3>

            <form id="claimForm">

                <div class="form-group">
                    <label for="item">Select Found Item</label>
                    <select id="item" name="item" required>
                        <option value="">Choose an item</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="claimDetails">Why do you believe this item belongs to you?</label>

                    <textarea
                        id="claimDetails"
                        name="claimDetails"
                        rows="5"
                        placeholder="Describe the item and provide details that can help verify your ownership..."
                        required></textarea>
                </div>

                <button type="submit">Submit Claim</button>

            </form>
        </section>

        <section class="my-claims-section">
            <h3>My Claims</h3>

            <table>
                <thead>
                    <tr>
                        <th>Claim ID</th>
                        <th>Item</th>
                        <th>Date Submitted</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="claimsTableBody">
                    <tr>
                        <td colspan="4">No claims submitted yet.</td>
                    </tr>
                </tbody>
            </table>
        </section>

    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> CampusFind. All rights reserved.</p>
    </footer>
    <script src="claims.js"></script>

</body>

</html>
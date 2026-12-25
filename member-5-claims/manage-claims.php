<?php
// CampusFind - Claims Review
// Member 5 implementation
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CampusFind | Manage Claims</title>

    <link rel="stylesheet" href="manage-claims.css">
</head>

<body>
<?php $cf_base = '../'; include __DIR__ . '/../shared-sidebar.php'; ?>

    <div class="container">

        <h1>Manage Claims</h1>

        <p>Review and manage student claims for found items.</p>

        <table>
            <thead>
                <tr>
                    <th>Claim ID</th>
                    <th>Student</th>
                    <th>Found Item</th>
                    <th>Claim Details</th>
                    <th>Date Submitted</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody id="manageClaimsTableBody">
                <tr>
                    <td colspan="7">Loading claims...</td>
                </tr>
            </tbody>
        </table>

    </div>
    <script src="manage-claims.js"></script>

</body>

</html>
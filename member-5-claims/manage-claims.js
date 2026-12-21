// CampusFind - Claims Review
// Member 5 implementation

const claimsTableBody = document.getElementById("manageClaimsTableBody");

// Load submitted claims
function loadClaims() {

    fetch("manage-claims-api.php")
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {

            claimsTableBody.innerHTML = "";

            if (!data.success) {
                const row = document.createElement("tr");
                const cell = document.createElement("td");

                cell.colSpan = 7;
                cell.textContent = data.message;

                row.appendChild(cell);
                claimsTableBody.appendChild(row);

                return;
            }

            if (data.claims.length === 0) {
                const row = document.createElement("tr");
                const cell = document.createElement("td");

                cell.colSpan = 7;
                cell.textContent = "No claims have been submitted yet.";

                row.appendChild(cell);
                claimsTableBody.appendChild(row);

                return;
            }

            data.claims.forEach(function (claim) {

                const row = document.createElement("tr");

                const values = [
                    claim.id,
                    claim.student_name,
                    claim.item_title,
                    claim.claim_details,
                    claim.created_at,
                    claim.status
                ];

                values.forEach(function (value) {
                    const cell = document.createElement("td");
                    cell.textContent = value;
                    row.appendChild(cell);
                });

                const actionCell = document.createElement("td");

                if (claim.status === "Pending") {

                    const approveButton = document.createElement("button");
                    approveButton.textContent = "Approve";
                    approveButton.className = "approve-btn";

                    approveButton.addEventListener("click", function () {
                        updateClaim(claim.id, "Approved");
                    });

                    const rejectButton = document.createElement("button");
                    rejectButton.textContent = "Reject";
                    rejectButton.className = "reject-btn";

                    rejectButton.addEventListener("click", function () {
                        updateClaim(claim.id, "Rejected");
                    });

                    actionCell.appendChild(approveButton);
                    actionCell.appendChild(rejectButton);

                } else {
                    actionCell.textContent = "Reviewed";
                }

                row.appendChild(actionCell);
                claimsTableBody.appendChild(row);

            });

        })
        .catch(function (error) {
            console.error("Error loading claims:", error);
            claimsTableBody.textContent = "Unable to load claims.";
        });
}


// Approve or reject a claim
function updateClaim(claimId, decision) {

    const confirmed = confirm(
        "Are you sure you want to " + decision.toLowerCase() + " this claim?"
    );

    if (!confirmed) {
        return;
    }

    fetch("manage-claims-api.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            claim_id: claimId,
            decision: decision
        })
    })
    .then(function (response) {
        return response.json();
    })
    .then(function (data) {

        alert(data.message);

        if (data.success) {
            loadClaims();
        }

    })
    .catch(function (error) {
        console.error("Error updating claim:", error);
        alert("Unable to update the claim.");
    });

}


// Load claims when the page opens
loadClaims();

// CampusFind - Claims Management
// Member 5 implementation

// Load available found items from the database
const itemSelect = document.getElementById("item");

fetch("claims-api.php")
    .then(function (response) {
        return response.json();
    })
    .then(function (data) {
        if (data.success) {
            data.items.forEach(function (item) {
                const option = document.createElement("option");

                option.value = item.id;
                option.textContent = item.title;

                itemSelect.appendChild(option);
            });
        } else {
            alert("Unable to load found items.");
        }
    })
    .catch(function (error) {
        console.error("Error loading found items:", error);
        alert("Could not connect to the server.");
    });

// Handle claim form submission
const claimForm = document.getElementById("claimForm");

claimForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const selectedItem = itemSelect.value;
    const claimDetails = document.getElementById("claimDetails").value.trim();

    if (selectedItem === "") {
        alert("Please select a found item.");
        return;
    }

    if (claimDetails === "") {
        alert("Please explain why you believe the item belongs to you.");
        return;
    }

    
    // Send the claim to the PHP backend
    fetch("claims-api.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            item_id: selectedItem,
            claim_details: claimDetails
        })
    })
    .then(function (response) {
        return response.json();
    })
    .then(function (data) {
        alert(data.message);

        if (data.success) {
            claimForm.reset();
        }
    })
    .catch(function (error) {
        console.error("Claim submission error:", error);
        alert("Unable to submit your claim. Please try again.");
    });
    

});

// Load and display the student's claims
function loadMyClaims() {

    fetch("claims-api.php?action=my_claims")
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {

            const claimsTableBody = document.getElementById("claimsTableBody");

            claimsTableBody.innerHTML = "";

            if (!data.success) {
                claimsTableBody.innerHTML = `
                    <tr>
                        <td colspan="4">${data.message}</td>
                    </tr>
                `;
                return;
            }

            if (data.claims.length === 0) {
                claimsTableBody.innerHTML = `
                    <tr>
                        <td colspan="4">You have not submitted any claims yet.</td>
                    </tr>
                `;
                return;
            }

            data.claims.forEach(function (claim) {

                const row = document.createElement("tr");

                row.innerHTML = `
                    <td>${claim.id}</td>
                    <td></td>
                    <td>${claim.created_at}</td>
                    <td>${claim.status}</td>
                `;

                row.children[1].textContent = claim.item_title;

                claimsTableBody.appendChild(row);

            });

        })
        .catch(function (error) {
            console.error("Error loading claims:", error);
        });
}

// Load claims when the page opens
loadMyClaims();


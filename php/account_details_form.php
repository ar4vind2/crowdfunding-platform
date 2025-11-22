<?php
// Start a session (if not already started)
session_start();

// Check if the user is logged in
if (isset($_SESSION["loggedin_username"])) {
    $username = $_SESSION["loggedin_username"];
} else {
    // User is not logged in, redirect to the login page
    header("Location: http://localhost/crowdfunding/php/logfrm.php");
    exit();
}

// Debugging: Check if campaign_id is set in the session
if (isset($_SESSION['campaign_id']) && !empty($_SESSION['campaign_id'])) {
    $cmp_id = $_SESSION['campaign_id']; // Set campaign ID from session
} else {
    // If campaign_id is not set, handle the error or redirect
    echo "Error: Campaign ID is not set in the session.";
    header("Location: http://localhost/crowdfunding/php/userdashadv.php"); // Redirect to dashboard
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Enter Account Details</title>
    <link rel="stylesheet" type="text/css" href="http://localhost/crowdfunding/css/campcreation.css">
    <script>
        // JavaScript function to validate bank account details
        function validateBankAccount() {
            // Get input values
            var bankName = document.getElementById("bank_name").value.trim();
            var accountHolderName = document.getElementById("account_holder_name").value.trim();
            var accountNumber = document.getElementById("account_number").value.trim();
            var accountConfirm = document.getElementById("account_confirm").value.trim();
            var ifscCode = document.getElementById("routing_number").value.trim();
            
            // Validate Bank Name
            if (bankName === "") {
                alert("Bank Name is required.");
                return false;
            }

            // Validate Account Holder's Name
            if (accountHolderName === "") {
                alert("Account Holder's Name is required.");
                return false;
            }

            // Validate Account Number (numeric check and length check, assuming 10-12 digits as an example)
            if (accountNumber === "") {
                alert("Account Number is required.");
                return false;
            } else if (!/^\d{10,12}$/.test(accountNumber)) {
                alert("Account Number must be numeric and between 10 to 12 digits.");
                return false;
            }

            // Validate Confirm Account Number
            if (accountConfirm === "") {
                alert("Please confirm your Account Number.");
                document.getElementById("account_confirm").focus();
                return false;
            } else if (accountNumber !== accountConfirm) {
                alert("Account numbers do not match.");
                document.getElementById("account_confirm").focus();
                return false;
            }

            // Validate Routing Number (SWIFT or numeric check, as applicable)
            if (ifscCode !== "" && !/^[a-zA-Z0-9]{11}$/.test(ifscCode)) {
                alert("IFSC code must be alphanumeric and must contain 11 characters.");
                return false;
            }

            // If all validations pass
            return true;
        }

        function cancelCampaign() {
            if (confirm("Are you sure you want to cancel the campaign creation?")) {
                window.location.href = 'http://localhost/crowdfunding/php/cancel_campaign.php';
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <form method="post" action="http://localhost/crowdfunding/php/process_account_details.php" onsubmit="return validateBankAccount();">
            <h2>Bank Account Details for Fund Withdrawal</h2>

            <input type="hidden" name="name" value="<?php echo htmlspecialchars($username); ?>">

            <label for="bank_name">Bank Name:</label>
            <input type="text" id="bank_name" name="bank_name" required><br><br>

            <label for="account_holder_name">Account Holder's Name:</label>
            <input type="text" id="account_holder_name" name="account_holder_name" required><br><br>

            <label for="account_number">Account Number:</label>
            <input type="text" id="account_number" name="account_number" required><br><br>

            <label for="account_confirm">Confirm Account Number:</label>
            <input type="text" id="account_confirm" name="account_confirm" required><br><br>

            <label for="routing_number">IFSC code:</label>
            <input type="text" id="routing_number" name="routing_number"><br><br>

            <div class="button-container">
                <button type="Submit">Submit</button>
                <button type="button" onclick="cancelCampaign()">Cancel</button>
            </div>
        </form>
    </div>
</body>
</html>

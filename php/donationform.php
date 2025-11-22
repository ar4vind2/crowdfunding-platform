<?php
// Database connection parameters
$host = "localhost";
$port = "5432";
$dbname = "crowdfunding_db";
$user = "postgres";
$password = "venda";

// Connect to PostgreSQL database
$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Connection failed: " . pg_last_error());
}
session_start();

if (isset($_SESSION['loggedin_username'])) {
    $username = $_SESSION['loggedin_username'];
} else {
    // Redirect to the login page or show an error message
    header("Location: http://localhost/crowdfunding/php/logfrm.php");
    exit();
}

if (isset($_POST['donate'])) {
    $id_to_donate = $_POST['id'];

    // Fetch campaign details
    $query = "SELECT * FROM campaign WHERE campaign_id = '$id_to_donate'";
    $result = pg_query($conn, $query);
    if ($result && pg_num_rows($result) > 0) {
        $row = pg_fetch_assoc($result);
        $title = $row['title'];
    } else {
        echo "Campaign not found.";
        exit;
    }

    // Fetch account number related to the campaign
    $account_query = "SELECT account_number FROM account_details WHERE cmp_id = '$id_to_donate'";
    $account_result = pg_query($conn, $account_query);
    if ($account_result && pg_num_rows($account_result) > 0) {
        $account_row = pg_fetch_assoc($account_result);
        $account_number = $account_row['account_number'];
    } else {
        echo "Account details not found.";
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FUNDIFY.com</title>
    <link rel="stylesheet" type="text/css" href="http://localhost/crowdfunding/css/donation.css">
<script>
    function validateForm() {
        var donationAmount = document.querySelector("[name='damount']").value;
        var paymentMethod = document.querySelector("[name='paymethod']").value;

        if (donationAmount === "") {
            alert("Please enter the donation amount.");
            return false;
        }

        if (paymentMethod === "") {
            alert("Please choose a payment method.");
            return false;
        }

        return true;
    }
</script>

</head>
<body>
    <div class="container">
    <form method="post" action="http://localhost/crowdfunding/php/donation.php" onsubmit="return validateForm()">
        <h1>Donating to <?php echo $title; ?></h1>
        <p>Account Number: <?php echo htmlspecialchars($account_number); ?></p>
        <img src="http://localhost/crowdfunding/images/donate.gif" alt="donate">
        <br>
        
        <input type="hidden" name="uname" value="<?php echo htmlspecialchars($username); ?>">
        <input type="hidden" name="cmp_id" value="<?php echo htmlspecialchars($id_to_donate); ?>">
        <input type="hidden" name="title" value="<?php echo htmlspecialchars($title); ?>">
        <input type="hidden" name="account_number" value="<?php echo htmlspecialchars($account_number); ?>">

        <label for="damount">Amount:</label>
        <input type="text" name="damount"><br><br>

        <label for="paymethod">Payment Method:</label>
        <select id="paymethod" name="paymethod">
            <option value="" selected>-Choose a method-</option>
            <option value="upi">UPI</option>
            <option value="credit/debit/atm">Credit/Debit/ATM card</option>
            <option value="Netbanking">Netbanking</option>
            <option value="gpay">Gpay</option>
        </select>

        <div class="button-container">
            <button type="Submit">Donate</button>
        </div>    
    </div>
     </form>
     </body>
</html>

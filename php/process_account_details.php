<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session management
session_start();

// Check if campaign_id is set in the session and is a valid integer
if (isset($_SESSION['campaign_id']) && is_numeric($_SESSION['campaign_id'])) {
    $cmp_id = $_SESSION['campaign_id'];
    echo "Campaign ID: " . htmlspecialchars($cmp_id) . "<br>";
} else {
    // Handle the case where campaign_id is not set or invalid
    echo "Error: campaign_id is not set in the session or is invalid.";
    header("Location: http://localhost/crowdfunding/php/userdashadv.php");
    exit();
}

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
} else {
    echo "Database connection successful.<br>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data and validate non-empty
    $username = $_POST["name"];
    $bank_name = $_POST["bank_name"];
    $account_holder_name = $_POST["account_holder_name"];
    $account_number = $_POST["account_number"];
    $ifsc = $_POST["routing_number"];

    echo "Form data: $username, $bank_name, $account_holder_name, $account_number, $ifsc<br>";

    // Debugging: Check if all fields are set
    if (!empty($username) && !empty($bank_name) && !empty($account_holder_name) && !empty($account_number)) {
        // Insert account details into the database
        $sql = "INSERT INTO account_details (username, bank_name, account_holder_name, account_number, ifsc_code, cmp_id)
                VALUES ($1, $2, $3, $4, $5, $6)";

        $result = pg_query_params($conn, $sql, array($username, $bank_name, $account_holder_name, $account_number, $ifsc, $cmp_id));

        if ($result) {
            echo "Account details inserted successfully.<br>";

            // Update the campaign status to 'Pending'
            $update_sql = "UPDATE campaign SET campaign_status = 'Pending' WHERE campaign_id = $1";
            $update_result = pg_query_params($conn, $update_sql, array($cmp_id));

            if ($update_result) {
                echo "Campaign status updated successfully.<br>";
                // Output JavaScript for success message and redirect
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                echo "<script type='text/javascript'>
                Swal.fire({
                    title: 'Success!',
                    text: 'Account Details Submitted Successfully. Your campaign is now pending approval.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'http://localhost/crowdfunding/php/userdashadv.php';
                    }
                });
              </script>";
            } else {
                echo "Error updating campaign status: " . pg_last_error($conn);
            }
        } else {
            echo "Error adding account details: " . pg_last_error($conn);
        }
    } else {
        echo "Error: All fields are required.";
    }
} else {
    echo "Invalid request method.";
}

// Close database connection
pg_close($conn);
?>

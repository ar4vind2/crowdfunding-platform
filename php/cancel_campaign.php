<?php
session_start();

// Check if the user is logged in
if (isset($_SESSION["loggedin_username"])) {
    $username = $_SESSION["loggedin_username"];
} else {
    // User is not logged in, redirect to the login page
    header("Location: http://localhost/crowdfunding/php/logfrm.php");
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
    echo "Failed to connect to the database.";
    exit();
}

// Check if there is a campaign in draft status to delete
if (isset($_SESSION['campaign_id']) && !empty($_SESSION['campaign_id'])) {
    $campaign_id = $_SESSION['campaign_id'];

    // Validate that $campaign_id is a number
    if (is_numeric($campaign_id)) {
        // SQL statement to delete the campaign in 'Draft' status
        $delete_sql = "DELETE FROM campaign WHERE campaign_id = $1 AND campaign_status = 'Draft'";
        $result = pg_query_params($conn, $delete_sql, array($campaign_id));

        if ($result) {
            // Unset the campaign ID from the session
            unset($_SESSION['campaign_id']);

            // Show success message and redirect
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script type='text/javascript'>
            Swal.fire({
                title: 'Campaign Cancelled',
                text: 'Your campaign has been successfully cancelled.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Force reload of the dashboard page without cached data
                    window.location.href = 'http://localhost/crowdfunding/php/userdashadv.php?nocache=' + new Date().getTime();
                } else {
                    window.location.href = 'http://localhost/crowdfunding/php/userdashadv.php?nocache=' + new Date().getTime();
                }
            });
          </script>";
        } else {
            echo "Error cancelling campaign: " . pg_last_error($conn);
        }
    } else {
        // Handle the case where campaign_id is not a valid integer
        echo "Error: Invalid campaign ID.";
    }
} else {
    // No campaign ID found in session or it is empty, redirect to dashboard
    header("Location: http://localhost/crowdfunding/php/userdashadv.php");
    exit();
}

// Close database connection
pg_close($conn);
?>

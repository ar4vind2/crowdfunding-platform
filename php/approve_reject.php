<?php
// approve_reject.php

// Database connection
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

if (isset($_POST['campaign_id']) && isset($_POST['action'])) {
    $campaign_id = $_POST['campaign_id'];
    $action = $_POST['action']; // either 'approve' or 'reject'

    // Update campaign status based on action
    $new_status = $action === 'approve' ? 'Active' : 'Rejected';

    $query = "UPDATE campaign SET campaign_status = $1 WHERE campaign_id = $2";
    $result = pg_query_params($conn, $query, array($new_status, $campaign_id));

    if ($result) {
        echo "Campaign status updated to " . $new_status;
    } else {
        echo "Error updating campaign status: " . pg_last_error();
    }

    pg_free_result($result);
} else {
    echo "Invalid request.";
}

// Close the connection
pg_close($conn);
?>

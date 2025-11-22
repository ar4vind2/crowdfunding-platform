<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection parameters
$host = "localhost";
$port = "5432";
$dbname = "crowdfunding_db";
$user = "postgres";
$password = "venda";

// Connect to PostgreSQL database
$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Failed to connect to the database: " . pg_last_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    // Start a session
    session_start();

    // Retrieve form data
    $uname = $_POST["username"];
    $title = $_POST["title"];
    $description = $_POST["desc"];
    $category= $_POST["category"];
    $fund_target= $_POST["fundt"];
    $end_date = $_POST["end_date"];
    $images = $_FILES['rel_img'];
    $legal = $_FILES['leg_img'];

    // Process image data
    $image_data = null;
    if (isset($images) && $images['error'] == 0) {
        $image_data = file_get_contents($images['tmp_name']);
        $image_data = pg_escape_bytea($conn, $image_data);
    }

    // Process legal image data
    $legal_image_data = null;
    if (isset($legal) && $legal['error'] == 0) {
        $legal_image_data = file_get_contents($legal['tmp_name']);
        $legal_image_data = pg_escape_bytea($conn, $legal_image_data);
    }

    // SQL statement for inserting data into the database
    $sql = "INSERT INTO campaign (title,description,category,fundtarget,camp_end_date,image_videos,username,legal_img,camp_start_date,campaign_status)
            VALUES ($2, $3, $4, $5, $6, $7, $1, $8, CURRENT_DATE, 'Draft') RETURNING campaign_id";

    // Execute SQL query
    $result = pg_query_params($conn, $sql, array($uname, $title, $description, $category, $fund_target, $end_date, $image_data, $legal_image_data));

    if ($result) {
        // Fetch the newly created campaign ID
        $campaign = pg_fetch_assoc($result);
        $campaign_id = $campaign['campaign_id'];

        // Set campaign ID in session
        $_SESSION['campaign_id'] = $campaign_id;

        // Redirect to the account details form
        header("Location: http://localhost/crowdfunding/php/account_details_form.php");
        exit();
    } else {
        echo "Error adding campaign: " . pg_last_error($conn);
    }
}

// Close database connection 
pg_close($conn);
?>

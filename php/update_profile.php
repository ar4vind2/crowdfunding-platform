<?php
session_start();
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

// Check if the user is logged in
if (isset($_SESSION["loggedin_username"])) {
    $loggedin_username = $_SESSION["loggedin_username"];
} else {
    die("User not logged in.");
}

// Get data from AJAX request
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$email = $_POST['email'];
$address = $_POST['address'];
$mobile = $_POST['mobile'];
$dob = $_POST['dob'];

// Update the user's profile in the database
$update_query = "UPDATE registration SET firstname = $1, lastname = $2, email = $3, address = $4, phoneno = $5, dob = $6 WHERE username = $7";
$update_result = pg_query_params($conn, $update_query, array($firstname, $lastname, $email, $address, $mobile, $dob, $loggedin_username));

if ($update_result) {
    echo "Profile updated successfully.";
} else {
    echo "Error updating profile: " . pg_last_error();
}
?>

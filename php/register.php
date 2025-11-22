<?php
session_start(); // Ensure session is started

$host = "localhost";
$port = "5432";
$dbname = "crowdfunding_db";
$user = "postgres";
$password = "venda";

// Connect to PostgreSQL database
$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Failed to connect to the database.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $username = pg_escape_string($_POST["uname"]);
    $pwd = pg_escape_string($_POST["pass"]);
    $confirm_password = pg_escape_string($_POST["cpass"]);
    $email = pg_escape_string($_POST["email"]);
    $firstname = pg_escape_string($_POST["fname"]);
    $lastname = pg_escape_string($_POST["lname"]);
    $address = pg_escape_string($_POST["address"]);
    $date_of_birth = pg_escape_string($_POST["dob"]);
    $phone_no = pg_escape_string($_POST["phoneno"]);

    // Check if the email already exists
    $query = "SELECT * FROM registration WHERE email = $1";
    $result = pg_query_params($conn, $query, array($email));

    if (pg_num_rows($result) > 0) {
        $_SESSION['error_message'] = "Email already exists.";
        header("Location: http://localhost/crowdfunding/php/regiform.php");
        exit();
    }

    // Check if passwords match
    if ($pwd !== $confirm_password) {
        $_SESSION['error_message'] = "Passwords do not match.";
        header("Location: http://localhost/crowdfunding/php/regiform.php");
        exit();
    }

    // Insert data into the database
    $sql = "INSERT INTO registration (username, email, firstname, lastname, address, dob, phoneno, password)
            VALUES ('$username', '$email', '$firstname', '$lastname', '$address', '$date_of_birth', '$phone_no', '$pwd')";
    $sql2 = "INSERT INTO login (username, password)
             VALUES ('$username', '$pwd')";

    $result1 = pg_query($conn, $sql); 
    $result2 = pg_query($conn, $sql2); 

    if ($result1 && $result2) {
        $_SESSION['success_message'] = "Profile created successfully! Please login to continue.";
        header("Location: http://localhost/crowdfunding/php/logfrm.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error inserting data: " . pg_last_error($conn);
        header("Location: http://localhost/crowdfunding/php/regiform.php");
        exit();
    }

    pg_close($conn);
}
?>

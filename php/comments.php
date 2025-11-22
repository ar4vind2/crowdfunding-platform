<?php /*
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
    die("Connection failed: " . pg_last_error());
}

session_start();

if (isset($_SESSION['loggedin_username'])) {
    $username = $_SESSION['loggedin_username'];
} else {
    header("Location: http://localhost/crowdfunding/php/logfrm.php");
    exit();
}

if (isset($_POST['submit_comment'])) {
    $comment_text = htmlspecialchars($_POST['comment_text']);
    $campaign_id = htmlspecialchars($_POST['campaign_id']);

    $comment_query = "INSERT INTO comments (campaign_id, username, comment, com_date) VALUES ($1, $2, $3, CURRENT_DATE)";
    
    $comment_result = pg_query_params($conn, $comment_query, array($campaign_id, $username, $comment_text));

    if ($comment_result) {
        $message = "Your comment has been posted.";
        echo "<p>$message</p>"; // Display message for debugging
    } else {
        $message = "Error posting comment: " . pg_last_error();
        echo "<p>$message</p>"; // Display message for debugging
    }
}

pg_close($conn);*/
?>

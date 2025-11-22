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
}else{
    //Redirect to the login page or show an error message
  header("Location: http://localhost/crowdfunding/php/logfrm.php");
   exit();
}

// Retrieve all records from the campaign_table
$query = "SELECT * FROM campaign WHERE campaign_status = 'Active'";
$result = pg_query($conn, $query);

if (!$result) {
    die("Error in query: " . pg_last_error());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Approved Campaigns</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .no-campaigns {
            color: #888;
            font-size: 18px;
            text-align: center;
            margin: 20px 0;
            border: 1px solid #3498db;
            padding: 20px;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <h2>Approved Campaigns</h2>
    <?php
    if (pg_num_rows($result) > 0) {
    ?>
        <table>
            <tr>
                <th>Campaign ID</th>
                <th>Username</th>
                <th>Title</th>
            </tr>
            <?php
            while ($row = pg_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['campaign_id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    <?php
    } else {
        echo "<div class='no-campaigns'>No approved campaigns found.</div>";
    }
    // Free resultset
    pg_free_result($result);

    // Close the connection
    pg_close($conn);
    ?>
</body>
</html>
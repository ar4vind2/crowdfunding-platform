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
$query = "SELECT * FROM campaign WHERE username = '$username'";
$result = pg_query($conn, $query);

if (!$result) {
    die("Error in query: " . pg_last_error());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Campaign table</title>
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
        .edit-button {
            background-color: #ff4c4c;
            color: white;
            border: none;
            padding: 8px 16px;
            cursor: pointer;
        }
        .edit-button:hover {
            background-color: #ff0000;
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
    <h2>Campaigns</h2>
    <?php
    if (pg_num_rows($result) > 0) {
    ?>
    <table>
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Action</th>
        </tr>
        <?php
        while ($row = pg_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['title']) . "</td>";
            echo "<td>" . htmlspecialchars($row['category']) . "</td>";
            echo "<td>
                <form method='post' action='http://localhost/crowdfunding/php/editcampaign.php'>
                    <input type='hidden' name='id' value='" . htmlspecialchars($row['campaign_id']) . "' />
                    <input type='submit' name='edit' value='Edit' class='edit-button' />
                </form>
              </td>";
            echo "</tr>";
        }
        ?>
    </table>
    <?php
    } else {
        echo "<div class='no-campaigns'>No campaigns found.</div>";
    }

    // Free resultset
    pg_free_result($result);

    // Close the connection
    pg_close($conn);
    ?>
</body>
</html>
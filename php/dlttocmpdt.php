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

if (isset($_POST['created_cmps'])) {
    $users_cmps = $_POST['uname'];

    $query = "SELECT *,(camp_end_date - CURRENT_DATE) AS remaining_days
    FROM campaign WHERE username = $1";
    $result = pg_query_params($conn, $query, array($users_cmps));

    if (!$result) {
        die("Error in query: " . pg_last_error());
    }
} else {
    die("No user ID provided.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Created campaigns</title>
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
        .view-button {
            background-color: #008cba;
            color: white;
            border: none;
            padding: 8px 16px;
            cursor: pointer;
        }
        .view-button:hover {
            background-color: #005f6b;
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
<h2><?php echo htmlspecialchars("$users_cmps's Campaigns"); ?></h2>
<?php
    if (pg_num_rows($result) > 0) {
    ?>
    <table>
        <tr>
            <th>Title</th>
            <th>Remaining days</th>
            <th>Action</th>
        </tr>
        <?php
        while ($row = pg_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['title']) . "</td>";
            echo "<td>" . htmlspecialchars($row['remaining_days']) . "</td>";
            echo "<td>
                <form method='post' action='http://localhost/crowdfunding/php/viewcampdt.php'>
                    <input type='hidden' name='id' value='" . htmlspecialchars($row['campaign_id']) . "' />
                    <input type='submit' name='view' value='View' class='view-button' />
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

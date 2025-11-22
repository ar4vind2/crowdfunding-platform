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
// Check if any active campaigns have reached their target and update their status to 'Completed'
$update_query = "
    UPDATE campaign
    SET campaign_status = 'Complete'
    WHERE campaign_status = 'Active'
    AND campaign_id IN (
        SELECT c.campaign_id
        FROM campaign c
        LEFT JOIN donation d ON c.campaign_id = d.campaign_id
        GROUP BY c.campaign_id, c.fundtarget
        HAVING COALESCE(SUM(d.donation_amount), 0) >= c.fundtarget
    )
";

$update_result = pg_query($conn, $update_query);

if (!$update_result) {
    die("Error in update query: " . pg_last_error());
}

// Retrieve all records from the campaign_table along with the amount raised
$query = "
    SELECT 
        c.campaign_id, 
        c.title, 
        COALESCE(SUM(d.donation_amount), 0) AS amount_raised
    FROM 
        campaign c
    LEFT JOIN 
        donation d 
    ON 
        c.campaign_id = d.campaign_id
    WHERE c.campaign_status = 'Active'
    GROUP BY 
        c.campaign_id
";
$result = pg_query($conn, $query);

if (!$result) {
    die("Error in query: " . pg_last_error());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Campaigns</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            color: #3498db;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
        .details-button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 8px 16px;
            cursor: pointer;
        }
        .details-button:hover {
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
    <h2>Campaigns</h2>
    <?php
    if (pg_num_rows($result) > 0) {
    ?>
    <table>
        <tr>
            <th>Title</th>
            <th>Amount Raised</th>
            <th>Action</th>
        </tr>
        <?php
        while ($row = pg_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['title']) . "</td>";
            echo "<td>" . htmlspecialchars(number_format($row['amount_raised'], 2)) . "</td>";
            echo "<td>
                <form method='post' action='http://localhost/crowdfunding/php/cmpdonatedt.php'>
                    <input type='hidden' name='id' value='" . htmlspecialchars($row['campaign_id']) . "' />
                    <input type='submit' name='details' value='Details' class='details-button' />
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

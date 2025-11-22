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
$query = "SELECT * FROM registration WHERE username != '$username'";
$result = pg_query($conn, $query);

if (!$result) {
    die("Error in query: " . pg_last_error());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Users</title>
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
    </style>
</head>
<body>
    <h2>All Users</h2>
    <table>
        <tr>
            <th>Username</th>
            <th>First Name</th>
            <th>Action</th>
        </tr>
        <?php
        while ($row = pg_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['username']) . "</td>";
            echo "<td>" . htmlspecialchars($row['firstname']) . "</td>";
            echo "<td>
            <form action='http://localhost/crowdfunding/php/view_user.php' method='post'>
                 <input type='hidden' name='uname' value='" . htmlspecialchars($row['username']) .  "' />
                 <input type='submit' name='details' value='Details' class='view-button' />            
            </form>
            </td>";
            echo "</tr>";
        }
        ?>
    </table>

    <?php
    // Free resultset
    pg_free_result($result);

    // Close the connection
    pg_close($conn);
    ?>
</body>
</html>
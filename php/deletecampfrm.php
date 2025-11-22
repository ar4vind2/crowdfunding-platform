<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        .delete-button {
            background-color: #ff4c4c;
            color: white;
            border: none;
            padding: 8px 16px;
            cursor: pointer;
        }
        .delete-button:hover {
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

// Handle delete request
if (isset($_POST['delete'])) {
    $id_to_delete = $_POST['id'];
    $delete_query = "DELETE FROM campaign WHERE campaign_id = $id_to_delete";
    $delete_result = pg_query($conn, $delete_query);

    if ($delete_result) {
        echo "<script type='text/javascript'>
        Swal.fire({
            title: 'Success!',
            text: 'Campaign Deleted Successfully',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'http://localhost/crowdfunding/php/userdashadv.php';
            }
        });
      </script>";
      exit();
    } else {
        echo "<script type='text/javascript'>
        Swal.fire({
            title: 'Error!',
            text: 'Error Deleting campaign: " . pg_last_error($conn) . "',
            icon: 'error',
            confirmButtonText: 'OK'
        });
      </script>";
        }
}

// Retrieve all records from the receipe_table
$query = "SELECT * FROM campaign WHERE username = '$username'";
$result = pg_query($conn, $query);

if (!$result) {
    die("Error in query: " . pg_last_error());
}
?>

    <h2>Campaigns</h2>
    <?php
    if (pg_num_rows($result) > 0) {
    ?>
    <table>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Category</th>
            <th>Fund Target</th>
            <th>Duration</th>
            <th>Action</th>
        </tr>
        <?php
        while ($row = pg_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['title']) . "</td>";
            echo "<td>" . htmlspecialchars($row['description']) . "</td>";
            echo "<td>" . htmlspecialchars($row['category']) . "</td>";
            echo "<td>" . htmlspecialchars($row['fundtarget']) . "</td>";
            echo "<td>" . htmlspecialchars($row['camp_end_date']) . "</td>";
            echo "<td>
                <form method='post' action=''>
                    <input type='hidden' name='id' value='" . htmlspecialchars($row['campaign_id']) . "' />
                    <input type='submit' name='delete' value='Delete' class='delete-button' />
                </form>
              </td>";
            echo "</tr>";
        }
        ?>
    </table>
    <?php
    } else {
        echo "<div class='no-campaigns'>No campaign found.</div>";
    }

    // Free resultset
    pg_free_result($result);

    // Close the connection
    pg_close($conn);
    ?>
</body>
</html>
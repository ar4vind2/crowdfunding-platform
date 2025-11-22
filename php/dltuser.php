<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletion</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

if (!isset($_SESSION['loggedin_username'])) {
    // Redirect to the login page or show an error message
    header("Location: http://localhost/crowdfunding/php/logfrm.php");
    exit;
}

if (isset($_POST['dlt'])) {
    $dlt_user = pg_escape_string($_POST['uname']);
    
    pg_query($conn, "BEGIN");

    $delete_campaign_query = "DELETE FROM campaign WHERE username = '$dlt_user'";
    $delete_donation_query = "DELETE FROM donation WHERE username = '$dlt_user'";
    $delete_login_query = "DELETE FROM login WHERE username = '$dlt_user'";    
    $delete_registration_query = "DELETE FROM registration WHERE username = '$dlt_user'";

    $delete_campaign_result = pg_query($conn, $delete_campaign_query);
    $delete_donation_result = pg_query($conn, $delete_donation_query);
    $delete_login_result = pg_query($conn, $delete_login_query);
    $delete_registration_result = pg_query($conn, $delete_registration_query);

    if ($delete_campaign_result && $delete_donation_result && $delete_login_result && $delete_registration_result) {
        // Commit transaction
        pg_query($conn, "COMMIT");
        echo "
              <script type='text/javascript'>
              document.addEventListener('DOMContentLoaded', function() {
                  Swal.fire({
                      title: 'Success!',
                      text: 'User & Related Data Deleted Successfully',
                      icon: 'success',
                      confirmButtonText: 'OK'
                  }).then((result) => {
                      if (result.isConfirmed) {
                          window.location.href = 'http://localhost/crowdfunding/php/deleteuser_view.php';
                      }
                  });
              });
              </script>";
        exit();
    } else {
        // Rollback transaction
        pg_query($conn, "ROLLBACK");
        echo "
              <script type='text/javascript'>
              document.addEventListener('DOMContentLoaded', function() {
                  Swal.fire({
                      title: 'Error!',
                      text: 'Error Deleting User: " . pg_last_error($conn) . "',
                      icon: 'error',
                      confirmButtonText: 'OK'
                  });
              });
              </script>";
    }
}

pg_close($conn);
?>
</body>
</html>

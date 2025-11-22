<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Campaign</title>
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
if (isset($_POST['update'])) {
    $cmp_id = $_POST['id'];
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $uname = $_POST["username"];
        $title = $_POST["title"];
        $desc = $_POST["desc"];
        $fundt = $_POST["fundt"];
        $end_date = $_POST["end_date"];
        $image_video = $_FILES['image'];

        $image_data = null;
        $query = "UPDATE campaign SET title = '$title', description = '$desc', fundtarget = '$fundt', camp_end_date = '$end_date'";

        if (isset($image_video) && $image_video['error'] == 0) {
            $image_data = file_get_contents($image_video['tmp_name']);
            $image_data = pg_escape_bytea($conn, $image_data);
            $query .= ", image_videos = '$image_data'";
        }

        $query .= " WHERE username = '$uname' AND campaign_id = '$cmp_id'";

        $result = pg_query($conn, $query);
        if ($result) {
            echo "<script type='text/javascript'>
                    Swal.fire({
                        title: 'Success!',
                        text: 'Campaign Updated Successfully',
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
                        text: 'Error updating campaign: " . pg_last_error($conn) . "',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                  </script>";
        }
    }
}

pg_close($conn);
?>
</body>
</html>

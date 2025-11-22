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
    //Redirect to the login page or show an error message
    header("Location: http://localhost/crowdfunding/php/logfrm.php");
    exit;
}
if (isset($_POST['details'])) {
    $username = $_POST['uname'];

$query = "SELECT * FROM registration WHERE username = '$username'";
$result = pg_query($conn, $query);
if ($result && pg_num_rows($result) > 0) {
    $row = pg_fetch_assoc($result);
    $fname = $row['firstname'];
    $lname = $row['lastname'];
    $address=$row['address'];
    $dob = $row['dob'];
    $mobile_number = $row['phoneno'];
    $email = $row['email'];
} else {
    echo "User not found.";
    exit;
}
}
// Close the connection
pg_close($conn);
?>
<html>
<head>
    <title>View User</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .profile-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
            padding: 20px;
        }
        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .profile-header h1 {
            font-size: 26px;
            color: #333;
            margin-bottom: 10px;
        }
        .profile-card p {
            font-size: 16px;
            color: #666;
            margin: 5px 0;
        }
        .profile-card .details {
            text-align: left;
            margin-top: 20px;
        }
        .profile-card .details p {
            margin: 10px 0;
            color: #555;
        }
        .profile-card .details strong {
            display: inline-block;
            width: 120px;
            color: #333;
        }
        .profile-card .details .value {
            color: #000;
        }
        .view-button {
            color: #008cba;
            border: none;
            margin-top: 20px;
            border-radius: 10px;
            padding: 8px 16px;
            cursor: pointer;
        }
        .view-button:hover {
            background-color: #005f6b;
            color: white;
        }
        .dlt-button {
            background-color: #008cba;
            color: white;
            border: none;
            padding: 8px 16px;
            cursor: pointer;
        }
        .dlt-button:hover {
            background-color: #005f6b;
        }

    </style>
</head>
<body>
<div class="profile-card">
    <div class="profile-header">
        <h1><?php echo htmlspecialchars("$username's Profile"); ?></h1>            
        <form action="http://localhost/crowdfunding/php/dlttocmpdt.php" method="post">
                 <input type="hidden" name="uname" value="<?php  echo htmlspecialchars($username);   ?>" />
                 <input type='submit' name='created_cmps' value='Created Camgaigns >>' class='view-button' />            
            </form>
        </div>

            <br>
        <div class="details">
            <p><strong>First Name:</strong> <span class="value"><?php echo htmlspecialchars($fname); ?></span></p>
            <p><strong>Last Name:</strong> <span class="value"><?php echo htmlspecialchars($lname); ?></span></p>
            <p><strong>Mobile Number:</strong> <span class="value"><?php echo htmlspecialchars($mobile_number); ?></span></p>
            <p><strong>Email:</strong> <span class="value"><?php echo htmlspecialchars($email); ?></span></p>
            <p><strong>Address:</strong> <span class="value"><?php echo htmlspecialchars($address); ?></span></p>
            <p><strong>Date of Birth:</strong> <span class="value"><?php echo htmlspecialchars($dob); ?></span></p>
        </div><br>
        <form method="post" action="http://localhost/crowdfunding/php/dltuser.php">
                 <input type="hidden" name="uname" value="<?php  echo htmlspecialchars($username);   ?>" />
                 <input type='submit' name='dlt' value='Delete User' class='dlt-button' />            
            </form>
    </div>    
</body>
</html>
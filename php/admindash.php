<?php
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
    // Start a session (if not already started)
session_start();
// Check if the user is logged in
if (isset($_SESSION["loggedin_username"])) {
    $loggedin_username = $_SESSION["loggedin_username"];
} else {
    // User is not logged in, handle as needed (e.g., redirect to the login page)
    header("Location: http://localhost/crowdfunding/php/logfrm.php");
    exit();
}
if($loggedin_username != 'admin'){
    header("Location: http://localhost/crowdfunding/php/logfrm.php");
    exit;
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

?>
<?php
// Existing PHP code
?>
<?php
// Existing PHP code
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin's Dashboard</title>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap');

        /* Style for the dashboard container */
        .dashboard-container {
            width: auto;
            display: flex;
            background: #eaeaea;
            background-size: 400% 400%;
            flex-direction: row;
            min-height: 100vh;
            animation: fadeIn 1s ease;
            opacity: 1;
        }

        /* Style for the left-side menu */
        .left-menu {
            width: 150px;
            background: #3498db;
            color: #fff;
            padding: 20px;
            border: none;
        }

        /* Style for dashboard title above the box container */
        .dashboard-title {
            font-weight: bold;
            font-size: 28px;
            margin-bottom: 30px;
            text-align: left;
            color: black;
            padding: 10px;
            width: 100%;
        }

        /* Style for the right content block */
        .right-content {
            flex: 1;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        html, body {
            margin: 0;
            padding: 0;
        }

        /* Style for the Logout button */
        .logout-button {
            background-color: #ff0000;
            color: #fff;
            padding: 12px 24px;
            cursor: pointer;
            font-size: 24px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            text-decoration: none;
        }

        .logout-button:hover {
            background-color: #cc0000;
            text-decoration: underline;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.3);
        }

        /* Style for the box container */
        .box-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 25px;
        }

        /* Style for individual boxes */
        .box {
            width: 300px;
            background-color: #f2f2f2;
            padding: 20px;
            text-align: center;
            border: 1px solid #3498db;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
        }

        .box:hover {
            transform: scale(1.1);
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        }

        /* Style for box images */
        .box img {
            max-width: 100%;
            height: auto;
        }

        /* Style for box subtitles */
        .box-subtitle {
            margin-top: 10px;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <!-- Dashboard Container -->
    <div class="dashboard-container">
        <!-- Left-side Menu -->
        <div class="left-menu">
            <!-- Logout Button -->
            <a href="http://localhost/crowdfunding/php/logout.php" class="logout-button">Logout</a>
        </div>

        <!-- Right Content Block -->
        <div class="right-content">
            <!-- Dashboard Title -->
            <div class="dashboard-title">Admin's Dashboard</div>

            <!-- Box Container -->
            <div class="box-container">
                <div class="box">
                    <a href="http://localhost/crowdfunding/html/cmpmanage.html">
                        <img src="http://localhost/crowdfunding/images/cmpmanage.png" width="70" height="70" alt="Imag">
                    </a>
                    <div class="box-subtitle">Campaign Management</div>
                </div>

                <div class="box">
                    <a href="http://localhost/crowdfunding/html/usermanage.html">
                        <img src="http://localhost/crowdfunding/images/usermanage.png" width="70" height="70" alt="Image 2">
                    </a>
                    <div class="box-subtitle">User Management</div>
                </div>

                <div class="box">
                    <a href="http://localhost/crowdfunding/php/admindonationrep.php">
                        <img src="http://localhost/crowdfunding/images/donation.png" width="70" height="70" alt="image 3">
                    </a>
                    <div class="box-subtitle">Donations</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

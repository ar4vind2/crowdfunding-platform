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

if (isset($_POST['view'])) {
    $id_to_view = $_POST['id'];

    $query = "
    SELECT 
        c.campaign_id, 
        c.title, 
        c.description,
        c.category,
        c.fundtarget,
        c.camp_end_date,
        c.campaign_status,
        c.image_videos,
        COALESCE(SUM(d.donation_amount::numeric), 0) AS amount_raised
    FROM 
        campaign c
    LEFT JOIN 
        donation d 
    ON 
        c.campaign_id = d.campaign_id
    WHERE 
        c.campaign_id = $1
    GROUP BY 
        c.campaign_id";
    $result = pg_query_params($conn, $query, array($id_to_view));

    if (!$result) {
        die("Error in query: " . pg_last_error());
    }
} else {
    die("No campaign ID provided.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>campaigns</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #3498db;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 32px;
        }
        .campaign-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
        .campaign-card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin: 20px;
            width: 400px;
            overflow: hidden;
            transition: transform 0.2s;
        }
        .campaign-card:hover {
            transform: scale(1.05);
        }
        .campaign-card img {
            width: 100%;
            height: auto;
        }
        .campaign-details {
            padding: 20px;
        }
        .campaign-details h3 {
            margin-top: 0;
            color: #3498db;
        }
        .campaign-details p {
            margin: 10px 0;
            color: #666;
            font-size: 16px;
            line-height: 1.5;
        }
        .campaign-details p span {
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
<?php
    if ($row = pg_fetch_assoc($result)) {
        $title = htmlspecialchars($row['title']);
        echo "<h2>$title</h2>";
    }
    ?>
    <div class="campaign-container">
    <?php
        if ($row) {
            do {
                $image_data = pg_unescape_bytea($row['image_videos']);
                echo '<div class="campaign-card">';
                if (!empty($image_data)) {
                    echo '<img src="data:image/jpeg;base64,' . base64_encode($image_data) . '" alt="Campaign Image">';
                } else {
                    echo '<img src="placeholder.jpg" alt="No image available">';
                }
                echo '<div class="campaign-details">';
                echo '<p><span>Description:</span> ' . htmlspecialchars($row['description']) . '</p>';
                echo '<p><span>Category:</span> ' . htmlspecialchars($row['category']) . '</p>';
                echo '<p><span>Fund Target:</span> ' . htmlspecialchars($row['fundtarget']) . '</p>';
                echo '<p><span>End Date:</span> ' . htmlspecialchars($row['camp_end_date']) . '</p>';
                echo '<p><span>Status:</span> ' . htmlspecialchars($row['campaign_status']) . '</p>';
                echo '<p><span>Amount Raised:</span> ' . htmlspecialchars(number_format($row['amount_raised'], 2)) . '</p>';
                echo '</div>';
                echo '</div>';
            } while ($row = pg_fetch_assoc($result));
        } else {
            echo "<p>No campaigns found.</p>";
        }        
    ?>
    </div>
</body>
</html>
<?php
// Free resultset
pg_free_result($result);

// Close the connection
pg_close($conn);
?>

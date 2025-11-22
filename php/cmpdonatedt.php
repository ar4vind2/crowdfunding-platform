<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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
    header("Location: http://localhost/crowdfunding/php/logfrm.php");
    exit();
}

// Handle details view
if (isset($_POST['details'])) {
    $id_to_view = htmlspecialchars($_POST['id']);

    $query = "SELECT * FROM campaign WHERE campaign_id = $1";
    $result = pg_query_params($conn, $query, array($id_to_view));

    if (!$result) {
        die("Error in query: " . pg_last_error());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Campaign</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        input[type="submit"] {
            align-items: center;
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
        .donate-button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 8px 16px;
            cursor: pointer;
        }
        .donate-button:hover {
            background-color: #005f6b;
        }
        .button-container {
            text-align: center;
            margin-top: 20px;
        }
    </style>
    <script>
        function toggleCommentForm() {
            var form = document.getElementById('comment-form');
            if (form.style.display === 'none' || form.style.display === '') {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        }
    </script>
</head>
<body>
<?php
if (isset($result) && $row = pg_fetch_assoc($result)) {
    $title = htmlspecialchars($row['title']);
    echo "<h2>$title</h2>";
}
?>
<?php if (!empty($message)): ?>
    <div class="message"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>
<div class="campaign-container">
<?php
if (isset($result) && $row) {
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
        echo '<p><span>Fund Target:</span> $' . htmlspecialchars($row['fundtarget']) . '</p>';
        echo '<p><span>End Date:</span> ' . htmlspecialchars($row['camp_end_date']) . '</p>';
        echo '</div>';
        echo '<form action="http://localhost/crowdfunding/php/donationform.php" method="post">';
        echo '<input type="hidden" name="id" value="' . htmlspecialchars($row['campaign_id']) .  '" />';
        echo '<div class="button-container">';
        echo '<input type="submit" name="donate" value="Donate" class="donate-button" />';
        echo '</div>';
        echo '</form>';
        echo '<br>';
    } while ($row = pg_fetch_assoc($result));
} else {
    echo "<p>No campaigns found.</p>";
}
?>
</div>
</body>
</html>
<?php
if (isset($result)) {
    pg_free_result($result);
}
pg_close($conn);
?>

<?php
function cleanupExpiredCampaigns() {
    $host = "localhost";
    $port = "5432";
    $dbname = "crowdfunding_db";
    $user = "postgres";
    $password = "venda";

    $dbconn = pg_connect("host=$host dbname=$dbname user=$user password=$password");

    if (!$dbconn) {
        error_log("Error: Unable to open database\n");
        return false;
    } else {
        $currentDate = date('Y-m-d');

        // Start a transaction
        pg_query($dbconn, "BEGIN");


        // Delete expired campaigns from the original table
        $deleteQuery = "DELETE FROM campaign WHERE camp_end_date <= $1 OR campaign.campaign_status = 'Rejected'";
        $deleteResult = pg_query_params($dbconn, $deleteQuery, array($currentDate));

        if ($deleteResult) {
            pg_query($dbconn, "COMMIT");
            pg_close($dbconn);
            return true;
        } else {
            pg_query($dbconn, "ROLLBACK");
            error_log("Error deleting from campaign: " . pg_last_error($dbconn) . "\n");
            pg_close($dbconn);
            return false;
        }
    }
}

$success = cleanupExpiredCampaigns();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cleanup Result</title>
    <style>
        .message {
            padding: 20px;
            background-color: #4CAF50;
            color: white;
            text-align: center;
            margin-top: 20px;
            display: none;
        }
    </style>
    <script>
        function showMessage() {
            var messageDiv = document.getElementById('message');
            messageDiv.style.display = 'block';
            setTimeout(function() {
                messageDiv.style.display = 'none';
            }, 2000);
        }

        window.onload = function() {
            <?php if ($success): ?>
                showMessage();
            <?php endif; ?>
        };
    </script>
</head>
<body>
    <?php if ($success): ?>
        <div id="message" class="message">Expired campaigns deleted successfully.</div>
    <?php endif; ?>
</body>
</html>

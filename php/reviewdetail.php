<?php
// process_campaign_details.php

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

if (isset($_POST['details'])) {
    $id_details = $_POST['id'];

    // Query to fetch campaign details
    $query = "SELECT * FROM campaign WHERE campaign_id = $1";
    $result = pg_query_params($conn, $query, array($id_details));

    if (!$result) {
        die("Error in query: " . pg_last_error());
    }

    // Query to fetch bank details from account_details table
    $bank_query = "SELECT * FROM account_details WHERE cmp_id = $1";
    $bank_result = pg_query_params($conn, $bank_query, array($id_details));

    if (!$bank_result) {
        die("Error in bank query: " . pg_last_error());
    }

} else {
    die("No campaign ID provided.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Review Campaign</title>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .campaign-title {
            text-align: center;
            margin-bottom: 30px;
            color: #3498db;
            font-size: 32px;
        }

        /* Container for All Sections */
        .campaign-container {
            display: flex;
            flex-direction: column;
            gap: 20px; /* Space between sections */
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Individual Campaign Sections */
        .campaign-section {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .campaign-section h3 {
            margin-top: 0;
            color: #3498db;
            margin-bottom: 15px;
        }

        .campaign-section p {
            margin: 8px 0;
            color: #666;
            font-size: 16px;
        }

        .campaign-section p span {
            font-weight: bold;
            color: #333;
        }

        /* Image Container */
        .image-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .responsive-image {
            max-width: 100%;
            height: auto;
            border-radius: 4px;
            object-fit: contain;
        }

        /* Modal Styles */
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1000; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            background-color: rgba(0, 0, 0, 0.5); /* Black with opacity */
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            position: relative;
            max-width: 90%;
            max-height: 90%;
            overflow: auto;
        }

        .modal-content img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
        }

        /* Action Buttons */
        .button-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .button-container button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .button-container button:hover {
            background-color: #2980b9;
        }

        .button-container button:active {
            background-color: #1c6d99;
        }

        /* Specific Button Styles */
        #rejectBtn {
            background-color: #a03636;
        }

        #rejectBtn:hover {
            background-color: #832d2d;
        }

        #rejectBtn:active {
            background-color: #6a2626;
        }

        /* Button within Image Container */
        .image-container button {
            background-color: transparent;
            color: #3498db;
            border: 2px solid #3498db;
            padding: 8px 16px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        .image-container button:hover {
            background-color: #3498db;
            color: white;
        }

        .image-container button:active {
            background-color: #2980b9;
            color: white;
        }

        /* Responsive Design */
        @media (min-width: 768px) {
            .campaign-container {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: space-between;
            }

            .campaign-section {
                flex: 1 1 45%;
                margin-bottom: 20px;
            }

            .image-container {
                flex-direction: row;
                justify-content: space-between;
            }

            .image-container img {
                max-width: 45%;
            }

            .image-container button {
                align-self: center;
            }
        }
    </style>
</head>
<body>
    <?php
    if ($row = pg_fetch_assoc($result)) {
        $title = htmlspecialchars($row['title']);
        echo "<h2 class='campaign-title'>$title</h2>";
    }
    ?>
    <div class="campaign-container">
        <?php
        if ($row) {
            // Campaign Details
            echo '<div class="campaign-section campaign-details">';
            echo '<h3>Campaign Details</h3>';
            echo '<p><span>Campaign ID:</span> ' . htmlspecialchars($row['campaign_id']) . '</p>';
            echo '<p><span>Username:</span> ' . htmlspecialchars($row['username']) . '</p>';
            echo '<p><span>Description:</span> ' . htmlspecialchars($row['description']) . '</p>';
            echo '<p><span>Category:</span> ' . htmlspecialchars($row['category']) . '</p>';
            echo '<p><span>Fund Target:</span> ' . htmlspecialchars($row['fundtarget']) . '</p>';
            echo '<p><span>Start Date:</span> ' . htmlspecialchars($row['camp_start_date']) . '</p>';
            echo '<p><span>End Date:</span> ' . htmlspecialchars($row['camp_end_date']) . '</p>';
            echo '<p><span>Status:</span> ' . htmlspecialchars($row['campaign_status']) . '</p>';
            echo '</div>';

            // Legal Document
            $legal_image_raw = $row['legal_img'];
            if (!empty($legal_image_raw)) {
                if (strpos($legal_image_raw, '\\x') === 0) {
                    $legal_image_data = hex2bin(substr($legal_image_raw, 2));
                } else {
                    $legal_image_data = pg_unescape_bytea($legal_image_raw);
                }
                $base64_legal_img = base64_encode($legal_image_data);

                echo '<div class="campaign-section legal-document">';
                echo '<h3>Legal Document</h3>';
                echo '<div class="image-container">';
                echo '<img src="data:image/jpeg;base64,' . $base64_legal_img . '" alt="Legal Document Image" class="responsive-image">';
                echo '<button onclick="openModal(\'legal\')">View</button>';
                echo '</div>';
                echo '</div>';
            } else {
                echo '<div class="campaign-section legal-document">';
                echo '<h3>Legal Document</h3>';
                echo '<p>No legal document available.</p>';
                echo '</div>';
            }

            // Campaign Image
            $campaign_image_raw = $row['image_videos']; // Ensure 'image_videos' is correct
            if (!empty($campaign_image_raw)) {
                if (strpos($campaign_image_raw, '\\x') === 0) {
                    $campaign_image_data = hex2bin(substr($campaign_image_raw, 2));
                } else {
                    $campaign_image_data = pg_unescape_bytea($campaign_image_raw);
                }
                $base64_campaign_img = base64_encode($campaign_image_data);

                echo '<div class="campaign-section campaign-image">';
                echo '<h3>Campaign Image</h3>';
                echo '<div class="image-container">';
                echo '<img src="data:image/jpeg;base64,' . $base64_campaign_img . '" alt="Campaign Image" class="responsive-image">';
                echo '<button onclick="openModal(\'campaign\')">View</button>';
                echo '</div>';
                echo '</div>';
            } else {
                echo '<div class="campaign-section campaign-image">';
                echo '<h3>Campaign Image</h3>';
                echo '<p>No campaign image available.</p>';
                echo '</div>';
            }
        }

        if ($bank_row = pg_fetch_assoc($bank_result)) {
            // Bank Details
            echo '<div class="campaign-section bank-details">';
            echo '<h3>Bank Details</h3>';
            echo '<p><span>Bank Name:</span> ' . htmlspecialchars($bank_row['bank_name']) . '</p>';
            echo '<p><span>Account Number:</span> ' . htmlspecialchars($bank_row['account_number']) . '</p>';
            echo '<p><span>Account Holder Name:</span> ' . htmlspecialchars($bank_row['account_holder_name']) . '</p>';
            echo '<p><span>IFSC Code:</span> ' . htmlspecialchars($bank_row['ifsc_code']) . '</p>';
            echo '</div>';
        } else {
            echo '<p>No bank details found for this campaign.</p>';
        }
        ?>
    </div>

    <!-- Modals -->
    <div id="legalModal" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closeModal('legal')">&times;</span>
        <img src="data:image/jpeg;base64,<?php echo $base64_legal_img ?? ''; ?>" alt="Legal Document Enlarged" class="modal-image">
      </div>
    </div>

    <div id="campaignModal" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closeModal('campaign')">&times;</span>
        <img src="data:image/jpeg;base64,<?php echo $base64_campaign_img ?? ''; ?>" alt="Campaign Image Enlarged" class="modal-image">
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="button-container">
        <button id="approveBtn" onclick="updateStatus('approve')">Approve</button>
        <button id="rejectBtn" onclick="updateStatus('reject')">Reject</button>
    </div>

    <script>
        function openModal(type) {
            if (type === 'legal') {
                document.getElementById('legalModal').style.display = "flex";
            } else if (type === 'campaign') {
                document.getElementById('campaignModal').style.display = "flex";
            }
        }

        function closeModal(type) {
            if (type === 'legal') {
                document.getElementById('legalModal').style.display = "none";
            } else if (type === 'campaign') {
                document.getElementById('campaignModal').style.display = "none";
            }
        }

        // Close modal when clicking outside the modal content
        window.onclick = function(event) {
            const legalModal = document.getElementById('legalModal');
            const campaignModal = document.getElementById('campaignModal');
            if (event.target == legalModal) {
                legalModal.style.display = "none";
            }
            if (event.target == campaignModal) {
                campaignModal.style.display = "none";
            }
        }

        function updateStatus(action) {
            const campaignId = <?php echo json_encode($row['campaign_id'] ?? ''); ?>; // Get campaign ID from PHP

            if (!campaignId) {
                alert('Invalid campaign ID.');
                return;
            }

            // Confirm the action with the user
            if (confirm(`Are you sure you want to ${action} this campaign?`)) {
                // Prepare data for the request
                const formData = new FormData();
                formData.append('campaign_id', campaignId);
                formData.append('action', action);

                // Send an AJAX request to approve_reject.php
                fetch('http://localhost/crowdfunding/php/approve_reject.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    alert(data); // Show server response
                    // Optionally refresh the page or update the status on the page without reload
                    location.reload(); // Reload the page to reflect the status change
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to update campaign status.');
                });
            }
        }
    </script>
</body>
</html>

<?php
// Free resultsets
pg_free_result($result);
pg_free_result($bank_result);

// Close the connection
pg_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donation Receipt</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script> <!-- Include html2canvas for screenshot functionality -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .receipt-container {
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            width: 350px;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            position: relative;
        }

        .site-logo {
            width: 100px;
            height: auto;
            margin: 0 auto 20px auto;
            display: block;
        }

        .receipt-container h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .receipt-container p {
            margin: 10px 0;
            font-size: 16px;
            color: #555;
        }

        .receipt-container p strong {
            color: #333;
        }

        .button-container {
            margin-top: 20px;
            text-align: center;
        }

        .button-container button {
            padding: 10px 20px;
            margin: 10px;
            border: none;
            border-radius: 5px;
            background-color: #008cba;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .button-container button:hover {
            background-color: #005f6b; 
        }

        .btn-download {
            background-color: #007bff; 
        }

        .btn-download:hover {
            background-color: #0069d9; 
        }

        .btn-back {
            background-color: #dc3545; /* Red background */
        }

        .btn-back:hover {
            background-color: #c82333; /* Darker red on hover */
        }

        /* Responsive Design */
        @media (max-width: 400px) {
            .receipt-container {
                width: 90%;
                padding: 15px;
            }

            .site-logo {
                width: 80px;
                margin-bottom: 15px;
            }

            .receipt-container p {
                font-size: 14px;
            }

            .button-container button {
                padding: 8px 16px;
                margin: 8px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
<?php
$host = "localhost";
$port = "5432";
$dbname = "crowdfunding_db";
$user = "postgres";
$password = "venda";

// Connect to PostgreSQL database
$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Failed to connect to the database!'
            });
          </script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize POST data
    $username = htmlspecialchars(trim($_POST["uname"]));
    $donation_amount = htmlspecialchars(trim($_POST["damount"]));
    $pay_method = htmlspecialchars(trim($_POST["paymethod"]));
    $cmp_id = htmlspecialchars(trim($_POST["cmp_id"]));
    $title = htmlspecialchars(trim($_POST["title"]));
    $account_number = htmlspecialchars(trim($_POST["account_number"]));

    // Validate required fields
    if (empty($username) || empty($donation_amount) || empty($pay_method) || empty($cmp_id) || empty($title) || empty($account_number)) {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Missing Information',
                    text: 'Please fill in all required fields.'
                });
              </script>";
        exit();
    }

    // Fetch account details (account holder name, bank name, and IFSC code) based on the account number
    $account_query = "SELECT account_holder_name, bank_name, ifsc_code FROM account_details WHERE account_number = $1";
    $account_result = pg_query_params($conn, $account_query, array($account_number));

    if ($account_result && pg_num_rows($account_result) > 0) {
        $account_row = pg_fetch_assoc($account_result);
        $account_holder_name = htmlspecialchars($account_row['account_holder_name']);
        $bank_name = htmlspecialchars($account_row['bank_name']);
        $ifsc_code = htmlspecialchars($account_row['ifsc_code']);
    } else {
        // Handle case where account details are not found
        $account_holder_name = "Unknown";
        $bank_name = "Unknown";
        $ifsc_code = "Unknown";
    }
    
    // SQL statement for inserting data into the donation table using pg_query_params
    $sql = "INSERT INTO donation (username, donation_amount, payment_method, donation_date, campaign_id, title, account_no)
            VALUES ($1, $2, $3, CURRENT_TIMESTAMP, $4, $5, $6)";

    // Execute SQL query
    $result = pg_query_params($conn, $sql, array($username, $donation_amount, $pay_method, $cmp_id, $title, $account_number));

    if ($result) {
        // Display receipt with additional details
        echo "<div class='receipt-container' id='receipt'>
                <img src='http://localhost/crowdfunding/images/logo.png' alt='Site Logo' class='site-logo'> 
                <h2>Donation Receipt</h2>
                <p><strong>Donator Name:</strong> $username</p>
                <p><strong>Account Number:</strong> $account_number</p>
                <p><strong>Account Holder:</strong> $account_holder_name</p>
                <p><strong>Bank Name:</strong> $bank_name</p>
                <p><strong>IFSC Code:</strong> $ifsc_code</p>
                <p><strong>Amount Donated:</strong> ₹$donation_amount</p>
                <p><strong>Payment Method:</strong> $pay_method</p>
                <p><strong>Date and Time:</strong> " . date("Y-m-d H:i:s") . "</p>
              </div>";

        echo "<div class='button-container'>
                <button onclick='printReceipt()'>Print Receipt</button>
                <button class='btn-download' onclick='screenshotReceipt()'>Download Screenshot</button>
                <button class='btn-back' onclick='goBack()'>Back</button>
              </div>";

        echo "<script>
                function printReceipt() {
                    var receiptContent = document.getElementById('receipt').innerHTML;
                    var originalContent = document.body.innerHTML;

                    document.body.innerHTML = receiptContent;
                    window.print();
                    document.body.innerHTML = originalContent;
                }

                function screenshotReceipt() {
                    html2canvas(document.querySelector('#receipt')).then(function(canvas) {
                        var link = document.createElement('a');
                        link.href = canvas.toDataURL();
                        link.download = 'donation_receipt.png';
                        link.click();
                    });
                }

                function goBack() {
                    window.history.back(); // Go back to the previous page
                }
              </script>";

    } else {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Error: " . pg_last_error($conn) . "'
                });
              </script>";
    }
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

// Close database connection
pg_close($conn);
?>
</body>
</html>

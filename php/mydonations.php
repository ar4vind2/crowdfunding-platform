<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donation History</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            width: 90%; /* Increased width to 90% */
            max-width: 1200px; /* Increased max-width for better layout */
            overflow-x: auto; /* Add horizontal scroll if the content overflows */
        }
        h2 {
            color: #333;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px; /* Reduced font size to fit content */
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            white-space: nowrap; /* Prevent text from wrapping */
        }
        th {
            background-color: #f8f8f8;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .btn-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }
        .download-btn {
            background-color: #28a745;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .download-btn:hover {
            background-color: #218838;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container">
<?php
session_start(); // Start the session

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

// Check if the user is logged in
if (isset($_SESSION['loggedin_username'])) {
    $loggedin_user = $_SESSION['loggedin_username'];

    // Query to get the donation history of the logged-in user along with account details
    $query = "SELECT d.donation_amount, d.payment_method, d.donation_date, d.title, a.account_number, a.account_holder_name, a.bank_name, a.ifsc_code
              FROM donation d
              JOIN account_details a ON d.campaign_id = a.cmp_id
              WHERE d.username = '$loggedin_user'";
    $result = pg_query($conn, $query);

    if ($result) {
        echo "<h2>" . htmlspecialchars($loggedin_user) . "'s Donations</h2>";
        echo "<table id='donation-table'>
                <tr>
                    <th>Donation Amount</th>
                    <th>Payment Method</th>
                    <th>Donation Date</th>
                    <th>Campaign Title</th>
                    <th>Account Number</th>
                    <th>Account Holder</th>
                    <th>Bank Name</th>
                    <th>IFSC code</th>
                </tr>";
        
        $donations = array(); // Array to store donation details for download
        while ($row = pg_fetch_assoc($result)) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['donation_amount']) . "</td>
                    <td>" . htmlspecialchars($row['payment_method']) . "</td>
                    <td>" . htmlspecialchars($row['donation_date']) . "</td>
                    <td>" . htmlspecialchars($row['title']) . "</td>
                    <td>" . htmlspecialchars($row['account_number']) . "</td>
                    <td>" . htmlspecialchars($row['account_holder_name']) . "</td>
                    <td>" . htmlspecialchars($row['bank_name']) . "</td>
                    <td>" . htmlspecialchars($row['ifsc_code']) . "</td>
                 </tr>";

            // Add each row data to donations array
            $donations[] = $row;
        }
        echo "</table>";
    } else {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Error: " . pg_last_error($conn) . "'
                });
              </script>";
    }
} else {
    echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'You are not logged in!'
            });
          </script>";
}

// Close database connection
pg_close($conn);
?>

<div class="btn-container">
    <button class="download-btn" onclick="downloadReceipt()">Download Receipt</button>
</div>
</div>

<script>
// Convert donation data to CSV and trigger download
function downloadReceipt() {
    var table = document.getElementById('donation-table');
    var rows = table.querySelectorAll('tr');
    var csvContent = 'data:text/csv;charset=utf-8,';
    var headers = ['Donation Amount', 'Payment Method', 'Donation Date', 'Campaign Title', 'Account Number', 'Account Holder', 'Bank Name', 'IFSC code'];

    // Add headers
    csvContent += headers.join(',') + '\n';

    // Add each row's content
    rows.forEach(function(row, index) {
        if (index === 0) return; // Skip header row
        var cells = row.querySelectorAll('td');
        var rowData = [];
        cells.forEach(function(cell) {
            rowData.push(cell.textContent);
        });
        csvContent += rowData.join(',') + '\n';
    });

    // Create a download link and trigger download
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement('a');
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', 'donation_receipt.csv');
    document.body.appendChild(link); // Required for Firefox
    link.click();
    document.body.removeChild(link); // Clean up
}
</script>

</body>
</html>

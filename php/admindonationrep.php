<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Campaign-wise Donation Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }

        .container {
            margin-top: 50px;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-weight: bold;
        }

        table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
            font-size: 14px; /* Reduced font size to fit content */
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: center;
            white-space: nowrap; /* Prevent text from wrapping */
        }

        th {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .alert {
            margin-top: 20px;
        }

        .no-data {
            text-align: center;
            color: #ff6347;
            font-size: 18px;
            margin-top: 20px;
            font-weight: bold;
        }

        .donor-list {
            margin-top: 10px;
            font-size: 14px;
            text-align: left;
        }

        #logo-container {
            margin-bottom: 20px;
            text-align: center;
        }

        #site-logo {
            width: 150px;
            height: auto;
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

// Check if the user is logged in as admin
if (isset($_SESSION['loggedin_username'])) {
    $loggedin_user = $_SESSION['loggedin_username'];

    // Query to get campaign-wise donation details and account information
    $query = "SELECT c.title AS campaign_title, 
        COUNT(d.donation_id) AS total_donations, 
        SUM(d.donation_amount) AS total_amount,
        STRING_AGG(DISTINCT d.username, ', ') AS donor_names, -- Avoid duplicate donors
        a.account_holder_name, 
        a.account_number, 
        a.bank_name,
        a.ifsc_code
        FROM campaign c
        LEFT JOIN donation d ON c.campaign_id = d.campaign_id
        LEFT JOIN account_details a ON c.campaign_id = a.cmp_id
        GROUP BY c.title, a.account_holder_name, a.account_number, a.bank_name, a.ifsc_code
        ORDER BY c.title ASC";

    $result = pg_query_params($conn, $query, array());

    if ($result) {
        // Check if any rows are returned
        if (pg_num_rows($result) > 0) {
            // Display Site Logo
            echo '<div id="logo-container">
                    <img src="http://localhost/crowdfunding/images/logo.png" alt="Site Logo" id="site-logo">
                  </div>';

            echo "<h2>Campaign-wise Donation Report</h2>";
            echo "<table id='donation-table' class='table table-hover'>
                    <thead>
                        <tr>
                            <th>Campaign Title</th>
                            <th>Account Holder</th>
                            <th>Account Number</th>
                            <th>Bank Name</th>
                            <th>Total Donations</th>
                            <th>Total Amount (₹)</th>
                            <th>Donors</th>
                            <th>IFSC Code</th>
                        </tr>
                    </thead>
                    <tbody>";
            
            // Fetch and display each row of the result set
            while ($row = pg_fetch_assoc($result)) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['campaign_title']) . "</td>
                        <td>" . htmlspecialchars($row['account_holder_name']) . "</td>
                        <td>" . htmlspecialchars($row['account_number']) . "</td>
                        <td>" . htmlspecialchars($row['bank_name']) . "</td>
                        <td>" . htmlspecialchars($row['total_donations']) . "</td>
                        <td>" . htmlspecialchars(number_format($row['total_amount'], 2)) . "</td>
                        <td><div class='donor-list'>" . htmlspecialchars($row['donor_names']) . "</div></td>
                        <td>" . htmlspecialchars($row['ifsc_code']) . "</td>
                      </tr>";
            }
            echo "</tbody></table>";
        } else {
            // No rows returned, display a message
            echo "<h2>Campaign-wise Donation Report</h2>";
            echo "<div class='no-data'>No donations have been made to any campaigns yet.</div>";
        }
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
                text: 'You are not authorized to view this page!'
            });
          </script>";
}

// Close database connection
pg_close($conn);
?>
    
    <div class="btn-container">
        <button class="download-btn btn btn-success" onclick="downloadReceipt()">Download Receipt</button>
    </div>
</div>

<script>
async function downloadReceipt() {
    // Import jsPDF
    const { jsPDF } = window.jspdf;

    // Initialize jsPDF
    const doc = new jsPDF();
    
    // Add Site Logo
    const logo = document.getElementById('site-logo');
    if (logo) {
        try {
            const canvas = await html2canvas(logo);
            const logoData = canvas.toDataURL('image/png');
            doc.addImage(logoData, 'PNG', 10, 10, 50, 20);
        } catch (error) {
            console.error("Error capturing logo:", error);
        }
    }

    // Add Title
    doc.setFontSize(18);
    doc.text("Campaign-wise Donation Report", 105, 25, null, null, 'center');

    // Add Admin/User Name
    const adminName = "<?php echo isset($loggedin_user) ? htmlspecialchars($loggedin_user) : ''; ?>";
    doc.setFontSize(12);
    doc.text(`Report Generated By: ${adminName}`, 10, 35);

    // Extract table data
    const table = document.getElementById('donation-table');
    const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.innerText);
    const rows = Array.from(table.querySelectorAll('tbody tr')).map(row => 
        Array.from(row.querySelectorAll('td')).map(td => td.innerText)
    );

    // Add table using AutoTable
    doc.autoTable({
        head: [headers],
        body: rows,
        startY: 45,
        theme: 'grid',
        styles: { fontSize: 10 },
        headStyles: { fillColor: [0, 123, 255] },
    });

    // Save the PDF
    doc.save('campaign_donation_report.pdf');
}
</script>

</body>
</html>

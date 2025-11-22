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
if($loggedin_username == 'admin'){
    header("Location: http://localhost/crowdfunding/php/logfrm.php");
}

$name_query = "SELECT * FROM registration WHERE username = $1";
$name_query_result = pg_query_params($conn, $name_query, array($loggedin_username));

$name_row = pg_fetch_assoc($name_query_result);

$first_name = $name_row['firstname'];  
$last_name = $name_row['lastname'];    
$email = $name_row['email'];
$address = $name_row['address'];
$mobile_number = $name_row['phoneno'];
$dob = $name_row['dob'];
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

$draft_campaign_query = "SELECT campaign_id FROM campaign WHERE username = $1 AND campaign_status = 'Draft'";
$draft_campaign_result = pg_query_params($conn, $draft_campaign_query, array($loggedin_username));

if ($draft_campaign_result && pg_num_rows($draft_campaign_result) > 0) {
    // There is a draft campaign
    $draft_campaign_row = pg_fetch_assoc($draft_campaign_result);
    $draft_campaign_id = $draft_campaign_row['campaign_id'];

    // Set the draft campaign ID in the session
    $_SESSION['campaign_id'] = $draft_campaign_id;
    
    // Set the JavaScript flag to show the Swal alert
    $hasDraft = true;
} else {
    // No draft campaigns found
    $hasDraft = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.17/dist/sweetalert2.min.css">
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap');

        .dashboard-container {
            width: 100%;
            display: flex;
            background: #eaeaea;
            background-size: 400% 400%;
            flex-direction: row;
            min-height: 100vh;
            animation: fadeIn 1s ease;
            opacity: 1;
        }    

        .left-menu {
            width: 150px;
            background: #3498db;
            color: #fff;
            padding: 20px;
            border: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        body, html{
            margin: 0;
            padding: 0;
            height: 100%;   
        }

        .left-menu-top {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 20px;
        }

        .profile-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            overflow: hidden;
            margin-bottom: 10px;
            background-color: #fff;
        }

        .profile-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ensures the image covers the entire circle without distortion */
        }

        .username {
            font-size: 18px;
            color: #fff;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
        }

        .menu-heading {
            text-align: center;
            font-size: 28px;
            margin-bottom: 30px;
            font-family: 'Montserrat', sans-serif;
            font-weight: bold;
            color: #2c3e50;
            background-color: #f7f9fc;
            padding: 15px 10px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .left-menu-bottom {
            margin-top: auto;
        }

        .profile-details-overlay {
            display: none; 
            position: fixed; 
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6); 
            z-index: 999; 
            justify-content: center;
            align-items: center;
        }

        .profile-details {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1000;
            overflow: hidden;
        }

        .profile-details input {
            display: block;
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .save-button, .close-button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            margin-top: 10px;
        }

        .save-button {
            background-color: #27ae60;
            width: 100%;
        }

        .close-button {
            background-color: #e74c3c;
            position: absolute;
            top: 10px;
            right: 10px;
        }

        .logout-button {
            background-color: #ff0000;
            color: #fff;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
            display: inline-block;
            width: auto;
            text-align: center;
        }

        .logout-button:hover {
            background-color: #cc0000;
        }        
        .right-content {
            flex: 1;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: left;
            margin-top: 50px;
        }
        .app-branding {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px; 
        }

        .app-logo {
            width: 80px; 
            height: auto;
            margin-bottom: 10px;
        }

        .box-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 25px;
        }

        .box {
            width: 300px;
            background-color: #f2f2f2;
            padding: 20px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
        }

        .box:hover {
            transform: scale(1.1);
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        }

        .box img {
            max-width: 100%;
            height: auto;
        }

        .box-subtitle {
            margin-top: 10px;
            text-decoration: none;
        }

        .space-after-boxes {
            margin-top: 80px;
        }
    </style>
</head>
<body>
    <!-- Dashboard Container -->
    <div class="dashboard-container">
        <!-- Left-side Menu -->
        <div class="left-menu">
            <div class="left-menu-top">
                <!-- App Name and Logo -->
                <div class="app-branding">
                    <a href="http://localhost/crowdfunding/php/homepage.php">
                    <img src="http://localhost/crowdfunding/images/logo.png" alt="App Logo" class="app-logo">
                    </a>
                </div>

                <!-- Profile Icon -->
                <div class="profile-icon" onclick="toggleProfileDetails()">
                    <img src="http://localhost/crowdfunding/images/user.png" alt="profile">
                </div>
                <!-- User's First and Last Name -->
                <div class="username"><?php echo htmlspecialchars($first_name . " " . $last_name); ?></div>
            </div>
        </div>

        <!-- Profile Details Overlay (Initially hidden) -->
        <div class="profile-details-overlay" id="profile-details-overlay">
            <div class="profile-details">
                <button class="close-button" onclick="toggleProfileDetails()">X</button>
                <h2>Edit Profile</h2>
                <form id="edit-profile-form">
                    <input type="text" id="firstname" name="firstname" required oninput="validateAlphabet(this)" value="<?php echo htmlspecialchars($first_name); ?>" required>
                    <input type="text" id="lastname" name="lastname" required oninput="validateAlphabet(this)" value="<?php echo htmlspecialchars($last_name); ?>" required>
                    <input type="tel" id="phone" name="phone" placeholder="only 10 numbers" pattern="[0-9]{10}" maxlength="10" required oninput="validatePhoneNumber(this)" value="<?php echo htmlspecialchars($mobile_number); ?>">
                    <input type="email" id="email" name="email" required oninput="suggestEmail(this)" list="email-suggestions" value="<?php echo htmlspecialchars($email); ?>" required>
                    <datalist id="email-suggestions"></datalist>
                    <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($address); ?>">
                    <input type="date" id="dob" name="dob" required onchange="validateDOB()" value="<?php echo ($dob); ?>"><br><br> 
                    <span id="dobError" class="error-message" style="display: none; color: red;"><br>DOB cannot be today or a future date.</span><br><br>
                    <button type="button" class="save-button" onclick="saveProfileDetails();validateForm()">Save</button>
                </form>
                <!-- Logout Button -->
                <a href="http://localhost/crowdfunding/php/logout.php" class="logout-button">Logout</a>
            </div>
        </div>
        
        <!-- Right Content Block -->
        <div class="right-content">
            <!-- Heading Bar -->
            <div class="menu-heading">
                Dashboard
            </div>

            <!-- Box Container -->
            <div class="box-container">
                <div class="box"><a href="http://localhost/crowdfunding/php/mycampaign.php">
                    <img src="http://localhost/crowdfunding/menupics/mycmp.png" width="70" height="70" alt="My Campaigns"></a>
                    <div class="box-subtitle">My Campaigns</div>
                </div>

                <div class="box"><a href="http://localhost/crowdfunding/php/cmpcreatform.php">
                    <img src="http://localhost/crowdfunding/menupics/crecmp.png" width="70" height="70" alt="Create Campaigns"></a>
                    <div class="box-subtitle">Create Campaigns</div>
                </div>

                <div class="box"><a href="http://localhost/crowdfunding/php/campaigneditview.php">
                    <img src="http://localhost/crowdfunding/menupics/editing.png" width="70" height="70" alt="Edit Campaigns"></a>
                    <div class="box-subtitle">Edit Campaigns</div>
                </div>

                <div class="box"><a href="http://localhost/crowdfunding/php/deletecampfrm.php">
                    <img src="http://localhost/crowdfunding/menupics/trash.png" width="70" height="70" alt="Delete Campaigns"></a>
                    <div class="box-subtitle">Delete Campaigns</div>
                </div>

                <div class="box"><a href="http://localhost/crowdfunding/php/donateview.php">
                    <img src="http://localhost/crowdfunding/menupics/donate.png" width="70" height="70" alt="Donate"></a>
                    <div class="box-subtitle">Donate to Campaigns</div>
                </div>

                <div class="box"><a href="http://localhost/crowdfunding/php/mydonations.php">
                    <img src="http://localhost/crowdfunding/menupics/my_donation.png" width="70" height="70" alt="My donations"></a>
                    <div class="box-subtitle">My Donations</div>
                </div>
            </div>

            <div class="space-after-boxes"></div>

            <!-- Output Area (Initially empty, will be populated based on box clicks) -->
            <div id="employerEmployeeContent"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
            function validateForm() {
        var email = document.getElementById("email").value;
        var firstName = document.getElementById("firstname").value;
        var lastName = document.getElementById("lastname").value;
        var address = document.getElementById("address").value;
        var dob = document.getElementById("dob").value;
        var mobile = document.getElementById("phone").value;

        // Debugging logs
        console.log("Validating form...");
        console.log("First Name: ", firstName);
        console.log("Last Name: ", lastName);
        console.log("Mobile: ", mobile);
        console.log("Email: ", email);

        if (!firstName.match(/^[A-Za-z]+$/) || !lastName.match(/^[A-Za-z]+$/)) {
            alert("First Name and Last Name should only contain alphabets");
            return false;
        }

        if (isNaN(mobile) || mobile.length !== 10) {
            alert("Please enter a valid mobile number");
            return false;
        }

        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address");
            return false;
        }

        return true;  // Ensure this returns true only if all validations pass
    }

    function validateAlphabet(input) {
        console.log("Validating alphabets for: ", input.value);
        if (!input.value.match(/^[A-Za-z]*$/)) {
            input.setCustomValidity("This field should only contain alphabets");
        } else {
            input.setCustomValidity("");
        }
        input.reportValidity();
    }

    function suggestEmail(input) {
        var value = input.value;
        var atIndex = value.indexOf("@");

        console.log("Suggesting email domains for: ", value);

        if (atIndex === -1) {
            var domains = ["gmail.com", "yahoo.com", "outlook.com", "hotmail.com"];
            var dataList = document.getElementById("email-suggestions");

            // Clear previous suggestions
            dataList.innerHTML = "";

            // Create new suggestions
            domains.forEach(function(domain) {
                var option = document.createElement("option");
                option.value = value + "@" + domain;
                dataList.appendChild(option);
            });
        }
    }

    function validateDOB() {
        var dobInput = document.getElementById("dob");
        var dobError = document.getElementById("dobError");

        var selectedDate = new Date(dobInput.value);
        var currentDate = new Date();

        // Reset the time part for accurate date comparison
        selectedDate.setHours(0, 0, 0, 0);
        currentDate.setHours(0, 0, 0, 0);

        if (selectedDate >= currentDate) {
            dobError.style.display = "inline";
            dobInput.value = ""; // Clear the invalid date
            console.log("DOB is invalid, set to future date.");
        } else {
            dobError.style.display = "none";
            console.log("DOB is valid.");
        }
    }

    function validatePhoneNumber(input) {
        input.value = input.value.replace(/[^0-9]/g, ''); // Remove non-numeric characters
        if (input.value.length > 10) {
            input.value = input.value.slice(0, 10); // Trim to 10 digits
        }
        console.log("Validated phone number: ", input.value);
    }

        // Toggle the display of the profile details overlay
        function toggleProfileDetails() {
            const overlay = document.getElementById('profile-details-overlay');
            overlay.style.display = (overlay.style.display === 'none' || overlay.style.display === '') ? 'flex' : 'none';
        }

        // Function to save profile details via AJAX
        function saveProfileDetails() {
            const firstname = document.getElementById('firstname').value;
            const lastname = document.getElementById('lastname').value;
            const email = document.getElementById('email').value;
            const address = document.getElementById('address').value;
            const mobile = document.getElementById('phone').value;
            const dob = document.getElementById('dob').value;

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'http://localhost/crowdfunding/php/update_profile.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (xhr.status === 200) {
                    Swal.fire({
                        title: 'Profile Updated!',
                        text: 'Your profile has been successfully updated.',
                        icon: 'success'
                    });
                    toggleProfileDetails(); // Close the form after saving
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: 'There was an error updating your profile. Please try again.',
                        icon: 'error'
                    });
                }
            };
            xhr.send(`firstname=${firstname}&lastname=${lastname}&email=${email}&address=${address}&mobile=${mobile}&dob=${dob}`);
        }
        // Check if there are any drafts
        <?php if ($hasDraft) : ?>
        Swal.fire({
            title: 'Incomplete Campaign!',
            text: 'You have a campaign saved as a draft. Please complete your bank details to activate it.',
            icon: 'warning',
            confirmButtonText: 'Go to Bank Details'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect to account details form when confirmed
                window.location.href = 'http://localhost/crowdfunding/php/account_details_form.php';
            }
        });
    <?php endif; ?>  
    </script>
</body>
</html>

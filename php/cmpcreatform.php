<?php
    // Start a session (if not already started)
session_start();
// Check if the user is logged in
if (isset($_SESSION["loggedin_username"])) {
    $username = $_SESSION["loggedin_username"];
} else {
    // User is not logged in, handle as needed (e.g., redirect to the login page)
	header("Location: http://localhost/crowdfunding/php/logfrm.php");
    exit();
}
?>

<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>FUNDIFY.com</title>
	<link rel="stylesheet" type="text/css" href="http://localhost/crowdfunding/css/campcreation.css">
</head>
<script>
        function validateDescription() {
            var description = document.getElementById("desc").value;
            var words = description.trim().split(/\s+/).length;
            if (words > 200) {
                alert("Description should not exceed 200 words.");
                return false;
            }
            return true;
        }
		// Function to validate and transform the title input to uppercase
		function validateTitle() {
            var titleField = document.getElementById("title");
            var titleValue = titleField.value.toUpperCase();
            titleField.value = titleValue; // Convert to uppercase

            if (titleValue.length > 25) { // Check if the title exceeds 25 characters
                alert("The title should not exceed 25 characters.");
                return false;
            }

            if (/[^A-Z ]/.test(titleValue)) { // Check if there are non-uppercase letters or non-spaces
                alert("The title should only contain uppercase letters and spaces.");
                return false;            
			}
            return true;
        }
		// Function to validate that all required fields are filled
		function validateRequiredFields() {
            var requiredFields = document.querySelectorAll('input[required], textarea[required], select[required]');
            for (var i = 0; i < requiredFields.length; i++) {
                if (requiredFields[i].value.trim() === "") {
                    alert("Please fill out all required fields.");
                    return false;
                }
            }
            return true;
        }
		// Function to validate that the Fund Target field contains only numeric values
		function validateFundTarget() {
        	var fundTarget = document.getElementById("fundt").value;
        	if (!/^\d+$/.test(fundTarget)) {
            	alert("Fund Target must be a numeric value.");
            	return false;
        	}
        return true;
    	}
		// Function to validate the Bank Account Number (just an example for numeric check)
		function validateBankAccount() {
        	var accountNumber = document.getElementById("account_number").value;
        	if (!/^\d+$/.test(accountNumber)) {
            	alert("Bank Account Number must be a numeric value.");
            	return false;
        	}
        return true;
    	}

        function validateForm() {
            return validateTitle() && validateDescription() && validateRequiredFields() && validateFundTarget() && validateBankAccount();
        }
		</script>

<body>
	<div class="container">
	<form method="post" action="http://localhost/crowdfunding/php/campaign.php" enctype="multipart/form-data" onsubmit="return validateForm();">

		<h1>Create your campaign</h1>
		<img src="http://localhost/crowdfunding/images/createcmp.gif" width="70" height="70" alt="login"><br>


		<input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">

		<label for="title">Title:</label>
		<input type="text" id="title" name="title" oninput="this.value = this.value.toUpperCase();" maxlength="25" required><br><br>

		<label for="desc">Description:</label>
		<textarea id="desc" name="desc" rows="5" cols="50" maxlength="2000" placeholder="not exceed 200 words" required></textarea><br><br>

		<?php
		$host = "localhost";
		$port = "5432";
		$dbname = "crowdfunding_db";
		$user = "postgres";
		$password = "venda";

		$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

		if (!$conn) {
    		echo "Failed to connect to the database.";
		}


		$query = "SELECT category_name FROM category";
		$result = pg_query($conn, $query);

		if (!$result) {
    		die("Error in SQL query: " . pg_last_error());
		}
		?>

		<label for="category">Category:</label>
		<select id="category" name="category" required>
    	<?php
    	while ($row = pg_fetch_assoc($result)) {
	        echo "<option value='" . htmlspecialchars($row['category_name']) . "'>" . htmlspecialchars($row['category_name']) . "</option>";
    	}
    	?>
		</select>

		<?php

		pg_free_result($result);


		pg_close($conn);
		?>
		<br><br>

		<label for="rel_img">Images:</label>
        <input type="file" name="rel_img" accept="image/*" optional>
		<br><br>

		<label for="fundt">Fund Target:</label>
		<input type="text" id="fundt" name="fundt" required><br><br>

		<label for="end_date">Ending Date:</label>
		<input type="date" name="end_date" required><br><br>


		<label for="leg_img">Authorised Documents Image:</label>
        <input type="file" id="legal" name="leg_img" accept="image/*" required>
		<br><br>

		<div class="button-container">
			<button type="Submit">Create</button>
		    <button type="Reset">Reset</button><br><br>
		</div>    
	</div>
	</form>

</body>
</html>
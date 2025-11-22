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
    //Redirect to the login page or show an error message
    header("Location: http://localhost/crowdfunding/php/logfrm.php");
    exit();
}

if (isset($_POST['edit'])) {
    $id_to_edit = $_POST['id'];

    $query = "SELECT * FROM campaign WHERE campaign_id = $1";
    $result = pg_query_params($conn, $query, array($id_to_edit));
    if ($result && pg_num_rows($result) > 0) {
        $row = pg_fetch_assoc($result);
        $title = $row['title'];
        $desc = $row['description'];
        $fundt = $row['fundtarget'];
        $end_date = $row['camp_end_date'];
        $selected_category = $row['category'];
        $image_data = pg_unescape_bytea($row['image_videos']);
    } else {
        echo "Campaign not found.";
        exit;
    }

    $query2 = "SELECT category_name FROM category";
    $result2 = pg_query($conn, $query2);
            // Check if the query was successful
    if (!$result2) {
        die("Query failed");
    }}



?>
<html>
<head>
    <title>Edit Campaign</title>
    <link rel="stylesheet" type="text/css" href="http://localhost/crowdfunding/css/editcampaign.css">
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

        function validateForm() {
            return validateTitle() && validateDescription() && validateRequiredFields() && validateFundTarget();
        }
		</script>

<body>
    <div class="container">
        <h1>Edit Campaign</h1>
        <img id="iconimage" src="http://localhost/crowdfunding/images/editcmp.gif" alt="edit">
        <br><br>
        <form action="http://localhost/crowdfunding/php/update_campaign.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm();">
    <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['campaign_id']); ?>" />

    <label for="title">Title:</label>
    <input type="text" id="title" name="title" oninput="this.value = this.value.toUpperCase();" maxlength="25" required value="<?php echo htmlspecialchars($title); ?>"><br><br>

    <label for="desc">Description:</label>
    <textarea id="desc" name="desc" rows="5" cols="50" maxlength="2000" placeholder="not exceed 200 words" required ><?php echo htmlspecialchars($desc); ?></textarea><br><br>		

    <label for="category">Category:</label>
    <?php
     echo '<select name="category" id="ct">';
     echo '<option value="select">select category</option>';
        while ($row = pg_fetch_assoc($result2))
        {
            echo '<option value="' . $row['category_name'] . '">' . htmlspecialchars($row['category_name']) . '</option>';
        }
        echo '</select><br><br>';
     pg_free_result($result2);
     pg_close($conn);
     ?>

    <label for="image">Upload/Replace Image/Videos:</label>
    <input type="file" name="image" id="image"><br><br>

        <?php if (isset($image_data)): ?>
            <label for="current_image">Current Image/Videos:</label><br>
            <img src="data:image/jpeg;base64,<?php echo base64_encode($image_data); ?>" alt="Campaign Image" width="200"><br><br>
        <?php endif; ?>

    <label for="fundt">Fund Target:</label>
    <input type="text" id="fundt" name="fundt" required value="<?php echo htmlspecialchars($fundt); ?>"><br><br>

    <label for="end_date">Ending Date:</label>
    <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>"><br><br>

    <button type="submit" name="update">Edit</button>
</form>

    </div>
</body>
</html>

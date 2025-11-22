<?php
// Start a session only if one isn't already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="http://localhost/crowdfunding/css/logform.css"> 
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Audiowide&effect=3d">
</head>
<body>
<nav class="navbar">
        <div class="logo">
            <a href="http://localhost/crowdfunding/php/homepage.php"><img src="http://localhost/crowdfunding/images/logo.png" alt="Logo"></a>
        </div>
        <span class="navbar-title"><a href="http://localhost/crowdfunding/php/homepage.php">Fundify</a></span>
        <ul class="nav-links">
            <li><a href="http://localhost/crowdfunding/php/homepage.php">Home</a></li>
            <li><a href="http://localhost/crowdfunding/php/regiform.php">Register</a></li>
            <li><a href="http://localhost/crowdfunding/php/logfrm.php">Login</a></li>
            <li><a href="http://localhost/crowdfunding/php/donateview.php">Campaigns</a></li>
            <li><a href="http://localhost/crowdfunding/html/categoriesdt.html">Categories</a></li>
            <li><a href="http://localhost/crowdfunding/html/contact.html">Contact</a></li>
            <div>&nbsp;</div>
        </ul>
    </nav>

<div class="container">
    <?php
    if (isset($_SESSION['success_message'])) {
        echo "<div class='success-message' style='color: green; text-align: center; font-weight: bold;'>";
        echo $_SESSION['success_message'];
        echo "</div>";
        unset($_SESSION['success_message']); // Clear the success message after displaying it
    }
    ?>
    <h1>Login</h1>
    <img src="http://localhost/crowdfunding/images/login.gif" width="70" height="70" alt="login"><br>
    <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post">
        <label for="uname">Username:</label>
        <input type="text" id="uname" name="uname" required><br><br>

        <label for="pass">Password:</label>
        <input type="password" id="pass" name="pass" required><br><br>

        <button type="submit">Login</button>
    </form>
    <a href="http://localhost/crowdfunding/php/regiform.php" class="register-link">Not a user? Register</a>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $host = "localhost";
        $port = "5432";
        $dbname = "crowdfunding_db";
        $user = "postgres";
        $pwd = "venda";

        // Connect to PostgreSQL database
        $conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$pwd");
        if (!$conn) {
            die("Connection failed: " . pg_last_error());
        }

        // Retrieve username and password from form
        $username = $_POST["uname"];
        $password = $_POST["pass"];

        // SQL query to check username and password
        $sql = "SELECT * FROM login WHERE username = '$username' AND password = '$password'";
        $user_dashboard = "http://localhost/crowdfunding/php/userdashadv.php";
        $admin_dashboard = "http://localhost/crowdfunding/php/admindash.php";

        $result = pg_query($conn, $sql);

        if (pg_num_rows($result) == 1) {
            // Valid username and password
            $_SESSION["loggedin_username"] = $username;
            // Redirect to appropriate dashboard
            if ($username == 'admin') {
                header("Location: $admin_dashboard");
            } else {
                header("Location: $user_dashboard");
            }
            exit();
        } else {
            // Invalid username or password
            echo '<p style="color: red;">Invalid username or password.</p>';
        }

        // Close the database connection
        pg_close($conn);
    }
    ?>
</div>    
</body>
</html>

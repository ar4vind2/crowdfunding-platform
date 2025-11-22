<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" type="text/css" href="http://localhost/crowdfunding/css/regfrmcss.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Audiowide&effect=3d">
</head>
<body>
    <script>
        function validateForm() {
            var userName = document.getElementById("uname").value;
            var password = document.getElementById("pass").value;
            var confirmPassword = document.getElementById("cpass").value;
            var email = document.getElementById("email").value;
            var firstName = document.getElementById("fname").value;
            var lastName = document.getElementById("lname").value;
            var address = document.getElementById("address").value;
            var dob = document.getElementById("dob").value;
            var mobile = document.getElementById("phoneno").value;

            // Check username length
            if (userName.length > 12 || userName.length < 8) {
                alert("Username should be between 8-12 characters");
                return false;
            }

            if (!firstName.match(/^[A-Za-z]+$/) || !lastName.match(/^[A-Za-z]+$/)) {
                alert("First Name and Last Name should only contain alphabets");
                return false;
            }

            if (password !== confirmPassword) {
                alert("Password and confirm password do not match");
                return false;
            }
            if (password.length < 6) {
                alert("Password must be at least 6 characters long");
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

            return true;
        }

        function validateAlphabet(input) {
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
            
            // If '@' is already present, no need to show suggestions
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
            } else {
                dobError.style.display = "none";
            }
        }

        function validatePhoneNumber(input) {
            input.value = input.value.replace(/[^0-9]/g, ''); // Remove non-numeric characters
            if (input.value.length > 10) {
                input.value = input.value.slice(0, 10); // Trim to 10 digits
            }
        }

        function checkPasswordStrength() {
            var password = document.getElementById("pass").value;
            var strengthText = document.getElementById("strengthText");

            var strength = 0;

            if (password.length === 0) {
                strengthText.innerHTML = ""; // Clear the strength text if the password field is empty
                return;
            }

            // Check for different strength criteria
            if (password.length >= 8) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[@$!%*?&#]/)) strength++;

            // Update strength text based on the strength value
            switch (strength) {
                case 0:
                case 1:
                    strengthText.innerHTML = "<br>Password Strength: Very Weak";
                    strengthText.style.color = "red";
                    break;
                case 2:
                    strengthText.innerHTML = "<br>Password Strength: Weak";
                    strengthText.style.color = "orange";
                    break;
                case 3:
                    strengthText.innerHTML = "<br>Password Strength: Good";
                    strengthText.style.color = "yellow";
                    break;
                case 4:
                    strengthText.innerHTML = "<br>Password Strength: Strong";
                    strengthText.style.color = "blue";
                    break;
                case 5:
                    strengthText.innerHTML = "<br>Password Strength: Very Strong";
                    strengthText.style.color = "green";
                    break;
            }
        }
        function checkPasswordMatch() {
            var password = document.getElementById("pass").value;
            var confirmPassword = document.getElementById("cpass").value;
            var tickMark = document.getElementById("tickMark");
            var errorMessage = document.getElementById("passwordMismatch");

            // Only show error message after the user starts typing in the confirm password field
            if (confirmPassword.length > 0) {
                if (password === confirmPassword) {
                    tickMark.style.display = "inline";
                    errorMessage.style.display = "none";
                } else {
                    tickMark.style.display = "none";
                    errorMessage.style.display = "inline";
                }
            } else {
                tickMark.style.display = "none";
                errorMessage.style.display = "none";
            }
        }
    </script>
    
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
            <li><a href="http://localhost/crowdfunding/html/contact.html">Contact</a></li><div>&nbsp;</div>
        </ul>
    </nav>

    <div class="container">
        <form method="post" action="http://localhost/crowdfunding/php/register.php" onsubmit="return validateForm()">
            <h1>Register</h1>
            <img id="register" src="http://localhost/crowdfunding/images/register.gif" width="70" height="70" alt="register"><br>
              
            <label for="fname">First Name:</label>
            <input type="text" id="fname" name="fname" required oninput="validateAlphabet(this)"><br><br>

            <label for="lname">Last Name:</label>
            <input type="text" id="lname" name="lname" required oninput="validateAlphabet(this)"><br><br>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required oninput="suggestEmail(this)" list="email-suggestions"><br><br>
            <datalist id="email-suggestions"></datalist>

            <label for="addres">Address:</label>
            <textarea id="addres" name="addres" rows="4" cols="50" required></textarea><br><br>

            <label for="dob">DOB:</label>
            <input type="date" id="dob" name="dob" required onchange="validateDOB()">
            <span id="dobError" class="error-message" style="display: none; color: red;"><br>DOB cannot be today or a future date.</span><br><br>

            <label for="phoneno">Mobile:</label>
            <input type="tel" id="phoneno" name="phoneno" placeholder="only 10 numbers" pattern="[0-9]{10}" maxlength="10" required oninput="validatePhoneNumber(this)"><br><br>

            <label for="uname">Username:</label>
            <input type="text" id="uname" name="uname" placeholder="not exceed 12 characters" required><br><br>

            <label for="pass">Password:</label>
            <input type="password" id="pass" name="pass" required oninput="checkPasswordStrength(); checkPasswordMatch()">
            <span id="strengthText"></span>

            <label for="cpass">Confirm Password:</label>
            <input type="password" id="cpass" name="cpass" required oninput="checkPasswordMatch()">
            <span id="tickMark" class="tick-mark" style="display: none;">✔</span>
            <span id="passwordMismatch" class="password-mismatch error-message" style="display: none;"><br>Passwords do not match.</span><br><br>

            <div class="button-container">
                <button type="submit">Register</button>
                <button type="reset">Reset</button><br><br>
                <?php
                if (isset($_SESSION['email_exists']) && $_SESSION['email_exists']) {
                    echo '<span id="errorText">Email already exists. Please choose a different email.</span>';
                    unset($_SESSION['email_exists']);
                }
                ?>
            </div>
            <a href="http://localhost/crowdfunding/php/logfrm.php" class="login-link">Already a user? Login</a>
        </form>
    </div>
</body>
</html>

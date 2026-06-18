<?php
// Start the session
session_start();

// Regenerate session ID for better security
session_regenerate_id(true);

// Include the database connection file
include('dbconnect.php');

// Show all errors during development
error_reporting(E_ALL);

// Check if the signup form was submitted
if(isset($_POST['signup'])) {

    // Get and clean form input values
    $user_fname = trim($_POST['reg_fullname']);
    $user_pass = trim($_POST['reg_password']);
    $user_email = trim($_POST['reg_email']);

    // Set default user role as customer
    $user_type = 'customer';
    
    // Encrypt the user password
    $hashed_password = password_hash($user_pass, PASSWORD_DEFAULT);
    
    // Prepare SQL query to insert user details
    $stmt = $globe_conn->prepare("INSERT INTO users (full_name,email_address,account_password,user_role) VALUES(?,?,?,?)");

    // Stop the page if query preparation fails
    if(!$stmt) {
        die("Prepare failed: " . $globe_conn->error);
    }

    // Bind form values to the SQL query
    $stmt->bind_param("ssss", $user_fname, $user_email, $hashed_password, $user_type);

    try {
    // Execute the registration query
    if ($stmt->execute()) {
        echo "<script>alert('Registration Successful!'); window.location.href = 'login.php';</script>";
    }

    // Handle database errors
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo "<script>alert('Error: This email address is already registered! Please log in or use a different email.');</script>";
    } else {
        echo "<script>alert('An unexpected database error occurred.');</script>";
    }
}

    // Close the prepared statement
    $stmt->close();
}

// Close the database connection
mysqli_close($globe_conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GlobeTrek - Join With Us</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F8FAFC;
            color: #1E293B;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .register-container {
            background-color: #ffffff;
            padding: 40px 35px;
            border-radius: 15px;
            box-shadow: 0px 15px 35px rgba(0, 75, 135, 0.08);
            width: 360px;
            border-top: 5px solid #10B981;
        }

            .register-container h2 {
                color: #004B87;
                text-align: center;
                margin-bottom: 5px;
                font-size: 28px;
                letter-spacing: 1px;
                font-weight: 800;
            }

                .register-container h2 .trek-text {
                    color: #10B981;
                }

        .register-subtitle {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 20px;
        }

            .input-group label {
                display: block;
                margin-bottom: 8px;
                color: #1E293B;
                font-weight: 600;
                font-size: 13px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .input-group input {
                width: 100%;
                padding: 14px 15px;
                border: 2px solid #e2e8f0;
                border-radius: 8px;
                box-sizing: border-box;
                font-size: 14px;
                color: #1E293B;
                background-color: #F8FAFC;
                font-family: 'Poppins', sans-serif;
                transition: 0.3s ease;
            }

                .input-group input:focus {
                    border-color: #004B87;
                    background-color: #ffffff;
                    outline: none;
                    box-shadow: 0 0 0 3px rgba(0, 75, 135, 0.1);
                }

        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

            .password-wrapper input {
                padding-right: 40px;
            }

        .eye-icon {
            position: absolute;
            right: 15px;
            cursor: pointer;
            font-size: 16px;
            color: #64748b;
            transition: 0.3s;
        }

            .eye-icon:hover {
                color: #004B87;
            }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background-color: #10B981;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

            .btn-submit:hover {
                background-color: #059669;
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
            }

        .links {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #64748b;
        }

            .links a {
                color: #004B87;
                text-decoration: none;
                font-weight: bold;
                transition: 0.3s;
            }

                .links a:hover {
                    color: #F59E0B;
                    text-decoration: underline;
                }
    </style>
</head>
<body>

    <!-- Register page main container -->
    <div class="register-container">

        <!-- Website name -->
        <h2>GLOBE<span class="trek-text">TREK</span></h2>

        <!-- Register page subtitle -->
        <p class="register-subtitle">Create an account to start your journey.</p>

        <!-- Registration form -->
        <form name="regform" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">

            <!-- Full name input field -->
            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="reg_fullname" required placeholder="Enter your full name">
            </div>

            <!-- Email address input field -->
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="reg_email" required placeholder="Enter your email address">
            </div>

            <!-- Password input field -->
            <div class="input-group">
                <label>Password</label>
                <div class="password-wrapper">
                    <input type="password" name="reg_password" id="reg_pass" required placeholder="Create a password">

                    <!-- Eye icon for password visibility -->
                    <i class="fa-solid fa-eye eye-icon" id="eye_icon" onclick="togglePassword()"></i>
                </div>
            </div>

            <!-- Register button -->
            <div>
                <button type="submit" name="signup" class="btn-submit">Register Now <i class="fa-solid fa-user-plus" style="margin-left: 5px;"></i></button>
            </div>
        </form>
        
        <!-- Login page link -->
        <div class="links">
            <p>Already have an account? <a href="login.php">Login Here</a></p>
        </div>
    </div>

    <script>
        // Show or hide the password
        function togglePassword() {

            // Get the password input and eye icon
            var pwdInput = document.getElementById("reg_pass");
            var eyeIcon = document.getElementById("eye_icon");

            // Check if the password is hidden
            if (pwdInput.type === "password") {

                // Show the password
                pwdInput.type = "text";

                // Change the icon to eye-slash
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");

                // Highlight the icon color
                eyeIcon.style.color = "#004B87";
            } else {

                // Hide the password
                pwdInput.type = "password";

                // Change the icon back to eye
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");

                // Reset the icon color
                eyeIcon.style.color = "#64748b";
            }
        }
    </script>
</body>
</html>
<?php
    // Start the session
    session_start();

    // Check if logout request is received
    if(isset($_GET['logout'])) {
        // Clear all session variables
        session_unset();   

        // Destroy the current session
        session_destroy();

        // Redirect user to home page
        header("Location: index.php"); 
        exit();
    }

    // Load database connection file
    include('dbconnect.php');

    // Show all PHP errors
    error_reporting(E_ALL);
    
    // If user is already logged in, redirect to home page
    if(isset($_SESSION['active_user_id'])) {
        header("Location: index.php");
        exit();
    }

    // Check if login button is clicked
    if(isset($_POST["login_btn"])) {
        // Get form inputs and remove extra spaces
        $usern = trim($_POST["log_email"]);
        $passw = trim($_POST["log_password"]);
        
        // Prepare SQL query to select user by email
        $sql="SELECT user_id,full_name,account_password,user_role FROM users WHERE email_address=?";
        $stmt=$globe_conn->prepare($sql);

        if($stmt) {
            // Bind email value to the SQL query
            $stmt->bind_param("s", $usern);

            // Execute the SQL query
            $stmt->execute();

            // Get query result
            $result=$stmt->get_result();

            // Fetch user data as an array
            $row=$result->fetch_assoc();

            // Check if user exists and password is correct
            if($row && password_verify($passw, $row['account_password'])) {
                // Store logged-in user details in session
                $_SESSION['active_user_id'] = $row['user_id'];
                $_SESSION['active_user_name'] = $row['full_name'];
                $_SESSION['active_user_role'] = $row['user_role'];

                // Show success message and redirect to home page
                echo '<script type="text/javascript">alert("Welcome Back, ' . $row['full_name'] . '! You have successfully logged in."); window.location = "index.php"</script>';
            } else {
                // Show error message if login details are incorrect
                echo "<script>alert('Incorrect email address or password. Please try again');</script>";
            }

            // Close prepared statement
            $stmt->close();
        } else {
            // Show error if SQL statement preparation fails
            echo "<script>alert('System Error: Could not prepare statement.');</script>";
        }
    }

    // Close database connection
    mysqli_close($globe_conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GlobeTrek - Login</title>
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

    .login-container {
        background-color: #ffffff;
        padding: 40px 35px;
        border-radius: 15px;
        box-shadow: 0px 15px 35px rgba(0, 75, 135, 0.08);
        width: 360px;
        border-top: 5px solid #10B981;
    }

        .login-container h2 {
            color: #004B87;
            text-align: center;
            margin-bottom: 5px;
            font-size: 28px;
            letter-spacing: 1px;
            font-weight: 800;
        }

            .login-container h2 .trek-text {
                color: #10B981;
            }

    .login-subtitle {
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
    <!-- Login box container -->
    <div class="login-container">
        <!-- Website logo title -->
        <h2>GLOBE<span class="trek-text">TREK</span></h2>

        <!-- Login page subtitle -->
        <p class="login-subtitle">Welcome back! Please enter your details.</p>

        <!-- Login form -->
        <form name="logForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <!-- Email input field -->
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="log_email" required placeholder="Enter your email">
            </div>

            <!-- Password input field -->
            <div class="input-group">
                <label>Password</label>
                <div class="password-wrapper">
                    <input type="password" name="log_password" id="log_pass" required placeholder="Enter your password">

                    <!-- Password show or hide icon -->
                    <i class="fa-solid fa-eye eye-icon" id="eye_icon" onclick="toggleLoginPassword()"></i>
                </div>
            </div>

            <!-- Login submit button -->
            <button type="Submit" name="login_btn" class="btn-submit">Login <i class="fa-solid fa-arrow-right-to-bracket" style="margin-left: 5px;"></i></button>
        </form>
        
        <!-- Register page link -->
        <div class="links">
            <p>Don't have an account? <a href="register.php">Create an account</a></p>
        </div>
    </div>

    <script>
        // Show or hide login password
        function toggleLoginPassword() {
            // Get password input and eye icon
            var pwdInput = document.getElementById("log_pass");
            var eyeIcon = document.getElementById("eye_icon");

            // If password is hidden, show it
            if (pwdInput.type === "password") {
                pwdInput.type = "text";

                // Change icon to eye slash
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");

                // Highlight icon color
                eyeIcon.style.color = "#004B87";
            } else {
                // Hide the password again
                pwdInput.type = "password";

                // Change icon back to eye
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");

                // Reset icon color
                eyeIcon.style.color = "#64748b";
            }
        }
    </script>
</body>
</html>
<?php
// START PHP SESSION
session_start();

$error_message = '';
$username ="";
$email = "";
$password = "";
$new_password = "";

// CHECK IF FORM WAS SUBMITTED
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $email = $_POST['email'] ?? '';
    $new_password = $_POST['new_password'] ?? '';


    // HARDCODED CREDENTIALS (based on your image)
    // In a real app, you would check these against a database using password_verify()
    if ($password !== $new_password) {
        $email = $_POST["email"];
        $error_message = "Passwords do not match.";
    }
    else if (str_starts_with($email, '@') === true || str_contains($email, '@') === false 
                || str_contains($email, '.com') === false || str_contains($email, '@.com') === true) {
        $email = $_POST["email"];
        $error_message = "Invalid email";
    }
    else if ($username === "" || $email === "") {
        $error_message = "Please fill out fields";
    }
    else {
        if ($username === "testu"){
            $error_message = "Invalid username";
        }
        else {
            $_SESSION['loggedin'] = true;
            $_SESSION['user'] = $username;
            echo "<script>alert('Logged in as $username');</script>";
        }

    }



}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bullseye Login</title>
    <style>
        /* --- CSS STYLING --- */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* Dark gradient background matching the photo */
            background: radial-gradient(circle at center, #4a0000, #0f0f0f 80%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .login-wrapper {
            position: relative;
            width: 100%;
            max-width: 500px;
            display: flex;
            align-items: center;
        }

        /* The Back Arrow (<) */
        .back-arrow {
            position: absolute;
            left: -60px; /* Positioned to the left of the box */
            font-size: 40px;
            color: #ddd;
            text-decoration: none;
            font-weight: 100;
            cursor: pointer;
        }

        /* The Main Login Card */
        .login-card {
            background-color: #383838; /* Dark grey container */
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            width: 100%;
        }

        .header-section {
            display: flex;
            flex-direction: column; /* Stacks the logo and text top-to-bottom */
            align-items: center;    /* Centers everything horizontally */
            text-align: center;     /* Ensures the text itself is centered */
            margin-bottom: 25px;
            gap: 10px;              /* Controls the space between the logo and the text */
        }

                /* Standard color for the link */
        .signup-link {
            color: #070353; 
            text-decoration: none; /* Optional: removes the underline */
        }

        /* Changes the color when the user hovers their mouse over it */
        .signup-link:hover {
            color: #070255; 
            text-decoration: underline; /* Optional: adds underline on hover */
        }

        .logo-container {
            margin-bottom: 0;
        }

        /* Placeholder style for the logo */
        .logo-placeholder {
            font-size: 24px;
            font-weight: bold;
            font-style: italic;
            display: inline-block;
            background: linear-gradient(to right, #fff, #ccc);
            -webkit-background-clip: text;
            border-bottom: 2px solid red;
        }
        
        /* If you have the actual image, use this class instead */
        .logo-img {
           max-width: 100px;
            display: block;
            border-radius: 15px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 16px;
            color: #f0f0f0;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border-radius: 5px;
            border: none;
            font-size: 16px;
            box-sizing: border-box; /* Ensures padding doesn't widen element */
            outline: none;
        }

        /* The Red Login Button */
        .login-btn {
            width: 100%;
            padding: 12px;
            background-color: #eb1414; /* Bright red */
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            margin-top: 20px;
            transition: background 0.3s;
        }

        .login-btn:hover {
            background-color: #b01515;
        }

        .error-msg {
            color: #ff6b6b;
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }

        .input-wrapper {
            position: relative; /* This allows us to position the icon inside this container */
            display: flex;
            align-items: center;
        }

        .toggle-icon {
            position: absolute;
            right: 15px;
            width: 22px; /* Controls the size of your custom icon */
            height: auto;
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.2s;
            user-select: none;
        }

        .toggle-icon:hover {
            opacity: 1;
        }  

    </style>
</head>

<script>
    function togglePassword(inputId, icon) {
        // Find the specific input field we want to change
        const passwordInput = document.getElementById(inputId);
        
        // If the type is currently 'password' (hidden), change it to 'text' (visible)
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.src = 'eye_open.png'; // Change icon to close
        } else {
            // Otherwise, change it back to 'password' (hidden)
            passwordInput.type = 'password';
            icon.src = 'eye_close.png'; // Change icon back to the eye
        }
    }
</script>

<body>

    <div class="login-wrapper">
        <a href="?page=homepage" class="back-arrow">&#10094;</a>

        <div class="login-card">
            <div class = "header-section">
                <div class="logo-container">
                    <img class="logo-img" src="Bullseye.png" alt="Bullseye logo">
                </div>

            </div>
            <form action="" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value= <?php echo $username; ?> >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" value= <?php echo $email; ?> >
                </div>

                <div class="form-group">
                    <label for="password">New Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" value="" required>
                        <img src="eye_close.png" alt="Show Password" class="toggle-icon" onclick="togglePassword('password', this)">
                        </div>
                </div>

                <div class="form-group">
                    <label for="new_password">Confirm Password</label>
                    <input type="password" id="new_password" name="new_password" value="" required>
                </div>

                <button type="submit" class="login-btn">Sign Up</button>
                <p>Already have an account? <a href="?page=log_in" class="signup-link">Log in</a></p>

            </form>

            <?php if ($error_message): ?>
                <div class="error-msg"><?php echo $error_message; ?></div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
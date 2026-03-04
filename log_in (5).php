<?php
session_start();
require __DIR__ . "/../db.php";

$message = '';
$error = '';
$user = [
    'username' => '',
    'name' => '',
    'bio' => '',
    'avatar_path' => ''
];

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    $error = "You need to log in.";
} else {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT username, name, bio, avatar_path FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    if ($row) {
        $user = $row;
    } else {
        $error = "User not found.";
    }
    $stmt->close();
}

$username = $user['username'];
$avatar_url = "https://ui-avatars.com/api/?name=" . urlencode($user['username']) . "&background=random&color=fff";
$can_edit = empty($error);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-dark: #121212;
            --card-bg: #1e1e1e;
            --accent-red: #eb1414;
            --text-white: #ffffff;
            --text-grey: #a0a0a0;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: var(--bg-dark);
            color: var(--text-white);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-grey);
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px;
            background-color: var(--card-bg);
            border: 1px solid #333;
            border-radius: 8px;
            color: var(--text-white);
            font-size: 14px;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            outline: none;
            border-color: var(--accent-red);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background-color: #1a4d2e;
            color: #90ee90;
        }

        .alert-error {
            background-color: #4d1a1a;
            color: #ff6b6b;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: var(--accent-red);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #cc0811;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: var(--accent-red);
            text-decoration: none;
            font-size: 14px;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-left">
            <a href="?page=profile_page" style="color: white; font-size: 20px; text-decoration: none;">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
        </div>
    </nav>

    <div class="container">
        <h1>Edit Profile</h1>

        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form id="editProfileForm" method="POST" action="../backend/edit_profile.php" data-can-edit="<?php echo $can_edit ? '1' : '0'; ?>">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" placeholder="Enter your name" required <?php echo $can_edit ? '' : 'disabled'; ?>>
            </div>

            <div class="form-group">
                <label for="bio">Bio <span id="charCount" style="color: var(--text-grey); font-size: 12px;">(0/300)</span></label>
                <textarea id="bio" name="bio" maxlength="300" placeholder="Tell us about yourself..." <?php echo $can_edit ? '' : 'disabled'; ?>><?php echo htmlspecialchars($user['bio']); ?></textarea>
            </div>

            <button type="submit" <?php echo $can_edit ? '' : 'disabled'; ?>>Update Profile</button>
        </form>

        <div class="back-link">
            <a href="?page=profile_page">← Back to Profile</a>
        </div>
    </div>

    <script>
        // Character counter for bio
        const bioTextarea = document.getElementById('bio');
        const charCount = document.getElementById('charCount');
        const form = document.getElementById('editProfileForm');
        const successAlert = document.querySelector('.alert-success');
        const errorAlert = document.querySelector('.alert-error');
        
        function updateCharCount() {
            const length = bioTextarea.value.length;
            charCount.textContent = `(${length}/300)`;
        }
        
        // Update on page load
        updateCharCount();
        
        // Update as user types
        bioTextarea.addEventListener('input', updateCharCount);

        if (form.dataset.canEdit === '1') {
            form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (successAlert) successAlert.remove();
            if (errorAlert) errorAlert.remove();

            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                const container = document.querySelector('.container');
                const alert = document.createElement('div');
                alert.className = `alert ${data.success ? 'alert-success' : 'alert-error'}`;
                alert.textContent = data.message || 'Unexpected response.';
                container.insertBefore(alert, form);
            } catch (err) {
                const container = document.querySelector('.container');
                const alert = document.createElement('div');
                alert.className = 'alert alert-error';
                alert.textContent = 'Unable to update profile. Please try again.';
                container.insertBefore(alert, form);
            }
            });
        }
    </script>

</body>
</html>
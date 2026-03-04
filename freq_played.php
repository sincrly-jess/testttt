<?php
session_start();
require __DIR__ . "/../db.php";

$error = '';
$user = [
    'username' => '',
    'email' => '',
    'avatar_path' => ''
];

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    $error = "You need to log in.";
} else {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT username, email, avatar_path FROM users WHERE id = ? LIMIT 1");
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

$avatar_url = "https://ui-avatars.com/api/?name=" . urlencode($user['username']) . "&background=random&color=fff";
$can_use = empty($error);

// Load friends from database
$friends = [];
$all_users = [];
if ($can_use) {
    // Get accepted friends
    $stmt = $conn->prepare("
        SELECT 
            CASE 
                WHEN user_id = ? THEN friend_id 
                ELSE user_id 
            END as friend_id
        FROM friends 
        WHERE (user_id = ? OR friend_id = ?)
        AND status = 'accepted'
    ");
    $stmt->bind_param("iii", $user_id, $user_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $friend_ids = [];
    while ($row = $result->fetch_assoc()) {
        $friend_id = $row['friend_id'];
        $friend_ids[] = $friend_id;
        
        $friend_stmt = $conn->prepare("
            SELECT id, username 
            FROM users 
            WHERE id = ?
        ");
        $friend_stmt->bind_param("i", $friend_id);
        $friend_stmt->execute();
        $friend_result = $friend_stmt->get_result();
        $friend_row = $friend_result->fetch_assoc();
        
        if ($friend_row) {
            $friends[] = [
                'id' => $friend_row['id'],
                'username' => $friend_row['username'],
                'avatar' => "https://ui-avatars.com/api/?name=" . urlencode($friend_row['username']) . "&background=random&color=fff",
                'status' => 'Online'
            ];
        }
        $friend_stmt->close();
    }
    $stmt->close();
    
    // Get all other users for searching (exclude current user and friends)
    $stmt = $conn->prepare("
        SELECT id, username 
        FROM users 
        WHERE id != ?
        ORDER BY username
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        if (!in_array($row['id'], $friend_ids)) {
            $all_users[] = [
                'id' => $row['id'],
                'username' => $row['username'],
                'avatar' => "https://ui-avatars.com/api/?name=" . urlencode($row['username']) . "&background=random&color=fff"
            ];
        }
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Friends - Bullseye</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* --- CSS STYLES --- */
:root {
    --bg-dark: #121212;
    --card-bg: #1e1e1e;
    --accent-red: #eb1414;
    --text-white: #ffffff;
    --text-grey: #a0a0a0;
    --success-green: #2ecc71;
    --online-green: #27ae60;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
    background-color: var(--bg-dark);
    color: var(--text-white);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Top Navigation Bar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background-color: transparent;
}

.nav-left i {
    font-size: 20px;
    margin-right: 20px;
    cursor: pointer;
    color: var(--text-white);
    transition: color 0.3s;
}

.nav-left i:hover {
    color: var(--accent-red);
}

.nav-right {
    display: flex;
    align-items: center;
    gap: 15px;
    cursor: pointer;
    position: relative;
}

.nav-username {
    font-weight: 500;
    color: var(--text-grey);
}

.nav-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background-color: #555;
    overflow: hidden;
}

.nav-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Profile Modal/Dropdown */
.profile-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
}

.modal-content {
    background-color: var(--card-bg);
    margin: 10% auto;
    padding: 0;
    border-radius: 12px;
    width: 90%;
    max-width: 350px;
    position: relative;
}

.close-btn {
    color: var(--text-grey);
    float: right;
    font-size: 28px;
    font-weight: bold;
    padding: 10px 20px;
    cursor: pointer;
}

.close-btn:hover {
    color: var(--text-white);
}

.modal-header {
    padding: 20px 20px 10px;
    border-bottom: 1px solid #333;
}

.modal-user-info {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 0 20px 20px;
}

.modal-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
}

.modal-menu {
    padding: 10px 0;
}

.menu-btn {
    width: 100%;
    padding: 15px 20px;
    background: none;
    border: none;
    color: var(--text-white);
    text-align: left;
    cursor: pointer;
    font-size: 15px;
    transition: background-color 0.2s;
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
}

.menu-btn:hover {
    background-color: rgba(255, 255, 255, 0.05);
}

.menu-btn i {
    width: 20px;
}

.logout-menu-btn {
    color: var(--accent-red);
}

/* Main Container */
.container {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
}

h1 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 32px;
}

/* Search Section */
.search-section {
    background-color: var(--card-bg);
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.3);
}

.search-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.search-header h2 {
    margin: 0;
    font-size: 20px;
    color: var(--text-white);
}

.search-header i {
    color: var(--accent-red);
    font-size: 20px;
}

.search-box {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.search-input {
    flex: 1;
    padding: 12px 15px;
    background-color: #2a2a2a;
    border: 1px solid #333;
    border-radius: 8px;
    color: var(--text-white);
    font-size: 14px;
}

.search-input:focus {
    outline: none;
    border-color: var(--accent-red);
}

.search-btn {
    padding: 12px 25px;
    background-color: var(--accent-red);
    border: none;
    border-radius: 8px;
    color: var(--text-white);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
}

.search-btn:hover {
    background-color: #bc1010;
}

.search-results {
    margin-top: 20px;
    display: none;
}

.search-results.active {
    display: block;
}

.user-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px;
    background-color: #2a2a2a;
    border-radius: 8px;
    margin-bottom: 10px;
    transition: background-color 0.2s;
}

.user-item:hover {
    background-color: #333;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    object-fit: cover;
}

.user-name {
    font-size: 16px;
    font-weight: 500;
}

.add-btn {
    padding: 8px 20px;
    background-color: var(--success-green);
    border: none;
    border-radius: 6px;
    color: var(--text-white);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
}

.add-btn:hover {
    background-color: #27ae60;
}

.remove-btn {
    padding: 8px 20px;
    background-color: #95a5a6;
    border: none;
    border-radius: 6px;
    color: var(--text-white);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
}

.remove-btn:hover {
    background-color: #7f8c8d;
}

/* Friends List Section */
.friends-section {
    background-color: var(--card-bg);
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.3);
}

.section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-title h2 {
    margin: 0;
    font-size: 20px;
}

.section-title i {
    color: var(--accent-red);
    font-size: 20px;
}

.friend-count {
    background-color: var(--accent-red);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.friend-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px;
    background-color: #2a2a2a;
    border-radius: 8px;
    margin-bottom: 10px;
}

.friend-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.status-indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #95a5a6;
    position: absolute;
    bottom: 2px;
    right: 2px;
    border: 2px solid #2a2a2a;
}

.status-indicator.online {
    background-color: var(--online-green);
}

.avatar-wrapper {
    position: relative;
}

.friend-status {
    font-size: 13px;
    color: var(--text-grey);
}

.friend-status.online {
    color: var(--online-green);
}

.empty-state {
    text-align: center;
    padding: 30px;
    color: var(--text-grey);
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.5;
}

@media (max-width: 768px) {
    .container {
        padding: 15px;
    }

    h1 {
        font-size: 24px;
    }

    .search-box {
        flex-direction: column;
    }

    .search-btn {
        width: 100%;
    }
}
</style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
<div class="nav-left">
<a href="?page=profile_page" style="color: white; text-decoration: none; font-size: 20px;">
<i class="fa-solid fa-arrow-left"></i>
</a>
</div>
<div class="nav-right">
<span class="nav-username"><?php echo htmlspecialchars($user['username']); ?></span>
<div class="nav-avatar">
<img src="<?php echo $avatar_url; ?>" alt="Profile">
</div>
</div>
</nav>

<!-- Profile Modal -->
<div class="profile-modal" id="profileModal">
<div class="modal-content">
<div class="modal-header">
<span class="close-btn">&times;</span>
</div>
<div class="modal-user-info">
<img src="<?php echo $avatar_url; ?>" alt="Profile" class="modal-avatar">
<div>
<h3 style="margin: 0 0 5px 0; font-size: 18px;"><?php echo htmlspecialchars($user['username']); ?></h3>
<p style="margin: 0; color: var(--text-grey); font-size: 14px;"><?php echo htmlspecialchars($user['email']); ?></p>
</div>
</div>
<div class="modal-menu">
<a href="?page=edit_profile" class="menu-btn">
<i class="fa-solid fa-user-pen"></i> Edit Profile
</a>
<a href="?page=add_friends" class="menu-btn">
<i class="fa-solid fa-user-plus"></i> Add Friends
</a>
<a href="?page=homepage" class="menu-btn logout-menu-btn">
<i class="fa-solid fa-right-from-bracket"></i> Log Out
</a>
</div>
</div>
</div>

<!-- Main Content -->
<div class="container">
<?php if (!empty($error)): ?>
<div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>
<h1>Add Friends</h1>

<!-- Search Section -->
<div class="search-section">
<div class="search-header">
<i class="fa-solid fa-magnifying-glass"></i>
<h2>Search for People</h2>
</div>
<div class="search-box">
<input type="text" class="search-input" id="searchInput" placeholder="Enter username to search..." maxlength="50" <?php echo $can_use ? '' : 'disabled'; ?>>
<button class="search-btn" onclick="searchUsers()" <?php echo $can_use ? '' : 'disabled'; ?>>
<i class="fa-solid fa-search"></i> Search
</button>
</div>
<div class="search-results" id="searchResults">
<!-- Search results will appear here -->
</div>
</div>

<!-- Friends List -->
<div class="friends-section">
<div class="section-header">
<div class="section-title">
<i class="fa-solid fa-users"></i>
<h2>My Friends</h2>
</div>
<span class="friend-count"><?php echo count($friends); ?></span>
</div>
<?php if (empty($friends)): ?>
<div class="empty-state">
<i class="fa-solid fa-user-group"></i>
<p>No friends yet. Search for users above to add friends!</p>
</div>
<?php else: ?>
<?php foreach ($friends as $friend): ?>
<div class="friend-item">
<div class="friend-info">
<div class="avatar-wrapper">
<img src="<?php echo $friend['avatar']; ?>" alt="<?php echo htmlspecialchars($friend['username']); ?>" class="user-avatar">
<span class="status-indicator <?php echo strtolower($friend['status']); ?>"></span>
</div>
<div>
<div class="user-name"><?php echo htmlspecialchars($friend['username']); ?></div>
<div class="friend-status <?php echo strtolower($friend['status']); ?>">
<?php echo $friend['status']; ?>
</div>
</div>
</div>
<button class="remove-btn" onclick="removeFriend(<?php echo $friend['id']; ?>, '<?php echo htmlspecialchars($friend['username']); ?>')">
<i class="fa-solid fa-user-minus"></i> Remove
</button>
</div>
<?php endforeach; ?>
<?php endif; ?>
</div>

</div>

<script>
// Profile Modal Logic
document.addEventListener('DOMContentLoaded', function() {
    const trigger = document.querySelector('.nav-right');
    const modal = document.getElementById('profileModal');
    const closeX = document.querySelector('.close-btn');

    if(trigger) {
        trigger.addEventListener('click', function() {
            modal.style.display = 'block';
        });
    }

    if(closeX) {
        closeX.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }

    window.addEventListener('click', function(event) {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    });
});

const canUseFriends = <?php echo $can_use ? 'true' : 'false'; ?>;
const allUsers = <?php echo json_encode($all_users); ?>;

// Search Users (local search)
function searchUsers() {
    if (!canUseFriends) {
        return;
    }
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    const query = searchInput.value.trim().toLowerCase();

    if (query === '') {
        searchResults.classList.remove('active');
        searchResults.innerHTML = '';
        return;
    }

    searchResults.classList.add('active');

    const filtered = allUsers.filter(user => 
        user.username.toLowerCase().includes(query)
    );

    if (filtered.length > 0) {
        let html = '';
        filtered.forEach(user => {
            html += `
                <div class="user-item">
                    <div class="user-info">
                        <img src="${user.avatar}" alt="${user.username}" class="user-avatar">
                        <div class="user-name">${user.username}</div>
                    </div>
                    <button class="add-btn" onclick="addFriend(${user.id}, '${user.username}')">
                        <i class="fa-solid fa-user-plus"></i> Add
                    </button>
                </div>
            `;
        });
        searchResults.innerHTML = html;
    } else {
        searchResults.innerHTML = '<div class="empty-state"><p>No users found.</p></div>';
    }
}

// Add Friend
function addFriend(friendId, username) {
    if (!canUseFriends) {
        return;
    }

    const formData = new FormData();
    formData.append('friend_id', friendId);

    fetch('../backend/add_friends.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to add friend');
        });
}

// Remove Friend
function removeFriend(friendId, username) {
    if (!canUseFriends) {
        return;
    }
    if (confirm(`Are you sure you want to remove ${username} from your friends?`)) {
        alert('Remove functionality not yet available');
    }
}

// Allow search on Enter key
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        searchUsers();
    }
});
</script>

</body>
</html>

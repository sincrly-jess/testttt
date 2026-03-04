<?php
// --- BACKEND DATA SIMULATION ---

// Array containing the data for the "Browse collections" section
$collections = [
    [
        'icon'       => 'fa-solid fa-star',
        'icon_bg'    => '#1d5618', // Green
        'title'      => 'Casino Games',
        'subtitle'   => 'Classic casino games',
        'games'      => [

        ]
    ],
    [
        'icon'       => 'fa-regular fa-clock',
        'icon_bg'    => '#8a2be2', // Purple
        'title'      => 'Bullseye Originals',
        'subtitle'   => 'Games created by Bullseye!',
        'games'      => [

        ]
    ],
    [
        'icon'       => 'fa-solid fa-fire',
        'icon_bg'    => '#ff1a1a', // Red
        'title'      => 'Trending',
        'subtitle'   => 'Hottest games being played!',
        'games'      => [

        ]
    ],
    [
        'icon'       => 'fa-solid fa-arrow-trend-up',
        'icon_bg'    => '#ff6600', // Orange
        'title'      => 'Popular Games',
        'subtitle'   => 'Top rated by players',
        'games'      => [

        ]
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Bullseye</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- GLOBAL STYLES --- */
        :root {
            --bg-dark: #0f0f0f;
            --card-bg: #2a2a2a;
            --accent-red: #eb1414;
            --text-main: #ffffff;
            --text-muted: #a0a0a0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top center, #5a0505 0%, var(--bg-dark) 50%);
            background-color: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;
        }

        /* --- HEADER --- */
        .top-navbar {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px 30px;
            position: relative;
        }

        .logo-placeholder {
            font-size: 20px;
            font-weight: bold;
            font-style: italic;
        }

        .btn-signin {
            position: absolute;
            right: 30px;
            background-color: var(--accent-red);
            color: white;
            text-decoration: none;
            padding: 8px 24px;
            border-radius: 4px;
            font-weight: 500;
            font-size: 14px;
            transition: background 0.3s;
        }

        .btn-signin:hover {
            background-color: #c21010;
        }

        /* --- MAIN CONTAINER --- */
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* --- HERO SECTION --- */
        .hero-section {
            text-align: center;
            position: relative;
            margin-bottom: 60px;
        }

        .hero-title {
            font-size: 36px;
            margin: 0;
            font-weight: 600;
            line-height: 1.2;
        }

        .login-warning {
            position: absolute;
            right: 10%;
            top: 10px;
            background-color: #545454;
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            font-weight: 500;
            font-size: 14px;
            line-height: 1.4;
            text-align: left;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        /* --- WHY CHOOSE SECTION --- */
        .why-choose {
            margin-bottom: 50px;
        }

        .why-choose-title {
            font-size: 32px;
            font-weight: 900;
            color: #ffffff;
            margin-bottom: 20px;
            line-height: 1.1;
        }

        .feature-item {
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .feature-title {
            font-weight: bold;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }

        .feature-desc {
            font-size: 13px;
            color: #dcdcdc;
            margin: 0;
            padding-left: 24px; /* Align under the text, not the emoji */
        }

        /* --- COLLECTIONS SECTION --- */
        .collections-header {
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 15px;
        }

        .collection-card {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
            gap: 20px;
            cursor: pointer;
            transition: transform 0.2s, background 0.2s;
        }

        .collection-card:hover {
            background-color: #333;
            transform: translateY(-2px);
        }

        .card-icon-container {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            color: white;
            flex-shrink: 0;
        }

        .card-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .card-title-box h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .card-title-box p {
            margin: 2px 0 0 0;
            font-size: 12px;
            color: var(--text-muted);
        }

        .chevron {
            color: var(--text-muted);
            font-size: 14px;
        }

        /* Game Thumbnails */
        .games-row {
            display: flex;
            gap: 10px;
        }

        .game-thumb {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-size: 8px;
            font-weight: 900;
            text-align: center;
            color: white;
            box-shadow: inset 0 -10px 15px rgba(0,0,0,0.2);
        }

        .game-thumb span {
            margin-top: 4px;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .login-warning {
                position: relative;
                right: auto;
                top: auto;
                margin: 20px auto 0;
                display: inline-block;
            }
            .why-choose-title {
                text-align: center;
            }
        }

/* --- POPUP STYLES --- */
        .popup-overlay {
            display: none; /* Hidden by default */
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7); /* Dark semi-transparent background */
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .popup-content {
            background-color: var(--card-bg);
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            max-width: 300px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            border-top: 4px solid var(--accent-red);
        }

        .popup-icon {
            font-size: 40px;
            color: var(--accent-red);
            margin-bottom: 15px;
        }

        .popup-content h3 {
            margin: 0 0 10px 0;
            font-size: 20px;
        }

        .popup-content p {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        .btn-close-popup {
            background-color: var(--accent-red);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
            font-size: 14px;
        }

        .btn-close-popup:hover {
            background-color: #c21010;
        }
    </style>
</head>

<body>

    <div id="loginPopup" class="popup-overlay">
        <div class="popup-content">
            <i class="fa-solid fa-circle-exclamation popup-icon"></i>
            <h3>Login Required</h3>
            <p>Please log in to access this collection and start playing!</p>
            <button class="btn-close-popup" id="closePopup">Got it</button>
        </div>
    </div>

    <nav class="top-navbar">
        <div class="logo-placeholder">🎯 BULLSEYE</div>
        <a href="?page=log_in" class="btn-signin">Log In</a> 
    </nav>

    <div class="container">
        <div class="hero-section">
            <h1 class="hero-title">Welcome to<br>Bullseye</h1>
        </div>

        <div class="why-choose">
            <h2 class="why-choose-title">Why Choose Bullseye?</h2>
            
            <div class="feature-item">
                <div class="feature-title">🎯 Thrill Without the Risk</div>
                <p class="feature-desc">Experience the excitement of gambling with zero financial danger. Bullseye lets users take risks, learn strategy, and have fun — all without losing real money.</p>
            </div>

            <div class="feature-item">
                <div class="feature-title">📱 Play Anytime, Anywhere</div>
                <p class="feature-desc">Jump into games instantly on web or mobile. Daily rewards, leaderboards, and fast access keep the fun going wherever you are.</p>
            </div>

            <div class="feature-item">
                <div class="feature-title">🏆 Compete, Connect, Improve</div>
                <p class="feature-desc">Challenge friends, climb rankings, and sharpen decision-making skills. Bullseye turns gambling into a social, skill-based experience where strategy wins.</p>
            </div>
        </div>

        <div class="collections-header">Browse collections</div>

        <div class="collections-list">
            <?php foreach ($collections as $collection): ?>
                <div class="collection-card">
                    <div class="card-icon-container" style="background-color: <?php echo $collection['icon_bg']; ?>;">
                        <i class="<?php echo $collection['icon']; ?>"></i>
                    </div>
                    
                    <div class="card-content">
                        <div class="card-header-row">
                            <div class="card-title-box">
                                <h3><?php echo $collection['title']; ?></h3>
                                <p><?php echo $collection['subtitle']; ?></p>
                            </div>
                            <i class="fa-solid fa-chevron-right chevron"></i>
                        </div>
                        
                        <div class="games-row">
                            <?php foreach ($collection['games'] as $game): ?>
                                <div class="game-thumb" style="background-color: <?php echo $game['color']; ?>;">
                                    <span><?php echo $game['name']; ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

    <div id="loginPopup" class="popup-overlay">
        <div class="popup-content">
            <i class="fa-solid fa-circle-exclamation popup-icon"></i>
            <h3>Login Required</h3>
            <p>Please log in to access this collection and start playing!</p>
            <button class="btn-close-popup" id="closePopup">Got it</button>
        </div>
    </div>

    <script>
            // Select elements
            const collectionCards = document.querySelectorAll('.collection-card');
            const popup = document.getElementById('loginPopup');
            const closeBtn = document.getElementById('closePopup');

            // 1. Open popup on card click
            collectionCards.forEach(card => {
                card.addEventListener('click', () => {
                    popup.style.display = 'flex';
                });
            });

            // 2. Close popup on button click
            closeBtn.addEventListener('click', () => {
                popup.style.display = 'none';
            });

            // 3. Close popup when clicking outside the content box
            window.addEventListener('click', (event) => {
                if (event.target === popup) {
                    popup.style.display = 'none';
                }
            });
    </script>

</body>
</html>
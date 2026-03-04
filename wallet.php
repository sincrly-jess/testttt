<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Under Construction</title>
    <style>
        body {
            background-color: #121212;
            color: #e0e0e0;
            font-family: 'Courier New', Courier, monospace;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        .wip-container {
            text-align: center;
            border: 3px dashed #ccff00;
            padding: 40px;
            background: rgba(204, 255, 0, 0.05);
            border-radius: 20px;
            position: relative;
        }

        .smiski-img {
            max-width: 250px;
            height: auto;
            /* Breathing glow effect */
            animation: glow 3s infinite ease-in-out;
            margin-bottom: 20px;
        }

        @keyframes glow {
            0% { filter: drop-shadow(0 0 5px rgba(204, 255, 0, 0.4)); transform: scale(1); }
            50% { filter: drop-shadow(0 0 20px rgba(204, 255, 0, 0.8)); transform: scale(1.02); }
            100% { filter: drop-shadow(0 0 5px rgba(204, 255, 0, 0.4)); transform: scale(1); }
        }

        h1 {
            color: #ccff00;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-top: 0;
        }

        .status-bar {
            background: #333;
            height: 10px;
            width: 100%;
            border-radius: 5px;
            margin-top: 20px;
            overflow: hidden;
        }

        .progress {
            background: #ccff00;
            height: 100%;
            width: 10%; /* You can change this % based on progress */
            box-shadow: 0 0 10px #ccff00;
        }

        p {
            font-style: italic;
            opacity: 0.8;
        }
    </style>
</head>
<body>

    <div class="wip-container">
        <img src="eye_open.png" alt="Smiski hiding" class="smiski-img">
        
        <h1><?php echo "Work in Progress"; ?></h1>
        <p>A Bullseye developer is currently rearranging the pixels...</p>
        
        <div class="status-bar">
            <div class="progress"></div>
        </div>
        <small> CSE442 | Meeting at 3:30pm.</small>
    </div>

</body>
</html>
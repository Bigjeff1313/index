<?php
// birthday.php
$her_name = "Adesewa"; 
$today = date("F j, Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Happy Birthday in Advance 💖</title>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

    body {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        background: 
            linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.5)),
            url('https://images.unsplash.com/photo-1599785209796-31f9b0a2b36a?auto=format&fit=crop&w=1600&q=80'), /* roses */
            url('https://images.unsplash.com/photo-1589302168068-964664d93dc0?auto=format&fit=crop&w=1600&q=80'); /* cake */
        background-blend-mode: overlay;
        background-size: cover, cover;
        background-position: center, center;
        background-attachment: fixed;
        color: #fff;
        text-align: center;
        overflow-x: hidden;
    }

    .overlay {
        background: rgba(0, 0, 0, 0.45);
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    h1 {
        font-size: 3em;
        letter-spacing: 2px;
        margin-bottom: 10px;
        animation: fadeInDown 2s ease;
    }

    h2 {
        font-weight: 300;
        font-size: 1.5em;
        margin-top: 0;
        color: #ffe6f0;
        animation: fadeInUp 2s ease;
    }

    .message {
        max-width: 600px;
        margin-top: 30px;
        font-size: 1.1em;
        line-height: 1.8;
        animation: fadeIn 3s ease;
    }

    .heart {
        color: #ffccd5;
        font-size: 1.5em;
        animation: heartbeat 1.5s infinite;
    }

    .btn {
        margin-top: 40px;
        background-color: #fff;
        color: #ff7aa2;
        border: none;
        border-radius: 25px;
        padding: 12px 30px;
        font-size: 1em;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(255,255,255,0.3);
    }

    .btn:hover {
        background-color: #ff7aa2;
        color: #fff;
        box-shadow: 0 6px 20px rgba(255,122,162,0.4);
    }

    .footer {
        position: absolute;
        bottom: 20px;
        width: 100%;
        text-align: center;
        font-size: 0.9em;
        color: #fff8f8;
    }

    @keyframes fadeInDown {
        from {opacity: 0; transform: translateY(-50px);}
        to {opacity: 1; transform: translateY(0);}
    }

    @keyframes fadeInUp {
        from {opacity: 0; transform: translateY(50px);}
        to {opacity: 1; transform: translateY(0);}
    }

    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }

    @keyframes heartbeat {
        0%, 100% {transform: scale(1);}
        50% {transform: scale(1.3);}
    }
</style>
</head>
<body>
<div class="overlay">
    <h1>🎂 Happy Birthday in Advance, <?php echo $her_name; ?> 💕</h1>
    <h2>You're the sunshine that makes every moment glow ✨</h2>
    <div class="message">
        <p>
            Just a little early whisper to remind you how amazing you are.<br>
            Your smile? Magnetic. Your vibe? Irresistible. Your heart? Pure gold.<br><br>
            On your special day and every day, may you be surrounded by laughter, love,
            and endless sweet moments.<br><br>
            Here's to *you* — the fine, strong, and beautiful home girl who deserves the world. 💫
        </p>
    </div>
    <button class="btn" onclick="alert('Love you in advance too 😘')">Send My Love 💌</button>
</div>
<div class="footer">
    Made with ❤️ on <?php echo $today; ?> — Just for you.
</div>
</body>
</html>

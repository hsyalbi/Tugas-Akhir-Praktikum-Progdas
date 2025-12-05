<!DOCTYPE html>
<html lang="en">
<head>

<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PlayCode - Main Menu</title>
<style>
    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #87CEEB; 
        font-family: 'Press Start 2P', cursive; font-size: 12px;
        color: #3b2f2f;
    }

    .menu-box {
        text-align: center;
        background: rgba(255, 255, 255, 0.55);
        padding: 40px 60px;
        border-radius: 22px;
        backdrop-filter: blur(6px);
        box-shadow: 0 10px 35px rgba(0,0,0,0.2);
        border: 2px solid #f7d97a;
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        margin: 0 0 30px 0;
        font-size: 36px;
        font-weight: 800;
        color: #ffeb3bff;
        text-shadow: 3px 3px 0px #000000;
        font-family: 'Press Start 2P', cursive;
    }

    .btn {
        display: block;
        width: 240px;
        padding: 16px 0;
        margin: 14px auto;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        border: none;
        transition: 0.2s ease;
        font-family: 'Press Start 2P', cursive;
        color: #ffffff;
        text-shadow: 2px 2px 0px #000000;
    }

    .play {
        background: linear-gradient(90deg, #ffdd00, #ff8800);
        border: 3px solid #ffcc33;
        box-shadow: 0 6px 0px #c67a00;
        color: #ffffff;
    }

    .play:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 0px #d2561e;
    }

    .about {
        background: linear-gradient(90deg, #00d4ff, #0084ff);
        border: 3px solid #55caff;
        box-shadow: 0 6px 0px #005c99;
        color: #ffffff;
    }

    .about:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 0px #026378ff;
    }

</style>
</head>
<body>

<div class="menu-box">
    <h1>PlayCode</h1>
    <button class="btn play" onclick="window.location.href='lang.php'">Play</button>
    <button class="btn about" onclick="window.location.href='about.php'">About</button>
</div>

    <div class="cloud c1"></div>
    <div class="cloud c2"></div>
    <div class="cloud c3"></div>
    <style>
        .cloud {
    position: absolute;
    background: #ffffff;
    border-radius: 50px;
    box-shadow: 20px 10px 0px #ffffff, 40px 15px 0px #ffffff;
    width: 60px;
    height: 35px;
    opacity: 0.9;
    animation: float 40s linear infinite;
}

@keyframes float {
    0% {
        transform: translateX(-200%);
    }
    100% {
        transform: translateX(200%);
    }
}

.c1 { top: 18%; left: 10%; animation-duration: 45s; }
.c2 { top: 35%; left: 70%; animation-duration: 55s; }
.c3 { top: 60%; left: 30%; animation-duration: 50s; }

    </style>
</body>
</html>

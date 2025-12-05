<!DOCTYPE html>
<html lang="en">
<head>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About - PlayCode</title>

<style>
    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #87CEEB;
        font-family: 'Press Start 2P', cursive;
        font-size: 11px;
        color: #3b2f2f;
        overflow: hidden;
    }

    .about-box {
        text-align: center;
        background: rgba(255, 255, 255, 0.55);
        padding: 35px 50px;
        border-radius: 22px;
        backdrop-filter: blur(6px);
        box-shadow: 0 10px 35px rgba(0,0,0,0.2);
        border: 2px solid #f7d97a;
        width: 70%;
        max-width: 500px;
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        margin-bottom: 22px;
        font-size: 24px;
        color: #ffeb3b;
        text-shadow: 3px 3px 0px #000000;
    }

    p {
        line-height: 22px;
        text-shadow: 1px 1px 0px #ffffff;
        color: #4a3b3b;
        margin-bottom: 30px;
    }

    .btn-back {
    display: inline-block;
    padding: 14px 20px;
    border-radius: 12px;
    font-size: 12px;
    cursor: pointer;
    transition: 0.2s ease;
    border: 3px solid #ffcc33;
    background: linear-gradient(90deg, #ffdd00, #ff8800);
    color: #ffffff;
    text-shadow: 2px 2px 0px #000000;
    box-shadow: 0 6px 0px #c67a00;
    font-family: 'Press Start 2P', cursive; 
    }


    .btn-back:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 0px #d2561e;
    }


    .cloud {
        position: absolute;
        background: #ffffff;
        border-radius: 50px;
        box-shadow: 20px 10px 0px #ffffff, 40px 15px 0px #ffffff;
        width: 60px;
        height: 35px;
        opacity: 0.9;
        animation: float 18s linear infinite;
    }
    .c1 { top: 18%; left: 10%; animation-duration: 22s; }
    .c2 { top: 35%; left: 70%; animation-duration: 26s; }
    .c3 { top: 60%; left: 30%; animation-duration: 20s; }

    @keyframes float {
        0% { transform: translateX(-120%); }
        100% { transform: translateX(140%); }
    }

</style>
</head>
<body>

<div class="about-box">
    <h1>About This Project</h1>

    <p>
        Halo! Namaku Albi.  
        Ini adalah proyek Tugas Akhir sederhana bernama <b>PlayCode</b>,  
        sebuah mini game tebak output kode berbasis web.
        Tujuan dari game ini adalah membantu pemain memahami logika  
        pemrograman dengan cara yang menyenangkan, mudah, dan interaktif.
    </p>

    <button class="btn-back" onclick="window.location.href='index.php'">Back</button>
</div>

<!-- Clouds -->
<div class="cloud c1"></div>
<div class="cloud c2"></div>
<div class="cloud c3"></div>

</body>
</html>

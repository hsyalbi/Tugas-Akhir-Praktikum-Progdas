<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PlayCode - How to Play</title>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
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
        color: #3b2f2f;
        overflow: hidden;
    }

    .how-box {
        position: relative;
        z-index: 10;
        text-align: center;
        background: rgba(255, 255, 255, 0.6);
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
        font-size: 24px;
        color: #ffeb3b;
        text-shadow: 2px 2px 0 #000;
        margin-bottom: 20px;
    }

    p {
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 20px;
        text-align: left;
    }

    .btn-next {
        display: inline-block;
        padding: 14px 28px;
        border-radius: 14px;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
        border: none;
        background: linear-gradient(90deg, #ffdd00, #ff8800);
        box-shadow: 0 6px 0px #c67a00;
        color: #fff;
        text-shadow: 2px 2px 0 #000;
        transition: 0.2s ease;
        font-family: 'Press Start 2P', cursive;
    }

    .btn-next:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 0px #d2561e;
    }

    /* Clouds */
    .cloud {
        position: absolute;
        background: #ffffff;
        border-radius: 50px;
        box-shadow: 20px 10px 0px #ffffff, 40px 15px 0px #ffffff;
        width: 60px;
        height: 35px;
        opacity: 0.9;
        animation: float 40s linear infinite;
        z-index: 1;
    }

    @keyframes float {
        0% { transform: translateX(-200%); }
        100% { transform: translateX(200%); }
    }

    .c1 { top: 18%; left: 10%; animation-duration: 45s; }
    .c2 { top: 35%; left: 70%; animation-duration: 55s; }
    .c3 { top: 60%; left: 30%; animation-duration: 50s; }

</style>
</head>
<body>

<div class="how-box">
    <h1>Cara Bermain</h1>
    <p>1. Berdoa dulu sebelum main.</p>
    <p>2. Perhatikan soal coding yang muncul, baca kodenya dengan teliti.</p>
    <p>3. Tulis jawabanmu di kotak jawaban yang tersedia.</p>
    <p>4. Makin lama tingkat kesulitan soal akan meningkat.</p>
    <p>5. Cuma ada 1 nyawa, sekali salah harus mengulang dari awal.</p>

    <?php
$lang = $_GET['lang'] ?? 'java'; // default java kalau tidak ada
$target = ($lang === 'java') ? 'soal_java.php' :
          (($lang === 'python') ? 'soal_python.php' :
          (($lang === 'php') ? 'soal_php.php' : 'soal_java.php'));
?>


    <button class="btn-next" onclick="window.location.href='<?= $target ?>'">Mulai Game</button>

</div>

<!-- Clouds -->
<div class="cloud c1"></div>
<div class="cloud c2"></div>
<div class="cloud c3"></div>

</body>
</html>

<?php

$soal_python = [
    // EASY
    ["kode"=>"print(2+3)","jawaban"=>"5","level"=>1],
    ["kode"=>"a=10\nb=5\nprint(a-b)","jawaban"=>"5","level"=>1],
    ["kode"=>"print(7*2)","jawaban"=>"14","level"=>1],

    // MEDIUM
    ["kode"=>"for i in range(1,4): print(i, end='')","jawaban"=>"1,2,3","level"=>2],
    ["kode"=>"s=0\nfor i in range(1,5): s+=i\nprint(s)","jawaban"=>"10","level"=>2],
    ["kode"=>"print(5%3)","jawaban"=>"2","level"=>2],

    // HARD
    ["kode"=>"arr=[1,2,3]\nfor n in arr: print(n*2, end='')","jawaban"=>"2,4,6","level"=>3],
    ["kode"=>"x=3\ny=2\nz=x*y\nprint(z+1)","jawaban"=>"7","level"=>3],
    ["kode"=>"for i in range(3): print(i*i, end='')","jawaban"=>"0,1,4","level"=>3],

    // SUPER HARD
    ["kode"=>"arr=[2,4,6]\nsum=0\nfor n in arr: sum+=n\nprint(sum*2)","jawaban"=>"24","level"=>4],
];


session_start();
require_once "Game.php";

// =====================
// Instansiasi game
// =====================
if (!isset($_SESSION['py_game'])) {
    $_SESSION['py_game'] = serialize(new Game($soal_python));
}

$game = unserialize($_SESSION['py_game']);

// =====================
// Tombol Exit
// =====================
if (isset($_GET['exit'])) {
    unset($_SESSION['py_game']);
    header("Location: index.php");
    exit;
}

// Proses jawaban
$feedback = "";
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['jawaban'])) {
    $j = trim($_POST['jawaban']);

    if ($game->cekJawaban($j)) {
        $feedback = "<div class='feedback' style='color: green;'>✔ Benar!</div>";
    } else {
        $feedback = "<div class='feedback' style='color: red;'>✘ Salah! Game dimulai dari awal.</div>";
        $game->resetGame();
    }

    $_SESSION['py_game'] = serialize($game);
}

// Cek apakah game selesai
$selesai = $game->isGameOver();
$soal = !$selesai ? $game->getSoal() : null;
$index = $game->getIndex() + 1;

if ($index <= 3) $levelLabel = 'Easy';
elseif ($index <= 6) $levelLabel = 'Medium';
elseif ($index <= 9) $levelLabel = 'Hard';
else $levelLabel = 'Super Hard';

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>PlayCode - Python Soal</title>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    padding: 0;
    background: #87CEEB;
    font-family: 'Press Start 2P', cursive;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    overflow: hidden;
    color: #3b2f2f;
}

.box {
    width: 80%;
    max-width: 700px;
    text-align: center;
    background: rgba(255,255,255,0.55);
    padding: 40px 30px;
    border-radius: 22px;
    border: 2px solid #f7d97a;
    box-shadow: 0 10px 35px rgba(0,0,0,0.2);
    backdrop-filter: blur(6px);
    animation: fadeIn 0.6s ease;
    position: relative;
    z-index: 10;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

h1 {
    color: #ffeb3b;
    text-shadow: 3px 3px 0px #000;
    margin-bottom: 25px;
    font-size: 26px;
}

pre {
    text-align: left;
    background: rgba(0,0,0,0.2);
    padding: 20px;
    border-radius: 12px;
    font-size: 16px;
    overflow-x: auto;
    white-space: pre-wrap;
}

input {
    width: 70%;
    padding: 14px;
    border-radius: 12px;
    border: 2px solid #ffcc33;
    margin-top: 15px;
    margin-bottom: 15px;
    font-family: 'Press Start 2P';
    font-size: 14px;
    text-align: center;
}

.button-group {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 10px;
}

.btn {
    padding: 14px 24px;
    border-radius: 12px;
    cursor: pointer;
    border: 3px solid #ffcc33;
    background: linear-gradient(90deg, #ffdd00, #ff8800);
    color: #ffffff;
    text-shadow: 2px 2px 0px #000;
    box-shadow: 0 6px 0px #c67a00;
    transition: 0.2s ease;
    font-size: 12px;
    text-decoration: none;
    font-family: 'Press Start 2P', cursive;
}

.btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 0px #d2561e;
}

.feedback {
    margin-top: 10px;
    font-size: 16px;
    text-shadow: 2px 2px 0px #ffffff;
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
}
.c1 { top: 18%; left: 10%; animation-duration: 45s; }
.c2 { top: 35%; left: 70%; animation-duration: 55s; }
.c3 { top: 60%; left: 30%; animation-duration: 50s; }

@keyframes float {
    0% { transform: translateX(-200%); }
    100% { transform: translateX(200%); }
}
</style>
</head>
<body>

<div class="box">

    <?php if (!$selesai): ?>
        <h1>Soal <?= $index ?> - <?= $levelLabel ?></h1>

        <pre><?= htmlspecialchars($soal['kode']) ?></pre>

        <form method="POST">
            <input type="text" name="jawaban" placeholder="Jawaban output..." required autocomplete="off">

            <div class="button-group">
                <a href="?exit=1" class="btn">Exit</a>
                <button type="submit" class="btn">Submit</button>
            </div>
        </form>

    <?php else: ?>
    <?php 
        $levelLabel = "Selesai"; 
        $index = count($soal_python);
    ?>
    <h1>Soal <?= $index ?> - <?= $levelLabel ?></h1>

    <div class="feedback" style="color: blue;">
        🎉 Selamat! Semua soal sudah selesai.
    </div>

    <div class="button-group">
        <a href="?exit=1" class="btn">Exit</a>
    </div>
<?php endif; ?>


    <?= $feedback ?>
</div>

<div class="cloud c1"></div>
<div class="cloud c2"></div>
<div class="cloud c3"></div>

</body>
</html>

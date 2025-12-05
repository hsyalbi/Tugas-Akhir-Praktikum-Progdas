<?php
session_start();
require_once 'Game.php';

// =====================
// Array Soal PHP
// =====================
$soalList = [
    // EASY (Modul 1: Variabel, Tipe Data, Array)
    ["kode"=>"<?php echo 2+3; ?>","jawaban"=>"5","level"=>1],
    ["kode"=>"<?php \$a=10; \$b=5; echo \$a-\$b; ?>","jawaban"=>"5","level"=>1],
    ["kode"=>"<?php \$arr=[1,2,3]; echo count(\$arr); ?>","jawaban"=>"3","level"=>1],

    // MEDIUM (Modul 2: Pengkondisian)
    ["kode"=>"<?php \$x=4; if(\$x>5){echo 'Yes';} else {echo 'No';} ?>","jawaban"=>"No","level"=>2],
    ["kode"=>"<?php \$y=10; echo (\$y%2==0)?'Even':'Odd'; ?>","jawaban"=>"Even","level"=>2],
    ["kode"=>"<?php \$num=7; if(\$num>5){echo 'Besar';} else {echo 'Kecil';} ?>","jawaban"=>"Besar","level"=>2],

    // HARD (Modul 3 & 4: Perulangan, Function/Method)
    ["kode"=>"<?php for(\$i=1;\$i<=3;\$i++){echo \$i.',';} ?>","jawaban"=>"1,2,3","level"=>3],
    ["kode"=>"<?php function sum(\$a,\$b){return \$a+\$b;} echo sum(3,4); ?>","jawaban"=>"7","level"=>3],
    ["kode"=>"<?php \$arr=[1,2,3]; foreach(\$arr as \$n) echo \$n*2.','; ?>","jawaban"=>"2,4,6","level"=>3],

    // SUPER HARD (Modul 5 & 6: Class, Constructor, OOP)
    ["kode"=>"<?php class Buah{public \$nama; function __construct(\$n){\$this->nama=\$n;} function getNama(){return \$this->nama;}} \$b=new Buah('Mangga'); echo \$b->getNama(); ?>","jawaban"=>"Mangga","level"=>4],
];

// Instansiasi game
if (!isset($_SESSION['php_game'])) {
    $_SESSION['php_game'] = serialize(new Game($soalList));
}

$game = unserialize($_SESSION['php_game']);

// Tombol Exit
if (isset($_GET['exit'])) {
    unset($_SESSION['php_game']); // reset progress
    header("Location: index.php"); // kembali ke main menu
    exit;
}

// Proses Jawaban
$feedback = '';
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['jawaban'])) {
    $jawab = trim($_POST['jawaban']);
    if ($game->cekJawaban($jawab)) {
        $feedback = "<div class='feedback' style='color: green;'>✔ Benar!</div>";
    } else {
        $game->resetGame(); // reset jika salah
        $feedback = "<div class='feedback' style='color: red;'>✘ Salah! Game dimulai dari awal.</div>";
    }
    $_SESSION['php_game'] = serialize($game);
}

// Cek apakah game selesai
if ($game->isGameOver()) {
    $soal = null;
    $index = count($soalList);
    $levelLabel = 'Selesai';
    $feedback = "<div class='feedback' style='color: blue;'>🎉 Selamat! Semua soal sudah selesai.</div>";
} else {
    $soal = $game->getSoal();
    $index = $game->getIndex() + 1;

    if ($index <= 3) $levelLabel = 'Easy';
    elseif ($index <= 6) $levelLabel = 'Medium';
    elseif ($index <= 9) $levelLabel = 'Hard';
    else $levelLabel = 'Super Hard';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PlayCode - PHP Soal</title>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
<style>
/* CSS sama persis seperti soal_java.php */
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
    font-family: 'Press Start 2P', cursive;
    text-decoration: none;
}

.button-group a.btn { order: 1; }
.button-group button.btn { order: 2; }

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
    <h1>Soal <?= $index ?> - <?= $levelLabel ?></h1>

    <?php if ($soal !== null): ?>
        <pre><?= htmlspecialchars($soal['kode']) ?></pre>
        <form method="POST">
            <input type="text" name="jawaban" placeholder="Jawaban output..." required>
            <div class="button-group">
                <a href="?exit=1" class="btn">Exit</a>
                <button class="btn" type="submit">Submit</button>
            </div>
        </form>
    <?php else: ?>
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

<?php
$result = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $op   = $_POST['operator'];

    $ops = [
        "+" => fn($a,$b) => $a+$b,
        "-" => fn($a,$b) => $a-$b,
        "*" => fn($a,$b) => $a*$b,
        "/" => fn($a,$b) => $b!=0?$a/$b:"Tidak bisa dibagi 0"
    ];

    $result = array_key_exists($op, $ops) ? $ops[$op]($num1,$num2) : "Operator salah";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator ARRAY</title>
    <style>
        body { font-family: Arial; background: #f9f0f8; text-align: center; }
        .container { background: #fff; padding: 20px; margin: 50px auto; width: 300px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.25);}
        input, select, button { padding: 8px; margin: 5px; width: 80%; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #ffc107; color: #000; border: none; cursor: pointer; }
        button:hover { background: #e0a800; }
        .result { margin-top: 15px; font-weight: bold; color: #333; }
    </style>
</head>
<body>
<div class="container">
    <h2>Kalkulator ARRAY</h2>
    <form method="post">
        <input type="number" name="num1" placeholder="Angka 1" required><br>
        <input type="number" name="num2" placeholder="Angka 2" required><br>
        <select name="operator">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select><br>
        <button type="submit">Hitung</button>
    </form>
    <div class="result">Hasil: <?= $result ?></div>
</div>
</body>
</html>

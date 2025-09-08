<?php
$result = "";
$num1 = $num2 = 0; // inisialisasi awal

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = isset($_POST['num1']) ? (float)$_POST['num1'] : 0;
    $num2 = isset($_POST['num2']) ? (float)$_POST['num2'] : 0;
    $op   = isset($_POST['operator']) ? $_POST['operator'] : "";

    if ($op == "+") {
        $result = $num1 + $num2;
    } elseif ($op == "-") {
        $result = $num1 - $num2;
    } elseif ($op == "*") {
        $result = $num1 * $num2;
    } elseif ($op == "/") {
        $result = $num2 != 0 ? $num1 / $num2 : "Tidak bisa dibagi 0";
    } else {
        $result = "Operator tidak valid";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator IF ELSE</title>
    <style>
        body { font-family: Arial; background: #f0f4f8; text-align: center; }
        .container { background: #fff; padding: 20px; margin: 50px auto; width: 300px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);}
        input, select, button { padding: 8px; margin: 5px; width: 80%; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #007BFF; color: #fff; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        .result { margin-top: 15px; font-weight: bold; color: #333; }
    </style>
</head>
<body>
<div class="container">
    <h2>Kalkulator IF ELSE</h2>
    <form method="post">
        <input type="number" name="num1" placeholder="Angka 1" value="<?= $num1 ?>" required><br>
        <input type="number" name="num2" placeholder="Angka 2" value="<?= $num2 ?>" required><br>
        <select name="operator">
            <option value="+" <?= (isset($op) && $op=="+")?"selected":"" ?>>+</option>
            <option value="-" <?= (isset($op) && $op=="-")?"selected":"" ?>>-</option>
            <option value="*" <?= (isset($op) && $op=="*")?"selected":"" ?>>*</option>
            <option value="/" <?= (isset($op) && $op=="/")?"selected":"" ?>>/</option>
        </select><br>
        <button type="submit">Hitung</button>
    </form>
    <div class="result">Hasil: <?= $result ?></div>
</div>
</body>
</html>

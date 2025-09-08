<?php
$result = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $op   = $_POST['operator'];

    switch ($op) {
        case "+": $result = $num1 + $num2; break;
        case "-": $result = $num1 - $num2; break;
        case "*": $result = $num1 * $num2; break;
        case "/": $result = $num2 != 0 ? $num1 / $num2 : "Tidak bisa dibagi 0"; break;
        default: $result = "Operator tidak valid";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator SWITCH</title>
    <style>
        body { font-family: Arial; background: #fef9f4; text-align: center; }
        .container { background: #fff; padding: 20px; margin: 50px auto; width: 300px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.15);}
        input, select, button { padding: 8px; margin: 5px; width: 80%; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #28a745; color: #fff; border: none; cursor: pointer; }
        button:hover { background: #1e7e34; }
        .result { margin-top: 15px; font-weight: bold; color: #444; }
    </style>
</head>
<body>
<div class="container">
    <h2>Kalkulator SWITCH</h2>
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

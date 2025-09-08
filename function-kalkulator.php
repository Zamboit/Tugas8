<?php
function calculate($a, $b, $op) {
    switch ($op) {
        case "+": return $a + $b;
        case "-": return $a - $b;
        case "*": return $a * $b;
        case "/": return $b != 0 ? $a / $b : "Tidak bisa dibagi 0";
        default: return "Operator salah";
    }
}

$result = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $result = calculate($_POST['num1'], $_POST['num2'], $_POST['operator']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator FUNCTION</title>
    <style>
        body { font-family: Arial; background: #eef2ff; text-align: center; }
        .container { background: #fff; padding: 20px; margin: 50px auto; width: 300px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.3);}
        input, select, button { padding: 8px; margin: 5px; width: 80%; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #6f42c1; color: #fff; border: none; cursor: pointer; }
        button:hover { background: #563d7c; }
        .result { margin-top: 15px; font-weight: bold; color: #444; }
    </style>
</head>
<body>
<div class="container">
    <h2>Kalkulator FUNCTION</h2>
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

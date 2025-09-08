<?php
$result = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $expression = $_POST['expression'];
    try {
        $result = eval("return $expression;");
    } catch (Throwable $e) {
        $result = "Error ekspresi";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator EVAL</title>
    <style>
        body { font-family: Arial; background: #f3f9f1; text-align: center; }
        .container { background: #fff; padding: 20px; margin: 50px auto; width: 300px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);}
        input, button { padding: 8px; margin: 5px; width: 80%; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #17a2b8; color: #fff; border: none; cursor: pointer; }
        button:hover { background: #117a8b; }
        .result { margin-top: 15px; font-weight: bold; color: #555; }
    </style>
</head>
<body>
<div class="container">
    <h2>Kalkulator EVAL</h2>
    <form method="post">
        <input type="text" name="expression" placeholder="Contoh: 5+3*2" required><br>
        <button type="submit">Hitung</button>
    </form>
    <div class="result">Hasil: <?= $result ?></div>
</div>
</body>
</html>

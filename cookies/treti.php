<?php
// Tentokrát přebíráme text ze skrytého pole formuláře na druhé stránce.
$text = $_POST["text"] ?? "";
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>3. Zobrazení textu</title>
</head>
<body>
    <h1>3. Zobrazení textu</h1>
    <!-- echo vypíše hodnotu. htmlspecialchars zajistí výpis jako text, ne jako HTML. -->
    <p>Zadaný text: <?php echo htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); ?></p>
    <a href="index.html">Zadat nový text</a>
</body>
</html>

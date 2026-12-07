<?php
// $_POST obsahuje data odeslaná formulářem metodou POST.
// Klíč "text" odpovídá atributu name="text" v prvním formuláři.
// ?? "" použije prázdný text, pokud stránku otevřeme bez odeslání formuláře.
$text = $_POST["text"] ?? "";
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>2. Předání textu</title>
</head>
<body>
    <h1>2. Předání textu</h1>
    <p>Text se předá třetí stránce pomocí skrytého pole formuláře.</p>

    <form action="treti.php" method="post">
        <!-- hidden není na stránce vidět, ale při odeslání se jeho hodnota přenese. -->
        <!-- htmlspecialchars chrání HTML: například uvozovky v textu neukončí atribut value. -->
        <input type="hidden" name="text" value="<?php echo htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); ?>">
        <button type="submit">Zobrazit text na třetí stránce</button>
    </form>
</body>
</html>

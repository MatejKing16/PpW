<?php
// 1. Načteme EXISTUJÍCÍ obrázek. __DIR__ je složka tohoto PHP souboru.
$obrazek = imagecreatefrompng(__DIR__ . "/pozadi.png");

// 2. Namícháme barvy pomocí RGB (červená, zelená, modrá), hodnoty 0 až 255.
$modra = imagecolorallocate($obrazek, 40, 120, 210);
$cerna = imagecolorallocate($obrazek, 0, 0, 0);

// 3. Dokreslíme tři sloupce. Souřadnice se počítají od levého horního rohu.
// Parametry: obrázek, levé X, horní Y, pravé X, dolní Y, barva.
// X roste doprava, Y dolů. Všechny sloupce končí dole na Y = 300.
imagefilledrectangle($obrazek, 120, 220, 200, 300, $modra);
imagefilledrectangle($obrazek, 260, 160, 340, 300, $modra);
imagefilledrectangle($obrazek, 400, 100, 480, 300, $modra);

// 4. Přidáme popisky. Parametry: obrázek, velikost písma, X, Y, text, barva.
// Používáme text bez háčků a čárek, protože toto jednoduché písmo neumí UTF-8.
imagestring($obrazek, 5, 120, 195, "40 ks", $cerna);
imagestring($obrazek, 5, 260, 135, "70 ks", $cerna);
imagestring($obrazek, 5, 400, 75, "100 ks", $cerna);
imagestring($obrazek, 4, 120, 315, "Leden", $cerna);
imagestring($obrazek, 4, 260, 315, "Unor", $cerna);
imagestring($obrazek, 4, 400, 315, "Brezen", $cerna);

// 5. Uložíme hotový obrázek do nového souboru. Původní pozadí zůstane stejné.
imagepng($obrazek, __DIR__ . "/hotovy_graf.png");
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Graf pomocí PHP</title>
</head>
<body>
    <h1>Prodej za tři měsíce</h1>
    <p>Výška sloupce: 1 kus = 2 pixely.</p>
    <!-- img zobrazí obrázek, který PHP právě vytvořilo. -->
    <img src="hotovy_graf.png" alt="Prodej: leden 40 kusů, únor 70 kusů, březen 100 kusů" width="600" height="360">
</body>
</html>

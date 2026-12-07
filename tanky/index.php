<?php
// 1. Načteme HTML cizí stránky s aktuálními hladinami nádrží.
$html = file_get_contents("https://zpp.wz.cz/web/four_tanks.php");

// 2. Vybereme čísla podle postupu ze souboru four_tanks.txt.
// strstr najde zadaný text a vrátí vše od něj dál.
// substr(..., 15) odstraní prvních 15 znaků, tedy "tank 1, level = ".
// (int) převede začátek zbývajícího textu na celé číslo.
$hladina1 = (int) substr(strstr($html, "tank 1, level"), 15);
$hladina2 = (int) substr(strstr($html, "tank 2, level"), 15);
$hladina3 = (int) substr(strstr($html, "tank 3, level"), 15);
$hladina4 = (int) substr(strstr($html, "tank 4, level"), 15);

// 3. Otevřeme původní JPG obrázek. __DIR__ znamená složku tohoto PHP souboru.
$obrazek = imagecreatefromjpeg(__DIR__ . "/four_tanks.jpg");

// Barvu vody převezmeme z bodu X = 180, Y = 472 v prvním tanku.
$barva = imagecolorat($obrazek, 180, 472);

// 4. Přes původní obrázek nakreslíme čtyři vyplněné obdélníky.
// Parametry: obrázek, levé X, horní Y, pravé X, dolní Y, barva.
// Y roste směrem dolů, proto je horní okraj 470 minus výška hladiny.
// Například hladina 100: horní okraj = 370, dolní okraj = 470.
imagefilledrectangle($obrazek, 126, 470 - $hladina1, 232, 470, $barva);
imagefilledrectangle($obrazek, 413, 470 - $hladina2, 520, 470, $barva);
imagefilledrectangle($obrazek, 701, 470 - $hladina3, 807, 470, $barva);
imagefilledrectangle($obrazek, 988, 470 - $hladina4, 1094, 470, $barva);

// 5. Uložíme výsledek jako PNG. Původní JPG zůstane beze změny.
imagepng($obrazek, __DIR__ . "/hotove_tanky.png");
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Hladiny v nádržích</title>
</head>
<body>
    <h1>Hladiny v nádržích</h1>
    <!-- echo vypíše čísla načtená ze zdrojové stránky. -->
    <p>Tank 1: <?php echo $hladina1; ?>, Tank 2: <?php echo $hladina2; ?>,
       Tank 3: <?php echo $hladina3; ?>, Tank 4: <?php echo $hladina4; ?></p>
    <!-- Čas za otazníkem zabrání použití starého obrázku z paměti prohlížeče. -->
    <img src="hotove_tanky.png?v=<?php echo time(); ?>" alt="Čtyři nádrže s dokreslenými hladinami" style="max-width: 100%; height: auto;">
    <p><a href="index.php">Načíst nové hodnoty</a></p>
    <p>Zdroj: <a href="https://zpp.wz.cz/web/four_tanks.php">měření hladin</a></p>
</body>
</html>

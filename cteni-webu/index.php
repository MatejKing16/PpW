<?php
// 1. Adresa cizího webu. Open-Meteo automaticky poskytuje počasí ve formátu JSON.
// latitude a longitude jsou souřadnice Prahy. current určuje požadované údaje.
$url = "https://api.open-meteo.com/v1/forecast?latitude=50.08&longitude=14.44&current=temperature_2m,wind_speed_10m&timezone=Europe%2FPrague";

// 2. Stáhneme obsah adresy jako text. Potřebujeme připojení k internetu.
$text = file_get_contents($url);

// 3. Převedeme JSON text na PHP pole. true znamená, že chceme pole.
$data = json_decode($text, true);

// 4. Z části current vybereme teplotu a rychlost větru.
$teplota = $data["current"]["temperature_2m"];
$vitr = $data["current"]["wind_speed_10m"];
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <!-- UTF-8 zajistí správné zobrazení českých znaků. -->
    <meta charset="UTF-8">
    <title>Počasí z cizího webu</title>
</head>
<body>
    <h1>Aktuální počasí v Praze</h1>
    <!-- echo vypíše načtené hodnoty do HTML stránky. -->
    <p>Teplota: <?php echo $teplota; ?> °C</p>
    <p>Rychlost větru: <?php echo $vitr; ?> km/h</p>
    <p>Zdroj dat: <a href="https://open-meteo.com/">Open-Meteo</a> (modelový odhad počasí).</p>
</body>
</html>

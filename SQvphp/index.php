<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Produkty z databáze</title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; }
    </style>
</head>
<body>
    <h1>Seznam produktů</h1>

    <?php
    // 1. Připojení k MySQL: server, uživatel, heslo, název databáze.
    // V běžném místním XAMPP má uživatel root prázdné heslo.
    $spojeni = mysqli_connect("localhost", "root", "", "skola");

    // 2. Nastavení kódování spojení, aby fungovala česká diakritika.
    mysqli_set_charset($spojeni, "utf8mb4");

    // 3. SELECT načte sloupce z tabulky produkty. ORDER BY seřadí řádky podle id.
    $vysledek = mysqli_query($spojeni, "SELECT id, nazev, kategorie, cena FROM produkty ORDER BY id");

    // 4. Začátek HTML tabulky a její záhlaví (th = buňka záhlaví).
    echo "<table>";
    echo "<tr><th>ID</th><th>Název</th><th>Kategorie</th><th>Cena (Kč)</th></tr>";

    // 5. fetch_assoc načte jeden řádek jako pole s názvy sloupců jako klíči.
    // while opakuje výpis, dokud jsou k dispozici další řádky.
    while ($radek = mysqli_fetch_assoc($vysledek)) {
        // tr = řádek tabulky, td = běžná buňka. Tečka spojuje texty.
        // htmlspecialchars zajistí, že se obsah vypíše jako text, nikoli HTML kód.
        echo "<tr>";
        echo "<td>" . htmlspecialchars($radek["id"]) . "</td>";
        echo "<td>" . htmlspecialchars($radek["nazev"]) . "</td>";
        echo "<td>" . htmlspecialchars($radek["kategorie"]) . "</td>";
        echo "<td>" . htmlspecialchars($radek["cena"]) . "</td>";
        echo "</tr>";
    }

    // 6. Ukončení HTML tabulky a uzavření spojení s databází.
    echo "</table>";
    mysqli_close($spojeni);
    ?>
</body>
</html>

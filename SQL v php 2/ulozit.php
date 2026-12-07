<?php
// Převezmeme tři hodnoty z formuláře.
$nazev = $_POST["nazev"];
$kategorie = $_POST["kategorie"];
$cena = $_POST["cena"];

// Připojení: server, uživatel, heslo, databáze.
$spojeni = mysqli_connect("localhost", "root", "", "skola");
mysqli_set_charset($spojeni, "utf8mb4"); // České znaky.

// Připravíme vložení. ID doplní databáze automaticky.
$dotaz = mysqli_prepare($spojeni, "INSERT INTO produkty (nazev, kategorie, cena) VALUES (?, ?, ?)");

// Otazníkům přiřadíme hodnoty. s = text, s = text, d = číslo.
mysqli_stmt_bind_param($dotaz, "ssd", $nazev, $kategorie, $cena);

// Provedeme vložení do databáze.
mysqli_stmt_execute($dotaz);
echo "Produkt byl uložen.";
?>
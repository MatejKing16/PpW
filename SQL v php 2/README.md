# Jednoduché vložení produktu

Odevzdávají se dva soubory: index.html (formulář) a ulozit.php (uložení).

## Co říct při vysvětlování

„Na první stránce zadám název, kategorii a cenu. Tlačítko odešle formulář druhému souboru. PHP převezme hodnoty a připojí se k databázi. Připraví příkaz INSERT, přiřadí mu hodnoty a provede ho. Databáze přidá nový řádek a sama mu přidělí ID.“

## Pět kroků v PHP

1. Převezmu data: $_POST obsahuje hodnoty z formuláře. Pole s name="nazev" najdu jako $_POST["nazev"].
2. Připojím se: mysqli_connect otevře spojení s databází skola.
3. Připravím příkaz: mysqli_prepare připraví vložení do tabulky produkty. Otazníky jsou zatím prázdná místa.
4. Přiřadím hodnoty: mysqli_stmt_bind_param připojí název, kategorii a cenu k otazníkům ve stejném pořadí. "ssd" znamená text, text, desetinné číslo.
5. Uložím: mysqli_stmt_execute příkaz provede. Teprve zde vznikne nový řádek.
echo vypíše potvrzení. Spojení se automaticky uzavře po skončení PHP.

Otazníky používáme proto, aby se zadaný text nemohl stát SQL příkazem. Funguje tak i název obsahující apostrof.

## Základní symboly

- $nazev = proměnná, pojmenované místo pro hodnotu.
- = znamená přiřazení hodnoty do proměnné.
- ; ukončuje příkaz PHP.
- // začíná komentář v PHP, program ho neprovádí.

## Příprava a test

1. Zapni Apache a MySQL v XAMPP.
2. Použij databázi skola a tabulku produkty z předchozí úlohy. Pokud je nemáš, importuj SQvphp/databaze.sql přes phpMyAdmin.
3. Pokud jsi ještě nezapnul automatické ID, v phpMyAdmin vyber databázi skola, kartu SQL a spusť:

    ALTER TABLE produkty MODIFY id INT NOT NULL AUTO_INCREMENT;

AUTO_INCREMENT znamená automatické přidělování ID. Existující produkty zůstanou zachované.

4. Spouštěná kopie je v C:\xampp\htdocs\SQLvphp2. Otevři http://localhost/SQLvphp2/.
5. Vyplň například USB kabel, Elektronika, 99.50 a odešli.
6. V phpMyAdmin otevři skola → produkty → Projít a ověř nový řádek.

Projektová kopie je ve složce SQL v php 2. Po dalších úpravách překopíruj oba webové soubory do C:\xampp\htdocs\SQLvphp2.

Ukázka předpokládá vyplněný formulář s platnými údaji a připravenou databázi. PHP neobsahuje kontroly vstupů. Soubor ulozit.php spouštěj odesláním formuláře. Opakované odeslání formuláře vytvoří další řádek.
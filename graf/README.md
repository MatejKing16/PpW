# Dokreslení grafu do obrázku

## Spuštění

1. V XAMPP u Apache klikni na **Config → PHP (php.ini)**.
2. Najdi řádek `;extension=gd`, odstraň úvodní středník a soubor ulož. Výsledek má být `extension=gd`. Pokud už středník chybí, nic neměň.
3. Restartuj Apache (Stop a Start). GD je knihovna funkcí pro práci s obrázky. MySQL není potřeba.
4. Zkopíruj složku `graf` do `C:\xampp\htdocs`.
5. Otevři **http://localhost/graf/**. Uvidíš tři sloupce s hodnotami 40, 70 a 100 kusů.

## Co odevzdat

- `index.php` – načte obrázek, dokreslí graf, uloží ho a zobrazí stránku.
- `pozadi.png` – existující podkladový obrázek s vodorovnými linkami.

Soubor `hotovy_graf.png` si PHP vytvoří samo. Složka musí umožňovat zápis, což v běžném místním XAMPP funguje. Původní `pozadi.png` se nepřepisuje.

## Jak to říct před třídou

„PHP načte existující PNG obrázek pomocí knihovny GD. Vytvoří modrou a černou barvu. Do načteného obrázku dokreslí tři obdélníky jako sloupce grafu a doplní popisky. Výsledek uloží do nového PNG souboru. HTML značka img tento hotový obrázek zobrazí na stránce.“

## Co znamenají příkazy

| Příkaz | Jednoduché vysvětlení |
| --- | --- |
| `$obrazek` | Proměnná obsahující načtený obrázek, do kterého kreslíme. |
| `__DIR__` | Složka, ve které leží PHP soubor. |
| `imagecreatefrompng` | Načte existující PNG obrázek. |
| `imagecolorallocate` | Připraví barvu pomocí červené, zelené a modré složky. |
| `imagefilledrectangle` | Nakreslí vyplněný obdélník. |
| `imagestring` | Napíše text do obrázku. Číslo písma může být 1 až 5. |
| `imagepng` | Uloží upravený obrázek jako PNG. |
| `<img src="hotovy_graf.png">` | Zobrazí uložený obrázek v prohlížeči. |

## Jak vysvětlit souřadnice

Levý horní roh obrázku má souřadnice X = 0, Y = 0. X roste doprava a Y roste dolů.

První sloupec začíná na X = 120, Y = 220 a končí na X = 200, Y = 300. Rozdíl výšek je 300 − 220 = 80 pixelů, tedy 40 kusů při měřítku 2 pixely na kus. Stejně vzniknou sloupce s výškami 140 a 200 pixelů.

Hodnoty jsou pro jednoduchost napsané přímo v kódu. Nejsou potřeba cykly, formulář ani databáze. PHP se provede na serveru; prohlížeč dostane HTML stránku a načte hotový obrázek.

Pokud se objeví chyba „Call to undefined function imagecreatefrompng“, není v Apache zapnutá knihovna GD. Projdi první tři kroky návodu.

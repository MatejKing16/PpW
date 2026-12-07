# Nádrže – načtení hodnot a dokreslení obrázku

## Spuštění

1. Zapni Apache v XAMPP a připoj se k internetu.
2. Složka `tanky` patří do `C:\xampp\htdocs`.
3. Otevři **http://localhost/tanky/**.
4. Uvidíš čtyři hodnoty a původní obrázek s dokreslenými obdélníky vody.
5. Odkaz **Načíst nové hodnoty** spustí znovu načtení dat i kreslení. Zdroj nemusí hodnoty měnit při každém požadavku.

PHP potřebuje knihovnu GD, kterou jsme zapnuli u předchozí úlohy s grafem. Kdyby nebyla zapnutá, v XAMPP otevři Apache → Config → PHP (php.ini), změň `;extension=gd` na `extension=gd` a restartuj Apache. MySQL není potřeba.

## Soubory

- `index.php` – načte web, vybere čísla, dokreslí obrázek a zobrazí stránku.
- `four_tanks.jpg` – původní obrázek stažený ze zadání.
- `hotove_tanky.png` – vytvoří se automaticky při spuštění PHP.

Odevzdej **index.php a four_tanks.jpg**. PHP musí mít možnost zapisovat do své složky. Ukázka pro jednoduchost předpokládá dostupný web a nezměněný formát jeho dat.

## Jak to vysvětlit před třídou

„Stáhnu HTML stránky se čtyřmi výškami hladin. U každé nádrže najdu její popisek, odstraním ho a převedu následující text na číslo. Načtu původní obrázek a podle těchto čtyř hodnot do něj nakreslím obdélníky. Výsledek uložím jako PNG a zobrazím na své stránce.“

## Jak z textu vznikne číslo

Příklad zdrojové stránky:

```html
tank 1, level = 159<br>
```

1. `strstr($html, "tank 1, level")` najde tento popisek a vrátí text od něj až do konce stránky.
2. `substr(..., 15)` odstraní prvních 15 znaků, tedy `tank 1, level = `.
3. Zůstane text začínající `159<br>`.
4. `(int)` převede počáteční číslice na celé číslo `159`.

Stejný postup zopakujeme pro tanky 2, 3 a 4. Popisky jsou stejně dlouhé.

## Jak vznikne obdélník

Počátek obrázku je vlevo nahoře. X roste doprava, Y roste dolů. Souřadnice pocházejí ze souboru four_tanks.txt.

Dolní okraj obdélníků je vždy Y = 470. Horní okraj spočítáme jako **470 − hladina**. Pro hladinu 159 tedy kreslíme od Y = 311 do Y = 470. Čím větší hodnota, tím výše voda dosáhne. Maximální hodnota 310 dává horní okraj Y = 160.

| Funkce | Význam |
| --- | --- |
| `file_get_contents` | Stáhne HTML ze zdrojového webu. |
| `strstr` | Najde text a vrátí vše od nalezeného místa dál. |
| `substr` | Vrátí část textu od zadané pozice. |
| `(int)` | Převede hodnotu na celé číslo. |
| `imagecreatefromjpeg` | Otevře existující JPG obrázek. |
| `imagecolorat` | Převezme barvu jednoho bodu obrázku. |
| `imagefilledrectangle` | Dokreslí vyplněný obdélník. |
| `imagepng` | Uloží upravený obrázek jako PNG. |
| `echo` | Vypíše hodnotu do HTML stránky. |
| `time()` | Vrátí aktuální čas jako číslo; zde odlišuje adresu obrázku při obnovení. |

Každé spuštění začíná původním JPG, takže se nová hladina nekreslí přes předchozí výsledek. Hodnoty představují výšku v pixelech podle zadání, nikoliv litry ani procenta.

## Zdroje ze zadání

- [Aktuální hodnoty](https://zpp.wz.cz/web/four_tanks.php)
- [Původní obrázek](https://zpp.wz.cz/web/four_tanks.jpg)
- [Souřadnice a doporučený postup čtení](https://zpp.wz.cz/web/four_tanks.txt)

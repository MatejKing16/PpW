# Výpis databázové tabulky pomocí PHP

Úloha: PHP načte tabulku `produkty` z databáze `skola` a vypíše ji jako HTML tabulku. Hlavní program je `index.php`, `databaze.sql` připraví ukázková data.

## Spuštění v XAMPP

1. V XAMPP Control Panel spusť **Apache** a **MySQL**.
2. Zkopíruj celou složku `SQvphp` do `C:\xampp\htdocs`. Program pak bude v `C:\xampp\htdocs\SQvphp\index.php`. Pokud máš XAMPP jinde, použij jeho složku `htdocs`.
3. Otevři `http://localhost/phpmyadmin`, přejdi na kartu **Import**, vyber `databaze.sql` a spusť import. Soubor vytvoří databázi `skola`, tabulku `produkty` a vloží šest produktů. Import stačí provést jednou. Pokud už v databázi `skola` tabulka `produkty` existuje, znovu ji nevytvářej ani neimportuj.
4. Otevři **http://localhost/SQvphp/**. Uvidíš tabulku se šesti produkty.

PHP soubor neotvírej dvojklikem ani přes Live Server ve VS Code. PHP musí zpracovat server Apache. Po změnách v projektu zkopíruj upravený soubor také do `htdocs` a obnov stránku.

## Jak to vysvětlit

„Prohlížeč požádá Apache o stránku. Server spustí PHP, které se připojí k databázi, pošle dotaz SELECT a postupně projde získané řádky. Pomocí echo z nich vytvoří HTML tabulku. Prohlížeč dostane výsledné HTML a zobrazí ho.“

| Část kódu | Co dělá a proč |
| --- | --- |
| `$spojeni = mysqli_connect(...)` | Připojí PHP k databázi. Parametry jsou server, uživatel, heslo a databáze. Proměnná začíná znakem `$`. |
| `mysqli_set_charset(...)` | Nastaví UTF-8 pro přenos dat z databáze. HTML má své kódování nastavené pomocí `meta charset`. |
| `mysqli_query(...)` | Odešle SQL dotaz a vrátí jeho výsledek. |
| `SELECT id, nazev, kategorie, cena FROM produkty ORDER BY id` | Vybere čtyři sloupce ze všech řádků tabulky a seřadí je podle ID. Data nemění. |
| `mysqli_fetch_assoc($vysledek)` | Načte další řádek jako pole, například `$radek["nazev"]` obsahuje název produktu. |
| `while (...)` | Opakuje blok pro každý načtený řádek. Až řádky dojdou, cyklus skončí. Znak `=` zde přiřazuje načtený řádek do proměnné. |
| `echo` a tečka `.` | `echo` vypisuje HTML, tečka spojuje text značek s hodnotou z databáze. |
| `htmlspecialchars(...)` | Převede zvláštní HTML znaky na bezpečný text. Například `<` v názvu nebude začátkem HTML značky. |
| `table`, `tr`, `th`, `td` | Tabulka, řádek, buňka záhlaví a běžná buňka. CSS přidává rámečky a prostor kolem obsahu. |
| `mysqli_close(...)` | Uzavře spojení s databází po dokončení výpisu. |

Prázdná tabulka v databázi zobrazí pouze záhlaví, protože cyklus nebude mít žádný řádek k vypsání.

## Když se stránka nespustí

- **Připojení odmítnuto:** zkontroluj, zda běží MySQL v XAMPP.
- **Access denied:** pokud máš pro `root` nastavené heslo, doplň ho místo prázdného řetězce v `mysqli_connect`.
- **Unknown database / Table doesn't exist:** nejprve importuj `databaze.sql`.
- **404:** zkontroluj umístění souboru ve složce `htdocs\SQvphp` a adresu v prohlížeči.

K odevzdání slouží především `index.php`. Přiložený `databaze.sql` umožní připravit stejnou databázi i na jiném počítači.

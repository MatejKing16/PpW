# Předání textu mezi třemi stránkami

Používáme nejjednodušší možnost ze zadání: skryté pole formuláře. Složka se jmenuje `coockies`, ale toto řešení cookies nepoužívá. Nepotřebuje ani databázi.

## Spuštění a test v XAMPP

1. V XAMPP spusť **Apache**. MySQL pro tuto úlohu není potřeba.
2. Zkopíruj složku `coockies` do `C:\xampp\htdocs`.
3. Otevři **http://localhost/coockies/**.
4. Napiš například `Ahoj světe!` a klikni na **Pokračovat na druhou stránku**.
5. Na druhé stránce klikni na **Zobrazit text na třetí stránce**.
6. Třetí stránka má zobrazit `Zadaný text: Ahoj světe!`.
7. Zkus také text `Žluťoučký kůň říká "ahoj" <b>test</b> & konec`. Na třetí stránce se mají zobrazit i uvozovky a značky `<b>` jako text, bez tučného formátování.

Stránky otevírej přes localhost, ne dvojklikem nebo přes Live Server. Po úpravě souborů v projektu je znovu zkopíruj do `htdocs\coockies`.

## Jak to vysvětlit

„První stránka obsahuje formulář pro zadání textu. Ten se metodou POST odešle druhému souboru. Druhý soubor text převezme a vloží ho do skrytého pole nového formuláře. Po kliknutí na tlačítko se odešle třetímu souboru, který ho vypíše.“

Pořadí: `index.html` → `druhy.php` → `treti.php`.

| Zápis | Význam |
| --- | --- |
| `action="druhy.php"` | Určuje soubor, kterému formulář odešle data. |
| `method="post"` | Data se odešlou v těle HTTP požadavku. Nejsou součástí adresy stránky. |
| `name="text"` | Pojmenuje odesílanou hodnotu. PHP ji podle tohoto názvu najde. |
| `$_POST["text"]` | Převezme hodnotu z právě odeslaného formuláře. |
| `$text` | Proměnná, do které si PHP uloží přijatý text při zpracování požadavku. |
| `?? ""` | Pokud hodnota chybí, použije prázdný řetězec. |
| `type="hidden"` | Skryté pole: uživatel ho na stránce nevidí, ale odešle se spolu s formulářem. |
| `value="..."` | Obsahuje hodnotu skrytého pole, kterou chceme předat dál. |
| `echo` | Vypíše hodnotu do výsledné HTML stránky. |
| `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` | Převede zvláštní HTML znaky včetně uvozovek na entity. Text tak neporuší atribut formuláře ani se nespustí jako HTML. UTF-8 je kódování textu. |

Proměnná `$text` se sama mezi stránkami nepřenáší. Každý PHP soubor ji znovu naplní z přijatých dat. Proto druhá stránka potřebuje vlastní formulář se skrytým polem.

Skryté pole není tajné: v HTML zdroji je vidět a uživatel ho může změnit. Pro předání textu v této úloze to stačí.

K odevzdání jsou tři soubory: **index.html**, **druhy.php** a **treti.php**. První soubor smí být podle zadání HTML.

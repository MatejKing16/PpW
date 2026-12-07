# Spojnicový graf v JavaScriptu

K odevzdání stačí **index.html**. Stránka obsahuje pět polí pro čísla a spojnicový graf vytvořený externí knihovnou Chart.js.

## Spuštění a test

1. Otevři `index.html` dvojklikem v prohlížeči. Apache ani PHP nejsou potřeba.
2. Připoj se k internetu, aby se načetla knihovna Chart.js.
3. Hned se zobrazí graf hodnot 3, 7, 5, 9 a 4.
4. Změň například třetí číslo na 8 a klikni na **Vykreslit graf**. Třetí bod se přesune na hodnotu 8.

Vyplň všech pět polí. Jde o jednoduchou ukázku bez vlastní kontroly vstupů. Čísla zadáváme ručně, proto nejsme omezeni rozsahem 3 až 9 určeným v zadání pro náhodné generování.

## Co říct při vysvětlování

„Stránka obsahuje pět číselných polí a kreslicí plochu canvas. Načtu externí knihovnu Chart.js a vytvořím spojnicový graf. Moje funkce přečte hodnoty z polí, převede je na čísla a vloží je do datové řady grafu. Příkaz update graf překreslí. Funkce se spustí při otevření stránky a potom při kliknutí na tlačítko.“

## Základní příkazy

| Zápis | Co znamená |
| --- | --- |
| `input type="number"` | Políčko pro zadání čísla. |
| `id="cislo1"` | Jedinečné označení prvku, podle kterého ho najde JavaScript. |
| `value="3"` | Počáteční hodnota políčka. |
| `onclick="vykresli()"` | Po kliknutí zavolá naši funkci. |
| `canvas` | Plocha, na kterou knihovna kreslí graf. |
| `const` | Vytvoří proměnnou, které už nepřiřadíme jiný objekt nebo hodnotu. Obsah uloženého objektu grafu ale měnit můžeme. |
| `new Chart(...)` | Vytvoří graf pomocí knihovny Chart.js. |
| `type: "line"` | Vybere spojnicový graf. |
| `labels` | Popisky bodů na vodorovné ose. |
| `datasets` | Datové řady grafu. My máme pouze jednu. |
| `document.getElementById(...)` | Najde HTML prvek podle jeho id. |
| `.value` | Přečte aktuální obsah políčka jako text. |
| `Number(...)` | Převede text na číslo. |
| `[ ... ]` | Pole, tedy seznam hodnot. |
| `datasets[0]` | První datová řada; indexy začínají nulou. |
| `graf.update()` | Aktualizuje zobrazení grafu. |

Vodorovná osa představuje pořadí čísla a svislá osa jeho hodnotu. Knihovna nakreslí body a spojí je čarami.

JavaScript běží přímo v prohlížeči. Na rozdíl od předchozích úloh se žádný PHP soubor na serveru nespouští. Chart.js zajišťuje kreslení, náš kód pouze načítá čísla a předává je grafu.

Dokumentace knihovny: https://www.chartjs.org/docs/latest/getting-started/
